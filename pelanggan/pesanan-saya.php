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
require_once "../classes/Pesanan.php";

$database = new Database();
$db = $database->connect();

$pesanan = new Pesanan($db);

$data = $pesanan->milikUser(
    $_SESSION["user"]["id"]
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Pesanan Saya - GALONKU</title>

    <style>

        body {
            font-family: Arial;
            background: #f4f6f8;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .pesanan {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Pesanan Saya</h1>

    <?php if (isset($_GET["success"])): ?>

        <p>
            ✅ Pesanan berhasil dibuat!
            Nomor pesanan:
            #<?= (int) $_GET["id"]; ?>
        </p>

    <?php endif; ?>

    <?php if (empty($data)): ?>

        <p>Belum ada pesanan.</p>

    <?php else: ?>

        <?php foreach ($data as $item): ?>

            <div class="pesanan">

                <h3>
                    Pesanan #<?= $item["id"]; ?>
                </h3>

                <p>
                    Total:
                    <strong>
                        Rp <?= number_format(
                            $item["total"],
                            0,
                            ",",
                            "."
                        ); ?>
                    </strong>
                </p>

                <p>
                    Status:
                    <strong>
                        <?= htmlspecialchars(
                            $item["status"]
                        ); ?>
                    </strong>
                </p>

                <p>
                    Alamat:
                    <?= htmlspecialchars(
                        $item["alamat_pengiriman"]
                    ); ?>
                </p>

                <small>
                    <?= $item["tanggal_pesan"]; ?>
                </small>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <a href="produk.php">
        ← Belanja Lagi
    </a>

</div>

</body>

</html>