<?php

session_start();

if (
    !isset($_SESSION["user"]) ||
    $_SESSION["user"]["role"] !== "kurir"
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
        u.nama AS nama_pelanggan,
        u.no_hp
    FROM pesanan p
    JOIN users u
        ON p.user_id = u.id
    WHERE p.status IN ('diproses', 'dikirim')
    ORDER BY p.id DESC
";

$stmt = $db->query($sql);

$pesanan = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Pesanan Kurir - GALONKU</title>

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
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

        .diproses {
            color: #2563eb;
        }

        .dikirim {
            color: #7c3aed;
        }

        button {
            padding: 9px 14px;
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
        <a href="dashboard.php">
            ← Dashboard
        </a>
    </p>

    <h1>📦 Pesanan yang Harus Diantar</h1>

    <div class="box">

        <?php if (empty($pesanan)): ?>

            <p>
                Belum ada pesanan yang harus diantar.
            </p>

        <?php else: ?>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Total</th>
                        <th>Status</th>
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
                            <?= htmlspecialchars(
                                $item["no_hp"]
                            ); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $item["alamat_pengiriman"]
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

                            <span
                                class="status <?= strtolower(
                                    $item["status"]
                                ); ?>"
                            >

                                <?= strtoupper(
                                    $item["status"]
                                ); ?>

                            </span>

                        </td>

                        <td>

                            <?php if (
                                $item["status"] === "diproses"
                            ): ?>

                                <form
                                    method="POST"
                                    action="ubah-status.php"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= $item["id"]; ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="status"
                                        value="dikirim"
                                    >

                                    <button type="submit">
                                        🚚 Mulai Antar
                                    </button>

                                </form>

                            <?php elseif (
                                $item["status"] === "dikirim"
                            ): ?>

                                <form
                                    method="POST"
                                    action="ubah-status.php"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= $item["id"]; ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="status"
                                        value="selesai"
                                    >

                                    <button type="submit">
                                        ✅ Selesai
                                    </button>

                                </form>

                            <?php endif; ?>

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