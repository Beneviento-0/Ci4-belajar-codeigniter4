<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1><?= esc($title) ?></h1>
<table class="info">
    <tr><th>Nama</th><th>Harga</th><th>Kategori</th><th></th></tr>
    <?php foreach ($produk as $id => $p): ?>
        <tr>
            <td><?= esc($p['nama']) ?></td>
            <td>Rp<?= number_format($p['harga'], 0, ',', '.') ?></td>
            <td><a href="<?= route_to('produk.kategori', $p['kategori']) ?>"><?= esc($p['kategori']) ?></a></td>
            <td><a class="btn" href="<?= route_to('produk.detail', $id) ?>">Detail</a></td>
        </tr>
    <?php endforeach ?>
</table>
<?= $this->endSection() ?>
