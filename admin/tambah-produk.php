<?php

require_once "../config/Database.php";
require_once "../classes/Produk.php";

$database = new Database();
$db = $database->connect();

$produk = new Produk($db);

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = $_POST["nama_produk"];
    $harga = (float) $_POST["harga"];
    $stok = (int) $_POST["stok"];
    $deskripsi = $_POST["deskripsi"];

    $produk->setData(
        $nama,
        $harga,
        $stok,
        $deskripsi
    );

    if ($produk->tambah()) {
        header("Location: produk.php");
        exit;
    }

    $pesan = "Produk gagal ditambahkan.";
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Tambah Produk - GALONKU</title>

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

        input, textarea {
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

    <h1>Tambah Produk</h1>

    <?php if ($pesan): ?>

        <p><?= $pesan; ?></p>

    <?php endif; ?>

    <form method="POST">

        <label>Nama Produk</label>

        <input
            type="text"
            name="nama_produk"
            placeholder="Contoh: Aqua 19 Liter"
            required
        >

        <label>Harga</label>

        <input
            type="number"
            name="harga"
            placeholder="Contoh: 8000"
            required
        >

        <label>Stok</label>

        <input
            type="number"
            name="stok"
            placeholder="Contoh: 20"
            required
        >

        <label>Deskripsi</label>

        <textarea
            name="deskripsi"
            rows="4"
            placeholder="Deskripsi produk..."
        ></textarea>

        <button type="submit">
            Simpan Produk
        </button>

    </form>

</div>

</body>

</html>