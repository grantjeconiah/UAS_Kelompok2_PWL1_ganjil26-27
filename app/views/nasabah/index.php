<?php /** Data nasabah (admin). Variabel: $rows (nasabah + total kg + saldo). */ ?>
<div class="page-head">
    <div>
        <h1>Data nasabah</h1>
        <p class="muted">Warga yang terdaftar beserta saldo tabungannya.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('nasabah/tambah')) ?>">Tambah nasabah</a>
</div>

<section class="card">
    <?php if (!$rows): ?>
        <p class="muted">Belum ada nasabah.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Nama</th><th>RT</th><th>Telepon</th><th class="num">Total setor</th><th class="num">Saldo</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><strong><?= e($r['nama']) ?></strong></td>
                        <td><?= e($r['rt']) ?></td>
                        <td><?= e($r['no_hp']) ?></td>
                        <td class="num"><?= e(kg($r['total_kg'])) ?> kg</td>
                        <td class="num"><strong><?= e(rupiah($r['saldo'])) ?></strong></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-small" href="<?= e(url('nasabah/ubah', ['id' => $r['id_nasabah']])) ?>">Ubah</a>
                                <form method="post" action="<?= e(url('nasabah/hapus')) ?>"
                                      data-confirm="Hapus nasabah <?= e($r['nama']) ?>?">
                                    <?= Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $r['id_nasabah'] ?>">
                                    <button type="submit" class="btn btn-small btn-danger-outline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
