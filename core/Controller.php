<?php
/**
 * Controller - kelas induk semua controller.
 * Method di sini bertipe protected, jadi TIDAK bisa dipanggil lewat URL.
 */
abstract class Controller
{
    /** Tampilkan view di dalam layout. Variabel di $data tersedia di view. */
    protected function view(string $file, array $data = [], string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require APP_PATH . '/views/' . $file . '.php';
        $content = ob_get_clean();

        if ($layout !== '') {
            require APP_PATH . '/views/layouts/' . $layout . '.php';
        } else {
            echo $content;
        }
    }

    protected function redirect(string $route, array $params = []): void
    {
        header('Location: ' . url($route, $params));
        exit;
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /** Wajib login dan berperan $role. Tanpa login -> ke halaman masuk; peran salah -> 403. */
    protected function requireRole(string $role): void
    {
        if (!Auth::check()) {
            Flash::set('error', 'Silakan masuk terlebih dahulu.');
            $this->redirect('auth/login');
        }
        if (Auth::role() !== $role) {
            http_response_code(403);
            $this->view('errors/403', ['title' => 'Akses ditolak', 'nav' => '']);
            exit;
        }
    }

    /** Hanya menerima POST dengan token CSRF yang benar; selain itu kembali ke $kembali. */
    protected function requirePost(string $kembali): void
    {
        if (!$this->isPost()) {
            $this->redirect($kembali);
        }
        if (!Csrf::valid()) {
            Flash::set('error', 'Sesi formulir tidak valid. Silakan coba lagi.');
            $this->redirect($kembali);
        }
    }
}
