<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
        ];

        return view('pages/dashboard', $data);
    }

    public function profil()
    {
        $data = [
            'title' => 'Profil Mahasiswa',
            'mahasiswa' => [
                'nama' => 'Aghnia Aulia Pratiwi',
                'nim' => '25.230.0017',
                'prodi' => 'Sistem Informasi',
                'fakultas' => 'Fakultas Teknik Informasi',
                'email' => 'aulialiati@gmail.com',
                'semester' => 'Semester 3',
                'angkatan' => '2025',
            ],
        ];

        return view('pages/profil', $data);
    }
}

?>
