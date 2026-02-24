<?php
/**
 * Admin - Delete User
 * Only admins can delete users
 */
require_once '../components/auth.php';
require_once '../components/pdo.php';

requireAdmin();

$user_id = intval($_GET['id'] ?? 0);

if ($user_id <= 0) {
    header("Location: admin_users.php");
    exit;
}

try {
    // Fetch user to verify it exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        header("Location: admin_users.php");
        exit;
    }
    
    // Don't allow deleting the current logged-in admin (security)
    if ($user_id === $_SESSION['user_id']) {
        header("Location: admin_users.php?error=cannot_delete_self");
        exit;
    }
    
    // Delete the user
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    
    header("Location: admin_users.php?msg=user_deleted");
    exit;
    
} catch (PDOException $e) {
    header("Location: admin_users.php?error=delete_failed");
    exit;
}
?>
