<?php
// db.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$dbname = "beauty";   // 依 beauty(2).sql
$user = "root";
$pass = "";           // 改成你的密碼（如果 root 有密碼就填）

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    die("DB Connection ERROR: " . htmlspecialchars($e->getMessage()));
}
$pdo=$db;
