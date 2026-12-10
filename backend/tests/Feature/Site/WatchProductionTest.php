<?php

use App\Http\Middleware\WatchProduction;
use App\Support\MonitoringAlerts;
use App\Support\SchedulerHeartbeat;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/*
 * La surveillance tourne après la réponse, comme la sauvegarde : la visite
 * n'attend pas l'envoi du courriel. Une suite de tests ordinaire ne l'exécute
 * pas — ce cas injecte le service pour vérifier le câblage.
 */

it('lance la surveillance après la réponse', function () {
    Storage::fake('local');
    Mail::fake();
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    SchedulerHeartbeat::touch();
    $this->travelTo(Carbon::parse('2026-12-10 11:00:00'));

    $middleware = new WatchProduction(new MonitoringAlerts('admin@example.test'));
    $response = $middleware->handle(Request::create('/api/v1/health', 'GET'), fn (): Response => new Response('ok'));

    expect($response->getStatusCode())->toBe(200);

    // Rien n'est parti pendant la requête.
    Mail::assertNothingSent();

    $this->app->terminate();

    Mail::assertSentCount(1);
});
