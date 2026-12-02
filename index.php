<?php
/**
 * index.php - FRONT CONTROLLER (pintu masuk semua halaman)
 * ---------------------------------------------------------------------
 * Semua request lewat file ini. Alurnya (pola MVC):
 *   1. URL berbentuk index.php?r=controller/action  (contoh: ?r=warga/beranda)
 *   2. File ini memuat helper + autoload class, lalu menyambungkan database
 *   3. Router mencari class {Controller}Controller dan method {action}
 *   4. Controller memanggil Model (data) lalu menampilkan View (tampilan)
 */
define('ROOT_PATH', __DIR__);
define('APP_PATH', __DIR__ . '/app');

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

require APP_PATH . '/core/helpers.php';

// Autoload: class dicari otomatis di folder core, models, controllers.
spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = APP_PATH . '/' . $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

Database::configure(config('db'));

try {
    // 1) Baca rute dari URL. Kosong -> arahkan ke halaman awal sesuai peran.
    $route = trim((string) ($_GET['r'] ?? ''), '/');
    if ($route === '') {
        header('Location: ' . url(Auth::check() ? Auth::home() : 'auth/login'));
        exit;
    }

    $parts      = array_pad(explode('/', $route, 2), 2, 'index');
    $controller = $parts[0];
    $action     = $parts[1];

    // 2) Hanya huruf kecil yang diizinkan (mencegah pemanggilan method sembarangan).
    if (!preg_match('/^[a-z]+$/', $controller) || !preg_match('/^[a-z]+$/', $action)) {
        throw new RuntimeException('Rute tidak valid.', 404);
    }

    $class = ucfirst($controller) . 'Controller';
    if (!class_exists($class) || !is_subclass_of($class, 'Controller')
        || !method_exists($class, $action) || !(new ReflectionMethod($class, $action))->isPublic()) {
        throw new RuntimeException('Halaman tidak ditemukan.', 404);
    }

    // 3) Jalankan action milik controller.
    (new $class())->$action();

} catch (Throwable $e) {
    $kode = ($e->getCode() === 404) ? 404 : 500;
    http_response_code($kode);
    $pesan = ($kode === 404) ? 'Halaman tidak ditemukan.' : 'Terjadi kesalahan pada server.';
    if (config('app.debug') && $kode === 500) {
        $pesan .= ' [' . get_class($e) . '] ' . $e->getMessage();
    }
    echo '<!DOCTYPE html><meta charset="UTF-8"><title>Error</title>'
       . '<body style="font-family:system-ui;padding:32px"><h1>' . $kode . '</h1><p>'
       . htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') . '</p><p><a href="'
       . htmlspecialchars(url(''), ENT_QUOTES, 'UTF-8') . '">Kembali</a></p></body>';
}
