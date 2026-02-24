<?php
/**
 * Logout Page
 * Destroys session and redirects to login
 */
require_once '../components/auth.php';

session_destroy();
header("Location: login.php?msg=logged_out");
exit;
?>
