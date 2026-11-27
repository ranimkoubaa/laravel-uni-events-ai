<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Relations du diagramme : Participant 1-* Inscriptions, et contrôle d'accès QR.
     */
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('ticket_type_id')->constrained('users')->nullOnDelete();
            $table->dateTime('checked_in_at')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn('checked_in_at');
        });
    }
};
