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
        Schema::create('synthese_bulletins', function (Blueprint $table) {
    $table->id();
    $table->foreignId('eleve_id')->constrained('eleves')->cascadeOnDelete();
    $table->foreignId('evaluation_id')->constrained('evaluations')->cascadeOnDelete();

    // II - ATTITUDES
    $table->string('assiduite', 100)->nullable();
    $table->string('discipline', 100)->nullable();
    $table->text('defauts')->nullable();
    $table->text('qualites')->nullable();

    // ANALYSE DES RESULTATS ET RECOMMANDATIONS
    $table->text('analyse_enseignant')->nullable();
    $table->text('analyse_parent')->nullable();

    $table->timestamps();

    $table->unique(['eleve_id', 'evaluation_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
Schema::dropIfExists('synthese_bulletins');    }
};
