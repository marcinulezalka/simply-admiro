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

namespace Simplysmart\Admiro\View;

use Simplysmart\Admiro\Database\LikePattern;
use Simplysmart\Admiro\Zones\ZoneDefinition;

/**
 * Czytelna nazwa zdarzenia dziennika (`audit.events.<zdarzenie>`, spacje i myślniki jako `_`): najpierw teksty paczki
 * strefy (jej własne zdarzenia), potem Core; bez tekstu — nazwa zdarzenia z dziennika.
 */
final class AuditEventLabel
{
    public static function of(string $event, ?ZoneDefinition $zone = null): string
    {
        $key = 'audit.events.' . str_replace([' ', '-'], '_', $event);
        $namespaced = $zone?->textKey($key) ?? $key;
        $label = text($namespaced);

        return $label === $namespaced ? $event : $label;
    }

    /**
     * Zdarzenia, których czytelna nazwa zawiera frazę (wyszukiwanie dziennika także po nazwie, np. „Logowanie”);
     * pusta fraza — żadne.
     *
     * @param list<string> $events
     *
     * @return list<string>
     */
    public static function matching(array $events, ?string $term, ?ZoneDefinition $zone = null): array
    {
        $needle = $term === null ? null : LikePattern::contains($term);

        if ($needle === null) {
            return [];
        }

        $fragment = trim($needle, '%');

        return array_values(array_filter($events, static fn(string $event): bool => str_contains(mb_strtolower(self::of($event, $zone)), $fragment)));
    }
}
