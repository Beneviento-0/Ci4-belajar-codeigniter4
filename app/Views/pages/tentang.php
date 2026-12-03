<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Tentang Kami</h1>
<p>Halaman ini dipanggil via route statis: <code>$routes->get('tentang', 'Home::tentang');</code></p>
<p>Selamat datang di Toko Web II, aplikasi demo pembelajaran CodeIgniter 4 materi URL Routing.</p>
<p><a class="btn" href="<?= site_url('/') ?>">&larr; Kembali ke Home</a></p>
<?= $this->endSection() ?>
