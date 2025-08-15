<?php
include("../admin/includes/header.php");
?>
<body>
<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="mb-0">Danh sách bài đăng</h4>
          <a href="add-post.php" class="btn btn-primary">Thêm bài đăng</a>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Mã</th>
                <th>Tên</th>
                <th>Hình ảnh</th>
                <th>Chỉnh sửa</th>
                <th>Xóa</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $posts = getAll("posts");
              if (mysqli_num_rows($posts) > 0) {
                foreach ($posts as $item) {
              ?>
              <tr>
                <td><?= $item['id']; ?></td>

                <td>
  <?= htmlspecialchars($item['name']) ?>
</td>


                <td>
                  <img src="../images/<?= htmlspecialchars($item['image']); ?>"
                       width="50" height="50"
                       alt="<?= htmlspecialchars($item['name']); ?>">
                </td>

                <td>
                  <a href="edit-post.php?id=<?= $item['id']; ?>"
                     class="btn btn-sm btn-warning">Sửa</a>
                </td>

                <td>
                  <form action="code.php" method="POST"
                        onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');"
                        style="display:inline;">
                    <input type="hidden" name="post_id" value="<?= $item['id']; ?>">
                    <button type="submit" name="delete_post_btn"
                            class="btn btn-sm btn-danger">Xóa</button>
                  </form>
                </td>
              </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='5' class='text-center text-muted'>
                        Không tìm thấy dữ liệu
                      </td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div><!-- /.card-body -->
      </div><!-- /.card -->
    </div>
  </div>
</div>

<?php include("../admin/includes/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
