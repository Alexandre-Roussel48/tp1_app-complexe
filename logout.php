<?php
session_start();

// Clear the SESSION cookie
setcookie(session_name(), '', time() - 3600);

// Clear the SESSION
session_destroy();
header("Location: index.php");
exit;
?>