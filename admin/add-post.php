<?php
include("../admin/includes/header.php");
?>

<body>
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <h4>Thêm bài đăng</h4>
          </div>

          <div class="card-body">
            <form action="code.php" method="POST" enctype="multipart/form-data">
              <div class="row">
                <!-- Danh mục -->
                <div class="col-md-12">
                  <label class="mb-0"><b>Danh mục</b></label>
                  <select name="category_id" class="form-select mb-2" required>
                    <option selected disabled>Chọn danh mục</option>
                    <?php
                    $categories = getAll("categories");
                    if (mysqli_num_rows($categories) > 0) {
                      foreach ($categories as $item) {
                    ?>
                        <option value="<?= $item['id']; ?>"><?= $item['name']; ?></option>
                    <?php
                      }
                    } else {
                      echo "<option disabled>Không có danh mục</option>";
                    }
                    ?>
                  </select>
                </div>

                <!-- Tên + Slug -->
                <div class="col-md-6">
                  <br>
                  <label class="mb-0"><b>Tên</b></label>
                  <input type="text" id="full-name" name="name" placeholder="Nhập tên bài đăng (kèm theo tên món ăn muốn review)" class="form-control mb-2" required>
                </div>

                <div class="col-md-6">
                  <br>
                  <label class="mb-0"><b>Slug</b></label>
                  <input type="text" id="slug-name" name="slug" placeholder="Enter slug" class="form-control mb-2" required>
                </div>

                <!-- Địa điểm + Giá -->
                <div class="col-md-6">
                  <br>
                  <label class="mb-0"><b>Địa điểm</b></label>
                  <input type="text" id="location-name" name="location" placeholder="Nhập tên địa điểm" class="form-control mb-2" required>
                </div>

                <div class="col-md-6">
                  <br>
                  <label class="mb-0"><b>Giá tham khảo</b></label>
                  <input type="text" name="price_range" placeholder="Nhập giá tham khảo" class="form-control mb-2" required>
                </div>

                <!-- Đánh giá + mô tả -->
                <div class="col-md-6">
                  <br>
                  <label class="mb-0"><b>Đánh giá dịch vụ</b></label>
                  <input type="text" name="rating" placeholder="Đánh giá dịch vụ" class="form-control mb-2" required>
                </div>

                <div class="col-md-12">
                  <br>
                  <label class="mb-0"><b>Đánh giá chi tiết</b></label>
                  <textarea name="small_description" placeholder="Nhập mô tả" class="form-control mb-2" required></textarea>
                </div>

                <div class="col-md-12">
                  <br>
                  <label class="mb-0"><b>Nhận xét của người ăn trước</b></label>
                  <textarea name="opinion" placeholder="Nhập mô tả" class="form-control mb-2" required></textarea>
                </div>

                <!-- Hình ảnh -->
                <div class="col-md-12">
                  <br>
                  <label class="mb-0"><b>Hình ảnh</b></label>
                  <input type="file" name="image" class="form-control mb-2" required>
                </div>

                <!-- Nút gửi -->
                <div class="col-md-12">
                  <br>
                  <button type="submit" class="btn btn-primary" name="add_post_btn">Hoàn thành</button>
                </div>
              </div>
            </form>
          </div><!-- /.card-body -->
        </div><!-- /.card -->
      </div>
    </div>
  </div>
</body>

<script src="./assets/js/StringConvertToSlug.js"></script>
<?php include("../admin/includes/footer.php"); ?>

