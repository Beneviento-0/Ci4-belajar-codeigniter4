<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>404 &mdash; Halaman tidak ditemukan</h1>
<p>URL yang Anda buka tidak cocok dengan route mana pun, atau datanya tidak ada.</p>
<p><a class="btn" href="<?= site_url('/') ?>">Kembali ke Home</a></p>
<?= $this->endSection() ?>
