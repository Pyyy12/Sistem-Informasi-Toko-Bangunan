<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // Nama material/barang (contoh: Semen Tiga Roda)
            $table->string('category');           // Kategori (Semen, Cat, Besi, dll)
            $table->integer('price');             // Harga barang
            $table->integer('stock');             // Jumlah stok yang tersedia
            $table->text('description')->nullable(); // Deskripsi detail barang (boleh kosong)
            $table->timestamps();                 // Mengisi otomatis created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};