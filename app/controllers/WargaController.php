<?php
/**
 * WargaController - halaman untuk peran NASABAH (hanya melihat data miliknya sendiri).
 * Id nasabah SELALU diambil dari session (Auth::id()), tidak pernah dari URL,
 * sehingga nasabah tidak bisa melihat data nasabah lain.
 */
class WargaController extends Controller
{
    public function __construct()
    {
        $this->requireRole('nasabah');
    }

    public function beranda(): void
    {
        $id = Auth::id();
        $this->view('warga/beranda', [
            'title'     => 'Beranda',
            'nav'       => 'beranda',
            'n'         => Nasabah::find($id),
            'ring'      => Setoran::ringkasanNasabah($id),
            'terakhir'  => array_slice(Setoran::riwayatNasabah($id), 0, 4),
        ]);
    }

    public function riwayat(): void
    {
        $id = Auth::id();
        $this->view('warga/riwayat', [
            'title' => 'Riwayat transaksi',
            'nav'   => 'riwayat',
            'n'     => Nasabah::find($id),
            'rows'  => Setoran::riwayatNasabah($id),
        ]);
    }

    public function harga(): void
    {
        $this->view('warga/harga', [
            'title' => 'Harga sampah',
            'nav'   => 'harga',
            'jenis' => JenisSampah::aktif(),
        ]);
    }

    /** Form pengajuan penarikan. */
    public function tarik(): void
    {
        $this->tampilkanFormTarik([], '', 'Tunai', '');
    }

    /** Memproses pengajuan penarikan (POST). Saldo BELUM berkurang; menunggu persetujuan admin. */
    public function ajukan(): void
    {
        $this->requirePost('warga/tarik');

        $id       = Auth::id();
        $n        = Nasabah::find($id);
        $tersedia = (float) $n['saldo'] - Penarikan::totalMenunggu($id);

        $jumlah = parseRupiah((string) ($_POST['jumlah'] ?? ''));
        $metode = (string) ($_POST['metode'] ?? 'Tunai');
        $tujuan = trim((string) ($_POST['no_tujuan'] ?? ''));
        $errors = [];

        if ($jumlah <= 0) {
            $errors[] = 'Jumlah penarikan wajib diisi.';
        } elseif ($jumlah > $tersedia) {
            $errors[] = 'Jumlah melebihi saldo yang tersedia (' . rupiah($tersedia) . ').';
        }
        if (!in_array($metode, ['Tunai', 'GoPay', 'OVO'], true)) {
            $errors[] = 'Metode penarikan tidak valid.';
        }
        if ($metode !== 'Tunai' && $tujuan === '') {
            $errors[] = 'Nomor tujuan wajib diisi untuk GoPay atau OVO.';
        }
        if (strlen($tujuan) > 30) {
            $errors[] = 'Nomor tujuan maksimal 30 karakter.';
        }

        if ($errors) {
            $this->tampilkanFormTarik($errors, (string) ($_POST['jumlah'] ?? ''), $metode, $tujuan);
            return;
        }

        Penarikan::ajukan($id, (float) $jumlah, $metode, $metode === 'Tunai' ? null : $tujuan);
        Flash::set('sukses', 'Pengajuan penarikan ' . rupiah($jumlah) . ' dikirim. Menunggu persetujuan pengurus.');
        $this->redirect('warga/riwayat');
    }

    private function tampilkanFormTarik(array $errors, string $jumlah, string $metode, string $tujuan): void
    {
        $id = Auth::id();
        $n  = Nasabah::find($id);
        $this->view('warga/tarik', [
            'title'    => 'Ajukan penarikan',
            'nav'      => 'beranda',
            'n'        => $n,
            'tersedia' => (float) $n['saldo'] - Penarikan::totalMenunggu($id),
            'errors'   => $errors,
            'jumlah'   => $jumlah,
            'metode'   => $metode,
            'tujuan'   => $tujuan,
        ]);
    }
}
