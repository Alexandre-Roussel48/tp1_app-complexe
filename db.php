<?php
try {
    $db = new PDO('sqlite:/var/www/html/data.db');
    // Don't expose database errors to users
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    // Log error server-side, show generic message to user
    error_log("Database connection error: " . $e->getMessage());
    die("Erreur serveur. Veuillez réessayer plus tard.");
}
?>
