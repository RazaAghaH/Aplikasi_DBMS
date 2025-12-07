-- 1. Membuat Tabel Utama (barang)
CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    stok INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Membuat Trigger (cek_stok_before_insert)
-- Fungsi: Memastikan Stok tidak negatif sebelum disimpan.
DELIMITER $$
CREATE TRIGGER cek_stok_before_insert BEFORE INSERT ON barang
FOR EACH ROW
BEGIN
    IF NEW.stok < 0 THEN
        -- Jika stok negatif, paksa nilai stok menjadi 0
        SET NEW.stok = 0;
    END IF;
END$$
DELIMITER ;

-- 3. Membuat Function (hitung_pajak)
-- Fungsi: Menghitung 10% dari harga barang.
DELIMITER $$
CREATE FUNCTION hitung_pajak(harga DECIMAL(10,2)) RETURNS DECIMAL(10,2)
DETERMINISTIC
BEGIN
    RETURN harga * 0.1;
END$$
DELIMITER ;

-- 4. Membuat Stored Procedure (tambah_barang)
-- Fungsi: Menyediakan cara cepat bagi PHP untuk menambah data.
DELIMITER $$
CREATE PROCEDURE tambah_barang(IN p_nama VARCHAR(100), IN p_harga DECIMAL(10,2), IN p_stok INT)
BEGIN
    INSERT INTO barang (nama_barang, harga, stok) VALUES (p_nama, p_harga, p_stok);
END$$
DELIMITER ;

-- 5. Membuat View (view_barang_tersedia)
-- Fungsi: Hanya menampilkan barang yang stoknya lebih dari 0 dan menampilkan pajak (menggunakan FUNCTION).
CREATE VIEW view_barang_tersedia AS
SELECT id, nama_barang, harga, stok, hitung_pajak(harga) as pajak
FROM barang
WHERE stok > 0;