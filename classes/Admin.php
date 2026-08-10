<?php

require_once __DIR__ . "/User.php";

class Admin extends User
{
    // Polymorphism
    public function getDashboard(): string
    {
        return "Dashboard Admin";
    }

    public function kelolaProduk(): string
    {
        return "Admin dapat mengelola produk.";
    }
}