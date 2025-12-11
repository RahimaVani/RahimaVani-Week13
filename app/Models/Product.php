<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi massal
    protected $fillable = ['name', 'price', 'description', 'toko_id'];

    // Relasi ke Toko
    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }

    // Relasi ke Stok (jika nanti dibuat tabel stok)
    public function stok()
    {
        return $this->hasOne(Stok::class);
    }
}