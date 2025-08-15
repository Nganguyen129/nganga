<?php
session_start();
include("../functions/myfunctions.php");
include("../config/dbcon.php");

if (isset($_POST['update_category_btn'])) {
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $slug = $_POST['slug'];
    $description = $_POST['description'];

    $new_image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if ($new_image != "") {
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $update_filename = time() . '.' . $image_ext;
    } else {
        $update_filename = $old_image;
    }

    $path = "../images";

    // Query cập nhật 
    $update_query = "UPDATE categories SET name='$name', slug='$slug', description='$description', image='$update_filename' WHERE id='$category_id'";
    $update_query_run = mysqli_query($conn, $update_query);

    if ($update_query_run) {
        if ($_FILES['image']['name'] != "") {
            move_uploaded_file($_FILES['image']['tmp_name'], $path . '/' . $update_filename);
            if (file_exists("../images/" . $old_image)) {
                unlink("../images/" . $old_image);
            }
        }
        redirect("edit-category.php?id=$category_id", "Cập nhật danh mục thành công");
    } else {
        redirect("edit-category.php?id=$category_id", "Đã xảy ra lỗi");
    }
}
// Xóa danh mục (delete category)
else if (isset($_POST['delete_category_btn'])) {
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);

    $post_query = "SELECT * FROM posts WHERE category_id='$category_id'";
    $post_query_run = mysqli_query($conn, $post_query);

    if (mysqli_num_rows($post_query_run) > 0) {
        redirect("category.php", "Không thể xóa danh mục vì có bài đăng thuộc danh mục này");
    } else {
        $category_query = "DELETE FROM categories WHERE id='$category_id'";
        $category_query_run = mysqli_query($conn, $category_query);

        if ($category_query_run) {
            redirect("category.php", "Xóa danh mục thành công");
        } else {
            redirect("category.php", "Đã xảy ra lỗi");
        }
    }
}
    // Thêm bài viết 
 if (isset($_POST['add_post_btn'])) {
    $category_id = $_POST['category_id'];
    $name = $_POST['name'];
    $slug = $_POST['slug']  . "-" . rand(10, 99);
    $small_description = $_POST['small_description'];
    $opinion = $_POST['opinion'];
    $image = $_FILES['image']['name'];

    $path = "../images";
    $image_ext = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time() . '.' . $image_ext;

    if ($name != "" && $slug != "" && $opinion != "") {
        $post_query = "INSERT INTO posts (category_id, name, slug, small_description, opinion, image) VALUES 
        ('$category_id', '$name', '$slug', '$small_description', '$opinion', '$filename')";

        $post_query_run = mysqli_query($conn, $post_query);

        if ($post_query_run) {
            move_uploaded_file($_FILES['image']['tmp_name'], $path . '/' . $filename);
            redirect("add-post.php", "Thêm bài viết thành công");
        } else {
            redirect("add-post.php", "Đã xảy ra lỗi");
        }
    } else {
        redirect("add-post.php", "Bạn chưa điền đủ thông tin");
    }

} else if (isset($_POST['update_post_btn'])) {

    // Cập nhật bài viết
    $post_id = $_POST['post_id'];
    $category_id = $_POST['category_id'];

    $name = $_POST['name'];
    $slug = $_POST['slug']  . "-" . rand(10, 99);
    $small_description = $_POST['small_description'];
    $opinion = $_POST['opinion'];

    $path = "../images";

    $new_image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if ($new_image != "") {
        $image_ext = pathinfo($new_image, PATHINFO_EXTENSION);
        $update_filename = time() . '.' . $image_ext;
    } else {
        $update_filename = $old_image;
    }

    $update_post_query = "UPDATE posts SET category_id='$category_id', name='$name', slug='$slug', small_description='$small_description', opinion='$opinion', image='$update_filename' WHERE id='$post_id'";

    $update_post_query_run = mysqli_query($conn, $update_post_query);

    if ($update_post_query_run) {
        if ($new_image != "") {
            move_uploaded_file($_FILES['image']['tmp_name'], $path . '/' . $update_filename);
            if (file_exists("../images/" . $old_image)) {
                unlink("../images/" . $old_image);
            }
        }
        redirect("edit-post.php?id=$post_id", "Cập nhật bài viết thành công");
    } else {
        redirect("edit-post.php?id=$post_id", "Đã xảy ra lỗi");
    }

} else if (isset($_POST['delete_post_btn'])) {
    $post_id = mysqli_real_escape_string($conn, $_POST['post_id']);

    // Bước 1: Lấy tên ảnh trước khi xóa bài viết
    $image_query = "SELECT image FROM posts WHERE id='$post_id'";
    $image_result = mysqli_query($conn, $image_query);
    $post_data = mysqli_fetch_array($image_result);
    $image = $post_data['image'];

    // Bước 2: Xóa bình luận con 
    mysqli_query($conn, "DELETE FROM comments WHERE parent_id IN (
        SELECT id FROM comments WHERE post_id='$post_id'
    )");
    mysqli_query($conn, "DELETE FROM comments WHERE post_id='$post_id'");

    // Bước 3: Xóa bài viết
    $post_query = "DELETE FROM posts WHERE id='$post_id'";
    $post_query_run = mysqli_query($conn, $post_query);

    if ($post_query_run) {
        // Bước 4: Xóa ảnh nếu tồn tại
        if ($image != '' && file_exists("../images/" . $image)) {
            unlink("../images/" . $image);
        }
        redirect("posts.php", "Xóa bài viết thành công");
    } else {
        redirect("posts.php", "Đã xảy ra lỗi");
    }
}

// Xóa bình luận
if (isset($_POST['delete_comment_btn'])) {
    if (!isset($_SESSION['auth'])) {
        $_SESSION['message'] = "Bạn cần đăng nhập để xóa bình luận!";
        header("Location: comments.php");
        exit();
    }

    $comment_id = mysqli_real_escape_string($conn, $_POST['comment_id']);
    $current_user_id = $_SESSION['auth_user']['id'];
    $role = $_SESSION['role_as'];

    if ($role == 1) {
        // Admin xóa bình luận bất kỳ
        $query = "DELETE FROM comments WHERE id='$comment_id'";
    } else {
        // User chỉ xóa được bình luận của mình
        $query = "DELETE FROM comments WHERE id='$comment_id' AND user_id='$current_user_id'";
    }

    $query_run = mysqli_query($conn, $query);
    if ($query_run && mysqli_affected_rows($conn) > 0) {
        $_SESSION['message'] = "Xóa bình luận thành công!";
    } else {
        $_SESSION['message'] = "Bạn không có quyền xóa bình luận này hoặc bình luận không tồn tại!";
    }
    header("Location: comments.php");
    exit();
}

?>
