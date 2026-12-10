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
