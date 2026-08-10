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

$sql = "
    SELECT 
        p.id,
        p.total,
        p.status,
        p.alamat_pengiriman,
        p.tanggal_pesan,
        u.nama AS nama_pelanggan
    FROM pesanan p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.id DESC
";

$stmt = $db->query($sql);

$pesanan = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Pesanan - GALONKU</title>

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
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f5f9;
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

    </style>

</head>

<body>

<div class="navbar">

    <a href="dashboard.php">
        ← Dashboard Admin
    </a>

</div>

<div class="container">

    <h1>📦 Kelola Pesanan</h1>

    <div class="box">

        <?php if (empty($pesanan)): ?>

            <p>
                Belum ada pesanan masuk.
            </p>

        <?php else: ?>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach ($pesanan as $item): ?>

                    <tr>

                        <td>
                            #<?= $item["id"]; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $item["nama_pelanggan"]
                            ); ?>
                        </td>

                        <td>
                            Rp <?= number_format(
                                $item["total"],
                                0,
                                ",",
                                "."
                            ); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $item["alamat_pengiriman"]
                            ); ?>
                        </td>

                        <td>

                            <span class="status <?= strtolower(
                                $item["status"]
                            ); ?>">

                                <?= htmlspecialchars(
                                    strtoupper(
                                        $item["status"]
                                    )
                                ); ?>

                            </span>

                        </td>

                        <td>
                            <?= $item["tanggal_pesan"]; ?>
                        </td>
                        <td>

    <a href="detail-pesanan.php?id=<?= $item["id"]; ?>">
        👁️ Detail
    </a>

</td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    </div>

</div>

</body>

</html>