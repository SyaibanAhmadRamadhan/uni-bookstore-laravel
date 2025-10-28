<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    // Generate ID Penerbit Otomatis
    private function generatePenerbitId()
    {
        // Cari ID terakhir dengan format SP
        $lastPenerbit = Penerbit::where('id', 'like', 'SP%')
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastPenerbit) {
            // Ambil nomor dari ID terakhir dan tambah 1
            $lastNumber = intval(substr($lastPenerbit->id, 2));
            $newNumber = $lastNumber + 1;
        } else {
            // Mulai dari 01 jika belum ada
            $newNumber = 1;
        }
        
        return 'SP' . str_pad($newNumber, 2, '0', STR_PAD_LEFT);
    }
    
    // Tambah Penerbit
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'telepon' => 'required'
        ]);

        $data = $request->all();
        $data['id'] = $this->generatePenerbitId();
        
        Penerbit::create($data);
        return redirect()->route('admin.index')->with('success', 'Penerbit berhasil ditambahkan dengan ID: ' . $data['id']);
    }

    // Update Penerbit
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'telepon' => 'required'
        ]);

        $penerbit = Penerbit::findOrFail($id);
        $penerbit->update($request->all());
        return redirect()->route('admin.index')->with('success', 'Penerbit berhasil diupdate');
    }

    // Delete Penerbit
    public function destroy($id)
    {
        $penerbit = Penerbit::findOrFail($id);
        $penerbit->delete();
        return redirect()->route('admin.index')->with('success', 'Penerbit berhasil dihapus');
    }
}
