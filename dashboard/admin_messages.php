<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$stmt = $pdo->query('SELECT * FROM contacts ORDER BY created_at DESC');
$messages = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4">
    <h2>Contact Messages</h2>
    <a href="admin.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
    
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>When</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $m): ?>
                <tr>
                    <td><?= $m['id']; ?></td>
                    <td><?= esc($m['name']); ?></td>
                    <td><?= esc($m['email']); ?></td>
                    <td><?= esc($m['message']); ?></td>
                    <td><?= $m['created_at']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
