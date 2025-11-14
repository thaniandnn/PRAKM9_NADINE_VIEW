<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Data mahasiswa dummy
        $mahasiswas = [
            [
                'nim' => '10221001',
                'nama' => 'Andi',
                'prodi' => 'Teknik Informatika',
                'sks' => 90,
                'ipk' => 3.80,
            ],
            [
                'nim' => '10221002',
                'nama' => 'Budi',
                'prodi' => 'Sistem Informasi',
                'sks' => 90,
                'ipk' => 3.50,
            ],
            [
                'nim' => '10221003',
                'nama' => 'Citra',
                'prodi' => 'Rekayasa Perangkat Lunak',
                'sks' => 70,
                'ipk' => 3.20,
            ],
            [
                'nim' => '10221004',
                'nama' => 'Dewi',
                'prodi' => 'Teknik Elektro',
                'sks' => 145,
                'ipk' => 3.90,
            ],
            [
                'nim' => '10221005',
                'nama' => 'Eko',
                'prodi' => 'Teknik Informatika',
                'sks' => 120,
                'ipk' => 3.45,
            ],
        ];

        return view('index', compact('mahasiswas'));
    }
}
