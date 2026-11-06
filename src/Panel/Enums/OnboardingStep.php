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

use Simplysmart\Admiro\Enums\LegalDocumentType;
use Simplysmart\Admiro\Panel\Http\AdminContext;

/**
 * Zadania ustawień strefy administratorów w kolejności wykonywania (pulpit i obszar ustawień: przegląd `settings.index`,
 * zadanie `settings.show`, a zadania z własnym kontrolerem — wizardRoute()). Krok jest
 * zrobiony, gdy zapisano wszystkie jego kamienie milowe (milestones(), Panel\Onboarding\OnboardingProgress) — krok
 * „Instalacja systemu i konto hero” jest zrobiony od początku, „Języki” oznacza zatwierdzenie w kreatorze, pozostałe Panel\Onboarding\RecordOnboardingProgress po akcji
 * administratora w panelu. Teksty: `admiro::dashboard.onboarding_<value>_title|lead`.
 */
enum OnboardingStep: string
{
    /** Akcja dziennika zdarzeń, którą kreator zatwierdza krok (Panel\Http\AdminAudit, RecordOnboardingProgress). */
    public const string CONFIRMED_ACTION = 'onboarding step confirmed';

    /** Kotwica sekcji przesyłania plików tłumaczeń w zadaniu „Języki” (menu „+”, powrót po imporcie). */
    public const string TRANSLATIONS_ANCHOR = 'translations-upload';

    /**
     * Kroki zamykane samym wejściem w kreator (OnboardingController::show()); dziennik zdarzeń zamyka też otwarcie jego
     * strony (Panel\Http\AuditLogPage).
     */
    public const array CLOSED_ON_OPENING = [self::Administrators, self::Taxes, self::Units, self::UnitTypes, self::Organizations, self::DictionaryUpdates];

    /**
     * Kroki wykonywane w samym kreatorze (trasa settings.show z parametrem kroku).
     */
    public const array IN_WIZARD = [self::Administrators, self::Languages, self::Countries, self::Currencies, self::Calendar, self::Taxes, self::Units, self::Audit, self::Organizations];

    case Installation = 'installation';
    /** Profile i uprawnienia: role użytkowników i ich nadawanie, zaraz po instalacji (wartość zostaje, bo pod nią zapisany jest postęp). */
    case Administrators = 'administrators';
    case Languages = 'languages';
    /** Kraje: włączone kraje (waluta, UE, dni wolne, VAT). */
    case Countries = 'countries';
    /** Waluty: włączone waluty i ich kursy NBP. */
    case Currencies = 'currencies';
    /** Kalendarz i święta: dni wolne włączonych krajów. */
    case Calendar = 'calendar';
    /** Stawki podatkowe włączonych krajów. */
    case Taxes = 'taxes';
    /** Jednostki miar włączonych krajów (słownik `locale_measure_units`), zaraz po stawkach podatkowych. */
    case Units = 'units';
    /** Typy jednostek organizacji (Models\OrganizationUnitType, UnitTypeController w kreatorze). */
    case UnitTypes = 'unit-types';
    /** Dziennik zdarzeń: w kreatorze zaraz po stawkach podatkowych (dawne miejsce „Ustawień regionalnych”). */
    case Audit = 'audit';
    case Organizations = 'organizations';
    case Owners = 'owners';
    case Legal = 'legal';
    /** Prośby stref o aktualizację słowników (DictionaryUpdateController w kreatorze). */
    case DictionaryUpdates = 'dictionary-updates';

    /** Zadania ustawień renderowane przez własny kontroler w kreatorze (WizardPage): zadanie → nazwa trasy. */
    public const array OWN_ROUTES = [
        'unit-types' => 'unit-types.index',
        'legal' => 'legal-documents.index',
        'dictionary-updates' => 'dictionary-updates.index',
    ];

    /**
     * Kroki w kolejności wykonywania, do których administrator ma uprawnienie (pulpit i kreator onboardingu).
     *
     * @return list<self>
     */
    public static function permittedFor(AdminContext $context): array
    {
        return array_values(array_filter(self::cases(), static fn(self $step): bool => $context->can($step->viewPermission())));
    }

    /**
     * Uprawnienie potrzebne do wykonania kroku (bez niego krok nie pojawia się na pulpicie).
     */
    public function permission(): Permission
    {
        return match ($this) {
            self::Installation, self::Languages, self::Countries, self::Currencies, self::Calendar, self::Taxes, self::Units, self::UnitTypes, self::Legal, self::DictionaryUpdates => Permission::SettingsManage,
            self::Organizations => Permission::OrganizationsManage,
            self::Owners => Permission::OwnersAssign,
            self::Administrators => Permission::UsersManage,
            self::Audit => Permission::AuditView,
        };
    }

