<?php
/** LaporanController - rekap keuangan dan sampah untuk pengurus. */
class LaporanController extends Controller
{
    public function __construct()
    {
        $this->requireRole('admin');
    }

    public function index(): void
    {
        $this->view('laporan/index', [
            'title'    => 'Laporan keuangan',
            'nav'      => 'laporan',
            'ring'     => Laporan::ringkasan(),
            'perBulan' => Laporan::perBulan(),
            'perJenis' => JenisSampah::rekap(),
        ]);
    }
}
