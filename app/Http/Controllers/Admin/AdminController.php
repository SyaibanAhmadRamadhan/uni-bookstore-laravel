<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Halaman Admin Utama
    public function index()
    {
        $bukuItems = Buku::with('penerbit')->get();
        $penerbitItems = Penerbit::all();
        return view('admin.index', compact('bukuItems', 'penerbitItems'));
    }
}
