<?php
// Start the current session.
session_start();

// Remove all session information.
$_SESSION = array();

// Destroy the session.
session_destroy();

// Redirect the visitor to the login page.
header("Location: login.php");
exit();
?>
