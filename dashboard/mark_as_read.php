<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('client');

$user = currentUser();
$message_id = $_POST['message_id'] ?? 0;

if ($message_id) {
    
    $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ? AND receiver_id = ?");
    $stmt->execute([$message_id, $user['id']]);
}

header("Location: messages.php");
exit;
?>