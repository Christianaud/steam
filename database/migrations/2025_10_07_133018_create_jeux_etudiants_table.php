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
        Schema::create('jeux_profs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jeu_id')->constrained('jeux');
            $table->foreignId('prof_id')->constrained('profs');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jeux_profs');
    }
};
