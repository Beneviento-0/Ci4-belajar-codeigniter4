<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter demo: halaman admin hanya terbuka jika URL memuat ?key=web2.
 * (Hanya untuk belajar filter; login sungguhan dibahas di pertemuan Auth.)
 */
class AdminDemo implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if ($request->getGet('key') !== 'web2') {
            return redirect()->to('akses-ditolak');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak ada aksi setelah controller
    }
}
