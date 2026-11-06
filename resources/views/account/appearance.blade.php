{{-- Personalizacja (trasa account.appearance, Route::view) jak profil i bezpieczeństwo: w lewej kolumnie nawigacja stron konta (x-admiro::account.nav), w podstawowym kontenerze stron konta (x-admiro::account.panel, bez wyszukiwarki; ikona z dropdownem „Zapis wyborów” — gdzie trafiają wybory i, gdy strefa zapisuje wygląd w koncie, „Przywróć domyślny wygląd”) teczki z zakładkami (.ss-folders, js/tabs.js; kotwica #theme, #accessibility, #layout, #palette, #font wybiera zakładkę): „Motyw” — jasny albo ciemny (x-admiro::theme-toggle); „Dostępność WCAG” — wysoki kontrast (czerń na bieli, żółty na czarnym) i rozmiar tekstu A / AA / AAA (x-admiro::preference-toggle, View\AppearanceChoices); „Szerokość treści”; „Kolorystyka” (gdy strefa ma `palettes`, x-admiro::palette-switch); „Krój pisma” (gdy strefa ma `font_styles`); na końcu niebieska zakładka „Wiki” (x-admiro::folder-wiki-tab, x-admiro::folder-wiki) z osobnymi wpisami słownika (Wiki\Wiki, x-admiro::wiki-tip) zamiast podpowiedzi na kartach. Opcje stoją na białym arkuszu (.ss-security__sheet), w stopce każdej teczki informacja, że zmiany działają od razu. Wybory w strefie z `appearance.account` trafiają od razu do konta, osobno dla każdej roli (js/theme.js → account.appearance.update; domyślny wygląd aplikacji nadpisany wyborami konta w aktywnej roli, Profile\AccountAppearance; przywrócenie — DELETE account.appearance.reset), inaczej do przeglądarki. $zone daje Core. --}}
@php
    $choices = app(\Simplysmart\Admiro\View\AppearanceChoices::class);
    $fontStyles = $choices->fontStyles($zone);
    $inAccount = $zone->appearance->account;
    $theme = \Simplysmart\Admiro\Enums\Theme::class;
    $preference = \Simplysmart\Admiro\Enums\AppearancePreference::class;
    $tabs = array_filter([
        'theme' => ['icon' => 'sun', 'title' => text('account.theme_title')],
        'accessibility' => ['icon' => 'accessibility', 'title' => text('account.accessibility_title')],
        'layout' => ['icon' => 'ruler', 'title' => text('account.layout_width_title')],
        'palette' => $zone->palettes !== [] ? ['icon' => 'palette', 'title' => text('layout.palette')] : null,
        'font' => $fontStyles !== [] ? ['icon' => 'pencil', 'title' => text('account.font_title')] : null,
    ]);
    $wiki = array_values(array_filter(['motyw', 'kontrast-wcag', 'rozmiar-tekstu', 'szerokosc-tresci', $zone->palettes !== [] ? 'kolorystyka' : null, $fontStyles !== [] ? 'kroj-pisma' : null]));
@endphp
<x-admiro::zone.layout :title="text('account.appearance_title')">
    <x-admiro::account.nav :zone="$zone">
        <x-admiro::account.panel :zone="$zone" id="ss-appearance" class="ss-appearance-panel" icon="contrast" :title="text('account.appearance_title')" :info-title="text('account.appearance_storage_title')">
            <x-slot:info>
                <p class="ss-muted">{{ text(match (true) { ! $inAccount => 'account.appearance_storage_browser', $zone->roleContexts => 'account.appearance_storage_account_roles', default => 'account.appearance_storage_account' }) }}</p>
                @if ($inAccount)
                    <form method="POST" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::APPEARANCE_RESET)) }}">
                        @csrf
                        @method('DELETE')
                        <button class="ss-button ss-button--sm" type="submit"><x-admiro::icon name="refresh" class="ss-button__icon" />{{ text('account.appearance_reset') }}</button>
                    </form>
                @endif
            </x-slot:info>
        <div class="ss-folders ss-appearance" data-ss-tabs>
            <div class="ss-folders__tabs" role="tablist" aria-label="{{ text('account.appearance_title') }}" hidden data-ss-tabs-list>
                @foreach ($tabs as $key => ['icon' => $icon, 'title' => $title])
                    <button class="ss-folder__tab" type="button" role="tab" id="appearance-{{ $key }}-title" aria-controls="{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-ss-tab><x-admiro::icon :name="$icon" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ $title }}</span></button>
                @endforeach
                <x-admiro::folder-wiki-tab id="appearance" />
            </div>

            @foreach ($tabs as $key => ['icon' => $icon])
                <section class="ss-folder" id="{{ $key }}" role="tabpanel" aria-labelledby="appearance-{{ $key }}-title" data-ss-tab-panel>
                    <div class="ss-folder__back">
                        <div class="ss-folder__body">
                            <div class="ss-security__sheet">
                                @switch($key)
                                    @case('theme')
                                        <x-admiro::theme-toggle :themes="[$theme::Light, $theme::Dark]" labels />
                                        @break
                                    @case('accessibility')
                                        <h3 class="ss-field__label">{{ text('account.contrast_title') }}</h3>
                                        <x-admiro::theme-toggle :themes="[$theme::Contrast, $theme::ContrastYellow]" labels />
                                        <h3 class="ss-field__label">{{ text('account.text_size_title') }}</h3>
                                        <x-admiro::preference-toggle :preference="$preference::TextSize" :options="$choices->textSizes()" labels />
                                        @break
                                    @case('layout')
                                        <x-admiro::preference-toggle :preference="$preference::LayoutWidth" :options="$choices->layoutWidths()" labels />
                                        @break
                                    @case('palette')
                                        <x-admiro::palette-switch :palettes="$zone->palettes" />
                                        @break
                                    @case('font')
                                        <x-admiro::preference-toggle :preference="$preference::FontStyle" :options="$fontStyles" labels />
                                        @break
                                @endswitch
                            </div>
                        </div>
                        <footer class="ss-folder__footer">
                            <span class="ss-folder__count"><x-admiro::icon name="zap" class="ss-folder__count-icon" />{{ text('account.appearance_instant') }}</span>
                        </footer>
                    </div>
                </section>
            @endforeach

            <x-admiro::folder-wiki id="appearance">
                <ul class="ss-wiki__list">
                    @foreach ($wiki as $term)
                        <li><x-admiro::wiki-tip :term="$term" /></li>
                    @endforeach
                </ul>
            </x-admiro::folder-wiki>
        </div>
        </x-admiro::account.panel>
    </x-admiro::account.nav>
</x-admiro::zone.layout>
