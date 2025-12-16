<?php 
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');
require_once __DIR__ . '/../includes/header.php';

$user = currentUser();
?>


<div class="container mt-5 text-center">
    <h2 class="mb-3">Welcome, <?= esc($user['name']) ?> 👋</h2>
    <p class="lead">You are logged in as an <strong>Administrator</strong>.</p>

    <div class="mt-4">
        <a href="admin_users.php" class="btn btn-warning m-2">Manage Users</a>
        <a href="admin_messages.php" class="btn btn-info m-2">View Messages</a>
        <a href="../logout.php" class="btn btn-danger m-2">Logout</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
