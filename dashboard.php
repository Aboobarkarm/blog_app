<?php
session_start();
require_once './config/db.php';
require_once './actions/get_posts.php';

// Check if user is logged in
if (!isset($_SESSION['user']['id'])) {
  header("Location: login_form.php");
  exit;
}

$user_id = $_SESSION['user']['id'];
$first_name = explode(' ', $_SESSION['user']['name'])[0];

// Fetch posts for the logged-in user
$posts = getPosts($pdo, $user_id);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard</title>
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

    .dashboard-container {
      max-width: 1000px;
      margin: 0 auto;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
    }

    .header h2 {
      color: #00bfff;
    }

    .create-btn {
      background-color: #00bfff;
      color: #000;
      padding: 0.6rem 1rem;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
    }

    .create-btn:hover {
      background-color: #009acd;
    }

    .post-list {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .post-item {
      background-color: #1a1a1a;
      padding: 1rem;
      border-radius: 8px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      cursor: pointer;
      gap: 1rem;
    }

    .post-thumbnail {
      width: 80px;
      height: 60px;
      object-fit: cover;
      border-radius: 6px;
      background-color: #333;
      flex-shrink: 0;
    }

    .post-thumbnail-placeholder {
      width: 80px;
      height: 60px;
      background-color: #333;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #666;
      font-size: 0.7rem;
      text-align: center;
      flex-shrink: 0;
    }

    .post-item a {
      text-decoration: none;
      color: inherit;
      display: block;
      flex: 1;
    }

    .post-info h3 {
      margin: 0;
      color: #00bfff;
    }

    .post-info p {
      margin: 0.5rem 0 0 0;
      color: #ccc;
      font-size: 0.95rem;
    }

    .read-more {
      color: #00bfff;
      font-weight: bold;
      text-decoration: none;
    }

    .read-more:hover {
      text-decoration: underline;
    }

    .menu-toggle {
      background: none;
      border: none;
      font-size: 1.5rem;
      color: #00bfff;
      cursor: pointer;
      margin-left: 1rem;
    }

    .menu-dialog {
      position: absolute;
      top: 3rem;
      right: 1rem;
      background-color: #111;
      border: 1px solid #333;
      border-radius: 8px;
      display: none;
      flex-direction: column;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.2);
      z-index: 100;
    }

    .menu-dialog a {
      padding: 0.75rem 1rem;
      text-decoration: none;
      color: #00bfff;
      font-weight: bold;
    }

    .menu-dialog a:hover {
      background-color: #222;
    }

    @media (max-width: 600px) {
      .main-content {
        padding: 1rem;
      }

      .header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }

      .post-item {
    flex-direction: column;
    align-items: flex-start;
    position: relative;
  }

  .post-thumbnail,
  .post-thumbnail-placeholder {
    width: 100%;
    height: auto;
  }

  .menu-toggle {
    position: absolute;
  top: 0.5rem;
  right: 0.5rem;
  background: none;
  border: none;
  font-size: 1.5rem;
  color: #00bfff;
  cursor: pointer;
  z-index: 10;
  }
    }

    .message-box {
  margin-bottom: 1.5rem;
}

.success-message,
.error-message {
  padding: 1rem;
  border-radius: 6px;
  font-weight: bold;
  margin-bottom: 1rem;
}

.success-message {
  background-color: #004d40;
  color: #00ffcc;
  border: 1px solid #00ffcc;
}

.error-message {
  background-color: #400000;
  color: #ff6666;
  border: 1px solid #ff6666;
}

  </style>
</head>

<body>

  <?php include 'includes/navbar.php'; ?>

  <div class="main-content">
    <div class="dashboard-container">
      <?php if (isset($_SESSION['success_message']) || isset($_SESSION['error_message'])): ?>
        <div class="message-box">
          <?php if (isset($_SESSION['success_message'])): ?>
            <div class="success-message"><?= htmlspecialchars($_SESSION['success_message']) ?></div>
            <?php unset($_SESSION['success_message']); ?>
          <?php endif; ?>

          <?php if (isset($_SESSION['error_message'])): ?>
            <div class="error-message"><?= htmlspecialchars($_SESSION['error_message']) ?></div>
            <?php unset($_SESSION['error_message']); ?>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="header">
        <h2>Welcome, <?= htmlspecialchars($first_name) ?> 👋</h2>
        <a href="create_post_form.php" class="create-btn">+ Create Post</a>
      </div>

      <div class="post-list">
        <?php if (count($posts) > 0): ?>
          <?php foreach ($posts as $index => $post): ?>
            <?php
            $postId = $post['id'];
            $title = htmlspecialchars($post['title']);
            $content = htmlspecialchars($post['content']);
            $excerpt = strlen($content) > 120 ? substr($content, 0, 120) . '...' : $content;
            $image = $post['image_url'] ? "uploads/" . htmlspecialchars($post['image_url']) : null;
            $menuId = "postMenu" . $index;
            ?>
            <div class="post-item" onclick="window.location.href='details.php?id=<?= $postId ?>'" tabindex="0"
              aria-labelledby="post-title-<?= $postId ?>">
              <?php if ($image): ?>
                <img src="<?= $image ?>" alt="Post image" class="post-thumbnail">
              <?php else: ?>
                <div class="post-thumbnail-placeholder">No image</div>
              <?php endif; ?>

              <a href="details.php?id=<?= $postId ?>" onclick="event.stopPropagation();">
                <div class="post-info">
                  <h3 id="post-title-<?= $postId ?>"><?= $title ?></h3>
                  <p><?= $excerpt ?>     <?php if (strlen($content) > 120): ?><a href="details.php?id=<?= $postId ?>"
                        class="read-more" onclick="event.stopPropagation();">Read more</a><?php endif; ?></p>
                </div>
              </a>

              <button class="menu-toggle" onclick="event.stopPropagation(); toggleMenu('<?= $menuId ?>')"
                aria-label="Open menu for <?= $title ?>">&#8942;</button>
              <div class="menu-dialog" id="<?= $menuId ?>">
                <a href="update_post_form.php?id=<?= $postId ?>" onclick="event.stopPropagation();">Edit</a>
                <a href="delete.php?id=<?= $postId ?>"
                  onclick="event.stopPropagation(); return confirm('Are you sure you want to delete this post?')">Delete</a>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>You haven't created any posts yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>

  <script>
    function toggleMenu(menuId) {
      const menu = document.getElementById(menuId);
      menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
    }

    document.addEventListener('click', function (event) {
      const menus = document.querySelectorAll('.menu-dialog');
      const toggleBtns = document.querySelectorAll('.menu-toggle');

      let clickedOnMenu = false;
      let clickedOnToggle = false;

      menus.forEach(menu => {
        if (menu.contains(event.target)) clickedOnMenu = true;
      });

      toggleBtns.forEach(btn => {
        if (btn.contains(event.target)) clickedOnToggle = true;
      });

      if (!clickedOnMenu && !clickedOnToggle) {
        menus.forEach(menu => {
          menu.style.display = 'none';
        });
      }
    });
  </script>
</body>

</html>