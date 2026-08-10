<?php

class Pesanan
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function buatPesanan(
        int $userId,
        string $alamat,
        array $keranjang
    ): int {

        $this->db->beginTransaction();

        try {

            $total = 0;

            // Hitung total
            foreach ($keranjang as $item) {

                $total += $item["harga"] * $item["jumlah"];

            }

            // Simpan pesanan
            $sql = "INSERT INTO pesanan
                    (user_id, alamat_pengiriman, total, status)
                    VALUES
                    (:user_id, :alamat, :total, 'menunggu')";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ":user_id" => $userId,
                ":alamat" => $alamat,
                ":total" => $total
            ]);

            $pesananId = (int) $this->db->lastInsertId();

            // Simpan detail pesanan
            $sqlDetail = "INSERT INTO detail_pesanan
                          (pesanan_id, produk_id, jumlah, harga, subtotal)
                          VALUES
                          (:pesanan_id, :produk_id, :jumlah, :harga, :subtotal)";

            $stmtDetail = $this->db->prepare($sqlDetail);

            foreach ($keranjang as $item) {

                $subtotal =
                    $item["harga"] * $item["jumlah"];

                $stmtDetail->execute([
                    ":pesanan_id" => $pesananId,
                    ":produk_id" => $item["produk_id"],
                    ":jumlah" => $item["jumlah"],
                    ":harga" => $item["harga"],
                    ":subtotal" => $subtotal
                ]);

            }

            $this->db->commit();

            return $pesananId;

        } catch (Exception $e) {

            $this->db->rollBack();

            throw $e;
        }
    }

    public function milikUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM pesanan
             WHERE user_id = :user_id
             ORDER BY id DESC"
        );

        $stmt->execute([
            ":user_id" => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}