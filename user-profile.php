<?php
include("./config/dbcon.php");
include("./includes/header.php");

if (!isset($_SESSION['auth_user']['id'])) {
    die("Từ chối truy cập");
}

$id = $_SESSION['auth_user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_comment_id'])) {
    $comment_id = intval($_POST['delete_comment_id']);
    $checkQuery = "SELECT * FROM comments WHERE id=$comment_id AND user_id=$id";
    $result = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($result) > 0) {
        mysqli_query($conn, "DELETE FROM comments WHERE id=$comment_id");
        $_SESSION['message'] = "Xóa bình luận thành công!";
    } else {
        $_SESSION['message'] = "Bạn không có quyền xóa bình luận này!";
    }

    echo "<script>window.location.href='user-profile.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_post_id'])) {
    $post_id = intval($_POST['delete_post_id']);
    $checkPost = "SELECT * FROM posts WHERE id=$post_id AND user_id=$id";
    $result = mysqli_query($conn, $checkPost);

    if (mysqli_num_rows($result) > 0) {
        mysqli_query($conn, "DELETE FROM posts WHERE id=$post_id");
        $_SESSION['message'] = "Xóa bài đăng thành công!";
    } else {
        $_SESSION['message'] = "Bạn không có quyền xóa bài đăng này!";
    }

    echo "<script>window.location.href='user-profile.php';</script>";
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$data = mysqli_fetch_array($users);

$postsQuery = "SELECT * FROM posts WHERE user_id = $id ORDER BY created_at DESC";
$postsResult = mysqli_query($conn, $postsQuery);

$commentsQuery = "SELECT c.*, p.name as post_name, p.slug as post_slug 
                  FROM comments c
                  JOIN posts p ON c.post_id = p.id
                  WHERE c.user_id = $id ORDER BY c.created_at DESC";
