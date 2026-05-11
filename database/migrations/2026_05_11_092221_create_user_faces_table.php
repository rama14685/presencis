<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_faces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('descriptor'); // Menyimpan array 128 angka (face embedding)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_faces');
    }

};
