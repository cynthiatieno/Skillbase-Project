<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('client');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$job_id = $_GET['job_id'] ?? 0;


$alert = '';
if (isset($_SESSION['success'])) {
    $alert = '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    $alert = '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}

// Verify job belongs to this client
$jobStmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ? AND client_id = ?");
$jobStmt->execute([$job_id, $user['id']]);
$job = $jobStmt->fetch(PDO::FETCH_ASSOC);

if (!$job) {
    $_SESSION['error'] = "Job not found or you don't have permission to view applicants.";
    header("Location: client.php");
    exit;
}

// Fetch applicants for this job
$stmt = $pdo->prepare("
    SELECT a.*, 
           u.id as user_id, 
           u.name, 
           u.email, 
           u.profile_pic, 
           p.title as portfolio_title, 
           p.description as portfolio_desc
    FROM applications a 
    JOIN users u ON a.itpro_id = u.id 
    LEFT JOIN portfolios p ON u.id = p.user_id 
    WHERE a.job_id = ?
");
$stmt->execute([$job_id]);
$applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Applicants for: <?= esc($job['title']) ?></h2>
        <a href="client.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
    
    
    <?php if ($alert) echo $alert; ?>
    
    <!-- Job Info -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Job Details</h5>
            <p><strong>Category:</strong> <?= esc($job['category']) ?></p>
            <p><strong>Budget:</strong> Ksh <?= number_format($job['budget'], 2) ?></p>
            <p><strong>Description:</strong> <?= esc($job['description']) ?></p>
        </div>
    </div>
    
    <?php if (empty($applicants)): ?>
        <div class="alert alert-info text-center">
            <h5>No Applicants Yet</h5>
            <p class="mb-0">IT professionals who apply for this job will appear here.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($applicants as $applicant): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <!-- Applicant Header -->
                            <div class="d-flex align-items-center mb-3">
                                <?php if (!empty($applicant['profile_pic'])): ?>
                                    <img src="../<?= esc($applicant['profile_pic']) ?>" 
                                         alt="Profile Picture" 
                                         style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;" 
                                         class="me-3">
                                <?php else: ?>
                                    <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                         style="width: 60px; height: 60px;">
                                        <span class="text-white"><?= strtoupper(substr($applicant['name'], 0, 1)) ?></span>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h5 class="card-title mb-1"><?= esc($applicant['name']) ?></h5>
                                    <p class="text-muted mb-0"><?= esc($applicant['email']) ?></p>
                                </div>
                            </div>
                            
                            <!-- Portfolio Info -->
                            <?php if (!empty($applicant['portfolio_title'])): ?>
                                <div class="mb-2">
                                    <strong>Portfolio:</strong> 
                                    <span><?= esc($applicant['portfolio_title']) ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Cover Letter -->
                            <?php if (!empty($applicant['cover_letter'])): ?>
                                <div class="mb-3">
                                    <strong>Cover Letter:</strong>
                                    <p class="mt-1"><?= nl2br(esc($applicant['cover_letter'])) ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Action Buttons -->
                            <div class="d-flex gap-2 mt-3">
                                <!-- View Full Profile -->
                                <a href="view_profile.php?user_id=<?= $applicant['user_id'] ?>&job_id=<?= $job_id ?>" 
                                   class="btn btn-primary btn-sm" 
                                   target="_blank">
                                    👤 View Profile
                                </a>
                                
                                <!-- Message Applicant -->
                                <a href="message_applicant.php?applicant_id=<?= $applicant['user_id'] ?>&job_id=<?= $job_id ?>" 
                                   class="btn btn-success btn-sm">
                                    💬 Message
                                </a>
                            </div>
                        </div>
                        <div class="card-footer">
                            <small class="text-muted">
                                Applied on: <?= date('M j, Y', strtotime($applicant['applied_at'] ?? 'now')) ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="mt-3">
            <p class="text-muted">
                <small>Total applicants: <?= count($applicants) ?></small>
            </p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>