<?php
include("./includes/header.php");
include_once("./functions/userfunctions.php");

// Lấy biến GET có giá trị hoặc gán mặc định
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$type = isset($_GET['type']) ? $_GET['type'] : '';
$search = isset($_GET['search']) && $_GET['search'] !== '' ? $_GET['search'] : ''; // Chỉ lấy search nếu có giá trị
$region = isset($_GET['region']) ? $_GET['region'] : '';
$ratingFilter = isset($_GET['rating']) ? (int)$_GET['rating'] : 0;
$sort = 'rating_desc'; // Mặc định sắp xếp theo rating giảm dần

// Gọi hàm lấy bài viết với đầy đủ tham số
$posts = getLatestPosts(12, $page - 1, $type, $search, $ratingFilter, $sort, $region);

// Debug
error_log("Search: $search, Region: $region, Type: $type, Page: $page, Posts count: " . count($posts));

?>

<body>
    <!-- posts content -->
    <div class="container">
        
        <div class="d-flex align-items-center mb-3">
            <div class="bg-dark text-white d-flex justify-content-center align-items-center rounded me-2" style="width: 40px; height: 40px;">
                <i class="fas fa-star"></i>
            </div>
            <h4 class="mb-0 fw-bold">Review Theo Dịch Vụ</h4>
        </div>

        <!-- BUTTON DANH MỤC -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <?php
            $categoriesResult = mysqli_query($conn, "SELECT * FROM categories");
            $categories = [];

            if ($categoriesResult) {
                while ($row = mysqli_fetch_assoc($categoriesResult)) {
                    $categories[] = $row;
                }
            }

            foreach ($categories as $item) {
                $isActive = ($_GET['type'] ?? '') === $item['slug'];
                $btnClass = $isActive ? 'btn-foody text-white' : 'btn-outline-foody';
                echo '<a href="?type=' . $item['slug'] . '&page=1' . (!empty($region) ? '®ion=' . urlencode($region) : '') . '&search=' . urlencode($search) . '" class="btn ' . $btnClass . ' rounded-pill px-3">' . $item['name'] . '</a>';
            }
            ?>
        </div>

        <!-- POSTS GRID -->
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="posts">
            <?php if (empty($posts)): ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted fw-bold">Không tìm thấy kết quả nào cho từ khóa "<?php echo htmlspecialchars($search); ?>" trong khu vực "<?php echo htmlspecialchars($region); ?>" hoặc thể loại "<?php echo htmlspecialchars($type); ?>"!</p>
                    <p class="text-muted">Hãy thử điều chỉnh bộ lọc hoặc kiểm tra dữ liệu.</p>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post) { ?>
                    <div class="col">
                        <div class="post-card">
                            <div class="post-card-img">
                                <img src="./images/<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['name']) ?>">
                            </div>
                            <div class="post-card-info">
                                <div class="post-card-name">
                                    <a href="./post-detail.php?slug=<?= urlencode($post['slug']) ?>">
                                        <?= htmlspecialchars($post['name']) ?>
                                    </a>
                                </div>
                                <div class="post-card-rating">
                                    <?php
                                    $stars = floor($post['rating']);
                                    for ($i = 0; $i < $stars; $i++) {
                                        echo '⭐';
                                    }
                                    echo " (" . number_format($post['rating'], 1) . "/5)";
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php endif; ?>
        </div>

        <!-- PAGINATION -->
        <?php if (!empty($posts)): ?>
            <ul class="pagination mt-4 justify-content-center">
                <?php
                $total_posts = totalValue('posts');
                $total_pages = ceil($total_posts / 12);
                for ($i = 1; $i <= $total_pages; $i++) {
                    if ($i == $page) {
                        echo "<li class='page-item'><a class='page-link bg-primary text-white' href='?page=$i&type=$type&search=" . urlencode($search) . '®ion=' . urlencode($region) . "'>$i</a></li>";
                    } else {
                        echo "<li class='page-item'><a class='page-link' href='?page=$i&type=$type&search=" . urlencode($search) . '®ion=' . urlencode($region) . "'>$i</a></li>";
                    }
                }
                ?>
            </ul>
        <?php endif; ?>
    </div>

    <!-- footer -->
    <?php include("./includes/footer.php") ?>

    <!-- js -->
    <script>
        let slides = document.querySelectorAll(".slide");
        let index = 0;

        if (slides.length > 0) {
            function showNextSlide() {
                slides[index].classList.remove("active");
                index = (index + 1) % slides.length;
                slides[index].classList.add("active");
            }

            setInterval(showNextSlide, 5000);
        }
    </script>
</body>
</html>