<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Produk extends BaseController
{
    // Data contoh; di pertemuan Database akan diganti Model.
    private $produk = [
        1 => ['nama' => 'Kopi Arabika 250g', 'harga' => 65000, 'kategori' => 'minuman'],
        2 => ['nama' => 'Teh Hijau Premium', 'harga' => 40000, 'kategori' => 'minuman'],
        3 => ['nama' => 'Keripik Singkong', 'harga' => 18000, 'kategori' => 'camilan'],
        4 => ['nama' => 'Cokelat Batang', 'harga' => 25000, 'kategori' => 'camilan'],
    ];

    public function index()
    {
        return view('produk/index', [
            'title'  => 'Daftar Produk',
            'produk' => $this->produk,
        ]);
    }

    public function detail($id)
    {
        if (! isset($this->produk[$id])) {
            throw PageNotFoundException::forPageNotFound("Produk #$id tidak ada");
        }
        return view('produk/detail', [
            'title'  => $this->produk[$id]['nama'],
            'id'     => $id,
            'produk' => $this->produk[$id],
        ]);
    }

    public function kategori($slug)
    {
        $hasil = array_filter($this->produk, function ($p) use ($slug) {
            return $p['kategori'] === $slug;
        });
        return view('produk/kategori', [
            'title'  => 'Kategori ' . ucfirst($slug),
            'slug'   => $slug,
            'produk' => $hasil,
        ]);
    }

    public function ulasan($idProduk, $idUlasan)
    {
        return view('produk/ulasan', [
            'title'    => 'Ulasan',
            'idProduk' => $idProduk,
            'idUlasan' => $idUlasan,
        ]);
    }
}
