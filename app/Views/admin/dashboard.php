<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>
<p>Anda lolos filter <code>admindemo</code> (URL memuat <code>?key=web2</code>).</p>
<?= $this->endSection() ?>