$commentsResult = mysqli_query($conn, $commentsQuery);
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  body {
    background: linear-gradient(to right, #ffe5d9, #ffffff);
  }
  .tab-content .card {
    border-radius: 16px;
  }
  .card-header {
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
    font-weight: 500;
    box-shadow: inset 0 -1px 0 rgba(0,0,0,0.1);
  }
  #sidebar-tabs .list-group-item {
    border: none;
    border-radius: 8px;
    margin-bottom: 8px;
    transition: background-color 0.3s;
  }
  #sidebar-tabs .list-group-item:hover {
    background-color: #ffe3d4;
  }
  .btn-primary {
    background-color: #ff5722;
    border-color: #ff5722;
  }
  .btn-primary:hover {
    background-color: #e64a19;
    border-color: #e64a19;
  }
  .bg-primary, .bg-gradient {
    background-color: #ff5722 !important;
    background-image: linear-gradient(90deg, #ff7043, #ff5722) !important;
  }
  .bg-info {
    background-color: #ff8a65 !important;
    border-color: #ff8a65 !important;
  }
  .bg-secondary {
    background-color: #ff7043 !important;
    border-color: #ff7043 !important;
  }
</style>

<div class="container py-4">
  <?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-info text-center shadow-sm rounded-pill w-75 mx-auto"><?php echo $_SESSION['message']; ?></div>
    <?php unset($_SESSION['message']); ?>
  <?php endif; ?>

  <div class="row">
    <div class="col-md-3 mb-3">
      <div class="list-group shadow-sm p-2 bg-white rounded" id="sidebar-tabs" role="tablist">
        <button class="list-group-item list-group-item-action active" data-bs-toggle="list" data-bs-target="#tab-profile" role="tab">
          <i class="bi bi-person-circle me-2"></i> Thông tin cá nhân
        </button>
        <button class="list-group-item list-group-item-action" data-bs-toggle="list" data-bs-target="#tab-posts" role="tab">
          <i class="bi bi-file-earmark-text me-2"></i> Bài đăng
        </button>
        <button class="list-group-item list-group-item-action" data-bs-toggle="list" data-bs-target="#tab-comments" role="tab">
          <i class="bi bi-chat-dots me-2"></i> Bình luận
        </button>
      </div>
    </div>

    <div class="col-md-9">
      <div class="tab-content">
        <div class="tab-pane fade show active" id="tab-profile" role="tabpanel">
          <div class="card shadow-sm mb-4">
            <div class="card-header bg-gradient text-white">
              <i class="bi bi-person-lines-fill me-2"></i>Thông tin cá nhân
            </div>
            <div class="card-body">
              <form action="./functions/authcode.php" method="POST">
                <div class="mb-3">
                  <label class="form-label">Họ và tên</label>
                  <input class="form-control rounded-pill" required type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>">
                </div>
                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input class="form-control rounded-pill" required type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>">
                </div>
                <div class="mb-3">
                  <label class="form-label">Số điện thoại</label>
                  <input class="form-control rounded-pill" required type="text" name="phone" value="<?= htmlspecialchars($data['phone']) ?>">
                </div>
                <div class="mb-3">
                  <label class="form-label">Địa chỉ</label>
                  <input class="form-control rounded-pill" required type="text" name="address" value="<?= htmlspecialchars($data['address']) ?>">
                </div>
                <div class="mb-3">
                  <label class="form-label">Mật khẩu mới (nếu đổi)</label>
                  <input class="form-control" type="password" name="password">
                </div>
                <div class="mb-3">
                  <label class="form-label">Xác nhận mật khẩu</label>
                  <input class="form-control" type="password" name="cpassword">
                </div>
                <input type="hidden" name="update_user_btn" value="true">
                <button class="btn btn-primary rounded-pill px-4 py-2"><i class="bi bi-save me-1"></i> Lưu thay đổi</button>
              </form>
            </div>
          </div>
        </div>

        <div class="tab-pane fade" id="tab-posts" role="tabpanel">
          <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white"><i class="bi bi-file-earmark-text me-2"></i>Bài đăng</div>
            <div class="card-body bg-light" style="max-height: 400px; overflow-y: auto;">
              <?php if (mysqli_num_rows($postsResult) > 0): ?>
                <ul class="list-group list-group-flush">
                  <?php while($post = mysqli_fetch_assoc($postsResult)): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
  <div>
    <a href="./post-detail.php?slug=<?= $post['slug'] ?>" target="_blank" class="fw-bold text-decoration-none"><?= htmlspecialchars($post['name']) ?></a>
  </div>
  <form method="POST" onsubmit="return confirm('Xác nhận xóa bài đăng?')">
    <input type="hidden" name="delete_post_id" value="<?= $post['id'] ?>">
    <button class="btn btn-sm btn-outline-danger rounded-circle"><i class="bi bi-trash"></i></button>
  </form>
</li>

                  <?php endwhile; ?>
                </ul>
              <?php else: ?>
                <p class="text-muted">Bạn chưa có bài đăng nào.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="tab-pane fade" id="tab-comments" role="tabpanel">
          <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white"><i class="bi bi-chat-dots me-2"></i>Bình luận</div>
            <div class="card-body bg-light" style="max-height: 400px; overflow-y: auto;">
              <?php if (mysqli_num_rows($commentsResult) > 0): ?>
                <ul class="list-group list-group-flush">
                  <?php while($comment = mysqli_fetch_assoc($commentsResult)): ?>
                    <li class="list-group-item">
                      <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                      <div class="d-flex justify-content-between">
                        <small>Bài viết: <a href="./post-detail.php?slug=<?= $comment['post_slug'] ?>" target="_blank"><?= $comment['post_name'] ?></a></small>
                        <form method="POST" onsubmit="return confirm('Xóa bình luận này?')">
                          <input type="hidden" name="delete_comment_id" value="<?= $comment['id'] ?>">
                          <button class="btn btn-sm btn-outline-danger rounded-circle"><i class="bi bi-trash"></i></button>
                        </form>
                      </div>
                      <small class="text-muted">🕒 <?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></small>
                    </li>
                  <?php endwhile; ?>
                </ul>
              <?php else: ?>
                <p class="text-muted">Bạn chưa có bình luận nào.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


