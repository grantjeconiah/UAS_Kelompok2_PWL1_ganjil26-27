<?php
/** Form tambah/ubah jenis sampah. Variabel: $mode ('tambah'|'ubah'), $row, $errors. */
$ubah = ($mode === 'ubah');
?>
<h1><?= $ubah ? 'Ubah jenis sampah' : 'Tambah jenis sampah' ?></h1>
<p class="muted">Harga yang diubah hanya berlaku untuk setoran berikutnya.</p>

<section class="card card-narrow">
    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error" role="alert"><?= e($er) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= e(url($ubah ? 'jenis/update' : 'jenis/simpan')) ?>" class="form">
        <?= Csrf::field() ?>
        <?php if ($ubah): ?>
            <input type="hidden" name="id" value="<?= (int) $row['id_jenis'] ?>">
        <?php endif; ?>

        <label for="nama_jenis">Nama jenis</label>
        <input id="nama_jenis" name="nama_jenis" type="text" maxlength="100" value="<?= e($row['nama_jenis'] ?? '') ?>" required>

        <label for="catatan_pemilahan">Catatan pemilahan</label>
        <input id="catatan_pemilahan" name="catatan_pemilahan" type="text" maxlength="255"
               placeholder="Contoh: botol minuman, tanpa tutup dan label"
               value="<?= e($row['catatan_pemilahan'] ?? '') ?>">

        <label for="harga_per_kg">Harga per kg (Rp)</label>
        <input id="harga_per_kg" name="harga_per_kg" type="text" inputmode="numeric" placeholder="3500"
               value="<?= e(isset($row['harga_per_kg']) && $row['harga_per_kg'] !== '' ? (int) $row['harga_per_kg'] : '') ?>" required>

        <label class="check">
            <input type="checkbox" name="status_aktif" value="1" <?= (int) ($row['status_aktif'] ?? 1) === 1 ? 'checked' : '' ?>>
            Aktif (bisa dipilih saat mencatat setoran)
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $ubah ? 'Simpan perubahan' : 'Simpan jenis' ?></button>
            <a class="btn" href="<?= e(url('jenis/index')) ?>">Batal</a>
        </div>
    </form>
</section>
