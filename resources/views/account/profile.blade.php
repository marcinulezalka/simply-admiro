{{-- W lewej kolumnie nawigacja stron konta (x-admiro::account.nav). Profil zalogowanego konta (ProfileController) w teczkach (.ss-folders, js/tabs.js): „Dane konta” — na pasku awatar z imieniem i nazwiskiem i adresem e-mail, w arkuszu imię i nazwisko, adres e-mail tylko do odczytu i język interfejsu (gdy włączonych jest kilka), w stopce strefa — i „Wygląd” — kolor awatara z podglądem —; obie teczki to jeden formularz (.ss-folders__form, display: contents) z przyciskiem zapisu w każdym arkuszu, a po błędzie koloru wybrana jest teczka wyglądu. W strefie z `teams` trzecia teczka „Organizacje” poza formularzem (własne formularze przełączania): organizacje konta z rolami, bieżąca z plakietką, pozostałe z przełącznikiem, w stopce ich liczba. $profile: ZoneAccount, $colors: list<AvatarColor>, $locales: list<string> (puste = bez wyboru), $currentLocale: ?string, $organizations: list<array{organization: Organization, roles: list<string>, current: bool}>; $zone daje Core. --}}
@php
    $controller = \Simplysmart\Admiro\Http\Controllers\Account\ProfileController::class;
    $appearanceOpen = $errors->has($controller::COLOR_FIELD) && ! $errors->hasAny([$controller::NAME_FIELD, $controller::LOCALE_FIELD]);
@endphp
<x-admiro::zone.layout :title="text('account.profile_title')">
    <x-admiro::account.nav :zone="$zone">
    <div class="ss-folders ss-profile" data-ss-tabs>
        <div class="ss-folders__tabs" role="tablist" aria-label="{{ text('account.profile_title') }}" hidden data-ss-tabs-list>
            <button class="ss-folder__tab" type="button" role="tab" id="ss-profile-details-title" aria-controls="ss-profile-details" aria-selected="{{ $appearanceOpen ? 'false' : 'true' }}" data-ss-tab><x-admiro::icon name="user" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('account.profile_details') }}</span></button>
            <button class="ss-folder__tab" type="button" role="tab" id="ss-profile-appearance-title" aria-controls="ss-profile-appearance" aria-selected="{{ $appearanceOpen ? 'true' : 'false' }}" data-ss-tab><x-admiro::icon name="palette" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('account.profile_appearance') }}</span></button>
            @if ($organizations !== [])
                <button class="ss-folder__tab" type="button" role="tab" id="ss-profile-organizations-title" aria-controls="ss-profile-organizations" aria-selected="false" data-ss-tab><x-admiro::icon name="building" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('account.organizations_title') }}</span></button>
            @endif
        </div>

        <form class="ss-folders__form" method="POST" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::PROFILE_UPDATE)) }}">
            @csrf
            @method('PUT')

            <section class="ss-folder" id="ss-profile-details" role="tabpanel" aria-labelledby="ss-profile-details-title" data-ss-tab-panel>
                <div class="ss-folder__back">
                    <div class="ss-folder__toolbar">
                        <span class="ss-person">
                            <x-admiro::avatar :name="$profile->displayName()" :color="$profile->avatarColor()" />
                            <span class="ss-person__text">
                                <strong>{{ $profile->displayName() }}</strong>
                                <span class="ss-muted">{{ $profile->emailAddress() }}</span>
                            </span>
                        </span>
                    </div>
                    <div class="ss-folder__body">
                        <div class="ss-form ss-profile__sheet">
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
                            <div class="ss-form-actions">
                                <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="check" class="ss-button__icon" />{{ text_action('save') }}</button>
                            </div>
                        </div>
                    </div>
                    <footer class="ss-folder__footer">
                        <span class="ss-folder__count"><x-admiro::icon name="zones" class="ss-folder__count-icon" />{{ text('account.profile_zone') }} <span class="ss-badge">{{ $zone->name }}</span></span>
                    </footer>
                </div>
            </section>

            <section class="ss-folder" id="ss-profile-appearance" role="tabpanel" aria-labelledby="ss-profile-appearance-title" data-ss-tab-panel>
                <div class="ss-folder__back">
                    <div class="ss-folder__toolbar">
                        <span class="ss-muted">{{ text('account.profile_appearance_hint') }}</span>
                    </div>
                    <div class="ss-folder__body">
                        <div class="ss-form ss-profile__sheet">
                            <x-admiro::avatar-colors :name="$profile->displayName()" :current="$profile->avatarColor()" :field="$controller::COLOR_FIELD" />
                            @error($controller::COLOR_FIELD) <p class="ss-field__error" role="alert">{{ $message }}</p> @enderror
                            <div class="ss-form-actions">
                                <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="check" class="ss-button__icon" />{{ text_action('save') }}</button>
                            </div>
                        </div>
                    </div>
                    <footer class="ss-folder__footer">
                        <span class="ss-folder__count"><x-admiro::avatar :name="$profile->displayName()" :color="$profile->avatarColor()" size="sm" />{{ text('account.profile_avatar') }}</span>
                    </footer>
                </div>
            </section>
        </form>

        @if ($organizations !== [])
            <section class="ss-folder" id="ss-profile-organizations" role="tabpanel" aria-labelledby="ss-profile-organizations-title" data-ss-tab-panel>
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
        @endif
    </div>
    </x-admiro::account.nav>
</x-admiro::zone.layout>
