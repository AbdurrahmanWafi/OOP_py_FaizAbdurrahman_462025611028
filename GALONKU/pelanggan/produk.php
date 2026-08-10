<?php

session_start();

if (
    !isset($_SESSION["user"]) ||
    $_SESSION["user"]["role"] !== "pelanggan"
) {
    header("Location: ../public/login.php");
    exit;
}

require_once "../config/Database.php";
require_once "../classes/Produk.php";

$database = new Database();
$db = $database->connect();

$produk = new Produk($db);

$data = $produk->semua();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produk Galon - GALONKU</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        h1 {
            margin-bottom: 30px;
        }

        .produk-container {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(250px, 1fr));

            gap: 20px;
        }

        .produk {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow:
                0 4px 12px rgba(0,0,0,0.08);
        }

        .produk h2 {
            margin-top: 0;
        }

        .harga {
            font-size: 20px;
            font-weight: bold;
        }

        .stok {
            color: #555;
        }

        input {
            width: 60px;
            padding: 8px;
        }

        button {
            padding: 9px 15px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        .top-menu {
            margin-bottom: 25px;
        }

        .top-menu a {
            text-decoration: none;
            margin-right: 15px;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="top-menu">

        <a href="dashboard.php">
            ← Dashboard
        </a>

        <a href="keranjang.php">
            🛒 Keranjang
        </a>

    </div>

    <h1>💧 Produk Galon</h1>

    <?php if (empty($data)): ?>

        <div class="produk">

            <h2>Belum ada produk</h2>

            <p>
                Admin belum menambahkan produk galon.
            </p>

        </div>

    <?php else: ?>

        <div class="produk-container">

            <?php foreach ($data as $item): ?>

                <div class="produk">

                    <h2>
                        <?= htmlspecialchars(
                            $item["nama_produk"]
                        ); ?>
                    </h2>

                    <p class="harga">

                        Rp <?= number_format(
                            $item["harga"],
                            0,
                            ",",
                            "."
                        ); ?>

                    </p>

                    <p class="stok">

                        Stok:
                        <?= $item["stok"]; ?>

                    </p>

                    <p>

                        <?= htmlspecialchars(
                            $item["deskripsi"]
                        ); ?>

                    </p>

                    <?php if ($item["stok"] > 0): ?>

                        <form
                            method="POST"
                            action="keranjang.php"
                        >

                            <input
                                type="hidden"
                                name="produk_id"
                                value="<?= $item["id"]; ?>"
                            >

                            <input
                                type="hidden"
                                name="nama_produk"
                                value="<?= htmlspecialchars(
                                    $item["nama_produk"]
                                ); ?>"
                            >

                            <input
                                type="hidden"
                                name="harga"
                                value="<?= $item["harga"]; ?>"
                            >

                            <input
                                type="number"
                                name="jumlah"
                                min="1"
                                max="<?= $item["stok"]; ?>"
                                value="1"
                                required
                            >

                            <button type="submit">

                                + Keranjang

                            </button>

                        </form>

                    <?php else: ?>

                        <button disabled>
                            Stok Habis
                        </button>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

</body>

</html>