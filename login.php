<?php
include("./includes/header.php");
?>

<script src="../assets/js/bootstrap.bundle.js"></script>
<link rel="stylesheet" href="./assets/css/author.css">
<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card" style="box-shadow: 0 12px 32px rgba(211, 47, 47, 0.15); border: 1px solid #f2b6b6;">
                    <div class="card-header bg-primary">
                        <h1 >Đăng nhập tài khoản</h1>
                    </div>
                    <div class="card-body">
                        <p class="text-center text-muted" style="font-size: 14px; margin-top: -8px; margin-bottom: 20px;">
                            Đăng nhập để nhận thông tin mới nhất của chúng tôi
                        </p>

                        <form action="./functions/authcode.php" method="POST">
                            <div class="mb-3">
                                <b><label for="exampleInputEmail1" class="form-label">Email</label></b>
                                <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Nhập Email">
                            </div>
                            <div class="mb-3">
                                <b><label for="exampleInputPassword1" class="form-label">Mật khẩu</label></b>
                                <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu">
                            </div>
                            <button type="submit" name="login_btn" class="btn btn-primary">Đăng nhập</button>

                            <!-- BỔ SUNG MỤC CHUYỂN SANG ĐĂNG KÝ -->
                            <div class="mt-3 text-center">
                                <span>Bạn chưa có tài khoản? </span><a href="register.php">Đăng ký ngay</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("./includes/footer.php") ?>
