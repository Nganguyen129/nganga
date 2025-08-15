<?php
include("./includes/header.php"); 

if (isset($_GET['slug'])) {
    $slug = $_GET['slug'];
    $postResult = getBySlug("posts", $slug);

    if ($postResult && mysqli_num_rows($postResult) > 0) {
        $post = mysqli_fetch_assoc($postResult);

        // Lấy tên người đăng theo user_id
        $userResult = getByID("users", $post['user_id']);
        $user = mysqli_fetch_assoc($userResult);

    } else {
        echo "<div style='text-align:center;margin:50px'>Bài viết không tồn tại.</div>";
        include("./includes/footer.php");
        exit;
    }
} else {
    echo "<div style='text-align:center;margin:50px'>Thiếu tham số slug trong URL.</div>";
    include("./includes/footer.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8" />
<title><?= htmlspecialchars($post['name']) ?> | FOODY.vn</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
.hero {
  position: relative;
  height: 350px;
  background: url('./images/<?= htmlspecialchars($post['image']) ?>') center center / cover no-repeat;
  background-size: cover;
  background-position: center;
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: center;
  text-align: center;
}
.hero::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.4); /* overlay mờ giúp chữ nổi bật hơn */
}

.hero h1,
.hero p {
  position: relative;
  z-index: 1;
}

.hero h1 {
  font-size: 40px;
  font-weight: bold;
  margin-bottom: 12px;
}

.hero p {
  font-size: 16px;
  font-style: italic;
}

</style>
</head>
<body>

<div class="bg-main">
<div class="container">
    <div class="box">
        <div class="hero">
          <h1><?= htmlspecialchars($post['name']) ?></h1>
          <p>
            Được đăng bởi <?= htmlspecialchars($user['name']) ?> vào ngày
            <?= date('d-m-Y', strtotime($post['created_at'])) ?>
          </p>
        </div>
    </div>

        <div class="col-7">
    <div class="post-info">
      <h3>THÔNG TIN CHUNG</h3>
        <div><strong>Địa điểm:</strong> <?= htmlspecialchars($post['location']) ?></div>
        <div><strong>Giá tham khảo:</strong> <?= htmlspecialchars($post['price_range']) ?></div>
        <div><strong>Giờ hoạt động:</strong> 10:00 – 22:00 (Cả tuần).</div>
        <div><strong>Dịch vụ giao hàng:</strong> Free ship trong 5km, đặt qua app hoặc hotline.</div>
        <div>Nên đặt trước 30 phút nếu đến trực tiếp vào giờ cao điểm.</div>
        <div>Kiểm tra mã giảm giá trên app để tiết kiệm chi phí.</div></div>
    </div>
</div>
<div class="fullwidth-review">
    <h3>ĐÁNH GIÁ CHI TIẾT</h3>
    <p><?= nl2br(htmlspecialchars($post['small_description'])) ?></p>
</div>

 <div class="row post-row">
<div class="container">
            <div class="box">
                <div class="post-img-list">
  <div class="post-img-item"><img src="./images/khgian1.png" alt="" /></div>
  <div class="post-img-item"><img src="./images/dichvu.jpg" alt="" /></div>
  <div class="post-img-item"><img src="./images/giaohang.webp" alt="" /></div>
</div>

            </div>
        </div>
<div class="fullwidth-review">
    <h3>NHẬN XÉT TỪ KHÁCH HÀNG TRƯỚC</h3>
    <p><?= nl2br(htmlspecialchars($post['opinion'])) ?></p>
</div>


<div class="rating-section" style="text-align:center; margin: 24px auto; max-width: 960px;">
  <div style="font-size: 18px; font-weight: bold; color: #ffc107; margin-bottom: 8px;">
    Đánh giá dịch vụ: 
    <?php
      $stars = floor($post['rating']);
      for ($i = 0; $i < $stars; $i++) echo '⭐';
      echo " (" . number_format($post['rating'], 1) . "/5)";
    ?>
  </div>
  <div style="color: #333; font-weight: bold;">
    #ReviewDichVu #FoodyCam #ReviewAnUong #FoodyReview
  </div>
</div>

