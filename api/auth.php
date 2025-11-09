<?php
//File auth.php (Proses Login)
session_start();
require "db.php";

$username = trim($_POST['username'] ?? "");
$password = trim($_POST['password'] ?? "");

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password, $user['password'])){
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['username'] = $user['username'];
	

    if($user['role'] === 'admin'){
        header("Location: ../dashboard_admin.php");
    } else {
        header("Location: ../dashboard_nasabah.php");
    }
    exit;
} else {
    echo "Username atau password salah";
}