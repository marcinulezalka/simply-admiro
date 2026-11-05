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
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\App;
use IntlTimeZone;
use Locale;
use Simplysmart\Admiro\Queries\Dictionaries\DefaultEntries;
use Simplysmart\Admiro\Localization\Dictionary;
use Simplysmart\Admiro\Models\Dictionaries\Country;
use Simplysmart\Admiro\Models\Dictionaries\Currency;
use Simplysmart\Admiro\Models\Dictionaries\ExchangeRate;
use Simplysmart\Admiro\Models\Dictionaries\Holiday;
use Simplysmart\Admiro\Models\Dictionaries\MeasureUnit;
use Simplysmart\Admiro\Models\Dictionaries\TaxRate;
use Simplysmart\Admiro\Panel\Enums\OnboardingStep;
use Simplysmart\Admiro\Queries\Dictionaries\DictionaryList;
use Simplysmart\Admiro\Queries\Dictionaries\DictionarySearch;
use Simplysmart\Admiro\Queries\Dictionaries\ExchangeRatesOn;
use Simplysmart\Admiro\Queries\Dictionaries\HolidaysIn;
use Simplysmart\Admiro\Queries\Dictionaries\MeasureUnits;
use Simplysmart\Admiro\Queries\Dictionaries\TaxRatesInForce;

/**
 * Dane zadań słownikowych kreatora onboardingu — „Kraje”, „Waluty”, „Kalendarz i święta”, „Stawki podatkowe” — na wzór
 * zadania „Języki”: wszystkie i włączone wpisy (domyślny pierwszy), wyniki wyszukiwania (`q`) i fakty wiersza: kraj —
 * kontynent, region UN M49 (nazwa z intl), ludność, UE i Schengen, czas lokalny (strefy z ICU), dni wolne w bieżącym
 * roku, podstawowa stawka VAT;
 * waluta — ostatni kurs NBP względem waluty domyślnej; brak kraju lub waluty domyślnej (`defaultMissing`); kalendarz — dni wolne roku
 * i najbliższy; podatki — stawki w mocy dziś.
 */
