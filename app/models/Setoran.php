<?php
/**
 * Model Setoran: setoran (header) + detail_setoran (rincian jenis sampah).
 * Tanggal setoran tersimpan di detail_setoran.
 */
class Setoran
{
    /**
     * Mencatat satu setoran. Semua langkah dalam SATU TRANSAKSI:
     *   1. kunci baris nasabah dan jenis sampah (FOR UPDATE)
     *   2. hitung subtotal = berat x harga jenis saat ini
     *   3. INSERT setoran, INSERT detail_setoran
     *   4. UPDATE nasabah.saldo = saldo + subtotal
     * Jika ada yang gagal, semuanya dibatalkan (rollback), jadi saldo tidak pernah
     * berbeda dari riwayat.
     */
    public static function catat(int $idNasabah, int $idAdmin, int $idJenis, float $berat): array
    {
        Database::begin();
        try {
            $nasabah = Database::one(
                'SELECT id_nasabah, nama FROM nasabah WHERE id_nasabah = ? FOR UPDATE',
                'i',
                [$idNasabah]
            );
            if (!$nasabah) {
                throw new RuntimeException('Nasabah tidak ditemukan.');
            }

            $jenis = Database::one(
                'SELECT id_jenis, nama_jenis, harga_per_kg, status_aktif FROM jenis_sampah WHERE id_jenis = ? FOR UPDATE',
                'i',
                [$idJenis]
            );
            if (!$jenis || (int) $jenis['status_aktif'] !== 1) {
                throw new RuntimeException('Jenis sampah tidak tersedia.');
            }

            $harga    = (float) $jenis['harga_per_kg'];
            $subtotal = round($berat * $harga, 2);

            Database::run(
                'INSERT INTO setoran (id_nasabah, id_admin, total_nilai) VALUES (?, ?, ?)',
                'iid',
                [$idNasabah, $idAdmin, $subtotal]
            );
            $idSetoran = Database::insertId();

            Database::run(
                'INSERT INTO detail_setoran (id_setoran, id_jenis, berat_kg, harga_per_kg, subtotal)
                 VALUES (?, ?, ?, ?, ?)',
                'iiddd',
                [$idSetoran, $idJenis, $berat, $harga, $subtotal]
            );

            Database::run(
                'UPDATE nasabah SET saldo = saldo + ? WHERE id_nasabah = ?',
                'di',
                [$subtotal, $idNasabah]
            );

            Database::commit();
            return ['nilai' => $subtotal, 'nasabah' => $nasabah['nama'], 'jenis' => $jenis['nama_jenis']];
        } catch (Throwable $e) {
            Database::rollback();
            throw $e;
        }
    }

    /** Baris setoran terbaru (satu baris per jenis sampah) untuk tabel monitoring admin. */
    public static function terbaru(int $limit = 10): array
    {
        return Database::all(
            'SELECT d.tanggal, n.nama AS nasabah, j.nama_jenis, d.berat_kg, d.harga_per_kg, d.subtotal
             FROM detail_setoran d
             JOIN setoran s       ON s.id_setoran = d.id_setoran
             JOIN nasabah n       ON n.id_nasabah = s.id_nasabah
             JOIN jenis_sampah j  ON j.id_jenis   = d.id_jenis
             ORDER BY d.tanggal DESC, d.id_detail DESC
             LIMIT ?',
            'i',
            [$limit]
        );
    }

    /** Total kg dan jumlah kali setor milik satu nasabah. */
    public static function ringkasanNasabah(int $idNasabah): array
    {
        $r = Database::one(
            'SELECT COALESCE(SUM(d.berat_kg), 0) AS kg, COUNT(DISTINCT s.id_setoran) AS kali
             FROM setoran s
             JOIN detail_setoran d ON d.id_setoran = s.id_setoran
             WHERE s.id_nasabah = ?',
            'i',
            [$idNasabah]
        );
        return ['kg' => (float) $r['kg'], 'kali' => (int) $r['kali']];
    }

    /**
     * Riwayat gabungan setoran + penarikan milik satu nasabah, terbaru di atas.
     * nominal: positif untuk setoran, negatif untuk penarikan.
     */
    public static function riwayatNasabah(int $idNasabah): array
    {
        $rows = [];

        $setor = Database::all(
            'SELECT d.tanggal, j.nama_jenis, d.berat_kg, d.harga_per_kg, d.subtotal
             FROM setoran s
             JOIN detail_setoran d ON d.id_setoran = s.id_setoran
             JOIN jenis_sampah j   ON j.id_jenis   = d.id_jenis
             WHERE s.id_nasabah = ?',
            'i',
            [$idNasabah]
        );
        foreach ($setor as $r) {
            $rows[] = [
                'tanggal' => $r['tanggal'],
                'tipe'    => 'Setoran',
                'rincian' => $r['nama_jenis'] . ', ' . kg($r['berat_kg']) . ' kg × ' . rupiah($r['harga_per_kg']),
                'nominal' => (float) $r['subtotal'],
                'status'  => 'Selesai',
            ];
        }

        $tarik = Database::all(
            'SELECT tanggal_pengajuan, jumlah, metode, status FROM penarikan WHERE id_nasabah = ?',
            'i',
            [$idNasabah]
        );
        foreach ($tarik as $r) {
            $rows[] = [
                'tanggal' => $r['tanggal_pengajuan'],
                'tipe'    => 'Penarikan',
                'rincian' => 'Penarikan tabungan (' . $r['metode'] . ')',
                'nominal' => -((float) $r['jumlah']),
                'status'  => $r['status'],
            ];
        }

        usort($rows, function (array $a, array $b): int {
            return strcmp($b['tanggal'], $a['tanggal']);
        });
        return $rows;
    }
}
