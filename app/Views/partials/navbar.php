<?php
$uri = service('uri')->getPath();
$aktif = function ($awal) use ($uri) {
    return (strpos($uri, $awal) === 0) ? 'active' : '';
};
?>
<nav class="navbar">
    <a class="brand" href="<?= site_url('/') ?>">Toko Web II</a>
    <ul>
        <li><a href="<?= site_url('/') ?>" class="<?= ($uri === '/' || $uri === '') ? 'active' : '' ?>">Home</a></li>
        <!-- route_to() memakai nama route ('as'), bukan URL: aman bila URL berubah -->
        <li><a href="<?= route_to('produk.index') ?>" class="<?= $aktif('produk') ?>">Produk</a></li>
        <li><a href="<?= route_to('produk.kategori', 'minuman') ?>" class="<?= $aktif('kategori/minuman') ?>">Minuman</a></li>
        <li><a href="<?= route_to('produk.kategori', 'camilan') ?>" class="<?= $aktif('kategori/camilan') ?>">Camilan</a></li>
        <li><a href="<?= site_url('tentang') ?>" class="<?= $aktif('tentang') ?>">Tentang</a></li>
        <li><a href="<?= route_to('admin.dashboard') ?>?key=web2" class="<?= $aktif('admin') ?>">Admin</a></li>
    </ul>
</nav>
