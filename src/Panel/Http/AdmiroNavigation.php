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

use Illuminate\Http\Request;
use Simplysmart\Admiro\Panel\Enums\OnboardingStep;
use Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController;
use Simplysmart\Admiro\Panel\Http\Controllers\OrganizationController;
use Simplysmart\Admiro\Queries\Dictionaries\DefaultEntries;
use Simplysmart\Admiro\Panel\Enums\Permission;
use Simplysmart\Admiro\Panel\Enums\SearchScope;
use Simplysmart\Admiro\Contracts\CurrentRole;
use Simplysmart\Admiro\Contracts\ZoneNavigation;
use Simplysmart\Admiro\Contracts\ZoneNotifications;
use Simplysmart\Admiro\Contracts\ZoneRegistry;
use Simplysmart\Admiro\Contracts\ZoneShortcuts;
use Simplysmart\Admiro\Contracts\ZoneSitemap;
use Simplysmart\Admiro\Enums\LegalDocumentType;
use Simplysmart\Admiro\Models\AuditEvent;
use Simplysmart\Admiro\Models\Organization;
use Simplysmart\Admiro\Queries\Audit\AuditLog;
use Simplysmart\Admiro\Queries\Permissions\ZoneRoleNames;
use Simplysmart\Admiro\View\Navigation\NavigationGroup;
use Simplysmart\Admiro\View\Navigation\NavigationItem;
use Simplysmart\Admiro\View\Navigation\SearchBox;
use Simplysmart\Admiro\View\Navigation\SearchScope as SearchScopeOption;
use Simplysmart\Admiro\View\AuditEventLabel;
use Simplysmart\Admiro\View\Notifications\NotificationItem;
use Simplysmart\Admiro\View\Notifications\NotificationPanel;

/**
 * Menu strefy administratorów w layoucie aplikacji: w menu bocznym pulpit i kreator onboardingu, w mapie strony
 * (ZoneSitemap, stopka layoutu Workspace) także grupy stref i kont, organizacji i systemu (dziennik zdarzeń) oraz
 * ustawień; w ustawieniach grupy aplikacji (ustawienia, polityka cookies, polityka prywatności, RODO) i słowników (słowniki, kursy walut, dni wolne)
 * — każda pozycja tylko z uprawnieniem administratora (puste grupy znikają); pod pulpitem kreator „Onboarding”
 * (`settings.manage`); druga linia pod nazwą konta: role administratora w organizacji operatora. Globalna
 * wyszukiwarka na trasę `search` z podpowiedziami (`search.suggest`), zakresami SearchScope dozwolonymi
 * administratorowi (zaznaczone z `in[]` żądania, bez nich wszystkie; z ikonami) i akcjami dodawania pod „+”
 * (organizacja, właściciel strefy, kurs waluty, dzień wolny, polityka cookies — każda z uprawnieniem). Panel
 * powiadomień (ZoneNotifications): z `audit.view` zakładka dziennika z ostatnimi wpisami (AUDIT_ITEMS) i odnośnikiem do
 * dziennika. Skróty w stopce (ZoneShortcuts): dashboard, ulubione i pulpit roboczy.
 */
