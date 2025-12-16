<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('client');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$job_id = $_GET['id'] ?? 0;
$error = '';


if (empty($job_id)) {
    die("Error: No job ID specified.");
}


try {
    $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ? AND client_id = ?");
    $stmt->execute([$job_id, $user['id']]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching job: " . $e->getMessage());
}

if (!$job) {
    $_SESSION['error'] = "Job not found or you don't have permission to edit it.";
    header("Location: client.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $status = trim($_POST['status'] ?? 'open');
    
    
    $budget = isset($_POST['budget']) ? trim($_POST['budget']) : null;
    
    
    if (empty($title) || empty($description) || empty($category)) {
        $error = "Title, description, and category are required!";
    } elseif (!empty($budget) && (!is_numeric($budget) || $budget <= 0)) {
        $error = "Please enter a valid budget amount!";
    } else {
        try {
            $stmt = $pdo->prepare("
                UPDATE jobs 
                SET title = ?, description = ?, budget = ?, category = ?, status = ?, updated_at = NOW() 
                WHERE id = ? AND client_id = ?
            ");
            $stmt->execute([$title, $description, $budget, $category, $status, $job_id, $user['id']]);
            
            $_SESSION['success'] = "Job updated successfully!";
            header("Location: client.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error updating job: " . $e->getMessage();
        }
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Job</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="title" class="form-label">Job Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?= htmlspecialchars($job['title']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">Job Category *</label>
                            <select class="form-control" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Web Development" <?= $job['category'] == 'Web Development' ? 'selected' : '' ?>>Web Development</option>
                                <option value="Mobile Development" <?= $job['category'] == 'Mobile Development' ? 'selected' : '' ?>>Mobile Development</option>
                                <option value="Graphic Design" <?= $job['category'] == 'Graphic Design' ? 'selected' : '' ?>>Graphic Design</option>
                                <option value="Network Administration" <?= $job['category'] == 'Network Administration' ? 'selected' : '' ?>>Network Administration</option>
                                <option value="Database Administration" <?= $job['category'] == 'Database Administration' ? 'selected' : '' ?>>Database Administration</option>
                                <option value="IT Support" <?= $job['category'] == 'IT Support' ? 'selected' : '' ?>>IT Support</option>
                                <option value="Software Engineering" <?= $job['category'] == 'Software Engineering' ? 'selected' : '' ?>>Software Engineering</option>
                                <option value="Data Analysis" <?= $job['category'] == 'Data Analysis' ? 'selected' : '' ?>>Data Analysis</option>
                                <option value="Cyber Security" <?= $job['category'] == 'Cyber Security' ? 'selected' : '' ?>>Cyber Security</option>
                                <option value="Digital Marketing" <?= $job['category'] == 'Digital Marketing' ? 'selected' : '' ?>>Digital Marketing</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="budget" class="form-label">Budget (Ksh)</label>
                            <input type="number" class="form-control" id="budget" name="budget" 
                                   value="<?= $job['budget'] ?>" min="0" step="0.01" placeholder="Optional">
                            <small class="text-muted">Leave empty if budget is negotiable</small>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="open" <?= $job['status'] == 'open' ? 'selected' : '' ?>>Open</option>
                                <option value="closed" <?= $job['status'] == 'closed' ? 'selected' : '' ?>>Closed</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Job Description *</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="6" required><?= htmlspecialchars($job['description']) ?></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Job</button>
                            <a href="client.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>