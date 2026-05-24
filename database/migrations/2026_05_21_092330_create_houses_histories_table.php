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
        Schema::create('house_histories', function (Blueprint $table) {
            $table->id();
            // Foreign keys
            $table->foreignId('house_id')->constrained()->onDelete('cascade');
            $table->foreignId('resident_id')->constrained()->onDelete('cascade');

            $table->date('tanggal_mulai'); // Kapan mulai menghuni
            $table->date('tanggal_selesai')->nullable(); // Jika null, artinya dia masih menghuni rumah tersebut

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('houses_histories');
    }
};
