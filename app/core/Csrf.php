<?php
/**
 * Csrf - token pada setiap form POST agar permintaan palsu dari situs lain ditolak.
 */
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function valid(): bool
    {
        return isset($_POST['_token'], $_SESSION['_csrf'])
            && hash_equals($_SESSION['_csrf'], (string) $_POST['_token']);
    }
}
