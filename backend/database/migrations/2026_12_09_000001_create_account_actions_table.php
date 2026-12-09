<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Journal des actions sur les comptes — append-only, comme `editorial_actions`.
 *
 * `editorial_actions` porte une clé étrangère obligatoire vers `articles` :
 * elle ne peut pas tracer une action sur un compte. Cette table-ci garde qui
 * a agi (`actor_id`), sur quel compte (`target_user_id`) et pourquoi
 * (`comment`), pour qu'un rétablissement d'adresse laisse une trace lisible
 * dans le panneau.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_actions', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('target_user_id', 36);
            $table->char('actor_id', 36);
            $table->string('type', 20);
            $table->text('comment')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['target_user_id', 'created_at'], 'idx_account_actions_target');
            $table->foreign('target_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('actor_id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_actions');
    }
};
