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

$keranjang = $_SESSION["keranjang"] ?? [];

if (empty($keranjang)) {
    echo "<h2>Keranjang kamu masih kosong.</h2>";
    echo '<a href="produk.php">Kembali ke Produk</a>';
    exit;
}

$total = 0;

foreach ($keranjang as $item) {
    $total += $item["harga"] * $item["jumlah"];
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $alamat = trim($_POST["alamat"]);

    if ($alamat === "") {

        $error = "Alamat pengiriman wajib diisi.";

    } else {

        try {

            $pesananId = $pesanan->buatPesanan(
                $_SESSION["user"]["id"],
                $alamat,
                $keranjang
            );

            unset($_SESSION["keranjang"]);

            header(
                "Location: pesanan-saya.php?success=1&id="
                . $pesananId
            );

            exit;

        } catch (Exception $e) {

            $error = "Gagal membuat pesanan: "
                . $e->getMessage();

        }
    }
}

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout - GALONKU</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

        .navbar {
            background: #2563eb;
            color: white;
            padding: 18px 40px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
        }

        .box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #ddd;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }

        textarea {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-top: 10px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
        }

    </style>

</head>

<body>

<div class="navbar">

    <a href="keranjang.php">
        ← Kembali ke Keranjang
    </a>

</div>

<div class="container">

    <h1>Checkout</h1>

    <!-- RINGKASAN PESANAN -->

    <div class="box">

        <h2>Ringkasan Pesanan</h2>

        <?php foreach ($keranjang as $item): ?>

            <?php

            $subtotal =
                $item["harga"] * $item["jumlah"];

            ?>

            <div class="item">

                <div>

                    <strong>
                        <?= htmlspecialchars(
                            $item["nama_produk"]
                        ); ?>
                    </strong>

                    <br>

                    <?= $item["jumlah"]; ?> ×

                    Rp <?= number_format(
                        $item["harga"],
                        0,
                        ",",
                        "."
                    ); ?>

                </div>

                <div>

                    Rp <?= number_format(
                        $subtotal,
                        0,
                        ",",
                        "."
                    ); ?>

                </div>

            </div>

        <?php endforeach; ?>

        <div class="total">

            <span>
                Total
            </span>

            <span>
                Rp <?= number_format(
                    $total,
                    0,
                    ",",
                    "."
                ); ?>
            </span>

        </div>

    </div>


    <!-- ALAMAT -->

    <div class="box">

        <h2>Alamat Pengiriman</h2>

        <?php if ($error): ?>

            <div class="error">

                <?= htmlspecialchars($error); ?>

            </div>

        <?php endif; ?>

        <form method="POST">

            <label>
                Alamat lengkap
            </label>

            <textarea
                name="alamat"
                rows="5"
                placeholder="Contoh: Jl. Diponegoro No. 10, Salatiga"
                required
            ></textarea>

            <button type="submit">

                🛒 Buat Pesanan

            </button>

        </form>

    </div>

</div>

</body>

</html>