{{-- Pasek layoutu Workspace (x-admiro::app.layout): konto z menu (pozycje konta, ustawienia, profile społecznościowe, wybór kontekstu, wylogowanie), globalna wyszukiwarka w stylu okna czatu i ramka narzędzi z zegarem i panelem bocznym. Layout rysuje go dwa razy: u góry (position=top — przyklejony do góry, menu i podpowiedzi otwierają się w dół, identyfikatory z prefiksem `ss-top-`) i w stopce (position=bottom — przyklejony do dołu, menu w górę; tylko on ma id #ss-context-switch, które otwierają odnośniki zmiany kontekstu). Propsy jak w x-admiro::app.layout. --}}
@props(['account' => null, 'contexts' => null, 'settings' => null, 'settingsUrl' => null, 'signOut' => null, 'search' => null, 'calendar' => null, 'notifications' => null, 'toasts' => null, 'shortcuts' => [], 'position' => 'bottom'])
@php
    $top = $position === 'top';
    $idPrefix = $top ? 'ss-top-' : 'ss-';
@endphp
<div class="ss-workspace-footer__bar">
    @if ($account !== null)
        @php($hasContexts = $contexts !== null && $contexts !== [])
        <details class="ss-account-menu ss-workspace-footer__account"@if ($hasContexts && ! $top) id="{{ \Simplysmart\Admiro\View\Navigation\NavigationItem::CONTEXT_SWITCH_ANCHOR }}"@endif data-ss-dropdown>
            <summary class="ss-workspace-footer__account-toggle">
                <x-admiro::avatar :name="$account['name']" :image="$account['image'] ?? null" :color="$account['color'] ?? null" :accent="! isset($account['color'])" size="sm" />
                <span class="ss-workspace-footer__account-text">
                    <span class="ss-workspace-footer__account-name">{{ $account['name'] }}</span>
                    @if (filled($account['identifier'] ?? null))
                        <span class="ss-workspace-footer__account-id">{{ $account['identifier'] }}</span>
                    @endif
                </span>
                <x-admiro::icon name="chevron-down" class="ss-workspace-footer__account-chevron" />
                <span class="ss-sr-only">{{ $account['label'] ?? text('account.menu') }}</span>
            </summary>
            <div @class(['ss-account-menu__panel', 'ss-workspace-footer__account-panel', 'ss-workspace-footer__account-panel--contexts' => $hasContexts])>
                <ul class="ss-account-menu__list">
                    @foreach ($account['items'] ?? [] as $item)
                        <li><a class="ss-account-menu__link" href="{{ $item->url }}" @if ($item->current) aria-current="page" @endif><x-admiro::icon :name="$item->icon" class="ss-account-menu__icon" />{{ $item->label }}</a></li>
                    @endforeach
                    @if (($settingsUrl ?? $settings?->url) !== null)
                        <li><a class="ss-account-menu__link" href="{{ $settingsUrl ?? $settings?->url }}"><x-admiro::icon name="settings" class="ss-account-menu__icon" />{{ text('layout.settings') }}</a></li>
                    @endif
                    @foreach ($account['social'] ?? [] as $link)
                        <li><a class="ss-account-menu__link" href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"><x-admiro::icon :name="$link['icon']" class="ss-account-menu__icon" />{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
                @if ($hasContexts)
                    <div class="ss-workspace-footer__contexts">
                        <x-admiro::app.context-list :contexts="$contexts" :title="false" />
                    </div>
                @endif
                @if ($signOut !== null)
                    <form class="ss-workspace-footer__sign-out" method="POST" action="{{ $signOut }}">
                        @csrf
                        <button class="ss-account-menu__link" type="submit"><x-admiro::icon name="log-out" class="ss-account-menu__icon" />{{ text('sign_in.sign_out') }}</button>
                    </form>
                @endif
            </div>
        </details>
    @endif
    <div class="ss-workspace-footer__search">
        @if ($search !== null)
            <x-admiro::app.search :search="$search" compose :id-prefix="$idPrefix" />
        @endif
    </div>
    <div class="ss-workspace-footer__tools">
        @if ($calendar !== null)
            <x-admiro::app.calendar :id-prefix="$idPrefix" :calendar="$calendar" :notifications="$notifications" :toasts="$toasts" :settings-url="collect($shortcuts)->first(static fn ($item): bool => $item->icon === 'settings')?->url ?? $settingsUrl ?? $settings?->url" />
        @endif
    </div>
</div>
