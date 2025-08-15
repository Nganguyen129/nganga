<?php
$page = substr($_SERVER['SCRIPT_NAME'], strripos($_SERVER['SCRIPT_NAME'], "/") + 1);
?>

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 bg-white" id="sidenav-main" style="box-shadow: 2px 0 8px rgb(0 0 0 / 0.1);">
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
    <a class="navbar-brand text-center m-0" href="#" target="_blank">
      <span class="font-weight-bold" style="color:#ff5722; font-size: 22px; font-family: 'Roboto Slab', serif;">FOODY REVIEW</span>
    </a>
  </div>
  <hr class="horizontal light mt-0 mb-2" />
  <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main" style="height: 75vh;">
    <ul class="navbar-nav">
      <?php
      $menuItems = [
        ["page" => "user.php", "icon" => "person", "text" => "Quản lý tác giả"],
        ["page" => "category.php", "icon" => "category", "text" => "Quản lý danh mục"],
        ["page" => "posts.php", "icon" => "redeem", "text" => "Quản lý bài đăng"],
        ["page" => "comments.php", "icon" => "comment", "text" => "Quản lý bình luận"],
      ];

      foreach ($menuItems as $item) {
        $isActive = $page === $item['page'];
        $linkClass = $isActive ? 'nav-link active bg-gradient-primary text-white' : 'nav-link';
        $colorStyle = $isActive ? '' : 'color:#ff5722;';
        echo '<li class="nav-item">';
        echo '<a href="'.$item['page'].'" class="'.$linkClass.'" style="'.$colorStyle.'">';
        echo '<div class="text-center me-2 d-flex align-items-center justify-content-center" style="'.$colorStyle.'">';
        echo '<i class="material-icons opacity-10">'.$item['icon'].'</i>';
        echo '</div>';
        echo '<span class="nav-link-text ms-1">'.$item['text'].'</span>';
        echo '</a>';
        echo '</li>';
      }
      ?>
    </ul>
  </div>
  <div class="sidenav-footer position-absolute w-100 bottom-0">
    <div class="mx-3">
      <a class="btn bg-gradient-info mt-4 w-100" href="../index.php" type="button">Về trang chủ</a>
      <a class="btn bg-gradient-primary mt-4 w-100" href="../logout.php" type="button">Đăng xuất</a>
    </div>
  </div>
</aside>

