<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CoverageReport;
use Illuminate\View\View;

/**
 * Écran « Couverture » du panneau : ce qui manque au référentiel.
 *
 * Le rapport enregistré est lu s'il existe ; sinon il est calculé à
 * l'affichage. Aucun geste d'écriture ici : seul `coverage:report` enregistre
 * un rapport daté.
 */
class CoverageController extends Controller
{
    public function __invoke(): View
    {
        $report = CoverageReport::fromFile()->current();

        return view('admin.coverage', [
            'report' => $report,
        ]);
    }
}
