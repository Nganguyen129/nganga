<?php
include("../admin/includes/header.php");
?>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <?php
                if (isset($_GET['id'])) {
                    $id = $_GET['id'];
                    $post = getByID("posts", $id);

                    if (mysqli_num_rows($post) > 0) {
                        $data = mysqli_fetch_array($post);
                ?>
                        <div class="card">
                            <div class="card-header">
                                <h4>Chỉnh sửa bài viết
                                    <a href="posts.php" class="btn btn-primary float-end "></i>Trở về</a>
                                </h4>
                            </div>
                            <div class="card-body">
                                <form action="code.php" method="POST" enctype="multipart/form-data"><!-- Uploads image -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="mb-0"><b>Danh mục</b></label>
                                            <select name="category_id" class="form-select mb-2">
                                                <option selected>Chọn danh mục</option>
                                                <?php
                                                $categories = getAll("categories");
                                                if (mysqli_num_rows($categories) > 0) {
                                                    foreach ($categories as $item) {
                                                ?>
                                                        <option value="<?= $item['id']; ?>" <?= $data['category_id'] == $item['id'] ? 'selected' : '' ?>><?= $item['name'] ?></option>
                                                <?php
                                                    }
                                                } else {
                                                    echo "Không có danh mục";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="hidden" name="post_id" value="<?= $data['id']; ?>">
                                            <br>
                                            <label class="mb-0"><b>Tên</b></label>
                                            <input type="text" id="full-name" required name="name" value="<?= $data['name']; ?>" placeholder="Nhập tên sản phẩm" class="form-control mb-2 ">
                                        </div>
                                        <div class="col-md-6">
                                            <br>
                                            <label class="mb-0"><b>Slug</b></label>
                                            <input type="text" id="slug-name" required name="slug" value="<?= $data['slug']; ?>" placeholder="Enter slug" class="form-control mb-2">
                                        </div>
                                        <div class="col-md-6">
                                            <br>
                                            <label class="mb-0"><b>Địa điểm</b></label>
                                            <input type="text" id="location" required name="location" value="<?= $data['location']; ?>" placeholder="Nhập địa chỉ" class="form-control mb-2">
                                        </div>
                                        <div class="col-md-6">
                                            <br>
                                            <label class="mb-0"><b>Giá tham khảo</b></label>
                                            <input type="text" id="price_range" required name="price_range" value="<?= $data['price_range']; ?>" placeholder="Nhập giá tham khảo" class="form-control mb-2">
                                        </div>
                                        <div class="col-md-6">
                                            <br>
                                            <label class="mb-0"><b>Đánh giá dịch vụ</b></label>
                                            <input type="int" id="rating" required name="rating" value="<?= $data['rating']; ?>" placeholder="Đánh giá dịch vụ" class="form-control mb-2">
                                        </div>
                                        <div class="col-md-12">
                                            <br>
                                            <label class="mb-0"><b>Đánh giá về dịch vụ</b></label>
                                            <textarea type="text" required name="small_description" placeholder="Nhập đánh giá" class="form-control mb-2"><?= $data['small_description']; ?></textarea>
                                        </div>
                                        <div class="col-md-12">
                                            <br>
                                            <label class="mb-0"><b>Nhận xét của người ăn trước</b></label>
                                            <textarea type="text" required name="opinion" placeholder="Nhập cảm nhận" class="form-control mb-2"><?= $data['opinion']; ?></textarea>
                                        </div>
                                
                                        <div class="col-md-12">
                                            <br>
                                            <label class="mb-0"><b>Hình ảnh</b></label>
                                            <input type="file" name="image" class="form-control mb-2">
                                            <label for="">Ảnh hiện tại</label>
                                            <input type="hidden" name="old_image" value="<?= $data['image'] ?>">
                                            <img src="../images/<?= $data['image'] ?>" height="50px" width="50px" alt="Ảnh sản phẩm">
                                            </div>
                                        <div class="col-md-12">
                                            <br>
                                            <button type="submit" class="btn btn-primary" name="update_post_btn">Hoàn thành</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                <?php
                    } else {
                        echo "Post Not found for given id";
                    }
                } else {
                    echo "ID missing from url";
                }
                ?>
            </div>
        </div>
        </form>
    </div>
</body>
<script type="text/javascript" src="./assets/js/StringConvertToSlug.js"></script>
<?php include("../admin/includes/footer.php"); ?>