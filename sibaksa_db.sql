DROP DATABASE IF EXISTS db_sibaksa;
CREATE DATABASE db_sibaksa
USE db_sibaksa;

CREATE TABLE admin (
    id_admin INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    alamat VARCHAR(255) NULL,
    no_hp VARCHAR(20) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Saldo Nasabah sekarang disini juga
-- Kalo setoran bertambah dari detail_setoran, saldo bakal tambah juga sesuai setoran.total_nilai
-- IF penarikan = "disetujui", n.saldo-p.jumlah
CREATE TABLE nasabah (
    id_nasabah INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    alamat VARCHAR(255) NULL,
    no_hp VARCHAR(20) NULL,
    saldo DECIMAL(14,2) NOT NULL DEFAULT 0 CHECK (saldo >= 0), 
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jenis_sampah (
    id_jenis INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama_jenis VARCHAR(100) NOT NULL UNIQUE,
    harga_per_kg DECIMAL(12,2) NOT NULL CHECK (harga_per_kg >= 0), -- check: harga tidak boleh negatif
    status_aktif BOOLEAN NOT NULL DEFAULT TRUE -- 1 = aktif | 0 = nonaktif
);

-- setoran = header transaksi. Tanggal TIDAK di sini, tetapi di detail_setoran.
CREATE TABLE setoran (
    id_setoran INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_nasabah INT NOT NULL,
    id_admin INT NOT NULL,
    total_nilai DECIMAL(14,2) NOT NULL DEFAULT 0,

    KEY idx_setoran_nasabah (id_nasabah),
    KEY idx_setoran_admin (id_admin),
    CONSTRAINT fk_setoran_nasabah
        FOREIGN KEY (id_nasabah)
        REFERENCES nasabah (id_nasabah)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_setoran_admin
        FOREIGN KEY (id_admin)
        REFERENCES admin (id_admin)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

-- setoran.tanggal dipindahin kesini
CREATE TABLE detail_setoran (
    id_detail INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_setoran INT NOT NULL,
    id_jenis INT NOT NULL,
    berat_kg DECIMAL(10,2) NOT NULL CHECK (berat_kg > 0),
    harga_per_kg DECIMAL(12,2) NOT NULL,                  
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    subtotal DECIMAL(14,2) NOT NULL,

    KEY idx_detail_setoran (id_setoran),
    KEY idx_detail_jenis (id_jenis),
    KEY idx_detail_tanggal (tanggal),
    CONSTRAINT fk_detail_setoran
        FOREIGN KEY (id_setoran)
        REFERENCES setoran(id_setoran)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_detail_jenis
        FOREIGN KEY (id_jenis)
        REFERENCES jenis_sampah(id_jenis)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE penarikan (
    id_penarikan INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_nasabah INT NOT NULL,
    id_admin INT NULL,
    jumlah DECIMAL(14,2) NOT NULL CHECK (jumlah > 0),
    metode ENUM('Tunai','GoPay','OVO') NOT NULL DEFAULT 'Tunai',
    no_tujuan VARCHAR(30)   NULL,
    status ENUM('Menunggu','Disetujui','Ditolak') NOT NULL DEFAULT 'Menunggu',
    tanggal_pengajuan DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tanggal_verifikasi DATETIME NULL,

    KEY idx_penarikan_nasabah (id_nasabah),
    KEY idx_penarikan_admin (id_admin),
    CONSTRAINT fk_penarikan_nasabah
        FOREIGN KEY (id_nasabah)
        REFERENCES nasabah(id_nasabah)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_penarikan_admin
        FOREIGN KEY (id_admin)
        REFERENCES admin(id_admin)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);


-- VIEW TABLE PENGECEKAN SALDO
-- s = setoran, n = nasabah, t = penarikan
-- COALESCE(..., 0) replace NULL = 0
CREATE VIEW v_cek_saldo_nasabah AS
SELECT
    n.id_nasabah,
    n.nama,
    n.saldo AS saldo_tersimpan,
-- saldo tersimpan cuma saldo dari tabel nasabah
    COALESCE((SELECT SUM(s.total_nilai) FROM setoran s
              WHERE s.id_nasabah = n.id_nasabah), 0)
    - COALESCE((SELECT SUM(t.jumlah) FROM penarikan t
                WHERE t.id_nasabah = n.id_nasabah AND t.status = 'Disetujui'), 0)
    AS saldo_hitung,
-- saldo_hitung = 
-- total dari total_nilai dari tabel setoran dimana id_nasabah di tabel setoran dan tabel nasabah sama
-- DIKURANG
-- total dari jumlah dari tabel penarikan dimana id_nasabah di tabel penarikan dan tabel nasabah sama,
-- dan juga status penarikan = 'disetujui'
    n.saldo
    - (COALESCE((SELECT SUM(s.total_nilai) FROM setoran s
                 WHERE s.id_nasabah = n.id_nasabah), 0)
       - COALESCE((SELECT SUM(t.jumlah) FROM penarikan t
                   WHERE t.id_nasabah = n.id_nasabah AND t.status = 'Disetujui'), 0))
    AS selisih
-- selisih =
-- saldo_tersimpan
-- DIKURANG
-- saldo_hitung
FROM nasabah n;

-- ---------------------------------------------------------------------
-- DATA CONTOH
-- Login pakai value di no_hp
-- Passowrd: password
-- ---------------------------------------------------------------------
INSERT INTO admin (nama, email, password, alamat, no_hp) VALUES
    ('Rina', 'admin@sibaksa.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sekretariat RW 05', '081200000001');

-- saldo sudah disesuaikan dengan riwayat di bawah (lihat v_cek_saldo_nasabah)
INSERT INTO nasabah (nama, rt, password, alamat, no_hp, saldo) VALUES
    ('Budi Santoso', '03', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bojong Indah No. 3', '081234567801', 31100),
    ('Siti Aminah',  '03', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bojong Indah No. 5', '081322114402', 18800),
    ('Agus Pratama', '02', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bojong Indah No. 8', '085790011203', 12600),
    ('Ratna Dewi',   '04', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bojong Indah No. 11', '082155667704', 14400),
    ('Hendra Wijaya','02', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bojong Indah No. 14', '087844332105', 0);

INSERT INTO jenis_sampah (nama_jenis, catatan_pemilahan, harga_per_kg, status_aktif) VALUES
    ('Plastik PET',                'Botol minuman, tanpa tutup dan label', 3500, 1),
    ('Kardus dan kertas',          'Kering, tidak berminyak', 1800, 1),
    ('Kaleng dan logam',           'Kaleng kosong, dipipihkan', 6000, 1),
    ('Botol kaca',                 'Utuh, bilas sebelum disetor', 700, 1),
    ('Minyak jelantah',            'Saring, simpan dalam botol tertutup', 5000, 1),
    ('Baterai dan elektronik kecil','Pisahkan dari sampah lain, jangan dibongkar', 2500, 1);

-- Setoran: satu setoran = satu baris detail (sesuai form di wireframe)
INSERT INTO setoran (id_setoran, id_nasabah, id_admin, total_nilai) VALUES
    (1, 1, 1, 8750),    -- Budi
    (2, 1, 1, 7200),
    (3, 1, 1, 7200),
    (4, 1, 1, 10500),
    (5, 1, 1, 16200),
    (6, 1, 1, 1250),
    (7, 2, 1, 9800),    -- Siti
    (8, 2, 1, 9000),
    (9, 3, 1, 12600),   -- Agus
    (10, 4, 1, 14400);  -- Ratna

INSERT INTO detail_setoran (id_setoran, id_jenis, berat_kg, harga_per_kg, tanggal, subtotal) VALUES
    (1, 1, 2.50, 3500, '2026-10-04 10:00:00', 8750),
    (2, 2, 4.00, 1800, '2026-10-11 10:00:00', 7200),
    (3, 3, 1.20, 6000, '2026-10-25 10:00:00', 7200),
    (4, 1, 3.00, 3500, '2026-11-08 10:00:00', 10500),
    (5, 2, 9.00, 1800, '2026-11-15 09:00:00', 16200),
    (6, 6, 0.50, 2500, '2026-11-15 09:05:00', 1250),
    (7, 1, 2.80, 3500, '2026-11-15 09:30:00', 9800),
    (8, 2, 5.00, 1800, '2026-11-08 10:30:00', 9000),
    (9, 2, 7.00, 1800, '2026-11-01 10:00:00', 12600),
    (10, 3, 2.40, 6000, '2026-11-01 10:30:00', 14400);

INSERT INTO penarikan (id_nasabah, id_admin, jumlah, metode, no_tujuan, status, tanggal_pengajuan, tanggal_verifikasi) VALUES
    (1, 1,    20000, 'Tunai', NULL,           'Disetujui', '2026-11-10 08:00:00', '2026-11-10 10:00:00'),
    (2, NULL, 10000, 'GoPay', '081322114402', 'Menunggu',  '2026-11-20 09:00:00', NULL),
    (4, NULL,  5000, 'OVO',   '082155667704', 'Menunggu',  '2026-11-21 09:00:00', NULL);