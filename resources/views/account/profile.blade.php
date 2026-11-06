{{-- W lewej kolumnie nawigacja stron konta (x-admiro::account.nav). Profil zalogowanego konta (ProfileController) w dwóch kolumnach (.ss-profile-layout; węziej jedna pod drugą). Lewa: podstawowy kontener stron konta (x-admiro::account.panel): ikona z dropdownem „Ostatnie zmiany” (zmiana profilu, ostatnie zdarzenie konta, konto od), tytuł „Profil konta” i w prawym górnym rogu wyszukiwarka zdarzeń konta (`q`, z błyskawicą szybkich akcji: zdjęcie awatara, pozostałe strony konta; okrągły Enter na końcu), a w nim teczka „Dane konta” w dwóch stanach (x-admiro::folder-card editable, js/edit-card.js): podgląd to wizytówka konta (.ss-business-card .ss-profile-card: duży awatar w kolorze konta, podpis strefy krojem mono, imię i nazwisko, e-mail, język interfejsu, bieżąca organizacja z rolami i etykieta — ikona etykiety z napisem w kolorze konta) (edit-button false — „Edytuj” stoi na pasku teczki nad treścią, slot toolbar, obok „Usuń awatar”, gdy zdjęcie jest), obok niej — na resztę szerokości i wysokość wizytówki — pole upuszczania zdjęcia awatara (.ss-drop-zone, js/file-drop.js; pole pliku powiązane atrybutem form z formularzem #ss-profile-avatar-form poza formularzem danych, wysyłanym od razu po wyborze — data-ss-autosubmit; „Usuń awatar” w stopce teczki, gdy zdjęcie jest), a po nim formularz — imię i nazwisko, e-mail tylko do odczytu, język interfejsu (gdy włączonych jest kilka) i kolor awatara — z „Zapisz” i „Anuluj”; po błędzie walidacji karta otwiera się od razu w edycji. W strefie z `teams` teczka „Moje organizacje” z rolami i przełączaniem. Prawa, poza kontenerem jako niezależny box: teczka „Zdarzenia konta” na jednolitym tle arkusza — ostatnie (z `q` pasujące do frazy) wpisy dziennika konta (AuditLog::forAccount(): logowania, PIN, urządzenia i działania konta) z czytelną nazwą, datą i godziną oraz IP, w stopce ich liczba. $profile: ZoneAccount, $colors: list<AvatarColor>, $locales: list<string> (puste = bez wyboru), $currentLocale: ?string, $organizations: list<array{organization: Organization, roles: list<string>, current: bool}>, $events: Collection<AuditEvent>, $term: ?string, $avatarUrl: ?string (null = bez zdjęcia, inicjały), $lastEvent: ?AuditEvent; $zone daje Core. --}}
@php
    $controller = \Simplysmart\Admiro\Http\Controllers\Account\ProfileController::class;
    $editing = $errors->hasAny([$controller::NAME_FIELD, $controller::LOCALE_FIELD, $controller::COLOR_FIELD]);
    $currentMembership = collect($organizations)->firstWhere('current', true);
    $accountPages = app(\Simplysmart\Admiro\Zones\ZoneSettingsMenu::class)->accountItems($zone);
    $avatarController = \Simplysmart\Admiro\Http\Controllers\Account\AvatarController::class;
    $quick = [
        ['url' => '#ss-profile-avatar', 'icon' => 'image', 'label' => text('account.avatar_upload'), 'close' => true],
        ...collect($accountPages)->reject(static fn ($page): bool => $page->current)->map(static fn ($page): array => ['url' => $page->url, 'icon' => $page->icon, 'label' => $page->label])->values()->all(),
    ];
    $languageName = $currentLocale !== null ? \Locale::getDisplayLanguage($currentLocale, $currentLocale) : text('account.language_auto');
@endphp
<x-admiro::zone.layout :title="text('account.profile_title')">
    <x-admiro::account.nav :zone="$zone">
        <div class="ss-profile-layout">
            <x-admiro::account.panel id="ss-profile" class="ss-profile ss-profile-layout__main" icon="user" :title="text('account.profile_panel')" :action="route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::PROFILE))" :term="$term" :search-label="text('account.events_search_label')" :search-placeholder="text('account.events_search_placeholder')" :quick="$quick" :info-title="text('account.changes_title')">
                <x-slot:info>
                    <dl class="ss-onboarding-wizard__facts">
                        <div class="ss-onboarding-wizard__fact">
                            <dt>{{ text('account.changes_profile') }}</dt>
                            <dd class="ss-number">@if ($profile->updated_at !== null)<time datetime="{{ $profile->updated_at->toIso8601String() }}">{{ local_date($profile->updated_at, 'D MMM YYYY') }} {{ $profile->updated_at->format('H:i') }}</time>@else<span class="ss-muted">{{ text('account.changes_none') }}</span>@endif</dd>
                        </div>
                        <div class="ss-onboarding-wizard__fact">
                            <dt>{{ text('account.changes_event') }}</dt>
                            <dd>@if ($lastEvent !== null){{ \Simplysmart\Admiro\View\AuditEventLabel::of($lastEvent->event, $zone) }} <span class="ss-table__sub ss-number"><time datetime="{{ $lastEvent->occurred_at->toIso8601String() }}">{{ local_date($lastEvent->occurred_at, 'D MMM YYYY') }} {{ $lastEvent->occurred_at->format('H:i') }}</time></span>@else<span class="ss-muted">{{ text('account.changes_none') }}</span>@endif</dd>
                        </div>
                        <div class="ss-onboarding-wizard__fact">
                            <dt>{{ text('account.changes_since') }}</dt>
                            <dd class="ss-number">@if ($profile->created_at !== null)<time datetime="{{ $profile->created_at->toIso8601String() }}">{{ local_date($profile->created_at, 'D MMM YYYY') }}</time>@else<span class="ss-muted">{{ text('account.changes_none') }}</span>@endif</dd>
                        </div>
                    </dl>
                </x-slot:info>
                <form method="POST" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::PROFILE_UPDATE)) }}">
                    @csrf
                    @method('PUT')
                    <x-admiro::folder-card id="profile-details" icon="user" :title="text('account.profile_details')" editable :editing="$editing" :edit-button="false">
                        <x-slot:toolbar>
                            <button class="ss-button ss-button--sm" type="button" hidden data-ss-edit-start><x-admiro::icon name="pencil" class="ss-button__icon" />{{ text_action('edit') }}</button>
                            @if ($avatarUrl !== null)
                                <button class="ss-button ss-button--sm ss-folder__toolbar-end" type="submit" form="ss-profile-avatar-destroy"><x-admiro::icon name="trash" class="ss-button__icon" />{{ text('account.avatar_remove') }}</button>
                            @endif
                        </x-slot:toolbar>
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
            </x-admiro::account.panel>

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
    </x-admiro::account.nav>
</x-admiro::zone.layout>
