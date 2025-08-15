<?php
session_start();
include("./functions/userfunctions.php");
if (isset($_SESSION['auth'])) {
    
    if (isset($_SESSION['auth_user']['id'])) {
        $user_id = $_SESSION['auth_user']['id'];
        
    }

    unset($_SESSION['auth']);
    unset($_SESSION['auth_user']);
    unset($_SESSION['cart_recovered']);
    redirect("index.php", "Đăng xuất thành công");
}
header('Location: index.php');
include("./includes/footer.php");
