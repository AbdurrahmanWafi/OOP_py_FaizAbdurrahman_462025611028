<?php

require_once __DIR__ . "/User.php";

class Pelanggan extends User
{
    // Polymorphism
    public function getDashboard(): string
    {
        return "Dashboard Pelanggan";
    }

    public function pesanGalon(): string
    {
        return "Pelanggan dapat melakukan pemesanan galon.";
    }
}