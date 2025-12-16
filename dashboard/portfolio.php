<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('it');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$success = '';
$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $links = trim($_POST['links']);
    $user_id = $user['id'];

    
    $stmt = $pdo->prepare("INSERT INTO portfolios (user_id, title, description, link, created_at) 
                           VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $title, $description, $links]);
    $portfolio_id = $pdo->lastInsertId();

    
    if (!empty($_FILES['files']['name'][0])) {
        $uploadDir = __DIR__ . '/../uploads/portfolios/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        foreach ($_FILES['files']['tmp_name'] as $index => $tmpName) {
            $errorCode = $_FILES['files']['error'][$index];

            if ($errorCode === UPLOAD_ERR_OK && is_uploaded_file($tmpName)) {
                $fileName = basename($_FILES['files']['name'][$index]);
                $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
                $uniqueName = uniqid('file_') . '.' . $fileExt;
                $filePath = $uploadDir . $uniqueName;

                if (move_uploaded_file($tmpName, $filePath)) {
                    $stmtFile = $pdo->prepare("INSERT INTO portfolio_files (portfolio_id, file_path, uploaded_at) VALUES (?, ?, NOW())");
                    $stmtFile->execute([$portfolio_id, $uniqueName]);
                }
            }
        }
    }

    
    header("Location: my_profile.php?upload=success");
    exit;
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Upload Your Portfolio</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="border p-4 rounded shadow-sm bg-light">
        <div class="mb-3">
            <label for="title" class="form-label fw-bold">Portfolio Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter your portfolio title" required>
        </div>

        <div class="mb-3">
            <label for="links" class="form-label fw-bold">Links (GitHub, LinkedIn, etc.)</label>
            <input type="text" name="links" class="form-control" placeholder="https://example.com">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Describe your work..." required></textarea>
        </div>

        <div class="mb-3">
            <label for="files" class="form-label fw-bold">Upload Work Samples</label>
            <input type="file" name="files[]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.zip">
            <small class="text-muted">You can select multiple files at once.</small>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary px-5">Upload Portfolio</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>