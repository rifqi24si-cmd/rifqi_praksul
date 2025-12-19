<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

// Tambahkan kode Pertemuan 4 di bawah sini
Route::get('/tambah-mahasiswa', function () {
    return view('tambah_mahasiswa');
});

Route::post('/simpan-mahasiswa', function (Request $request) {
    $request->validate([
        'nama' => 'required|min:3',
        'nim'  => 'required|numeric',
    ]);

    return "Data Mahasiswa " . $request->nama . " berhasil disimpan!";
});
