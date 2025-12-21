<?php
include "db.php";
include "header.php";

if (!isset($_SESSION["user_id"])) {
    echo "<p>Vous devez être connecté pour créer un article.</p>";
    include "footer.php";
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"] ?? "";
    $content = $_POST["content"] ?? "";
    $authorId = $_SESSION["user_id"];

    // Use prepared statement to prevent SQL injection
    $sql = "INSERT INTO posts (author_id, title, content, created_at) VALUES (:author_id, :title, :content, datetime('now'))";
    try {
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':author_id', $authorId, PDO::PARAM_INT);
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':content', $content, PDO::PARAM_STR);
        $stmt->execute();
        $message = "Article créé.";
    } catch (Exception $e) {
        error_log("Post creation error: " . $e->getMessage());
        $message = "Erreur lors de la création de l'article.";
    }
}
?>
<h2>Nouvel article</h2>
<?php if ($message): ?>
    <p><?php echo $message; ?></p>
<?php endif; ?>
<form method="post">
    <label>Titre : <input type="text" name="title"></label><br>
    <label>Contenu :</label><br>
    <textarea name="content" rows="6" cols="60"></textarea><br>
    <button type="submit">Publier</button>
</form>
<?php include "footer.php"; ?>
