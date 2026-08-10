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

$id = (int) $_POST["id"];
$status = $_POST["status"];

$statusValid = [
    "dikirim",
    "selesai"
];

if (!in_array($status, $statusValid)) {
    die("Status tidak valid.");
}

$sql = "
    UPDATE pesanan
    SET status = :status
    WHERE id = :id
";

$stmt = $db->prepare($sql);

$stmt->execute([
    ":status" => $status,
    ":id" => $id
]);

header("Location: pesanan.php");

exit;