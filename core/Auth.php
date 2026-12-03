<?php
/**
 * Auth - mengelola login lewat SESSION. Dua peran: 'admin' dan 'nasabah'.
 * Session hanya menyimpan id, peran, dan nama (bukan password).
 */
class Auth
{
    public static function login(array $user, string $role): void
    {
        session_regenerate_id(true);   // cegah session fixation
        $_SESSION['user'] = [
            'id'   => (int) $user[$role === 'admin' ? 'id_admin' : 'id_nasabah'],
            'role' => $role,
            'nama' => $user['nama'],
        ];
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    public static function id(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    /** Halaman awal setelah login, sesuai peran. */
    public static function home(): string
    {
        return self::role() === 'admin' ? 'admin/dashboard' : 'warga/beranda';
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
