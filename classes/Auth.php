<?php

class Auth
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function register(
        string $nama,
        string $username,
        string $password,
        string $noHp,
        string $alamat
    ): bool {
        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users
                (nama, username, password, no_hp, alamat, role)
                VALUES
                (:nama, :username, :password, :no_hp, :alamat, 'pelanggan')";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":nama" => $nama,
            ":username" => $username,
            ":password" => $passwordHash,
            ":no_hp" => $noHp,
            ":alamat" => $alamat
        ]);
    }

    public function login(
        string $username,
        string $password
    ): ?array {

        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE username = :username"
        );

        $stmt->execute([
            ":username" => $username
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify(
            $password,
            $user["password"]
        )) {
            return $user;
        }

        return null;
    }
}