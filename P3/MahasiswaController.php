<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Data mahasiswa untuk Tugas 3
        $nama = "Nama Lengkap Kamu";
        $jurusan = "Pengembangan Backend (TIK)";

        return view('mahasiswa', compact('nama', 'jurusan'));
    }
}