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

namespace Simplysmart\Admiro\Panel\Http\Controllers;

use Simplysmart\Admiro\Models\Dictionaries\Currency;
use Simplysmart\Admiro\Queries\Dictionaries\LocalizationChoices;
use Simplysmart\Admiro\Queries\Dictionaries\ExchangeRatesOn;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Simplysmart\Admiro\Enums\TaxRateType;
use Simplysmart\Admiro\Queries\Dictionaries\DefaultEntries;
use Simplysmart\Admiro\Translation\TranslationImport;
use Simplysmart\Admiro\Translation\TranslationTemplate;
use Simplysmart\Admiro\Auth\AccountKey;
use Simplysmart\Admiro\Models\ZoneAccount;
use Simplysmart\Admiro\Queries\Accounts\ZoneAccounts;
use Simplysmart\Admiro\Queries\Permissions\ZoneRoleNames;
use Simplysmart\Admiro\Localization\LocaleRouting;
use Simplysmart\Admiro\Localization\LocalizationSettings;
use Simplysmart\Admiro\Localization\LocalizationSettingsRejected;
use Simplysmart\Admiro\Localization\Dictionary;
use Simplysmart\Admiro\Models\Dictionaries\Country;
use Simplysmart\Admiro\Models\Dictionaries\Language;
use Simplysmart\Admiro\Models\Organization;
use Simplysmart\Admiro\Organizations\OrganizationBadges;
use Simplysmart\Admiro\Organizations\OrganizationTree;
use Simplysmart\Admiro\Panel\Enums\OnboardingStep;
use Simplysmart\Admiro\Panel\Enums\RatePeriod;
use Simplysmart\Admiro\Panel\Enums\Permission;
use Simplysmart\Admiro\Panel\Http\AdminAudit;
use Simplysmart\Admiro\Panel\Http\AdminContext;
use Simplysmart\Admiro\Panel\Http\AuditLogPage;
use Simplysmart\Admiro\Panel\Http\AdmiroNavigation;
use Simplysmart\Admiro\Panel\Onboarding\DictionarySteps;
use Simplysmart\Admiro\Panel\Onboarding\RateChart;
use Simplysmart\Admiro\Panel\Onboarding\InstallationGuide;
use Simplysmart\Admiro\Panel\Onboarding\OnboardingProgress;
use Simplysmart\Admiro\Panel\Onboarding\WizardPage;
use Simplysmart\Admiro\Panel\Onboarding\RegionalSettingsSummary;
use Simplysmart\Admiro\Panel\Search\AdmiroSearch;
use Simplysmart\Admiro\Queries\Dictionaries\DictionaryList;
use Simplysmart\Admiro\Queries\Dictionaries\DictionarySearch;
use Simplysmart\Admiro\Queries\Organizations\OrganizationAssignments;
use Simplysmart\Admiro\Queries\Organizations\OrganizationList;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Kreator onboardingu (nagłówek „Onboarding”, kroki z OnboardingStep, które administrator może wykonać): wejście
 * pokazuje przegląd kroków z postępem (karty niezrobionych kroków); krok „Języki” to lista języków z przełącznikami (włączone osobno nad
 * listą — domyślny zawsze pierwszy, z ustawieniami regionalnymi RegionalSettingsSummary —, filtr `q` jak w globalnej wyszukiwarce — także po krajach) zatwierdzana przyciskiem; krok „Organizacje” na tym
 * samym wzorze: aktywne organizacje nad wyszukiwarką (`q`: nazwa, nazwa skrócona, NIP; także wyłączone) z menu „+”
 * zakładania organizacji, przełączniki zapisują się od razu, a krok zamyka założenie organizacji; pozostałe kroki opisują
 * zadanie i prowadzą do jego strony panelu. Krok spoza uprawnień albo nieznany to 404.
 */
