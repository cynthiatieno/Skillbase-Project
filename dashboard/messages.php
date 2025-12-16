<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('client');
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
           u_sender.name as sender_name,
           u_receiver.name as receiver_name,
           j.title as job_title,
           CASE 
               WHEN m.sender_id = ? THEN 'sent'
               ELSE 'received'
           END as message_type
    FROM messages m 
    LEFT JOIN users u_sender ON m.sender_id = u_sender.id 
    LEFT JOIN users u_receiver ON m.receiver_id = u_receiver.id 
    LEFT JOIN jobs j ON m.job_id = j.id 
    WHERE m.sender_id = ? OR m.receiver_id = ?
    ORDER BY m.created_at DESC
");
$stmt->execute([$user_id, $user_id, $user_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2 class="mb-4">My Messages</h2>
    
    
    <?php if ($alert) echo $alert; ?>
    
    <?php if (empty($messages)): ?>
        <div class="alert alert-info text-center">
            <h5>No Messages</h5>
            <p class="mb-0">You don't have any messages yet.</p>
        </div>
    <?php else: ?>
        
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <?php 
                        $sent_count = array_filter($messages, function($msg) use ($user_id) {
                            return $msg['sender_id'] == $user_id;
                        });
                        ?>
                        <h3><?= count($sent_count) ?></h3>
                        <p class="card-text">Messages Sent</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-body">
                        <?php 
                        $received_count = array_filter($messages, function($msg) use ($user_id) {
                            return $msg['receiver_id'] == $user_id;
                        });
                        ?>
                        <h3><?= count($received_count) ?></h3>
                        <p class="card-text">Messages Received</p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="row">
            <div class="col-md-12">
                <?php foreach ($messages as $message): ?>
                    <div class="card mb-3 <?= $message['message_type'] == 'received' ? 'border-success' : '' ?>">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">
                                    <?php if ($message['message_type'] == 'sent'): ?>
                                        📤 To: <?= esc($message['receiver_name']) ?>
                                    <?php else: ?>
                                        📥 From: <?= esc($message['sender_name']) ?>
                                    <?php endif; ?>
                                </h5>
                                <div class="text-end">
                                    <span class="badge bg-<?= $message['message_type'] == 'sent' ? 'primary' : 'success' ?>">
                                        <?= ucfirst($message['message_type']) ?>
                                    </span>
                                    <small class="text-muted ms-2">
                                        <?= date('M j, Y g:i A', strtotime($message['created_at'])) ?>
                                    </small>
                                </div>
                            </div>
                            
                            <?php if (!empty($message['job_title'])): ?>
                                <p class="mb-2"><strong>Job:</strong> <?= esc($message['job_title']) ?></p>
                            <?php endif; ?>
                            
                            <p class="card-text"><?= nl2br(esc($message['body'])) ?></p>
                            
                            <?php if ($message['message_type'] == 'received' && !$message['is_read']): ?>
                                
                                <form method="POST" action="mark_as_read.php" class="d-inline">
                                    <input type="hidden" name="message_id" value="<?= $message['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        Mark as Read
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="mt-3">
            <p class="text-muted">
                <small>Total messages: <?= count($messages) ?> (<?= count($sent_count) ?> sent, <?= count($received_count) ?> received)</small>
            </p>
        </div>
    <?php endif; ?>
    
    <div class="mt-4">
        <a href="client.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>