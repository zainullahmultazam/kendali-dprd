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
        Schema::create('notulensis', function (Blueprint $table) {
            $table->id();

            // Siapa notulis / yang menginput notulensi
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('judul_rapat');
            $table->date('tanggal_rapat');
            $table->string('lokasi_rapat')->nullable();

            // Isi notulensi (panjang)
            $table->longText('isi_notulensi');

            // File lampiran opsional (PDF / Word / Gambar)
            $table->string('file_lampiran')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notulensis');
    }
};
