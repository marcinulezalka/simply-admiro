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

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Simplysmart\Admiro\Models\AuditEvent;
use Simplysmart\Admiro\Panel\Enums\OnboardingStep;
use Simplysmart\Admiro\Panel\Onboarding\OnboardingProgress;
use Simplysmart\Admiro\Queries\Audit\AuditLog;
use Simplysmart\Admiro\Zones\ZoneDefinition;
use Throwable;

/**
 * Dane teczki dziennika zdarzeń (panel/audit/log) dla strony dziennika i zadania „Dziennik zdarzeń” kreatora: filtry
 * z adresu (strefa, zdarzenie, zakres dat), strona wpisów od najnowszych, nazwy zdarzeń i strefy z logowaniem do filtrów.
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
     * @return array{entries: LengthAwarePaginator<int, AuditEvent>, events: list<string>, zones: list<ZoneDefinition>, filters: array{zone: ?string, event: ?string, from: ?string, to: ?string}}
     */
    public function data(Request $request): array
    {
        $this->progress->mark(OnboardingStep::Audit->value);

        $filters = [
            'zone' => $this->string($request, 'zone'),
            'event' => $this->string($request, 'event'),
            'from' => $this->string($request, 'from'),
            'to' => $this->string($request, 'to'),
        ];

        return [
            'entries' => $this->log->page($filters['zone'], $filters['event'], $this->date($filters['from']), $this->date($filters['to']), self::PER_PAGE),
            'events' => $this->log->events(),
            'zones' => $this->managed->zones(),
            'filters' => $filters,
        ];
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
