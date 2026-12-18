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
       Schema::table('matieres', function (Blueprint $table) {
    $table->string('champ', 50)->nullable()->after('nom');
    $table->unsignedSmallInteger('ordre')->default(0)->after('niveau');
    $table->decimal('note_minimale', 5, 2)->nullable()->after('ordre');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matieres', function (Blueprint $table) {
    $table->dropColumn(['champ', 'ordre', 'note_minimale']);
});

    }
};
