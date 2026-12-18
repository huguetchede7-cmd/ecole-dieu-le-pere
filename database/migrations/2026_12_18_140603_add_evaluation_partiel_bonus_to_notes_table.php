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
       Schema::table('notes', function (Blueprint $table) {
    $table->foreignId('evaluation_id')->nullable()->after('matiere_id')
          ->constrained('evaluations')->cascadeOnDelete();
    $table->decimal('partiel', 5, 2)->nullable()->after('note_max');
    $table->decimal('bonus', 4, 2)->default(0)->after('partiel');

    // Une seule note par élève, par matière et par évaluation
    $table->unique(['eleve_id', 'matiere_id', 'evaluation_id']);

    // Les anciens champs deviennent facultatifs
    $table->enum('periode', ['1er trimestre', '2eme trimestre', '3eme trimestre'])
          ->nullable()->change();
    $table->decimal('note', 5, 2)->nullable()->change();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
    $table->dropForeign(['evaluation_id']);
    $table->dropUnique(['eleve_id', 'matiere_id', 'evaluation_id']);
    $table->dropColumn(['evaluation_id', 'partiel', 'bonus']);
});
    }
};
