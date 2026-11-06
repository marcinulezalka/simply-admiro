{{-- W lewej kolumnie nawigacja stron konta (x-admiro::account.nav). Profil zalogowanego konta (ProfileController) w podstawowym kontenerze kart jak zadanie kreatora (.ss-card .ss-onboarding-wizard__panel): w nagłówku ikona, tytuł „Profil konta” i w prawym górnym rogu wyszukiwarka zdarzeń konta (`q`, z błyskawicą szybkich akcji: zdjęcie awatara, edycja danych, pozostałe strony konta; okrągły Enter na końcu), pod nim dwie kolumny treści (.ss-profile-layout; węziej jedna pod drugą). Główna: teczka „Dane konta” w dwóch stanach (x-admiro::folder-card editable, js/edit-card.js): podgląd to wizytówka konta (.ss-business-card .ss-profile-card: duży awatar w kolorze konta, podpis strefy krojem mono, imię i nazwisko, e-mail, język interfejsu, bieżąca organizacja z rolami i etykieta — ikona etykiety z napisem w kolorze konta) z ołówkiem „Edytuj” w rogu (edit-button false — bez drugiego ołówka karty), obok niej pole upuszczania zdjęcia awatara (.ss-drop-zone, js/file-drop.js; pole pliku powiązane atrybutem form z formularzem #ss-profile-avatar-form poza formularzem danych, wysyłanym od razu po wyborze — data-ss-autosubmit; „Usuń zdjęcie”, gdy jest), a po nim formularz — imię i nazwisko, e-mail tylko do odczytu, język interfejsu (gdy włączonych jest kilka) i kolor awatara — z „Zapisz” i „Anuluj”; po błędzie walidacji karta otwiera się od razu w edycji. W strefie z `teams` teczka „Moje organizacje” z rolami i przełączaniem. Prawa: teczka „Zdarzenia konta” na jednolitym tle arkusza — ostatnie (z `q` pasujące do frazy) wpisy dziennika konta (AuditLog::forAccount(): logowania, PIN, urządzenia i działania konta) z czytelną nazwą, datą i godziną oraz IP, w stopce ich liczba. $profile: ZoneAccount, $colors: list<AvatarColor>, $locales: list<string> (puste = bez wyboru), $currentLocale: ?string, $organizations: list<array{organization: Organization, roles: list<string>, current: bool}>, $events: Collection<AuditEvent>, $term: ?string, $avatarUrl: ?string (null = bez zdjęcia, inicjały); $zone daje Core. --}}
@php
    $controller = \Simplysmart\Admiro\Http\Controllers\Account\ProfileController::class;
    $editing = $errors->hasAny([$controller::NAME_FIELD, $controller::LOCALE_FIELD, $controller::COLOR_FIELD]);
    $currentMembership = collect($organizations)->firstWhere('current', true);
    $accountPages = app(\Simplysmart\Admiro\Zones\ZoneSettingsMenu::class)->accountItems($zone);
    $avatarController = \Simplysmart\Admiro\Http\Controllers\Account\AvatarController::class;
    $languageName = $currentLocale !== null ? \Locale::getDisplayLanguage($currentLocale, $currentLocale) : text('account.language_auto');
@endphp
<x-admiro::zone.layout :title="text('account.profile_title')">
    <x-admiro::account.nav :zone="$zone">
        <section class="ss-card ss-onboarding-wizard__panel ss-profile" aria-labelledby="ss-profile-title">
            <div class="ss-onboarding-wizard__header">
                <x-admiro::icon name="user" class="ss-icon--tile" />
                <div class="ss-onboarding-wizard__heading">
                    <h2 class="ss-onboarding-wizard__title" id="ss-profile-title">{{ text('account.profile_panel') }}</h2>
                </div>
                <form class="ss-search ss-onboarding-picker__search ss-onboarding-wizard__search" role="search" method="GET" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::PROFILE)) }}">
                    <label class="ss-sr-only" for="ss-profile-search">{{ text('account.events_search_label') }}</label>
                    <details class="ss-search__menu ss-search__actions ss-search__quick" data-ss-dropdown>
                        <summary class="ss-search__menu-toggle" title="{{ text('account.quick_actions') }}">
                            <x-admiro::icon name="zap" class="ss-search__menu-icon" />
                            <span class="ss-sr-only">{{ text('account.quick_actions') }}</span>
                        </summary>
                        <div class="ss-search__menu-panel">
                            <p class="ss-search__menu-title">{{ text('account.quick_actions') }}</p>
                            <ul class="ss-account-menu__list">
                                <li><a class="ss-account-menu__link" href="#ss-profile-avatar" data-ss-dropdown-close><x-admiro::icon name="image" class="ss-account-menu__icon" />{{ text('account.avatar_upload') }}</a></li>
                                @foreach ($accountPages as $page)
                                    @unless ($page->current)
                                        <li><a class="ss-account-menu__link" href="{{ $page->url }}"><x-admiro::icon :name="$page->icon" class="ss-account-menu__icon" />{{ $page->label }}</a></li>
                                    @endunless
                                @endforeach
                            </ul>
                        </div>
                    </details>
                    <input class="ss-search__input" id="ss-profile-search" name="{{ $controller::SEARCH_FIELD }}" type="search" value="{{ $term ?? '' }}" placeholder="{{ text('account.events_search_placeholder') }}" autocomplete="off">
                    <button class="ss-search__send ss-onboarding-wizard__search-submit" type="submit" title="{{ text('layout.search_submit') }}">
                        <x-admiro::icon name="corner-down-left" class="ss-search__send-icon" />
                        <span class="ss-sr-only">{{ text('layout.search_submit') }}</span>
                    </button>
                </form>
            </div>

        <div class="ss-profile-layout">
            <div class="ss-profile-layout__main">
                <form method="POST" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::PROFILE_UPDATE)) }}">
                    @csrf
                    @method('PUT')
                    <x-admiro::folder-card id="profile-details" icon="user" :title="text('account.profile_details')" editable :editing="$editing" :edit-button="false">
                        <div class="ss-folder-card__preview ss-profile-preview">
                        <section class="ss-business-card ss-profile-card" aria-label="{{ text('account.profile_card') }}">
                            <x-admiro::avatar :name="$profile->displayName()" :image="$avatarUrl" :color="$profile->avatarColor()" size="lg" class="ss-profile-card__avatar" />
                            <span class="ss-profile-card__identity">
                                <span class="ss-profile-card__kicker">{{ text('account.profile_zone') }} · {{ $zone->name }}</span>
                                <span class="ss-profile-card__name">{{ $profile->displayName() }}</span>
                                <span class="ss-profile-card__line ss-number">{{ $profile->emailAddress() }}</span>
                                @if ($locales !== [])
                                    <span class="ss-profile-card__line ss-muted">{{ text('account.language') }}: {{ $languageName }}</span>
                                @endif
                                @if ($currentMembership !== null)
                                    <span class="ss-profile-card__line ss-muted">{{ $currentMembership['organization']->name }}@if ($currentMembership['roles'] !== []) · {{ implode(' · ', $currentMembership['roles']) }}@endif</span>
                                @endif
                                <span class="ss-profile-card__line ss-profile-card__tag ss-profile-card__tag--{{ $profile->avatarColor()->value }}"><x-admiro::icon name="tag" class="ss-profile-card__tag-icon" />{{ text('account.profile_label') }}<span class="ss-sr-only">: {{ $profile->avatarColor()->label() }}</span></span>
                            </span>
                            <button class="ss-icon-button ss-profile-card__edit" type="button" hidden title="{{ text_action('edit') }}" data-ss-edit-start><x-admiro::icon name="pencil" class="ss-icon-button__icon" /><span class="ss-sr-only">{{ text_action('edit') }}</span></button>
                        </section>
                        <div class="ss-profile-avatar" id="ss-profile-avatar">
                            <label class="ss-drop-zone ss-profile-avatar__zone" for="ss-profile-avatar-file" data-ss-file-drop-zone>
                                <x-admiro::icon name="image" class="ss-drop-zone__icon" />
                                <span class="ss-drop-zone__text">{{ text('account.avatar_drop') }}</span>
                                <span class="ss-drop-zone__hint">{{ text('account.avatar_formats', ['formats' => strtoupper(implode(', ', \Simplysmart\Admiro\Profile\AccountAvatar::EXTENSIONS)), 'size' => \Simplysmart\Admiro\Profile\AccountAvatar::MAX_KILOBYTES]) }}</span>
                                <input class="ss-drop-zone__input" id="ss-profile-avatar-file" name="{{ $avatarController::FILE }}" type="file" accept="{{ '.' . implode(',.', \Simplysmart\Admiro\Profile\AccountAvatar::EXTENSIONS) }}" form="ss-profile-avatar-form" required>
                            </label>
                            @error($avatarController::FILE) <p class="ss-field__error" role="alert">{{ $message }}</p> @enderror
                            <span class="ss-profile-avatar__actions">
                                <button class="ss-button ss-button--sm" type="submit" form="ss-profile-avatar-form" data-ss-autosubmit-fallback><x-admiro::icon name="upload" class="ss-button__icon" />{{ text('account.avatar_upload') }}</button>
                                @if ($avatarUrl !== null)
                                    <button class="ss-button ss-button--sm" type="submit" form="ss-profile-avatar-destroy"><x-admiro::icon name="trash" class="ss-button__icon" />{{ text('account.avatar_remove') }}</button>
                                @endif
                            </span>
                        </div>
                        </div>
                        <fieldset class="ss-form ss-fieldset ss-folder-card__form" data-ss-edit-fields>
                            <x-admiro::input id="profile-name" :name="$controller::NAME_FIELD" :label="text('account.name')" icon="user" :value="old($controller::NAME_FIELD, $profile->displayName())" autocomplete="name" :placeholder="text('placeholders.full_name')" :error="$errors->first($controller::NAME_FIELD)" required />
                            <x-admiro::input id="profile-email" :label="text('account.email')" icon="mail" type="email" :value="$profile->emailAddress()" :hint="text('account.email_hint')" readonly />
                            @if ($locales !== [])
                                <div class="ss-field">
                                    <label class="ss-field__label" for="profile-locale">{{ text('account.language') }}</label>
                                    <select class="ss-input" id="profile-locale" name="{{ $controller::LOCALE_FIELD }}" aria-describedby="profile-locale-hint">
                                        <option value="">{{ text('account.language_auto') }}</option>
                                        @foreach ($locales as $locale)
                                            <option value="{{ $locale }}" @selected(old($controller::LOCALE_FIELD, $currentLocale) === $locale)>{{ \Locale::getDisplayLanguage($locale, $locale) }}</option>
                                        @endforeach
                                    </select>
                                    <p class="ss-field__hint" id="profile-locale-hint">{{ text('account.language_hint') }}</p>
                                    @error($controller::LOCALE_FIELD) <p class="ss-field__error" role="alert">{{ $message }}</p> @enderror
                                </div>
                            @endif
                            <x-admiro::avatar-colors :name="$profile->displayName()" :current="$profile->avatarColor()" :field="$controller::COLOR_FIELD" />
                            @error($controller::COLOR_FIELD) <p class="ss-field__error" role="alert">{{ $message }}</p> @enderror
                        </fieldset>
                        <x-slot:footer>
                            <span class="ss-folder__count"><x-admiro::icon name="zones" class="ss-folder__count-icon" />{{ text('account.profile_zone') }} <span class="ss-badge">{{ $zone->name }}</span></span>
                        </x-slot:footer>
                    </x-admiro::folder-card>
                </form>
                <form id="ss-profile-avatar-form" method="POST" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::AVATAR_STORE)) }}" enctype="multipart/form-data" data-ss-autosubmit>
                    @csrf
                </form>
                @if ($avatarUrl !== null)
                    <form id="ss-profile-avatar-destroy" method="POST" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::AVATAR_DESTROY)) }}">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif

                @if ($organizations !== [])
                    <div class="ss-folders ss-profile-organizations">
                        <div class="ss-folders__tabs">
                            <h2 class="ss-folder__tab ss-folder__tab--title" id="ss-profile-organizations-title"><x-admiro::icon name="building" class="ss-folder__tab-icon" />{{ text('account.organizations_title') }}</h2>
                        </div>
                        <section class="ss-folder" id="ss-profile-organizations" aria-labelledby="ss-profile-organizations-title">
                            <div class="ss-folder__back">
                                <div class="ss-folder__body">
                                    <ul class="ss-list">
                                        @foreach ($organizations as $membership)
                                            <li class="ss-list__item">
                                                <span class="ss-list__main">
                                                    <span>{{ $membership['organization']->name }}</span>
                                                    <span class="ss-muted">{{ $membership['roles'] !== [] ? implode(' · ', $membership['roles']) : text('account.organization_no_roles') }}</span>
                                                </span>
                                                @if ($membership['current'])
                                                    <span class="ss-badge"><x-admiro::icon name="check" class="ss-badge__icon" />{{ text('account.organization_current') }}</span>
                                                @elseif (count($organizations) > 1)
                                                    <form method="POST" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::ORGANIZATION_SWITCH)) }}">
                                                        @csrf
                                                        <input type="hidden" name="{{ \Simplysmart\Admiro\Http\Controllers\Account\OrganizationSwitchController::FIELD }}" value="{{ $membership['organization']->token }}">
                                                        <button class="ss-button ss-button--sm" type="submit"><x-admiro::icon name="switch" class="ss-button__icon" />{{ text('account.organization_switch') }}</button>
                                                    </form>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <footer class="ss-folder__footer">
                                    <span class="ss-folder__count"><x-admiro::icon name="building" class="ss-folder__count-icon" />{{ text('account.organizations_title') }} <span class="ss-badge">{{ local_number(count($organizations)) }}</span></span>
                                </footer>
                            </div>
                        </section>
                    </div>
                @endif
            </div>

            <aside class="ss-profile-layout__aside" aria-labelledby="ss-profile-events-title">
                <div class="ss-folders">
                    <div class="ss-folders__tabs">
                        <h2 class="ss-folder__tab ss-folder__tab--title" id="ss-profile-events-title"><x-admiro::icon name="history" class="ss-folder__tab-icon" />{{ text('account.events_title') }}</h2>
                    </div>
                    <section class="ss-folder">
                        <div class="ss-folder__back">
                            <div class="ss-folder__body ss-folder__body--plain">
                                @if ($events->isEmpty())
                                    <p class="ss-muted">{{ $term !== null ? text('account.events_none_found', ['term' => $term]) : text('account.events_empty') }}</p>
                                @else
                                    <ol class="ss-profile-events">
                                        @foreach ($events as $event)
                                            <li class="ss-profile-events__item">
                                                <span class="ss-profile-events__name">{{ \Simplysmart\Admiro\View\AuditEventLabel::of($event->event, $zone) }}</span>
                                                <span class="ss-table__sub ss-number"><time datetime="{{ $event->occurred_at->toIso8601String() }}">{{ local_date($event->occurred_at, 'D MMM YYYY') }} {{ $event->occurred_at->format('H:i') }}</time>@if ($event->ip !== null) · {{ $event->ip }}@endif</span>
                                            </li>
                                        @endforeach
                                    </ol>
                                @endif
                            </div>
                            <footer class="ss-folder__footer">
                                <span class="ss-folder__count"><x-admiro::icon name="history" class="ss-folder__count-icon" />{{ text('account.events_count') }} <span class="ss-badge">{{ local_number($events->count()) }}</span></span>
                            </footer>
                        </div>
                    </section>
                </div>
            </aside>
        </div>
        </section>
    </x-admiro::account.nav>
</x-admiro::zone.layout>
