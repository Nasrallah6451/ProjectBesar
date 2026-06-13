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
        // MASUKKAN KODENYA DI SINI 👇
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // Menghubungkan tabel attendances ke tabel users (Foreign Key)
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('guest_name');
            $table->text('purpose');
            $table->date('visit_date');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};