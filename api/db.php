<?php
//File db.php (Proses Login)
error_reporting(E_ALL); // Aktifkan error reporting supaya bisa lihat masalah
ini_set('display_errors', 1);

$DB_HOST = "localhost";
$DB_NAME = "tabungan";
$DB_USER = "root";
$DB_PASS = "";

$dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
    //echo 'Koneksi database berhasil!';
} catch (PDOException $e) {
    echo 'Koneksi gagal: ' . $e->getMessage();
}
