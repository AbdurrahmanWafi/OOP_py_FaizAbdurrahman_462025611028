<?php

abstract class User
{
    // Encapsulation
    private int $id;
    private string $nama;
    private string $username;

    public function __construct(
        int $id,
        string $nama,
        string $username
    ) {
        $this->id = $id;
        $this->nama = $nama;
        $this->username = $username;
    }

    // Getter
    public function getId(): int
    {
        return $this->id;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    // Abstraction
    abstract public function getDashboard(): string;
}