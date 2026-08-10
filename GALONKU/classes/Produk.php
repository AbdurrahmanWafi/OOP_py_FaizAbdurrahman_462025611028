<?php

class Produk
{
    private PDO $db;

    private int $id;
    private string $namaProduk;
    private float $harga;
    private int $stok;
    private string $deskripsi;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Encapsulation
    public function setData(
        string $namaProduk,
        float $harga,
        int $stok,
        string $deskripsi = ""
    ): void {
        $this->namaProduk = $namaProduk;
        $this->harga = $harga;
        $this->stok = $stok;
        $this->deskripsi = $deskripsi;
    }

    public function getNamaProduk(): string
    {
        return $this->namaProduk;
    }

    public function getHarga(): float
    {
        return $this->harga;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function tambah(): bool
    {
        $sql = "INSERT INTO produk 
                (nama_produk, harga, stok, deskripsi)
                VALUES (:nama, :harga, :stok, :deskripsi)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ":nama" => $this->namaProduk,
            ":harga" => $this->harga,
            ":stok" => $this->stok,
            ":deskripsi" => $this->deskripsi
        ]);
    }

    public function semua(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM produk ORDER BY id DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function cari(int $id): ?array
{
    $stmt = $this->db->prepare(
        "SELECT * FROM produk WHERE id = :id"
    );

    $stmt->execute([
        ":id" => $id
    ]);

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    return $data ?: null;
}

public function ubah(
    int $id,
    string $namaProduk,
    float $harga,
    int $stok,
    string $deskripsi
): bool {
    $sql = "UPDATE produk
            SET nama_produk = :nama,
                harga = :harga,
                stok = :stok,
                deskripsi = :deskripsi
            WHERE id = :id";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        ":id" => $id,
        ":nama" => $namaProduk,
        ":harga" => $harga,
        ":stok" => $stok,
        ":deskripsi" => $deskripsi
    ]);
}

public function hapus(int $id): bool
{
    $stmt = $this->db->prepare(
        "DELETE FROM produk WHERE id = :id"
    );

    return $stmt->execute([
        ":id" => $id
    ]);
}
}