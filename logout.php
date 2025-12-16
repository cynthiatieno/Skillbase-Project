<?php require_once 'includes/functions.php'; 
session_unset(); 
session_destroy(); 
header('Location: /skillbase_project/login.php'); 
exit;