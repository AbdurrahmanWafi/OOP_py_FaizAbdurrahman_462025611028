<?php

session_start();

if (
    !isset($_SESSION["user"]) ||
    $_SESSION["user"]["role"] !== "pelanggan"
) {
    header("Location: ../public/login.php");
    exit;
}

$user = $_SESSION["user"];

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pelanggan - GALONKU</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .logout {
            color: white;
            text-decoration: none;
            background: #dc2626;
            padding: 8px 15px;
            border-radius: 6px;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 8px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(220px, 1fr)
            );
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-decoration: none;
            color: #222;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .icon {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .card h3 {
            margin: 10px 0;
        }

        .card p {
            color: #666;
        }

    </style>

</head>

<body>

<nav class="navbar">

    <div class="logo">
        💧 GALONKU
    </div>

    <div>

        <?= htmlspecialchars($user["nama"]); ?>

        &nbsp;

        <a
            class="logout"
            href="../public/logout.php"
        >
            Logout
        </a>

    </div>

</nav>


<div class="container">

    <div class="welcome">

        <h1>
            Halo,
            <?= htmlspecialchars($user["nama"]); ?> 👋
        </h1>

        <p>
            Selamat datang di GALONKU.
            Mau pesan galon hari ini?
        </p>

    </div>


    <div class="menu">

        <!-- Produk -->

        <a
            href="produk.php"
            class="card"
        >

            <div class="icon">
                🛒
            </div>

            <h3>
                Pesan Galon
            </h3>

            <p>
                Lihat produk dan pesan galon
                yang kamu butuhkan.
            </p>

        </a>


        <!-- Keranjang -->

        <a
            href="keranjang.php"
            class="card"
        >

            <div class="icon">
                🛍️
            </div>

            <h3>
                Keranjang
            </h3>

            <p>
                Lihat produk yang sudah
                kamu pilih.
            </p>

        </a>


        <!-- Pesanan -->

        <a
            href="pesanan-saya.php"
            class="card"
        >

            <div class="icon">
                📦
            </div>

            <h3>
                Pesanan Saya
            </h3>

            <p>
                Lihat status pesanan dan
                riwayat pembelian.
            </p>

        </a>


        <!-- Profil -->

        <a
            href="#"
            class="card"
        >

            <div class="icon">
                👤
            </div>

            <h3>
                Profil
            </h3>

            <p>
                Kelola informasi akun kamu.
            </p>

        </a>

    </div>

</div>

</body>

</html>