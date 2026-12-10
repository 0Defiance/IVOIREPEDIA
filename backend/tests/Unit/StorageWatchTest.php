<?php

use App\Support\StorageWatch;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/*
 * Ces cas ont besoin de l'application : configuration et connexion à la base.
 */
uses(TestCase::class);

it('dit le disque bas sous le plancher', function () {
    expect((new StorageWatch(sys_get_temp_dir(), PHP_INT_MAX))->diskLow())->toBeTrue()
        ->and((new StorageWatch(sys_get_temp_dir(), 1024))->diskLow())->toBeFalse();
});

it('n’avertit pas quand les seuils sont à zéro', function () {
    $watch = new StorageWatch(sys_get_temp_dir(), 0, 0);

    expect($watch->diskLow())->toBeFalse()
        ->and($watch->databaseLarge())->toBeFalse();
});

it('mesure un fichier SQLite et juge sa taille', function () {
    $file = tempnam(sys_get_temp_dir(), 'ivp-db-');
    file_put_contents($file, str_repeat('a', 2048));

    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => $file]);
    DB::purge('sqlite');

    $watch = new StorageWatch(sys_get_temp_dir(), 0, 1024);

    expect($watch->databaseSize())->toBe(2048)
        ->and($watch->databaseLarge())->toBeTrue()
        ->and((new StorageWatch(sys_get_temp_dir(), 0, 4096))->databaseLarge())->toBeFalse();

    // Rendre la connexion de test à son état d'origine.
    config(['database.connections.sqlite.database' => ':memory:']);
    DB::purge('sqlite');
    @unlink($file);
});

it('écrit les tailles en unités lisibles', function () {
    expect(StorageWatch::human(null))->toBe('—')
        ->and(StorageWatch::human(512))->toBe('512 o')
        ->and(StorageWatch::human(1024))->toBe('1 Ko')
        ->and(StorageWatch::human(1536))->toBe('1,5 Ko')
        ->and(StorageWatch::human(5 * 1024 * 1024 * 1024))->toBe('5 Go');
});
