<?php

require_once "../config/Database.php";
require_once "../classes/Produk.php";

$database = new Database();
$db = $database->connect();

$produk = new Produk($db);

$id = (int) ($_GET["id"] ?? 0);

$data = $produk->cari($id);

if (!$data) {
    die("Produk tidak ditemukan.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = $_POST["nama_produk"];
    $harga = (float) $_POST["harga"];
    $stok = (int) $_POST["stok"];
    $deskripsi = $_POST["deskripsi"];

    $produk->ubah(
        $id,
        $nama,
        $harga,
        $stok,
        $deskripsi
    );

    header("Location: produk.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Edit Produk - GALONKU</title>

    <style>

        body {
            font-family: Arial;
            background: #f4f6f8;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        button {
            padding: 10px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Edit Produk</h1>

    <form method="POST">

        <label>Nama Produk</label>

        <input
            type="text"
            name="nama_produk"
            value="<?= htmlspecialchars($data["nama_produk"]); ?>"
            required
        >

        <label>Harga</label>

        <input
            type="number"
            name="harga"
            value="<?= $data["harga"]; ?>"
            required
        >

        <label>Stok</label>

        <input
            type="number"
            name="stok"
            value="<?= $data["stok"]; ?>"
            required
        >

        <label>Deskripsi</label>

        <textarea
            name="deskripsi"
            rows="4"
        ><?= htmlspecialchars($data["deskripsi"]); ?></textarea>

        <button type="submit">
            Simpan Perubahan
        </button>

    </form>

</div>

</body>

</html>