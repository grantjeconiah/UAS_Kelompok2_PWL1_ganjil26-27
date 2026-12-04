<?php
/** Model Admin: akun pengurus bank sampah (tabel admin). */
class Admin
{
    public static function findByPhone(string $hp): ?array
    {
        return Database::one('SELECT * FROM admin WHERE no_hp = ?', 's', [$hp]);
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT * FROM admin WHERE id_admin = ?', 'i', [$id]);
    }
}
