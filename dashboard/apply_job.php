<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('it');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$user_id = $user['id'];
$job_id = $_GET['job_id'] ?? 0;

if (empty($job_id)) {
    $_SESSION['error'] = "No job specified.";
    header("Location: jobs.php");
    exit;
}


try {
    $stmt = $pdo->prepare("
        SELECT j.*, u.name as client_name 
        FROM jobs j 
        JOIN users u ON j.client_id = u.id 
        WHERE j.id = ? AND j.status = 'open'
    ");
    $stmt->execute([$job_id]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $_SESSION['error'] = "Error fetching job details.";
    header("Location: jobs.php");
    exit;
}

if (!$job) {
    $_SESSION['error'] = "Job not found or no longer available.";
    header("Location: jobs.php");
    exit;
}


try {
    $checkStmt = $pdo->prepare("SELECT id FROM applications WHERE itpro_id = ? AND job_id = ?");
    $checkStmt->execute([$user_id, $job_id]);
    $already_applied = $checkStmt->fetch();
} catch (PDOException $e) {
    $already_applied = false;
}

if ($already_applied) {
    $_SESSION['error'] = "You have already applied for this job.";
    header("Location: jobs.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cover_letter = trim($_POST['cover_letter'] ?? '');
    
    if (empty($cover_letter)) {
        $error = "Please write a cover letter explaining why you're suitable for this job.";
    } else {
        try {
            
            $stmt = $pdo->prepare("
                INSERT INTO applications (itpro_id, job_id, cover_letter, applied_at) 
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$user_id, $job_id, $cover_letter]);
            
            $_SESSION['success'] = "Application submitted successfully!";
            header("Location: jobs.php");
            exit;
            
        } catch (PDOException $e) {
            $error = "Error submitting application: " . $e->getMessage();
        }
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Apply for Job</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                  
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($job['title']) ?></h5>
                            <p><strong>Category:</strong> <?= esc($job['category']) ?></p>
                            <?php if (!empty($job['budget'])): ?>
                                <p><strong>Budget:</strong> Ksh <?= number_format($job['budget'], 2) ?></p>
                            <?php endif; ?>
                            <p><strong>Client:</strong> <?= esc($job['client_name']) ?></p>
                            <p><strong>Description:</strong><br><?= nl2br(esc($job['description'])) ?></p>
                        </div>
                    </div>
                    
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="cover_letter" class="form-label">Cover Letter *</label>
                            <textarea class="form-control" id="cover_letter" name="cover_letter" 
                                      rows="8" 
                                      placeholder="Introduce yourself and explain why you are the best candidate for this job. Mention your relevant skills and experience."
                                      required><?= htmlspecialchars($_POST['cover_letter'] ?? '') ?></textarea>
                            <small class="text-muted">
                                Your portfolio and profile information will be automatically shared with the client.
                            </small>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Submit Application</button>
                            <a href="jobs.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>