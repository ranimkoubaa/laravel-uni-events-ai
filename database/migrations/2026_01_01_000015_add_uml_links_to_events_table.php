<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Relations du diagramme : Evenement 1-1 Salle, Organisateur 1-* Evenements,
     * Administrateur 1-* Evenements supervisés.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('salle_id')->nullable()->after('created_by')->constrained('salles')->nullOnDelete();
            $table->foreignId('organisateur_id')->nullable()->after('salle_id')->constrained('users')->nullOnDelete();
            $table->foreignId('superviseur_id')->nullable()->after('organisateur_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropConstrainedForeignId('salle_id');
            $table->dropConstrainedForeignId('organisateur_id');
            $table->dropConstrainedForeignId('superviseur_id');
        });
    }
};
