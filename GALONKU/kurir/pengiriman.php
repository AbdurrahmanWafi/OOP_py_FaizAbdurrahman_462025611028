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
    WHERE p.status IN ('dikirim', 'selesai')
    ORDER BY p.id DESC
";

$stmt = $db->query($sql);

$pengiriman = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Pengiriman - GALONKU</title>

    <style>

        * {
            box-sizing: border-box;
        }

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

        .header {
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(250px, 1fr));

            gap: 20px;
            margin-bottom: 30px;
        }

        .stat {
            background: white;
            padding: 25px;
            border-radius: 12px;

            box-shadow:
                0 4px 12px rgba(0,0,0,0.08);
        }

        .stat h2 {
            margin: 0;
            font-size: 32px;
        }

        .box {
            background: white;
            padding: 20px;
            border-radius: 12px;

            box-shadow:
                0 4px 12px rgba(0,0,0,0.08);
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

        .dikirim {
            color: #7c3aed;
            font-weight: bold;
        }

        .selesai {
            color: #16a34a;
            font-weight: bold;
        }

        .detail {
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="navbar">

    <a href="dashboard.php">
        ← Dashboard Kurir
    </a>

</div>


<div class="container">

    <div class="header">

        <h1>
            🚚 Pengiriman
        </h1>

        <p>
            Pantau pengiriman pesanan yang sedang
            berlangsung dan yang telah selesai.
        </p>

    </div>


    <?php

    $jumlahDikirim = 0;
    $jumlahSelesai = 0;

    foreach ($pengiriman as $item) {

        if ($item["status"] === "dikirim") {
            $jumlahDikirim++;
        }

        if ($item["status"] === "selesai") {
            $jumlahSelesai++;
        }

    }

    ?>


    <div class="cards">

        <div class="stat">

            <p>
                🚚 Sedang Dikirim
            </p>

            <h2>
                <?= $jumlahDikirim; ?>
            </h2>

        </div>


        <div class="stat">

            <p>
                ✅ Selesai
            </p>

            <h2>
                <?= $jumlahSelesai; ?>
            </h2>

        </div>

    </div>


    <div class="box">

        <h2>
            Riwayat Pengiriman
        </h2>

        <?php if (empty($pengiriman)): ?>

            <p>
                Belum ada data pengiriman.
            </p>

        <?php else: ?>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th>Tanggal</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach ($pengiriman as $item): ?>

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
                                $item["alamat_pengiriman"]
                            ); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $item["no_hp"]
                            ); ?>
                        </td>

                        <td>

                            <?php if (
                                $item["status"] === "dikirim"
                            ): ?>

                                <span class="dikirim">
                                    🚚 DIKIRIM
                                </span>

                            <?php else: ?>

                                <span class="selesai">
                                    ✅ SELESAI
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>
                            <?= $item["tanggal_pesan"]; ?>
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