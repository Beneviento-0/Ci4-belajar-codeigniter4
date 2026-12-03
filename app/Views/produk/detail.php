<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1><?= esc($produk['nama']) ?></h1>
<p>Harga: <b>Rp<?= number_format($produk['harga'], 0, ',', '.') ?></b></p>
<p>Kategori: <a href="<?= route_to('produk.kategori', $produk['kategori']) ?>"><?= esc($produk['kategori']) ?></a></p>
<p class="muted">Parameter <code>(:num)</code> = <code><?= esc($id) ?></code> diteruskan ke <code>Produk::detail($id)</code></p>
<p>
    <a class="btn" href="<?= site_url("produk/$id/ulasan/1") ?>">Lihat ulasan</a>
    <a href="<?= route_to('produk.index') ?>">&larr; Semua produk</a>
</p>
<?= $this->endSection() ?>
