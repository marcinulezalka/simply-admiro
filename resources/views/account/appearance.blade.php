{{-- Ustawienia wyglądu w podstawowym kontenerze stron konta (x-admiro::account.panel, bez wyszukiwarki; w stopce ikony pozostałych stron konta), w nim jedna teczka (.ss-appearance): na pasku, gdzie zapisują się wybory (przeglądarka albo konto, z rolą), i — gdy strefa zapisuje wygląd w koncie — „Przywróć domyślne”; w arkuszu opcje jako białe kafelki (.ss-appearance__option), w stopce informacja, że zmiany działają od razu. W lewej kolumnie nawigacja stron konta (x-admiro::account.nav). Wygląd w ustawieniach konta „Personalizacja” (trasa account.appearance, Route::view) w kolejności: szerokość treści (układ), motyw (x-admiro::theme-toggle: jasny, ciemny, kontrasty WCAG), kolorystyka (gdy strefa ma `palettes`, x-admiro::palette-switch), krój pisma (gdy strefa ma `font_styles`) i rozmiar tekstu (x-admiro::preference-toggle, View\AppearanceChoices). Pod tytułem, gdzie trafiają wybory: w strefie z `appearance.account` od razu do konta, osobno dla każdej roli (js/theme.js → account.appearance.update; domyślny wygląd aplikacji nadpisany wyborami konta w aktywnej roli, Profile\AccountAppearance) z przyciskiem przywrócenia domyślnego wyglądu (DELETE account.appearance.reset), inaczej do przeglądarki. $zone daje Core. --}}
@php($choices = app(\Simplysmart\Admiro\View\AppearanceChoices::class))
@php($fontStyles = $choices->fontStyles($zone))
@php($inAccount = $zone->appearance->account)
<x-admiro::zone.layout :title="text('account.appearance_title')">
    <x-admiro::account.nav :zone="$zone">
    <x-admiro::account.panel :zone="$zone" id="ss-appearance" class="ss-appearance-panel" icon="contrast" :title="text('account.appearance_title')">
    <div class="ss-folders ss-appearance">
        <div class="ss-folders__tabs">
            <h2 class="ss-folder__tab ss-folder__tab--title" id="appearance-folder-title"><x-admiro::icon name="contrast" class="ss-folder__tab-icon" />{{ text('account.appearance_title') }}</h2>
        </div>
        <section class="ss-folder" aria-labelledby="appearance-folder-title">
            <div class="ss-folder__back">
                <div class="ss-folder__toolbar">
                    <span class="ss-muted">{{ text(match (true) { ! $inAccount => 'account.appearance_storage_browser', $zone->roleContexts => 'account.appearance_storage_account_roles', default => 'account.appearance_storage_account' }) }}</span>
                    @if ($inAccount)
                        <form class="ss-folder__toolbar-end" method="POST" action="{{ route($zone->routeName(\Simplysmart\Admiro\Http\AccountRoutes::APPEARANCE_RESET)) }}">
                            @csrf
                            @method('DELETE')
                            <button class="ss-button ss-button--sm" type="submit"><x-admiro::icon name="refresh" class="ss-button__icon" />{{ text('account.appearance_reset') }}</button>
                        </form>
                    @endif
                </div>
                <div class="ss-folder__body">
    <div class="ss-grid ss-appearance__options">
        <section class="ss-card ss-appearance__option" aria-labelledby="appearance-layout-width-title">
            <h2 class="ss-card__title" id="appearance-layout-width-title">{{ text('account.layout_width_title') }}</h2>
            <p class="ss-card__lead ss-muted">{{ text('account.layout_width_hint') }}</p>
            <x-admiro::preference-toggle :preference="\Simplysmart\Admiro\Enums\AppearancePreference::LayoutWidth" :options="$choices->layoutWidths()" labels />
        </section>

        <section class="ss-card ss-appearance__option" aria-labelledby="appearance-theme-title">
            <h2 class="ss-card__title" id="appearance-theme-title">{{ text('account.theme_title') }}</h2>
            <p class="ss-card__lead ss-muted">{{ text('account.theme_hint') }}</p>
            <x-admiro::theme-toggle />
        </section>

        @if ($zone->palettes !== [])
            <section class="ss-card ss-appearance__option" aria-labelledby="appearance-palette-title">
                <h2 class="ss-card__title" id="appearance-palette-title">{{ text('layout.palette') }}</h2>
                <p class="ss-card__lead ss-muted">{{ text('account.palette_hint') }}</p>
                <x-admiro::palette-switch :palettes="$zone->palettes" />
            </section>
        @endif

        @if ($fontStyles !== [])
            <section class="ss-card ss-appearance__option" aria-labelledby="appearance-font-title">
                <h2 class="ss-card__title" id="appearance-font-title">{{ text('account.font_title') }}</h2>
                <p class="ss-card__lead ss-muted">{{ text('account.font_hint') }}</p>
                <x-admiro::preference-toggle :preference="\Simplysmart\Admiro\Enums\AppearancePreference::FontStyle" :options="$fontStyles" labels />
            </section>
        @endif

        <section class="ss-card ss-appearance__option" aria-labelledby="appearance-text-size-title">
            <h2 class="ss-card__title" id="appearance-text-size-title">{{ text('account.text_size_title') }}</h2>
            <p class="ss-card__lead ss-muted">{{ text('account.text_size_hint') }}</p>
            <x-admiro::preference-toggle :preference="\Simplysmart\Admiro\Enums\AppearancePreference::TextSize" :options="$choices->textSizes()" />
        </section>

    </div>
                </div>
                <footer class="ss-folder__footer">
                    <span class="ss-folder__count"><x-admiro::icon name="zap" class="ss-folder__count-icon" />{{ text('account.appearance_instant') }}</span>
                </footer>
            </div>
        </section>
    </div>
    </x-admiro::account.panel>
    </x-admiro::account.nav>
</x-admiro::zone.layout>
