<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Index de performance pour les filtres et agrégats les plus fréquents.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            // Comptage des places et listes filtrées par événement.
            $table->index(['event_id', 'status'], 'registrations_event_status_index');
            // Recherche d'une inscription par e-mail (invités, doublons, participants).
            $table->index(['email'], 'registrations_email_index');
            // Statistiques de présence.
            $table->index(['status', 'checked_in_at'], 'registrations_status_checkin_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index(['is_active'], 'users_is_active_index');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropIndex('registrations_event_status_index');
            $table->dropIndex('registrations_email_index');
            $table->dropIndex('registrations_status_checkin_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_is_active_index');
        });
    }
};
