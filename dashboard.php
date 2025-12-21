<?php
include "db.php";
include "header.php";

$userId = ($_SESSION["user_id"] ?? null);

if (!$userId) {
    echo "<p>Vous devez être connecté.</p>";
    include "footer.php";
    exit;
}

// Use prepared statement to prevent SQL injection
$stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmt->bindParam(':id', $userId, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<h2>Mon espace</h2>
<?php if ($user): ?>
    <p>ID : <?php echo $user["id"]; ?></p>
    <p>Email : <?php echo $user["email"]; ?></p>
    <p>Admin : <?php echo $user["is_admin"] ? "oui" : "non"; ?></p>
<?php else: ?>
    <p>Utilisateur introuvable.</p>
<?php endif; ?>
<?php include "footer.php"; ?>
