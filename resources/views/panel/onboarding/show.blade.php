{{-- Zadanie obszaru ustawień, dawny kreator onboardingu (OnboardingController::show, a zadania z własnym kontrolerem — OnboardingStep::OWN_ROUTES — przez Panel\Onboarding\WizardPage z partialem `embed`): nagłówek strony „Onboarding” z „Wstecz” nad tytułem (bez opisu), obok treści pionowa lista zadań jako karty-odnośniki (numer — dla zrobionych haczyk —, nazwa, opis tylko niezrobionych, a zrobione zamiast opisu „Zadanie N” krojem mono, i ikona; bieżące z aria-current="step"), karta bieżącego zadania: w nagłówku ikona, nazwa, bez plakietki stanu pod nią (stan jest w dropdownie ikony); ikona zadania otwiera dropdown z informacjami: numer zadania z liczbą wszystkich, stan i ostatnia aktualizacja (completedAt, mono; bez niej „Jeszcze nie ukończono”); w prawym górnym rogu wyszukiwarka zadania (organizacje) — na początku pola błyskawica z menu wszystkich szybkich akcji zadania (akcje dodawania z AdmiroNavigation::wizardActions(), w „Językach” pod linią import i eksport tłumaczeń), na końcu wyróżniony okrągły przycisk Enter zamiast lupy —, pod nagłówkiem wpis słownika zadania (OnboardingStep::wiki(), x-admiro::wiki-tip), potem treść, a w stopce od lewej, bez etykiet, przyciski z ikonami pozostałych zadań w ich kolejności (bez bieżącego; nazwa, numer i stan w podpowiedzi i dla czytników ekranu): zrobione — ikona na białym tle, niezrobione — wypełnione kolorem akcentu. Zadanie „Instalacja systemu i konto hero”: instrukcja etapami z poleceniami (Panel\Onboarding\InstallationGuide, $installationGuide: list<array{key: string, commands: list<string>}>). Zadanie „Języki”: teczki obok siebie jak zakładki (.ss-folders; w stopkach liczniki i data ostatniej aktualizacji zadania — w nagłówku wtedy sam stan —, js/tabs.js; zakładka wybrana też kotwicą #translations-upload): „Język interfejsu” i — z uprawnieniem — „Tłumaczenia” (w pasie przycisków szablon do uzupełnienia, eksport tłumaczeń domyślnych i wszystkich oraz „Prześlij tłumaczenia” pokazywany dopiero po sprawdzeniu wybranych plików; przeciąganie plików JSON na cały arkusz, js/file-drop.js; po błędzie przesyłania wybrana); każda teczka (.ss-folder) w dwóch warstwach: tylna ciemniejsza — zakładka z samym tytułem i pod nią pas __toolbar z przełącznikiem widoku Aktywne / Niedostępne (ikona i napis) — i jaśniejszy arkusz __body z treścią — .ss-tabs--slider, js/view-switch.js podmienia #ss-languages-workspace, `view=hidden` ($languageView, $hidden: wyłączone języki) pokazuje siatkę kafelków z flagą, nazwą, kodem pod nią i przyciskiem zasilania —, wiersz języka domyślnego z plakietką „Domyślny” i ustawieniami regionalnymi — kraj, waluta, podatki, święta z $regional, RegionalSettingsSummary; dopóki ustawienia regionalne nie są zapisane ($regionalConfigured — kamień milowy OnboardingProgress::REGIONAL_MILESTONE, nie zadanie), propozycja, a brakujące podatki albo święta w przerywanych ramkach z „Ustaw” —, pod nim pozostałe języki po jednym w wierszu, panel/onboarding/language-row), pole wyszukiwania języka (także po kraju) na żywo (data-ss-live-search, js/live-search.js podmienia tylko #ss-languages-results) i — po wpisaniu `q` — wyniki w panelach (domyślny język pierwszy) (flagi krajów języka, nazwa, nazwa własna i kod, przełącznik; panel z kotwicą #language-<kod>), przełączniki zapisują się od razu, bez przycisku zapisu (data-ss-autosubmit; język domyślny — domyślny i wymagany — ma zamiast przełącznika plakietkę „Domyślny”, język interfejsu zablokowany), „Zatwierdź i dalej” w stopce zamyka zadanie; w menu błyskawicy wyszukiwarki (.ss-search__quick) pod akcjami dodawania import (otwiera sekcję „Tłumaczenia” pod panelem: #translations-upload, OnboardingStep::TRANSLATIONS_ANCHOR; po błędzie przesyłania otwarta) i eksportem (settings.translations.export — szablony wszystkich włączonych języków w jednym JSON-ie) z przeciąganiem plików JSON (js/file-drop.js) do settings.translations.import. Zadanie „Organizacje”: wyszukiwarka bez etykiety w prawym górnym rogu karty z podpowiedziami (zakres katalogu) i zakładaniem organizacji w menu błyskawicy; po wpisaniu `q` nad drzewem lista wyników; w teczce (.ss-folders) „Struktura organizacyjna” — wszystkie organizacje (w stopce liczba aktywnych i wszystkich; wyłączone zostają w drzewie wyszarzone z plakietką stanu RecordStatus — wyłączenie niczego nie usuwa; domyślna organizacja operatora z plakietką „Domyślna” zamiast przełącznika) jako drzewo z cienkimi liniami i przeciąganiem (panel/onboarding/organization-row, Organizations\OrganizationTree, js/tree-dnd.js: jednostkę upuszczoną na aktywną organizację przenosi pod nią, na strefę pod drzewem — na najwyższy poziom; nazwa, nazwa skrócona i NIP, plakietki paczek — Organizations\OrganizationBadges, np. kooperacja —, strefy, właściciele jako awatary, przełącznik), wyniki `q` w panelach (#organization-<token>, nazwa prowadzi do edycji; wyłączoną organizację można przeciągnąć do drzewa aktywnych — ukryty formularz organizations.move z `activate` ją włącza i umieszcza pod celem albo na najwyższym poziomie), przełączniki zapisują się od razu; obok niebieska zakładka „Wiki” (panel/onboarding/wiki-tab, wiki-folder) zamiast alertu pod nagłówkiem; zadanie zamyka już samo wejście (OnboardingStep::CLOSED_ON_OPENING). Zadania „Kraje”, „Waluty”, „Kalendarz i święta” i „Stawki podatkowe” (Panel\Onboarding\DictionarySteps) na wzór „Języków”: wyszukiwarka w rogu (zakres słowników; w kalendarzu kraje także po nazwie święta, własna etykieta i przykład), po wpisaniu `q` wyniki nad teczką, teczka (.ss-folders) z zakładką-nagłówkiem zadania, pasem z przełącznikiem Aktywne / Niedostępne (tylko kraje i waluty, DictionarySteps::SWITCHABLE; `view=hidden` — kafelki wyłączonych wpisów z przełącznikiem) i układem lista / siatka (js/view-switch.js podmienia #ss-dictionary-workspace), arkuszem z włączonymi wpisami (domyślny pierwszy, z plakietką) i stopką z licznikami aktywnych i niedostępnych oraz datą ostatniej aktualizacji; w „Walutach” teczka „Waluty i kursy” ma obok zakładkę „Kursy walut i synchronizacja” (js/tabs.js; wybrana po pobraniu kursów — sesja FOLDER = RATES_FOLDER — albo po błędzie pobrania): na pasku z lewej przełącznik Wykres / Dane (`rates_view`, OnboardingController::RATES_VIEW; $rateView) i szybkie okresy 1 dzień, tydzień, miesiąc, rok (`period`) — oba podmieniają #ss-rates-workspace (js/view-switch.js) —; w arkuszu wykres kursów aktywnych walut albo tabela ich kursów z okresu (panel/onboarding/rate-chart, $rateChart z Panel\Onboarding\RateChart; z `period` albo `rates_view` w adresie — $ratePeriodChosen — zakładka jest wybrana), pobranie z NBP za okres w menu błyskawicy wyszukiwarki zadania (pola od / do powiązane atrybutem form z ukrytym formularzem #ss-rates-sync — exchange-rates.sync z `onboarding` i `folder`) i w stopce liczba kursów ($ratesCount, bez daty aktualizacji), wiersz panel/onboarding/dictionary-row z faktami zadania i akcjami zapisywanymi od razu (przełącznik z gałką dla krajów i walut, trend kursu waluty — strzałka w górę zielona, w dół czerwona —; dodatkowe zakładki teczki z $extraTabs — klucz, ikona, tytuł, czy wybrana; bez wybranej pierwsza —: w „Kalendarzu i świętach” „Pobierz święta <rok>” — kraj spośród włączonych i rok, holidays.sync z `onboarding` i `folder`, powrót na tę zakładkę przez FOLDER = HOLIDAYS_FOLDER albo po błędzie `holiday` — i „Kalendarz” — na pasku kraj i rok (`holidays_country`, `holidays_year`, wtedy zakładka wybrana), w arkuszu dni wolne (panel/holidays/table z usuwaniem wpisów ręcznych, $calendarCountry, $calendarYear, $calendarHolidays z DictionarySteps::calendar()), w stopce ich liczba; w „Stawkach podatkowych” „Stawki VAT: <kraj>” — kraj wybrany na pasku (`tax_country`, wtedy zakładka wybrana; jego wiersz w pierwszej zakładce wyróżniony tłem); samo otwarcie zadania zamyka je (OnboardingProgress::mark()), tabela panel/dictionaries/tax-rates-table z zakończeniem stawki (bez odnośnika do strony stawek — ta sama treść jest w zakładce), w stopce liczba stawek i obowiązujących — i „Nowa stawka” (panel/dictionaries/tax-rate-form); oba formularze wracają do kreatora z tym krajem i zakładką (TAX_RATES_FOLDER, TAX_ADD_FOLDER), a po błędzie otwiera się zakładka, której dotyczy (z kilku wybranych — ostatnia); bez kraju lub waluty domyślnej przerywane pole z odnośnikiem do zadania „Język i tłumaczenia”). Zadanie „Jednostki miar” (po stawkach podatkowych): teczka z wyborem kraju na pasku (`units_country`, spośród włączonych; domyślnie kraj domyślny) i tabelą jednostek kraju (symbol, nazwa, rodzaj, kod UN/ECE — DictionarySteps::units(), Queries\Dictionaries\MeasureUnits), w stopce ich liczba; samo wejście zamyka zadanie. Zadanie „Dziennik zdarzeń” (w miejscu dawnych „Ustawień regionalnych”): teczka panel/audit/log jak na stronie dziennika — w prawym górnym rogu zwykła wyszukiwarka zadania (fraza `q`, bez podpowiedzi, bieżące filtry jako ukryte pola) z zakresami dat w błyskawicy (AuditLogPage::periods() przez AdmiroNavigation::wizardActions()), w menu błyskawicy pod zakresami wyszukiwanie szczegółowe (daty, zdarzenie, strefa — panel/audit/filter-field), w stopce liczba wpisów; dane z Panel\Http\AuditLogPage ($entries, $events, $zones, $filters), a samo otwarcie zamyka zadanie. Zadanie „Profile i uprawnienia”: wyszukiwarka administratorów w prawym górnym rogu (zakres katalogu), po wpisaniu `q` wyniki nad panelami (panel/onboarding/administrator-row), teczki (.ss-folders, js/tabs.js) „Administratorzy” — wiersz każdego administratora z rolami jako przełącznikami z gałką ON / OFF zapisywanymi od razu (administrators.roles.toggle; własne konto tylko z plakietkami ról), w stopce liczba administratorów i tych z rolą; to zadanie zastępuje dawną listę administratorów — i „Profile uprawnień” — kafelek każdej roli strefy z liczbą uprawnień i osób, w stopce liczba profili — oraz niebieska zakładka „Wiki” z wpisem słownika zadania (panel/onboarding/wiki-tab, wiki-folder; zamiast alertu pod nagłówkiem). „Waluty” mają też zakładki „Kursy walut” (filtr waluty i okresu, stronicowanie, usuwanie kursu ręcznego; $rateList, $rateCurrencies, $rateCurrency, $rateFrom, $rateTo, $rateListChosen) i „Kurs ręczny”, a „Kalendarz i święta” — „Nowy dzień wolny” (wybrane przez FOLDER = RATES_LIST_FOLDER, RATE_ADD_FOLDER, HOLIDAY_ADD_FOLDER albo po błędzie pól). Zadania z własnym kontrolerem: treść z partialu $embed (typy jednostek, dokumenty prawne z zakładkami dokumentów, aktualizacje słowników). Pozostałe zadania: opis i przejście do strony panelu. Odnośniki zadań z OnboardingStep::wizardRoute(). $checklist: list<array{step: OnboardingStep, number: int, state: OnboardingStepState, done: bool, completedAt: ?CarbonImmutable}>; $current, ?$next: OnboardingStep; dla języków $term: string, $enabled i $languages: Collection<int, Language>, $canManage: bool; dla organizacji $term, $organizations: Collection<int, Organization> (wyniki), $all: Collection<int, Organization> (wszystkie), $activeCount: int, $tree: list<array{organization: Organization, children: list<array>}> (OrganizationTree z $all), $assignments: array<int, array{zones: list<ZoneDefinition>, owners: list<array{zone: ZoneDefinition, account: ZoneAccount}>}> (OrganizationAssignments), $badges: array<int, list<array{label: string, tone: string}>> (OrganizationBadges), $canManage, $canAssignOwners: bool, $organizationActions: list<NavigationItem>; dla zadań słownikowych $term, $dictionary: Localization\Dictionary, $all, $enabled, $hidden i $found: Collection<int, Country|Currency>, $dictionaryView, $dictionaryLayout: string, $dictionaryLayoutChosen: bool, $facts: array<string, array>, $year: int, $canManage; dla profili $term, $administrators i $found: list<ZoneAccount>, $rolesOf: array<int|string, list<string>> (Auth\AccountKey konta → role), $availableRoles, $profiles z liczbą uprawnień z ZoneRoleNames::permissionCounts(): list<string>, $profiles: list<array{role: string, permissions: int, members: int}>, $self: ZoneAccount, $canManage: bool. --}}
@php
    $zone = 'admiro.';
    $stepTitle = static fn (\Simplysmart\Admiro\Panel\Enums\OnboardingStep $step): string => text('admiro::dashboard.onboarding_' . $step->value . '_title');
    $currentItem = collect($checklist)->firstWhere('step', $current);
    $currentState = $currentItem['state'] ?? \Simplysmart\Admiro\Panel\Enums\OnboardingStepState::NotStarted;
    $currentCompletedAt = $currentItem['completedAt'] ?? null;
    $others = array_values(array_filter($checklist, static fn (array $item): bool => $item['step'] !== $current));
    $currentNumber = $currentItem['number'] ?? 0;
@endphp
<x-admiro::zone.layout :title="text('admiro::dashboard.onboarding_title')">
    <div class="ss-onboarding-wizard">
        <nav class="ss-onboarding-wizard__nav" aria-label="{{ text('admiro::dashboard.onboarding_steps') }}">
            <ol class="ss-onboarding-wizard__steps">
                @foreach ($checklist as ['step' => $step, 'number' => $number, 'state' => $state, 'done' => $done])
                    <li class="ss-onboarding-wizard__step">
                        <a class="ss-onboarding-wizard__step-link{{ $done ? ' ss-onboarding-wizard__step-link--done' : '' }}" href="{{ route($zone . $step->wizardRoute()[0], $step->wizardRoute()[1]) }}"{!! $step === $current ? ' aria-current="step"' : '' !!}>
                            <span class="ss-onboarding-wizard__marker" aria-hidden="true">
                                @if ($done)
                                    <x-admiro::icon name="check" class="ss-onboarding-wizard__marker-icon" />
                                @else
                                    {{ $number }}
                                @endif
                            </span>
                            <span class="ss-onboarding-wizard__step-text">
                                <span class="ss-onboarding-wizard__step-title">{{ $stepTitle($step) }}<span class="ss-sr-only"> ({{ $state->label() }})</span></span>
                                @if ($done)
                                    <span class="ss-onboarding-wizard__step-number">{{ text('admiro::dashboard.onboarding_step', ['number' => (string) $number]) }}</span>
                                @else
                                    <span class="ss-onboarding-wizard__step-lead">{{ text('admiro::dashboard.onboarding_' . $step->value . '_lead') }}</span>
                                @endif
                            </span>
                            <x-admiro::icon :name="$step->icon()" class="ss-icon--tile ss-onboarding-wizard__step-icon" />
                        </a>
                    </li>
                @endforeach
            </ol>
        </nav>

        <section class="ss-card ss-onboarding-wizard__panel" aria-labelledby="ss-onboarding-step-title">
            <div class="ss-onboarding-wizard__header">
                <details class="ss-search__menu ss-onboarding-wizard__info" data-ss-dropdown>
                    <summary class="ss-onboarding-wizard__info-toggle" title="{{ text('admiro::dashboard.onboarding_task_info') }}">
                        <x-admiro::icon :name="$current->icon()" class="ss-icon--tile" />
                        <span class="ss-sr-only">{{ text('admiro::dashboard.onboarding_task_info') }}</span>
                    </summary>
                    <div class="ss-search__menu-panel ss-onboarding-wizard__info-panel">
                        <p class="ss-search__menu-title">{{ $stepTitle($current) }}</p>
                        <dl class="ss-onboarding-wizard__facts">
                            <div class="ss-onboarding-wizard__fact">
                                <dt>{{ text('admiro::dashboard.onboarding_task_number') }}</dt>
                                <dd class="ss-number">{{ text('admiro::dashboard.onboarding_task_of', ['number' => local_number($currentNumber), 'total' => local_number(count($checklist))]) }}</dd>
                            </div>
                            <div class="ss-onboarding-wizard__fact">
                                <dt>{{ text('admiro::dashboard.onboarding_task_state') }}</dt>
                                <dd><span class="ss-badge ss-badge--outline ss-badge--{{ $currentState->tone() }}">{{ $currentState->label() }}</span></dd>
                            </div>
                            <div class="ss-onboarding-wizard__fact">
                                <dt>{{ text('admiro::dashboard.onboarding_last_update') }}</dt>
                                <dd>
                                    @if ($currentCompletedAt !== null)
                                        <time class="ss-onboarding-wizard__completed" datetime="{{ $currentCompletedAt->toIso8601String() }}">{{ local_date($currentCompletedAt, 'D MMM YYYY') }}</time>
                                    @else
                                        <span class="ss-muted">{{ text('admiro::dashboard.onboarding_task_not_done') }}</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </details>
                <div class="ss-onboarding-wizard__heading">
                    <h2 class="ss-onboarding-wizard__title" id="ss-onboarding-step-title">{{ $stepTitle($current) }}</h2>
                </div>
                @php
                    $taskSearch = match ($current) {
                        \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Organizations => ['id' => 'organizations', 'scope' => \Simplysmart\Admiro\Panel\Enums\SearchScope::Directory, 'actions' => $wizardActions],
                        \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Languages => ['id' => 'languages', 'scope' => \Simplysmart\Admiro\Panel\Enums\SearchScope::Languages, 'actions' => $wizardActions],
                        \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Administrators => ['id' => 'admins', 'scope' => \Simplysmart\Admiro\Panel\Enums\SearchScope::Directory, 'actions' => $wizardActions],
                        \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Calendar => ['id' => 'calendar', 'scope' => \Simplysmart\Admiro\Panel\Enums\SearchScope::Dictionaries, 'actions' => $wizardActions],
                        \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Taxes => ['id' => 'taxes', 'scope' => \Simplysmart\Admiro\Panel\Enums\SearchScope::Dictionaries, 'actions' => $wizardActions, 'placeholder' => false],
                        \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Countries => ['id' => 'countries', 'scope' => \Simplysmart\Admiro\Panel\Enums\SearchScope::Dictionaries, 'actions' => $wizardActions],
                        \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Audit => ['id' => 'audit', 'scope' => null, 'actions' => $wizardActions, 'placeholder' => false, 'quickTitle' => text('admiro::dashboard.onboarding_audit_periods'), 'params' => array_filter(['zone' => $filters['zone'], 'event' => $filters['event'], 'from' => $filters['from'], 'to' => $filters['to']])],
                        \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Currencies => ['id' => 'currencies', 'scope' => \Simplysmart\Admiro\Panel\Enums\SearchScope::Dictionaries, 'actions' => $wizardActions],
                        default => null,
                    };
                @endphp
                @php($quickTranslations = $current === \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Languages && $canManage)
                @if ($taskSearch !== null)
                    <form class="ss-search ss-onboarding-picker__search ss-onboarding-wizard__search" role="search" method="GET" action="{{ route($zone . 'settings.show', ['step' => $current->value]) }}"@if ($taskSearch['scope'] !== null) data-ss-search-suggest="{{ route($zone . 'search.suggest') }}"@endif>
                        @if ($taskSearch['scope'] !== null)
                            <input type="hidden" name="in[]" value="{{ $taskSearch['scope']->value }}">
                        @endif
                        @foreach ($taskSearch['params'] ?? [] as $paramName => $paramValue)
                            <input type="hidden" name="{{ $paramName }}" value="{{ $paramValue }}">
                        @endforeach
                        <label class="ss-sr-only" for="ss-{{ $taskSearch['id'] }}-search">{{ text('admiro::dashboard.onboarding_' . $taskSearch['id'] . '_search_label') }}</label>
                        @if ($taskSearch['actions'] !== [] || $quickTranslations)
                            <details class="ss-search__menu ss-search__actions ss-search__quick" data-ss-dropdown>
                                <summary class="ss-search__menu-toggle" title="{{ $taskSearch['quickTitle'] ?? text('admiro::dashboard.onboarding_quick_actions') }}">
                                    <x-admiro::icon name="zap" class="ss-search__menu-icon" />
                                    <span class="ss-sr-only">{{ $taskSearch['quickTitle'] ?? text('admiro::dashboard.onboarding_quick_actions') }}</span>
                                </summary>
                                <div class="ss-search__menu-panel">
                                    <p class="ss-search__menu-title">{{ $taskSearch['quickTitle'] ?? text('admiro::dashboard.onboarding_quick_actions') }}</p>
                                    @if ($taskSearch['actions'] !== [])
                                        <ul class="ss-account-menu__list">
                                            @foreach ($taskSearch['actions'] as $action)
                                                <li><a class="ss-account-menu__link" href="{{ $action->url }}"@if ($action->current) aria-current="true"@endif><x-admiro::icon :name="$action->icon" class="ss-account-menu__icon" />{{ $action->label }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                    @if ($current === \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Currencies && $canManage)
                                        <hr class="ss-search__menu-separator">
                                        <p class="ss-search__menu-title">{{ text('admiro::admin.exchange_rates_sync') }}</p>
                                        <div class="ss-audit__menu-filters">
                                            <x-admiro::input id="ss-rates-sync-from" name="sync_from" type="date" form="ss-rates-sync" :label="text('admiro::admin.exchange_rates_from')" :value="old('sync_from', now()->subDays(7)->toDateString())" required />
                                            <x-admiro::input id="ss-rates-sync-to" name="sync_to" type="date" form="ss-rates-sync" :label="text('admiro::admin.exchange_rates_to')" :value="old('sync_to', now()->toDateString())" required />
                                            <button class="ss-button ss-button--primary ss-button--sm" type="submit" form="ss-rates-sync"><x-admiro::icon name="refresh" class="ss-button__icon" />{{ text('admiro::admin.exchange_rates_sync_action') }}</button>
                                        </div>
                                    @endif
                                    @if ($current === \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Audit)
                                        <hr class="ss-search__menu-separator">
                                        <p class="ss-search__menu-title">{{ text('admiro::dashboard.onboarding_audit_details') }}</p>
                                        <div class="ss-audit__menu-filters">
                                            @foreach (['dates', 'event', 'zone'] as $auditField)
                                                <div class="ss-field">@include('admiro::panel.audit.filter-field', ['field' => $auditField, 'labelled' => true, 'idPrefix' => 'ss-audit-menu'])</div>
                                            @endforeach
                                            <button class="ss-button ss-button--primary ss-button--sm" type="submit" form="ss-audit-filters" data-ss-autosubmit-fallback><x-admiro::icon name="search" class="ss-button__icon" />{{ text_action('filter') }}</button>
                                        </div>
                                    @endif
                                    @if ($taskSearch['actions'] !== [] && $quickTranslations)
                                        <hr class="ss-search__menu-separator">
                                    @endif
                                    @if ($quickTranslations)
                                        <ul class="ss-account-menu__list">
                                            <li><a class="ss-account-menu__link" href="#{{ \Simplysmart\Admiro\Panel\Enums\OnboardingStep::TRANSLATIONS_ANCHOR }}" data-ss-dropdown-close><x-admiro::icon name="upload" class="ss-account-menu__icon" />{{ text('admiro::dashboard.onboarding_translations_import') }}</a></li>
                                            <li><a class="ss-account-menu__link" href="{{ route($zone . 'settings.translations.export') }}" download data-ss-dropdown-close><x-admiro::icon name="download" class="ss-account-menu__icon" />{{ text('admiro::dashboard.onboarding_translations_export') }}</a></li>
                                        </ul>
                                    @endif
                                </div>
                            </details>
                        @endif
                        <input class="ss-search__input" id="ss-{{ $taskSearch['id'] }}-search" name="q" type="search" value="{{ $term ?? ($filters['q'] ?? '') }}" @if ($taskSearch['placeholder'] ?? true) placeholder="{{ text('admiro::dashboard.onboarding_' . $taskSearch['id'] . '_search_placeholder') }}" @endif autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="ss-{{ $taskSearch['id'] }}-suggestions" data-ss-search>
                        <button class="ss-search__send ss-onboarding-wizard__search-submit" type="submit" title="{{ text('layout.search_submit') }}">
                            <x-admiro::icon name="corner-down-left" class="ss-search__send-icon" />
                            <span class="ss-sr-only">{{ text('layout.search_submit') }}</span>
                        </button>
                        <div class="ss-search__suggestions" id="ss-{{ $taskSearch['id'] }}-suggestions" role="listbox" aria-label="{{ text('layout.search_suggestions') }}" hidden data-ss-search-suggestions></div>
                    </form>
                @endif
            </div>

            @if ($current->wiki() !== null && ! in_array($current, [\Simplysmart\Admiro\Panel\Enums\OnboardingStep::Administrators, \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Organizations], true))
                <x-admiro::wiki-tip :term="$current->wiki()" />
            @endif

            @if ($current === \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Languages)
                @php($languageSwitch = static fn (\Simplysmart\Admiro\Models\Dictionaries\Language $language, string $prefix): array => [
                    'locked' => $language->is_default || $language->is_interface,
                    'id' => $prefix . '-' . $language->code,
                ])

                @if ($term !== '')
                    <section class="ss-onboarding-picker__list" aria-labelledby="ss-languages-all-title">
                        <h3 class="ss-card__title" id="ss-languages-all-title">{{ text('admiro::dashboard.onboarding_languages_results', ['term' => $term]) }}</h3>
                        @if ($languages->isEmpty())
                            <p class="ss-notice">{{ text('admiro::dashboard.onboarding_languages_none', ['term' => $term]) }}</p>
                        @else
                        <ul class="ss-grid ss-grid--3 ss-onboarding-picker__results">
                            @foreach ($languages as $language)
                                @php(['locked' => $locked, 'id' => $switchId] = $languageSwitch($language, 'language'))
                                <li class="ss-card ss-onboarding-picker__result" id="language-{{ $language->code }}">
                                    <span class="ss-dictionary-code__flags ss-onboarding-picker__result-flags" aria-hidden="true">
                                        @foreach (array_slice($language->flagIcons(), 0, 4) as $flag)
                                            <x-admiro::flag :icon="$flag" />
                                        @endforeach
                                        @if (count($language->flagIcons()) > 4)
                                            <span class="ss-dictionary-code__more">+{{ count($language->flagIcons()) - 4 }}</span>
                                        @endif
                                    </span>
                                    <span class="ss-onboarding-picker__chip-text">
                                        <span class="ss-onboarding-picker__name">{{ $language->translatedName() }}</span>
                                        <span class="ss-table__sub">{{ implode(' · ', array_filter([$language->native_name !== $language->translatedName() ? $language->native_name : null, $language->code])) }}</span>
                                    </span>
                                    @if ($language->is_default)
                                        <x-admiro::default-badge :label="text('admiro::dashboard.onboarding_language_default')" :title="text('admiro::dashboard.onboarding_language_locked')" />
                                    @elseif ($canManage)
                                        <form method="POST" action="{{ route($zone . 'dictionaries.toggle', ['dictionary' => 'languages', 'code' => $language->code]) }}" data-ss-autosubmit>
                                            @csrf
                                            <x-admiro::switch :id="$switchId" :label="text('admiro::dashboard.onboarding_language_switch', ['name' => $language->translatedName()])" :checked="$language->is_active" :disabled="$locked" :title="$locked ? text('admiro::dashboard.onboarding_language_locked') : null" hide-label knob />
                                        </form>
                                    @else
                                        <span class="ss-badge">{{ $language->is_active ? text('admiro::admin.state_active') : text('admiro::admin.state_inactive') }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        @endif
                    </section>
                @endif

                @php($translationErrors = ['translations', 'files', 'files.*'])
                @php($translationsOpen = $canManage && ($errors->hasAny($translationErrors) || session(\Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::FOLDER) === \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::TRANSLATIONS_FOLDER))
                @php($languagesUrl = fn (string $view, ?string $layout): string => route($zone . 'settings.show', array_filter(['step' => $current->value, 'view' => $view === 'active' ? null : $view, 'layout' => $layout === null || $layout === ($view === 'active' ? 'list' : 'grid') ? null : $layout])))
                <div class="ss-folders" data-ss-tabs>
                    <div class="ss-folders__tabs" role="tablist" aria-label="{{ text('admiro::dashboard.onboarding_languages_folders') }}" hidden data-ss-tabs-list>
                        <button class="ss-folder__tab" type="button" role="tab" id="ss-languages-enabled-title" aria-controls="ss-folder-languages" aria-selected="{{ $translationsOpen ? 'false' : 'true' }}" data-ss-tab><x-admiro::icon name="locale" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::dashboard.onboarding_languages_enabled') }}</span></button>
                        @if ($canManage)
                            <button class="ss-folder__tab" type="button" role="tab" id="ss-translations-title" aria-controls="{{ \Simplysmart\Admiro\Panel\Enums\OnboardingStep::TRANSLATIONS_ANCHOR }}" aria-selected="{{ $translationsOpen ? 'true' : 'false' }}" data-ss-tab><x-admiro::icon name="languages" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::dashboard.onboarding_translations_title') }}</span></button>
                        @endif
                    </div>

                    <section class="ss-folder" id="ss-folder-languages" role="tabpanel" aria-labelledby="ss-languages-enabled-title" data-ss-tab-panel>
                        <div class="ss-folder__back">
                            <div class="ss-folder__toolbar">
                                <nav class="ss-tabs ss-tabs--slider ss-onboarding-languages__views" id="ss-languages-views" aria-label="{{ text('admiro::dashboard.onboarding_languages_views') }}" data-ss-view-switch="ss-languages-workspace">
                                    @foreach (['active' => 'eye', 'hidden' => 'eye-off'] as $view => $icon)
                                        <a class="ss-tabs__link" href="{{ $languagesUrl($view, $languageLayoutChosen ? $languageLayout : null) }}" aria-current="{{ $languageView === $view ? 'true' : 'false' }}" data-ss-view><x-admiro::icon :name="$icon" class="ss-tabs__icon" />{{ text('admiro::dashboard.onboarding_languages_view_' . $view) }}</a>
                                    @endforeach
                                </nav>
                                <nav class="ss-tabs ss-tabs--slider ss-onboarding-languages__views ss-onboarding-languages__views--icons ss-folder__toolbar-end" id="ss-languages-layouts" aria-label="{{ text('admiro::dashboard.onboarding_languages_layouts') }}" data-ss-view-switch="ss-languages-workspace">
                                    @foreach (['list' => 'list', 'grid' => 'grid'] as $layout => $icon)
                                        <a class="ss-tabs__link" href="{{ $languagesUrl($languageView, $layout) }}" title="{{ text('admiro::dashboard.onboarding_languages_layout_' . $layout) }}" aria-current="{{ $languageLayout === $layout ? 'true' : 'false' }}" data-ss-view><x-admiro::icon :name="$icon" class="ss-tabs__icon" /><span class="ss-sr-only">{{ text('admiro::dashboard.onboarding_languages_layout_' . $layout) }}</span></a>
                                    @endforeach
                                </nav>
                            </div>
                            <div class="ss-folder__body">
                                @error('regional')
                                    <p class="ss-field__error" role="alert">{{ $message }}</p>
                                @enderror
                                <div class="ss-onboarding-languages__workspace" id="ss-languages-workspace">
                                    @if ($languageView === 'hidden')
                                        @if ($hidden->isEmpty())
                                            <p class="ss-muted">{{ text('admiro::dashboard.onboarding_languages_hidden_empty') }}</p>
                                        @else
                                            <ul @class(['ss-onboarding-languages__grid', 'ss-onboarding-languages__grid--list' => $languageLayout === 'list'])>
                                                @foreach ($hidden as $language)
                                                    <li class="ss-onboarding-languages__tile" id="hidden-language-{{ $language->code }}">
                                                        <span class="ss-onboarding-languages__tile-main">
                                                            <span class="ss-onboarding-picker__flags" aria-hidden="true">
                                                                @foreach (array_slice($language->flagIcons(), 0, 1) as $flag)
                                                                    <x-admiro::flag :icon="$flag" />
                                                                @endforeach
                                                            </span>
                                                            <span class="ss-onboarding-languages__tile-text">
                                                                <span class="ss-onboarding-picker__name">{{ $language->translatedName() }}</span>
                                                                <span class="ss-table__sub">{{ $language->code }}</span>
                                                            </span>
                                                        </span>
                                                        @if ($canManage)
                                                            <form method="POST" action="{{ route($zone . 'dictionaries.toggle', ['dictionary' => 'languages', 'code' => $language->code]) }}" data-ss-autosubmit>
                                                                @csrf
                                                                <x-admiro::switch :id="'hidden-language-' . $language->code . '-switch'" :label="text('admiro::dashboard.onboarding_language_switch', ['name' => $language->translatedName()])" :checked="false" hide-label knob />
                                                            </form>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    @elseif ($enabled->isEmpty())
                                        <p class="ss-muted">{{ text('admiro::dashboard.onboarding_languages_enabled_empty') }}</p>
                                    @else
                                        <ul @class(['ss-onboarding-languages__rows', 'ss-onboarding-languages__rows--grid' => $languageLayout === 'grid'])>
                                            @foreach ($enabled as $language)
                                                <li>@include('admiro::panel.onboarding.language-row', ['language' => $language])</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                            <footer class="ss-folder__footer">
                                <span class="ss-folder__count"><x-admiro::icon name="eye" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_languages_view_active') }} <span class="ss-badge">{{ local_number($enabled->count()) }}</span></span>
                                <span class="ss-folder__count"><x-admiro::icon name="eye-off" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_languages_view_hidden') }} <span class="ss-badge">{{ local_number($hidden->count()) }}</span></span>
                                @if ($currentCompletedAt !== null)
                                    <span class="ss-folder__count ss-folder__updated"><x-admiro::icon name="history" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_last_update') }} <time datetime="{{ $currentCompletedAt->toIso8601String() }}">{{ local_date($currentCompletedAt, 'D MMM YYYY') }}</time></span>
                                @endif
                            </footer>
                        </div>
                    </section>

                    @if ($canManage)
                        <section class="ss-folder ss-onboarding-translations" id="{{ \Simplysmart\Admiro\Panel\Enums\OnboardingStep::TRANSLATIONS_ANCHOR }}" role="tabpanel" aria-labelledby="ss-translations-title" data-ss-tab-panel>
                            <div class="ss-folder__back">
                                <div class="ss-folder__toolbar">
                                    <a class="ss-button ss-button--sm" href="{{ route($zone . 'settings.translations.template') }}" download title="{{ text('admiro::dashboard.onboarding_translations_template_hint') }}"><x-admiro::icon name="clipboard" class="ss-button__icon" />{{ text('admiro::dashboard.onboarding_translations_template') }}</a>
                                    <a class="ss-button ss-button--sm" href="{{ route($zone . 'settings.translations', ['code' => $sourceLanguage]) }}" download><x-admiro::icon name="download" class="ss-button__icon" />{{ text('admiro::dashboard.onboarding_translations_export_default') }}</a>
                                    <a class="ss-button ss-button--sm" href="{{ route($zone . 'settings.translations.export') }}" download><x-admiro::icon name="download" class="ss-button__icon" />{{ text('admiro::dashboard.onboarding_translations_export') }}</a>
                                    <button class="ss-button ss-button--primary ss-button--sm ss-onboarding-translations__submit" type="submit" form="ss-translations-form" hidden data-ss-file-drop-submit><x-admiro::icon name="upload" class="ss-button__icon" />{{ text('admiro::dashboard.onboarding_translations_submit') }}</button>
                                </div>
                                <div class="ss-folder__body">
                                    @if ($errors->hasAny($translationErrors))
                                        <p class="ss-field__error" role="alert">{{ $errors->first('translations') ?: ($errors->first('files') ?: $errors->first('files.*')) }}</p>
                                    @endif
                                    <form class="ss-onboarding-translations__form" id="ss-translations-form" method="POST" action="{{ route($zone . 'settings.translations.import') }}" enctype="multipart/form-data" data-ss-keep-scroll data-ss-file-drop data-ss-file-drop-max="{{ \Simplysmart\Admiro\Translation\TranslationImport::MAX_FILES }}" data-ss-file-drop-valid="{{ text('admiro::dashboard.onboarding_translations_checked') }}" data-ss-file-drop-invalid="{{ text('admiro::dashboard.onboarding_translations_rejected') }}">
                                        @csrf
                                        <label class="ss-onboarding-translations__drop" for="ss-translations-files" data-ss-file-drop-zone>
                                            <ul class="ss-onboarding-translations__files" aria-label="{{ text('admiro::dashboard.onboarding_translations_chosen') }}" aria-live="polite" hidden data-ss-file-drop-list></ul>
                                            <x-admiro::icon name="upload" class="ss-onboarding-translations__icon" />
                                            <span class="ss-onboarding-translations__drop-text">{{ text('admiro::dashboard.onboarding_translations_drop') }}</span>
                                            <span class="ss-table__sub">{{ text('admiro::dashboard.onboarding_translations_formats', ['count' => \Simplysmart\Admiro\Translation\TranslationImport::MAX_FILES, 'size' => local_number(\Simplysmart\Admiro\Translation\TranslationImport::MAX_KILOBYTES)]) }}</span>
                                            <input class="ss-onboarding-translations__input" id="ss-translations-files" name="files[]" type="file" accept=".json,application/json" multiple required>
                                        </label>
                                        <noscript><button class="ss-button ss-button--primary ss-button--sm" type="submit"><x-admiro::icon name="upload" class="ss-button__icon" />{{ text('admiro::dashboard.onboarding_translations_submit') }}</button></noscript>
                                    </form>
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="languages" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_translations_keywords') }} <span class="ss-badge">{{ local_number(max([0, ...array_column($keywords, 'all')])) }}</span></span>
                                    <span class="ss-folder__count"><x-admiro::icon name="flag" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_translations_languages') }} <span class="ss-badge">{{ local_number($enabled->count()) }}</span></span>
                                    @if ($currentCompletedAt !== null)
                                        <span class="ss-folder__count ss-folder__updated"><x-admiro::icon name="history" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_last_update') }} <time datetime="{{ $currentCompletedAt->toIso8601String() }}">{{ local_date($currentCompletedAt, 'D MMM YYYY') }}</time></span>
                                    @endif
                                </footer>
                            </div>
                        </section>
                    @endif
                </div>
            @elseif ($current === \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Organizations)
                @php($organizationSwitch = static fn (\Simplysmart\Admiro\Models\Organization $organization, string $prefix): array => [
                    'locked' => $organization->id === \Simplysmart\Admiro\Models\Organization::OPERATOR_ID,
                    'id' => $prefix . '-' . $organization->token,
                    'details' => implode(' · ', array_filter([$organization->short_name, $organization->nip !== null ? text('admiro::search.nip', ['nip' => $organization->nip]) : null])),
                ])

                @if ($term !== '')
                    <section class="ss-onboarding-picker__list" aria-labelledby="ss-organizations-all-title">
                        <h3 class="ss-card__title" id="ss-organizations-all-title">{{ text('admiro::dashboard.onboarding_organizations_results', ['term' => $term]) }}</h3>
                        @if ($organizations->isEmpty())
                            <p class="ss-notice">{{ text('admiro::dashboard.onboarding_organizations_none', ['term' => $term]) }}</p>
                        @else
                            <ul class="ss-grid ss-grid--3 ss-onboarding-picker__results">
                                @foreach ($organizations as $organization)
                                    @php(['locked' => $locked, 'id' => $switchId, 'details' => $details] = $organizationSwitch($organization, 'organization'))
                                    @php($draggable = $canManage && ! $locked && ! $organization->is_active && ! $organization->isDepartment())
                                    <li class="ss-card ss-onboarding-picker__result" id="organization-{{ $organization->token }}" @if ($draggable) draggable="true" data-ss-tree-item="{{ $organization->token }}" title="{{ text('admiro::dashboard.onboarding_organization_drag_hint') }}" @endif>
                                        @if ($draggable)
                                            <form method="POST" action="{{ route($zone . 'organizations.move', ['organization' => $organization->token]) }}" hidden data-ss-tree-move>
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="parent" value="">
                                                <input type="hidden" name="activate" value="1">
                                            </form>
                                        @endif
                                        <x-admiro::icon name="building" class="ss-icon--tile ss-onboarding-picker__result-flags" />
                                        <span class="ss-onboarding-picker__chip-text">
                                            @if ($canManage)
                                                <a class="ss-onboarding-picker__name" href="{{ route($zone . 'organizations.edit', ['organization' => $organization->token]) }}">{{ $organization->name }}</a>
                                            @else
                                                <span class="ss-onboarding-picker__name">{{ $organization->name }}</span>
                                            @endif
                                            @if ($details !== '')
                                                <span class="ss-table__sub">{{ $details }}</span>
                                            @endif
                                        </span>
                                        @if ($locked)
                                            <x-admiro::default-badge :label="text('admiro::dashboard.onboarding_organization_default')" :title="text('admiro::dashboard.onboarding_organization_locked')" />
                                        @elseif ($canManage)
                                            <form method="POST" action="{{ route($zone . 'organizations.toggle', ['organization' => $organization->token]) }}" data-ss-autosubmit>
                                                @csrf
                                                <x-admiro::switch :id="$switchId" :label="text('admiro::dashboard.onboarding_organization_switch', ['name' => $organization->name])" :checked="$organization->is_active" hide-label knob />
                                            </form>
                                        @else
                                            <span class="ss-badge">{{ $organization->is_active ? text('admiro::admin.state_active') : text('admiro::admin.state_inactive') }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endif

                <div class="ss-folders ss-onboarding-picker__enabled" data-ss-tabs>
                    <div class="ss-folders__tabs" role="tablist" aria-label="{{ text('admiro::dashboard.onboarding_organizations_title') }}" hidden data-ss-tabs-list>
                        <button class="ss-folder__tab" type="button" role="tab" id="ss-organizations-enabled-title" aria-controls="ss-folder-organizations" aria-selected="true" data-ss-tab><x-admiro::icon name="building" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::dashboard.onboarding_organizations_enabled') }}</span></button>
                        @if ($current->wiki() !== null)
                            @include('admiro::panel.onboarding.wiki-tab', ['id' => 'organizations'])
                        @endif
                    </div>

                    <section class="ss-folder" id="ss-folder-organizations" role="tabpanel" aria-labelledby="ss-organizations-enabled-title" data-ss-tab-panel>
                        <div class="ss-folder__back">
                            <div class="ss-folder__toolbar">
                                <span class="ss-muted">{{ text($canManage ? 'admiro::dashboard.onboarding_organizations_hint' : 'admiro::dashboard.onboarding_organizations_lead') }}</span>
                            </div>
                            <div class="ss-folder__body">
                                @if ($all->isEmpty())
                                    <p class="ss-muted">{{ text('admiro::dashboard.onboarding_organizations_enabled_empty') }}</p>
                                @else
                                    <div class="ss-onboarding-organizations__tree" data-ss-tree>
                                        <ul class="ss-onboarding-organizations">
                                            @foreach ($tree as $node)
                                                @include('admiro::panel.onboarding.organization-row', ['node' => $node])
                                            @endforeach
                                        </ul>
                                        @if ($canManage)
                                            <p class="ss-onboarding-organizations__root" data-ss-tree-root>{{ text('admiro::dashboard.onboarding_organization_root_drop') }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <footer class="ss-folder__footer">
                                <span class="ss-folder__count" title="{{ text('admiro::dashboard.onboarding_organizations_active_count', ['active' => $activeCount, 'all' => $all->count()]) }}"><x-admiro::icon name="eye" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_languages_view_active') }} <span class="ss-badge">{{ local_number($activeCount) }}</span></span>
                                <span class="ss-folder__count"><x-admiro::icon name="building" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_organizations_all') }} <span class="ss-badge">{{ local_number($all->count()) }}</span></span>
                            </footer>
                        </div>
                    </section>

                    @if ($current->wiki() !== null)
                        @include('admiro::panel.onboarding.wiki-folder', ['id' => 'organizations', 'term' => $current->wiki()])
                    @endif
                </div>
            @elseif (in_array($current, \Simplysmart\Admiro\Panel\Onboarding\DictionarySteps::STEPS, true))
                @if ($term !== '')
                    <section class="ss-onboarding-picker__list" aria-labelledby="ss-dictionary-results-title">
                        <h3 class="ss-card__title" id="ss-dictionary-results-title">{{ text('admiro::dashboard.onboarding_dictionary_results', ['term' => $term]) }}</h3>
                        @if ($found->isEmpty())
                            <p class="ss-notice">{{ text('admiro::dashboard.onboarding_dictionary_none', ['term' => $term]) }}</p>
                        @else
                            <ul class="ss-onboarding-languages__rows">
                                @foreach ($found as $entry)
                                    @include('admiro::panel.onboarding.dictionary-row', ['prefix' => 'found'])
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endif

                @php($switchable = in_array($current, \Simplysmart\Admiro\Panel\Onboarding\DictionarySteps::SWITCHABLE, true))
                @php($dictionaryUrl = fn (string $view, ?string $layout): string => route($zone . 'settings.show', array_filter(['step' => $current->value, 'view' => $view === 'active' ? null : $view, 'layout' => $layout === null || $layout === ($view === 'active' ? 'list' : 'grid') ? null : $layout])))
                @php($folderSession = session(\Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::FOLDER))
                @php($extraTabs = match ($current) {
                    \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Currencies => array_filter([
                        'rates' => ['icon' => 'chart-line', 'title' => text('admiro::dashboard.onboarding_currencies_rates_title'), 'open' => $ratePeriodChosen || $errors->has('sync_from') || $folderSession === \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::RATES_FOLDER],
                        'rates-list' => ['icon' => 'list', 'title' => text('admiro::admin.exchange_rates_title'), 'open' => $rateListChosen || $errors->has('rate_remove') || $folderSession === \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::RATES_LIST_FOLDER],
                        'rate-add' => $canManage ? ['icon' => 'plus', 'title' => text('admiro::admin.exchange_rate_add'), 'open' => $errors->hasAny(['rate', 'rate_currency', 'rate_date']) || $folderSession === \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::RATE_ADD_FOLDER] : null,
                    ]),
                    \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Calendar => array_filter([
                        'holidays-sync' => $canManage ? ['icon' => 'refresh', 'title' => text('admiro::dashboard.onboarding_calendar_sync', ['year' => $year]), 'open' => $errors->has('holiday') || $folderSession === \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::HOLIDAYS_FOLDER] : null,
                        'holidays' => ['icon' => 'calendar', 'title' => text('admiro::dashboard.onboarding_calendar_open'), 'open' => $calendarChosen],
                        'holiday-add' => $canManage && $calendarCountry !== null ? ['icon' => 'plus', 'title' => text('admiro::admin.holiday_add'), 'open' => $errors->hasAny(['holiday_date', 'holiday_name']) || $folderSession === \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::HOLIDAY_ADD_FOLDER] : null,
                    ]),
                    \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Taxes => array_filter([
                        'tax-rates' => $taxCountry !== null ? ['icon' => 'invoice', 'title' => text('admiro::dashboard.onboarding_taxes_rates_tab', ['country' => $taxCountry->translatedName()]), 'open' => $taxChosen || $errors->hasAny(['rate_end', 'valid_to']) || $folderSession === \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::TAX_RATES_FOLDER] : null,
                        'tax-add' => $canManage && $taxCountry !== null ? ['icon' => 'plus', 'title' => text('admiro::admin.tax_rate_add'), 'open' => $errors->hasAny(['type', 'rate', 'valid_from', 'note']) || $folderSession === \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::TAX_ADD_FOLDER] : null,
                    ]),
                    default => [],
                })
                @php($withTabs = $extraTabs !== [])
                @php($openTab = array_key_last(array_filter($extraTabs, static fn (array $tab): bool => $tab['open'])))
                <div class="ss-folders"{!! $withTabs ? ' data-ss-tabs' : '' !!}>
                    @if ($withTabs)
                        <div class="ss-folders__tabs" role="tablist" aria-label="{{ text('admiro::dashboard.onboarding_' . $current->value . '_panel') }}" hidden data-ss-tabs-list>
                            <button class="ss-folder__tab" type="button" role="tab" id="ss-dictionary-title" aria-controls="ss-folder-dictionary" aria-selected="{{ $openTab === null ? 'true' : 'false' }}" data-ss-tab><x-admiro::icon :name="$current->icon()" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::dashboard.onboarding_' . $current->value . '_panel') }}</span></button>
                            @foreach ($extraTabs as $key => ['icon' => $icon, 'title' => $title])
                                <button class="ss-folder__tab" type="button" role="tab" id="ss-{{ $key }}-title" aria-controls="ss-folder-{{ $key }}" aria-selected="{{ $openTab === $key ? 'true' : 'false' }}" data-ss-tab><x-admiro::icon :name="$icon" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ $title }}</span></button>
                            @endforeach
                        </div>
                    @else
                        <div class="ss-folders__tabs">
                            <h3 class="ss-folder__tab" id="ss-dictionary-title" aria-current="page"><x-admiro::icon :name="$current->icon()" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::dashboard.onboarding_' . $current->value . '_panel') }}</span></h3>
                        </div>
                    @endif

                    <section class="ss-folder" id="ss-folder-dictionary" aria-labelledby="ss-dictionary-title"{!! $withTabs ? ' role="tabpanel" data-ss-tab-panel' : '' !!}>
                        <div class="ss-folder__back">
                            <div class="ss-folder__toolbar">
                                @if ($switchable)
                                    <nav class="ss-tabs ss-tabs--slider ss-onboarding-languages__views" id="ss-dictionary-views" aria-label="{{ text('admiro::dashboard.onboarding_languages_views') }}" data-ss-view-switch="ss-dictionary-workspace">
                                        @foreach (['active' => 'eye', 'hidden' => 'eye-off'] as $view => $icon)
                                            <a class="ss-tabs__link" href="{{ $dictionaryUrl($view, $dictionaryLayoutChosen ? $dictionaryLayout : null) }}" aria-current="{{ $dictionaryView === $view ? 'true' : 'false' }}" data-ss-view><x-admiro::icon :name="$icon" class="ss-tabs__icon" />{{ text('admiro::dashboard.onboarding_languages_view_' . $view) }}</a>
                                        @endforeach
                                    </nav>
                                @endif
                                <nav class="ss-tabs ss-tabs--slider ss-onboarding-languages__views ss-onboarding-languages__views--icons ss-folder__toolbar-end" id="ss-dictionary-layouts" aria-label="{{ text('admiro::dashboard.onboarding_languages_layouts') }}" data-ss-view-switch="ss-dictionary-workspace">
                                    @foreach (['list' => 'list', 'grid' => 'grid'] as $layout => $icon)
                                        <a class="ss-tabs__link" href="{{ $dictionaryUrl($dictionaryView, $layout) }}" title="{{ text('admiro::dashboard.onboarding_languages_layout_' . $layout) }}" aria-current="{{ $dictionaryLayout === $layout ? 'true' : 'false' }}" data-ss-view><x-admiro::icon :name="$icon" class="ss-tabs__icon" /><span class="ss-sr-only">{{ text('admiro::dashboard.onboarding_languages_layout_' . $layout) }}</span></a>
                                    @endforeach
                                </nav>
                            </div>
                            <div class="ss-folder__body">
                                @if ($defaultMissing && $switchable)
                                    <a class="ss-onboarding-dictionary__missing" href="{{ route($zone . 'settings.show', ['step' => \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Languages->value]) }}">
                                        <x-admiro::icon name="locale" class="ss-onboarding-dictionary__missing-icon" />
                                        <span>
                                            <span class="ss-onboarding-dictionary__missing-title">{{ text('admiro::dashboard.onboarding_' . $current->value . '_default_missing') }}</span>
                                            <span class="ss-table__sub">{{ text('admiro::dashboard.onboarding_default_missing_hint') }}</span>
                                        </span>
                                    </a>
                                @endif
                                @foreach ($withTabs ? ['dictionary'] : ['dictionary', 'holiday', 'sync_from', 'rate'] as $errorField)
                                    @error($errorField)
                                        <p class="ss-field__error" role="alert">{{ $message }}</p>
                                    @enderror
                                @endforeach
                                <div class="ss-onboarding-languages__workspace" id="ss-dictionary-workspace">
                                    @if ($dictionaryView === 'hidden')
                                        @if ($hidden->isEmpty())
                                            <p class="ss-muted">{{ text('admiro::dashboard.onboarding_dictionary_hidden_empty') }}</p>
                                        @else
                                            <ul @class(['ss-onboarding-languages__grid', 'ss-onboarding-languages__grid--list' => $dictionaryLayout === 'list'])>
                                                @foreach ($hidden as $entry)
                                                    @php($isCurrency = $entry instanceof \Simplysmart\Admiro\Models\Dictionaries\Currency)
                                                    @php($code = $isCurrency ? $entry->alpha_code_3 : $entry->alpha_code_2)
                                                    <li class="ss-onboarding-languages__tile" id="hidden-{{ $isCurrency ? 'currency' : 'country' }}-{{ $code }}">
                                                        <span class="ss-onboarding-languages__tile-main">
                                                            @if ($isCurrency)
                                                                <span class="ss-onboarding-dictionary__code">{{ $code }}</span>
                                                            @else
                                                                <span class="ss-onboarding-picker__flags" aria-hidden="true">
                                                                    @if ($entry->flag_icon !== null)
                                                                        <x-admiro::flag :icon="$entry->flag_icon" />
                                                                    @endif
                                                                </span>
                                                            @endif
                                                            <span class="ss-onboarding-languages__tile-text">
                                                                <span class="ss-onboarding-picker__name">{{ $entry->translatedName() }}</span>
                                                                <span class="ss-table__sub">{{ $code }}</span>
                                                            </span>
                                                        </span>
                                                        @if ($canManage)
                                                            <form method="POST" action="{{ route($zone . 'dictionaries.toggle', ['dictionary' => $isCurrency ? 'currencies' : 'countries', 'code' => $code]) }}" data-ss-autosubmit>
                                                                @csrf
                                                                <x-admiro::switch :id="'hidden-' . $code . '-switch'" :label="text('admiro::dashboard.onboarding_dictionary_switch', ['name' => $entry->translatedName()])" :checked="false" hide-label knob />
                                                            </form>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    @elseif ($enabled->isEmpty())
                                        <p class="ss-muted">{{ text('admiro::dashboard.onboarding_dictionary_empty') }}</p>
                                    @else
                                        <ul @class(['ss-onboarding-languages__rows', 'ss-onboarding-languages__rows--grid' => $dictionaryLayout === 'grid'])>
                                            @foreach ($enabled as $entry)
                                                @include('admiro::panel.onboarding.dictionary-row', ['prefix' => 'enabled'])
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                            <footer class="ss-folder__footer">
                                <span class="ss-folder__count" title="{{ text('admiro::dashboard.onboarding_dictionary_count', ['active' => $enabled->count(), 'all' => $all->count()]) }}"><x-admiro::icon name="eye" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_languages_view_active') }} <span class="ss-badge">{{ local_number($enabled->count()) }}</span></span>
                                @if ($switchable)
                                    <span class="ss-folder__count"><x-admiro::icon name="eye-off" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_languages_view_hidden') }} <span class="ss-badge">{{ local_number($hidden->count()) }}</span></span>
                                @endif
                                @if ($currentCompletedAt !== null)
                                    <span class="ss-folder__count ss-folder__updated"><x-admiro::icon name="history" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_last_update') }} <time datetime="{{ $currentCompletedAt->toIso8601String() }}">{{ local_date($currentCompletedAt, 'D MMM YYYY') }}</time></span>
                                @endif
                            </footer>
                        </div>
                    </section>

                    @if (isset($extraTabs['tax-rates']))
                        <section class="ss-folder" id="ss-folder-tax-rates" role="tabpanel" aria-labelledby="ss-tax-rates-title" data-ss-tab-panel>
                            <div class="ss-folder__back">
                                <form class="ss-folder__toolbar ss-folder__filters" method="GET" action="{{ route($zone . 'settings.show', ['step' => $current->value]) }}">
                                    <label class="ss-sr-only" for="ss-tax-country">{{ text_data(\Simplysmart\Admiro\Models\Dictionaries\TaxRate::class, 'country_id') }}</label>
                                    <select class="ss-input ss-folder__filter" id="ss-tax-country" name="tax_country">
                                        @foreach ($enabled as $option)
                                            <option value="{{ $option->alpha_code_2 }}" @selected($taxCountry->id === $option->id)>{{ $option->translatedName() }}</option>
                                        @endforeach
                                    </select>
                                    <button class="ss-button ss-button--primary ss-button--sm" type="submit"><x-admiro::icon name="search" class="ss-button__icon" />{{ text('admiro::dashboard.onboarding_calendar_show') }}</button>
                                </form>
                                <div class="ss-folder__body">
                                    @foreach (['rate_end', 'valid_to'] as $field)
                                        @error($field)
                                            <p class="ss-field__error" role="alert">{{ $message }}</p>
                                        @enderror
                                    @endforeach
                                    @include('admiro::panel.dictionaries.tax-rates-table', ['country' => $taxCountry, 'rates' => $taxRates, 'canManage' => $canManage, 'onboarding' => $current->value, 'folder' => \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::TAX_RATES_FOLDER])
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="invoice" class="ss-folder__count-icon" />{{ text('admiro::admin.tax_rates_count') }} <span class="ss-badge">{{ local_number($taxRates->count()) }}</span></span>
                                    <span class="ss-folder__count"><x-admiro::icon name="check" class="ss-folder__count-icon" />{{ text('admiro::admin.tax_rates_in_force') }} <span class="ss-badge">{{ local_number($taxRates->filter(static fn ($rate): bool => $rate->valid_from->lte(today()) && ($rate->valid_to === null || $rate->valid_to->gte(today())))->count()) }}</span></span>
                                    <span class="ss-folder__count ss-folder__updated">{{ $taxCountry->translatedName() }}</span>
                                </footer>
                            </div>
                        </section>
                    @endif

                    @if (isset($extraTabs['tax-add']))
                        <section class="ss-folder" id="ss-folder-tax-add" role="tabpanel" aria-labelledby="ss-tax-add-title" data-ss-tab-panel>
                            <div class="ss-folder__back">
                                <div class="ss-folder__toolbar">
                                    <span class="ss-muted">{{ text('admiro::admin.tax_rate_add_lead', ['country' => $taxCountry->translatedName()]) }}</span>
                                </div>
                                <div class="ss-folder__body">
                                    @include('admiro::panel.dictionaries.tax-rate-form', ['country' => $taxCountry, 'types' => $taxTypes, 'idPrefix' => 'ss-tax-add', 'onboarding' => $current->value, 'folder' => \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::TAX_ADD_FOLDER])
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="flag" class="ss-folder__count-icon" />{{ $taxCountry->translatedName() }}</span>
                                </footer>
                            </div>
                        </section>
                    @endif

                    @if (isset($extraTabs['holidays-sync']))
                        <section class="ss-folder" id="ss-folder-holidays-sync" role="tabpanel" aria-labelledby="ss-holidays-sync-title" data-ss-tab-panel>
                            <div class="ss-folder__back">
                                <div class="ss-folder__toolbar">
                                    <span class="ss-muted">{{ text('admiro::dashboard.onboarding_calendar_sync_lead') }}</span>
                                </div>
                                <div class="ss-folder__body">
                                    @error('holiday')
                                        <p class="ss-field__error" role="alert">{{ $message }}</p>
                                    @enderror
                                    <form class="ss-inline-form" method="POST" action="{{ route($zone . 'holidays.sync') }}">
                                        @csrf
                                        <input type="hidden" name="onboarding" value="{{ $current->value }}">
                                        <input type="hidden" name="folder" value="{{ \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::HOLIDAYS_FOLDER }}">
                                        <div class="ss-inline-form__text">
                                            <span class="ss-onboarding-picker__name">{{ text('admiro::admin.holidays_sync') }}</span>
                                            <span class="ss-table__sub">{{ text('admiro::dashboard.onboarding_calendar_sync_hint') }}</span>
                                        </div>
                                        <div class="ss-field">
                                            <label class="ss-field__label" for="ss-holidays-sync-country">{{ text_data(\Simplysmart\Admiro\Models\Dictionaries\Holiday::class, 'country_id') }}</label>
                                            <select class="ss-input" id="ss-holidays-sync-country" name="country">
                                                @foreach ($enabled as $option)
                                                    <option value="{{ $option->alpha_code_2 }}" @selected($calendarCountry?->id === $option->id)>{{ $option->translatedName() }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <x-admiro::input id="ss-holidays-sync-year" name="year" type="number" :label="text('admiro::admin.holidays_year')" :value="(string) $year" min="2000" max="2100" required />
                                        <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="refresh" class="ss-button__icon" />{{ text('admiro::admin.holidays_sync_action') }}</button>
                                    </form>
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="calendar" class="ss-folder__count-icon" />{{ \Simplysmart\Admiro\Enums\HolidaySource::Nager->label() }}</span>
                                </footer>
                            </div>
                        </section>
                    @endif

                    @if (isset($extraTabs['holidays']))
                        <section class="ss-folder" id="ss-folder-holidays" role="tabpanel" aria-labelledby="ss-holidays-title" data-ss-tab-panel>
                            <div class="ss-folder__back">
                                <form class="ss-folder__toolbar ss-folder__filters" method="GET" action="{{ route($zone . 'settings.show', ['step' => $current->value]) }}">
                                    <label class="ss-sr-only" for="ss-holidays-country">{{ text_data(\Simplysmart\Admiro\Models\Dictionaries\Holiday::class, 'country_id') }}</label>
                                    <select class="ss-input ss-folder__filter" id="ss-holidays-country" name="holidays_country">
                                        @foreach ($enabled as $option)
                                            <option value="{{ $option->alpha_code_2 }}" @selected($calendarCountry?->id === $option->id)>{{ $option->translatedName() }}</option>
                                        @endforeach
                                    </select>
                                    <label class="ss-sr-only" for="ss-holidays-year">{{ text('admiro::admin.holidays_year') }}</label>
                                    <input class="ss-input ss-folder__filter" id="ss-holidays-year" name="holidays_year" type="number" value="{{ $calendarYear }}" min="2000" max="2100">
                                    <button class="ss-button ss-button--primary ss-button--sm" type="submit"><x-admiro::icon name="search" class="ss-button__icon" />{{ text('admiro::dashboard.onboarding_calendar_show') }}</button>
                                </form>
                                <div class="ss-folder__body">
                                    @error('holiday')
                                        <p class="ss-field__error" role="alert">{{ $message }}</p>
                                    @enderror
                                    @if ($calendarCountry === null)
                                        <p class="ss-muted">{{ text('admiro::dashboard.onboarding_dictionary_empty') }}</p>
                                    @else
                                        @include('admiro::panel.holidays.table', ['holidays' => $calendarHolidays, 'country' => $calendarCountry, 'canDelete' => $canManage])
                                    @endif
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="calendar" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_calendar_days_off', ['year' => $calendarYear]) }} <span class="ss-badge">{{ local_number($calendarHolidays->count()) }}</span></span>
                                    @if ($calendarCountry !== null)
                                        <span class="ss-folder__count ss-folder__updated">{{ $calendarCountry->translatedName() }}</span>
                                    @endif
                                </footer>
                            </div>
                        </section>
                    @endif

                    @if (isset($extraTabs['rates']))
                        <section class="ss-folder" id="ss-folder-rates" role="tabpanel" aria-labelledby="ss-rates-title" data-ss-tab-panel>
                            <div class="ss-folder__back">
                                @php($ratesController = \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::class)
                                @php($ratesUrl = fn (string $view, \Simplysmart\Admiro\Panel\Enums\RatePeriod $period): string => route($zone . 'settings.show', ['step' => $current->value, $ratesController::RATES_VIEW => $view, 'period' => $period->value]))
                                <div class="ss-folder__toolbar">
                                    <nav class="ss-tabs ss-tabs--slider ss-onboarding-languages__views" id="ss-rates-views" aria-label="{{ text('admiro::dashboard.onboarding_rates_views') }}" data-ss-view-switch="ss-rates-workspace">
                                        @foreach ([$ratesController::RATES_VIEW_CHART => 'chart-line', $ratesController::RATES_VIEW_DATA => 'list'] as $ratesView => $ratesIcon)
                                            <a class="ss-tabs__link" href="{{ $ratesUrl($ratesView, $rateChart['period']) }}" aria-current="{{ $rateView === $ratesView ? 'true' : 'false' }}" data-ss-view><x-admiro::icon :name="$ratesIcon" class="ss-tabs__icon" />{{ text('admiro::dashboard.onboarding_rates_view_' . $ratesView) }}</a>
                                        @endforeach
                                    </nav>
                                    <nav class="ss-tabs ss-tabs--slider ss-onboarding-languages__views ss-rate-chart__periods" id="ss-rates-periods" aria-label="{{ text('admiro::dashboard.onboarding_rates_periods') }}" data-ss-view-switch="ss-rates-workspace">
                                        @foreach (\Simplysmart\Admiro\Panel\Enums\RatePeriod::cases() as $period)
                                            <a class="ss-tabs__link" href="{{ $ratesUrl($rateView, $period) }}" aria-current="{{ $rateChart['period'] === $period ? 'true' : 'false' }}" data-ss-view>{{ $period->label() }}</a>
                                        @endforeach
                                    </nav>
                                </div>
                                <div class="ss-folder__body">
                                    @error('sync_from')
                                        <p class="ss-field__error" role="alert">{{ $message }}</p>
                                    @enderror
                                    @if ($canManage)
                                        <form id="ss-rates-sync" method="POST" action="{{ route($zone . 'exchange-rates.sync') }}">
                                            @csrf
                                            <input type="hidden" name="onboarding" value="{{ $current->value }}">
                                            <input type="hidden" name="folder" value="{{ $ratesController::RATES_FOLDER }}">
                                        </form>
                                    @endif
                                    @include('admiro::panel.onboarding.rate-chart', ['chart' => $rateChart, 'data' => $rateView === $ratesController::RATES_VIEW_DATA])
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="credit-card" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_currencies_rates_count') }} <span class="ss-badge">{{ local_number($ratesCount) }}</span></span>
                                </footer>
                            </div>
                        </section>
                    @endif

                    @if (isset($extraTabs['rates-list']))
                        @php($rateColumn = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\ExchangeRate::class, $name))
                        <section class="ss-folder" id="ss-folder-rates-list" role="tabpanel" aria-labelledby="ss-rates-list-title" data-ss-tab-panel>
                            <div class="ss-folder__back">
                                <form class="ss-folder__toolbar ss-folder__filters" method="GET" action="{{ route($zone . 'settings.show', ['step' => $current->value]) }}">
                                    <label class="ss-sr-only" for="ss-rates-list-currency">{{ $rateColumn('currency_id') }}</label>
                                    <select class="ss-input ss-folder__filter" id="ss-rates-list-currency" name="currency">
                                        <option value="">{{ $rateColumn('currency_id') }}: {{ text('admiro::admin.exchange_rates_all') }}</option>
                                        @foreach ($rateCurrencies as $option)
                                            <option value="{{ $option->alpha_code_3 }}" @selected($rateCurrency?->id === $option->id)>{{ $option->alpha_code_3 }} · {{ $option->translatedName() }}</option>
                                        @endforeach
                                    </select>
                                    <label class="ss-sr-only" for="ss-rates-list-from">{{ text('admiro::admin.exchange_rates_from') }}</label>
                                    <input class="ss-input ss-folder__filter" id="ss-rates-list-from" name="from" type="date" value="{{ $rateFrom }}" title="{{ text('admiro::admin.exchange_rates_from') }}">
                                    <label class="ss-sr-only" for="ss-rates-list-to">{{ text('admiro::admin.exchange_rates_to') }}</label>
                                    <input class="ss-input ss-folder__filter" id="ss-rates-list-to" name="to" type="date" value="{{ $rateTo }}" title="{{ text('admiro::admin.exchange_rates_to') }}">
                                    <button class="ss-button ss-button--primary ss-button--sm" type="submit"><x-admiro::icon name="search" class="ss-button__icon" />{{ text_action('search') }}</button>
                                </form>
                                <div class="ss-folder__body">
                                    @error('rate_remove')
                                        <p class="ss-field__error" role="alert">{{ $message }}</p>
                                    @enderror
                                    @if ($rateList->isEmpty())
                                        <p class="ss-muted">{{ text('admiro::admin.exchange_rates_empty') }}</p>
                                    @else
                                        @include('admiro::panel.exchange-rates.table', ['rates' => $rateList, 'canDelete' => $canManage])
                                    @endif
                                    <x-admiro::pagination :paginator="$rateList" />
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="credit-card" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_currencies_rates_count') }} <span class="ss-badge">{{ local_number($rateList->total()) }}</span></span>
                                    @if ($rateList->lastPage() > 1)
                                        <span class="ss-folder__count ss-folder__updated">{{ text('admiro::admin.exchange_rates_page', ['page' => local_number($rateList->currentPage()), 'pages' => local_number($rateList->lastPage())]) }}</span>
                                    @endif
                                </footer>
                            </div>
                        </section>
                    @endif

                    @if (isset($extraTabs['rate-add']))
                        @php($rateColumn = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\ExchangeRate::class, $name))
                        <section class="ss-folder" id="ss-folder-rate-add" role="tabpanel" aria-labelledby="ss-rate-add-title" data-ss-tab-panel>
                            <div class="ss-folder__back">
                                <div class="ss-folder__toolbar">
                                    <span class="ss-muted">{{ text('admiro::admin.exchange_rate_add_lead') }}</span>
                                </div>
                                <div class="ss-folder__body">
                                    @foreach (['rate', 'rate_currency', 'rate_date'] as $field)
                                        @error($field)
                                            <p class="ss-field__error" role="alert">{{ $message }}</p>
                                        @enderror
                                    @endforeach
                                    <form class="ss-inline-form" method="POST" action="{{ route($zone . 'exchange-rates.store') }}">
                                        @csrf
                                        <input type="hidden" name="folder" value="{{ \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::RATE_ADD_FOLDER }}">
                                        <div class="ss-field">
                                            <label class="ss-field__label" for="rate_currency">{{ $rateColumn('currency_id') }}</label>
                                            <select class="ss-input" id="rate_currency" name="rate_currency">
                                                @foreach ($rateCurrencies as $option)
                                                    <option value="{{ $option->alpha_code_3 }}" @selected(old('rate_currency') === $option->alpha_code_3)>{{ $option->alpha_code_3 }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <x-admiro::input id="rate_date" name="rate_date" type="date" :label="$rateColumn('rate_date')" icon="calendar" :value="old('rate_date')" required />
                                        <x-admiro::input id="rate" name="rate" :label="$rateColumn('rate')" inputmode="decimal" :value="old('rate')" :placeholder="text('admiro::admin.exchange_rate_placeholder')" required />
                                        <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="check" class="ss-button__icon" />{{ text_action('create') }}</button>
                                    </form>
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="plus" class="ss-folder__count-icon" />{{ \Simplysmart\Admiro\Enums\ExchangeRateSource::Manual->label() }}</span>
                                </footer>
                            </div>
                        </section>
                    @endif

                    @if (isset($extraTabs['holiday-add']))
                        @php($holidayColumn = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\Holiday::class, $name))
                        <section class="ss-folder" id="ss-folder-holiday-add" role="tabpanel" aria-labelledby="ss-holiday-add-title" data-ss-tab-panel>
                            <div class="ss-folder__back">
                                <div class="ss-folder__toolbar">
                                    <span class="ss-muted">{{ $calendarCountry->translatedName() }}</span>
                                </div>
                                <div class="ss-folder__body">
                                    @error('holiday')
                                        <p class="ss-field__error" role="alert">{{ $message }}</p>
                                    @enderror
                                    <form class="ss-form" method="POST" action="{{ route($zone . 'holidays.store') }}">
                                        @csrf
                                        <input type="hidden" name="country" value="{{ $calendarCountry->alpha_code_2 }}">
                                        <input type="hidden" name="folder" value="{{ \Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController::HOLIDAY_ADD_FOLDER }}">
                                        <div class="ss-form-row">
                                            <x-admiro::input id="holiday_date" name="holiday_date" type="date" field-class="ss-form-row__grow" :label="$holidayColumn('holiday_date')" icon="calendar" :value="old('holiday_date')" :error="$errors->first('holiday_date')" required />
                                            <x-admiro::input id="holiday_name" name="holiday_name" field-class="ss-form-row__grow" :label="$holidayColumn('name')" :value="old('holiday_name')" :placeholder="text('admiro::admin.holiday_placeholder')" :error="$errors->first('holiday_name')" required maxlength="255" />
                                        </div>
                                        <div class="ss-form-actions">
                                            <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="check" class="ss-button__icon" />{{ text_action('create') }}</button>
                                        </div>
                                    </form>
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="plus" class="ss-folder__count-icon" />{{ \Simplysmart\Admiro\Enums\HolidaySource::Manual->label() }}</span>
                                </footer>
                            </div>
                        </section>
                    @endif
                </div>
            @elseif ($current === \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Administrators)
                @if ($term !== '')
                    <section class="ss-onboarding-picker__list" aria-labelledby="ss-admins-all-title">
                        <h3 class="ss-card__title" id="ss-admins-all-title">{{ text('admiro::dashboard.onboarding_admins_results', ['term' => $term]) }}</h3>
                        @if ($found === [])
                            <p class="ss-notice">{{ text('admiro::dashboard.onboarding_admins_none', ['term' => $term]) }}</p>
                        @else
                            <ul class="ss-onboarding-admins__rows">
                                @foreach ($found as $administrator)
                                    @include('admiro::panel.onboarding.administrator-row', ['prefix' => 'found-role'])
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endif

                @php($adminsWithRoles = count(array_filter($administrators, static fn ($administrator): bool => ($rolesOf[\Simplysmart\Admiro\Auth\AccountKey::of($administrator)] ?? []) !== [])))
                <div class="ss-folders" data-ss-tabs>
                    <div class="ss-folders__tabs" role="tablist" aria-label="{{ text('admiro::dashboard.onboarding_administrators_title') }}" hidden data-ss-tabs-list>
                        <button class="ss-folder__tab" type="button" role="tab" id="ss-admins-title" aria-controls="ss-folder-admins" aria-selected="true" data-ss-tab><x-admiro::icon name="shield-check" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::dashboard.onboarding_admins_title') }}</span></button>
                        <button class="ss-folder__tab" type="button" role="tab" id="ss-admins-profiles-title" aria-controls="ss-folder-profiles" aria-selected="false" data-ss-tab><x-admiro::icon name="id-card" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::dashboard.onboarding_admins_profiles') }}</span></button>
                        @if ($current->wiki() !== null)
                            @include('admiro::panel.onboarding.wiki-tab', ['id' => 'admins'])
                        @endif
                    </div>

                    <section class="ss-folder" id="ss-folder-admins" role="tabpanel" aria-labelledby="ss-admins-title" data-ss-tab-panel>
                        <div class="ss-folder__back">
                            <div class="ss-folder__toolbar">
                                <span class="ss-muted">{{ text('admiro::dashboard.onboarding_admins_hint') }}</span>
                            </div>
                            <div class="ss-folder__body">
                                @error('role')
                                    <p class="ss-field__error" role="alert">{{ $message }}</p>
                                @enderror
                                <ul class="ss-onboarding-admins__rows">
                                    @foreach ($administrators as $administrator)
                                        @include('admiro::panel.onboarding.administrator-row', ['prefix' => 'role'])
                                    @endforeach
                                </ul>
                            </div>
                            <footer class="ss-folder__footer">
                                <span class="ss-folder__count"><x-admiro::icon name="shield-check" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_admins_title') }} <span class="ss-badge">{{ local_number(count($administrators)) }}</span></span>
                                <span class="ss-folder__count"><x-admiro::icon name="id-card" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_admins_with_roles') }} <span class="ss-badge">{{ local_number($adminsWithRoles) }}</span></span>
                            </footer>
                        </div>
                    </section>

                    <section class="ss-folder" id="ss-folder-profiles" role="tabpanel" aria-labelledby="ss-admins-profiles-title" data-ss-tab-panel>
                        <div class="ss-folder__back">
                            <div class="ss-folder__toolbar">
                                <span class="ss-muted">{{ text('admiro::dashboard.onboarding_admins_profiles_hint') }}</span>
                            </div>
                            <div class="ss-folder__body">
                                <ul class="ss-onboarding-admins__profiles">
                                    @foreach ($profiles as ['role' => $role, 'permissions' => $permissions, 'members' => $members])
                                        <li class="ss-onboarding-admins__profile">
                                            <x-admiro::icon :name="$role === 'guest' ? 'eye' : ($role === 'support' ? 'help-circle' : ($role === 'owner' ? 'shield-check' : 'rocket'))" class="ss-icon--tile" />
                                            <span class="ss-onboarding-picker__chip-text">
                                                <span class="ss-onboarding-picker__name">{{ text('roles.admiro.' . $role) }}</span>
                                                <span class="ss-table__sub">{{ text('admiro::dashboard.onboarding_admins_profile_facts', ['permissions' => $permissions, 'members' => $members]) }}</span>
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <footer class="ss-folder__footer">
                                <span class="ss-folder__count"><x-admiro::icon name="id-card" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_admins_profiles') }} <span class="ss-badge">{{ local_number(count($profiles)) }}</span></span>
                            </footer>
                        </div>
                    </section>

                    @if ($current->wiki() !== null)
                        @include('admiro::panel.onboarding.wiki-folder', ['id' => 'admins', 'term' => $current->wiki()])
                    @endif
                </div>
            @elseif ($current === \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Units)
                @php($unitColumn = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\MeasureUnit::class, $name))
                <div class="ss-folders">
                    <div class="ss-folders__tabs">
                        <h3 class="ss-folder__tab" id="ss-units-title" aria-current="page"><x-admiro::icon name="ruler" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ $unitsCountry === null ? text('admiro::dashboard.onboarding_units_title') : text('admiro::dashboard.onboarding_units_panel', ['country' => $unitsCountry->translatedName()]) }}</span></h3>
                    </div>
                    <section class="ss-folder" id="ss-folder-units" aria-labelledby="ss-units-title">
                        <div class="ss-folder__back">
                            <form class="ss-folder__toolbar ss-folder__filters" method="GET" action="{{ route($zone . 'settings.show', ['step' => $current->value]) }}">
                                <label class="ss-sr-only" for="ss-units-country">{{ $unitColumn('country_id') }}</label>
                                <select class="ss-input ss-folder__filter" id="ss-units-country" name="units_country">
                                    @foreach ($enabledCountries as $option)
                                        <option value="{{ $option->alpha_code_2 }}" @selected($unitsCountry?->id === $option->id)>{{ $option->translatedName() }}</option>
                                    @endforeach
                                </select>
                                <button class="ss-button ss-button--primary ss-button--sm" type="submit"><x-admiro::icon name="search" class="ss-button__icon" />{{ text('admiro::dashboard.onboarding_calendar_show') }}</button>
                            </form>
                            <div class="ss-folder__body">
                                @if ($units->isEmpty())
                                    <p class="ss-muted">{{ text('admiro::dashboard.onboarding_units_empty') }}</p>
                                @else
                                    <div class="ss-table-wrap">
                                        <table class="ss-table">
                                            <thead>
                                                <tr>
                                                    @foreach (['code', 'name', 'kind', 'unece_code'] as $unitField)
                                                        <th scope="col">{{ $unitColumn($unitField) }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($units as $unitEntry)
                                                    <tr>
                                                        <th scope="row" class="ss-number">{{ $unitEntry->code }}</th>
                                                        <td>{{ $unitEntry->translatedName() }}</td>
                                                        <td><span class="ss-badge">{{ $unitEntry->kind->label() }}</span></td>
                                                        <td class="ss-number ss-muted">{{ $unitEntry->unece_code ?? '—' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                            <footer class="ss-folder__footer">
                                <span class="ss-folder__count"><x-admiro::icon name="ruler" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_units_count') }} <span class="ss-badge">{{ local_number($units->count()) }}</span></span>
                                @if ($unitsCountry !== null)
                                    <span class="ss-folder__count ss-folder__updated">{{ $unitsCountry->translatedName() }}</span>
                                @endif
                            </footer>
                        </div>
                    </section>
                </div>
            @elseif ($current === \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Audit)
                @include('admiro::panel.audit.log', ['action' => route($zone . 'settings.show', ['step' => $current->value]), 'search' => false, 'filterRow' => false])
            @elseif ($current === \Simplysmart\Admiro\Panel\Enums\OnboardingStep::Installation)
                <section class="ss-onboarding-guide" aria-labelledby="ss-onboarding-guide-title">
                    <h3 class="ss-card__title" id="ss-onboarding-guide-title">{{ text('admiro::dashboard.onboarding_installation_guide_title') }}</h3>
                    <ol class="ss-onboarding-guide__stages">
                        @foreach ($installationGuide as ['key' => $stage, 'commands' => $commands])
                            <li class="ss-onboarding-guide__stage">
                                <span class="ss-onboarding-guide__number" aria-hidden="true">{{ $loop->iteration }}</span>
                                <div class="ss-onboarding-guide__body">
                                    <h4 class="ss-onboarding-guide__title">{{ text(\Simplysmart\Admiro\Panel\Onboarding\InstallationGuide::TEXTS . $stage . '.title') }}</h4>
                                    <p class="ss-muted ss-onboarding-guide__text">{{ text(\Simplysmart\Admiro\Panel\Onboarding\InstallationGuide::TEXTS . $stage . '.text') }}</p>
                                    <pre class="ss-onboarding-guide__code"><code>{{ implode("\n", $commands) }}</code></pre>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @elseif (isset($embed))
                @include($embed)
            @else
                <p>
                    <a class="ss-button" href="{{ route($zone . $current->route(), $current->routeParameters()) }}"><x-admiro::icon :name="$current->icon()" class="ss-button__icon" />{{ text('admiro::dashboard.onboarding_open', ['name' => $stepTitle($current)]) }}</a>
                </p>
            @endif

            @if ($others !== [])
                <div class="ss-onboarding-wizard__footer">
                    <nav class="ss-onboarding-wizard__tasks" aria-label="{{ text('admiro::dashboard.onboarding_steps') }}">
                        @foreach ($others as ['step' => $step, 'number' => $number, 'state' => $state, 'done' => $done])
                            @php($taskName = text('admiro::dashboard.onboarding_step', ['number' => (string) $number]) . ': ' . $stepTitle($step) . ' (' . $state->label() . ')')
                            <a @class(['ss-icon-button', 'ss-onboarding-wizard__task-link', 'ss-onboarding-wizard__task-link--done' => $done]) href="{{ route($zone . $step->wizardRoute()[0], $step->wizardRoute()[1]) }}" title="{{ $taskName }}">
                                <x-admiro::icon :name="$step->icon()" class="ss-icon-button__icon" />
                                <span class="ss-sr-only">{{ $taskName }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            @endif
        </section>
    </div>
</x-admiro::zone.layout>
