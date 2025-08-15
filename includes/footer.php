<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- FontAwesome & CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/styles.css?v=4">

  <div class="footer-main">
    <div class="container footer-grid">
      <!-- Về chúng tôi -->
      <div class="footer-col">
        <h4>VỀ CHÚNG TÔI</h4>
        <p>"Foody - Thiên đường review đồ ăn nhanh"
Nơi chia sẻ chân thực nhất về chất lượng, giá cả và trải nghiệm tại các chuỗi đồ ăn nhanh hàng đầu.</p>
        <div class="footer-socials">
          <a href="#"><i class="fa-brands fa-facebook" style="color: #003899;"></i></a>
          <a href="#"><i class="fa-brands fa-instagram" style="color: #e1306c;"></i></a>
          <a href="#"><i class="fa-brands fa-youtube" style="color: #ff0000;"></i></a>
          <a href="#"><i class="fa-brands fa-facebook-messenger" style="color: #003899;"></i></a>
        </div>
      </div>

      <!-- Liên kết -->
      <div class="footer-col">
        <h4>LIÊN KẾT</h4>
        <ul>
          <li><a href="gioithieu.php">Về chúng tôi</a></li>
          <li><a href="#">Điều khoản</a></li>
          <li><a href="lienhe.php">Liên hệ</a></li>
          <li><a href="tintuc.php">Tin tức</a></li>
        </ul>
      </div>

      <!-- Đơn vị hợp tác -->
      <div class="footer-col">
        <h4>Đơn vị hợp tác</h4>
        <ul>
          <li><a href="Popeyes.php">Gà rán Popeyes</a></li>
          <li><a href="#">Gà rán Jollibee</a></li>
          <li><a href="burger.php">BurgerKing</a></li>
          <li><a href="Pizza.php">Pizza 4P's</a></li> 
        </ul>
      </div>

      <!-- Liên hệ -->
      <div class="footer-col">
        <h4>LIÊN HỆ</h4>
        <ul>
          <li><i class="fa-solid fa-location-dot"></i> 79 Hồ Tùng Mậu, Cầu Giấy, Hà Nội</li>
          <li><i class="fa-solid fa-phone"></i> 0963338305</li>
          <li><i class="fa-solid fa-envelope"></i> foody.vn@gmail.com</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    Copyright 2024 FOODY.vn. All Rights Reserved.
  </div>
</footer>
