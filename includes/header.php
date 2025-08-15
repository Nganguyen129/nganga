<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include("./functions/userfunctions.php");
$search = "";
$page = 1;
$type = "";

if (isset($_GET["search"])) {
    $search = $_GET["search"];
}
if (isset($_GET["type"])) {
    $type = $_GET["type"];
}
if (isset($_GET["page"])) {
    $page = $_GET["page"];
}

$page = $page -1;
?>
<!DOCTYPE html>
<html lang="en">
<style>
    .logo,
    .mb-logo {
        display: flex;
        align-items: center;
    }
    .search {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .form-select {
        padding: 5px 10px;
        font-size: 14px;
        border-radius: 4px;
    }
</style>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOODY.vn</title>

    <!-- google font -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">

    <!-- boxicons -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" />

    <!-- style css -->
    <link rel="stylesheet" href="./assets/css/grid.css">
    <link rel="stylesheet" href="./assets/css/styles.css">
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <!-- main header -->
    <div class="header-wrapper" id="header-wrapper">
        <span class="mb-menu-toggle mb-menu-close" id="mb-menu-close">
            <i class='bx bx-x'></i>
        </span>
        <!-- mid header -->
        <div class="bg-main">
            <div class="mid-header container">
            <a href="index.php" class="logo">
                <span class="logo-subtitle">Foody Review</span>
            </a>
                <form class="search d-flex align-items-center" method="get" action="./posts.php">
                    <input name="search" type="text" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm kiếm" class="form-control me-2">
                    <select name="region" class="form-select me-2" style="width: auto;">
                        <option value="">-- Miền --</option>
                        <option value="Miền Bắc" <?= (isset($_GET['region']) && $_GET['region'] == 'Miền Bắc') ? 'selected' : '' ?>>Miền Bắc</option>
                        <option value="Miền Trung" <?= (isset($_GET['region']) && $_GET['region'] == 'Miền Trung') ? 'selected' : '' ?>>Miền Trung</option>
                        <option value="Miền Nam" <?= (isset($_GET['region']) && $_GET['region'] == 'Miền Nam') ? 'selected' : '' ?>>Miền Nam</option>
                    </select>
                    <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
                </form>
                
<ul class="user-menu" style="display:flex; align-items:center; gap:15px;">
    
    
    <?php if (isset($_SESSION['auth'])): ?>
       
        <li class="mega-dropdown" style="position:relative;">
            <a href="#"><i class='bx bx-user-circle' style="font-size: 24px; color:#333;"></i></a>
            <div class="mega-content" >
                <div class="row">
                    <div class="box">
                        <h3>Xin chào <?= $_SESSION['auth_user']['name'] ?>!</h3>
                        <ul>
                            <?php if (isset($_SESSION['role_as']) && $_SESSION['role_as'] == 1): ?>
                                <li><a href="./admin/index.php">Trang quản trị</a></li>
                            <?php endif; ?>
                            <li><a href="user-profile.php">Trang cá nhân</a></li>
                            <li><a href="logout.php">Đăng Xuất</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </li>
        <li>
    <a href="add-post-user.php" class="btn-post">Đăng bài</a>
</li>
    <?php else: ?>
        <li>
            <a href="login.php" class="btn-login">Đăng nhập</a>
            <a href="register.php" class="btn-register">Đăng ký</a>
        </li>
    <?php endif; ?>
</ul>

<style>
.btn-login, .btn-register, .btn-post  {
    background-color: #ff5722; /* đỏ cam */
    color: white;
    padding: 8px 18px;
    border-radius: 20px;
    font-weight: 600;
    text-decoration: none;
    font-size: 14px;
    transition: background-color 0.3s ease;
    display: inline-block; /* nếu bạn muốn dùng cho thẻ <a> */
    cursor: pointer;
    border: none; /* nếu dùng cho <button> */
}

.btn-login:hover, .btn-register:hover, .btn-post:hover{
    background-color: #e64a19;
    text-decoration: none;
}
</style>

            </div>
        </div>
    </div>
    <!-- end main header -->

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
</head>