<?php

session_start();

if (
    !isset($_SESSION["user"]) ||
    $_SESSION["user"]["role"] !== "admin"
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
    <title>Dashboard Admin</title>
</head>

<body>

    <h1>Dashboard Admin</h1>

    <p>
        Selamat datang,
        <strong><?= htmlspecialchars($user["nama"]); ?></strong>
    </p>

    <ul>
        <li>
            <a href="produk.php">
                Kelola Produk
            </a>
        </li>

        <li>Kelola Pesanan</li>
        <li>
    <a href="pesanan.php">
        📦 Kelola Pesanan
    </a>
</li>
        <li>Kelola Pengiriman</li>
        <li>Kelola Pengguna</li>
    </ul>

    <a href="../public/logout.php">
        Logout
    </a>

</body>

</html>