<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('client');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$client_id = $user['id']; 


$stmt = $pdo->prepare("SELECT * FROM jobs WHERE client_id = ? ORDER BY created_at DESC");
$stmt->execute([$client_id]);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);


foreach ($jobs as &$job) {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE job_id = ?");
    $countStmt->execute([$job['id']]);
    $job['applicant_count'] = $countStmt->fetchColumn();
}
?>

<div class="container mt-4">
    <h2 class="mb-4">Client Dashboard</h2>
    <p>Welcome back, <strong><?= esc($user['name']) ?></strong>!</p>

   
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h3><?= count($jobs) ?></h3>
                    <p class="card-text">Jobs Posted</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h3><?= array_sum(array_column($jobs, 'applicant_count')) ?></h3>
                    <p class="card-text">Total Applicants</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <a href="messages.php" class="btn btn-primary">View Messages</a>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">My Posted Jobs</h4>
            <a href="jobs_create.php" class="btn btn-success">Post New Job</a>
        </div>
        <div class="card-body">
            <?php if (empty($jobs)): ?>
                <div class="alert alert-info">
                    <p class="mb-0">You haven't posted any jobs yet. Click "Post New Job" to get started!</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Category</th>
                                <th>Budget</th>
                                <th>Date Posted</th>
                                <th>Applicants</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td><?= esc($job['title']) ?></td>
                                    <td><?= esc($job['category']) ?></td>
                                    <td>Ksh <?= number_format($job['budget'], 2) ?></td>
                                    <td><?= date('M j, Y', strtotime($job['created_at'])) ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?= $job['applicant_count'] ?> applicants</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $job['status'] == 'open' ? 'success' : 'secondary' ?>">
                                            <?= ucfirst($job['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="view_applicants.php?job_id=<?= $job['id'] ?>" class="btn btn-sm btn-primary">View Applicants</a>
                                            <a href="jobs_edit.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="jobs_delete.php?id=<?= $job['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this job?')">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>