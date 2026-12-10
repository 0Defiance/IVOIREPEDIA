<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SourceCheckReport;
use Illuminate\View\View;

/**
 * État du dernier contrôle des adresses de référence — lecture seule.
 *
 * Le résultat de `articles:check-sources` se lit dans le panneau, sans SSH :
 * la date du contrôle, les quatre comptes et la liste des adresses qui ne
 * répondent pas, avec l'article qui les emploie.
 */
class SourceCheckController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.sources', [
            'report' => SourceCheckReport::read(),
        ]);
    }
}
