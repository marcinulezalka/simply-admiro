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

namespace Simplysmart\Admiro\Panel\Http;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Simplysmart\Admiro\Database\LikePattern;
use Simplysmart\Admiro\Models\AuditEvent;
use Simplysmart\Admiro\Panel\Enums\OnboardingStep;
use Simplysmart\Admiro\Panel\Enums\RatePeriod;
use Simplysmart\Admiro\Panel\Onboarding\OnboardingProgress;
use Simplysmart\Admiro\Queries\Audit\AuditLog;
use Simplysmart\Admiro\View\AuditEventLabel;
use Simplysmart\Admiro\View\Navigation\NavigationItem;
use Simplysmart\Admiro\Zones\ZoneDefinition;
use Throwable;

/**
 * Dane teczki dziennika zdarzeń (panel/audit/log) dla strony dziennika i zadania „Dziennik zdarzeń” kreatora: filtry
 * z adresu (fraza `q` — także czytelne nazwy zdarzeń —, strefa, zdarzenie, zakres dat), strona wpisów od najnowszych,
 * nazwy zdarzeń i strefy z logowaniem do filtrów oraz odnośniki zakresów (rok, miesiąc, tydzień, dzień do dziś).
 * Pierwsze otwarcie dziennika — w którymkolwiek z tych miejsc — zamyka krok onboardingu „Dziennik zdarzeń”.
 */
final readonly class AuditLogPage
{
    public const int PER_PAGE = 50;

    public function __construct(
        private AuditLog $log,
        private ManagedAccounts $managed,
        private OnboardingProgress $progress,
    ) {}

    /**
     * @return array{entries: LengthAwarePaginator<int, AuditEvent>, events: list<string>, zones: list<ZoneDefinition>, filters: array{q: ?string, zone: ?string, event: ?string, from: ?string, to: ?string}}
     */
    public function data(Request $request): array
    {
        $this->progress->mark(OnboardingStep::Audit->value);

        $events = $this->log->events();
        $filters = [
            'q' => $this->string($request, 'q'),
            'zone' => $this->string($request, 'zone'),
            'event' => $this->string($request, 'event'),
            'from' => $this->string($request, 'from'),
            'to' => $this->string($request, 'to'),
        ];

        return [
            'entries' => $this->log->page($filters['zone'], $filters['event'], $this->date($filters['from']), $this->date($filters['to']), self::PER_PAGE, $filters['q'], $this->eventsLabelled($events, $filters['q'])),
            'events' => $events,
            'zones' => $this->managed->zones(),
            'filters' => $filters,
        ];
    }

    /**
     * Zakresy dat do filtra (błyskawica wyszukiwarki dziennika): ostatni rok, miesiąc, tydzień i dzień do dziś, jako
     * odnośniki na trasę `$route` z parametrami `$parameters` i datami `from`, `to`; bieżący, gdy pasuje do `$filters`.
     *
     * @param array<string, string> $parameters
     * @param array{from: ?string, to: ?string} $filters
     *
     * @return list<NavigationItem>
     */
    public function periods(string $route, array $parameters, array $filters): array
    {
        $today = CarbonImmutable::today();
        $items = [];

        foreach (array_reverse(RatePeriod::cases()) as $period) {
            $from = ($period->start($today) ?? $today)->toDateString();
            $items[] = new NavigationItem($period->label(), route($route, [...$parameters, 'from' => $from, 'to' => $today->toDateString()]), 'calendar', $filters['from'] === $from && $filters['to'] === $today->toDateString());
        }

        return $items;
    }

    /**
     * Zdarzenia, których czytelna nazwa (AuditEventLabel) zawiera frazę.
     *
     * @param list<string> $events
     *
     * @return list<string>
     */
    private function eventsLabelled(array $events, ?string $term): array
    {
        $needle = $term === null ? null : LikePattern::contains($term);

        if ($needle === null) {
            return [];
        }

        $fragment = trim($needle, '%');

        return array_values(array_filter($events, static fn(string $event): bool => str_contains(mb_strtolower(AuditEventLabel::of($event)), $fragment)));
    }

    private function string(Request $request, string $key): ?string
    {
        $value = $request->query($key);

        return is_string($value) && $value !== '' ? $value : null;
    }

    private function date(?string $value): ?Carbon
    {
        if ($value === null) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value) ?: null;
        } catch (Throwable) {
            return null;
        }
    }
}
