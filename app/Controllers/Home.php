<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        //return view('welcome_message');
        //return redirect()->to('LogHistory');
        // Ambil instance dari database
        try {
            $db = \Config\Database::connect();
            echo 'Koneksi database berhasil!';
        } catch (\Exception $e) {
            die('Koneksi database gagal: ' . $e->getMessage());
        }
    }
}
