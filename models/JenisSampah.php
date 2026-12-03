<?php
/** Model JenisSampah: jenis sampah dan harga per kg (tabel jenis_sampah). */
class JenisSampah
{
    public static function semua(): array
    {
        return Database::all('SELECT * FROM jenis_sampah ORDER BY id_jenis ASC');
    }

    /** Hanya yang aktif: dipakai untuk form setoran dan halaman harga nasabah. */
    public static function aktif(): array
    {
        return Database::all('SELECT * FROM jenis_sampah WHERE status_aktif = 1 ORDER BY id_jenis ASC');
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM jenis_sampah WHERE id_jenis = ?', 'i', [$id]);
    }

    public static function namaTerpakai(string $nama, int $except = 0): bool
    {
        return (bool) Database::one(
            'SELECT 1 AS x FROM jenis_sampah WHERE nama_jenis = ? AND id_jenis <> ?',
            'si',
            [$nama, $except]
        );
    }

    public static function create(string $nama, ?string $catatan, float $harga, int $aktif): int
    {
        Database::run(
            'INSERT INTO jenis_sampah (nama_jenis, catatan_pemilahan, harga_per_kg, status_aktif) VALUES (?, ?, ?, ?)',
            'ssdi',
            [$nama, $catatan, $harga, $aktif]
        );
        return Database::insertId();
    }

    public static function update(int $id, string $nama, ?string $catatan, float $harga, int $aktif): void
    {
        Database::run(
            'UPDATE jenis_sampah SET nama_jenis = ?, catatan_pemilahan = ?, harga_per_kg = ?, status_aktif = ?
             WHERE id_jenis = ?',
            'ssdii',
            [$nama, $catatan, $harga, $aktif, $id]
        );
    }

    /** Gagal (error 1451) jika jenis ini sudah dipakai di detail_setoran. */
    public static function delete(int $id): bool
    {
        return Database::run('DELETE FROM jenis_sampah WHERE id_jenis = ?', 'i', [$id]) > 0;
    }

    /** Total kg dan nilai per jenis (untuk dashboard dan laporan). */
    public static function rekap(): array
    {
        return Database::all(
            'SELECT j.id_jenis, j.nama_jenis,
                    COALESCE(SUM(d.berat_kg), 0) AS kg,
                    COALESCE(SUM(d.subtotal), 0) AS nilai
             FROM jenis_sampah j
             LEFT JOIN detail_setoran d ON d.id_jenis = j.id_jenis
             GROUP BY j.id_jenis, j.nama_jenis
             ORDER BY kg DESC, j.nama_jenis ASC'
        );
    }
}
