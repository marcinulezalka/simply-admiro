<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/admiro.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Admiro\Tools\PrivatePackages;

use JsonException;
use stdClass;

/**
 * Wzorce katalogów lokalnych paczek projektu: adresy repozytoriów Composera typu `path` z `composer.json` (np.
 * `../packages/*\/*` — paczki obok projektu, w `/var/www/packages`). Projekt bez takich repozytoriów (albo bez
 * czytelnego `composer.json`) ma domyślny układ DEFAULT — paczki w `packages/` projektu. Jedno źródło dla manifestu
 * wdrożeniowego (DeployManifest) i sprawdzania repozytoriów przed wdrożeniem (Deploy\RepositoryCheck).
 */
final class PathRepositories
{
    /** Domyślny wzorzec katalogów paczek (względem katalogu projektu). */
    public const string DEFAULT = 'packages/*/*';

    /** Typ repozytorium Composera z katalogiem lokalnym. */
    public const string TYPE = 'path';

    private const string MANIFEST = 'composer.json';

    /**
     * Wzorce z `repositories` manifestu (tylko typ `path` z adresem tekstowym).
     *
     * @return list<string>
     */
    public static function fromManifest(stdClass $manifest): array
    {
        $patterns = [];

        foreach (is_array($manifest->repositories ?? null) ? $manifest->repositories : [] as $repository) {
            if ($repository instanceof stdClass && ($repository->type ?? null) === self::TYPE && is_string($repository->url ?? null)) {
                $patterns[] = $repository->url;
            }
        }

        return $patterns;
    }

    /**
     * Wzorce projektu z jego `composer.json`; bez repozytoriów `path` — [DEFAULT].
     *
     * @return list<string>
     */
    public static function of(string $root): array
    {
        $contents = is_file($root . '/' . self::MANIFEST) ? file_get_contents($root . '/' . self::MANIFEST) : false;

        try {
            $manifest = is_string($contents) ? json_decode($contents, false, 512, JSON_THROW_ON_ERROR) : null;
        } catch (JsonException) {
            $manifest = null;
        }

        $patterns = $manifest instanceof stdClass ? self::fromManifest($manifest) : [];

        return $patterns === [] ? [self::DEFAULT] : $patterns;
    }
}
