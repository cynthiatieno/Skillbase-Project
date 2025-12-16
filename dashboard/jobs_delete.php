<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('client');

$user = currentUser();
$job_id = $_GET['id'] ?? 0;


$stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ? AND client_id = ?");
$stmt->execute([$job_id, $user['id']]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    $_SESSION['error'] = "Job not found or you don't have permission to delete it.";
} else {
    try {
        
        $deleteApps = $pdo->prepare("DELETE FROM applications WHERE job_id = ?");
        $deleteApps->execute([$job_id]);
        
        
        $deleteJob = $pdo->prepare("DELETE FROM jobs WHERE id = ?");
        $deleteJob->execute([$job_id]);
        
        $_SESSION['success'] = "Job deleted successfully!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error deleting job: " . $e->getMessage();
    }
}

header("Location: client.php");
exit;