    /**
     * Uprawnienie do oglądania zadania w obszarze ustawień: zadania ustawień (słowniki, kursy, święta, podatki, jednostki,
     * typy jednostek, dokumenty prawne, aktualizacje słowników) widzi też `settings.view` — tylko do odczytu; zmiany,
     * potwierdzenie i zapis postępu wymagają permission().
     */
    public function viewPermission(): Permission
    {
        return match ($this) {
            self::Languages, self::Countries, self::Currencies, self::Calendar, self::Taxes, self::Units, self::UnitTypes, self::Legal, self::DictionaryUpdates => Permission::SettingsView,
            default => $this->permission(),
        };
    }

    /**
     * Adres zadania w obszarze ustawień (lista zadań kreatora): zadania z własnym kontrolerem (OWN_ROUTES) mają swoją
     * trasę, pozostałe — settings.show z parametrem kroku.
     *
     * @return array{0: string, 1: array<string, string>}
     */
    public function wizardRoute(): array
    {
        return match ($this) {
            self::UnitTypes, self::DictionaryUpdates => [self::OWN_ROUTES[$this->value], []],
            self::Legal => [self::OWN_ROUTES[$this->value], ['document' => LegalDocumentType::Cookies->value]],
            default => ['settings.show', ['step' => $this->value]],
        };
    }

    /**
     * Krótka nazwa trasy strefy, na której wykonuje się krok (języki, kraje, waluty, kalendarz, stawki podatkowe, dziennik
     * zdarzeń i organizacje w samym kreatorze, pozostałe na swoich stronach).
     */
    public function route(): string
    {
        return match ($this) {
            self::Installation => 'dashboard',
            self::Administrators, self::Languages, self::Countries, self::Currencies, self::Calendar, self::Taxes, self::Units, self::Audit, self::Organizations => 'settings.show',
            self::UnitTypes, self::Legal, self::DictionaryUpdates => self::OWN_ROUTES[$this->value],
            self::Owners => 'owners.create',
        };
    }

    /**
     * @return array<string, string>
     */
    public function routeParameters(): array
    {
        return match (true) {
            in_array($this, self::IN_WIZARD, true) => ['step' => $this->value],
            $this === self::Legal => ['document' => LegalDocumentType::Cookies->value],
            default => [],
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Installation => 'cpu',
            self::Languages => 'languages',
            self::Countries => 'flag',
            self::Currencies => 'credit-card',
            self::Calendar => 'calendar',
            self::Taxes => 'invoice',
            self::Units => 'ruler',
            self::UnitTypes => 'sitemap',
            self::DictionaryUpdates => 'refresh',
            self::Organizations => 'building',
            self::Administrators => 'id-card',
            self::Owners => 'user-plus',
            self::Audit => 'history',
            self::Legal => 'scale',
        };
    }

    /**
     * Kamienie milowe, które razem zamykają krok; dokumenty prawne wymagają publikacji każdego dokumentu
     * z LegalDocumentType (polityka cookies, polityka prywatności, RODO). Instalacja systemu z kontem hero nie ma żadnego: robi ją wdrożenie, zanim ktokolwiek
     * wejdzie do panelu, więc krok 1 jest zrobiony od początku. Dziennik zdarzeń zamyka pierwsze otwarcie dziennika
     * (strona dziennika albo zadanie w kreatorze, Panel\Http\AuditLogPage).
     *
     * @return list<string>
     */
    public function milestones(): array
    {
        if ($this === self::Installation) {
            return [];
        }

        if ($this !== self::Legal) {
            return [$this->value];
        }

        return array_map(static fn(LegalDocumentType $type): string => self::legalMilestone($type->value), LegalDocumentType::cases());
    }

    /**
     * Krok po tym w podanej liście kroków albo null dla ostatniego.
     *
     * @param list<self> $steps
     */
    public function next(array $steps): ?self
    {
        $index = array_search($this, $steps, true);

        return $index === false ? null : ($steps[$index + 1] ?? null);
    }

    /**
     * Pojęcie słownika (Wiki\Wiki, bez prefiksu wiki-) wyjaśniane nad treścią zadania w kreatorze; null — bez wpisu.
     */
    public function wiki(): ?string
    {
        return match ($this) {
            self::Organizations => 'organizacja',
            self::Administrators => 'strefa',
            self::Owners => 'wlasciciel',
            default => null,
        };
    }

    public static function legalMilestone(string $document): string
    {
        return self::Legal->value . '.' . $document;
    }
}
