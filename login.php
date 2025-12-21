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
        // Use prepared statement to prevent SQL injection
        $sql = "SELECT * FROM users WHERE email=:email";
        try {
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user["password"])) {
                // Password is correct, set session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_email"] = $user["email"];
                $_SESSION["is_admin"] = $user["is_admin"];
                $_SESSION["login_time"] = time();
                $message = "Connexion réussie pour " . htmlspecialchars($user["email"], ENT_QUOTES, 'UTF-8');
            } else {
                $message = "Email ou mot de passe incorrect";
            }
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            $message = "Erreur lors de la connexion.";
        }
    }
}

?>
<h2>Login</h2>
<?php if ($message): ?>
    <!-- Escape message to prevent XSS attacks from errors -->
    <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>
<form method="post">
    <label>Email : <input type="email" name="email" required></label><br>
    <label>Mot de passe : <input type="password" name="password" required></label><br>
    <button type="submit">Se connecter</button>
</form>
<?php include "footer.php"; ?>
