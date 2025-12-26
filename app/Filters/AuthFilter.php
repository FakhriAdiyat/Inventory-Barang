<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Cek login
        if (!$session->get('logged_in')) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu!');
        }

        // Session timeout: 5 menit (300 detik)
        $timeout = 300;

        if (time() - $session->get('lastActive') > $timeout) {
            $session->destroy();
            return redirect()->to('/auth')->with('error', 'Session habis, silakan login lagi');
        }

        // Update aktivitas terakhir
        $session->set('lastActive', time());
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
