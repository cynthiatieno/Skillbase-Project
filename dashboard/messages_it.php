<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('it');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$user_id = $user['id'];


$alert = '';
if (isset($_SESSION['success'])) {
    $alert = '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    $alert = '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}


$stmt = $pdo->prepare("
    SELECT m.*, 
           u.name as sender_name, 
           u.role as sender_role, 
           j.title as job_title,
           j.id as job_id
    FROM messages m 
    LEFT JOIN users u ON m.sender_id = u.id 
    LEFT JOIN jobs j ON m.job_id = j.id 
    WHERE m.receiver_id = ? 
    ORDER BY m.created_at DESC
");
$stmt->execute([$user_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);


if (!empty($messages)) {
    $updateStmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE receiver_id = ? AND is_read = 0");
    $updateStmt->execute([$user_id]);
}
?>

<div class="container mt-4">
    <h2 class="mb-4">My Messages</h2>
    
    
    <?php if ($alert) echo $alert; ?>
    
    <?php if (empty($messages)): ?>
        <div class="alert alert-info text-center">
            <h5>No Messages Yet</h5>
            <p class="mb-0">When clients message you about your job applications, you'll see them here.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-12">
                <?php foreach ($messages as $message): ?>
                    <div class="card mb-3 <?php echo $message['is_read'] ? '' : 'border-primary bg-light'; ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">
                                    Regarding: <?= esc($message['job_title'] ?? 'General Message') ?>
                                </h5>
                                <div class="text-end">
                                    <small class="text-muted">
                                        <?= date('M j, Y g:i A', strtotime($message['created_at'])) ?>
                                    </small>
                                    <?php if (!$message['is_read']): ?>
                                        <span class="badge bg-primary ms-2">New</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <p class="card-text"><?= nl2br(esc($message['body'])) ?></p>
                            
                            <div class="mt-3">
                                <small class="text-muted">
                                    <strong>From:</strong> 
                                    <?= esc($message['sender_name']) ?> 
                                    (<?= ucfirst(esc($message['sender_role'])) ?>)
                                    
                                    <?php if (!empty($message['job_title'])): ?>
                                        • <strong>Job:</strong> <?= esc($message['job_title']) ?>
                                    <?php endif; ?>
                                </small>
                            </div>

                            
                            <div class="mt-3">
                                <a href="reply_message.php?message_id=<?= $message['id'] ?>&job_id=<?= $message['job_id'] ?>&client_id=<?= $message['sender_id'] ?>" 
                                   class="btn btn-success btn-sm">
                                    💬 Reply to Client
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="mt-3">
            <p class="text-muted">
                <small>Found <?= count($messages) ?> message(s)</small>
            </p>
        </div>
    <?php endif; ?>
    
    <div class="mt-4">
        <a href="it.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>