<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('it');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$user_id = $user['id'];
$message_id = $_GET['message_id'] ?? 0;
$job_id = $_GET['job_id'] ?? 0;
$client_id = $_GET['client_id'] ?? 0;


$stmt = $pdo->prepare("
    SELECT m.*, u.name as sender_name, j.title as job_title 
    FROM messages m 
    JOIN users u ON m.sender_id = u.id 
    JOIN jobs j ON m.job_id = j.id 
    WHERE m.id = ? AND m.receiver_id = ?
");
$stmt->execute([$message_id, $user_id]);
$original_message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$original_message) {
    $_SESSION['error'] = "Message not found or you don't have permission to reply.";
    header("Location: messages_it.php");
    exit;
}


$clientStmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
$clientStmt->execute([$client_id]);
$client = $clientStmt->fetch(PDO::FETCH_ASSOC);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = trim($_POST['body']);
    
    if (empty($body)) {
        $error = "Please enter your reply message.";
    } else {
        try {
            
            $insertStmt = $pdo->prepare("
                INSERT INTO messages (sender_id, receiver_id, job_id, body, created_at) 
                VALUES (?, ?, ?, ?, NOW())
            ");
            $insertStmt->execute([$user_id, $client_id, $job_id, $body]);
            
            $_SESSION['success'] = "Reply sent successfully to " . $client['name'] . "!";
            header("Location: messages_it.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error sending reply: " . $e->getMessage();
        }
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Reply to Client</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6>Original Message</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>From:</strong> <?= esc($original_message['sender_name']) ?></p>
                            <p><strong>Job:</strong> <?= esc($original_message['job_title']) ?></p>
                            <p><strong>Message:</strong><br><?= nl2br(esc($original_message['body'])) ?></p>
                            <small class="text-muted">
                                Sent on: <?= date('M j, Y g:i A', strtotime($original_message['created_at'])) ?>
                            </small>
                        </div>
                    </div>
                    
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="body" class="form-label">Your Reply *</label>
                            <textarea class="form-control" id="body" name="body" rows="8" 
                                      placeholder="Type your reply to the client..."
                                      required></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                📨 Send Reply
                            </button>
                            <a href="messages_it.php" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>