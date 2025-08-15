<?php
session_start();
include("./includes/header.php");

// Kiểm tra đã đăng nhập chưa
if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit();
}


?>

<div class="container" style="max-width:600px; margin:50px auto; background:#fff; padding:30px; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.05);">
  <h3 class="mb-4 text-center">Thêm bài viết mới</h3>
  <form action="add-post-user-handler.php" method="POST" enctype="multipart/form-data">

    <div class="mb-3">
      <label class="form-label">Danh mục</label>
      <select name="category_id" class="form-select" required>
        <option value="">-- Chọn danh mục --</option>
        <?php
        // Lấy tất cả danh mục 
        $categories = mysqli_query($conn, "SELECT * FROM categories");
        while ($cat = mysqli_fetch_assoc($categories)) {
            echo "<option value='" . htmlspecialchars($cat['id']) . "'>" . htmlspecialchars($cat['name']) . "</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Tên bài đăng</label>
      <input type="text" name="name" placeholder="Nhập tên bài đăng (kèm theo tên món ăn muốn review)" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Slug</label>
      <input type="text" name="slug" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Địa điểm</label>
      <input type="text" name="location" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Giá tham khảo</label>
      <input type="text" name="price_range" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Đánh giá (0-5)</label>
      <input type="number" name="rating" class="form-control" min="0" max="5" step="0.1" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Đánh giá chi tiết</label>
      <textarea name="small_description" class="form-control" rows="3" required></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Nhận xét từ người ăn trước (nếu có) </label>
      <textarea name="opinion" class="form-control" rows="4" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Hình ảnh</label>
      <input type="file" name="image" class="form-control" required>
    </div>

    <button type="submit" name="add_post_btn" class="btn btn-primary w-100">Đăng bài</button>
  </form>
</div>

<?php
include("./includes/footer.php");
?>
