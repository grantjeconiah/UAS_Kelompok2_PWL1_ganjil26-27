<?php
/**
 * Flash - pesan singkat (sukses/error) yang tampil SATU kali setelah redirect.
 */
class Flash
{
    public static function set(string $tipe, string $pesan): void
    {
        $_SESSION['_flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
    }

    public static function get(): ?array
    {
        $f = $_SESSION['_flash'] ?? null;
        unset($_SESSION['_flash']);
        return $f;
    }
}
