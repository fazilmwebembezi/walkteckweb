<?php
// ==========================================
// logout.php
// Handle user logout
// ==========================================
require_once 'auth.php';

// Destroy session
session_destroy();

// Clear all session variables
$_SESSION = [];

// Redirect to home
header('Location: index.php');
exit();
?>