<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('it');

$user = currentUser();
$user_id = $user['id'];

if (isset($_GET['id'])) {
    $portfolio_id = $_GET['id'];
    
    
    $stmt = $pdo->prepare("SELECT * FROM portfolios WHERE id = ? AND user_id = ?");
    $stmt->execute([$portfolio_id, $user_id]);
    $portfolio = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($portfolio) {
        
        $stmt = $pdo->prepare("SELECT * FROM portfolio_files WHERE portfolio_id = ?");
        $stmt->execute([$portfolio_id]);
        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        
        foreach ($files as $file) {
            $file_path = __DIR__ . '/../uploads/portfolios/' . basename($file['file_path']);
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        
        $stmt = $pdo->prepare("DELETE FROM portfolio_files WHERE portfolio_id = ?");
        $stmt->execute([$portfolio_id]);
        
        
        $stmt = $pdo->prepare("DELETE FROM portfolios WHERE id = ?");
        $stmt->execute([$portfolio_id]);
        
        $_SESSION['success'] = "Portfolio and all files deleted successfully!";
    } else {
        $_SESSION['error'] = "Portfolio not found or you don't have permission to delete it!";
    }
} else {
    $_SESSION['error'] = "No portfolio specified for deletion!";
}


header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
header("Location: my_profile.php");
exit;
?>