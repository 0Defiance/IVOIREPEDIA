<?php

namespace App\Http\Middleware;

use App\Support\ErrorWatch;
use App\Support\MonitoringAlerts;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Surveillance de la production, après la réponse.
 *
 * Deux gestes : compter les réponses 5xx (`App\Support\ErrorWatch`), puis
 * laisser `MonitoringAlerts` décider s'il faut écrire dans le journal et
 * envoyer un courriel. Le callback `terminating` s'exécute une fois la
 * réponse partie : la visite n'attend rien.
 *
 * Sous PHPUnit, seuls les tests qui injectent le service l'exécutent — comme
 * `TriggerDailyBackup` : une suite de tests ne doit ni écrire dans le dossier
 * de production, ni envoyer de courriel.
 */
class WatchProduction
{
    public function __construct(
        private readonly ?MonitoringAlerts $alerts = null,
    ) {}

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->alerts === null) {
            if (app()->runningUnitTests()) {
                return $response;
            }

            if ($response->getStatusCode() >= 500) {
                ErrorWatch::record($response->getStatusCode());
            }

            $alerts = MonitoringAlerts::fromConfig();
        } else {
            $alerts = $this->alerts;
        }

        app()->terminating(static function () use ($alerts): void {
            $alerts->run();
        });

        return $response;
    }
}
