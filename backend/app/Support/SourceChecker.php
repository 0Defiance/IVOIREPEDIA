<?php

namespace App\Support;

use Closure;

/**
 * Teste un lot d'adresses en HTTP, comme un navigateur (GET, redirections
 * suivies, agent explicite).
 *
 * Deux passes, comme le contrôle manuel des séances 228 à 233 :
 *  - le lot est appelé en parallèle, pour finir en quelques minutes ;
 *  - les adresses qui répondent 429 (limitation de débit) ou qui ne répondent
 *    pas du tout sont reprises une par une, après une pause, parce que ces
 *    deux réponses disent « réessaie », pas « page morte ».
 *
 * `tests/Feature/CheckArticleSourcesTest.php` remplace le récupérateur par une
 * doublure : aucun test ne sort sur le réseau.
 */
final class SourceChecker
{
    /** Agent explicite : certains sites refusent un agent vide. */
    public const USER_AGENT = 'IVOIREPEDIA/1.0 (contrôle des sources ; https://ivoirepedia.alwaysdata.net)';

    /** Codes qui invitent à réessayer au lieu de dire que la page est morte. */
    private const RETRY_CODES = [429];

    private const TIMEOUT = 40;

    /** @var (Closure(string): array{status: int|null, error: string|null})|null */
    private ?Closure $fetcher;

    /**
     * @param  (Closure(string): array{status: int|null, error: string|null})|null  $fetcher
     */
    public function __construct(?Closure $fetcher = null)
    {
        $this->fetcher = $fetcher;
    }

    /**
     * @param  array<int, string>  $urls
     * @return array<string, array{status: int|null, error: string|null}>
     */
    public function check(array $urls, int $concurrency = 8, int $pause = 2): array
    {
        $urls = array_values(array_unique(array_filter($urls, fn (string $url): bool => $url !== '')));

        if ($urls === []) {
            return [];
        }

        $results = $this->fetcher instanceof Closure
            ? $this->fetchEach($urls)
            : $this->fetchMany($urls, $concurrency);

        $again = array_keys(array_filter(
            $results,
            fn (array $result): bool => in_array($result['status'], self::RETRY_CODES, true) || $result['status'] === null,
        ));

        if ($again === []) {
            return $results;
        }

        if ($pause > 0) {
            sleep($pause);
        }

        foreach ($again as $url) {
            $results[$url] = $this->fetchOne($url);
        }

        return $results;
    }

    /**
     * @param  array<int, string>  $urls
     * @return array<string, array{status: int|null, error: string|null}>
     */
    private function fetchEach(array $urls): array
    {
        $results = [];

        foreach ($urls as $url) {
            $results[$url] = $this->fetchOne($url);
        }

        return $results;
    }

    /** @return array{status: int|null, error: string|null} */
    private function fetchOne(string $url): array
    {
        if ($this->fetcher instanceof Closure) {
            return ($this->fetcher)($url);
        }

        $handle = $this->handle($url);
        curl_exec($handle);

        $error = curl_error($handle);
        $status = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        curl_close($handle);

        return [
            'status' => $status > 0 ? (int) $status : null,
            'error' => $error !== '' ? $error : null,
        ];
    }

    /**
     * @param  array<int, string>  $urls
     * @return array<string, array{status: int|null, error: string|null}>
     */
    private function fetchMany(array $urls, int $concurrency): array
    {
        $results = [];
        $queue = $urls;
        /** @var array<int, string> $running identifiant d'objet → adresse */
        $running = [];
        $multi = curl_multi_init();
        $limit = max(1, $concurrency);

        do {
            while ($queue !== [] && count($running) < $limit) {
                $url = (string) array_shift($queue);
                $handle = $this->handle($url);
                curl_multi_add_handle($multi, $handle);
                $running[spl_object_id($handle)] = $url;
            }

            curl_multi_exec($multi, $pending);

            while (($info = curl_multi_info_read($multi)) !== false) {
                $handle = $info['handle'];
                $id = spl_object_id($handle);
                $url = $running[$id] ?? null;
                unset($running[$id]);

                if ($url !== null) {
                    $status = $info['result'] === CURLE_OK ? (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE) : 0;
                    $error = $info['result'] === CURLE_OK ? null : curl_strerror($info['result']);

                    $results[$url] = [
                        'status' => $status > 0 ? $status : null,
                        'error' => $error,
                    ];
                }

                curl_multi_remove_handle($multi, $handle);
                curl_close($handle);
            }

            if ($running !== []) {
                curl_multi_select($multi, 0.5);
            }
        } while ($queue !== [] || $running !== []);

        curl_multi_close($multi);

        return $results;
    }

    private function handle(string $url): \CurlHandle
    {
        $handle = curl_init($url);

        curl_setopt_array($handle, [
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => self::TIMEOUT,
            CURLOPT_USERAGENT => self::USER_AGENT,
            CURLOPT_ENCODING => '',
            CURLOPT_RETURNTRANSFER => true,
            // Le corps ne sert pas : on le jette, seule la réponse compte.
            CURLOPT_WRITEFUNCTION => static fn ($handle, string $data): int => strlen($data),
        ]);

        return $handle;
    }
}
