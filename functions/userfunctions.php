<?php
include("./config/dbcon.php");

// Lấy bản ghi theo id
function getByID($table, $id) {
    global $conn;
    $query = "SELECT * FROM $table WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $result;
}

// Lấy bản ghi theo slug
function getBySlug($table, $slug) {
    global $conn;
    $query = "SELECT * FROM $table WHERE slug = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $slug);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $result;
}

// Đếm tổng bản ghi trong bảng
function totalValue($table)
{
    global $conn;
    $query = "SELECT COUNT(*) as `number` FROM $table";
    $totalValue = mysqli_query($conn, $query);
    $totalValue = mysqli_fetch_array($totalValue);
    return $totalValue['number'];
}

// Lấy danh sách thể loại (dùng để nhận diện từ search)
function getCategories()
{
    global $conn;
    $query = "SELECT id, slug, name FROM categories";
    $result = mysqli_query($conn, $query);
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[strtolower($row['slug'])] = $row['id'];
    }
    return $categories;
}

// Hàm lấy tên danh mục dựa trên category_id
function getCategoryName($categoryId) {
    global $conn;
    $query = "SELECT name FROM categories WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $categoryId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row ? $row['name'] : '';
}

// Lấy sản phẩm mới nhất, có phân trang, lọc theo danh mục, tìm kiếm và region
function getLatestPosts($numberGet, $page = 0, $type = "", $search = "", $ratingFilter = 0, $sort = "", $region = "")
{
    global $conn;
    $page_extra = $numberGet * $page;

    // Chuẩn bị điều kiện WHERE
    $conditions = [];
    $params = [];
    $types = "";

    $categories = getCategories();

    if ($search !== "") {
        $searchLower = strtolower(trim($search));
        // Giữ nguyên cụm từ thay vì tách, xử lý từng từ khóa riêng
        $searchWords = [$searchLower]; // Sử dụng toàn bộ cụm từ làm một từ khóa
        $postConditions = [];
        $categoryConditions = [];

        foreach ($searchWords as $word) {
            // Tìm kiếm chính xác trong name của posts
            $escapedWord = mysqli_real_escape_string($conn, $word);
            $postConditions[] = "LOWER(p.`name`) LIKE ?";
            $params[] = "%$escapedWord%";
            $types .= "s";

            // Tìm kiếm trong location như bổ sung
            $postConditions[] = "LOWER(p.`location`) LIKE ?";
            $params[] = "%$escapedWord%";
            $types .= "s";

            // Tìm kiếm trong slug hoặc name của categories
            foreach ($categories as $slug => $categoryId) {
                if (strpos($slug, $word) !== false || strpos(strtolower(getCategoryName($categoryId)), $word) !== false) {
                    $categoryConditions[] = "p.`category_id` = ?";
                    $params[] = $categoryId;
                    $types .= "i";
                    break;
                }
            }
        }

        if (!empty($postConditions)) {
            $conditions[] = "(" . implode(" OR ", $postConditions) . ")";
        }
        if (!empty($categoryConditions)) {
            $conditions[] = "(" . implode(" OR ", $categoryConditions) . ")";
        }
    }

    if ($type !== "") {
        $categoryResult = getBySlug("categories", $type);
        if (mysqli_num_rows($categoryResult) > 0) {
            $categoryId = mysqli_fetch_array($categoryResult)['id'];
            $conditions[] = "p.`category_id` = ?";
            $params[] = $categoryId;
            $types .= "i";
        } else {
            return [];
        }
    }

    if ($ratingFilter > 0) {
        $conditions[] = "p.`rating` >= ?";
        $params[] = $ratingFilter;
        $types .= "d";
    }

    if ($region !== "" && $region !== null) {
        $conditions[] = "LOWER(TRIM(p.`region`)) = LOWER(TRIM(?))";
        $params[] = $region;
        $types .= "s";
    }

    // Xây dựng WHERE clause
    $where = "";
    if (count($conditions) > 0) {
        $where = "WHERE " . implode(" AND ", $conditions);
    }

    // Xử lý sắp xếp
    $orderBy = "ORDER BY p.`rating` DESC";
    if ($sort == "id_desc") {
        $orderBy = "ORDER BY p.`id` DESC";
    }

    // Chuẩn bị truy vấn với JOIN
    $query = "SELECT p.* FROM `posts` p LEFT JOIN `categories` c ON p.`category_id` = c.`id` $where $orderBy LIMIT ? OFFSET ?";
    $params[] = (int)$numberGet;
    $params[] = (int)$page_extra;
    $types .= "ii";

    // Debug truy vấn
    error_log("Query: $query");
    error_log("Params: " . print_r($params, true));

    // Sử dụng prepared statement
    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        error_log("Prepare failed: " . mysqli_error($conn));
        return [];
    }

    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    if (!mysqli_stmt_execute($stmt)) {
        error_log("Execute failed: " . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        return [];
    }

    $result = mysqli_stmt_get_result($stmt);
    error_log("Rows returned: " . mysqli_num_rows($result));

    $posts = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    // Debug kết quả
    error_log("Posts returned: " . print_r($posts, true));

    return $posts;
}

function redirect($url, $message) {
    $_SESSION['message'] = $message;
    header("Location: $url");
    exit(0);
}
?>