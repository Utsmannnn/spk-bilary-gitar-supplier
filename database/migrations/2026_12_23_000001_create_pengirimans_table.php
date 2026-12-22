<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pengirimans')) {
            Schema::create('pengirimans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('alternatif_id')->constrained('alternatifs')->cascadeOnDelete();
                $table->date('tanggal_kirim');
                $table->decimal('lama_kirim', 8, 2);
                $table->unsignedTinyInteger('kualitas');
                $table->unsignedBigInteger('harga');
                $table->unsignedTinyInteger('garansi');
                $table->unsignedInteger('kapasitas_pcs');
                $table->string('catatan')->nullable();
                $table->string('status_rekap', 20)->default('menunggu');
                $table->timestamps();

                $table->index(['tanggal_kirim', 'alternatif_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengirimans');
    }
};
