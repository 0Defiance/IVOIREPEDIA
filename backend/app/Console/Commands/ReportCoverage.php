<?php

namespace App\Console\Commands;

use App\Support\CoverageReport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Écrit le rapport de couverture daté.
 *
 * Le référentiel est rapproché des articles publiés, puis le résultat est
 * enregistré dans `storage/app/private/monitoring/coverage.json`. Le panneau
 * et `GET /api/v1/coverage` le lisent ; `--show` le relit sans requête.
 */
class ReportCoverage extends Command
{
    protected $signature = 'coverage:report
                            {--show : afficher le dernier rapport enregistré, sans le recalculer}';

    protected $description = 'Rapproche le référentiel de couverture des articles publiés et enregistre le rapport daté';

    public function handle(): int
    {
        if ((bool) $this->option('show')) {
            return $this->show();
        }

        $report = CoverageReport::fromFile()->build();
        CoverageReport::store($report);

        foreach ($report['domains'] as $domain) {
            $this->line(sprintf(
                '  %s : %d/%d (%.1f %%)',
                $domain['label'],
                $domain['published'],
                $domain['targets'],
                $domain['percent'],
            ));
        }

        $this->newLine();
        $this->info(sprintf(
            'Couverture : %d cible(s) couverte(s) sur %d (%.1f %%) — %d manquante(s).',
            $report['published'],
            $report['targets'],
            $report['percent'],
            $report['missing'],
        ));

        $this->line(sprintf(
            'Rapport enregistré : %s (%s)',
            Storage::disk('local')->path(CoverageReport::PATH),
            now()->isoFormat('D MMMM YYYY à HH:mm'),
        ));

        return self::SUCCESS;
    }

    /** Relit le dernier rapport, sans toucher à la base. */
    private function show(): int
    {
        $report = CoverageReport::read();

        if ($report === null) {
            $this->warn('Aucun rapport enregistré. Lancez `php artisan coverage:report`.');

            return self::SUCCESS;
        }

        $this->line(sprintf('Dernier calcul : %s', $report['calculated_at'] ?? $report['calculated_on']));

        $this->info(sprintf(
            '%d cible(s) couverte(s) sur %d (%.1f %%), %d manquante(s).',
            $report['published'],
            $report['targets'],
            $report['percent'],
            $report['missing'],
        ));

        return self::SUCCESS;
    }
}
