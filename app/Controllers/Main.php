<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Main extends BaseController
{
    public function index($name = null)
    {
        echo "Hello World" .$name;
        echo $this->angka(10);
    }

    private function angka($angka)
    {
        return $angka*$angka;
    }

    public function front($nama = null)
    {
        $data['nama'] = $nama;
        $data['title'] = "HALAMAN AWAL";
        return view('front', $data);
    }
}