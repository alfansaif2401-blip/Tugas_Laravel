<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        // Data biodata untuk Tugas 1
        $nama = "Nama Lengkap Kamu"; 
        $kelas = "Teknik Informatika / PeTIK Jombang";

        return view('profil', compact('nama', 'kelas'));
    }
}