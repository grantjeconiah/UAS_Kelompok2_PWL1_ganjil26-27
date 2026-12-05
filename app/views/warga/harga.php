<?php /** Daftar harga sampah (hanya baca). Variabel: $jenis (jenis sampah aktif). */ ?>
<h1>Harga sampah</h1>
<p class="muted">Harga per kilogram yang berlaku di <?= e(config('app.lokasi')) ?>.</p>

<?php if (!$jenis): ?>
    <section class="card"><p class="muted">Belum ada jenis sampah yang aktif.</p></section>
<?php else: ?>
    <div class="cards-grid">
        <?php foreach ($jenis as $j): ?>
            <article class="price-card" style="--accent: <?= e(warnaJenis($j['nama_jenis'])) ?>">
                <h3><?= e($j['nama_jenis']) ?></h3>
                <strong><?= e(rupiah($j['harga_per_kg'])) ?> /kg</strong>
                <?php if (!empty($j['catatan_pemilahan'])): ?>
                    <small><?= e($j['catatan_pemilahan']) ?></small>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
