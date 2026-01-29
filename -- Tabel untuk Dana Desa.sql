-- Tabel untuk Dana Desa
CREATE TABLE dana_desa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bulan VARCHAR(20) NOT NULL,
    keterangan TEXT NOT NULL,
    nominal DECIMAL(15,2) NOT NULL,
    status ENUM('Selesai', 'Proses', 'Belum') DEFAULT 'Belum'
);

-- Tabel untuk Laporan Pengaduan
CREATE TABLE pengaduan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelapor VARCHAR(100),
    isi_laporan TEXT NOT NULL,
    foto_bukti VARCHAR(255),
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Isi Data Awal (Supaya dashboard tidak kosong)
INSERT INTO dana_desa (bulan, keterangan, nominal, status) VALUES 
('Januari', 'Paving Blok RT 01', 50000000, 'Selesai'),
('Februari', 'Renovasi Posyandu', 25000000, 'Selesai'),
('Maret', 'Beli Bibit Ikan', 100000000, 'Proses');