<?php /** Laporan keuangan. Variabel: $ring (ringkasan), $perBulan, $perJenis. */ ?>
<h1>Laporan keuangan</h1>
<p class="muted">Rekap setoran, penarikan, dan saldo seluruh nasabah.</p>

<div class="stats">
    <div class="stat"><small>Total nilai setoran</small><strong><?= e(rupiah($ring['nilai_setoran'])) ?></strong></div>
    <div class="stat"><small>Penarikan disetujui</small><strong><?= e(rupiah($ring['penarikan_setuju'])) ?></strong></div>
    <div class="stat"><small>Saldo nasabah</small><strong><?= e(rupiah($ring['saldo_nasabah'])) ?></strong></div>
    <div class="stat"><small>Total sampah</small><strong><?= e(kg($ring['total_kg'])) ?> kg</strong></div>
</div>

<div class="two-col">
    <section class="card">
        <h2>Per bulan</h2>
        <?php if (!$perBulan): ?>
            <p class="muted">Belum ada data.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Bulan</th><th class="num">Berat</th><th class="num">Setoran</th><th class="num">Penarikan</th></tr></thead>
                    <tbody>
                    <?php foreach ($perBulan as $b): ?>
                        <tr>
                            <td><?= e(bulanTahun($b['bulan'])) ?></td>
                            <td class="num"><?= e(kg($b['kg'])) ?> kg</td>
                            <td class="num"><?= e(rupiah($b['nilai'])) ?></td>
                            <td class="num"><?= e(rupiah($b['tarik'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="card">
        <h2>Per jenis sampah</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Jenis</th><th class="num">Berat</th><th class="num">Nilai</th></tr></thead>
                <tbody>
                <?php foreach ($perJenis as $j): ?>
                    <tr>
                        <td><span class="dot" style="background: <?= e(warnaJenis($j['nama_jenis'])) ?>"></span><?= e($j['nama_jenis']) ?></td>
                        <td class="num"><?= e(kg($j['kg'])) ?> kg</td>
                        <td class="num"><?= e(rupiah($j['nilai'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<p class="hint">Data berat per jenis dapat dilaporkan ke pengurus RT/RW sebagai ukuran sampah yang berhasil dipilah warga.</p>
