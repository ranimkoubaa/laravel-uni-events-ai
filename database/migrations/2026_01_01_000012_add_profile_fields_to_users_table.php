<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Champs du diagramme de classes (Utilisateur) ajoutés sans toucher aux données.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('prenom', 100)->nullable()->after('name');
            $table->string('telephone', 30)->nullable()->after('email');
            $table->string('photo')->nullable()->after('telephone');
            $table->string('adresse')->nullable()->after('photo');
            $table->date('date_naissance')->nullable()->after('adresse');
            $table->string('role', 30)->default('participant')->after('is_admin');
            $table->boolean('is_active')->default(true)->after('role');

            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn([
                'prenom',
                'telephone',
                'photo',
                'adresse',
                'date_naissance',
                'role',
                'is_active',
            ]);
        });
    }
};
