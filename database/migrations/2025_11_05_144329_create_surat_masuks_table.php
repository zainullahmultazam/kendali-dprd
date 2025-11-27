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
        Schema::create('surat_masuks', function (Blueprint $table) {
            $table->id();
            // Siapa yang menginput/mencatat surat ini
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nomor_surat');
            $table->string('perihal');
            $table->string('pengirim');
            $table->date('tanggal_surat');
            $table->date('tanggal_diterima');

            // Untuk menyimpan path/nama file hasil scan PDF/gambar
            $table->string('file_scan')->nullable(); 

            // (diterima, didisposisi, diarsip)
            $table->string('status')->default('diterima');

            $table->text('catatan')->nullable(); // Catatan tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_masuks');
    }
};
