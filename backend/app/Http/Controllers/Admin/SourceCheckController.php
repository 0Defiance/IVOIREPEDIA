<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SourceCheckFallback;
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
        $fallback = app(SourceCheckFallback::class);
        $refresh = $fallback->due();

        if ($refresh) {
            // Le contrôle sort sur le réseau : il démarre après la réponse.
            app()->terminating(fn () => $fallback->run());
        }

        return view('admin.sources', [
            'report' => SourceCheckReport::read(),
            'refresh' => $refresh,
        ]);
    }
}
