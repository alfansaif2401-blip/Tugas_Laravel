<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        // Data produk untuk Tugas 2
        $nama_produk = "Laptop ASUS ROG Zephyrus";
        $harga = "Rp 24.500.000";

        return view('produk', compact('nama_produk', 'harga'));
    }
}