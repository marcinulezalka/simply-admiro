{{-- W lewej kolumnie nawigacja stron konta (x-admiro::account.nav). Profil zalogowanego konta (ProfileController) w dwóch kolumnach treści (.ss-profile-layout; węziej jedna pod drugą). Główna: wizytówka konta (.ss-business-card .ss-profile-card: duży awatar w kolorze konta, podpis strefy krojem mono, imię i nazwisko, e-mail, język interfejsu i bieżąca organizacja z rolami), pod nią teczka „Dane konta” w dwóch stanach (x-admiro::folder-card editable, js/edit-card.js): podgląd danych i ołówek „Edytuj”, a po nim formularz — imię i nazwisko, e-mail tylko do odczytu, język interfejsu (gdy włączonych jest kilka) i kolor awatara — z „Zapisz” i „Anuluj”; po błędzie walidacji karta otwiera się od razu w edycji. W strefie z `teams` teczka „Moje organizacje” z rolami i przełączaniem. Prawa: teczka „Zdarzenia konta” — ostatnie wpisy dziennika konta (AuditLog::forAccount(): logowania, PIN, urządzenia i działania konta) z czytelną nazwą, datą i godziną oraz IP, w stopce ich liczba. $profile: ZoneAccount, $colors: list<AvatarColor>, $locales: list<string> (puste = bez wyboru), $currentLocale: ?string, $organizations: list<array{organization: Organization, roles: list<string>, current: bool}>, $events: Collection<AuditEvent>; $zone daje Core. --}}
@php
    $controller = \Simplysmart\Admiro\Http\Controllers\Account\ProfileController::class;
    $editing = $errors->hasAny([$controller::NAME_FIELD, $controller::LOCALE_FIELD, $controller::COLOR_FIELD]);
    $currentMembership = collect($organizations)->firstWhere('current', true);
    $languageName = $currentLocale !== null ? \Locale::getDisplayLanguage($currentLocale, $currentLocale) : text('account.language_auto');
@endphp
<x-admiro::zone.layout :title="text('account.profile_title')">
    <x-admiro::account.nav :zone="$zone">
        <div class="ss-profile-layout">
            <div class="ss-profile-layout__main">
                <section class="ss-business-card ss-profile-card" aria-label="{{ text('account.profile_card') }}">
                    <x-admiro::avatar :name="$profile->displayName()" :color="$profile->avatarColor()" size="lg" class="ss-profile-card__avatar" />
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
                    </span>
                </section>

                <form method="POST" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::PROFILE_UPDATE)) }}">
                    @csrf
                    @method('PUT')
                    <x-admiro::folder-card id="profile-details" icon="user" :title="text('account.profile_details')" editable :editing="$editing">
                        <div class="ss-folder-card__preview ss-preview">
                            <p class="ss-preview__title">{{ $profile->displayName() }}</p>
                            <ul class="ss-preview__facts">
                                <li><span class="ss-preview__fact-label">{{ text('account.email') }}</span> <span class="ss-number">{{ $profile->emailAddress() }}</span></li>
                                @if ($locales !== [])
                                    <li><span class="ss-preview__fact-label">{{ text('account.language') }}</span> {{ $languageName }}</li>
                                @endif
                                <li class="ss-profile__color"><span class="ss-preview__fact-label">{{ text('account.profile_avatar') }}</span> <x-admiro::avatar :name="$profile->displayName()" :color="$profile->avatarColor()" size="sm" /> {{ $profile->avatarColor()->label() }}</li>
                            </ul>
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
                            <div class="ss-folder__body">
                                @if ($events->isEmpty())
                                    <p class="ss-muted">{{ text('account.events_empty') }}</p>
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
