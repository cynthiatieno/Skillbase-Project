<?php 
require_once __DIR__ . '/../includes/functions.php';
requireRole('it');
require_once __DIR__ . '/../includes/header.php';
$user = currentUser();
?>

<div class="container mt-5 text-center">
  <h2 class="mb-3">IT Professional Dashboard</h2>
  <p>Welcome <strong><?php echo esc($user['name']); ?></strong></p>

  
  <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
    <a href="messages_it.php" class="btn btn-warning px-4">View Messages</a>
    <a href="jobs.php" class="btn btn-primary px-4">Browse Jobs</a>
    <a href="portfolio.php" class="btn btn-secondary px-4">UPload Portfolio</a>
    <a href="my_profile.php" class= "btn btn-secondary px-4">MyProfile</a>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
