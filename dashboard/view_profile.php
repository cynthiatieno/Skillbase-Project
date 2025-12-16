<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('client');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
$it_user_id = $_GET['user_id'] ?? 0;
$job_id = $_GET['job_id'] ?? 0; 

// Fetch IT professional's details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'it'");
$stmt->execute([$it_user_id]);
$it_user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$it_user) {
    $_SESSION['error'] = "IT professional not found.";
    header("Location: client.php");
    exit;
}

// Fetch latest portfolio
$stmt = $pdo->prepare("SELECT * FROM portfolios WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$it_user_id]);
$portfolio = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch portfolio files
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
  <h2 class="text-center mb-4">IT Professional Profile</h2>

  <div class="card shadow-sm p-4 bg-white">
    <div class="row align-items-center">
      <!-- PROFILE PICTURE COLUMN -->
      <div class="col-md-4 text-center mb-3 mb-md-0">
        <?php if (!empty($it_user['profile_pic'])): ?>
            <img src="../<?= htmlspecialchars($it_user['profile_pic']); ?>" 
                 alt="Profile Picture" 
                 style="width:180px; height:180px; border-radius:50%; object-fit:cover; border:3px solid #ddd;">
        <?php else: ?>
            <img src="../uploads/default.png" 
                 alt="Default Profile Picture" 
                 style="width:180px; height:180px; border-radius:50%; object-fit:cover; border:3px solid #ddd;">
        <?php endif; ?>
        
        <div class="mt-3">
            <h5><?= esc($it_user['name']) ?></h5>
            <p class="text-muted"><?= esc($it_user['email']) ?></p>
        </div>
      </div>

      <!-- PORTFOLIO SECTION -->
      <div class="col-md-8">
        <?php if (!$portfolio): ?>
          <!-- NO PORTFOLIO STATE -->
          <div class="text-center py-4">
            <h4 class="text-muted mb-3">No Portfolio Yet</h4>
            <p class="text-muted mb-4">This IT professional hasn't created a portfolio yet.</p>
          </div>
        <?php else: ?>
          <!-- PORTFOLIO EXISTS -->
          <h4 class="fw-bold mb-2"><?= esc($portfolio['title'] ?? 'Untitled') ?></h4>
          <p><strong>Description:</strong><br><?= nl2br(esc($portfolio['description'] ?? '')) ?></p>

          <?php if (!empty($portfolio['link'] ?? $portfolio['links'] ?? '')): 
                $linkField = $portfolio['link'] ?? $portfolio['links'] ?? '';
          ?>
            <p><strong>Portfolio Link:</strong>
              <a href="<?= esc($linkField) ?>" target="_blank"><?= esc($linkField) ?></a>
            </p>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- UPLOADED FILES SECTION -->
    <?php if ($portfolio && !empty($files)): ?>
      <hr class="mt-4 mb-3">
      <h5 class="mb-3">Portfolio Files</h5>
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
                  <span class="text-danger d-block mb-2">File not available</span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="text-center mt-4">
    
    <a href="view_applicants.php?job_id=<?= $job_id ?>" class="btn btn-secondary px-4">Back to Applicants</a>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>