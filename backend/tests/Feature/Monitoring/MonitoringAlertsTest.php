<?php

use App\Mail\MonitoringAlert;
use App\Support\ErrorWatch;
use App\Support\MonitoringAlerts;
use App\Support\SchedulerHeartbeat;
use App\Support\SourceCheckReport;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

/*
 * Trois silences à signaler : la tâche planifiée arrêtée, le contrôle des
 * sources trop vieux, les erreurs 500 répétées. Un repère absent n'alerte pas :
 * c'est une installation à terminer, et `/admin` le dit déjà.
 */

it('n’alerte pas quand la tâche planifiée n’a jamais tourné', function () {
    Storage::fake('local');
    Mail::fake();
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    expect((new MonitoringAlerts('admin@example.test'))->run())->toBe([]);

    Mail::assertNothingSent();
});

it('alerte quand le repère existe mais ne bouge plus', function () {
    Storage::fake('local');
    Mail::fake();
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    SchedulerHeartbeat::touch();
    $this->travelTo(Carbon::parse('2026-12-10 11:00:00'));

    $alerts = new MonitoringAlerts('admin@example.test');

    expect($alerts->run())->toBe(['scheduler']);

    Mail::assertSent(MonitoringAlert::class, fn (MonitoringAlert $mail): bool => $mail->hasTo('admin@example.test')
        && $mail->title === 'La tâche planifiée du panneau ne passe plus');

    // Le marqueur garde 24 h de repos : la visite suivante n'envoie rien.
    expect($alerts->run())->toBe([]);
    Mail::assertSentCount(1);
});

it('alerte quand le rapport des sources a plus d’une semaine', function () {
    Storage::fake('local');
    Mail::fake();
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    SourceCheckReport::store(['checked_at' => '2026-12-01T05:00:00+00:00']);

    expect((new MonitoringAlerts('admin@example.test'))->run())->toBe(['sources']);
    Mail::assertSentCount(1);
});

it('alerte au-delà du seuil d’erreurs 500 dans l’heure', function () {
    Storage::fake('local');
    Mail::fake();
    $this->travelTo(Carbon::parse('2026-12-10 10:15:00'));

    foreach (range(1, 5) as $ignored) {
        ErrorWatch::record(500);
    }
    // Une 404 n'est pas une panne : elle ne compte pas.
    ErrorWatch::record(404);

    $alerts = new MonitoringAlerts('admin@example.test', 86400, 5);

    expect($alerts->run())->toBe(['errors'])
        ->and(ErrorWatch::countThisHour())->toBe(5);

    Mail::assertSentCount(1);
});

it('remet le compteur à zéro au changement d’heure', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 10:59:00'));

    ErrorWatch::record(503);
    expect(ErrorWatch::countThisHour())->toBe(1);

    $this->travelTo(Carbon::parse('2026-12-10 11:00:00'));
    expect(ErrorWatch::countThisHour())->toBe(0);
});

it('journalise sans destinataire mais n’envoie rien', function () {
    Storage::fake('local');
    Mail::fake();
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    SchedulerHeartbeat::touch();
    $this->travelTo(Carbon::parse('2026-12-10 11:00:00'));

    expect((new MonitoringAlerts(null))->run())->toBe(['scheduler']);
    Mail::assertNothingSent();
});

it('écrit la date du rapport à part, pour ne pas décoder tout le fichier', function () {
    Storage::fake('local');

    SourceCheckReport::store(['checked_at' => '2026-12-10T21:21:24+00:00']);

    expect(Storage::disk('local')->get(SourceCheckReport::CHECKED_AT_PATH))
        ->toBe('2026-12-10T21:21:24+00:00');
});

it('lit la date dans le marqueur, même si le rapport est illisible', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    Storage::disk('local')->put(SourceCheckReport::PATH, 'pas du JSON');
    Storage::disk('local')->put(SourceCheckReport::CHECKED_AT_PATH, '2026-12-09T05:00:00+00:00');

    expect(SourceCheckReport::read())->toBeNull()
        ->and(SourceCheckReport::checkedAt())->toBe('2026-12-09T05:00:00+00:00')
        ->and(SourceCheckReport::staleSince())->toBeNull()
        ->and(SourceCheckReport::isStale())->toBeFalse();
});

it('remplit le marqueur depuis un rapport écrit avant lui', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    Storage::disk('local')->put(SourceCheckReport::PATH, (string) json_encode([
        'checked_at' => '2026-12-08T05:00:00+00:00',
        'urls' => 876,
    ]));

    expect(Storage::disk('local')->exists(SourceCheckReport::CHECKED_AT_PATH))->toBeFalse()
        ->and(SourceCheckReport::checkedAt())->toBe('2026-12-08T05:00:00+00:00')
        ->and(Storage::disk('local')->get(SourceCheckReport::CHECKED_AT_PATH))->toBe('2026-12-08T05:00:00+00:00');
});
