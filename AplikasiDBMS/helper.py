import sys

# Menerima argumen dari PHP
try:
    harga = float(sys.argv[1])
    stok = int(sys.argv[2])
    total = harga * stok
    
    # Output yang akan dibaca PHP
    print(f"Rp {total:,.2f}")
except:
    print("Rp 0")