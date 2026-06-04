"""
Modul Praktikum Pertemuan 7: Polymorphism dan Duck Typing
"""

# --- Bagian 1:.parent Class dan Method Overriding ---

class AlatPembayaran:
    """Class Induk (Parent) dengan implementasi default."""
    def proses_bayar(self, nominal):
        print(f"[Default] Membayar sejumlah Rp {nominal}")

class KartuKredit(AlatPembayaran):
    """Child Class pertama yang melakukan Override."""
    def proses_bayar(self, nominal):
        print(f"[KartuKredit] Transaksi Rp {nominal} via Stripe/Validation...")
        print("-> Status: Menunggu persetujuan OTP...")

class EWallet(AlatPembayaran):
    """Child Class kedua yang melakukan Override."""
    def proses_bayar(self, nominal):
        print(f"[EWallet] Transaksi Rp {nominal} via QR Code Scan...")
        print("-> Status: Memvalidasi saldo пользова...")

# --- Bagian 2: Duck Typing ---

# Class ini TIDAK inherit dari AlatPembayaran, tapi memiliki metode yang sama.
# Inilah inti dari Duck Typing: "Jika ia berjalan seperti bebek, maka ia adalah bebek".
class CryptoWallet:
    def proses_bayar(self, nominal):
        print(f"[Crypto] Transaksi {nominal} USDT via Blockchain...")
        print("-> Status: Menunggu konfirmasi 12 block...")

def jalankan_transaksi(objek_pembayaran, nominal):
    """
    Fungsi general (standalone) yang menerapkan Duck Typing.
    Fungsi ini tidak memeriksa isinstance(objek).
    asalkan objek tersebut memiliki method 'proses_bayar', fungsi ini bisa jalan.
    """
    print(f"\nMenggunakan objek: {type(objek_pembayaran).__name__}")
    # Polymorphism terjadi di sini
    objek_pembayaran.proses_bayar(nominal)

# --- Bagian 3: Demonstrasi ---
if __name__ == "__main__":
    print("=" * 50)
    print("DEMO POLYMORPHISM & DUCK TYPING")
    print("=" * 50)

    # Membuat objek-objek
    obj_kartu = KartuKredit()
    obj_ewallet = EWallet()
    obj_crypto = CryptoWallet() # Objek ini bukan turunan AlatPembayaran

    # List untuk iterasi
    metode_bayar = [obj_kartu, obj_ewallet, obj_crypto]

    # Memanggil fungsi yang menerima "bentuk apapun" (Duck Typing)
    for obj in metode_bayar:
        jalankan_transaksi(obj, 100000)