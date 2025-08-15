<?php
include("../config/dbcon.php");

// Lấy tất cả bản ghi từ bảng chỉ định
function getAll($table)
{
    global $conn;
    $query = "SELECT * FROM $table ORDER BY id DESC";
    return mysqli_query($conn, $query);
}

// Lấy một bản ghi theo ID
function getByID($table, $id)
{
    global $conn;
    $query = "SELECT * FROM $table WHERE id='$id'";
    return mysqli_query($conn, $query);
}
// Lấy bản ghi theo slug
function getBySlug($table, $slug)
{
    global $conn;
    $slug = mysqli_real_escape_string($conn, $slug);
    $query = "SELECT * FROM $table WHERE slug='$slug' LIMIT 1";
    return mysqli_query($conn, $query);
}


// Đếm tổng số bản ghi trong bảng
function totalValue($table)
{
    global $conn;
    $query = "SELECT COUNT(*) as number FROM $table";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['number'];
}

// Điều hướng với thông báo
function redirect($url, $message)
{
    $_SESSION['message'] = $message;
    header("Location: " . $url);
    exit();
}

// Lấy tất cả người dùng, sắp xếp theo thời gian tạo mới nhất
function getAllUsers()
{
    global $conn;
    $query = "SELECT users.*, 
              (SELECT COUNT(*) FROM posts WHERE posts.user_id = users.id) AS total_post
              FROM users
              ORDER BY created_at DESC";
    return mysqli_query($conn, $query);
}

?>

