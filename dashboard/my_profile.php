<?php

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

require_once __DIR__ . '/../includes/functions.php';
requireRole('it');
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


$stmt = $pdo->prepare("SELECT * FROM portfolios WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$user_id]);
$portfolio = $stmt->fetch(PDO::FETCH_ASSOC);


$files = [];
if ($portfolio) {
    $fstmt = $pdo->prepare("SELECT * FROM portfolio_files WHERE portfolio_id = ?");
    $fstmt->execute([$portfolio['id']]);
    $files = $fstmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_file_url($filename) {
    if (empty($filename)) return '';
    return '../uploads/portfolios/' . basename($filename);
}

function file_exists_on_server($filename) {
    if (empty($filename)) return false;
    $file_path = __DIR__ . '/../uploads/portfolios/' . basename($filename);
    return file_exists($file_path);
}
?>


<div class="container mt-5" style="max-width: 900px;">
  <h2 class="text-center mb-4">My Profile</h2>

  <?php if ($alert) echo $alert; ?>

  <div class="card shadow-sm p-4 bg-white">
    <div class="row align-items-center">
      
      <div class="col-md-4 text-center mb-3 mb-md-0">
        <?php if (!empty($user['profile_pic'])): ?>
            <img src="../<?= htmlspecialchars($user['profile_pic']); ?>" 
                 alt="Profile Picture" 
                 style="width:180px; height:180px; border-radius:50%; object-fit:cover; border:3px solid #ddd;">
        <?php else: ?>
            <img src="../uploads/default.png" 
                 alt="Default Profile Picture" 
                 style="width:180px; height:180px; border-radius:50%; object-fit:cover; border:3px solid #ddd;">
        <?php endif; ?>

        <form action="update_profile_pic.php" method="POST" enctype="multipart/form-data" class="mt-3">
            <div class="mb-2">
                <input type="file" name="profile_pic" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Update Picture</button>

            <?php if (!empty($user['profile_pic'])): ?>
                <a href="delete_profile_pic.php" class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete your profile picture?');">
                   Delete Picture
                </a>
            <?php endif; ?>
        </form>
      </div>

      
      <div class="col-md-8">
        <?php if (!$portfolio): ?>
          
          <div class="text-center py-4">
            <h4 class="text-muted mb-3">No Portfolio Yet</h4>
            <p class="text-muted mb-4">You haven't created your portfolio yet. Click the button below to get started!</p>
            <a href="portfolio.php" class="btn btn-primary btn-lg">Create Your Portfolio</a>
          </div>
        <?php else: ?>
          
          <h4 class="fw-bold mb-2"><?= esc($portfolio['title'] ?? 'Untitled') ?></h4>
          <p><strong>Description:</strong><br><?= nl2br(esc($portfolio['description'] ?? '')) ?></p>

          <?php if (!empty($portfolio['link'] ?? $portfolio['links'] ?? '')): 
                $linkField = $portfolio['link'] ?? $portfolio['links'] ?? '';
          ?>
            <p><strong>Link:</strong>
              <a href="<?= esc($linkField) ?>" target="_blank"><?= esc($linkField) ?></a>
            </p>
          <?php endif; ?>

          <div class="d-flex gap-2">
            <a href="portfolio.php?edit=<?= esc($portfolio['id']) ?>" class="btn btn-warning btn-sm">Edit Portfolio</a>
            <a href="delete_portfolio.php?id=<?= esc($portfolio['id']) ?>" 
               class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure you want to delete this portfolio and all its files?');">
               Delete Portfolio
            </a>
          </div>
        <?php endif; ?>
      </div>
    </div>

    
    <?php if ($portfolio && !empty($files)): ?>
      <hr class="mt-4 mb-3">
      <h5 class="mb-3">Uploaded Files</h5>
      <div class="row">
        <?php foreach ($files as $f): 
              $fp = $f['file_path'] ?? $f['file'] ?? '';
              $fileUrl = get_file_url($fp);
              $fileExists = file_exists_on_server($fp);
        ?>
          <div class="col-sm-6 col-md-4 mb-3">
            <div class="card h-100">
              <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $fp)): ?>
                <img src="<?= esc($fileUrl) ?>" class="card-img-top" style="height:160px; object-fit:cover;" 
                     onerror="this.src='../uploads/default.png'">
              <?php else: ?>
                <div class="p-3 text-center">📄 <?= esc(basename($fp)) ?></div>
              <?php endif; ?>

              <div class="card-body small">
                <?php if ($fileExists): ?>
                  <a href="<?= esc($fileUrl) ?>" download class="d-block mb-2" target="_blank">
                    View / Download
                  </a>
                <?php else: ?>
                  <span class="text-danger d-block mb-2">File not found: <?= esc(basename($fp)) ?></span>
                <?php endif; ?>
                
                <a href="delete_file.php?id=<?= esc($f['id']) ?>" 
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Delete this file?');">
                  Delete file
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="text-center mt-4">
    <a href="it.php" class="btn btn-secondary px-4">Back to Dashboard</a>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>