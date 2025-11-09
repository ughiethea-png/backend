<?php
header("Content-Type: application/json");
require "db.php"; // koneksi PDO

// Ambil data JSON dari fetch
$input = json_decode(file_get_contents("php://input"), true);

$username = trim($input["username"] ?? "");
$password = trim($input["password"] ?? "");
$confirm  = trim($input["confirm_password"] ?? "");
$role     = trim($input["role"] ?? "nasabah");

// Validasi input
if (!$username || !$password) {
    echo json_encode(["success" => false, "message" => "Semua field wajib diisi"]);
    exit;
}

if ($password !== $confirm) {
    echo json_encode(["success" => false, "message" => "Password tidak sama"]);
    exit;
}

// Cek apakah username sudah ada
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    echo json_encode(["success" => false, "message" => "Username sudah digunakan"]);
    exit;
}

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Simpan user baru
$stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?,?,?)");
$stmt->execute([$username, $hash, $role]);

echo json_encode(["success" => true, "message" => "Pendaftaran berhasil"]);
