<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function store(Request $request)
    {
        // Validasi Dasar (Materi Pertemuan 4)
        $request->validate([
            'nama' => 'required|min:3',
            'nim'  => 'required|numeric',
        ]);

        return "Berhasil via Controller! Nama: " . $request->nama;
    }
}
