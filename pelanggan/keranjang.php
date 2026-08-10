<?php

session_start();

if (
    !isset($_SESSION["user"]) ||
    $_SESSION["user"]["role"] !== "pelanggan"
) {
    header("Location: ../public/login.php");
    exit;
}

// Tambah produk ke keranjang
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $produkId = (int) $_POST["produk_id"];
    $namaProduk = $_POST["nama_produk"];
    $harga = (float) $_POST["harga"];
    $jumlah = (int) $_POST["jumlah"];

    if (!isset($_SESSION["keranjang"])) {
        $_SESSION["keranjang"] = [];
    }

    if (isset($_SESSION["keranjang"][$produkId])) {

        $_SESSION["keranjang"][$produkId]["jumlah"] += $jumlah;

    } else {

        $_SESSION["keranjang"][$produkId] = [
            "produk_id" => $produkId,
            "nama_produk" => $namaProduk,
            "harga" => $harga,
            "jumlah" => $jumlah
        ];

    }

    header("Location: keranjang.php");
    exit;
}

$keranjang = $_SESSION["keranjang"] ?? [];

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Keranjang - GALONKU</title>

    <style>

        body {
            font-family: Arial;
            background: #f4f6f8;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .checkout {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Keranjang Saya</h1>

    <?php if (empty($keranjang)): ?>

        <p>Keranjang masih kosong.</p>

        <a href="produk.php">
            ← Kembali ke Produk
        </a>

    <?php else: ?>

        <table>

            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>

            <?php

            $total = 0;

            foreach ($keranjang as $item):

                $subtotal =
                    $item["harga"] * $item["jumlah"];

                $total += $subtotal;

            ?>

                <tr>

                    <td>
                        <?= htmlspecialchars(
                            $item["nama_produk"]
                        ); ?>
                    </td>

                    <td>
                        Rp <?= number_format(
                            $item["harga"],
                            0,
                            ",",
                            "."
                        ); ?>
                    </td>

                    <td>
                        <?= $item["jumlah"]; ?>
                    </td>

                    <td>
                        Rp <?= number_format(
                            $subtotal,
                            0,
                            ",",
                            "."
                        ); ?>
                    </td>

                </tr>

            <?php endforeach; ?>

            <tr>

                <th colspan="3">
                    TOTAL
                </th>

                <th>
                    Rp <?= number_format(
                        $total,
                        0,
                        ",",
                        "."
                    ); ?>
                </th>

            </tr>

        </table>

        <a
            href="checkout.php"
            class="checkout"
        >
            Checkout
        </a>

    <?php endif; ?>

</div>

</body>

</html>