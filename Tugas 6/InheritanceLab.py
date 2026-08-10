"""
=================================================================================
TUGAS INHERITANCE DAN DIAMOND PROBLEM
OOP Python - Pertemuan 6
=================================================================================

Nama  : [ISI NAMA ANDA]
NIM   : [ISI NIM ANDA]
Kelas : [ISI KELAS ANDA]
=================================================================================
"""

# Import library jika perlu
import os


def main():
    """Fungsi utama program"""
    
    print("\n" + "=" * 70)
    print("PROGRAM INHERITANCE & DIAMOND PROBLEM".center(70))
    print("=" * 70)
    
    # ========================================================================
    # BAGIAN 1: SINGLE INHERITANCE
    # ========================================================================
    print("\n📌 CONTOH 1: SINGLE INHERITANCE")
    print("-" * 70)
    
    # Definisikan kelas parent
    class Hewan:
        """Kelas untuk hewan"""
        
        def __init__(self, nama, warna):
            self.nama = nama
            self.warna = warna
        
        def makan(self):
            print(f"  🐾 {self.nama} sedang makan...")
        
        def tidur(self):
            print(f"  🐾 {self.nama} sedang tidur...")
        
        def info(self):
            print(f"  📊 Hewan: {self.nama}, Warna: {self.warna}")
    
    # Definisikan kelas child (inherit dari Hewan)
    class Anjing(Hewan):
        """Kelas Anjing mewarisi dari kelas Hewan"""
        
        def __init__(self, nama, warna, ras):
            # super() memanggil __init__ dari parent (Hewan)
            super().__init__(nama, warna)
            self.ras = ras
        
        def gonggong(self):
            print(f"  🐕 {self.nama} menggonggong: GUK GUK!")
        
        def duduk(self):
            print(f"  🐕 {self.nama} duduk perintah!")
    
    # Testing Single Inheritance
    print("\n  Membuat objek Anjing...")
    anjing_saya = Anjing("Buddy", "Emas", "Golden Retriever")
    
    # Memanggil methods
    anjing_saya.info()      # Warisan dari Hewan
    anjing_saya.makan()      # Warisan dari Hewan
    anjing_saya.tidur()     # Warisan dari Hewan
    anjing_saya.gonggong()  # Method Anjing
    anjing_saya.duduk()     # Method Anjing
    
    # ========================================================================
    # BAGIAN 2: MULTIPLE INHERITANCE
    # ========================================================================
    print("\n📌 CONTOH 2: MULTIPLE INHERITANCE")
    print("-" * 70)
    
    # Definisikan class-class parent
    class KemampuanTerbang:
        """Kelas untuk kemampuan terbang"""
        
        def terbang(self):
            print(f"  ✈️  Sedang terbang tinggi!")
    
    class KemampuanRenang:
        """Kelas untuk kemampuan renang"""
        
        def renang(self):
            print(f"  🏊  Sedang berenang di air!")
    
    # Multiple Inheritance: It inherits from 2 classes!
    class Itik(KemampuanTerbang, KemampuanRenang):
        """Kelas Itik mewarisi dari 2 kelas (Multiple Inheritance)"""
        
        def __init__(self, nama):
            self.nama = nama
        
        def berjalan(self):
            print(f"  🚶  {self.nama} berjalan perlahan...")
    
    # Testing Multiple Inheritance
    print("\n  Membuat objek Itik...")
    itik_saya = Itik("Itik lokal")
    
    # Memanggil methods dari kedua parent
    itik_saya.terbang()    # Dari KemampuanTerbang
    itik_saya.renang()    # Dari KemampuanRenang
    itik_saya.berjalan()  # Dari Itik sendiri
    
    # ========================================================================
    # BAGIAN 3: DIAMOND PROBLEM
    # ========================================================================
    print("\n📌 CONTOH 3: DIAMOND PROBLEM")
    print("-" * 70)
    print("""
    Struktur Diamond:
    
           Orang (Grandparent)
          /        \\
        Ayah       Ibu (Parent Classes)
          \\        /
            Anak  (Child Class - Diamond)
    """)
    
    # Kelas Grandparent
    class Orang:
        """Kelas paling atas (Grandparent)"""
        
        def __init__(self, nama):
            self.nama = nama
        
        def aktivitas(self):
            print(f"  👤 {self.nama} sedang melakukan aktivitas umum")
        
        def makan(self):
            print(f"  🍚 {self.nama} makan nasi 3x sehari")
    
    # Parent Class 1 (turun dari Orang)
    class Ayah(Orang):
        """Kelas Ayah - turunan pertama dari Orang"""
        
        def __init__(self, nama, pekerjaan):
            # Panggil __init__ dari kelas selanjutnya dalam MRO (Ibu),
            # sehingga Ibu.__init__ menerima (nama, pekerjaan) yang diperlukan.
            super().__init__(nama, pekerjaan)
            self.pekerjaan = pekerjaan
        
        def aktivitas(self):
            print(f"  👨 {self.nama} pergi kerja sebagai {self.pekerjaan}")
            # super() memanggil aktivitas dari parent (Orang)
            super().aktivitas()
    
    # Parent Class 2 (turun dari Orang)
    class Ibu(Orang):
        """Kelas Ibu - turunan pertama dari Orang"""
        
        def __init__(self, nama, pekerjaan):
            super().__init__(nama)
            self.pekerjaan = pekerjaan
        
        def aktivitas(self):
            print(f"  👩 {self.nama} bekerja sebagai {self.pekerjaan}")
            # super() memanggil aktivitas dari parent (Orang)
            super().aktivitas()
    
    # Child Class (turun dari Ayah dan Ibu) - DIAMOND PROBLEM
    class Anak(Ayah, Ibu):
        """Kelas Anak - turunan dari Ayah dan Ibu (Diamond Problem)"""
        
        def __init__(self, nama, nama_ayah, nama_ibu):
            # Memanggil __init__ secara kooperatif agar atribut dasar terinisialisasi
            # Gunakan nama anak untuk atribut `nama` pada instance ini
            super().__init__(nama, "Karyawan")
            # Simpan nama orang tua sebagai atribut terpisah
            self.nama_ayah = nama_ayah
            self.nama_ibu = nama_ibu
        
        def aktivitas(self):
            print(f"  👶 {self.nama} adalah anak dari {self.nama_ayah} dan {self.nama_ibu}")
            # super() akan mengikuti MRO (Method Resolution Order)
            # MRO: Anak → Ayah → Ibu → Orang → object
            super().aktivitas()
        
        def sekolah(self):
            print(f"  🎒 {self.nama} berangkat ke sekolah")
    
    # Testing Diamond Problem
    print("\n  Membuat objek Anak...")
    anak_ku = Anak("Budi", "Andi", "Siti")
    
    print("\n  Memanggil aktivitas():")
    anak_ku.aktivitas()
    
    print("\n  Memanggil sekolah():")
    anak_ku.sekolah()
    
    print("\n  Menampilkan MRO (Method Resolution Order):")
    print("  Urutan yang diikuti Python saat memanggil method:")
    for no, klas in enumerate(Anak.__mro__):
        print(f"    {no + 1}. {klas.__name__}")
    
    # Penjelasan MRO
    print("""
    📝 PENJELASAN MRO:
    - Python menggunakan C3 Linearization
    - Urutan MRO: Anak → Ayah → Ibu → Orang → object
    - Ketika super().aktivitas() dipanggil di Anak,
      Python akan mencari di Ayah terlebih dahulu
    - Ini menghindari ambiguitas Diamond Problem!
    """)
    
    # ========================================================================
    # BAGIAN 4: MULTILEVEL INHERITANCE
    # ========================================================================
    print("\n📌 CONTOH 4: MULTILEVEL INHERITANCE")
    print("-" * 70)
    print("""
    Struktur Multilevel:
    
    Kendaraan
       ↓
    Motor
       ↓
    MotorSport
    """)
    
    class Kendaraan:
        """Kelas utama Kendaraan"""
        
        def __init__(self, merk):
            self.merk = merk
        
        def jalan(self):
            print(f"  🛣️  {self.merk} sedang berjalan")
    
    class Motor(Kendaraan):
        """Motor mewarisi dari Kendaraan"""
        
        def __init__(self, merk, tipe):
            super().__init__(merk)
            self.tipe = tipe
        
        def klakson(self):
            print(f"  🔊 {self.merk}({self.tipe}) berbunyi: TIN TIN!")
    
    class MotorSport(Motor):
        """MotorSport mewarisi dari Motor (level 3)"""
        
        def __init__(self, merk, tipe, kecepatan):
            super().__init__(merk, tipe)
            self.kecepatan = kecepatan
        
        def turbo(self):
            print(f"  💨 {self.merk} mengaktifkan turbo!")
    
    # Testing Multilevel
    print("\n  Membuat objek MotorSport...")
    motorcycle = MotorSport("Ducati", "Sport", "280 km/j")
    
    motorcycle.jalan()      # Dari Kendaraan
    motorcycle.klakson()   # Dari Motor
    motorcycle.turbo()     # Dari MotorSport
    
    # ========================================================================
    # RINGKASAN
    # ========================================================================
    print("\n" + "=" * 70)
    print("📋 RINGKASAN")
    print("=" * 70)
    print("""
    1. SINGLE INHERITANCE: Class mewarisi dari SATU parent
       Contoh: class Anjing(Hewan)
    
    2. MULTIPLE INHERITANCE: Class mewarisi dari LEBIH DARI SATU parent
       Contoh: class Itik(Terbang, Renang)
    
    3. MULTILEVEL INHERITANCE: Class mewarisi berantai
       Contoh: class Anak(Nenek) → class Ibu(Anak) → class Anak(Ibu)
    
    4. DIAMOND PROBLEM: Class D mewarisi dari B dan C,
       dimana B dan C sama-sama turunan dari A
    
    🔑 super() digunakan untuk memanggil method dari parent class
    🔑 MRO (Method Resolution Order) menentukan urutan pemanggilan
    """)
    
    print("\n" + "=" * 70)
    print("Program selesai!".center(70))
    print("=" * 70 + "\n")


# Eksekusi program
if __name__ == "__main__":
    main()