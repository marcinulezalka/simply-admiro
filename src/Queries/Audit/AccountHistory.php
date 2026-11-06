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

namespace Simplysmart\Admiro\Queries\Audit;

use Illuminate\Database\Eloquent\Collection;
use Simplysmart\Admiro\Models\AuditEvent;
use Simplysmart\Admiro\View\AuditEventLabel;

/**
 * Historia bezpieczeństwa jednego konta strefy dla jego właściciela (strona „Bezpieczeństwo”): ostatnie logowania,
 * błędne PIN-y, blokady, wylogowania i zmiany dostępu z dziennika `audit_events`, od najnowszych. Bez adresów IP
 * i działań administratorów w panelach.
 */
final class AccountHistory
{
    /**
     * Zdarzenia dziennika pokazywane właścicielowi (nazwy z Audit\AuditEntries).
     *
     * @var list<string>
     */
    public const array EVENTS = [
        'sign-in',
        'pin rejected',
        'account locked',
        'sign-out',
        'access revoked',
        'pin changed',
        'recovery email set',
        'recovery email removed',
        'trusted device registered',
        'trusted devices revoked',
    ];

    public const int LIMIT = 15;

    /**
     * Ostatnie zdarzenia konta; z frazą tylko te, których nazwa w dzienniku albo czytelna nazwa (AuditEventLabel) ją
     * zawiera (wyszukiwarka w nagłówku strony bezpieczeństwa).
     *
     * @return Collection<int, AuditEvent>
     */
    public function recent(string $zone, int|string $accountId, int $limit = self::LIMIT, ?string $search = null): Collection
    {
        $events = self::EVENTS;

        if ($search !== null && trim($search) !== '') {
            $fragment = mb_strtolower(trim($search));
            $events = array_values(array_unique([
                ...AuditEventLabel::matching(self::EVENTS, $search),
                ...array_filter(self::EVENTS, static fn(string $event): bool => str_contains($event, $fragment)),
            ]));
        }

        $query = AuditEvent::query();
        $query->where('zone', $zone);
        $query->where('account_id', (string) $accountId);
        $query->whereIn('event', $events);
        $query->orderByDesc('id');
        $query->limit($limit);

        return $query->get();
    }

    /**
     * Etykieta zdarzenia dla właściciela konta (View\AuditEventLabel, `audit.events.*`).
     */
    public static function label(AuditEvent $event): string
    {
        return AuditEventLabel::of($event->event);
    }

    /**
     * Szczegół zdarzenia bez danych wrażliwych: nazwa zaufanego urządzenia albo liczba odwołanych urządzeń.
     */
    public static function detail(AuditEvent $event): string
    {
        $context = $event->context ?? [];

        return match ($event->event) {
            'trusted device registered' => is_string($context['device'] ?? null) ? $context['device'] : '',
            'trusted devices revoked' => text('account.history.devices_count', ['count' => is_int($context['count'] ?? null) ? $context['count'] : 0]),
            default => '',
        };
    }
}
