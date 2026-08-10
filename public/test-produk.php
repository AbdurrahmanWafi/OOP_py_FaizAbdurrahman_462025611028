<?php

require_once "../config/Database.php";
require_once "../classes/Produk.php";

$database = new Database();
$db = $database->connect();

$produk = new Produk($db);

$produk->setData(
    "Galon Air Mineral 19 Liter",
    6000,
    20,
    "Air mineral galon untuk kebutuhan rumah tangga."
);

if ($produk->tambah()) {
    echo "<h1>Produk berhasil ditambahkan!</h1>";
}

echo "<h2>Daftar Produk</h2>";

$data = $produk->semua();

foreach ($data as $item) {
    echo "<p>";
    echo "<strong>" . htmlspecialchars($item["nama_produk"]) . "</strong><br>";
    echo "Harga: Rp " . number_format($item["harga"], 0, ",", ".") . "<br>";
    echo "Stok: " . $item["stok"];
    echo "</p>";
    echo "<hr>";
}