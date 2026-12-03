<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>403 &mdash; Akses ditolak</h1>
<p>Filter <code>admindemo</code> menolak permintaan Anda karena tidak ada <code>?key=web2</code> pada URL.</p>
<p><a class="btn" href="<?= site_url('/') ?>">Kembali ke Home</a></p>
<?= $this->endSection() ?>
