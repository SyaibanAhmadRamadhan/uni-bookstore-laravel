<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // Generate ID Buku Otomatis
    private function generateBukuId($kategori)
    {
        // Ambil prefix berdasarkan kategori
        $prefix = strtoupper(substr($kategori, 0, 1));
        
        // Cari ID terakhir dengan prefix yang sama
        $lastBuku = Buku::where('id', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastBuku) {
            // Ambil nomor dari ID terakhir dan tambah 1
            $lastNumber = intval(substr($lastBuku->id, 1));
            $newNumber = $lastNumber + 1;
        } else {
            // Mulai dari 1001 jika belum ada
            $newNumber = 1001;
        }
        
        return $prefix . $newNumber;
    }
    
    // Tambah Buku
    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'nama_buku' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'penerbit_id' => 'required|exists:penerbit,id'
        ]);

        $data = $request->all();
        $data['id'] = $this->generateBukuId($request->kategori);
        
        Buku::create($data);
        return redirect()->route('admin.index')->with('success', 'Buku berhasil ditambahkan dengan ID: ' . $data['id']);
    }

    // Update Buku
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori' => 'required',
            'nama_buku' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'penerbit_id' => 'required|exists:penerbit,id'
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());
        return redirect()->route('admin.index')->with('success', 'Buku berhasil diupdate');
    }

    // Delete Buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect()->route('admin.index')->with('success', 'Buku berhasil dihapus');
    }
}
