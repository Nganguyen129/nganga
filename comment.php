<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include('./config/dbcon.php');
header('Content-Type: application/json');

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Kiểm tra đăng nhập khi gửi bình luận (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['auth_user'])) {
        echo json_encode(['success' => false, 'error' => 'Bạn phải đăng nhập mới có thể bình luận']);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    $post_id = intval($data['post_id'] ?? 0);
    $user_id = intval($_SESSION['auth_user']['id']);
    $content = trim($data['content'] ?? '');
    $parent_id = isset($data['parent_id']) && !empty($data['parent_id']) ? intval($data['parent_id']) : null;

    if ($post_id <= 0 || !$content) {
        echo json_encode(['success' => false, 'error' => 'Dữ liệu không hợp lệ']);
        exit;
    }

    if ($parent_id === null) {
        $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, content, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $post_id, $user_id, $content);
    } else {
        $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, content, parent_id, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("iisi", $post_id, $user_id, $content, $parent_id);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Lỗi lưu bình luận']);
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Lấy comment (GET)
$post_id = intval($_GET['post_id'] ?? 0);
if ($post_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Thiếu post_id']);
    exit;
}

$sql = "
SELECT c.id, c.content, c.parent_id, c.created_at, u.name, IFNULL(u.avatar, './images/user.png') as avatar
FROM comments c
JOIN users u ON c.user_id = u.id
WHERE c.post_id = ?
ORDER BY c.created_at ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

$comments = [];
while ($row = $result->fetch_assoc()) {
    $comments[] = $row;
}
function buildTree(array $elements, $parentId = null) {
    $branch = [];
    foreach ($elements as $element) {
        if ($element['parent_id'] == $parentId) {
            $children = buildTree($elements, $element['id']);
            $element['children'] = $children ?: [];
            $branch[] = $element;
        }
    }
    return $branch;
}

$tree = buildTree($comments);

echo json_encode(['success' => true, 'comments' => $tree]);


$stmt->close();
$conn->close();
exit;
