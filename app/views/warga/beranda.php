<?php
/** Beranda nasabah. Variabel: $n (nasabah), $ring (kg, kali), $terakhir (transaksi terakhir). */
$namaDepan = explode(' ', trim($n['nama']))[0];
?>
<h1>Halo, <?= e($namaDepan) ?></h1>
<p class="muted">Nasabah RT <?= e($n['rt']) ?>. Setiap sampah yang kamu pilah masuk ke tabungan.</p>

<section class="hero">
    <div class="hero-main">
        <span>Saldo tabungan</span>
        <strong class="hero-amount"><?= e(rupiah($n['saldo'])) ?></strong>
        <small>Siap ditarik kapan saja</small>
    </div>
    <div class="hero-stats">
        <div><b><?= e(kg($ring['kg'])) ?> kg</b><small>sampah disetor</small></div>
        <div><b><?= (int) $ring['kali'] ?></b><small>kali setor</small></div>
    </div>
    <a class="btn btn-light" href="<?= e(url('warga/tarik')) ?>">Ajukan penarikan</a>
</section>

<section class="card">
    <h2>Transaksi terakhir</h2>
    <?php if (!$terakhir): ?>
        <p class="muted">Belum ada transaksi.</p>
    <?php else: ?>
        <ul class="list">
            <?php foreach ($terakhir as $t): ?>
                <li>
                    <div>
                        <strong><?= e($t['tipe']) ?></strong>
                        <small><?= e(tanggal($t['tanggal'])) ?><?= $t['tipe'] === 'Penarikan' ? ' · ' . e($t['status']) : '' ?></small>
                    </div>
                    <span class="<?= $t['nominal'] >= 0 ? 'pos' : 'neg' ?>">
                        <?= $t['nominal'] >= 0 ? '+' : '−' ?><?= e(rupiah(abs($t['nominal']))) ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
