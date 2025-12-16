<?php

require_once __DIR__ . '/../includes/db.php';         
require_once __DIR__ . '/../includes/functions.php';  
requireRole('it');

$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_FILES['profile_pic']['name']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {

        $f = $_FILES['profile_pic'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png'];

        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = "Invalid file type. Allowed: jpg, jpeg, png.";
            header('Location: my_profile.php');
            exit;
        }

        $uploadDir = __DIR__ . '/../uploads/profile_pics/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileName = time() . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
        $target = $uploadDir . $fileName;

        if (move_uploaded_file($f['tmp_name'], $target)) {
            $dbPath = 'uploads/profile_pics/' . $fileName;

            
            if (!empty($user['profile_pic'])) {
                $old = __DIR__ . '/../' . $user['profile_pic'];
                if (file_exists($old)) {
                    @unlink($old);
                }
            }

            
            $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
            $stmt->execute([$dbPath, $user['id']]);

            
            $_SESSION['user']['profile_pic'] = $dbPath;
            $_SESSION['success'] = "Profile picture updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to move uploaded file. Check folder permissions.";
        }
    } else {
        $_SESSION['error'] = "No file uploaded or upload error.";
    }
}

header('Location: my_profile.php');
exit;
