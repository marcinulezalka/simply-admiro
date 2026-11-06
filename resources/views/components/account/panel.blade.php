{{-- Podstawowy kontener stron konta (profil, bezpieczeństwo) jak karta zadania kreatora (.ss-card .ss-onboarding-wizard__panel): w nagłówku ikona w kafelku — z slotem `info` przycisk dropdownu z informacjami (np. ostatnie zmiany; .ss-onboarding-wizard__info) —, tytuł i w prawym górnym rogu wyszukiwarka strony (GET na $action z polem `q`): na początku błyskawica z menu szybkich akcji ($quick), na końcu okrągły Enter; pod nagłówkiem treść (slot). id: string (prefiks id), title, icon, action: string, term: ?string (bieżąca fraza), searchLabel, searchPlaceholder: string, quick: list<array{url: string, icon: string, label: string, close?: bool}> (close — odnośnik do kotwicy na stronie zamyka menu), infoTitle: ?string (tytuł dropdownu). --}}
@props(['id', 'title', 'icon', 'action', 'term' => null, 'searchLabel', 'searchPlaceholder', 'quick' => [], 'infoTitle' => null])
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
    </div>

    {{ $slot }}
</section>