final readonly class AdmiroNavigation implements ZoneNavigation, ZoneSitemap, ZoneShortcuts, ZoneNotifications
{
    /** Wzorzec trasy pozycji, która nigdy nie jest bieżąca (akcje „+” prowadzące do widoku zadania). */
    private const string NEVER_CURRENT = 'never-current';

    /** Liczba ostatnich wpisów dziennika w panelu powiadomień. */
    public const int AUDIT_ITEMS = 5;

    public function __construct(
        private AdminContext $context,
        private Request $request,
        private ZoneRoleNames $roles,
        private AuditLog $audit,
        private ZoneRegistry $zones,
        private DefaultEntries $defaults,
        private CurrentRole $role,
        private AuditLogPage $auditPage,
    ) {}

    /**
     * Menu boczne: pulpit i kreator onboardingu; pozostałe strony są na razie w mapie strony (sitemap()) i trafiają
     * do menu stopniowo.
     */
    public function groups(): array
    {
        return $this->nonEmpty([$this->startGroup()]);
    }

    /**
     * Mapa strony w stopce layoutu (i strony panelu w globalnej wyszukiwarce): grupa „System” bez dashboardu i bez
     * odnośnika do samej mapy, strefy i konta, organizacje oraz grupy ustawień. Strony konta (profil, bezpieczeństwo,
     * personalizacja) są w menu konta, nie w mapie.
     */
    public function sitemap(): array
    {
        return $this->nonEmpty([
            $this->startGroup(inSitemap: true),
            new NavigationGroup(text('admiro::navigation.groups.zones'), $this->items(
                $this->itemIf(Permission::ZonesView, 'zones.index', 'admiro::admin.zones_title', 'zones', 'zones.*'),
                $this->itemIf(Permission::OwnersAssign, 'owners.create', 'admiro::admin.owner_title', 'user-plus', 'owners.*'),
                $this->itemIf(Permission::UsersManage, 'settings.show', 'admiro::admin.administrators_title', 'shield-check', 'administrators.*', ['step' => OnboardingStep::Administrators->value]),
            )),
            new NavigationGroup(text('admiro::navigation.groups.organizations'), $this->items(
                $this->itemIf(Permission::OrganizationsView, 'organizations.index', 'admiro::admin.organizations_title', 'building', 'organizations.*'),
            )),
            ...$this->settings(),
        ]);
    }

    /**
     * Obszar ustawień: przegląd zadań (`settings.index`, pierwsza pozycja — adres ustawień w menu konta i kalendarzu)
     * i zadania ustawień w dwóch grupach — aplikacja (języki, dokumenty prawne, aktualizacje słowników) oraz słowniki
     * i kalendarz; każde zadanie tylko z uprawnieniem do oglądania (OnboardingStep::viewPermission()).
     */
    public function settings(): array
    {
        return $this->nonEmpty([
            new NavigationGroup(text('admiro::navigation.groups.application'), $this->items(
                $this->itemIf(Permission::SettingsView, 'settings.index', 'admiro::navigation.system_settings', 'settings', 'settings.index'),
                ...array_map($this->stepItem(...), [OnboardingStep::Languages, OnboardingStep::Legal, OnboardingStep::DictionaryUpdates]),
            )),
            new NavigationGroup(text('admiro::navigation.groups.dictionaries'), $this->items(
                ...array_map($this->stepItem(...), [OnboardingStep::Countries, OnboardingStep::Currencies, OnboardingStep::Calendar, OnboardingStep::Taxes, OnboardingStep::Units, OnboardingStep::UnitTypes]),
            )),
        ]);
    }

    public function search(): SearchBox
    {
        $zone = $this->context->zone();
        $requested = $this->request->has('in') ? $this->request->input('in') : null;
        $scopes = array_map(
            static fn(SearchScope $scope): SearchScopeOption => new SearchScopeOption($scope->value, $scope->label(), ! is_array($requested) || in_array($scope->value, $requested, true), $scope->icon()),
            SearchScope::available($this->context),
        );

        return new SearchBox(
            route($zone->routeName('search')),
            text('admiro::search.placeholder'),
            value: $this->request->string('q')->toString(),
            scopes: $scopes,
            suggestUrl: route($zone->routeName('search.suggest')),
            actions: [...$this->organizationActions(), ...$this->items(
                $this->tabItem(OnboardingStep::Currencies, 'admiro::search.actions.exchange_rate', 'credit-card', OnboardingController::RATE_ADD_FOLDER),
                $this->tabItem(OnboardingStep::Calendar, 'admiro::search.actions.holiday', 'calendar', OnboardingController::HOLIDAY_ADD_FOLDER),
                $this->itemIf(Permission::SettingsManage, 'legal-documents.index', 'admiro::search.actions.cookie_policy', LegalDocumentType::Cookies->icon(), 'legal-documents.index', ['document' => LegalDocumentType::Cookies->value]),
            )],
        );
    }

    /**
     * Akcje „+” zakładające organizację: nowa organizacja i właściciel strefy w organizacji, tylko z uprawnieniami
     * (globalna wyszukiwarka i krok „Organizacje” kreatora onboardingu).
     *
     * @return list<NavigationItem>
     */
    public function organizationActions(): array
    {
        return $this->items(
            $this->itemIf(Permission::OrganizationsManage, 'organizations.create', 'admiro::search.actions.organization', 'building', 'organizations.create'),
            $this->itemIf(Permission::OrganizationsManage, 'organizations.create', 'admiro::search.actions.sub_organization', 'grid', 'organizations.create', ['kind' => OrganizationController::KIND_UNIT]),
            $this->itemIf(Permission::OwnersAssign, 'owners.create', 'admiro::search.actions.owner', 'user-plus', 'owners.create'),
        );
    }

    /**
     * Menu „+” wyszukiwarki zadania kreatora onboardingu: akcje dodawania dopasowane do zadania (tylko dozwolone).
     *
     * @return list<NavigationItem>
     */
    public function wizardActions(OnboardingStep $step): array
    {
        $country = $this->defaults->country()?->alpha_code_2;

        return match ($step) {
            OnboardingStep::Organizations => $this->organizationActions(),
            OnboardingStep::Languages => $this->items(
                $this->itemIf(Permission::SettingsManage, 'settings.show', 'admiro::search.actions.language', 'languages', self::NEVER_CURRENT, ['step' => OnboardingStep::Languages->value, 'view' => OnboardingController::HIDDEN_LANGUAGES]),
            ),
            OnboardingStep::Countries => $this->items(
                $this->itemIf(Permission::SettingsManage, 'settings.show', 'admiro::search.actions.country', 'flag', self::NEVER_CURRENT, ['step' => OnboardingStep::Countries->value, 'view' => OnboardingController::HIDDEN_LANGUAGES]),
                $this->itemIf(Permission::SettingsManage, 'settings.show', 'admiro::search.actions.regional', 'locale', self::NEVER_CURRENT, ['step' => OnboardingStep::Languages->value]),
            ),
            OnboardingStep::Currencies => $this->items(
                $this->tabItem(OnboardingStep::Currencies, 'admiro::search.actions.exchange_rate', 'credit-card', OnboardingController::RATE_ADD_FOLDER),
                $this->itemIf(Permission::SettingsManage, 'settings.show', 'admiro::search.actions.currency', 'dictionaries', self::NEVER_CURRENT, ['step' => OnboardingStep::Currencies->value, 'view' => OnboardingController::HIDDEN_LANGUAGES]),
            ),
            OnboardingStep::Calendar => $this->items(
                $this->tabItem(OnboardingStep::Calendar, 'admiro::search.actions.holiday', 'calendar', OnboardingController::HOLIDAY_ADD_FOLDER),
            ),
            OnboardingStep::Taxes => $country === null ? [] : $this->items(
                $this->tabItem(OnboardingStep::Taxes, 'admiro::search.actions.tax_rate', 'invoice', OnboardingController::TAX_ADD_FOLDER, ['tax_country' => $country]),
            ),
            OnboardingStep::Audit => $this->context->can(Permission::AuditView) ? $this->auditPage->periods($this->context->zone()->routeName('settings.show'), ['step' => OnboardingStep::Audit->value], ['from' => $this->request->string('from')->toString() ?: null, 'to' => $this->request->string('to')->toString() ?: null]) : [],
            OnboardingStep::Administrators => $this->items(
                $this->itemIf(Permission::OwnersAssign, 'owners.create', 'admiro::search.actions.owner', 'user-plus', 'owners.create'),
            ),
            default => [],
        };
    }

    public function notifications(): NotificationPanel
    {
        if (! $this->context->can(Permission::AuditView)) {
            return new NotificationPanel([]);
        }

        $url = route($this->context->zone()->routeName('audit.index'));
        $entries = $this->audit->page(null, null, null, null, self::AUDIT_ITEMS)->items();

        return new NotificationPanel([], auditItems: array_values(array_map(fn(AuditEvent $entry): NotificationItem => new NotificationItem(
            AuditEventLabel::of($entry->event, $entry->zone !== null && $this->zones->has($entry->zone) ? $this->zones->get($entry->zone) : null),
            local_date($entry->occurred_at) . ' ' . $entry->occurred_at->format('H:i'),
            $entry->zone,
            $url,
            icon: 'history',
        ), $entries)), auditUrl: $url);
    }

    /**
     * Skróty w stopce Workspace: dashboard (dom), ulubione (serce) i pulpit roboczy — dla każdego administratora.
     *
     * @return list<NavigationItem>
     */
    public function shortcuts(): array
    {
        return [
            $this->item('dashboard', 'admiro::navigation.status', 'home'),
            $this->item('favorites', 'admiro::navigation.favorites', 'heart'),
            $this->item('board', 'admiro::navigation.board', 'board'),
        ];
    }

    public function subtitle(): ?string
    {
        $active = $this->role->of($this->context->admin(), Organization::OPERATOR_ID);
        $roles = array_map($this->context->zone()->roleLabel(...), $active !== null ? [$active] : $this->roles->of($this->context->admin(), Organization::OPERATOR_ID));

        return $roles === [] ? null : implode(' · ', $roles);
    }

    /**
     * Grupa „System”: status aplikacji (pulpit), ulubione, pulpit roboczy, wiki (słownik pojęć) i dziennik zdarzeń
     * (ustawienia — przegląd zadań i zadania — są w settings()). W liście
     * stron (inSitemap) bez pulpitu.
     */
    private function startGroup(bool $inSitemap = false): NavigationGroup
    {
        return new NavigationGroup(text('admiro::navigation.groups.system'), $this->items(
            $inSitemap ? null : $this->item('dashboard', 'admiro::navigation.status', 'home'),
            $this->item('favorites', 'admiro::navigation.favorites', 'heart'),
            $this->item('board', 'admiro::navigation.board', 'board'),
            $this->item('wiki', 'admiro::navigation.wiki', 'help-circle'),
            $this->itemIf(Permission::AuditView, 'audit.index', 'admiro::admin.audit_title', 'history', 'audit.*'),
        ));
    }

    /**
     * Grupy z pozycjami (grupy bez pozycji, do których administrator nie ma uprawnień, znikają).
     *
     * @param list<NavigationGroup> $groups
     *
     * @return list<NavigationGroup>
     */
    private function nonEmpty(array $groups): array
    {
        return array_values(array_filter($groups, static fn(NavigationGroup $group): bool => $group->items !== []));
    }

    /**
     * @return list<NavigationItem>
     */
    private function items(?NavigationItem ...$items): array
    {
        return array_values(array_filter($items));
    }

    /**
     * Zadanie obszaru ustawień (OnboardingStep::wizardRoute()) z uprawnieniem do oglądania; bieżące na jego stronie (dla
     * zadań kreatora — przy tym samym parametrze kroku).
     */
    private function stepItem(OnboardingStep $step): ?NavigationItem
    {
        if (! $this->context->can($step->viewPermission())) {
            return null;
        }

        $zone = $this->context->zone();
        [$route, $parameters] = $step->wizardRoute();
        $current = $route === 'settings.show'
            ? $this->request->routeIs($zone->routeName($route)) && $this->request->route('step') === $step->value
            : $this->request->routeIs($zone->routeName($route));

        return new NavigationItem(text('admiro::dashboard.onboarding_' . $step->value . '_title'), route($zone->routeName($route), $parameters), $step->icon(), $current);
    }

    /**
     * Akcja otwierająca zakładkę zadania kreatora (kotwica `#ss-folder-<folder>`, js/tabs.js), tylko z uprawnieniem
     * do zmian w zadaniu.
     *
     * @param array<string, string> $parameters
     */
    private function tabItem(OnboardingStep $step, string $label, string $icon, string $folder, array $parameters = []): ?NavigationItem
    {
        if (! $this->context->can($step->permission())) {
            return null;
        }

        return new NavigationItem(text($label), route($this->context->zone()->routeName('settings.show'), ['step' => $step->value, ...$parameters]) . '#ss-folder-' . $folder, $icon);
    }

    /**
     * @param array<string, string> $parameters
     */
    private function itemIf(Permission $permission, string $route, string $label, string $icon, string $active, array $parameters = []): ?NavigationItem
    {
        return $this->context->can($permission) ? $this->item($route, $label, $icon, $active, $parameters) : null;
    }

    /**
     * @param array<string, string> $parameters
     */
    private function item(string $route, string $label, string $icon, ?string $active = null, array $parameters = []): NavigationItem
    {
        $zone = $this->context->zone();

        return new NavigationItem(text($label), route($zone->routeName($route), $parameters), $icon, $this->request->routeIs($zone->routeName($active ?? $route)));
    }
}
