<?php

require_once "../classes/User.php";
require_once "../classes/Admin.php";
require_once "../classes/Pelanggan.php";
require_once "../classes/Kurir.php";

$users = [
    new Admin(1, "Administrator", "admin"),
    new Pelanggan(2, "Wafi", "wafi"),
    new Kurir(3, "Budi", "budi")
];

foreach ($users as $user) {
    echo "<h2>" . $user->getDashboard() . "</h2>";
    echo "<p>Nama: " . $user->getNama() . "</p>";
    echo "<hr>";
}