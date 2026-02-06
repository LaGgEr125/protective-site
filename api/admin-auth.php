<?php
session_start();
// require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin-login.php?error=auth');
    exit();
}


$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header('Location: ../admin-login.php?error=auth');
    exit();
}

if($username == "admin" && $password == "admin123" ) {
    $_SESSION['admin_id'] = 52;
            header('Location: ../admin-dashboard.php');
        exit();
}else{
        header('Location: ../admin-login.php?error=auth');
    exit();
}

?>