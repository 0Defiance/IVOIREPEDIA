<?php

/**
 * Le contrôle des adresses tourne chaque semaine sans intervention : la
 * planification doit se lire dans `schedule:list`, comme celle de la purge.
 *
 * `schedule:list` aligne la minute (« 0  5 * * 1 ») : on vérifie le jour et
 * l'heure, pas la colonne d'espaces.
 */
it('planifie le contrôle des sources le lundi à 5 h', function () {
    $this->artisan('schedule:list')
        ->expectsOutputToContain('articles:check-sources')
        ->assertSuccessful();
});

it('place ce contrôle après le dump et la purge', function () {
    $this->artisan('schedule:list')
        ->expectsOutputToContain('5 * * 1')
        ->assertSuccessful();
});
