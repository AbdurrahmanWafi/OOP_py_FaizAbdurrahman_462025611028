<?php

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

    <title>Kelola Produk - GALONKU</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Kelola Produk GALONKU</h1>

    <a href="tambah-produk.php" class="btn">
        + Tambah Produk
    </a>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php $no = 1; ?>

        <?php foreach ($data as $item): ?>

            <tr>

                <td><?= $no++; ?></td>

                <td>
                    <?= htmlspecialchars($item["nama_produk"]); ?>
                </td>

                <td>
                    Rp <?= number_format($item["harga"], 0, ",", "."); ?>
                </td>

                <td>
                    <?= $item["stok"]; ?>
                </td>

                <td>
                    <?= htmlspecialchars($item["deskripsi"]); ?>
                </td>
                <td>

    <a href="edit-produk.php?id=<?= $item["id"]; ?>">
        Edit
    </a>

    |

    <a
        href="hapus-produk.php?id=<?= $item["id"]; ?>"
        onclick="return confirm('Yakin ingin menghapus produk ini?')"
    >
        Hapus
    </a>

</td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

</body>
</html>