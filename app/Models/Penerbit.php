<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penerbit extends Model
{
    use HasFactory;

    protected $table = 'penerbit';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'nama',
        'alamat',
        'kota',
        'telepon'
    ];

    // Relasi ke Buku
    public function buku()
    {
        return $this->hasMany(Buku::class, 'penerbit_id', 'id');
    }
}
