<?php
/**
 * Database - pembungkus mysqli. SEMUA query memakai prepared statement:
 *   Database::all($sql, 'si', [$teks, $angka])  -> banyak baris
 *   Database::one(...)                           -> satu baris (atau null)
 *   Database::run(...)                           -> INSERT/UPDATE/DELETE, mengembalikan jumlah baris terpengaruh
 * Tipe parameter: s = string, i = integer, d = desimal.
 */
class Database
{
    private static ?mysqli $conn = null;
    private static array $cfg = [];

    public static function configure(array $cfg): void
    {
        self::$cfg = $cfg;
    }

    public static function conn(): mysqli
    {
        if (self::$conn === null) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            try {
                $c = new mysqli(self::$cfg['host'], self::$cfg['user'], self::$cfg['pass'], self::$cfg['name']);
                $c->set_charset('utf8mb4');
                self::$conn = $c;
            } catch (mysqli_sql_exception $e) {
                http_response_code(500);
                exit('Koneksi database gagal. Pastikan MySQL aktif dan database/sibaksa_db.sql sudah di-import.');
            }
        }
        return self::$conn;
    }

    private static function stmt(string $sql, string $types, array $params): mysqli_stmt
    {
        $s = self::conn()->prepare($sql);
        if ($types !== '') {
            $s->bind_param($types, ...$params);
        }
        $s->execute();
        return $s;
    }

    public static function all(string $sql, string $types = '', array $params = []): array
    {
        $s    = self::stmt($sql, $types, $params);
        $rows = $s->get_result()->fetch_all(MYSQLI_ASSOC);
        $s->close();
        return $rows;
    }

    public static function one(string $sql, string $types = '', array $params = []): ?array
    {
        $rows = self::all($sql, $types, $params);
        return $rows[0] ?? null;
    }

    public static function run(string $sql, string $types = '', array $params = []): int
    {
        $s = self::stmt($sql, $types, $params);
        $n = $s->affected_rows;
        $s->close();
        return $n;
    }

    public static function insertId(): int
    {
        return (int) self::conn()->insert_id;
    }

    // Transaksi: beberapa query berhasil semua (commit) atau dibatalkan semua (rollback).
    public static function begin(): void    { self::conn()->begin_transaction(); }
    public static function commit(): void   { self::conn()->commit(); }
    public static function rollback(): void { self::conn()->rollback(); }
}
