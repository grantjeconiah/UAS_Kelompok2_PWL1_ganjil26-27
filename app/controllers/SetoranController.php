<?php
/**
 * SetoranController - pengurus mencatat setoran warga.
 * Alur: pilih nasabah + jenis sampah + berat -> sistem menghitung nilai
 *       -> setoran, detail, dan saldo nasabah disimpan dalam satu transaksi.
 */
class SetoranController extends Controller
{
    public function __construct()
    {
        $this->requireRole('admin');
    }

    public function index(): void
    {
        $this->view('setoran/index', [
            'title'    => 'Monitoring setoran',
            'nav'      => 'setoran',
            'nasabah'  => Nasabah::pilihan(),
            'jenis'    => JenisSampah::aktif(),
            'terbaru'  => Setoran::terbaru(10),
        ]);
    }

    public function simpan(): void
    {
        $this->requirePost('setoran/index');

        $idNasabah = (int) ($_POST['id_nasabah'] ?? 0);
        $idJenis   = (int) ($_POST['id_jenis'] ?? 0);
        $berat     = parseBerat((string) ($_POST['berat'] ?? ''));

        if ($idNasabah <= 0 || $idJenis <= 0) {
            Flash::set('error', 'Pilih nasabah dan jenis sampah terlebih dahulu.');
            $this->redirect('setoran/index');
        }
        if ($berat === null || $berat <= 0) {
            Flash::set('error', 'Berat harus berupa angka lebih dari 0 (maksimal 2 angka desimal).');
            $this->redirect('setoran/index');
        }

        try {
            $h = Setoran::catat($idNasabah, Auth::id(), $idJenis, $berat);
            Flash::set(
                'sukses',
                'Setoran ' . $h['jenis'] . ' ' . kg($berat) . ' kg dari ' . $h['nasabah']
                . ' dicatat: ' . rupiah($h['nilai']) . '. Saldo nasabah bertambah.'
            );
        } catch (RuntimeException $e) {
            Flash::set('error', $e->getMessage());
        }
        $this->redirect('setoran/index');
    }
}
