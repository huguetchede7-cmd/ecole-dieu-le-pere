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
        Schema::create('evaluations', function (Blueprint $table) {
    $table->id();
    $table->unsignedTinyInteger('numero');   // Évaluation N° 1, 2, 3...
    $table->string('mois', 20);              // « Octobre », « Novembre »...
    $table->string('annee_scolaire', 9);     // ex : 2026-2027
    $table->timestamps();

    $table->unique(['numero', 'annee_scolaire']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
