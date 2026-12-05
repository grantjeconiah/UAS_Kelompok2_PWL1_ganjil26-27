<?php /** Master data sampah (admin). Variabel: $rows (semua jenis sampah). */ ?>
<div class="page-head">
    <div>
        <h1>Master data sampah</h1>
        <p class="muted">Kelola jenis sampah dan harga per kilogram.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('jenis/tambah')) ?>">Tambah jenis</a>
</div>

<section class="card">
    <?php if (!$rows): ?>
        <p class="muted">Belum ada jenis sampah.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Jenis</th><th>Catatan pemilahan</th><th class="num">Harga/kg</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><span class="dot" style="background: <?= e(warnaJenis($r['nama_jenis'])) ?>"></span><strong><?= e($r['nama_jenis']) ?></strong></td>
                        <td><?= e($r['catatan_pemilahan'] ?? '-') ?></td>
                        <td class="num"><strong><?= e(rupiah($r['harga_per_kg'])) ?></strong></td>
                        <td><span class="badge badge-<?= (int) $r['status_aktif'] === 1 ? 'ok' : 'warn' ?>"><?= (int) $r['status_aktif'] === 1 ? 'Aktif' : 'Nonaktif' ?></span></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-small" href="<?= e(url('jenis/ubah', ['id' => $r['id_jenis']])) ?>">Ubah</a>
                                <form method="post" action="<?= e(url('jenis/hapus')) ?>"
                                      data-confirm="Hapus jenis <?= e($r['nama_jenis']) ?>?">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $r['id_jenis'] ?>">
                                    <button type="submit" class="btn btn-small btn-danger-outline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="hint">Perubahan harga berlaku untuk setoran berikutnya. Jenis yang sudah dipakai di setoran tidak bisa dihapus.</p>
    <?php endif; ?>
</section>
