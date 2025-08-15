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
                    $category = getByID("categories", $id);

                    if (mysqli_num_rows($category) > 0) {
                        $data = mysqli_fetch_array($category);
                ?>
                        <div class="card">
                            <div class="card-header">
                                <h4>Chỉnh sửa danh mục
                                    <a href="category.php" class="btn btn-primary float-end">Trở về</a>
                                </h4>
                            </div>
                            <div class="card-body">
                                <form action="code.php" method="POST" enctype="multipart/form-data">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <input type="hidden" name="category_id" value="<?= $data['id'] ?>">
                                            <label for=""><b>Tên</b></label>
                                            <input type="text" id="full-name" required value="<?= htmlspecialchars($data['name']) ?>" name="name" placeholder="Enter Category Name" class="form-control">
                                        </div>

                                        <div class="col-md-12">
                                            <br>
                                            <label for=""><b>Slug</b></label>
                                            <input type="text" id="slug-name" required value="<?= htmlspecialchars($data['slug']) ?>" name="slug" placeholder="Enter slug" class="form-control">
                                        </div>

                                        <div class="col-md-12">
                                            <br>
                                            <label for=""><b>Mô tả</b></label>
                                            <input type="text" required value="<?= htmlspecialchars($data['description']) ?>" name="description" placeholder="Nhập mô tả" class="form-control">
                                        </div>

                                        <div class="col-md-12">
                                            <br>
                                            <label for=""><b>Hình ảnh</b></label>
                                            <input type="file" name="image" class="form-control">
                                            <label for="">Ảnh hiện tại</label><br>
                                            <input type="hidden" name="old_image" value="<?= htmlspecialchars($data['image']) ?>">
                                            <img src="../images/<?= htmlspecialchars($data['image']) ?>" height="50px" width="50px" alt="">
                                        </div>

                                        <div class="col-md-12">
                                            <br>
                                            <button type="submit" class="btn btn-primary" name="update_category_btn">Hoàn thành</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                <?php
                    } else {
                        echo "<div class='alert alert-warning'>Category not found</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Id missing from url</div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
<script type="text/javascript" src="./assets/js/StringConvertToSlug.js"></script>
<?php include("../admin/includes/footer.php"); ?>
