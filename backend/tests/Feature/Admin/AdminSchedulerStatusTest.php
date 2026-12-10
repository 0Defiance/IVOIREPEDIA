<?php

use App\Models\User;
use App\Support\SchedulerHeartbeat;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * La tâche planifiée du panneau doit se voir dans `/admin` : sans elle, rien
 * n'appelle `schedule:run` et aucune entrée planifiée ne part. Le repère écrit
 * par le planificateur est la seule preuve lisible sans SSH.
 */
uses(RefreshDatabase::class);

it('avertit quand la tâche planifiée n’a jamais tourné', function () {
    Storage::fake('local');

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertSee('Tâche planifiée')
        ->assertSee('Dernier passage')
        ->assertSee('jamais')
        ->assertSee('Aucun passage')
        ->assertSee('schedule:run')
        ->assertSee('docs/DEPLOIEMENT.md');
});

it('affiche le dernier passage et retire l’avertissement', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    SchedulerHeartbeat::touch();

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertSee('10 décembre 2026 à 09:00')
        // L'avertissement de la tâche planifiée ; « jamais » n'est pas testé,
        // la carte des sauvegardes l'emploie aussi.
        ->assertDontSee('Aucun passage');
});

it('avertit quand le dernier passage date de plus de dix minutes', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    SchedulerHeartbeat::touch();

    // La tâche passe chaque minute : vingt-cinq minutes de silence disent
    // qu'elle s'est arrêtée, alors que le repère existe encore.
    $this->travelTo(Carbon::parse('2026-12-10 09:25:00'));

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertSee('Tâche arrêtée')
        ->assertSee('aucun passage depuis 25 minutes')
        ->assertSee('seuil 10 minutes')
        ->assertSee('10 décembre 2026 à 09:00')
        // Le repère existe : l'avertissement « jamais tourné » n'a plus lieu.
        ->assertDontSee('Aucun passage');
});

it('ne signale rien pour un passage de moins de dix minutes', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 09:00:00'));

    SchedulerHeartbeat::touch();
    $this->travelTo(Carbon::parse('2026-12-10 09:05:00'));

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertDontSee('Tâche arrêtée')
        ->assertDontSee('Aucun passage');
});

it('le planificateur laisse son repère à chaque passage', function () {
    Storage::fake('local');
    // Un jeudi à 10 h : seule l'entrée de la minute est due.
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    $this->artisan('schedule:list')
        ->expectsOutputToContain('repère de passage')
        ->assertSuccessful();

    $this->artisan('schedule:run')->assertSuccessful();

    expect(Storage::disk('local')->exists(SchedulerHeartbeat::PATH))->toBeTrue()
        ->and(SchedulerHeartbeat::lastRun()?->toDateTimeString())->toBe('2026-12-10 10:00:00');
});
