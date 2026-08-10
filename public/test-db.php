<?php

require_once "../config/Database.php";

$db = new Database();
$pdo = $db->connect();

echo "<h1>Koneksi Berhasil!</h1>";
echo "<p>Database GALONKU berhasil terhubung ke MySQL 8.0.</p>";