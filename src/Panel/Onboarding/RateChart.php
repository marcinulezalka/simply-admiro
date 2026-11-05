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

namespace Simplysmart\Admiro\Panel\Onboarding;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Simplysmart\Admiro\Localization\Dictionary;
use Simplysmart\Admiro\Models\Dictionaries\Currency;
use Simplysmart\Admiro\Models\Dictionaries\ExchangeRate;
use Simplysmart\Admiro\Panel\Enums\RatePeriod;
use Simplysmart\Admiro\Queries\Dictionaries\DictionaryList;
use Simplysmart\Admiro\Queries\Dictionaries\ExchangeRatesOn;

/**
 * Wykres kursów walut zakładki „Kursy walut i synchronizacja” zadania „Waluty” (panel/onboarding/rate-chart): linie
 * aktywnych walut (bez PLN) w okresie RatePeriod do ostatniego dnia publikacji. Waluty mają różne skale (EUR ok. 4 zł,
 * JPY grosze), więc jedna oś pokazuje zmianę w procentach od pierwszego kursu waluty w okresie, nie kursy. Geometria
 * w jednostkach viewBox SVG: oś Y z „okrągłymi” podziałkami obejmującymi zero, oś X po dniach okresu z kilkoma datami.
 * Kolor waluty to jej stałe miejsce w kolejności kodów wszystkich aktywnych walut (--ss-chart-<slot>), więc nie zmienia
 * się z okresem; najwięcej SLOTS linii, reszta liczona w `hidden`.
 */
