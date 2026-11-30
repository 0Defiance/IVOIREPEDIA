<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Champs propres à un jalon de presse — séance 151.
 *
 * `year` ne suffit pas : un journal se cite au jour près, avec sa page et,
 * quand elle existe, une copie archivée. `excerpt` porte la courte citation
 * (300 caractères au plus) — jamais le texte de l'article.
 *
 * Le panneau écrivait `WEBSITE` en dur depuis le Sprint 1 ; le registre
 * s'appelle désormais `WEB` (`App\Enums\ReferenceKind`). La migration aligne
 * les lignes existantes plutôt que de laisser deux orthographes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_references', function (Blueprint $table) {
            $table->date('published_on')->nullable()->after('year');
            $table->string('page', 20)->nullable()->after('published_on');
            $table->string('archive_url', 500)->nullable()->after('url');
            $table->string('excerpt', 300)->nullable()->after('archive_url');
            $table->index(['article_id', 'kind'], 'idx_references_kind');
        });

        DB::table('article_references')->where('kind', 'WEBSITE')->update(['kind' => 'WEB']);
    }

    public function down(): void
    {
        Schema::table('article_references', function (Blueprint $table) {
            $table->dropIndex('idx_references_kind');
            $table->dropColumn(['published_on', 'page', 'archive_url', 'excerpt']);
        });
    }
};
