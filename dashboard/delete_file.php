<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('it');

$user = currentUser();
$user_id = $user['id'];

if (isset($_GET['id'])) {
    $file_id = $_GET['id'];
    
   
    $stmt = $pdo->prepare("SELECT * FROM portfolio_files WHERE id = ? AND portfolio_id IN (SELECT id FROM portfolios WHERE user_id = ?)");
    $stmt->execute([$file_id, $user_id]);
    $file = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($file) {
        
        $file_path = __DIR__ . '/../uploads/portfolios/' . basename($file['file_path']);
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        
        $stmt = $pdo->prepare("DELETE FROM portfolio_files WHERE id = ?");
        $stmt->execute([$file_id]);
        
        $_SESSION['success'] = "File deleted successfully!";
    } else {
        $_SESSION['error'] = "File not found or you don't have permission to delete it!";
    }
} else {
    $_SESSION['error'] = "No file specified for deletion!";
}


header("Location: my_profile.php");
exit;
?>