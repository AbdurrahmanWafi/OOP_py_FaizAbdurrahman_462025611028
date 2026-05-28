class DompetDigital:
    def __init__(self, nama_pemilik, pin_awal, saldo_awal=0):
        """
        Inisialisasi Dompet Digital dengan data sensitif yang dienkapsulasi
        """
        self.__nama_pemilik = nama_pemilik
        self.__pin = pin_awal
        self.__saldo = saldo_awal
        self.__transaksi = []  # Riwayat transaksi (private)
        
        print(f"Dompet Digital '{nama_pemilik}' berhasil dibuat!")
    
    # GETTER METHODS (Akses aman ke data private)
    def get_nama_pemilik(self):
        """Mengembalikan nama pemilik (tidak perlu PIN)"""
        return self.__nama_pemilik
    
    def get_saldo(self, pin):
        """Getter saldo dengan verifikasi PIN"""
        if self.__verifikasi_pin(pin):
            return f"Saldo Anda: Rp {self.__saldo:,.0f}"
        return "❌ PIN salah! Akses ditolak."
    
    def get_riwayat_transaksi(self, pin):
        """Getter riwayat transaksi dengan verifikasi PIN"""
        if self.__verifikasi_pin(pin):
            if not self.__transaksi:
                return "Belum ada riwayat transaksi."
            return "\n".join(self.__transaksi[-5:])  # 5 transaksi terakhir
        return "❌ PIN salah! Akses ditolak."
    
    # METODE VALIDASI & MODIFIKASI
    def __verifikasi_pin(self, pin):
        """Metode private untuk verifikasi PIN"""
        return pin == self.__pin
    
    def cek_saldo(self, pin):
        """Cek saldo dengan validasi PIN"""
        return self.get_saldo(pin)
    
    def set_pin_baru(self, pin_lama, pin_baru):
        """Ubah PIN dengan verifikasi PIN lama"""
        if self.__verifikasi_pin(pin_lama):
            self.__pin = pin_baru
            self.__tambah_transaksi(f"PIN berhasil diubah")
            return "✅ PIN berhasil diubah!"
        return "❌ PIN lama salah!"
    
    def tambah_saldo(self, pin, jumlah):
        """Topup saldo dengan validasi PIN"""
        if self.__verifikasi_pin(pin) and jumlah > 0:
            self.__saldo += jumlah
            self.__tambah_transaksi(f"Topup +Rp {jumlah:,.0f} | Saldo: Rp {self.__saldo:,.0f}")
            return f"✅ Topup berhasil! Saldo sekarang: Rp {self.__saldo:,.0f}"
        elif jumlah <= 0:
            return "❌ Jumlah harus lebih dari 0!"
        return "❌ PIN salah!"
    
    def tarik_tunai(self, pin, jumlah):
        """Tarik tunai dengan validasi PIN dan cek saldo"""
        if not self.__verifikasi_pin(pin):
            return "❌ PIN salah!"
        if jumlah > self.__saldo:
            return "❌ Saldo tidak mencukupi!"
        if jumlah <= 0:
            return "❌ Jumlah harus lebih dari 0!"
        
        self.__saldo -= jumlah
        self.__tambah_transaksi(f"Tarik tunai -Rp {jumlah:,.0f} | Saldo: Rp {self.__saldo:,.0f}")
        return f"✅ Penarikan berhasil! Saldo tersisa: Rp {self.__saldo:,.0f}"
    
    def __tambah_transaksi(self, deskripsi):
        """Metode private untuk menambah riwayat transaksi"""
        timestamp = "2024-01-15 10:30"  # Simulasi timestamp
        self.__transaksi.append(f"[{timestamp}] {deskripsi}")
    
    # DEMONSTRASI ERROR AKSES DIREKT (akan di-comment)
    # print(dompet.__saldo)  # AttributeError: 'DompetDigital' object has no attribute '__saldo'
    # dompet.__pin = "1234"  # Tidak akan mengubah PIN asli

def main():
    print("=" * 60)
    print("🛡️  SISTEM DOMPET DIGITAL - ENCAPSULATION DEMO")
    print("=" * 60)
    
    # INSTANSIASI OBJECT
    dompet = DompetDigital("Budi Santoso", "123456", 1000000)
    
    print("\n📋 INFORMASI PEMILIK (Public Access):")
    print(f"Nama: {dompet.get_nama_pemilik()}")
    
    print("\n🔒 TEST AKSES DATA PRIVATE (Dengan & Tanpa Validasi):")
    
    # TEST PIN BENAR
    print("\n✅ TEST DENGAN PIN BENAR (123456):")
    print(dompet.cek_saldo("123456"))
    print(dompet.tambah_saldo("123456", 500000))
    print(dompet.tarik_tunai("123456", 200000))
    print("\nRiwayat Transaksi:")
    print(dompet.get_riwayat_transaksi("123456"))
    
    # TEST PIN SALAH
    print("\n❌ TEST DENGAN PIN SALAH (999999):")
    print(dompet.cek_saldo("999999"))
    print(dompet.tarik_tunai("999999", 100000))
    
    # TEST UBAH PIN
    print("\n🔑 TEST UBAH PIN:")
    print(dompet.set_pin_baru("123456", "789012"))
    print("Cek saldo dengan PIN baru:", dompet.cek_saldo("789012"))
    
    # TEST ERROR KONDISI
    print("\n⚠️  TEST ERROR CONDITIONS:")
    print(dompet.tarik_tunai("789012", 2000000))  # Saldo tidak cukup
    print(dompet.tambah_saldo("789012", -1000))   # Jumlah negatif
    
    print("\n" + "=" * 60)
    print("🎉 DEMONSTRASI ENCAPSULATION BERHASIL!")
    print("✅ Data private aman dari akses langsung")
    print("✅ Validasi PIN berfungsi dengan baik")
    print("✅ Getter methods bekerja dengan aman")
    print("=" * 60)

if __name__ == "__main__":
    main()