final readonly class OnboardingController
{
    /**
     * Najwięcej administratorów w panelu zadania „Profile i uprawnienia” (pełna lista na stronie administratorów).
     */
    private const int ADMINISTRATORS = 100;

    /**
     * Widok obszaru roboczego teczki (języki, kraje, waluty) z wyłączonymi wpisami (`view=hidden`; domyślnie aktywne).
     */
    public const string HIDDEN_LANGUAGES = 'hidden';

    /**
     * Klucz sesji z teczką do otwarcia po powrocie do zadania „Języki” (bez kotwicy w adresie, więc strona się nie
     * przewija) i wartość dla teczki „Tłumaczenia”.
     */
    public const string FOLDER = 'onboarding_folder';

    public const string TRANSLATIONS_FOLDER = 'translations';

    /**
     * Wartość FOLDER dla zakładki „Kursy walut i synchronizacja” zadania „Waluty” (powrót po pobraniu kursów z NBP).
     */
    public const string RATES_FOLDER = 'rates';

    /** Widok zakładki „Kursy walut i synchronizacja” (`rates_view`): wykres (domyślnie) albo dane w tabeli. */
    public const string RATES_VIEW = 'rates_view';

    public const string RATES_VIEW_CHART = 'chart';

    public const string RATES_VIEW_DATA = 'data';

    /**
     * Wartość FOLDER dla zakładki „Pobierz święta” zadania „Kalendarz i święta” (powrót po pobraniu świąt).
     */
    public const string HOLIDAYS_FOLDER = 'holidays-sync';

    /** Wartość FOLDER dla zakładki „Nowy dzień wolny” zadania „Kalendarz i święta” (powrót po dodaniu dnia wolnego). */
    public const string HOLIDAY_ADD_FOLDER = 'holiday-add';

    /**
     * Wartości FOLDER dla zakładek „Kursy walut” (lista z filtrem waluty i okresu, usuwanie kursów ręcznych) i „Nowy
     * kurs” zadania „Waluty”.
     */
    public const string RATES_LIST_FOLDER = 'rates-list';

    public const string RATE_ADD_FOLDER = 'rate-add';

    /** Kursy na stronie listy w zakładce „Kursy walut”. */
    private const int RATES_PER_PAGE = 50;

    /**
     * Wartości FOLDER dla zakładek „Stawki VAT” i „Nowa stawka” zadania „Stawki podatkowe” (powrót po zakończeniu
     * albo dodaniu stawki).
     */
    public const string TAX_RATES_FOLDER = 'tax-rates';

    public const string TAX_ADD_FOLDER = 'tax-add';

    /**
     * Układy obszaru roboczego „Język interfejsu” (`layout`): lista paneli albo siatka; domyślnie aktywne języki jako
     * lista, niedostępne jako siatka.
     */
    private const array LAYOUTS = ['list', 'grid'];

    public function __construct(
        private AdminContext $context,
        private OnboardingProgress $progress,
        private Redirector $redirect,
        private WizardPage $wizard,
    ) {}

    public function index(): View
    {
        return view('admiro::panel.onboarding.index', ['onboarding' => $this->progress->checklist($this->wizard->steps())]);
    }

    public function show(Request $request, string $step, DictionaryList $dictionaries, DictionarySearch $search, InstallationGuide $guide, OrganizationList $organizations, OrganizationAssignments $assignments, OrganizationBadges $badges, AdmiroNavigation $navigation, RegionalSettingsSummary $regional, LocaleRouting $routing, ZoneAccounts $accounts, ZoneRoleNames $roleNames, DictionarySteps $dictionarySteps, TranslationTemplate $template, DefaultEntries $defaults, RateChart $rateChart, AuditLogPage $auditPage, ExchangeRatesOn $exchangeRates, LocalizationChoices $choices): View
    {
        $current = $this->wizard->step($step);

        if (array_key_exists($current->value, OnboardingStep::OWN_ROUTES)) {
            throw new NotFoundHttpException();
        }

        $audit = $current === OnboardingStep::Audit ? $auditPage->data($request) : [];
        $data = [...$this->wizard->data($current, $navigation), ...$audit];

        if ($current === OnboardingStep::Installation) {
            $data['installationGuide'] = $guide->stages();
        }

        if ($current === OnboardingStep::Languages) {
            $term = $request->string('q')->trim()->toString();
            /** @var Collection<int, Language> $all */
            $all = $dictionaries->entries(Dictionary::Languages);
            $defaultFirst = static fn(Language $language): array => [$language->is_default === true ? 0 : 1, $language->translatedName()];
            $enabled = $all->filter(static fn(Language $language): bool => $language->is_active === true)->sortBy($defaultFirst)->values();
            $configured = $this->progress->isMarked(OnboardingProgress::REGIONAL_MILESTONE);
            $regionals = [];
            $source = $defaults->language()->code ?? config()->string('app.locale');
            ['view' => $languageView, 'layout' => $languageLayout, 'chosen' => $languageLayoutChosen] = $this->workspace($request, true);

            foreach ($enabled as $language) {
                $regionals[$language->code] = $language->is_default === true && $configured ? $regional->summary() : $regional->forLanguage($language);
            }

            $data += [
                'term' => $term,
                'all' => $all,
                'enabled' => $enabled,
                'hidden' => $all->filter(static fn(Language $language): bool => $language->is_active !== true)->sortBy(static fn(Language $language): string => $language->translatedName())->values(),
                'languageView' => $languageView,
                'languageLayout' => $languageLayout,
                'languageLayoutChosen' => $languageLayoutChosen,
                'languages' => $term === '' ? new Collection() : $search->languages($term)->sortBy($defaultFirst)->values(),
                'canManage' => $this->context->can(Permission::SettingsManage),
                'regionals' => $regionals,
                'regionalConfigured' => $configured,
                'defaultCandidates' => $routing->enabled(),
                'sourceLanguage' => $source,
                'keywords' => $enabled->mapWithKeys(static fn(Language $language): array => [$language->code => $template->counts($language->code, $source)])->all(),
            ];
        }

        if (in_array($current, DictionarySteps::STEPS, true)) {
            ['view' => $view, 'layout' => $layout, 'chosen' => $chosen] = $this->workspace($request, in_array($current, DictionarySteps::SWITCHABLE, true));
            $data += $dictionarySteps->data($current, $request->string('q')->trim()->toString()) + [
                'canManage' => $this->context->can(Permission::SettingsManage),
                'dictionaryView' => $view,
                'dictionaryLayout' => $layout,
                'dictionaryLayoutChosen' => $chosen,
            ];

            if ($current === OnboardingStep::Taxes) {
                ['country' => $taxCountry, 'rates' => $taxRates] = $dictionarySteps->taxes($request->string('tax_country')->toString());
                $data += [
                    'taxCountry' => $taxCountry,
                    'taxRates' => $taxRates,
                    'taxTypes' => TaxRateType::cases(),
                    'taxChosen' => $request->filled('tax_country'),
                ];
            }

            if ($current === OnboardingStep::Calendar) {
                ['country' => $calendarCountry, 'year' => $calendarYear, 'holidays' => $calendarHolidays] = $dictionarySteps->calendar($request->string('holidays_country')->toString(), $request->string('holidays_year')->toString());
                $data += [
                    'calendarCountry' => $calendarCountry,
                    'calendarYear' => $calendarYear,
                    'calendarHolidays' => $calendarHolidays,
                    'calendarChosen' => $request->filled('holidays_country') || $request->filled('holidays_year'),
                ];
            }

            if ($current === OnboardingStep::Currencies) {
                $rateCode = $request->string('currency')->toString();
                $rateCurrency = $rateCode === '' ? null : $choices->currency($rateCode);
                $rateFrom = $this->date($request->string('from')->toString());
                $rateTo = $this->date($request->string('to')->toString());
                $data += [
                    'rateList' => $exchangeRates->page($rateCurrency, $rateFrom, $rateTo, self::RATES_PER_PAGE),
                    'rateCurrencies' => $choices->currencies()->reject(static fn(Currency $entry): bool => $entry->alpha_code_3 === ExchangeRatesOn::BASE_CURRENCY),
                    'rateCurrency' => $rateCurrency,
                    'rateFrom' => $rateFrom?->toDateString() ?? '',
                    'rateTo' => $rateTo?->toDateString() ?? '',
                    'rateListChosen' => $request->hasAny(['currency', 'from', 'to', 'page']),
                    'rateChart' => $rateChart->build(RatePeriod::fromQuery($request->string('period')->toString())),
                    'ratePeriodChosen' => $request->filled('period') || $request->filled(self::RATES_VIEW),
                    'rateView' => $request->query(self::RATES_VIEW) === self::RATES_VIEW_DATA ? self::RATES_VIEW_DATA : self::RATES_VIEW_CHART,
                ];
            }
        }

        if ($current === OnboardingStep::Units) {
            ['country' => $unitsCountry, 'units' => $units] = $dictionarySteps->units($request->string('units_country')->toString());
            $data += ['term' => '', 'unitsCountry' => $unitsCountry, 'units' => $units, 'enabledCountries' => $dictionaries->entries(Dictionary::Countries)->filter(static fn(mixed $entry): bool => $entry instanceof Country && $entry->is_active === true)->values()];
        }

        if ($current === OnboardingStep::Administrators) {
            $term = $request->string('q')->trim()->toString();
            $zone = $this->context->zone();
            $administrators = array_values(array_filter($accounts->page($zone, null, self::ADMINISTRATORS)->items(), static fn(mixed $account): bool => $account instanceof ZoneAccount));
            $found = $term === '' ? [] : array_values(array_filter($accounts->search($zone, $term, AdmiroSearch::PAGE), static fn(mixed $account): bool => $account instanceof ZoneAccount));
            $available = $roleNames->available($zone);
            $rolesOf = [];

            foreach ([...$administrators, ...$found] as $account) {
                $rolesOf[AccountKey::of($account)] ??= $roleNames->of($account, Organization::OPERATOR_ID);
            }

            $counts = $roleNames->permissionCounts($zone);
            $profiles = [];

            foreach ($available as $role) {
                $profiles[] = [
                    'role' => $role,
                    'permissions' => $counts[$role] ?? 0,
                    'members' => count(array_filter($administrators, static fn(ZoneAccount $account): bool => in_array($role, $rolesOf[AccountKey::of($account)] ?? [], true))),
                ];
            }

            $data += [
                'term' => $term,
                'administrators' => $administrators,
                'found' => $found,
                'rolesOf' => $rolesOf,
                'availableRoles' => $available,
                'profiles' => $profiles,
                'self' => $this->context->admin(),
                'canManage' => $this->context->can(Permission::UsersManage),
            ];
        }

        if ($current === OnboardingStep::Organizations) {
            $term = $request->string('q')->trim()->toString();
            $all = $organizations->all();
            $ids = array_values($all->map(static fn(Organization $organization): int => $organization->id)->all());
            $data += [
                'term' => $term,
                'all' => $all,
                'activeCount' => $all->filter(static fn(Organization $organization): bool => $organization->is_active === true)->count(),
                'tree' => OrganizationTree::of($all),
                'assignments' => $assignments->of($ids),
                'badges' => $badges->of($ids),
                'canAssignOwners' => $this->context->can(Permission::OwnersAssign),
                'canViewZones' => $this->context->can(Permission::ZonesView),
                'organizations' => $term === '' ? new Collection() : $organizations->search($term, AdmiroSearch::PAGE),
                'canManage' => $this->context->can(Permission::OrganizationsManage),
                'organizationActions' => $navigation->organizationActions(),
            ];
        }

        return view('admiro::panel.onboarding.show', $data);
    }

    /**
     * „Zapisz jako domyślne” w zadaniu „Języki”: język (`language`, jeden z APP_LOCALES) staje się domyślnym językiem
     * aplikacji i interfejsu, a kraj i waluta — proponowanymi dla niego (RegionalSettingsSummary::forLanguage());
     * zapis jak w ustawieniach (LocalizationSettings, dziennik `settings updated` zamyka zadanie „Ustawienia
     * regionalne”), a zadanie „Języki” jest potwierdzone. Bez kraju lub waluty w propozycji albo przy odmowie — błąd.
     */
    public function saveRegional(Request $request, RegionalSettingsSummary $regional, LocalizationSettings $settings, LocaleRouting $routing, AdminAudit $audit): RedirectResponse
    {
        $validated = $request->validate(['language' => ['required', 'string', Rule::in($routing->enabled())]]);
        $language = Language::query()->where(Language::CODE, $validated['language'])->first() ?? throw new NotFoundHttpException();
        ['country' => $country, 'currency' => $currency] = $regional->forLanguage($language);
        $back = $this->redirect->route($this->context->zone()->routeName('settings.show'), ['step' => OnboardingStep::Languages->value]);

        if ($country === null || $currency === null) {
            return $back->withErrors(['regional' => text('admiro::dashboard.onboarding_regional_unknown')]);
        }

        $interface = Language::query()->where('is_interface', true)->pluck(Language::CODE)->all();
        $interface = array_values(array_intersect([...array_filter($interface, is_string(...)), $language->code], $routing->enabled()));

        try {
            $settings->update($country, $language, $currency, $interface);
        } catch (LocalizationSettingsRejected) {
            return $back->withErrors(['regional' => text('admiro::dashboard.onboarding_regional_unknown')]);
        }

        $audit->record('settings updated', context: ['country' => $country->alpha_code_2, 'language' => $language->code, 'currency' => $currency->alpha_code_3]);
        $audit->record(OnboardingStep::CONFIRMED_ACTION, context: ['step' => OnboardingStep::Languages->value]);

        return $back->with('status', text('admiro::dashboard.onboarding_regional_saved'));
    }

    /**
     * Szablon tłumaczeń włączonego języka jako plik JSON (Translation\TranslationTemplate): teksty Core i paczek w języku
     * domyślnym aplikacji z istniejącymi tłumaczeniami na ten język; pobranie trafia do dziennika.
     */
    public function translations(string $code, TranslationTemplate $template, DefaultEntries $defaults, AdminAudit $audit): Response
    {
        $language = Language::query()->where(Language::CODE, $code)->where('is_active', true)->first() ?? throw new NotFoundHttpException();
        $source = $defaults->language()->code ?? config()->string('app.locale');
        $audit->record('translation template downloaded', context: ['language' => $language->code]);

        return $this->json($template->for($language->code, $source), 'translations-' . $language->code . '.json');
    }

    /**
     * Szablon do uzupełnienia (teczka „Tłumaczenia”): teksty Core i paczek w języku domyślnym z pustymi tłumaczeniami
     * i pustym kodem języka (TranslationTemplate::blank()); po uzupełnieniu wraca przez import.
     */
    public function translationsTemplate(TranslationTemplate $template, DefaultEntries $defaults, AdminAudit $audit): Response
    {
        $source = $defaults->language()->code ?? config()->string('app.locale');
        $audit->record('translation template downloaded', context: ['language' => '']);

        return $this->json($template->blank($source), 'translations-template.json');
    }

    /**
     * Eksport (ikona przy „+” w zadaniu „Języki”): jeden plik JSON z szablonami tłumaczeń wszystkich włączonych języków
     * (`languages`: lista dokumentów w formacie pojedynczego szablonu), który import przyjmuje bez zmian.
     */
    public function exportTranslations(TranslationTemplate $template, DefaultEntries $defaults, AdminAudit $audit): Response
    {
        $source = $defaults->language()->code ?? config()->string('app.locale');
        $languages = Language::query()->where('is_active', true)->orderBy(Language::CODE)->pluck(Language::CODE)->all();
        $audit->record('translations exported', context: ['languages' => count($languages)]);

        return $this->json([
            'source' => $source,
            'languages' => array_map(static fn(string $code): array => $template->for($code, $source), array_values(array_filter($languages, is_string(...)))),
        ], 'translations.json');
    }

    /**
     * Import plików tłumaczeń JSON z sekcji „Tłumaczenia” zadania „Języki” (format szablonu, Translation\TranslationImport,
     * albo eksport wszystkich języków z listą `languages`): każdy dokument wskazuje włączony język (`language`), a jego niepuste tłumaczenia trafiają do nadpisań aplikacji
     * `lang/vendor/`; import trafia do dziennika. Plik bez poprawnego JSON-u albo z nieznanym językiem — błąd, bez zapisu.
     * Powrót do zadania bez kotwicy, z teczką „Tłumaczenia” wybraną przez sesję (FOLDER).
     */
    public function importTranslations(Request $request, TranslationImport $import, DefaultEntries $defaults, AdminAudit $audit): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'max:' . TranslationImport::MAX_FILES],
            'files.*' => ['required', 'file', 'extensions:json', 'max:' . TranslationImport::MAX_KILOBYTES],
        ]);
        $source = $defaults->language()->code ?? config()->string('app.locale');
        $back = $this->redirect->route($this->context->zone()->routeName('settings.show'), ['step' => OnboardingStep::Languages->value])->with(self::FOLDER, self::TRANSLATIONS_FOLDER);
        $documents = [];

        $files = $request->file('files');

        foreach (is_array($files) ? $files : [] as $file) {
            $decoded = json_decode((string) file_get_contents($file->getRealPath()), true);
            $parts = is_array($decoded) && is_array($decoded['languages'] ?? null) ? $decoded['languages'] : [$decoded];

            foreach ($parts as $document) {
                $language = is_array($document) && is_string($document['language'] ?? null)
                    ? Language::query()->where(Language::CODE, $document['language'])->where('is_active', true)->first()
                    : null;

                if ($language === null || ! is_array($document['texts'] ?? null)) {
                    return $back->withErrors(['translations' => text('admiro::dashboard.onboarding_translations_invalid', ['file' => $file->getClientOriginalName()])]);
                }

                $documents[] = ['language' => $language->code, 'texts' => $document['texts']];
            }
        }

        $count = 0;

        foreach ($documents as $document) {
            $imported = $import->import($document['language'], $source, $document['texts']);
            $audit->record('translations imported', context: ['language' => $document['language'], 'texts' => $imported]);
            $count += $imported;
        }

        return $back->with('status', text('admiro::dashboard.onboarding_translations_imported', ['count' => local_number($count)]));
    }

    public function confirm(string $step, AdminAudit $audit): RedirectResponse
    {
        $steps = $this->wizard->steps();
        $current = $this->wizard->step($step);

        if ($current !== OnboardingStep::Languages || ! $this->context->can($current->permission())) {
            throw new NotFoundHttpException();
        }

        $audit->record(OnboardingStep::CONFIRMED_ACTION, context: ['step' => $current->value]);
        $next = $current->next($steps);
        $zone = $this->context->zone();
        $target = $next === null
            ? $this->redirect->route($zone->routeName('dashboard'))
            : $this->redirect->route($zone->routeName('settings.show'), ['step' => $next->value]);

        return $target->with('status', text('admiro::dashboard.onboarding_confirmed', ['name' => text('admiro::dashboard.onboarding_' . $current->value . '_title')]));
    }

    private function date(string $value): ?CarbonImmutable
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1 ? CarbonImmutable::parse($value)->startOfDay() : null;
    }

    /**
     * Plik JSON tłumaczeń do pobrania (czytelny: wcięcia, znaki Unicode i ukośniki bez ucieczki).
     *
     * @param array<string, mixed> $data
     */
    private function json(array $data, string $filename): JsonResponse
    {
        return new JsonResponse($data, 200, ['Content-Disposition' => 'attachment; filename="' . $filename . '"'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Widok i układ obszaru roboczego teczki z adresu (`view`, `layout`): widok wyłączonych wpisów tylko tam, gdzie wpisy
     * się włącza ($switchable); bez wybranego układu aktywne wpisy są listą, a wyłączone siatką.
     *
     * @return array{view: string, layout: string, chosen: bool}
     */
    private function workspace(Request $request, bool $switchable): array
    {
        $view = $switchable && $request->string('view')->toString() === self::HIDDEN_LANGUAGES ? self::HIDDEN_LANGUAGES : 'active';
        $layout = $request->string('layout')->toString();
        $chosen = in_array($layout, self::LAYOUTS, true);

        return ['view' => $view, 'layout' => $chosen ? $layout : ($view === self::HIDDEN_LANGUAGES ? 'grid' : 'list'), 'chosen' => $chosen];
    }
}
