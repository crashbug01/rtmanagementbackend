<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relasi ke rumah dan penghuni
            $table->foreignId('house_id')->constrained()->onDelete('cascade');
            $table->foreignId('resident_id')->constrained()->onDelete('cascade');

            // Sesuai kriteria 3.b
            $table->enum('jenis_iuran', ['kebersihan', 'satpam']);

            // Untuk mendata pembayaran di bulan & tahun apa
            $table->integer('bulan'); // 1 sampai 12
            $table->integer('tahun'); // contoh: 2024

            $table->decimal('jumlah', 15, 2); // nominal iuran

            // Sesuai kriteria 2.d (status lunas atau belum)
            $table->enum('status', ['lunas', 'belum'])->default('belum');

            $table->date('tanggal_bayar')->nullable(); // Kosong jika belum bayar

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
