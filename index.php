<?php

include("includes/header.php");

// Lấy page từ $_GET, mặc định là 1 nếu chưa có
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

// Gọi hàm với page hiện tại
$LatestPosts = getLatestPosts(5, $page);

?>

<body>
    <section class="hero-section py-3">
  <div class="container">
    <div class="swiper mySwiper rounded shadow">
      <div class="swiper-wrapper">
        <div class="swiper-slide">
          <a href="index.php#contact">
            <img src="images/banner.png" alt="Banner 1" />
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
   /* Tiêu đề danh mục */
  .section-title {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 1300px;
  margin: 20px auto;
  padding: 0 10px;
}

.title-collection {
  font-size: 30px;
  font-weight: 700;
  display: inline-block;
  position: relative;
  color: #333;
  font-family: Arial, sans-serif;
  margin: 0;
}

.text-item-hover {
  cursor: pointer;
  transition: color 0.3s ease;
}

.text-item-hover:hover {
  color: #ff6600; /* Màu nổi bật khi hover */
}

.view-more-btn {
  font-size: 20px;
  color: #888;
  text-decoration: none;
  transition: color 0.3s ease;
}

.view-more-btn:hover {
  color: #ff6600; /* Màu nổi bật khi hover */
}
</style>
<div class="explore-container">
  <div class="explore-header" onclick="toggleDropdown()">
    <h2 class="explore-title">Khám phá</h2>
    <i class="icon-arrow"></i>
    <div class="dropdown-menu" id="dropdownMenu">
      <a href="index.php" class="dropdown-item">Khám phá</a>
      <a href="add-post-user.php" class="dropdown-item">Đăng bài</a>
    </div>
  </div>

  <div class="explore-tabs">
    <a href="posts.php" class="tab-item active">Tất cả</a>
    <a href="posts.php?type=do-ăn-nhanh-my&page=1&search=" class="tab-item">Kiểu Mỹ</a>
    <a href="posts.php?type=dich-vu-ban-kieu-viẹt&page=1&search=" class="tab-item">Kiểu Việt </a>
    <a href="posts.php?type=do-an-nhanh-kiểu-han&page=1&search=" class="tab-item">Kiểu Hàn</a>
    <a href="posts.php?type=dich-vu-ban-kiẻu%20Trung&page=1&search=" class="tab-item">Kiểu Trung</a>
    <a href="posts.php?type=dich-vu-ban-do-an-nhanh%20kiểu%20Ý&page=1&search=" class="tab-item">Kiểu Ý</a>
  </div>
</div>


<style>
  #explore {
    background-color: #f8f9fa;
  }

  #explore h2 {
    font-weight: bold;
    font-size: 2rem;
    color: #d32f2f;
  }

  .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
  }

  .card:hover {
    transform: translateY(-6px);
    box-shadow: 0 6px 20px rgba(240, 235, 235, 0.15);
  }

  .card-img-top {
    height: 180px;
    object-fit: cover;
  }

  .card-title {
    font-size: 1.2rem;
    font-weight: 600;
  }

  .card-text {
    font-size: 0.95rem;
    color: #444;
  }

  .btn-outline-danger {
    border-radius: 20px;
    padding: 6px 16px;
    font-size: 0.85rem;
    transition: background-color 0.2s ease;
  }

  .btn-outline-danger:hover {
    background-color: #d32f2f;
    color: #fff;
    border-color: #d32f2f;
  }

  @media (max-width: 768px) {
    .card-img-top {
      height: 140px;
    }
  }
</style>
    
     <!--  REVIEW ẨM THỰC -->
  <section id="explore" class="py-5 bg-light">
    <div class="container">

      <div class="row g-4">
        <?php foreach ($LatestPosts as $item) { ?>
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm rounded-3">
              <img 
                src="./images/<?= htmlspecialchars($item['image']) ?>" 
                alt="<?= htmlspecialchars($item['name']) ?>" 
                class="card-img-top" 
                style="height:200px; object-fit:cover;">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title text-dark mb-2"><?= htmlspecialchars($item['name']) ?></h5>
        
                <p class="card-text text-secondary flex-grow-1">
                  <?= htmlspecialchars(mb_substr($item['small_description'],0,100)) ?>…
                </p>
                <a 
                  href="./post-detail.php?slug=<?= htmlspecialchars($item['slug']) ?>" 
                  class="btn btn-outline-danger mt-3 btn-sm align-self-start">
                  Xem chi tiết
                </a>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
      <div class="text-center mt-4">
        <a href="./posts.php" class="btn btn-danger rounded-pill px-4">
          Xem tất cả review
        </a>
      </div>
    </div>
  </section>
            <!-- Bố sung -->
    <div id="contact"> 
        <?php include("./includes/footer.php") ?>
    </div> 
    <script> // bổ sung thêm js
function toggleDropdown() {
  const header = document.querySelector('.explore-header');
  const dropdown = document.getElementById('dropdownMenu');
  header.classList.toggle('open');
  dropdown.style.display = dropdown.style.display === 'flex' ? 'none' : 'flex';
}
</script>


</body>
</html>