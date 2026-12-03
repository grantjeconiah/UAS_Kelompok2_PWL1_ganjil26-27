<?php
/**
 * Model Penarikan: pengajuan penarikan saldo (tabel penarikan).
 * Alur: nasabah mengajukan (status Menunggu) -> admin menyetujui atau menolak.
 * Saldo HANYA berkurang saat disetujui.
 */
class Penarikan
{
    /** Total pengajuan yang masih menunggu (belum mengurangi saldo, tapi sudah "dipesan"). */
    public static function totalMenunggu(int $idNasabah): float
    {
        $r = Database::one(
            "SELECT COALESCE(SUM(jumlah), 0) AS t FROM penarikan WHERE id_nasabah = ? AND status = 'Menunggu'",
            'i',
            [$idNasabah]
        );
        return (float) $r['t'];
    }

    public static function ajukan(int $idNasabah, float $jumlah, string $metode, ?string $noTujuan): int
    {
        Database::run(
            "INSERT INTO penarikan (id_nasabah, jumlah, metode, no_tujuan, status) VALUES (?, ?, ?, ?, 'Menunggu')",
            'idss',
            [$idNasabah, $jumlah, $metode, $noTujuan]
        );
        return Database::insertId();
    }

    public static function menunggu(): array
    {
        return Database::all(
            "SELECT p.id_penarikan, p.jumlah, p.metode, p.no_tujuan, p.tanggal_pengajuan, n.nama, n.saldo
             FROM penarikan p
             JOIN nasabah n ON n.id_nasabah = p.id_nasabah
             WHERE p.status = 'Menunggu'
             ORDER BY p.tanggal_pengajuan ASC"
        );
    }

    /**
     * Menyetujui penarikan dalam satu transaksi:
     *   - kunci baris penarikan, pastikan statusnya masih Menunggu
     *   - kurangi saldo dengan syarat saldo >= jumlah (satu query atomik)
     *   - ubah status jadi Disetujui
     */
    public static function setujui(int $id, int $idAdmin): void
    {
        Database::begin();
        try {
            $p = Database::one('SELECT * FROM penarikan WHERE id_penarikan = ? FOR UPDATE', 'i', [$id]);
            if (!$p || $p['status'] !== 'Menunggu') {
                throw new RuntimeException('Pengajuan tidak ditemukan atau sudah diproses.');
            }

            $berhasil = Database::run(
                'UPDATE nasabah SET saldo = saldo - ? WHERE id_nasabah = ? AND saldo >= ?',
                'did',
                [(float) $p['jumlah'], (int) $p['id_nasabah'], (float) $p['jumlah']]
            );
            if ($berhasil !== 1) {
                throw new RuntimeException('Saldo nasabah tidak mencukupi untuk penarikan ini.');
            }

            Database::run(
                "UPDATE penarikan SET status = 'Disetujui', id_admin = ?, tanggal_verifikasi = NOW()
                 WHERE id_penarikan = ?",
                'ii',
                [$idAdmin, $id]
            );
            Database::commit();
        } catch (Throwable $e) {
            Database::rollback();
            throw $e;
        }
    }

    /** Menolak pengajuan (saldo tidak berubah). */
    public static function tolak(int $id, int $idAdmin): void
    {
        $n = Database::run(
            "UPDATE penarikan SET status = 'Ditolak', id_admin = ?, tanggal_verifikasi = NOW()
             WHERE id_penarikan = ? AND status = 'Menunggu'",
            'ii',
            [$idAdmin, $id]
        );
        if ($n !== 1) {
            throw new RuntimeException('Pengajuan tidak ditemukan atau sudah diproses.');
        }
    }
}