final readonly class DictionarySteps
{
    private const int SEARCH_LIMIT = 30;

    /**
     * Najwięcej ostatnich kursów w zakładce „Kursy walut i synchronizacja” (pełna lista na stronie kursów).
     */
    private const int LATEST_RATES = 20;

    /**
     * Zadania słownikowe kreatora (teczka wpisów słownika z faktami zadania).
     */
    public const array STEPS = [OnboardingStep::Countries, OnboardingStep::Currencies, OnboardingStep::Calendar, OnboardingStep::Taxes];

    /**
     * Zadania, w których wpisy się włącza i wyłącza (przełącznik w wierszu, widok wyłączonych wpisów w teczce).
     */
    public const array SWITCHABLE = [OnboardingStep::Countries, OnboardingStep::Currencies];

    public function __construct(
        private DictionaryList $dictionaries,
        private DictionarySearch $search,
        private TaxRatesInForce $taxRates,
        private HolidaysIn $holidays,
        private ExchangeRatesOn $rates,
        private DefaultEntries $defaults,
        private MeasureUnits $measureUnits,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function data(OnboardingStep $step, string $term): array
    {
        $kind = $step === OnboardingStep::Currencies ? Dictionary::Currencies : Dictionary::Countries;
        $all = $this->dictionaries->entries($kind);
        $defaultFirst = static fn(Country|Currency $entry): array => [$entry->is_default === true ? 0 : 1, $entry->translatedName()];
        $enabled = $all->filter(static fn(Country|Currency $entry): bool => $entry->is_active === true)->sortBy($defaultFirst)->values();
        $year = CarbonImmutable::now()->year;
        $found = match (true) {
            $term === '' => new Collection(),
            $kind === Dictionary::Currencies => $this->search->currencies($term, self::SEARCH_LIMIT),
            $step === OnboardingStep::Calendar => $this->search->countries($term, self::SEARCH_LIMIT)->merge($this->search->countriesByHoliday($term, $year, self::SEARCH_LIMIT))->unique('id')->values(),
            default => $this->search->countries($term, self::SEARCH_LIMIT),
        };
        $facts = [];

        foreach ([...$enabled->all(), ...$found->all()] as $entry) {
            if ($entry instanceof Currency) {
                $facts[$entry->alpha_code_3] ??= $this->currencyFacts($entry);
            } elseif ($entry instanceof Country) {
                $facts[$entry->alpha_code_2] ??= $this->countryFacts($entry, $year);
            }
        }

        $rates = $kind === Dictionary::Currencies ? $this->rates->page(null, null, null, self::LATEST_RATES) : null;

        return [
            'term' => $term,
            'dictionary' => $kind,
            'latestRates' => new Collection($rates === null ? [] : $rates->items()),
            'ratesCount' => $rates?->total() ?? 0,
            'all' => $all,
            'enabled' => $enabled,
            'hidden' => $all->filter(static fn(Country|Currency $entry): bool => $entry->is_active !== true)->sortBy(static fn(Country|Currency $entry): string => $entry->translatedName())->values(),
            'found' => $found->sortBy($defaultFirst)->values(),
            'facts' => $facts,
            'year' => $year,
            'baseCurrency' => $this->defaults->currency(),
            'defaultMissing' => ! $all->contains(static fn(Country|Currency $entry): bool => $entry->is_default === true),
        ];
    }

    /**
     * Zakładka „Kalendarz” zadania „Kalendarz i święta”: dni wolne kraju w roku. Kraj z `$code` spośród włączonych
     * (inaczej domyślny, a bez niego pierwszy włączony), rok z `$year` w zakresie 2000–2100 (inaczej bieżący).
     *
     * @return array{country: Country|null, year: int, holidays: SupportCollection<int, Holiday>}
     */
    public function calendar(string $code, string $year): array
    {
        $country = $this->activeCountry($code);
        $chosen = filter_var($year, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2000, 'max_range' => 2100]]);
        $resolved = is_int($chosen) ? $chosen : CarbonImmutable::now()->year;

        return [
            'country' => $country,
            'year' => $resolved,
            'holidays' => $country === null ? new SupportCollection() : $this->holidays->year($country, $resolved),
        ];
    }

    /**
     * Zakładki „Stawki VAT” i „Nowa stawka” zadania „Stawki podatkowe”: stawki kraju wybranego w pierwszej zakładce
     * (`$code` spośród włączonych; inaczej domyślny, a bez niego pierwszy włączony), od najnowszych.
     *
     * @return array{country: Country|null, rates: SupportCollection<int, TaxRate>}
     */
    public function taxes(string $code): array
    {
        $country = $this->activeCountry($code);

        return ['country' => $country, 'rates' => $country === null ? new SupportCollection() : $this->dictionaries->taxRates($country)];
    }

    /**
     * Zadanie „Jednostki miar”: jednostki kraju wybranego na pasku (`$code` spośród włączonych; inaczej domyślny, a bez
     * niego pierwszy włączony).
     *
     * @return array{country: Country|null, units: SupportCollection<int, MeasureUnit>}
     */
    public function units(string $code): array
    {
        $country = $this->activeCountry($code);

        return ['country' => $country, 'units' => $country === null ? new SupportCollection() : $this->measureUnits->forCountry($country)];
    }

    /**
     * Włączony kraj o kodzie `$code`; bez niego kraj domyślny, a bez domyślnego pierwszy włączony (null — brak włączonych).
     */
    private function activeCountry(string $code): ?Country
    {
        $countries = [];

        foreach ($this->dictionaries->entries(Dictionary::Countries) as $entry) {
            if ($entry instanceof Country && $entry->is_active === true) {
                $countries[] = $entry;
            }
        }

        $find = static fn(callable $match): ?Country => array_values(array_filter($countries, $match))[0] ?? null;

        return $find(static fn(Country $entry): bool => $entry->alpha_code_2 === strtoupper($code))
            ?? $find(static fn(Country $entry): bool => $entry->is_default === true)
            ?? ($countries[0] ?? null);
    }

    /**
     * Ostatni kurs waluty i kurs z poprzedniej publikacji (do trendu w wierszu: w górę, w dół, bez zmian).
     *
     * @return array{rate: ExchangeRate|null, previous: ExchangeRate|null}
     */
    private function currencyFacts(Currency $currency): array
    {
        $rate = $this->rates->lastBefore($currency, CarbonImmutable::tomorrow());

        return ['rate' => $rate, 'previous' => $rate === null ? null : $this->rates->lastBefore($currency, $rate->rate_date)];
    }

    /**
     * @return array{currency: Currency|null, region: string|null, time: array{zones: int, earliest: CarbonImmutable, latest: CarbonImmutable}|null, holidays: int, next: Holiday|null, tax: TaxRate|null, taxes: SupportCollection<int, TaxRate>}
     */
    private function countryFacts(Country $country, int $year): array
    {
        $holidays = $this->holidays->year($country, $year);
        $today = CarbonImmutable::today();
        $currency = $country->currency;

        $region = $country->region_code !== null && $country->region_code !== '' ? (string) Locale::getDisplayRegion('und-' . $country->region_code, App::getLocale()) : '';

        return [
            'currency' => $currency instanceof Currency ? $currency : null,
            'region' => $region !== '' && $region !== $country->region_code ? $region : null,
            'time' => $this->localTime($country),
            'holidays' => $holidays->count(),
            'next' => $holidays->first(static fn(Holiday $holiday): bool => $holiday->holiday_date->greaterThanOrEqualTo($today)),
            'tax' => $this->taxRates->standard($country),
            'taxes' => $this->taxRates->forCountry($country),
        ];
    }

    /**
     * Czas lokalny kraju teraz: strefy czasowe kraju z ICU (IntlTimeZone), najwcześniejszy i najpóźniejszy czas
     * spośród nich (jedna strefa — oba równe) i liczba różnych przesunięć; kraj bez stref w ICU — null.
     * Przesunięcie liczy ICU, a czas dostaje stałe przesunięcie: ICU podaje strefy pod dawnymi nazwami
     * (np. America/Buenos_Aires, Asia/Calcutta), których systemowa baza stref PHP może nie znać.
     *
     * @return array{zones: int, earliest: CarbonImmutable, latest: CarbonImmutable}|null
     */
    private function localTime(Country $country): ?array
    {
        $now = CarbonImmutable::now();
        $times = [];

        foreach (IntlTimeZone::createTimeZoneIDEnumeration(IntlTimeZone::TYPE_CANONICAL_LOCATION, $country->alpha_code_2) as $zone) {
            $timeZone = is_string($zone) ? IntlTimeZone::createTimeZone($zone) : null;
            $rawOffset = $dstOffset = null;

            if ($timeZone instanceof IntlTimeZone && $timeZone->getOffset($now->getTimestampMs(), false, $rawOffset, $dstOffset)
                && is_int($rawOffset) && is_int($dstOffset)) {
                $minutes = intdiv($rawOffset + $dstOffset, 60_000);
                $times[$minutes] = $now->utcOffset($minutes);
            }
        }

        if ($times === []) {
            return null;
        }

        ksort($times);

        return ['zones' => count($times), 'earliest' => reset($times), 'latest' => end($times)];
    }
}
