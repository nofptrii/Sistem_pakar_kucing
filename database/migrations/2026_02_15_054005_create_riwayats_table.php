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
       Schema::create('riwayats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_user')->nullable();
            $table->json('gejala_terpilih');
            $table->foreignId('hasil_penyakit_id')->nullable()->constrained('penyakits')->nullOnDelete();
            $table->json('ranking')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayats');
    }
};
