<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>
<p class="muted">Parameter <code>(:segment)</code> = <code><?= esc($slug) ?></code></p>
<ul>
    <?php foreach ($produk as $id => $p): ?>
        <li>
            <b><?= esc($p['nama']) ?></b> - Rp<?= number_format($p['harga'], 0, ',', '.') ?>
            (<a href="<?= route_to('produk.detail', $id) ?>">detail</a>)
        </li>
    <?php endforeach ?>
</ul>
<p><a href="<?= route_to('produk.index') ?>">&larr; Semua produk</a></p>
<?= $this->endSection() ?>
