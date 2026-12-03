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

-- Data Dummy
-- password: "password"
INSERT INTO admin (nama, email, password, alamat, no_hp) VALUES
    ('Rina', 'admin@sibaksa.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sekretariat RW', '0800000001');

-- saldo Andi = 4500 (setor 9500, tarik 5000 yang sudah disetujui); saldo Budi = 0 (belum ada transaksi)
INSERT INTO nasabah (nama, email, password, alamat, no_hp, saldo) VALUES
    ('Andi Wijaya', 'andi@sibaksa.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bojong Indah No. 1', '0800000002', 4500),
    ('Budi Santoso', 'budi@sibaksa.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bojong Indah No. 3', '0800000003', 0);

INSERT INTO jenis_sampah (nama_jenis, harga_per_kg, status_aktif) VALUES
    ('Plastik botol', 3000, 1),
    ('Kertas', 2000, 1),
    ('Logam', 5000, 1);

INSERT INTO setoran (id_nasabah, id_admin, total_nilai) VALUES
    (1, 1, 9500); -- nasabah: 1 (Andi Wijaya), admin: 1 (Rina), total nilai setoran: 9,5k

INSERT INTO detail_setoran (id_setoran, id_jenis, berat_kg, harga_per_kg, subtotal) VALUES
    (1, 1, 2.50, 3000, 7500), -- setoran: 1, jenis: 1 (Plastik botol), berat 2,5 kg, harga 3k/kg, subtotal 7,5k
    (1, 2, 1.00, 2000, 2000); -- setoran: 1, jenis: 2 (Kertas), berat 1 kg, harga 2k/kg, subtotal 2k

INSERT INTO penarikan (id_nasabah, id_admin, jumlah, metode, no_tujuan, status, tanggal_verifikasi)
VALUES (1, 1, 5000, 'Tunai', NULL, 'Disetujui', NOW()); -- Andi tarik 5k, sudah disetujui; saldo Andi 4,5k
