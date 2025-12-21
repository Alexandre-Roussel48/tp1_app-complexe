<?php
include "db.php";

$postId = $_POST["post_id"] ?? 0;
$author = $_POST["author"] ?? "Anonyme";
$content = $_POST["content"] ?? "";

// Use prepared statement to prevent SQL injection
$sql = "INSERT INTO comments (post_id, author, content, created_at) VALUES (:post_id, :author, :content, datetime('now'))";
try {
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':post_id', $postId, PDO::PARAM_INT);
    $stmt->bindParam(':author', $author, PDO::PARAM_STR);
    $stmt->bindParam(':content', $content, PDO::PARAM_STR);
    $stmt->execute();
} catch (Exception $e) {
    // on ignore l'erreur ici
}

// SECURITY: Validate post ID is numeric to prevent open redirect
if (is_numeric($postId) && $postId > 0) {
    header("Location: view_post.php?id=" . intval($postId));
} else {
    header("Location: index.php");
}
exit;
?>
