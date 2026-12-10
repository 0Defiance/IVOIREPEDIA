<?php

use App\Models\User;
use App\Support\SchedulerHeartbeat;
use App\Support\SourceCheckReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/*
 * Une seule carte « À traiter » en haut du tableau de bord : les bandeaux des
 * cartes détaillées restent, mais ils ne doivent plus être le seul endroit où
 * l'on remarque une panne.
 */
uses(RefreshDatabase::class);

function problemsDir(): string
{
    $dir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'ivp-problems-'.bin2hex(random_bytes(4));
    mkdir($dir, 0750, true);

    return $dir;
}

function dropProblemsDir(string $dir): void
{
    foreach (glob($dir.DIRECTORY_SEPARATOR.'*') ?: [] as $file) {
        @unlink($file);
    }
    @rmdir($dir);
}

it('n’affiche pas la carte quand tout va bien', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    $dir = problemsDir();
    file_put_contents($dir.'/db-ivoirepedia_prod-'.gmdate('Ymd-His', time() - 600).'.sql.gz', 'dump');

    config([
        'backup.directory' => $dir,
        'database.connections.mysql.database' => 'ivoirepedia_prod',
        'monitoring.storage.disk_floor' => 0,
        'monitoring.storage.database_max' => 0,
    ]);

    SchedulerHeartbeat::touch();
    SourceCheckReport::store(['checked_at' => '2026-12-10T05:00:00+00:00']);

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertDontSee('À traiter');

    dropProblemsDir($dir);
});

it('rassemble les pannes dans une seule carte', function () {
    Storage::fake('local');
    $this->travelTo(Carbon::parse('2026-12-10 10:00:00'));

    // Le repère existe mais ne bouge plus : la tâche s'est arrêtée.
    SchedulerHeartbeat::touch();
    $this->travelTo(Carbon::parse('2026-12-10 11:00:00'));

    SourceCheckReport::store(['checked_at' => '2026-12-01T05:00:00+00:00']);

    $this->actingAs(User::factory()->editor()->create())
        ->get('/admin')
        ->assertOk()
        ->assertSee('À traiter')
        ->assertSee('La tâche planifiée ne passe plus depuis plus de dix minutes.')
        ->assertSee('Le contrôle des sources date de plus de sept jours.')
        ->assertSee('Ouvrir les sources')
        ->assertSee('Aucun dump de la base');
});
