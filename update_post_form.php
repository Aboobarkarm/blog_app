<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);



session_start();
require_once './config/db.php';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

// Validate and fetch post ID
$post_id = isset($_GET['id']) ? (int) $_GET['id'] : null;
if (!$post_id) {
    $_SESSION['errors']['post'] = "Invalid post ID.";
    header("Location: dashboard.php");
    exit;
}

// Fetch post from database
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post || $post['user_id'] !== $_SESSION['user']['id']) {
    $_SESSION['errors']['auth'] = "Unauthorized access.";
    header("Location: dashboard.php");
    exit;
}

// Use old input if available, otherwise use existing post data
$title = $old['title'] ?? $post['title'];
$content = $old['content'] ?? $post['content'];
$image_url = $post['image_url'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update Post</title>
  <style>
    html, body {
      margin: 0;
      font-family: system-ui, sans-serif;
      background-color: #000;
      color: #fff;
      padding: 0;
      overflow-x: hidden;
    }

    .main-content {
      padding: 2rem;
      min-height: calc(100vh - 60px - 300px);
    }

    .error-message {
      color: #ff4d4f;
      font-size: 0.95rem;
      margin-top: 0.25rem;
      margin-bottom: 0.25rem;
    }

    .input-error {
      border-color: #ff4d4f !important;
    }

    .create-container {
      max-width: 800px;
      margin: 0 auto;
    }

    .header {
      text-align: center;
      margin-bottom: 2rem;
    }

    .header h1 {
      color: #00bfff;
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }

    .form-container {
      background-color: #1a1a1a;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.1);
    }

    .form-group {
      margin-bottom: 1.5rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: #00bfff;
      font-weight: bold;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #333;
      border-radius: 6px;
      background-color: #111;
      color: #fff;
      font-size: 1rem;
      box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #ffffff;
      box-shadow: 0 0 5px rgba(0, 191, 255, 0.3);
    }

    .form-group textarea {
      resize: vertical;
      min-height: 120px;
    }

    .button-group {
      display: flex;
      gap: 1rem;
      justify-content: flex-end;
      margin-top: 2rem;
    }

    .btn {
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      text-align: center;
      transition: background-color 0.3s ease;
      min-width: 140px;
      box-sizing: border-box;
    }

    .btn-primary {
      background-color: #00bfff;
      color: #000;
    }

    .btn-primary:hover {
      background-color: #009acd;
    }

    .btn-secondary {
      background-color: #333;
      color: #fff;
    }

    .btn-secondary:hover {
      background-color: #444;
    }

    .character-count {
      color: #666;
      font-size: 0.9rem;
      text-align: right;
      margin-top: 0.25rem;
    }

    @media (max-width: 600px) {
      .main-content {
        padding: 1rem;
      }

      .form-container {
        padding: 1.5rem;
      }

      .button-group {
        flex-direction: column;
        align-items: stretch;
      }

      .btn {
        width: 100%;
        min-width: 0;
        margin: 0;
      }
    }
  </style>
</head>

<body>

  <?php include 'includes/navbar.php'; ?>
  <div class="main-content">
    <div class="create-container">
      <div class="header">
        <h1>Update Post</h1>
        <p>Edit your post and keep it fresh</p>
      </div>

      <div class="form-container">
        <form method="POST" action="actions/update_post_action.php" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="id" value="<?= $post_id ?>">

          <!-- Title -->
          <div class="form-group">
            <label for="title">Post Title *</label>
            <input 
              type="text" 
              id="title" 
              name="title" 
              maxlength="200" 
              placeholder="Enter your post title..." 
              value="<?= htmlspecialchars($title) ?>"
              class="<?= isset($errors['title']) ? 'input-error' : '' ?>"
            >
            <?php if (isset($errors['title'])): ?>
              <div class="error-message"><?= $errors['title'] ?></div>
            <?php endif; ?>
            <div class="character-count">
              <span id="titleCount"><?= strlen($title) ?></span>/200 characters
            </div>
          </div>

          <!-- Content -->
          <div class="form-group">
            <label for="content">Post Content *</label>
            <textarea 
              id="content" 
              name="content" 
              placeholder="Write your post content here..." 
              rows="10"
              class="<?= isset($errors['content']) ? 'input-error' : '' ?>"
            ><?= htmlspecialchars($content) ?></textarea>
            <?php if (isset($errors['content'])): ?>
              <div class="error-message"><?= $errors['content'] ?></div>
            <?php endif; ?>
            <div class="character-count">
              <span id="contentCount"><?= strlen($content) ?></span>/1000 characters
            </div>
          </div>

          <!-- Image -->
          <div class="form-group">
            <label for="image">Replace Featured Image:</label>
            <?php if ($image_url): ?>
              <p>Current Image: <strong><?= htmlspecialchars($image_url) ?></strong></p>
              <img src="uploads/<?= htmlspecialchars($image_url) ?>" alt="Current image" style="max-width: 100%; border-radius: 6px; margin-bottom: 1rem;">
            <?php endif; ?>
            <input 
              type="file" 
              name="image" 
              id="image" 
              accept="image/*"
              class="<?= isset($errors['image']) ? 'input-error' : '' ?>"
            >
            <?php if (isset($errors['image'])): ?>
              <div class="error-message"><?= $errors['image'] ?></div>
            <?php endif; ?>
          </div>

          <!-- Buttons -->
          <div class="button-group">
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Post</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script>
    const titleInput = document.getElementById('title');
    const contentInput = document.getElementById('content');
    const titleCount = document.getElementById('titleCount');
    const contentCount = document.getElementById('contentCount');

    if (titleInput && titleCount) {
      titleInput.addEventListener('input', () => {
        titleCount.textContent = titleInput.value.length;
      });
    }

    if (contentInput && contentCount) {
      contentInput.addEventListener('input', () => {
        contentCount.textContent = contentInput.value.length;
      });
    }
  </script>

  <?php
  unset($_SESSION['errors']);
  unset($_SESSION['old']);
  ?>
</body>
</html>
