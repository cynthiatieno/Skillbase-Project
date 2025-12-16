<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('client');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$applicant_id = $_GET['applicant_id'] ?? 0;
$job_id = $_GET['job_id'] ?? 0;


$applicantStmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
$applicantStmt->execute([$applicant_id]);
$applicant = $applicantStmt->fetch(PDO::FETCH_ASSOC);

$jobStmt = $pdo->prepare("SELECT title FROM jobs WHERE id = ? AND client_id = ?");
$jobStmt->execute([$job_id, $user['id']]);
$job = $jobStmt->fetch(PDO::FETCH_ASSOC);

if (!$applicant || !$job) {
    $_SESSION['error'] = "Invalid applicant or job.";
    header("Location: client.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body = trim($_POST['body']);
    
    if (!empty($body)) {
        try {
            
            $insertStmt = $pdo->prepare("
                INSERT INTO messages (sender_id, receiver_id, job_id, body, created_at) 
                VALUES (?, ?, ?, ?, NOW())
            ");
            $insertStmt->execute([$user['id'], $applicant_id, $job_id, $body]);
            
            
            $_SESSION['success'] = "Message sent successfully to " . $applicant['name'] . "!";
            header("Location: view_applicants.php?job_id=" . $job_id);
            exit;
        } catch (PDOException $e) {
            $error = "Error sending message: " . $e->getMessage();
        }
    } else {
        $error = "Please enter a message.";
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Message Applicant</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <p><strong>To:</strong> <?= esc($applicant['name']) ?> (<?= esc($applicant['email']) ?>)</p>
                        <p><strong>Regarding Job:</strong> <?= esc($job['title']) ?></p>
                    </div>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="body" class="form-label">Your Message</label>
                            <textarea class="form-control" id="body" name="body" rows="8" 
                                      placeholder="Type your message to the applicant. You can discuss their application, ask for more information, or schedule an interview."
                                      required></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                📨 Send Message
                            </button>
                            <a href="view_applicants.php?job_id=<?= $job_id ?>" class="btn btn-secondary">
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