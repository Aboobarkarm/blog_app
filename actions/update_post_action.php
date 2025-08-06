<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);


session_start();
require_once '../config/db.php';

// Step 1: Ensure user is logged in
if (!isset($_SESSION['user']['id'])) {
    $_SESSION['errors']['auth'] = "You must be logged in to update a post.";
    header("Location: ../login_form.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$errors = [];
$old = [];

// Step 2: Validate and sanitize post ID
$post_id = isset($_POST['id']) ? (int) $_POST['id'] : null;
if (!$post_id) {
    $_SESSION['errors']['post'] = "Invalid post ID.";
    header("Location: ../dashboard.php");
    exit;
}

// Step 3: Fetch existing post
$stmt = $pdo->prepare("SELECT image_url, user_id FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    $_SESSION['errors']['post'] = "Post not found.";
    header("Location: ../dashboard.php");
    exit;
}

if ($post['user_id'] !== $user_id) {
    $_SESSION['errors']['auth'] = "You are not authorized to update this post.";
    header("Location: ../dashboard.php");
    exit;
}

// Step 4: Get and validate form input
$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$old['title'] = $title;
$old['content'] = $content;

if (empty($title)) {
    $errors['title'] = "Title is required.";
}

if (empty($content)) {
    $errors['content'] = "Content is required.";
}

// Step 5: Handle optional image upload
$imageName = $post['image_url']; // default to existing image

if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newImageName = time() . "_" . basename($_FILES["image"]["name"]);
    $newImagePath = $uploadDir . $newImageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $newImagePath)) {
        $errors['image'] = "Failed to upload new image.";
    } else {
        // Delete old image if it exists
        $oldImagePath = $uploadDir . $post['image_url'];
        if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }
        $imageName = $newImageName;
    }
}

// Step 6: If errors exist, redirect back
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header("Location: ../update.php?id=" . $post_id);
    exit;
}

// Step 7: Update post in database
$stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image_url = ? WHERE id = ?");
$success = $stmt->execute([$title, $content, $imageName, $post_id]);

if ($success) {
    $_SESSION['success_message'] = "Post updated successfully!";
    unset($_SESSION['old']);
    header("Location: ../dashboard.php");
    exit;
} else {
    $_SESSION['errors']['general'] = "Failed to update post. Please try again.";
    $_SESSION['old'] = $old;
    header(header: "Location: ../update.php?id=" . $post_id);
    exit;
}

