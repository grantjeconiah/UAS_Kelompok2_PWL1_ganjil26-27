<?php
/**
 * Layout utama (setelah login): topbar + menu samping (desktop) + menu bawah (HP).
 * Variabel dari controller: $title (judul), $nav (menu aktif), $content (isi halaman).
 */
$user  = Auth::user();
$role  = $user['role'] ?? '';
$items = navItems($role);
$nav   = $nav ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'SiBakSa') ?> - SiBakSa</title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <span class="logo" aria-hidden="true"><i></i><i></i><i></i></span>
        <strong>SiBakSa</strong>
        <span class="brand-note"><?= e(config('app.lokasi')) ?></span>
    </div>
    <div class="userbox">
        <span class="user-name"><?= e($user['nama'] ?? '') ?></span>
        <form method="post" action="<?= e(url('auth/logout')) ?>">
            <?= Csrf::field() ?>
            <button type="submit" class="btn btn-small">Keluar</button>
        </form>
    </div>
</header>

<div class="shell">
    <nav class="sidebar" aria-label="Menu utama">
        <?php foreach ($items as $key => $it): ?>
            <a href="<?= e(url($it[1])) ?>" class="<?= $nav === $key ? 'active' : '' ?>"><?= e($it[0]) ?></a>
        <?php endforeach; ?>
    </nav>

    <main class="content">
        <?php $flash = Flash::get(); ?>
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['tipe']) ?>" role="status"><?= e($flash['pesan']) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>

<nav class="bottomnav" aria-label="Menu utama (HP)">
    <?php foreach ($items as $key => $it): ?>
        <a href="<?= e(url($it[1])) ?>" class="<?= $nav === $key ? 'active' : '' ?>"><?= e($it[0]) ?></a>
    <?php endforeach; ?>
</nav>

<script src="<?= e(asset('js/script.js')) ?>"></script>
</body>
</html>
