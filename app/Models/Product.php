<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terikat dengan model ini (Opsional, karena Laravel otomatis mendeteksi bentuk jamak 'products').
     */
    protected $table = 'products';

    /**
     * Atribut/kolom yang diizinkan untuk diisi secara massal (Mass Assignment).
     * Sangat penting agar fungsi Product::create() di Controller berjalan tanpa error.
     */
    protected $fillable = [
        'name',
        'category',
        'price',
        'stock',
        'description',
    ];

    /**
     * Mengatur tipe data bawaan saat data diakses dari database (Opsional, opsional demi akurasi data)
     */
    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
    ];
}