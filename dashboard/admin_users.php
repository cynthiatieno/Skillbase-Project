<?php
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['role'])) {
    $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
    $stmt->execute([$_POST['role'], $_POST['user_id']]);
    header('Location: admin_users.php');
    exit;
}

$stmt = $pdo->query('SELECT * FROM users ORDER BY created_at DESC');
$users = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container mt-4">
    <h2>Manage Users</h2>
    <a href="admin.php" class="btn btn-secondary mb-3"> Back to Dashboard</a>

    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id']; ?></td>
                    <td><?= esc($u['name']); ?></td>
                    <td><?= esc($u['email']); ?></td>
                    <td><?= esc($u['role']); ?></td>
                    <td>
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="user_id" value="<?= $u['id']; ?>">
                            <select name="role" class="form-select d-inline" style="width:auto;">
                                <option value="it" <?= $u['role'] === 'it' ? 'selected' : ''; ?>>it</option>
                                <option value="client" <?= $u['role'] === 'client' ? 'selected' : ''; ?>>client</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : ''; ?>>admin</option>
                            </select>
                            <button class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
