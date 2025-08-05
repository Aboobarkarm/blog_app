<?php
session_start();
require_once '../config/db.php';

// Ensure user is logged in
if (!isset($_SESSION['user']['id'])) {
    $_SESSION['errors']['auth'] = "You must be logged in to create a post.";
    header("Location: ../login_form.php");
    exit;
}

$errors = [];
$old = [];

$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$user_id = $_SESSION['user']['id'];
$uploadDir = '../uploads/';

// Store old input
$old['title'] = $title;
$old['content'] = $content;

// Validate title
if (empty($title)) {
    $errors['title'] = "Title is required.";
}

// Validate content
if (empty($content)) {
    $errors['content'] = "Content is required.";
}

// Validate image
if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
    $errors['image'] = "Featured image is required.";
}

// If errors exist, redirect back
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header("Location: ../create_post_form.php");
    exit;
}

// Ensure upload directory exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle image upload
$imageName = time() . "_" . basename($_FILES["image"]["name"]);
$imagePath = $uploadDir . $imageName;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
    $_SESSION['errors']['image'] = "Failed to upload image.";
    $_SESSION['old'] = $old;
    header("Location: ../create_post_form.php");
    exit;
}

// Save post to database
$stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content, image_url) VALUES (?, ?, ?, ?)");
$success = $stmt->execute([$user_id, $title, $content, $imageName]);

if ($success) {
    $_SESSION['success'] = "Post created successfully!";
    unset($_SESSION['old']);
    header("Location: ../dashboard.php");
    exit;
} else {
    $_SESSION['errors']['general'] = "Failed to create post. Please try again.";
    $_SESSION['old'] = $old;
    header("Location: ../create_post_form.php");
    exit;
}
?>
