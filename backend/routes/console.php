<?php

use App\Support\SchedulerHeartbeat;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * Sauvegarde quotidienne de la base et des médias (docs/DEPLOIEMENT.md §8).
 *
 * La tâche planifiée du compte exécute `php artisan schedule:run` chaque
 * minute ; c'est cette entrée qui déclenche le dump. 3 h 30 : le creux de
 * fréquentation, et un horaire où le panneau n'est pas utilisé.
 * `withoutOverlapping` évite deux dumps simultanés si un passage traîne.
 */
Schedule::command('backup:run --keep=7')->dailyAt('03:30')->withoutOverlapping();

/*
 * Purge des jetons de vérification utilisés ou périmés (App\Support\VerificationTokens).
 *
 * 4 h 10 : après le dump, sur un créneau sans usage. La purge tourne aussi à
 * chaque envoi de lien, donc elle a lieu même sans la tâche planifiée du compte.
 */
Schedule::command('tokens:purge')->dailyAt('04:10')->withoutOverlapping();

/*
 * Contrôle hebdomadaire des adresses de référence (App\Support\SourceChecker).
 *
 * Lundi 5 h : après le dump et la purge, avant la semaine de rédaction. La
 * commande écrit son rapport, que le panneau lit à l'écran Sources ; un
 * rapport de plus d'une semaine se voit donc à la date affichée. Un passage
 * dure quelques minutes : `withoutOverlapping` empêche deux contrôles de se
 * chevaucher si le réseau traîne.
 */
Schedule::command('articles:check-sources')->weeklyOn(1, '05:00')->withoutOverlapping();

/*
 * Repère du planificateur (App\Support\SchedulerHeartbeat).
 *
 * Chaque `schedule:run` écrit la date de son passage ; le panneau s'en sert
 * pour dire si la tâche planifiée du panneau existe réellement (sans elle,
 * aucune entrée ci-dessus ne part). Une écriture d'un fichier, chaque minute.
 */
Schedule::call(fn () => SchedulerHeartbeat::touch())
    ->everyMinute()
    ->name('Planificateur : repère de passage');
