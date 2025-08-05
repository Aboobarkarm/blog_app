<?php
session_start();
require_once './config/db.php';


if (!isset($_SESSION['user']['id'])) {
    header("Location: login_form.php");
    exit;
}

$user_id = $_SESSION['user']['id'];


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid post ID.";
    header("Location: dashboard.php");
    exit;
}

$postId = (int) $_GET['id'];


$stmt = $pdo->prepare("SELECT image_url, user_id FROM posts WHERE id = :id");
$stmt->execute([':id' => $postId]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$post) {
    $_SESSION['error_message'] = "Post not found.";
    header("Location: dashboard.php");
    exit;
}

if ($post['user_id'] !== $user_id) {
    $_SESSION['error_message'] = "You are not authorized to delete this post.";
    header("Location: dashboard.php");
    exit;
}


if (!empty($post['image_url'])) {
    $imagePath = __DIR__ . "/uploads/" . $post['image_url'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}


$stmt = $pdo->prepare("DELETE FROM posts WHERE id = :id");
$stmt->execute([':id' => $postId]);


$_SESSION['success_message'] = "Post deleted successfully!";
header("Location: dashboard.php");
exit;
?>
