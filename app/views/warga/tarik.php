<?php
/** Form ajukan penarikan. Variabel: $n, $tersedia, $errors, $jumlah, $metode, $tujuan. */
?>
<h1>Ajukan penarikan</h1>
<p class="muted">Pengajuan akan diperiksa pengurus. Saldo berkurang setelah disetujui.</p>

<section class="card card-narrow">
    <div class="mini-stat inline">
        <small>Saldo yang bisa diajukan</small>
        <strong><?= e(rupiah($tersedia)) ?></strong>
    </div>

    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error" role="alert"><?= e($er) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= e(url('warga/ajukan')) ?>" class="form">
        <?= Csrf::field() ?>
        <label for="jumlah">Jumlah penarikan (Rp)</label>
        <input id="jumlah" name="jumlah" type="text" inputmode="numeric" placeholder="20000"
               value="<?= e($jumlah) ?>" required>

        <label for="metode">Metode</label>
        <select id="metode" name="metode" data-toggle-tujuan="no_tujuan_wrap">
            <?php foreach (['Tunai', 'GoPay', 'OVO'] as $m): ?>
                <option value="<?= e($m) ?>" <?= $metode === $m ? 'selected' : '' ?>><?= e($m) ?></option>
            <?php endforeach; ?>
        </select>

        <div id="no_tujuan_wrap">
            <label for="no_tujuan">Nomor tujuan (GoPay / OVO)</label>
            <input id="no_tujuan" name="no_tujuan" type="text" maxlength="30" placeholder="0812-3456-7801"
                   value="<?= e($tujuan) ?>">
            <p class="hint">Transfer dilakukan pengurus secara manual di luar aplikasi.</p>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Kirim pengajuan</button>
            <a class="btn" href="<?= e(url('warga/beranda')) ?>">Batal</a>
        </div>
    </form>
</section>
