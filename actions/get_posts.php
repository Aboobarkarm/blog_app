<?php
require_once './config/db.php';

 // Fetch posts for a specific user.


function getPosts(PDO $pdo, ?int $user_id = null): array {
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT id, title, content, image_url, created_at FROM posts WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
    } else {
        $stmt = $pdo->query("SELECT id, title, content, image_url, created_at FROM posts ORDER BY created_at DESC");
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
