<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class PengadaanController extends Controller
{
    public function index()
    {
        // Mengambil buku dengan stok paling sedikit untuk kebutuhan pengadaan
        $bukuItems = Buku::with('penerbit')
            ->orderBy('stok', 'asc')
            ->get();
        
        return view('pengadaan', compact('bukuItems'));
    }
}
