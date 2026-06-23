# Custom Exception
class StokGalonTidakCukupError(Exception):
    def __init__(self, pesan):
        super().__init__(pesan)


# Class Utama
class PemesananGalon:
    def __init__(self, stok):
        self.stok = stok

    def pesan_galon(self, jumlah):
        if jumlah > self.stok:
            raise StokGalonTidakCukupError(
                f"Pesanan gagal! Stok galon hanya {self.stok} buah."
            )

        self.stok -= jumlah
        print(f"Pesanan berhasil sebanyak {jumlah} galon.")
        print(f"Sisa stok: {self.stok} galon")


# Program Utama
try:
    stok_awal = 10
    toko = PemesananGalon(stok_awal)

    jumlah_pesanan = int(input("Masukkan jumlah galon yang ingin dipesan: "))

    toko.pesan_galon(jumlah_pesanan)

except StokGalonTidakCukupError as e:
    print("Error:", e)

except ValueError:
    print("Input harus berupa angka!")

finally:
    print("Proses pemeriksaan pesanan telah selesai.")