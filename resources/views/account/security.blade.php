{{-- W lewej kolumnie nawigacja stron konta (x-admiro::account.nav). Bezpieczeństwo zalogowanego konta (SecurityController) w podstawowym kontenerze stron konta (x-admiro::account.panel: ikona z dropdownem ostatnich zmian — ostatnie zdarzenie, adres awaryjny, liczba zaufanych urządzeń —, tytuł i wyszukiwarka historii konta `q` z szybkimi akcjami — zakładki strony i pozostałe strony konta; z frazą wybrana jest zakładka „Historia”), w nim teczki z zakładkami (.ss-folders, js/tabs.js; zakładkę wybiera kotwica sekcji z przekierowania kontrolera — #pin, #recovery, #devices, #lock — a po błędzie walidacji adresu awaryjnego serwer): „PIN” — w arkuszu wysłanie kodu i zmiana PIN-u (kod z e-maila, obecny i nowy PIN w zakresie strefy; x-admiro::pin-field z klawiaturą ekranową); „Adres awaryjny” — zapasowy e-mail do resetu PIN-u (kod na nowy adres, potwierdzenie, usunięcie; $recoveryEmail, $pendingRecoveryEmail: ?string); „Zaufane urządzenia” (gdy strefa je ma) z odwołaniem pojedynczo i wszystkich, w stopce ich liczba; „Wyloguj wszędzie” — zamknięcie sesji na wszystkich urządzeniach; „Historia” — ostatnie zdarzenia konta (Queries\Audit\AccountHistory, bez adresów IP; z `q` pasujące do frazy); na końcu niebieska zakładka „Wiki” (x-admiro::folder-wiki-tab, x-admiro::folder-wiki) z objaśnieniami zamiast tekstów na paskach i w arkuszach: zasady logowania strefy (zakres PIN-u, kod z e-maila przy każdym logowaniu albo tylko na nowym urządzeniu) i opisy PIN-u, adresu awaryjnego, urządzeń, wylogowania wszędzie i historii. Arkusze formularzy na białej karcie (.ss-security__sheet). $currentPinLength, $pinLength: Auth\PinLength; $codeLength: int; $devices: ?list<Auth\Devices\TrustedDeviceRecord> (null = strefa bez zaufanych urządzeń); $currentSelector: ?string; $history: Collection<int, Models\AuditEvent>, $lastEvent: ?Models\AuditEvent, $term: ?string; $zone daje Core. --}}
@php
    $routes = \Simplysmart\Admiro\Http\AccountRoutes::class;
    $codeField = static fn (string $id, string $name, string $label, string $type, string $autocomplete, int $min, int $max, bool $keypad = true) => compact('id', 'name', 'label', 'type', 'autocomplete', 'min', 'max', 'keypad');
    $pinFields = [
        $codeField('security-current-pin', 'current_pin', text('account.current_pin'), 'password', 'current-password', $currentPinLength->min, $currentPinLength->max),
        $codeField('security-code', 'code', text('sign_in.code'), 'text', 'one-time-code', $codeLength, $codeLength, false),
        $codeField('security-pin', 'pin', text('account.new_pin'), 'password', 'new-password', $pinLength->min, $pinLength->max),
        $codeField('security-pin-confirmation', 'pin_confirmation', text('sign_in.pin_confirmation'), 'password', 'new-password', $pinLength->min, $pinLength->max),
    ];
    $historyKey = \Simplysmart\Admiro\Http\Controllers\Account\SecurityController::SECTION_HISTORY;
    $open = match (true) {
        $errors->hasAny(['recovery_email', 'recovery_code']) => $routes::SECTION_RECOVERY,
        $term !== null => $historyKey,
        default => $routes::SECTION_PIN,
    };
    $tabs = array_filter([
        $routes::SECTION_PIN => ['icon' => 'lock', 'title' => text('account.pin_title')],
        $routes::SECTION_RECOVERY => ['icon' => 'mail', 'title' => text('account.recovery.title')],
        $routes::SECTION_DEVICES => $devices !== null ? ['icon' => 'smartphone', 'title' => text('account.devices_title')] : null,
        $routes::SECTION_LOCK => ['icon' => 'log-out', 'title' => text('account.sign_out_everywhere')],
        $historyKey => ['icon' => 'history', 'title' => text('account.history.title')],
    ]);
    $quick = [
        ...array_map(static fn (string $key, array $tab): array => ['url' => '#' . $key, 'icon' => $tab['icon'], 'label' => $tab['title'], 'close' => true], array_keys($tabs), $tabs),
        ...collect(app(\Simplysmart\Admiro\Zones\ZoneSettingsMenu::class)->accountItems($zone))->reject(static fn ($page): bool => $page->current)->map(static fn ($page): array => ['url' => $page->url, 'icon' => $page->icon, 'label' => $page->label])->values()->all(),
    ];
    $wiki = array_filter([
        ['icon' => 'shield-check', 'title' => text('account.sign_in_policy_title'), 'text' => text($devices === null ? 'account.sign_in_policy_always' : 'account.sign_in_policy_devices', ['min' => $pinLength->min, 'max' => $pinLength->max])],
        ['icon' => 'lock', 'title' => text('account.pin_title'), 'text' => text('account.pin_intro', ['min' => $pinLength->min, 'max' => $pinLength->max])],
        ['icon' => 'mail', 'title' => text('account.recovery.title'), 'text' => text('account.recovery.intro')],
        $devices !== null ? ['icon' => 'smartphone', 'title' => text('account.devices_title'), 'text' => text('account.devices_hint')] : null,
        ['icon' => 'log-out', 'title' => text('account.sign_out_everywhere'), 'text' => text('account.sign_out_everywhere_hint')],
        ['icon' => 'history', 'title' => text('account.history.title'), 'text' => text('account.history.lead')],
    ]);
@endphp
<x-admiro::zone.layout :title="text('account.security_title')">
    <x-admiro::account.nav :zone="$zone">
        <x-admiro::account.panel :zone="$zone" id="ss-security" class="ss-security-panel" icon="shield-check" :title="text('account.security_title')" :action="route($zone->routeName($routes::SECURITY))" :term="$term" :search-label="text('account.history_search_label')" :search-placeholder="text('account.events_search_placeholder')" :quick="$quick" :info-title="text('account.changes_title')">
            <x-slot:info>
                <dl class="ss-onboarding-wizard__facts">
                    <div class="ss-onboarding-wizard__fact">
                        <dt>{{ text('account.changes_event') }}</dt>
                        <dd>@if ($lastEvent !== null){{ \Simplysmart\Admiro\Queries\Audit\AccountHistory::label($lastEvent) }} <span class="ss-table__sub ss-number"><time datetime="{{ $lastEvent->occurred_at->toIso8601String() }}">{{ local_date($lastEvent->occurred_at, 'D MMM YYYY') }} {{ $lastEvent->occurred_at->format('H:i') }}</time></span>@else<span class="ss-muted">{{ text('account.changes_none') }}</span>@endif</dd>
                    </div>
                    <div class="ss-onboarding-wizard__fact">
                        <dt>{{ text('account.recovery.title') }}</dt>
                        <dd>{{ $recoveryEmail ?? text('account.recovery.none') }}</dd>
                    </div>
                    @if ($devices !== null)
                        <div class="ss-onboarding-wizard__fact">
                            <dt>{{ text('account.devices_title') }}</dt>
                            <dd class="ss-number">{{ local_number(count($devices)) }}</dd>
                        </div>
                    @endif
                </dl>
            </x-slot:info>
        <div class="ss-folders ss-security" data-ss-tabs>
            <div class="ss-folders__tabs" role="tablist" aria-label="{{ text('account.security_title') }}" hidden data-ss-tabs-list>
                @foreach ($tabs as $key => ['icon' => $icon, 'title' => $title])
                    <button class="ss-folder__tab" type="button" role="tab" id="security-{{ $key }}-title" aria-controls="{{ $key }}" aria-selected="{{ $open === $key ? 'true' : 'false' }}" data-ss-tab><x-admiro::icon :name="$icon" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ $title }}</span></button>
                @endforeach
                <x-admiro::folder-wiki-tab id="security" />
            </div>

            <section class="ss-folder" id="{{ $routes::SECTION_PIN }}" role="tabpanel" aria-labelledby="security-{{ $routes::SECTION_PIN }}-title" data-ss-tab-panel>
                <div class="ss-folder__back">
                    <div class="ss-folder__body">
                        <div class="ss-security__sheet">
                            <form method="POST" action="{{ route($zone->routeName($routes::PIN_CODE)) }}">
                                @csrf
                                <button class="ss-button" type="submit"><x-admiro::icon name="mail" class="ss-button__icon" />{{ text('account.send_code') }}</button>
                            </form>
                            <form class="ss-form" method="POST" action="{{ route($zone->routeName($routes::PIN_UPDATE)) }}">
                                @csrf
                                @method('PUT')
                                @foreach ($pinFields as $field)
                                    <x-admiro::pin-field :id="$field['id']" :name="$field['name']" :label="$field['label']" :type="$field['type']" :autocomplete="$field['autocomplete']" :min="$field['min']" :max="$field['max']" :keypad="$field['keypad']" :error="$errors->first($field['name'])" />
                                @endforeach
                                <div class="ss-form-actions">
                                    <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="lock" class="ss-button__icon" />{{ text_action('save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <footer class="ss-folder__footer">
                        <span class="ss-folder__count"><x-admiro::icon name="lock" class="ss-folder__count-icon" />{{ text('account.pin_length', ['min' => $pinLength->min, 'max' => $pinLength->max]) }}</span>
                    </footer>
                </div>
            </section>

            <section class="ss-folder" id="{{ $routes::SECTION_RECOVERY }}" role="tabpanel" aria-labelledby="security-{{ $routes::SECTION_RECOVERY }}-title" data-ss-tab-panel>
                <div class="ss-folder__back">
                    <div class="ss-folder__body">
                        <div class="ss-security__sheet">
                            @if ($recoveryEmail !== null)
                                <div class="ss-list__item">
                                    <span class="ss-list__main"><span>{{ $recoveryEmail }}</span><span class="ss-muted">{{ text('account.recovery.current') }}</span></span>
                                    <form method="POST" action="{{ route($zone->routeName($routes::RECOVERY_EMAIL_DESTROY)) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ss-button" type="submit"><x-admiro::icon name="trash" class="ss-button__icon" />{{ text_action('delete') }}</button>
                                    </form>
                                </div>
                            @endif
                            <form class="ss-form" method="POST" action="{{ route($zone->routeName($routes::RECOVERY_EMAIL_CODE)) }}">
                                @csrf
                                <x-admiro::input id="security-recovery-email" name="recovery_email" type="email" :label="$recoveryEmail === null ? text('account.recovery.email') : text('account.recovery.new_email')" icon="mail" :value="old('recovery_email', $pendingRecoveryEmail)" :placeholder="text('placeholders.email')" :error="$errors->first('recovery_email')" required maxlength="255" autocomplete="email" />
                                <div class="ss-form-actions">
                                    <button class="ss-button" type="submit"><x-admiro::icon name="mail" class="ss-button__icon" />{{ text('account.send_code') }}</button>
                                </div>
                            </form>
                            @if ($pendingRecoveryEmail !== null)
                                <form class="ss-form" method="POST" action="{{ route($zone->routeName($routes::RECOVERY_EMAIL_UPDATE)) }}">
                                    @csrf
                                    @method('PUT')
                                    <p class="ss-muted">{{ text('account.recovery.code_hint', ['email' => $pendingRecoveryEmail]) }}</p>
                                    <x-admiro::pin-field id="security-recovery-code" name="recovery_code" :label="text('sign_in.code')" type="text" autocomplete="one-time-code" :min="$codeLength" :max="$codeLength" :keypad="false" :error="$errors->first('recovery_code')" />
                                    <div class="ss-form-actions">
                                        <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="check" class="ss-button__icon" />{{ text('account.recovery.confirm') }}</button>
                                    </div>
                                </form>
                            @elseif ($errors->has('recovery_code'))
                                <p class="ss-notice" role="alert"><x-admiro::icon name="alert-triangle" /> {{ $errors->first('recovery_code') }}</p>
                            @endif
                        </div>
                    </div>
                    <footer class="ss-folder__footer">
                        <span class="ss-folder__count"><x-admiro::icon name="mail" class="ss-folder__count-icon" />{{ $recoveryEmail ?? text('account.recovery.none') }}</span>
                    </footer>
                </div>
            </section>

            @if ($devices !== null)
                <section class="ss-folder ss-security-lock" id="{{ $routes::SECTION_DEVICES }}" role="tabpanel" aria-labelledby="security-{{ $routes::SECTION_DEVICES }}-title" data-ss-tab-panel>
                    <div class="ss-folder__back">
                        @if ($devices !== [])
                        <div class="ss-folder__toolbar">
                                <form class="ss-folder__toolbar-end" method="POST" action="{{ route($zone->routeName($routes::DEVICES_REVOKE_ALL)) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ss-button ss-button--sm" type="submit">{{ text('account.devices_revoke_all') }}</button>
                                </form>
                        </div>
                        @endif
                        <div class="ss-folder__body">
                            @if ($devices === [])
                                <p class="ss-muted">{{ text('account.devices_empty') }}</p>
                            @else
                                <ul class="ss-list ss-security__sheet">
                                    @foreach ($devices as $device)
                                        <li class="ss-list__item">
                                            <span class="ss-list__main">
                                                <span>{{ $device->name }} @if ($device->selector === $currentSelector)<span class="ss-badge">{{ text('account.this_device') }}</span>@endif</span>
                                                <span class="ss-muted">{{ text('account.device_last_used') }}: {{ local_date($device->lastUsedAt ?? $device->createdAt, 'L LT') }} · {{ text('account.device_expires') }}: {{ local_date($device->expiresAt) }}</span>
                                            </span>
                                            <form method="POST" action="{{ route($zone->routeName($routes::DEVICES_REVOKE), ['device' => $device->token]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="ss-button ss-button--sm" type="submit">{{ text('account.device_revoke') }}</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        <footer class="ss-folder__footer">
                            <span class="ss-folder__count"><x-admiro::icon name="smartphone" class="ss-folder__count-icon" />{{ text('account.devices_title') }} <span class="ss-badge">{{ local_number(count($devices)) }}</span></span>
                        </footer>
                    </div>
                </section>
            @endif

            <section class="ss-folder ss-security-lock" id="{{ $routes::SECTION_LOCK }}" role="tabpanel" aria-labelledby="security-{{ $routes::SECTION_LOCK }}-title" data-ss-tab-panel>
                <div class="ss-folder__back">
                    <div class="ss-folder__body">
                        <div class="ss-security__sheet">
                            <form method="POST" action="{{ route($zone->routeName($routes::SIGN_OUT_EVERYWHERE)) }}">
                                @csrf
                                @method('DELETE')
                                <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="log-out" class="ss-button__icon" />{{ text('account.sign_out_everywhere') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <section class="ss-folder" id="{{ $historyKey }}" role="tabpanel" aria-labelledby="security-history-title" data-ss-tab-panel>
                <div class="ss-folder__back">
                    <div class="ss-folder__body">
                        @if ($history->isEmpty())
                            <p class="ss-muted">{{ $term !== null ? text('account.events_none_found', ['term' => $term]) : text('account.history.empty') }}</p>
                        @else
                            <div class="ss-table-wrap">
                                <table class="ss-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">{{ text('account.history.when') }}</th>
                                            <th scope="col">{{ text('account.history.event') }}</th>
                                            <th scope="col">{{ text('account.history.detail') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($history as $entry)
                                            <tr>
                                                <td class="ss-table__number">{{ local_date($entry->occurred_at, 'L LT') }}</td>
                                                <td><span class="ss-badge">{{ \Simplysmart\Admiro\Queries\Audit\AccountHistory::label($entry) }}</span></td>
                                                <td>{{ \Simplysmart\Admiro\Queries\Audit\AccountHistory::detail($entry) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                    <footer class="ss-folder__footer">
                        <span class="ss-folder__count"><x-admiro::icon name="history" class="ss-folder__count-icon" />{{ text('account.events_count') }} <span class="ss-badge">{{ local_number($history->count()) }}</span></span>
                    </footer>
                </div>
            </section>

            <x-admiro::folder-wiki id="security">
                <dl class="ss-security-wiki">
                    @foreach ($wiki as $entry)
                        <div class="ss-security-wiki__item">
                            <dt class="ss-security-wiki__title"><x-admiro::icon :name="$entry['icon']" class="ss-security-wiki__icon" />{{ $entry['title'] }}</dt>
                            <dd class="ss-security-wiki__text">{{ $entry['text'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-admiro::folder-wiki>
        </div>
        </x-admiro::account.panel>
    </x-admiro::account.nav>
</x-admiro::zone.layout>
