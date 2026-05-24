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
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('foto_ktp'); // Disarankan menyimpan nama/path filenya saja, contoh: 'ktp/nama_file.jpg'
            $table->enum('status_penghuni', ['kontrak', 'tetap']); // Sesuai kriteria 1.b.iii
            $table->string('nomor_telepon');
            $table->boolean('sudah_menikah')->default(false); // Sesuai kriteria 1.b.v
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
