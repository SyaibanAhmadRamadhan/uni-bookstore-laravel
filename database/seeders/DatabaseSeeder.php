<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Penerbit;
use App\Models\Buku;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data Penerbit
        $penerbits = [
            [
                'id' => 'SP01',
                'nama' => 'Penerbit Informatika',
                'alamat' => 'Jl. Buah Batu No. 121',
                'kota' => 'Bandung',
                'telepon' => '0813-2220-1946'
            ],
            [
                'id' => 'SP02',
                'nama' => 'Andi Offset',
                'alamat' => 'Jl. Suryalaya IX No.3',
                'kota' => 'Bandung',
                'telepon' => '0878-3903-0688'
            ],
            [
                'id' => 'SP03',
                'nama' => 'Danendra',
                'alamat' => 'Jl Moch. Toha 44',
                'kota' => 'Bandung',
                'telepon' => '022-5201215'
            ]
        ];

        foreach ($penerbits as $penerbit) {
            Penerbit::create($penerbit);
        }

        // Data Buku
        $bukus = [
            [
                'id' => 'K1001',
                'kategori' => 'Keilmuan',
                'nama_buku' => 'Analisis & Perancangan Sistem Informasi',
                'harga' => 50000,
                'stok' => 60,
                'penerbit_id' => 'SP01'
            ],
            [
                'id' => 'K1002',
                'kategori' => 'Keilmuan',
                'nama_buku' => 'Artifical Intelligence',
                'harga' => 45000,
                'stok' => 60,
                'penerbit_id' => 'SP01'
            ],
            [
                'id' => 'K2003',
                'kategori' => 'Keilmuan',
                'nama_buku' => 'Autocad 3 Dimensi',
                'harga' => 40000,
                'stok' => 25,
                'penerbit_id' => 'SP01'
            ],
            [
                'id' => 'B1001',
                'kategori' => 'Bisnis',
                'nama_buku' => 'Bisnis Online',
                'harga' => 75000,
                'stok' => 9,
                'penerbit_id' => 'SP01'
            ],
            [
                'id' => 'K3004',
                'kategori' => 'Keilmuan',
                'nama_buku' => 'Cloud Computing Technology',
                'harga' => 85000,
                'stok' => 15,
                'penerbit_id' => 'SP01'
            ],
            [
                'id' => 'B1002',
                'kategori' => 'Bisnis',
                'nama_buku' => 'Etika Bisnis dan Tanggung Jawab Sosial',
                'harga' => 67500,
                'stok' => 20,
                'penerbit_id' => 'SP01'
            ],
            [
                'id' => 'N1001',
                'kategori' => 'Novel',
                'nama_buku' => 'Cahaya Di Penjuru Hati',
                'harga' => 68000,
                'stok' => 10,
                'penerbit_id' => 'SP02'
            ],
            [
                'id' => 'N1002',
                'kategori' => 'Novel',
                'nama_buku' => 'Aku Ingin Cerita',
                'harga' => 48000,
                'stok' => 12,
                'penerbit_id' => 'SP03'
            ]
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }
    }
}

