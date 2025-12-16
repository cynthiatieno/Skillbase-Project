<?php
require_once 'includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    $stmt = $pdo->prepare('INSERT INTO contacts (name,email,message) VALUES (?,?,?)');
    $stmt->execute([$name,$email,$message]);
    header('Location: /skillbase_project/contact.php?sent=1');
    exit;
}
