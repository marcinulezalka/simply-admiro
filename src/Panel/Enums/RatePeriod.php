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

namespace Simplysmart\Admiro\Panel\Enums;

use Carbon\CarbonImmutable;

/**
 * Okres wykresu kursów walut (filtr `period` w zakładce „Kursy walut i synchronizacja” zadania „Waluty”), liczony wstecz
 * od ostatniego dnia publikacji kursów. Dzień porównuje ostatnią publikację z poprzednią (NBP publikuje raz dziennie),
 * dlatego jego początek podaje Panel\Onboarding\RateChart. Teksty: `admiro::dashboard.onboarding_rates_period_<value>`.
 */
enum RatePeriod: string
{
    case Day = 'day';
    case Week = 'week';
    case Month = 'month';
    case Year = 'year';

    /**
     * Okres z adresu; nieznany albo pusty — tydzień.
     */
    public static function fromQuery(string $value): self
    {
        return self::tryFrom($value) ?? self::Week;
    }

    /**
     * Pierwszy dzień okresu kończącego się `$end` (dla dnia — null: początek to poprzednia publikacja).
     */
    public function start(CarbonImmutable $end): ?CarbonImmutable
    {
        return match ($this) {
            self::Day => null,
            self::Week => $end->subWeek(),
            self::Month => $end->subMonth(),
            self::Year => $end->subYear(),
        };
    }

    public function label(): string
    {
        return text('admiro::dashboard.onboarding_rates_period_' . $this->value);
    }
}
