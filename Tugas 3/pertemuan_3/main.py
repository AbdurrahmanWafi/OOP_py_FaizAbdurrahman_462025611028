"""
TUGAS3 OOP ADVANCED - SISTEM INVENTARIS TOKO
Pertemuan 3 - NIM: 462025611028
Fitur: Instance Methods + Static Method
"""

class InventarisToko:
    """
    Class untuk mengelola inventaris produk di toko
    """
    
    def __init__(self, nama_produk, harga, stok):
        """
        Constructor
        :param nama_produk: str
        :param harga: float
        :param stok: int
        """
        self.nama_produk = nama_produk
        self.harga = harga
        self.stok = stok
    
    def hitung_nilai_stok(self):
        """
        INSTANCE METHOD 1: Menghitung nilai total stok (harga * stok)
        Menggunakan self untuk akses atribut objek
        :return: float - Nilai total stok
        """
        nilai_total = self.harga * self.stok
        print(f"💰 Nilai stok {self.nama_produk}: Rp {nilai_total:,.0f}")
        return nilai_total
    
    def jual_produk(self, jumlah):
        """
        INSTANCE METHOD 2: Simulasi penjualan produk
        Mengurangi stok & hitung pendapatan
        :param jumlah: int - Jumlah produk terjual
        :return: float - Pendapatan penjualan
        """
        if self.stok >= jumlah:
            self.stok -= jumlah
            pendapatan = jumlah * self.harga
            print(f"✅ Terjual {jumlah} {self.nama_produk}")
            print(f"   Pendapatan: Rp {pendapatan:,.0f}")
            print(f"   Stok tersisa: {self.stok}")
            return pendapatan
        else:
            print(f"❌ Stok {self.nama_produk} tidak cukup! (Tersisa: {self.stok})")
            return 0
    
    @staticmethod
    def hitung_diskon(harga_asli, persen_diskon):
        """
        STATIC METHOD: Hitung harga diskon
        Tidak butuh data objek (self), hanya parameter biasa
        :param harga_asli: float
        :param persen_diskon: float (0-100)
        :return: float - Harga setelah diskon
        """
        diskon = harga_asli * (persen_diskon / 100)
        harga_diskon = harga_asli - diskon
        print(f"🛒 Diskon {persen_diskon}% dari Rp {harga_asli:,.0f} = Rp {harga_diskon:,.0f}")
        return harga_diskon


def main():
    """
    Fungsi utama - Test semua methods
    """
    print("🏪 TUGAS3 - SISTEM INVENTARIS TOKO")
    print("Pertemuan 3 | NIM: 462025611028")
    print("=" * 50)
    
    # OBJECT 1: Laptop Gaming
    laptop = InventarisToko("Laptop Gaming", 15000000, 5)
    
    # OBJECT 2: Mouse Wireless
    mouse = InventarisToko("Mouse Wireless", 150000, 25)
    
    print("\n1️⃣ INVENTARIS LAPTOP GAMING:")
    laptop.hitung_nilai_stok()  # Instance Method 1
    laptop.jual_produk(2)       # Instance Method 2
    
    print("\n2️⃣ INVENTARIS MOUSE WIRELESS:")
    mouse.hitung_nilai_stok()   # Instance Method 1
    mouse.jual_produk(10)       # Instance Method 2
    
    print("\n3️⃣ STATIC METHOD (via Class):")
    InventarisToko.hitung_diskon(1000000, 20)  # Static Method via Class
    
    print("\n4️⃣ STATIC METHOD (via Object):")
    laptop.hitung_diskon(500000, 15)           # Static Method via Object


# JALANKAN PROGRAM
if __name__ == "__main__":
    main()