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

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Simplysmart\Admiro\Database\LikePattern;
use Simplysmart\Admiro\Models\AuditEvent;

/**
 * Dziennik zdarzeń dla paneli: strona wpisów od najnowszych z filtrami (strefa, zdarzenie, zakres dat),
 * dziennik jednej organizacji i lista nazw zdarzeń do filtra.
 */
final class AuditLog
{
    /**
     * Strona dziennika od najnowszych z filtrami; `$search` szuka w nazwie zdarzenia, strefie, strefie autora, IP
     * i kontekście, a `$searchEvents` dokłada zdarzenia znalezione po czytelnej nazwie (np. „Logowanie”).
     *
     * @param list<string> $searchEvents
     *
     * @return LengthAwarePaginator<int, AuditEvent>
     */
    public function page(?string $zone, ?string $event, ?Carbon $from, ?Carbon $to, int $perPage, ?string $search = null, array $searchEvents = []): LengthAwarePaginator
    {
        $query = AuditEvent::query();
        $this->search($query, $search, $searchEvents);

        if ($zone !== null && $zone !== '') {
            $query->where('zone', $zone);
        }

        if ($event !== null && $event !== '') {
            $query->where('event', $event);
        }

        if ($from !== null) {
            $query->where('occurred_at', '>=', $from->copy()->startOfDay());
        }

        if ($to !== null) {
            $query->where('occurred_at', '<=', $to->copy()->endOfDay());
        }

        $query->orderByDesc('id');

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Ostatnie zdarzenia konta w strefie (od najnowszych): jego własne (`account_id`, np. logowania, PIN, urządzenia)
     * i wykonane przez nie (`actor_zone`, `actor_id`, np. zmiany ról), do profilu konta; z frazą tylko pasujące
     * (jak w page(), `$searchEvents` — zdarzenia znalezione po czytelnej nazwie).
     *
     * @param list<string> $searchEvents
     *
     * @return Collection<int, AuditEvent>
     */
    public function forAccount(string $zone, int|string $accountId, int $limit, ?string $search = null, array $searchEvents = []): Collection
    {
        $id = (string) $accountId;
        $query = AuditEvent::query();
        $query->where(static function (Builder $match) use ($zone, $id): void {
            $match->where(static fn(Builder $own): Builder => $own->where('zone', $zone)->where('account_id', $id))
                ->orWhere(static fn(Builder $acted): Builder => $acted->where('actor_zone', $zone)->where('actor_id', $id));
        });
        $this->search($query, $search, $searchEvents);
        $query->orderByDesc('id');
        $query->limit($limit);

        return $query->get();
    }

    /**
     * Dziennik jednej organizacji: zdarzenia z jej organizacją (role, członkostwa, dostęp do danych) i zdarzenia
     * kont jej członków w strefie (logowania, PIN, urządzenia), od najnowszych; opcjonalnie tylko jedno zdarzenie.
     *
     * @param list<int|string> $accountIds Konta członków organizacji w strefie.
     *
     * @return LengthAwarePaginator<int, AuditEvent>
     */
    public function forOrganization(int $organizationId, string $zone, array $accountIds, int $perPage, ?string $event = null): LengthAwarePaginator
    {
        $query = $this->organizationQuery($organizationId, $zone, $accountIds);

        if ($event !== null && $event !== '') {
            $query->where('event', $event);
        }

        $query->orderByDesc('id');

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Nazwy zdarzeń w dzienniku organizacji (filtr dziennika organizacji).
     *
     * @param list<int|string> $accountIds Konta członków organizacji w strefie.
     *
     * @return list<string>
     */
    public function eventsForOrganization(int $organizationId, string $zone, array $accountIds): array
    {
        $query = $this->organizationQuery($organizationId, $zone, $accountIds);
        $query->distinct();
        $query->orderBy('event');

        return array_values(array_filter($query->pluck('event')->all(), is_string(...)));
    }

    /**
     * @param list<int|string> $accountIds
     *
     * @return Builder<AuditEvent>
     */
    private function organizationQuery(int $organizationId, string $zone, array $accountIds): Builder
    {
        $ids = array_map(strval(...), $accountIds);
        $query = AuditEvent::query();
        $query->where(static function ($scope) use ($organizationId, $zone, $ids): void {
            $scope->where('organization_id', $organizationId)
                ->orWhere(static fn($members) => $members->where('zone', $zone)->whereIn('account_id', $ids));
        });

        return $query;
    }

    /**
     * @return list<string>
     */
    public function events(): array
    {
        $query = AuditEvent::query();
        $query->distinct();
        $query->orderBy('event');

        return array_values(array_filter($query->pluck('event')->all(), is_string(...)));
    }

    /**
     * Fraza w nazwie zdarzenia, strefach, IP i kontekście albo zdarzenie z listy `$searchEvents` (znalezione po
     * czytelnej nazwie, View\AuditEventLabel::matching()); pusta fraza niczego nie zawęża.
     *
     * @param Builder<AuditEvent> $query
     * @param list<string> $searchEvents
     */
    private function search(Builder $query, ?string $search, array $searchEvents): void
    {
        $needle = $search === null ? null : LikePattern::contains($search);

        if ($needle === null) {
            return;
        }

        $query->where(static function (Builder $match) use ($needle, $searchEvents): void {
            foreach (['event', 'zone', 'actor_zone', 'ip', 'context'] as $column) {
                $match->orWhereRaw('LOWER(' . $column . ') LIKE ?', [$needle]);
            }

            if ($searchEvents !== []) {
                $match->orWhereIn('event', $searchEvents);
            }
        });
    }
}
