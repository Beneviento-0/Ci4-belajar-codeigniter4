<?php

namespace App\Controllers;

class Galat extends BaseController
{
    // Dipanggil oleh $routes->set404Override()
    public function notFound()
    {
        $this->response->setStatusCode(404);
        // CI 4.1: hasil return controller 404 tidak dipakai, jadi tampilkan dengan echo
        echo view('pages/404', ['title' => 'Halaman tidak ditemukan']);
    }

    public function aksesDitolak()
    {
        return $this->response
            ->setStatusCode(403)
            ->setBody(view('pages/ditolak', ['title' => 'Akses ditolak']));
    }
}
