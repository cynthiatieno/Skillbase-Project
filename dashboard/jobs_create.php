<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('client');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $client_id = $user['id']; 
    
    
    $budget = isset($_POST['budget']) ? trim($_POST['budget']) : null;
    
   
    if (empty($title) || empty($description) || empty($category)) {
        $error = "Title, description, and category are required!";
    } elseif (!empty($budget) && (!is_numeric($budget) || $budget <= 0)) {
        $error = "Please enter a valid budget amount!";
    } else {
        try {
            
            $stmt = $pdo->prepare("
                INSERT INTO jobs (client_id, title, description, budget, category, created_at) 
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$client_id, $title, $description, $budget, $category]);
            
            $_SESSION['success'] = "Job posted successfully!";
            header("Location: client.php");
            exit;
            
        } catch (PDOException $e) {
            $error = "Error posting job: " . $e->getMessage();
        }
    }
}
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Post New Job</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
                        <?php unset($_SESSION['success']); ?>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="title" class="form-label">Job Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?= $_POST['title'] ?? '' ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">Job Category *</label>
                            <select class="form-control" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Web Development">Web Development</option>
                                <option value="Mobile Development">Mobile Development</option>
                                <option value="Graphic Design">Graphic Design</option>
                                <option value="Network Administration">Network Administration</option>
                                <option value="Database Administration">Database Administration</option>
                                <option value="IT Support">IT Support</option>
                                <option value="Software Engineering">Software Engineering</option>
                                <option value="Data Analysis">Data Analysis</option>
                                <option value="Cyber Security">Cyber Security</option>
                                <option value="Digital Marketing">Digital Marketing</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="budget" class="form-label">Budget (Ksh)</label>
                            <input type="number" class="form-control" id="budget" name="budget" 
                                   value="<?= $_POST['budget'] ?? '' ?>" min="0" step="0.01" placeholder="Optional">
                            <small class="text-muted">Leave empty if budget is negotiable</small>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Job Description *</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="6" placeholder="Describe the job requirements, skills needed, project details..." required><?= $_POST['description'] ?? '' ?></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Post Job</button>
                            <a href="client.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>