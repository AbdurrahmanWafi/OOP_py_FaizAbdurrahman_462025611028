<?php

require_once __DIR__ . "/User.php";

class Kurir extends User
{
    // Polymorphism
    public function getDashboard(): string
    {
        return "Dashboard Kurir";
    }

    public function antarPesanan(): string
    {
        return "Kurir dapat mengantar pesanan.";
    }
}