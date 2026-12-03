<?php
/** Model Laporan: angka ringkasan untuk dashboard dan halaman laporan admin. */
class Laporan
{
    /** Total kg yang disetor pada bulan berjalan. */
    public static function kgBulanIni(): float
    {
        $r = Database::one(
            "SELECT COALESCE(SUM(berat_kg), 0) AS kg FROM detail_setoran
             WHERE tanggal >= DATE_FORMAT(CURDATE(), '%Y-%m-01')"
        );
        return (float) $r['kg'];
    }

    public static function ringkasan(): array
    {
        $s = Database::one('SELECT COALESCE(SUM(total_nilai), 0) AS t FROM setoran');
        $p = Database::one("SELECT COALESCE(SUM(jumlah), 0) AS t FROM penarikan WHERE status = 'Disetujui'");
        $k = Database::one('SELECT COALESCE(SUM(berat_kg), 0) AS t FROM detail_setoran');
        return [
            'nilai_setoran'     => (float) $s['t'],
            'penarikan_setuju'  => (float) $p['t'],
            'saldo_nasabah'     => Nasabah::totalSaldo(),
            'total_kg'          => (float) $k['t'],
        ];
    }

    /** Rekap per bulan: berat, nilai setoran, dan penarikan disetujui. Terbaru di atas. */
    public static function perBulan(): array
    {
        $out = [];

        $setor = Database::all(
            "SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan, SUM(berat_kg) AS kg, SUM(subtotal) AS nilai
             FROM detail_setoran
             GROUP BY DATE_FORMAT(tanggal, '%Y-%m')"
        );
        foreach ($setor as $r) {
            $out[$r['bulan']] = ['bulan' => $r['bulan'], 'kg' => (float) $r['kg'],
                                 'nilai' => (float) $r['nilai'], 'tarik' => 0.0];
        }

        $tarik = Database::all(
            "SELECT DATE_FORMAT(tanggal_pengajuan, '%Y-%m') AS bulan, SUM(jumlah) AS jumlah
             FROM penarikan
             WHERE status = 'Disetujui'
             GROUP BY DATE_FORMAT(tanggal_pengajuan, '%Y-%m')"
        );
        foreach ($tarik as $r) {
            if (!isset($out[$r['bulan']])) {
                $out[$r['bulan']] = ['bulan' => $r['bulan'], 'kg' => 0.0, 'nilai' => 0.0, 'tarik' => 0.0];
            }
            $out[$r['bulan']]['tarik'] = (float) $r['jumlah'];
        }

        krsort($out);
        return array_values($out);
    }
}
