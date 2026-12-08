<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adresse visée par un changement d'adresse (`EMAIL_CHANGE`).
 *
 * Les autres types de jetons laissent la colonne nulle : l'empreinte seule
 * suffit pour la vérification d'inscription et la réinitialisation.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('verification_tokens', function (Blueprint $table) {
            $table->string('email', 255)->nullable()->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('verification_tokens', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }
};
