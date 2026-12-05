<?php
/** Monitoring setoran. Variabel: $nasabah, $jenis (aktif), $terbaru (baris setoran terbaru). */
?>
<h1>Monitoring setoran</h1>
<p class="muted">Catat setoran warga. Saldo nasabah dihitung otomatis.</p>

<section class="card">
    <h2>Catat setoran</h2>
    <?php if (!$nasabah || !$jenis): ?>
        <p class="muted">Tambahkan minimal satu nasabah dan satu jenis sampah aktif terlebih dahulu.</p>
    <?php else: ?>
        <form method="post" action="<?= e(url('setoran/simpan')) ?>" class="form form-inline" id="form-setoran">
            <?= Csrf::field() ?>
            <div>
                <label for="id_nasabah">Nasabah</label>
                <select id="id_nasabah" name="id_nasabah" required>
                    <option value="">Pilih nasabah</option>
                    <?php foreach ($nasabah as $n): ?>
                        <option value="<?= (int) $n['id_nasabah'] ?>"><?= e($n['nama']) ?> (RT <?= e($n['rt']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="id_jenis">Jenis sampah</label>
                <select id="id_jenis" name="id_jenis" required>
                    <option value="">Pilih jenis</option>
                    <?php foreach ($jenis as $j): ?>
                        <option value="<?= (int) $j['id_jenis'] ?>" data-harga="<?= e($j['harga_per_kg']) ?>">
                            <?= e($j['nama_jenis']) ?> - <?= e(rupiah($j['harga_per_kg'])) ?>/kg
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="berat">Berat (kg)</label>
                <input id="berat" name="berat" type="text" inputmode="decimal" placeholder="2,5" required>
            </div>
            <div>
                <label for="nilai">Nilai setoran</label>
                <input id="nilai" type="text" value="Rp0" readonly tabindex="-1">
            </div>
            <div class="form-end">
                <button type="submit" class="btn btn-primary">Catat setoran</button>
            </div>
        </form>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Setoran terbaru</h2>
    <?php if (!$terbaru): ?>
        <p class="muted">Belum ada setoran.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Tanggal</th><th>Nasabah</th><th>Jenis</th><th class="num">Berat</th><th class="num">Harga/kg</th><th class="num">Nilai</th></tr>
                </thead>
                <tbody>
                <?php foreach ($terbaru as $r): ?>
                    <tr>
                        <td><?= e(tanggal($r['tanggal'])) ?></td>
                        <td><?= e($r['nasabah']) ?></td>
                        <td><span class="dot" style="background: <?= e(warnaJenis($r['nama_jenis'])) ?>"></span><?= e($r['nama_jenis']) ?></td>
                        <td class="num"><?= e(kg($r['berat_kg'])) ?> kg</td>
                        <td class="num"><?= e(rupiah($r['harga_per_kg'])) ?></td>
                        <td class="num"><strong><?= e(rupiah($r['subtotal'])) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