<div class="comment-section">
    <div class="comment-header"><i class='bx bx-chat'></i> <span id="comment-count">0</span> Thảo luận</div>
    <?php if (isset($_SESSION['auth']) && $_SESSION['auth'] === true): ?>
    <form id="comment-form" class="comment-form">
        <div class="comment-avatar"><img src="./images/user.png" alt="User avatar" /></div>
        <input type="text" id="comment-input" placeholder="Viết bình luận" autocomplete="off" />
        <input type="hidden" id="parent-id" value="" />
        <button type="submit"><i class="bx bx-send"></i></button>
        <button type="button" id="cancel-reply">Hủy</button>
    </form>
    <?php else: ?>
    <div style="padding: 15px; border: 1px solid #ccc; background-color: #ffefef; border-radius: 5px;">
        <p>Bạn cần <a href="login.php">đăng nhập</a> để bình luận.</p>
    </div>
    <?php endif; ?>
    <div id="comment-list" style="max-height: 400px; overflow-y: auto;"></div>
</div>

<?php include("./includes/footer.php"); ?>
<script>
/* 💬 JS để load & gửi comment */
const postId = <?= json_encode($post['id']) ?>;
const userId = <?= json_encode($_SESSION['auth_user']['id'] ?? 0) ?>;
const commentForm = document.getElementById('comment-form');
const commentInput = document.getElementById('comment-input');
const parentIdInput = document.getElementById('parent-id');
const commentList = document.getElementById('comment-list');
const commentCount = document.getElementById('comment-count');
const cancelReplyBtn = document.getElementById('cancel-reply');

function escapeHtml(text) {
    return text.replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

function createCommentHtml(comment) {
    const div = document.createElement('div');
    div.classList.add('comment-item');
    div.innerHTML = `
        <div class="comment-avatar"><img src="${comment.avatar || './images/user.png'}" alt="User avatar" /></div>
        <div class="comment-content">
            <div class="comment-name">${escapeHtml(comment.name)}</div>
            <div class="comment-time">${new Date(comment.created_at).toLocaleString()}</div>
            <div class="comment-text">${escapeHtml(comment.content)}</div>
            <div class="comment-actions"><span class="reply-btn" data-id="${comment.id}">Trả lời</span></div>
            <div class="reply-container" id="replies-${comment.id}"></div>
        </div>`;
    return div;
}

function renderComments(comments, container) {
    container.innerHTML = '';
    comments.forEach(comment => {
        const commentHtml = createCommentHtml(comment);
        container.appendChild(commentHtml);
        if (comment.children && comment.children.length > 0) {
            renderComments(comment.children, commentHtml.querySelector(`#replies-${comment.id}`));
        }
    });
}

function loadComments() {
    fetch(`comment.php?post_id=${postId}`)
        .then(res => res.json())
        .then(data => {
            if (!data.success) { commentList.innerHTML = '<p>Không tải được bình luận.</p>'; return; }
            commentCount.textContent = data.comments.length;
            renderComments(data.comments, commentList);
            document.querySelectorAll('.reply-btn').forEach(btn => {
                btn.onclick = () => { parentIdInput.value = btn.dataset.id; commentInput.focus(); cancelReplyBtn.style.display = 'inline-block'; };
            });
        })
        .catch(() => commentList.innerHTML = '<p>Lỗi tải bình luận.</p>');
}

commentForm?.addEventListener('submit', function(e) {
    e.preventDefault();
    if (userId === 0) { alert('Bạn phải đăng nhập mới có thể bình luận.'); return; }
    const content = commentInput.value.trim();
    if (!content) { alert('Vui lòng nhập nội dung bình luận.'); return; }
    fetch('comment.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ post_id: postId, content: content, parent_id: parentIdInput.value || null })
    }).then(res => res.json())
    .then(data => { if (data.success) { commentInput.value = ''; parentIdInput.value = ''; cancelReplyBtn.style.display = 'none'; loadComments(); } else { alert(data.error || 'Lỗi gửi bình luận'); } })
    .catch(() => alert('Lỗi kết nối server'));
});

cancelReplyBtn?.addEventListener('click', () => { parentIdInput.value = ''; cancelReplyBtn.style.display = 'none'; });
loadComments();
</script>
</body>
</html>
