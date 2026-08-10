<?php

session_start();

require_once "../config/Database.php";
require_once "../classes/Auth.php";

$database = new Database();
$db = $database->connect();

$auth = new Auth($db);

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $user = $auth->login(
        $username,
        $password
    );

    if ($user) {

        $_SESSION["user"] = [
            "id" => $user["id"],
            "nama" => $user["nama"],
            "username" => $user["username"],
            "role" => $user["role"]
        ];

        if ($user["role"] === "admin") {

            header("Location: ../admin/dashboard.php");

        } elseif ($user["role"] === "kurir") {

            header("Location: ../kurir/dashboard.php");

        } else {

            header("Location: ../pelanggan/dashboard.php");

        }

        exit;

    } else {

        $error = "Username atau password salah.";

    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Login - GALONKU</title>

    <style>

        body {
            font-family: Arial;
            background: #f4f6f8;
            padding: 30px;
        }

        .container {
            max-width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        input {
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

    <h1>Login GALONKU</h1>

    <?php if ($error): ?>

        <p class="error">
            <?= htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>

    <form method="POST">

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

        <button type="submit">
            Login
        </button>

    </form>

    <p>
        Belum punya akun?
        <a href="register.php">Daftar sekarang</a>
    </p>

</div>

</body>

</html>