<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

/*
 * L'espace disque et la taille de la base doivent se lire dans le panneau :
 * un disque plein arrête d'abord les dumps, puis les sessions.
 */
uses(RefreshDatabase::class);

it('montre l’espace libre et la taille de la base', function () {
    config(['monitoring.storage.disk_floor' => 0, 'monitoring.storage.database_max' => 0]);

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertSee('Espace disque et base')
        ->assertSee('Disque libre')
        ->assertSee('Base de données')
        ->assertDontSee('Le disque est presque plein');
});

it('avertit quand le disque passe sous le seuil', function () {
    // Un plancher immense : le disque réel ne peut pas le dépasser.
    config(['monitoring.storage.disk_floor' => PHP_INT_MAX]);

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertSee('Le disque est presque plein')
        ->assertSee('À traiter');
});
