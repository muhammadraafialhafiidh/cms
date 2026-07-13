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
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bidang_id')->constrained()->cascadeOnDelete();
            $table->string('nama_layanan');
            $table->string('slug')->unique();
            $table->text('persyaratan')->nullable();
            $table->text('prosedur')->nullable();
            $table->string('jangka_waktu')->nullable();
            $table->string('biaya')->nullable();
            $table->string('produk_layanan')->nullable();
            $table->text('info_pengaduan')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
