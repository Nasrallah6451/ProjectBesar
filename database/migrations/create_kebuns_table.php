<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kebuns', function (Blueprint $table) {
            $table->id();
            $table->string('kode_wilayah', 50)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_wilayah');
            $table->string('lokasi');
            $table->decimal('luas_hektar', 10, 2)->default(0);
            $table->string('komoditas', 150);
            $table->string('kategori', 100)->default('Perkebunan');
            $table->string('status', 50)->default('Aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kebuns');
    }
};