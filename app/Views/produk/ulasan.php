<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Ulasan #<?= esc($idUlasan) ?> untuk Produk #<?= esc($idProduk) ?></h1>
<p class="muted">Route: <code>produk/(:num)/ulasan/(:num) &rarr; Produk::ulasan/$1/$2</code></p>
<p><a href="<?= route_to('produk.detail', $idProduk) ?>">&larr; Kembali ke produk</a></p>
<?= $this->endSection() ?>
