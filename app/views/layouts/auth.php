<?php /** Layout halaman masuk dan daftar (belum login). */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'SiBakSa') ?> - SiBakSa</title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="auth-body">
<main class="auth-wrap">
    <?php $flash = Flash::get(); ?>
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['tipe']) ?>" role="status"><?= e($flash['pesan']) ?></div>
    <?php endif; ?>
    <?= $content ?>
</main>
<script src="<?= e(asset('js/script.js')) ?>"></script>
</body>
</html>
