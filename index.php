<?php 

error_reporting(E_ALL);
ini_set("display_errors", 1);

session_start();

require_once './config/db.php';
require_once './actions/get_posts.php';

// Fetch all posts (no user filter)
$posts = getPosts($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Home</title>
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

    header {
      text-align: center;
      margin-bottom: 2rem;
    }

    header h1 {
      color: #00bfff;
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }

    .post-list {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
      max-width: 800px;
      margin: 0 auto;
    }

    .post-card {
      background-color: #1a1a1a;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 191, 255, 0.1);
    }

    .post-card h2 {
      color: #00bfff;
      margin-bottom: 0.5rem;
      font-size: 1.25rem;
    }

    .post-card p {
      color: #ccc;
      line-height: 1.6;
    }

    .post-image {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 1rem;
      background-color: #333;
    }

    .post-image-placeholder {
      width: 100%;
      height: 200px;
      background-color: #333;
      border-radius: 8px;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #666;
      font-size: 0.9rem;
    }

    .read-more {
      display: inline-block;
      margin-top: 1rem;
      color: #00bfff;
      text-decoration: none;
      font-weight: bold;
      cursor: pointer;
      background: none;
      border: none;
      padding: 0;
      font: inherit;
    }

    .read-more:hover {
      text-decoration: underline;
    }

    @media (max-width: 600px) {
      .main-content {
        padding: 1rem;
    }
  }
  </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="main-content">
  <header>
    <h1>Welcome to Blog App</h1>
    <p>Explore recent blog posts from our blog app</p>
  </header>

  <section class="post-list">
    <?php if (count($posts) > 0): ?>
      <?php foreach ($posts as $index => $post): ?>
        <?php
          $postId = $post['id'];
          $title = htmlspecialchars($post['title']);
          $content = htmlspecialchars($post['content']);
          $excerpt = strlen($content) > 150 ? substr($content, 0, 150) . '...' : $content;
          $image = $post['image_url'] ? "uploads/" . htmlspecialchars($post['image_url']) : null;
          $contentId = "post-content-" . $index;
          $titleId = "post-title-" . $index;
        ?>
        <article class="post-card" aria-labelledby="<?= $titleId ?>">
          <?php if ($image): ?>
            <img src="<?= $image ?>" alt="Post image" class="post-image">
          <?php else: ?>
            <div class="post-image-placeholder" aria-label="No image">No image</div>
          <?php endif; ?>

          <h2 id="<?= $titleId ?>"><?= $title ?></h2>
          <p><?= $excerpt ?></p>

          <?php if (strlen($content) > 150): ?>
            <button type="button" class="read-more" aria-expanded="false" aria-controls="<?= $contentId ?>"
              onclick="
                const content = document.getElementById('<?= $contentId ?>');
                const btn = this;
                if (content.style.display === 'block') {
                  content.style.display = 'none';
                  btn.setAttribute('aria-expanded', 'false');
                  btn.textContent = 'Read more';
                  btn.style.color = '#00bfff';
                } else {
                  content.style.display = 'block';
                  btn.setAttribute('aria-expanded', 'true');
                  btn.textContent = 'Show less';
                  btn.style.color = '#00bfff';
                }
              "
              aria-label="Read more about <?= $title ?>">
              Read more
            </button>
            <div id="<?= $contentId ?>" style="display: none;" tabindex="0">
              <p><?= $content ?></p>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align: center;">No posts available yet.</p>
    <?php endif; ?>
  </section>
</div>

<?php include 'includes/footer.php'; ?>  
</body>
</html>
