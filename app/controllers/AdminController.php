<?php
/**
 * AdminController - dashboard pengurus dan persetujuan penarikan.
 * Seluruh controller khusus admin memanggil requireRole('admin') di constructor.
 */
class AdminController extends Controller
{
    public function __construct()
    {
        $this->requireRole('admin');
    }

    public function dashboard(): void
    {
        $this->view('admin/dashboard', [
            'title'         => 'Dashboard',
            'nav'           => 'dashboard',
            'jumlahNasabah' => Nasabah::count(),
            'kgBulan'       => Laporan::kgBulanIni(),
            'totalSaldo'    => Nasabah::totalSaldo(),
            'menunggu'      => Penarikan::menunggu(),
            'perJenis'      => JenisSampah::rekap(),
            'bulanLabel'    => namaBulan((int) date('n')),
        ]);
    }

    /** Menyetujui pengajuan: saldo nasabah berkurang (dalam transaksi). */
    public function setuju(): void
    {
        $this->requirePost('admin/dashboard');
        try {
            Penarikan::setujui((int) ($_POST['id'] ?? 0), Auth::id());
            Flash::set('sukses', 'Penarikan disetujui dan saldo nasabah dikurangi.');
        } catch (RuntimeException $e) {
            Flash::set('error', $e->getMessage());
        }
        $this->redirect('admin/dashboard');
    }

    /** Menolak pengajuan: saldo tidak berubah. */
    public function tolak(): void
    {
        $this->requirePost('admin/dashboard');
        try {
            Penarikan::tolak((int) ($_POST['id'] ?? 0), Auth::id());
            Flash::set('sukses', 'Pengajuan penarikan ditolak.');
        } catch (RuntimeException $e) {
            Flash::set('error', $e->getMessage());
        }
        $this->redirect('admin/dashboard');
    }
}
