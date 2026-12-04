<?php
/**
 * AuthController - masuk (login), daftar (registrasi nasabah), dan keluar (logout).
 *
 * Alur login:
 *   1. Pengguna mengisi nomor telepon + kata sandi (form POST + token CSRF)
 *   2. Cari nomor itu di tabel admin; jika tidak ada, cari di tabel nasabah
 *   3. password_verify() membandingkan kata sandi dengan hash di database
 *   4. Berhasil -> simpan id, peran, nama di SESSION -> arahkan ke halaman sesuai peran
 */
class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::home());
        }

        $errors = [];
        if ($this->isPost()) {
            if (!Csrf::valid()) {
                $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
            } else {
                $hp   = normalisasiHp((string) ($_POST['no_hp'] ?? ''));
                $pass = (string) ($_POST['password'] ?? '');

                if ($hp === '' || $pass === '') {
                    $errors[] = 'Nomor telepon dan kata sandi wajib diisi.';
                } else {
                    $role = 'admin';
                    $user = Admin::findByPhone($hp);
                    if (!$user) {
                        $role = 'nasabah';
                        $user = Nasabah::findByPhone($hp);
                    }

                    if ($user && password_verify($pass, $user['password'])) {
                        Auth::login($user, $role);
                        $this->redirect(Auth::home());
                    }
                    // Pesan sengaja sama untuk "nomor tidak ada" dan "sandi salah".
                    $errors[] = 'Nomor telepon atau kata sandi salah.';
                }
            }
        }

        $this->view('auth/login', [
            'title'  => 'Masuk',
            'errors' => $errors,
            'hp'     => (string) ($_POST['no_hp'] ?? ''),
        ], 'auth');
    }

    public function register(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::home());
        }

        $errors = [];
        if ($this->isPost()) {
            if (!Csrf::valid()) {
                $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
            } else {
                [$errors, $data] = Nasabah::validasi($_POST, 0, true);
                if (!$errors) {
                    Nasabah::create(
                        $data['nama'],
                        $data['rt'],
                        $data['no_hp'],
                        password_hash($data['password'], PASSWORD_DEFAULT)
                    );
                    Flash::set('sukses', 'Pendaftaran berhasil. Silakan masuk dengan nomor teleponmu.');
                    $this->redirect('auth/login');
                }
            }
        }

        $this->view('auth/register', [
            'title'  => 'Daftar',
            'errors' => $errors,
            'old'    => [
                'nama'  => (string) ($_POST['nama'] ?? ''),
                'rt'    => (string) ($_POST['rt'] ?? ''),
                'no_hp' => (string) ($_POST['no_hp'] ?? ''),
            ],
        ], 'auth');
    }

    public function logout(): void
    {
        $this->requirePost('');
        Auth::logout();
        header('Location: ' . url('auth/login'));
        exit;
    }
}
