<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class AwstatsReader
{
    private string $dir;
    private string $domain;

    public function __construct()
    {
        $this->dir = rtrim((string) config('services.awstats.dir'), '/');
        $this->domain = (string) config('services.awstats.domain');
    }

    public function available(): bool
    {
        return $this->dir !== '' && is_dir($this->dir) && is_readable($this->dir);
    }

    /** Données d'un mois, ou null si le fichier n'existe pas. */
    public function month(Carbon $date): ?array
    {
        $file = sprintf('%s/awstats%s.%s.txt', $this->dir, $date->format('mY'), $this->domain);

        if (! is_readable($file)) {
            return null;
        }

        return Cache::remember('awstats:' . md5($file) . ':' . filemtime($file), 3600,
            fn () => $this->parse($file));
    }

    private function parse(string $file): array
    {
        $out = ['visits' => 0, 'unique' => 0, 'pages' => 0, 'hits' => 0,
                'days' => [], 'urls' => [], 'updated' => null];
        $section = null;

        $h = fopen($file, 'r');
        while (($line = fgets($h)) !== false) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') {
                continue;
            }
            if (str_starts_with($line, 'BEGIN_')) {
                $section = strtok(substr($line, 6), ' ');
                continue;
            }
            if (str_starts_with($line, 'END_')) {
                $section = null;
                continue;
            }

            $p = preg_split('/\s+/', $line);

            switch ($section) {
                case 'GENERAL':
                    if ($p[0] === 'TotalVisits') $out['visits'] = (int) $p[1];
                    if ($p[0] === 'TotalUnique') $out['unique'] = (int) $p[1];
                    if ($p[0] === 'LastUpdate') {
                        $out['updated'] = Carbon::createFromFormat('YmdHis', substr($p[1], 0, 14));
                    }
                    break;
                case 'DAY': // date pages hits bande-passante visites
                    $out['days'][$p[0]] = ['pages' => (int) $p[1], 'hits' => (int) $p[2], 'visits' => (int) ($p[4] ?? 0)];
                    $out['pages'] += (int) $p[1];
                    $out['hits'] += (int) $p[2];
                    break;
                case 'SIDER': // url pages bande-passante entrées sorties
                    $out['urls'][$p[0]] = (int) $p[1];
                    break;
            }
        }
        fclose($h);

        return $out;
    }
}