final readonly class RateChart
{
    /**
     * Miejsca palety kategorycznej (--ss-chart-1 … --ss-chart-8).
     */
    public const int SLOTS = 8;

    public const int WIDTH = 720;

    public const int HEIGHT = 260;

    /**
     * Marginesy obszaru wykresu: z lewej podpisy osi Y, z prawej etykiety końców linii, na dole daty.
     */
    private const array PLOT = ['left' => 52, 'right' => 64, 'top' => 12, 'bottom' => 28];

    private const int X_TICKS = 5;

    /**
     * Najmniejszy odstęp w pionie między etykietami końców linii (kody walut się nie nakładają).
     */
    private const int LABEL_GAP = 14;

    public function __construct(
        private DictionaryList $dictionaries,
        private ExchangeRatesOn $rates,
    ) {}

    /**
     * @return array{period: RatePeriod, from: ?CarbonImmutable, to: ?CarbonImmutable, width: int, height: int, plot: array{left: int, right: int, top: int, bottom: int}, zeroY: float, yTicks: list<array{y: float, label: string}>, xTicks: list<array{x: float, label: string}>, series: list<array{code: string, name: string, slot: int, path: string, points: list<array{x: float, y: float, title: string}>, end: array{x: float, y: float}, labelY: float, rate: string, change: float, changeLabel: string}>, rates: Collection<int, ExchangeRate>, hidden: int}
     */
    public function build(RatePeriod $period): array
    {
        $currencies = $this->currencies();
        $ids = array_keys($currencies);
        $slots = array_combine($ids, array_map(static fn(int $index): int => $index % self::SLOTS + 1, array_keys($ids)));
        $to = $ids === [] ? null : $this->rates->lastDate($ids);
        $frame = ['period' => $period, 'width' => self::WIDTH, 'height' => self::HEIGHT, 'plot' => self::PLOT];

        if ($to === null) {
            return $frame + ['from' => null, 'to' => null, 'zeroY' => 0.0, 'yTicks' => [], 'xTicks' => [], 'series' => [], 'rates' => new Collection(), 'hidden' => 0];
        }

        $from = $period->start($to) ?? $this->rates->lastDate($ids, $to) ?? $to;
        $chart = $frame + ['from' => $from, 'to' => $to];

        $rates = $this->rates->between($ids, $from, $to);

        /** @var array<int, non-empty-list<array{date: CarbonImmutable, rate: string, change: float}>> $lines */
        $lines = [];

        foreach ($rates as $rate) {
            $first = isset($lines[$rate->currency_id]) ? $lines[$rate->currency_id][0]['rate'] : $rate->rate;
            $lines[$rate->currency_id][] = ['date' => $rate->rate_date, 'rate' => $rate->rate, 'change' => ((float) $rate->rate / max((float) $first, 1e-9) - 1) * 100];
        }

        $shown = array_slice(array_values(array_filter($ids, static fn(int $id): bool => isset($lines[$id]))), 0, self::SLOTS);
        $changes = [0.0];

        foreach ($shown as $id) {
            foreach ($lines[$id] as $point) {
                $changes[] = $point['change'];
            }
        }

        [$min, $max, $step] = $this->scale(min($changes), max($changes));
        $days = max(1, (int) $from->diffInDays($to));
        $x = fn(CarbonImmutable $date): float => round(self::PLOT['left'] + $from->diffInDays($date) / $days * $this->plotWidth(), 2);
        $y = fn(float $change): float => round(self::PLOT['top'] + ($max - $change) / ($max - $min) * $this->plotHeight(), 2);
        $series = [];

        foreach ($shown as $id) {
            $currency = $currencies[$id];
            $points = [];

            foreach ($lines[$id] as $point) {
                $points[] = [
                    'x' => $x($point['date']),
                    'y' => $y($point['change']),
                    'title' => text('admiro::dashboard.onboarding_rates_point', ['code' => $currency->alpha_code_3, 'date' => local_date($point['date']), 'rate' => local_number((float) $point['rate'], 4), 'change' => $this->percent($point['change'])]),
                ];
            }

            $last = $lines[$id][count($lines[$id]) - 1];
            $end = $points[count($points) - 1];
            $series[] = [
                'code' => $currency->alpha_code_3,
                'name' => $currency->translatedName(),
                'slot' => $slots[$id],
                'path' => implode(' ', array_map(static fn(array $point, int $index): string => ($index === 0 ? 'M' : 'L') . $point['x'] . ' ' . $point['y'], $points, array_keys($points))),
                'points' => $points,
                'end' => ['x' => $end['x'], 'y' => $end['y']],
                'rate' => local_number((float) $last['rate'], 4),
                'change' => $last['change'],
                'changeLabel' => $this->percent($last['change']),
            ];
        }

        $series = $this->spreadLabels($series);
        $yTicks = [];

        for ($value = $min; $value <= $max + $step / 2; $value += $step) {
            $yTicks[] = ['y' => $y($value), 'label' => $this->percent($value, signed: false)];
        }

        return $chart + [
            'zeroY' => $y(0.0),
            'yTicks' => $yTicks,
            'xTicks' => $this->xTicks($rates, $x, $period),
            'series' => $series,
            'rates' => new Collection(array_reverse($rates->all())),
            'hidden' => count($lines) - count($shown),
        ];
    }

    /**
     * Aktywne waluty bez PLN według kodu (stała kolejność miejsc palety).
     *
     * @return array<int, Currency> Id waluty → waluta.
     */
    private function currencies(): array
    {
        $currencies = [];

        foreach ($this->dictionaries->entries(Dictionary::Currencies) as $entry) {
            if ($entry instanceof Currency && $entry->is_active === true && $entry->alpha_code_3 !== ExchangeRatesOn::BASE_CURRENCY) {
                $currencies[$entry->id] = $entry;
            }
        }

        uasort($currencies, static fn(Currency $a, Currency $b): int => $a->alpha_code_3 <=> $b->alpha_code_3);

        return $currencies;
    }

    /**
     * Zmiana w procentach do jednego miejsca po przecinku, ze znakiem (zero bez znaku).
     */
    public function percent(float $change, bool $signed = true): string
    {
        $rounded = round($change, 1);
        $sign = $signed && $rounded > 0 ? '+' : '';

        return $sign . local_number($rounded == 0.0 ? 0.0 : $rounded, 1) . '%';
    }

    /**
     * Zakres osi Y obejmujący zero, wyrównany do „okrągłego” kroku (1, 2, 2,5 albo 5 razy potęga dziesięciu, ok. 4 podziałki).
     *
     * @return array{0: float, 1: float, 2: float}
     */
    private function scale(float $min, float $max): array
    {
        $range = $max - $min > 0 ? $max - $min : 1.0;
        $raw = $range / 4;
        $magnitude = 10 ** floor(log10($raw));
        $step = $magnitude * (array_values(array_filter([1, 2, 2.5, 5, 10], static fn(float|int $nice): bool => $nice * $magnitude >= $raw))[0] ?? 10);
        $low = floor($min / $step) * $step;
        $high = ceil($max / $step) * $step;

        return [$low, $high > $low ? $high : $low + $step, $step];
    }

    /**
     * Do X_TICKS dat publikacji rozłożonych równo po okresie (pierwsza i ostatnia zawsze), w roku — miesiąc i rok.
     *
     * @param Collection<int, ExchangeRate> $rates
     * @param \Closure(CarbonImmutable): float $x
     *
     * @return list<array{x: float, label: string}>
     */
    private function xTicks(Collection $rates, \Closure $x, RatePeriod $period): array
    {
        $dates = array_values(array_unique(array_map(static fn(ExchangeRate $rate): string => $rate->rate_date->toDateString(), $rates->all())));

        if ($dates === []) {
            return [];
        }

        $count = min(self::X_TICKS, count($dates));
        $picked = $count === 1 ? [$dates[0]] : array_map(static fn(int $index): string => $dates[(int) round($index * (count($dates) - 1) / ($count - 1))], range(0, $count - 1));

        return array_map(static fn(string $date): array => [
            'x' => $x(CarbonImmutable::parse($date)),
            'label' => local_date(CarbonImmutable::parse($date), $period === RatePeriod::Year ? 'MMM YYYY' : 'D MMM'),
        ], array_values(array_unique($picked)));
    }

    /**
     * Pozycje etykiet końców linii (`labelY`): od najwyżej położonej w dół, każda co najmniej LABEL_GAP pod poprzednią,
     * a gdy ostatnia wyjdzie poza obszar wykresu — cały układ przesunięty w górę.
     *
     * @param list<array{code: string, name: string, slot: int, path: string, points: list<array{x: float, y: float, title: string}>, end: array{x: float, y: float}, rate: string, change: float, changeLabel: string}> $series
     *
     * @return list<array{code: string, name: string, slot: int, path: string, points: list<array{x: float, y: float, title: string}>, end: array{x: float, y: float}, labelY: float, rate: string, change: float, changeLabel: string}>
     */
    private function spreadLabels(array $series): array
    {
        $order = array_keys($series);
        usort($order, static fn(int $a, int $b): int => $series[$a]['end']['y'] <=> $series[$b]['end']['y']);
        $positions = [];
        $previous = null;

        foreach ($order as $index) {
            $previous = $previous === null ? $series[$index]['end']['y'] : max($series[$index]['end']['y'], $previous + self::LABEL_GAP);
            $positions[$index] = $previous;
        }

        $overflow = max(0.0, ($previous ?? 0.0) - (self::HEIGHT - self::PLOT['bottom']));

        return array_map(static fn(array $line, int $index): array => $line + ['labelY' => round($positions[$index] - $overflow, 2)], $series, array_keys($series));
    }

    private function plotWidth(): int
    {
        return self::WIDTH - self::PLOT['left'] - self::PLOT['right'];
    }

    private function plotHeight(): int
    {
        return self::HEIGHT - self::PLOT['top'] - self::PLOT['bottom'];
    }
}
