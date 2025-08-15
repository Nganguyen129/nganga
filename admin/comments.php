<?php
session_start();
include("../config/dbcon.php");
include("./includes/header.php");
?>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Danh sách bình luận</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tên</th>
                                    <th>Nội dung</th>
                                    <th>Ngày bình luận </th>
                                    <th>Xóa</th>
                                </tr>
                            </thead>
                            <tbody>
          <?php
          $query = "SELECT c.*, u.name FROM comments c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC";
          $comments = mysqli_query($conn, $query);

          if (mysqli_num_rows($comments) > 0) {
            foreach ($comments as $comment) {
          ?>
          <tr>
            <td><?= $comment['id'] ?></td>
            <td><?= htmlspecialchars($comment['name']) ?></td>
            <td><?= htmlspecialchars($comment['content']) ?></td>
            <td><?= date('d-m-Y', strtotime($comment['created_at'])) ?></td>
            <td class="text-center">
              <form action="code.php" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');" style="display:inline;">
                <input type="hidden" name="comment_id" value="<?= $comment['id'] ?>">
                <button type="submit" name="delete_comment_btn" class="btn btn-sm btn-danger">Xóa</button>
              </form>
            </td>
          </tr>
          <?php
            }
          } else {
            echo "<tr><td colspan='5' class='text-center text-muted'>Không có bình luận nào</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include("./includes/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

