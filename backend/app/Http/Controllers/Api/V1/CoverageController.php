<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Support\CoverageReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

/**
 * Couverture publique du référentiel — `GET /api/v1/coverage`.
 *
 * Ce qui existe et ce qui manque, par domaine et par district. La liste des
 * manques porte les slugs attendus : une application peut proposer au lecteur
 * d'écrire l'article absent.
 *
 * Le rapport ne change qu'avec le contenu : une heure de cache suffit.
 */
class CoverageController extends Controller
{
    private const CACHE_KEY = 'coverage.public.v1';

    public function __invoke(): JsonResponse
    {
        $report = Cache::remember(
            self::CACHE_KEY,
            now()->addHour(),
            fn (): array => CoverageReport::fromFile()->current(),
        );

        return response()->json([
            'data' => $report,
            'meta' => [
                'cache_seconds' => 3600,
            ],
        ])->header('Cache-Control', 'public, max-age=3600');
    }
}
