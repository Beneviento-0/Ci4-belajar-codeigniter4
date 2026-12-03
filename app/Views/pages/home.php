<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1>Selamat Datang di Toko Web II</h1>
<p>Demo <b>Routing CodeIgniter 4</b>. Coba tiap URL berikut dan lihat cara route-nya didaftarkan di <code>app/Config/Routes.php</code>.</p>

<table class="info">
    <thead>
        <tr>
            <th>URL</th>
            <th>Jenis route</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><a href="<?= site_url('tentang') ?>">/tentang</a></td>
            <td>statis</td>
        </tr>
        <tr>
            <td><a href="<?= site_url('beranda') ?>">/beranda</a></td>
            <td>redirect ke /</td>
        </tr>
        <tr>
            <td><a href="<?= site_url('produk/2') ?>">/produk/2</a></td>
            <td><code>(:num)</code></td>
        </tr>
        <tr>
            <td><a href="<?= site_url('kategori/camilan') ?>">/kategori/camilan</a></td>
            <td><code>(:segment)</code></td>
        </tr>
        <tr>
            <td><a href="<?= site_url('produk/1/ulasan/7') ?>">/produk/1/ulasan/7</a></td>
            <td>dua parameter</td>
        </tr>
        <tr>
            <td><a href="<?= site_url('produk/99') ?>">/produk/99</a></td>
            <td>data tidak ada &rarr; 404</td>
        </tr>
        <tr>
            <td><a href="<?= site_url('admin/dashboard') ?>">/admin/dashboard</a></td>
            <td>group + filter (ditolak tanpa kunci)</td>
        </tr>
        <tr>
            <td><a href="<?= site_url('admin/dashboard') ?>?key=web2">/admin/dashboard?key=web2</a></td>
            <td>group + filter (lolos)</td>
        </tr>
    </tbody>
</table>
<?= $this->endSection() ?>
