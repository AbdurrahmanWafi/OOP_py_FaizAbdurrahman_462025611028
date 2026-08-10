<?php

session_start();

if (
    !isset($_SESSION["user"]) ||
    $_SESSION["user"]["role"] !== "kurir"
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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Dashboard Kurir - GALONKU</title>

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
            background: #dc2626;
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 6px;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .menu {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-decoration: none;
            color: #222;
            box-shadow:
                0 4px 12px rgba(0,0,0,0.08);
        }

        .icon {
            font-size: 35px;
        }

    </style>

</head>

<body>

<nav class="navbar">

    <div class="logo">
        🚚 GALONKU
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
            Selamat datang di Dashboard Kurir GALONKU.
        </p>

    </div>


    <div class="menu">

        <a
            href="pesanan.php"
            class="card"
        >

            <div class="icon">
                📦
            </div>

            <h3>
                Pesanan Saya
            </h3>

            <p>
                Lihat pesanan yang harus diantar.
            </p>

        </a>


        <a
            href="pengiriman.php"
            class="card"
        >

            <div class="icon">
                🚚
            </div>

            <h3>
                Pengiriman
            </h3>

            <p>
                Kelola status pengiriman pesanan.
            </p>

        </a>

    </div>

</div>

</body>

</html>