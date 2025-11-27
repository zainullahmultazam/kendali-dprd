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
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
                // Kolom untuk menautkan ke tabel 'users'
                // Ini akan mencatat siapa yang membuat agenda
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama_kegiatan');
            $table->date('tanggal');
            $table->text('keterangan')->nullable(); // Boleh kosong
            $table->string('status')->default('dijadwalkan'); // (dijadwalkan, selesai, batal)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};
