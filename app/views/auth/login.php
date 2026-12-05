<?php /** Form masuk. Variabel: $errors (array), $hp (isian nomor telepon sebelumnya). */ ?>
<section class="auth-card">
    <div class="brand">
        <span class="logo" aria-hidden="true"><i></i><i></i><i></i></span>
        <strong>SiBakSa</strong>
    </div>
    <h1>Masuk ke SiBakSa</h1>
    <p class="muted">Pantau saldo dan riwayat setoranmu.</p>

    <?php foreach ($errors as $er): ?>
        <div class="alert alert-error" role="alert"><?= e($er) ?></div>
    <?php endforeach; ?>

    <form method="post" action="<?= e(url('auth/login')) ?>" class="form">
        <?= Csrf::field() ?>
        <label for="no_hp">Nomor telepon</label>
        <input id="no_hp" name="no_hp" type="tel" inputmode="tel" placeholder="0812-3456-7801"
               value="<?= e($hp) ?>" required autocomplete="tel">

        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" placeholder="Kata sandi"
               required autocomplete="current-password">

        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>

    <p class="auth-switch">Belum punya akun? <a href="<?= e(url('auth/register')) ?>">Daftar</a></p>
</section>
