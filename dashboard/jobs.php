<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('it');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$user_id = $user['id'];


try {
    $applied_jobs_stmt = $pdo->prepare("SELECT job_id FROM applications WHERE itpro_id = ?");
    $applied_jobs_stmt->execute([$user_id]);
    $applied_jobs = $applied_jobs_stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $applied_jobs = [];
}


$stmt = $pdo->prepare("
    SELECT j.*, u.name as client_name 
    FROM jobs j 
    JOIN users u ON j.client_id = u.id 
    WHERE j.status = 'open' 
    ORDER BY j.created_at DESC
");
$stmt->execute();
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2 class="mb-4">Browse Available Jobs</h2>
    
    <?php if (empty($jobs)): ?>
        <div class="alert alert-info text-center">
            <h5>No Jobs Available</h5>
            <p class="mb-0">There are no open jobs at the moment. Please check back later.</p>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($jobs as $job): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0"><?= esc($job['title']) ?></h5>
                            <?php if (in_array($job['id'], $applied_jobs)): ?>
                                <span class="badge bg-success">Applied</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><strong>Category:</strong> <?= esc($job['category']) ?></p>
                            
                            <?php if (!empty($job['budget'])): ?>
                                <p class="card-text"><strong>Budget:</strong> Ksh <?= number_format($job['budget'], 2) ?></p>
                            <?php endif; ?>
                            
                            <p class="card-text"><strong>Client:</strong> <?= esc($job['client_name']) ?></p>
                            
                            <p class="card-text"><strong>Description:</strong><br><?= nl2br(esc($job['description'])) ?></p>
                            
                            <p class="card-text">
                                <small class="text-muted">
                                    Posted on: <?= date('M j, Y', strtotime($job['created_at'])) ?>
                                </small>
                            </p>
                        </div>
                        <div class="card-footer">
                            <?php if (in_array($job['id'], $applied_jobs)): ?>
                                <button class="btn btn-success btn-sm" disabled>Already Applied</button>
                            <?php else: ?>
                                <a href="apply_job.php?job_id=<?= $job['id'] ?>" class="btn btn-primary btn-sm">Apply Now</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="mt-3">
            <p class="text-muted">
                <small>Found <?= count($jobs) ?> open job(s)</small>
            </p>
        </div>
    <?php endif; ?>
    
    <div class="mt-4">
        <a href="it.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>