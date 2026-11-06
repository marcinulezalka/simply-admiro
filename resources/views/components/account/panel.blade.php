{{-- Podstawowy kontener stron konta (profil, bezpieczeństwo, wygląd) jak karta zadania kreatora (.ss-card .ss-onboarding-wizard__panel): w nagłówku ikona w kafelku — z slotem `info` przycisk dropdownu z informacjami (np. ostatnie zmiany; .ss-onboarding-wizard__info) —, tytuł i — z $action — w prawym górnym rogu wyszukiwarka strony (GET na $action z polem `q`): na początku błyskawica z menu szybkich akcji ($quick), na końcu okrągły Enter; pod nagłówkiem treść (slot), a w stopce od lewej, bez etykiet, przyciski z ikonami pozostałych stron konta (Zones\ZoneSettingsMenu::accountItems() bez bieżącej; nazwa w podpowiedzi i dla czytników ekranu) i wylogowania — jak przyciski zadań w stopce kreatora. id: string (prefiks id), zone: ZoneDefinition (komponent nie widzi zmiennych widoku), title, icon, action: ?string (null — bez wyszukiwarki), term: ?string (bieżąca fraza), searchLabel, searchPlaceholder: string, quick: list<array{url: string, icon: string, label: string, close?: bool}> (close — odnośnik do kotwicy na stronie zamyka menu), infoTitle: ?string (tytuł dropdownu). --}}
@props(['id', 'zone', 'title', 'icon', 'action' => null, 'term' => null, 'searchLabel' => null, 'searchPlaceholder' => null, 'quick' => [], 'infoTitle' => null])
@php($sections = collect(app(\Simplysmart\Admiro\Zones\ZoneSettingsMenu::class)->accountItems($zone))->reject(static fn ($item): bool => $item->current)->values())
<section {{ $attributes->class(['ss-card', 'ss-onboarding-wizard__panel', 'ss-account-panel']) }} aria-labelledby="{{ $id }}-title">
    <div class="ss-onboarding-wizard__header">
        @isset($info)
            <details class="ss-search__menu ss-onboarding-wizard__info" data-ss-dropdown>
                <summary class="ss-onboarding-wizard__info-toggle" title="{{ $infoTitle ?? $title }}">
                    <x-admiro::icon :name="$icon" class="ss-icon--tile" />
                    <span class="ss-sr-only">{{ $infoTitle ?? $title }}</span>
                </summary>
                <div class="ss-search__menu-panel ss-onboarding-wizard__info-panel">
                    <p class="ss-search__menu-title">{{ $infoTitle ?? $title }}</p>
                    {{ $info }}
                </div>
            </details>
        @else
            <x-admiro::icon :name="$icon" class="ss-icon--tile" />
        @endisset
        <div class="ss-onboarding-wizard__heading">
            <h2 class="ss-onboarding-wizard__title" id="{{ $id }}-title">{{ $title }}</h2>
        </div>
        @if ($action !== null)
        <form class="ss-search ss-onboarding-picker__search ss-onboarding-wizard__search" role="search" method="GET" action="{{ $action }}">
            <label class="ss-sr-only" for="{{ $id }}-search">{{ $searchLabel }}</label>
            @if ($quick !== [])
                <details class="ss-search__menu ss-search__actions ss-search__quick" data-ss-dropdown>
                    <summary class="ss-search__menu-toggle" title="{{ text('account.quick_actions') }}">
                        <x-admiro::icon name="zap" class="ss-search__menu-icon" />
                        <span class="ss-sr-only">{{ text('account.quick_actions') }}</span>
                    </summary>
                    <div class="ss-search__menu-panel">
                        <p class="ss-search__menu-title">{{ text('account.quick_actions') }}</p>
                        <ul class="ss-account-menu__list">
                            @foreach ($quick as $item)
                                <li><a class="ss-account-menu__link" href="{{ $item['url'] }}"@if ($item['close'] ?? false) data-ss-dropdown-close @endif><x-admiro::icon :name="$item['icon']" class="ss-account-menu__icon" />{{ $item['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </details>
            @endif
            <input class="ss-search__input" id="{{ $id }}-search" name="q" type="search" value="{{ $term ?? '' }}" placeholder="{{ $searchPlaceholder }}" autocomplete="off">
            <button class="ss-search__send ss-onboarding-wizard__search-submit" type="submit" title="{{ text('layout.search_submit') }}">
                <x-admiro::icon name="corner-down-left" class="ss-search__send-icon" />
                <span class="ss-sr-only">{{ text('layout.search_submit') }}</span>
            </button>
        </form>
        @endif
    </div>

    {{ $slot }}

    <div class="ss-onboarding-wizard__footer">
        <nav class="ss-onboarding-wizard__tasks" aria-label="{{ text('account.menu') }}">
            @foreach ($sections as $section)
                <a class="ss-icon-button ss-onboarding-wizard__task-link ss-onboarding-wizard__task-link--done" href="{{ $section->url }}" title="{{ $section->label }}"><x-admiro::icon :name="$section->icon" class="ss-icon-button__icon" /><span class="ss-sr-only">{{ $section->label }}</span></a>
            @endforeach
            <form method="POST" action="{{ route($zone->routeName('auth.logout')) }}">
                @csrf
                <button class="ss-icon-button ss-onboarding-wizard__task-link ss-onboarding-wizard__task-link--done" type="submit" title="{{ text('sign_in.sign_out') }}"><x-admiro::icon name="log-out" class="ss-icon-button__icon" /><span class="ss-sr-only">{{ text('sign_in.sign_out') }}</span></button>
            </form>
        </nav>
    </div>
</section>
