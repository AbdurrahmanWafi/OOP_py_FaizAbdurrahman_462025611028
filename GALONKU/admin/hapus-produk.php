<?php

require_once "../config/Database.php";
require_once "../classes/Produk.php";

$database = new Database();
$db = $database->connect();

$produk = new Produk($db);

$id = (int) ($_GET["id"] ?? 0);

if ($id > 0) {
    $produk->hapus($id);
}

header("Location: produk.php");
exit;