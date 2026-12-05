<?php /** Riwayat transaksi nasabah. Variabel: $n (nasabah), $rows (setoran + penarikan). */ ?>
<div class="page-head">
    <div>
        <h1>Riwayat transaksi</h1>
        <p class="muted">Semua setoran dan penarikan yang tercatat atas namamu.</p>
    </div>
    <div class="mini-stat"><small>Saldo saat ini</small><strong><?= e(rupiah($n['saldo'])) ?></strong></div>
</div>

<section class="card">
    <?php if (!$rows): ?>
        <p class="muted">Belum ada transaksi.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Tanggal</th><th>Jenis</th><th>Rincian</th><th class="num">Nominal</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <?php
                    $badge = ['Selesai' => 'ok', 'Disetujui' => 'ok', 'Menunggu' => 'warn', 'Ditolak' => 'bad'][$r['status']] ?? 'ok';
                    ?>
                    <tr>
                        <td><?= e(tanggal($r['tanggal'])) ?></td>
                        <td><?= e($r['tipe']) ?></td>
                        <td><?= e($r['rincian']) ?></td>
                        <td class="num <?= $r['nominal'] >= 0 ? 'pos' : 'neg' ?>">
                            <?= $r['nominal'] >= 0 ? '+' : '−' ?><?= e(rupiah(abs($r['nominal']))) ?>
                        </td>
                        <td><span class="badge badge-<?= e($badge) ?>"><?= e($r['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
