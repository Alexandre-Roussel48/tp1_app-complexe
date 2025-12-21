<?php
include "db.php";
include "header.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Format d'email invalide.";
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Use prepared statement to prevent SQL injection
        $sql = "INSERT INTO users (email, password, is_admin) VALUES (:email, :password, 0)";
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->execute();
            $message = "Compte créé, vous pouvez vous connecter.";
        } catch (Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            $message = "Erreur lors de la création du compte.";
        }
    }
}
?>
<h2>Inscription</h2>
<?php if ($message): ?>
    <!-- Escape message to prevent XSS attacks from errors -->
    <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>
<form method="post">
    <label>Email : <input type="email" name="email" required ></label><br>
    <label>Mot de passe : <input type="password" name="password" required ></label><br>
    <button type="submit">Créer un compte</button>
</form>
<?php include "footer.php"; ?>
