<?php
/**
 * Model Nasabah: akun warga (tabel nasabah).
 * Kolom saldo TIDAK pernah diubah dari sini lewat form; saldo hanya berubah
 * di dalam transaksi pada model Setoran (bertambah) dan Penarikan (berkurang).
 */
class Nasabah
{
    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM nasabah WHERE id_nasabah = ?', 'i', [$id]);
    }

    public static function findByPhone(string $hp): ?array
    {
        return Database::one('SELECT * FROM nasabah WHERE no_hp = ?', 's', [$hp]);
    }

    /** Nomor telepon dipakai login, jadi harus unik di tabel admin DAN nasabah. */
    public static function phoneTaken(string $hp, int $exceptNasabah = 0): bool
    {
        if (Database::one('SELECT 1 AS x FROM admin WHERE no_hp = ?', 's', [$hp])) {
            return true;
        }
        return (bool) Database::one(
            'SELECT 1 AS x FROM nasabah WHERE no_hp = ? AND id_nasabah <> ?',
            'si',
            [$hp, $exceptNasabah]
        );
    }

    /** Daftar nasabah + total kg yang pernah disetor. */
    public static function all(): array
    {
        return Database::all(
            'SELECT n.id_nasabah, n.nama, n.rt, n.no_hp, n.saldo,
                    COALESCE((SELECT SUM(d.berat_kg)
                              FROM setoran s
                              JOIN detail_setoran d ON d.id_setoran = s.id_setoran
                              WHERE s.id_nasabah = n.id_nasabah), 0) AS total_kg
             FROM nasabah n
             ORDER BY n.nama ASC'
        );
    }

    /** Untuk dropdown pilih nasabah. */
    public static function pilihan(): array
    {
        return Database::all('SELECT id_nasabah, nama, rt FROM nasabah ORDER BY nama ASC');
    }

    public static function create(string $nama, string $rt, string $hp, string $hash): int
    {
        Database::run(
            'INSERT INTO nasabah (nama, rt, no_hp, password) VALUES (?, ?, ?, ?)',
            'ssss',
            [$nama, $rt, $hp, $hash]
        );
        return Database::insertId();
    }

    public static function update(int $id, string $nama, string $rt, string $hp): void
    {
        Database::run(
            'UPDATE nasabah SET nama = ?, rt = ?, no_hp = ? WHERE id_nasabah = ?',
            'sssi',
            [$nama, $rt, $hp, $id]
        );
    }

    public static function updatePassword(int $id, string $hash): void
    {
        Database::run('UPDATE nasabah SET password = ? WHERE id_nasabah = ?', 'si', [$hash, $id]);
    }

    /** Gagal (error 1451) jika nasabah sudah punya setoran/penarikan. */
    public static function delete(int $id): bool
    {
        return Database::run('DELETE FROM nasabah WHERE id_nasabah = ?', 'i', [$id]) > 0;
    }

    public static function count(): int
    {
        return (int) Database::one('SELECT COUNT(*) AS n FROM nasabah')['n'];
    }

    public static function totalSaldo(): float
    {
        return (float) Database::one('SELECT COALESCE(SUM(saldo), 0) AS t FROM nasabah')['t'];
    }

    /**
     * Validasi data nasabah (dipakai registrasi dan form admin).
     * Mengembalikan [daftar_error, data_bersih].
     * Password opsional saat edit ($wajibPassword = false): kosong berarti tidak diubah.
     */
    public static function validasi(array $in, int $except = 0, bool $wajibPassword = true): array
    {
        $errors = [];
        $nama  = trim((string) ($in['nama'] ?? ''));
        $rt    = trim((string) ($in['rt'] ?? ''));
        $hp    = normalisasiHp((string) ($in['no_hp'] ?? ''));
        $pass  = (string) ($in['password'] ?? '');
        $pass2 = (string) ($in['password2'] ?? '');

        if ($nama === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        } elseif (mb_strlen($nama) > 100) {
            $errors[] = 'Nama maksimal 100 karakter.';
        }

        if ($rt === '') {
            $errors[] = 'RT wajib diisi.';
        } elseif (!preg_match('/^\d{1,3}$/', $rt)) {
            $errors[] = 'RT harus berupa angka (maksimal 3 digit).';
        }

        if (!hpValid($hp)) {
            $errors[] = 'Nomor telepon tidak valid (contoh: 0812-3456-7801).';
        } elseif (self::phoneTaken($hp, $except)) {
            $errors[] = 'Nomor telepon sudah terdaftar.';
        }

        if ($wajibPassword || $pass !== '') {
            if (strlen($pass) < 6) {
                $errors[] = 'Kata sandi minimal 6 karakter.';
            } elseif (isset($in['password2']) && $pass !== $pass2) {
                $errors[] = 'Ulangi kata sandi tidak sama.';
            }
        }

        return [$errors, ['nama' => $nama, 'rt' => $rt, 'no_hp' => $hp, 'password' => $pass]];
    }
}
