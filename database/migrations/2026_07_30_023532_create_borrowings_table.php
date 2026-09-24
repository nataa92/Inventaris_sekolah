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
        Schema::create('borrowings', function (Blueprint $table) {

            $table->id();

            // Barang yang dipinjam
            $table->foreignId('item_id')
                ->constrained('items')
                ->cascadeOnDelete();

            // Data peminjam
            $table->string('borrower_name');
            $table->string('borrower_phone')->nullable();

            // Jumlah barang
            $table->integer('quantity')->default(1);

            // Tanggal peminjaman
            $table->date('borrow_date');

            // Batas pengembalian
            $table->date('due_date');

            // Tanggal kembali
            $table->date('return_date')->nullable();

            // Status peminjaman
            $table->enum('status', [
                'dipinjam',
                'dikembalikan',
                'terlambat'
            ])->default('dipinjam');

            // Catatan
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};