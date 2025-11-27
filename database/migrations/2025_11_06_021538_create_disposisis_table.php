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
        Schema::create('disposisis', function (Blueprint $table) {
            $table->id();

            // Surat mana yang didisposisi
            $table->foreignId('surat_masuk_id')
                ->constrained()
                ->onDelete('cascade');

            // Siapa yang memberi disposisi (Pimpinan / Admin)
            $table->foreignId('user_id_pengirim')
                ->constrained('users')
                ->onDelete('cascade');

            // Tujuan disposisi (Contoh: "Kabag Umum", "Staf Keuangan")
            $table->string('tujuan');

            // Isi Instruksi Disposisi
            $table->text('isi_disposisi');

            // Catatan Tambahan (Opsional)
            $table->text('catatan')->nullable();

            // Status Proses
            $table->string('status')->default('diajukan'); 
            // opsi: diajukan, diproses, selesai

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposisis');
    }
};
