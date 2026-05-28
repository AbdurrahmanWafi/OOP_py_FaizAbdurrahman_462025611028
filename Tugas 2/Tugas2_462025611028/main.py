 
"""
TUGAS2 OOP - SMARTPHONE
NIM: 462025611028
"""

class Smartphone:
    def __init__(self, merk, model, baterai, storage):
        self.merk = merk
        self.model = model
        self.baterai = baterai
        self.storage = storage
    
    def info(self):
        print(f"📱 {self.merk} {self.model}")
        print(f"   Baterai: {self.baterai}%")
        print(f"   Storage: {self.storage} GB")
        print("─" * 30)

# OBJECT 1
iphone = Smartphone("Apple", "iPhone 15 Pro", 85, 256)

# OBJECT 2  
samsung = Smartphone("Samsung", "Galaxy S24", 92, 512)

print("1️⃣ SMARTPHONE 1:")
iphone.info()

print("2️⃣ SMARTPHONE 2:")
samsung.info()