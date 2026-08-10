<?php

require_once "../config/Database.php";
require_once "../classes/Auth.php";

$database = new Database();
$db = $database->connect();

$auth = new Auth($db);

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $noHp = trim($_POST["no_hp"]);
    $alamat = trim($_POST["alamat"]);

    try {

        if ($auth->register(
            $nama,
            $username,
            $password,
            $noHp,
            $alamat
        )) {
            header("Location: login.php?register=success");
            exit;
        }

    } catch (PDOException $e) {

        $pesan = "Username sudah digunakan.";

    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Daftar - GALONKU</title>

    <style>

        body {
            font-family: Arial;
            background: #f4f6f8;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        .error {
            color: red;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Daftar GALONKU</h1>

    <?php if ($pesan): ?>

        <p class="error">
            <?= htmlspecialchars($pesan); ?>
        </p>

    <?php endif; ?>

    <form method="POST">

        <label>Nama Lengkap</label>

        <input
            type="text"
            name="nama"
            required
        >

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <label>No. HP</label>

        <input
            type="text"
            name="no_hp"
            required
        >

        <label>Alamat</label>

        <textarea
            name="alamat"
            rows="4"
            required
        ></textarea>

        <button type="submit">
            Daftar
        </button>

    </form>

    <p>
        Sudah punya akun?
        <a href="login.php">Login</a>
    </p>

</div>

</body>

</html>