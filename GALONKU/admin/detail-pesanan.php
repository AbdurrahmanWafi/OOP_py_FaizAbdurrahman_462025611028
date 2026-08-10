<?php

session_start();

if (
    !isset($_SESSION["user"]) ||
    $_SESSION["user"]["role"] !== "admin"
) {
    header("Location: ../public/login.php");
    exit;
}

require_once "../config/Database.php";

$database = new Database();
$db = $database->connect();

if (!isset($_GET["id"])) {
    header("Location: pesanan.php");
    exit;
}

$id = (int) $_GET["id"];

// Ambil data pesanan
$sql = "
    SELECT 
        p.*,
        u.nama AS nama_pelanggan,
        u.no_hp
    FROM pesanan p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = :id
";

$stmt = $db->prepare($sql);

$stmt->execute([
    ":id" => $id
]);

$pesanan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pesanan) {
    die("Pesanan tidak ditemukan.");
}

// Ambil detail produk
$sqlDetail = "
    SELECT 
        dp.*,
        pr.nama_produk
    FROM detail_pesanan dp
    JOIN produk pr ON dp.produk_id = pr.id
    WHERE dp.pesanan_id = :id
";

$stmtDetail = $db->prepare($sqlDetail);

$stmtDetail->execute([
    ":id" => $id
]);

$detail = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Detail Pesanan</title>

    <style>

        body {
            font-family: Arial;
            background: #f4f7fb;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .box {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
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

        .status {
            font-weight: bold;
        }

        .menunggu {
            color: #d97706;
        }

        .diproses {
            color: #2563eb;
        }

        .dikirim {
            color: #7c3aed;
        }

        .selesai {
            color: #16a34a;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

    </style>

</head>

<body>

<div class="container">

    <p>
        <a href="pesanan.php">
            ← Kembali ke Pesanan
        </a>
    </p>

    <h1>
        📦 Detail Pesanan #<?= $pesanan["id"]; ?>
    </h1>


    <!-- INFORMASI PELANGGAN -->

    <div class="box">

        <h2>Informasi Pelanggan</h2>

        <p>
            <strong>Nama:</strong>
            <?= htmlspecialchars(
                $pesanan["nama_pelanggan"]
            ); ?>
        </p>

        <p>
            <strong>No. HP:</strong>
            <?= htmlspecialchars(
                $pesanan["no_hp"]
            ); ?>
        </p>

        <p>
            <strong>Alamat:</strong>
            <?= htmlspecialchars(
                $pesanan["alamat_pengiriman"]
            ); ?>
        </p>

    </div>


    <!-- PRODUK -->

    <div class="box">

        <h2>Detail Produk</h2>

        <table>

            <tr>

                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>

            </tr>

            <?php foreach ($detail as $item): ?>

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
                            $item["subtotal"],
                            0,
                            ",",
                            "."
                        ); ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

        <h3>
            Total:
            Rp <?= number_format(
                $pesanan["total"],
                0,
                ",",
                "."
            ); ?>
        </h3>

    </div>


    <!-- STATUS -->

    <div class="box">

        <h2>Status Pesanan</h2>

        <p>

            Status sekarang:

            <span class="status <?= strtolower(
                $pesanan["status"]
            ); ?>">

                <?= strtoupper(
                    $pesanan["status"]
                ); ?>

            </span>

        </p>

        <?php if ($pesanan["status"] === "menunggu"): ?>

            <form
                method="POST"
                action="ubah-status.php"
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?= $pesanan["id"]; ?>"
                >

                <input
                    type="hidden"
                    name="status"
                    value="diproses"
                >

                <button type="submit">

                    ✅ Proses Pesanan

                </button>

            </form>

        <?php elseif (
            $pesanan["status"] === "diproses"
        ): ?>

            <p>
                Pesanan siap diberikan kepada kurir.
            </p>

        <?php elseif (
            $pesanan["status"] === "dikirim"
        ): ?>

            <p>
                Pesanan sedang dalam perjalanan.
            </p>

        <?php elseif (
            $pesanan["status"] === "selesai"
        ): ?>

            <p>
                ✅ Pesanan telah selesai.
            </p>

        <?php endif; ?>

    </div>

</div>

</body>

</html>