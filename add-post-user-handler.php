<?php
session_start();
include("./config/dbcon.php");

// Kiểm tra nếu chưa đăng nhập
if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_post_btn'])) {
    // Lấy dữ liệu an toàn từ form
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']) . "-" . rand(10, 99);
    $small_description = mysqli_real_escape_string($conn, $_POST['small_description']);
    $opinion = mysqli_real_escape_string($conn, $_POST['opinion']);
    $user_id = $_SESSION['auth_user']['id'];
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $price_range = mysqli_real_escape_string($conn, $_POST['price_range']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);

; // Lấy user_id từ session

    // Kiểm tra hình ảnh có được tải lên không
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = $_FILES['image']['name'];
        $image_ext = pathinfo($image, PATHINFO_EXTENSION);
        $new_image_name = time() . '.' . $image_ext;
        $image_path = "./images/" . $new_image_name;

        // Validate dữ liệu cơ bản
        if (empty($category_id)) {
            echo "<script>alert('⚠️ Vui lòng chọn danh mục.'); window.history.back();</script>";
            exit();
        }
        if (empty($name) || empty($slug) || empty($small_description)) {
            echo "<script>alert('⚠️ Vui lòng điền đầy đủ thông tin.'); window.history.back();</script>";
            exit();
        }

        // Upload ảnh
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
            echo "<script>alert('❌ Lỗi upload ảnh.'); window.history.back();</script>";
            exit();
        }

        // Thêm dữ liệu vào database
        $insert_query = "INSERT INTO posts (category_id, user_id, name, slug, small_description,opinion, image, location, price_range, rating) 
                         VALUES ('$category_id', '$user_id', '$name', '$slug', '$small_description', '$opinion', '$new_image_name','$location','$price_range', '$rating')";

        if (mysqli_query($conn, $insert_query)) {
            ?>
            <!DOCTYPE html>
            <html lang="vi">
            <head>
                <meta charset="UTF-8">
                <title>Thêm bài viết thành công</title>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
                <style>
                    .container { max-width: 600px; margin-top: 100px; text-align: center; }
                </style>
            </head>
            <body>
                <div class="container">
                    <h3 class="text-success">🎉 Bài viết đã được thêm thành công!</h3>
                    <a href="index.php" class="btn btn-primary mt-3">Về Trang chủ</a>
                </div>
            </body>
            </html>
            <?php
            exit();
        } else {
            echo "<script>alert('❌ Lỗi khi thêm bài viết.'); window.history.back();</script>";
            exit();
        }
    } else {
        echo "<script>alert('⚠️ Vui lòng chọn hình ảnh sản phẩm.'); window.history.back();</script>";
        exit();
    }
} else {
    header("Location: add-post-user.php");
    exit();
}
?>
