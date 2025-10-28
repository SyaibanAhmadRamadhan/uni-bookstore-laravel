<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $bukuItems = Buku::with('penerbit')
            ->when($search, function($query, $search) {
                return $query->where('nama_buku', 'like', '%' . $search . '%');
            })
            ->get();
        
        return view('home', compact('bukuItems', 'search'));
    }
}
