<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('it');

$user = currentUser();

if (!empty($user['profile_pic'])) {
    $filePath = __DIR__ . '/../' . $user['profile_pic'];

    
    if (file_exists($filePath)) {
        @unlink($filePath);
    }

    
    $stmt = $pdo->prepare("UPDATE users SET profile_pic = NULL WHERE id = ?");
    $stmt->execute([$user['id']]);

    
    $_SESSION['user']['profile_pic'] = null;
    $_SESSION['success'] = "Profile picture deleted successfully!";
} else {
    $_SESSION['error'] = "No profile picture to delete.";
}

header('Location: my_profile.php');
exit;
