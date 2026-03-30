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
        Schema::create('plateformes_jeux', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jeu_id')->constrained('jeux');
            $table->foreignId('plateforme_id')->constrained('plateformes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plateformes_jeux');
    }
};
