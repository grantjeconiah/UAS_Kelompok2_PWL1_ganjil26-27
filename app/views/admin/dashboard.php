<?php
/**
 * Dashboard admin. Variabel: $jumlahNasabah, $kgBulan, $totalSaldo, $menunggu (pengajuan),
 * $perJenis (kg per jenis), $bulanLabel (nama bulan berjalan).
 */
$maks = 0;
foreach ($perJenis as $j) {
    $maks = max($maks, (float) $j['kg']);
}
?>
<h1>Dashboard</h1>
<p class="muted">Ringkasan bank sampah per <?= e(tanggal(date('Y-m-d'))) ?>.</p>

<div class="stats">
    <div class="stat"><small>Nasabah</small><strong><?= (int) $jumlahNasabah ?></strong></div>
    <div class="stat"><small>Sampah <?= e($bulanLabel) ?></small><strong><?= e(kg($kgBulan)) ?> kg</strong></div>
    <div class="stat"><small>Total saldo nasabah</small><strong><?= e(rupiah($totalSaldo)) ?></strong></div>
    <div class="stat"><small>Penarikan menunggu</small><strong><?= count($menunggu) ?></strong></div>
</div>

<div class="two-col">
    <section class="card">
        <h2>Sampah terkumpul per jenis</h2>
        <?php if (!$perJenis): ?>
            <p class="muted">Belum ada data.</p>
        <?php else: ?>
            <ul class="bars">
                <?php foreach ($perJenis as $j): ?>
                    <?php $lebar = $maks > 0 ? round(((float) $j['kg'] / $maks) * 100) : 0; ?>
                    <li>
                        <span class="bar-label"><?= e($j['nama_jenis']) ?></span>
                        <span class="bar-track">
                            <span class="bar-fill" style="width: <?= (int) $lebar ?>%; background: <?= e(warnaJenis($j['nama_jenis'])) ?>"></span>
                        </span>
                        <span class="bar-value"><?= e(kg($j['kg'])) ?> kg</span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="card">
        <h2>Pengajuan penarikan</h2>
        <?php if (!$menunggu): ?>
            <p class="muted">Tidak ada pengajuan yang menunggu.</p>
        <?php else: ?>
            <ul class="list">
                <?php foreach ($menunggu as $p): ?>
                    <li class="list-action">
                        <div>
                            <strong><?= e($p['nama']) ?></strong>
                            <small><?= e(rupiah($p['jumlah'])) ?> · saldo <?= e(rupiah($p['saldo'])) ?> · <?= e($p['metode']) ?><?= $p['no_tujuan'] ? ' ' . e($p['no_tujuan']) : '' ?></small>
                        </div>
                        <div class="row-actions">
                            <form method="post" action="<?= e(url('admin/setuju')) ?>">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id_penarikan'] ?>">
                                <button type="submit" class="btn btn-small btn-primary">Setujui</button>
                            </form>
                            <form method="post" action="<?= e(url('admin/tolak')) ?>">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= (int) $p['id_penarikan'] ?>">
                                <button type="submit" class="btn btn-small btn-danger-outline">Tolak</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
