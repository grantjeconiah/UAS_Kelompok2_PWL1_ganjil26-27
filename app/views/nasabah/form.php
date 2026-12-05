<?php
/** Form tambah/ubah nasabah. Variabel: $mode ('tambah'|'ubah'), $row, $errors. */
$ubah = ($mode === 'ubah');
?>
<h1><?= $ubah ? 'Ubah nasabah' : 'Tambah nasabah' ?></h1>
<p class="muted">Saldo tidak dapat diubah dari sini; saldo berubah otomatis oleh setoran dan penarikan.</p>

<section class="card card-narrow">
    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error" role="alert"><?= e($er) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= e(url($ubah ? 'nasabah/update' : 'nasabah/simpan')) ?>" class="form">
        <?= Csrf::field() ?>
        <?php if ($ubah): ?>
            <input type="hidden" name="id" value="<?= (int) $row['id_nasabah'] ?>">
        <?php endif; ?>

        <label for="nama">Nama lengkap</label>
        <input id="nama" name="nama" type="text" maxlength="100" value="<?= e($row['nama'] ?? '') ?>" required>

        <div class="grid-2">
            <div>
                <label for="rt">RT</label>
                <input id="rt" name="rt" type="text" inputmode="numeric" maxlength="3" value="<?= e($row['rt'] ?? '') ?>" required>
            </div>
            <div>
                <label for="no_hp">Nomor telepon</label>
                <input id="no_hp" name="no_hp" type="tel" value="<?= e($row['no_hp'] ?? '') ?>" required>
            </div>
        </div>

        <label for="password"><?= $ubah ? 'Kata sandi baru (kosongkan jika tidak diubah)' : 'Kata sandi' ?></label>
        <input id="password" name="password" type="password" minlength="6" autocomplete="new-password" <?= $ubah ? '' : 'required' ?>>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $ubah ? 'Simpan perubahan' : 'Simpan nasabah' ?></button>
            <a class="btn" href="<?= e(url('nasabah/index')) ?>">Batal</a>
        </div>
    </form>
</section>
