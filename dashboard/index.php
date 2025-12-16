<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();
$user = currentUser();

if ($user['role'] === 'admin') {
    header('Location: /skillbase_project/dashboard/admin.php');
    exit;
}

if ($user['role'] === 'client') {
    header('Location: /skillbase_project/dashboard/client.php');
    exit;
}

if ($user['role'] === 'it') {
    header('Location: /skillbase_project/dashboard/it.php');
    exit;
}


header('Location: /skillbase_project/index.php');
exit;
?>
