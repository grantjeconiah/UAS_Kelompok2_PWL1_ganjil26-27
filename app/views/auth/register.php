<?php /** Form daftar nasabah. Variabel: $errors (array), $old (isian sebelumnya). */ ?>
<section class="auth-card auth-card-wide">
    <div class="brand">
        <span class="logo" aria-hidden="true"><i></i><i></i><i></i></span>
        <strong>SiBakSa</strong>
    </div>
    <h1>Daftar sebagai nasabah</h1>
    <p class="muted">Buat akun untuk mulai menabung sampah.</p>

    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error" role="alert"><?= e($er) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= e(url('auth/register')) ?>" class="form">
        <?= Csrf::field() ?>
        <label for="nama">Nama lengkap</label>
        <input id="nama" name="nama" type="text" maxlength="100" placeholder="Nama sesuai KTP"
               value="<?= e($old['nama']) ?>" required>

        <div class="grid-2">
            <div>
                <label for="rt">RT</label>
                <input id="rt" name="rt" type="text" inputmode="numeric" maxlength="3" placeholder="03"
                       value="<?= e($old['rt']) ?>" required>
            </div>
            <div>
                <label for="no_hp">Nomor telepon</label>
                <input id="no_hp" name="no_hp" type="tel" inputmode="tel" placeholder="0812-0000-0000"
                       value="<?= e($old['no_hp']) ?>" required>
            </div>
        </div>

        <div class="grid-2">
            <div>
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" minlength="6" placeholder="Minimal 6 karakter"
                       required autocomplete="new-password">
            </div>
            <div>
                <label for="password2">Ulangi kata sandi</label>
                <input id="password2" name="password2" type="password" minlength="6" placeholder="Ulangi kata sandi"
                       required autocomplete="new-password">
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="<?= e(url('auth/login')) ?>">Masuk</a></p>
    <p class="muted center small">Nomor telepon dipakai untuk masuk.</p>
</section>
