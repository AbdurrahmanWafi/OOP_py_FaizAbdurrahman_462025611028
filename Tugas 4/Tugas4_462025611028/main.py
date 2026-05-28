"""
TUGAS4 OOP - SPECIAL METHODS (SALDO REKENING BANK)
Pertemuan 4 | NIM: 462025611028
Special Methods: __init__, __str__, __eq__, __lt__, __gt__
"""

class RekeningBank:
    """
    Class Rekening Bank dengan Special Methods untuk perbandingan saldo
    """
    
    def __init__(self, nama_pemilik, nomor_rekening, saldo_awal=0):
        """
        Inisialisasi rekening bank
        :param nama_pemilik: str
        :param nomor_rekening: str
        :param saldo_awal: float
        """
        self.nama_pemilik = nama_pemilik
        self.nomor_rekening = nomor_rekening
        self.saldo = float(saldo_awal)
    
    def __str__(self):
        """
        Special Method: Representasi string saat print(objek)
        :return: str - Info rekening yang informatif
        """
        return (f"🏦 {self.nama_pemilik} (No: {self.nomor_rekening[-4:]})"
                f"\n   Saldo: Rp {self.saldo:,.0f}")
    
    def __eq__(self, other):
        """
        Special Method: == (sama dengan)
        :param other: RekeningBank lain
        :return: bool
        """
        if isinstance(other, RekeningBank):
            return self.saldo == other.saldo
        return False
    
    def __lt__(self, other):
        """
        Special Method: < (kurang dari)
        :param other: RekeningBank lain
        :return: bool
        """
        if isinstance(other, RekeningBank):
            return self.saldo < other.saldo
        return NotImplemented
    
    def __gt__(self, other):
        """
        Special Method: > (lebih dari)
        :param other: RekeningBank lain
        :return: bool
        """
        if isinstance(other, RekeningBank):
            return self.saldo > other.saldo
        return NotImplemented
    
    def setor(self, jumlah):
        """Method tambahan untuk demo"""
        self.saldo += jumlah
        print(f"✅ Setor Rp {jumlah:,.0f} | Saldo baru: Rp {self.saldo:,.0f}")
    
    def tarik(self, jumlah):
        """Method tambahan untuk demo"""
        if self.saldo >= jumlah:
            self.saldo -= jumlah
            print(f"✅ Tarik Rp {jumlah:,.0f} | Saldo baru: Rp {self.saldo:,.0f}")
        else:
            print("❌ Saldo tidak cukup!")


def main():
    """
    Test semua Special Methods
    """
    print("🏦 TUGAS4 - SPECIAL METHODS REKENING BANK")
    print("Pertemuan 4 | NIM: 462025611028")
    print("=" * 60)
    
    # 3 OBJECT BERBEDA
    rekening1 = RekeningBank("Budi Yantoo", "1234567890", 5000000)
    rekening2 = RekeningBank("Siti Fauzuiyah", "0987654321", 7500000) 
    rekening3 = RekeningBank("Ahnnad Ali Murtadlo", "1122334455", 5000000)
    
    print("\n1️⃣ PRINT OBJEK (__str__):")
    print("Objek 1:", rekening1)
    print("Objek 2:", rekening2)
    print("Objek 3:", rekening3)
    
    print("\n2️⃣ PERBANDINGAN SALDO:")
    print("\nA. __eq__ (==):")
    print("rekening1 == rekening3?", rekening1 == rekening3)  # True
    print("rekening1 == rekening2?", rekening1 == rekening2)  # False
    
    print("\nB. __lt__ (<):")
    print("rekening1 < rekening2?", rekening1 < rekening2)   # True
    print("rekening2 < rekening1?", rekening2 < rekening1)   # False
    
    print("\nC. __gt__ (>):")
    print("rekening2 > rekening1?", rekening2 > rekening1)   # True
    print("rekening3 > rekening2?", rekening3 > rekening2)   # False
    
    print("\n3️⃣ DEMO TRANSAKSI:")
    print("\nrekening1 (sebelum):")
    print(rekening1)
    rekening1.setor(2000000)
    print("rekening1 (sesudah setor):")
    print(rekening1)
    
    print("\nTEST PERBANDINGAN BARU:")
    print("rekening1 > rekening2?", rekening1 > rekening2)  # True sekarang!


# JALANKAN
if __name__ == "__main__":
    main()