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
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            // Kode barang
            $table->string('code')->unique();

            // Nama barang
            $table->string('name');

            // Relasi ke kategori
            $table->foreignId('category_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Jumlah stok
            $table->integer('stock')->default(0);

            // Satuan
            $table->string('unit')->default('Unit');

            // Kondisi barang
            $table->enum('condition', [
                'baik',
                'rusak_ringan',
                'rusak_berat'
            ])->default('baik');

            // Lokasi penyimpanan
            $table->string('location')->nullable();

            // Deskripsi
            $table->text('description')->nullable();

            // Foto barang
            $table->string('image')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};