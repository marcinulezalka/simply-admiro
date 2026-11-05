{{-- Kursy walut w złotych w teczkach (.ss-folders, js/tabs.js) jak zadania kreatora onboardingu: „Kursy walut” — na pasku filtr waluty i okresu (GET), na arkuszu tabela (panel/exchange-rates/table: dzień, waluta, kurs, źródło z numerem tabeli NBP, usunięcie kursu ręcznego) ze stronicowaniem, w stopce liczba kursów i bieżąca strona; z settings.manage także „Pobierz z NBP” (panel/exchange-rates/sync-form) i „Kurs ręczny” (formularz waluta, dzień, kurs). Po błędzie pobrania wybrana jest teczka pobrania, po błędzie kursu ręcznego — teczka kursu ręcznego; błędy stoją w swojej teczce (błąd usunięcia kursu ręcznego — `rate_remove` — w teczce kursów). $rates: LengthAwarePaginator<ExchangeRate> (z walutą), $currencies: Collection<Currency> (aktywne bez PLN), $currency: ?Currency, $from, $to: string, $canManage: bool. --}}
@php($column = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\ExchangeRate::class, $name))
@php($open = $canManage && $errors->has('sync_from') ? 'sync' : ($canManage && $errors->hasAny(['rate', 'rate_currency', 'rate_date']) ? 'manual' : 'rates'))
@php($folders = array_filter(['rates' => ['icon' => 'credit-card', 'title' => text('admiro::admin.exchange_rates_title')], 'sync' => $canManage ? ['icon' => 'refresh', 'title' => text('admiro::admin.exchange_rates_sync')] : null, 'manual' => $canManage ? ['icon' => 'plus', 'title' => text('admiro::admin.exchange_rate_add')] : null]))
<x-admiro::zone.layout :title="text('admiro::admin.exchange_rates_title')">
    <p class="ss-notice"><x-admiro::icon name="info" /> {{ text('admiro::admin.exchange_rates_lead') }}</p>

    <div class="ss-folders ss-exchange-rates" data-ss-tabs>
        <div class="ss-folders__tabs" role="tablist" aria-label="{{ text('admiro::admin.exchange_rates_title') }}" hidden data-ss-tabs-list>
            @foreach ($folders as $key => ['icon' => $icon, 'title' => $title])
                <button class="ss-folder__tab" type="button" role="tab" id="ss-rates-{{ $key }}-title" aria-controls="ss-rates-{{ $key }}" aria-selected="{{ $open === $key ? 'true' : 'false' }}" data-ss-tab><x-admiro::icon :name="$icon" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ $title }}</span></button>
            @endforeach
        </div>

        <section class="ss-folder" id="ss-rates-rates" role="tabpanel" aria-labelledby="ss-rates-rates-title" data-ss-tab-panel>
            <div class="ss-folder__back">
                <form class="ss-folder__toolbar ss-exchange-rates__filters" method="GET" action="{{ route('admiro.exchange-rates.index') }}">
                    <label class="ss-sr-only" for="currency">{{ $column('currency_id') }}</label>
                    <select class="ss-input ss-exchange-rates__filter" id="currency" name="currency">
                        <option value="">{{ $column('currency_id') }}: {{ text('admiro::admin.exchange_rates_all') }}</option>
                        @foreach ($currencies as $option)
                            <option value="{{ $option->alpha_code_3 }}" @selected($currency?->id === $option->id)>{{ $option->alpha_code_3 }} · {{ $option->translatedName() }}</option>
                        @endforeach
                    </select>
                    <label class="ss-sr-only" for="from">{{ text('admiro::admin.exchange_rates_from') }}</label>
                    <input class="ss-input ss-exchange-rates__filter" id="from" name="from" type="date" value="{{ $from }}" title="{{ text('admiro::admin.exchange_rates_from') }}">
                    <label class="ss-sr-only" for="to">{{ text('admiro::admin.exchange_rates_to') }}</label>
                    <input class="ss-input ss-exchange-rates__filter" id="to" name="to" type="date" value="{{ $to }}" title="{{ text('admiro::admin.exchange_rates_to') }}">
                    <button class="ss-button ss-button--primary ss-button--sm" type="submit"><x-admiro::icon name="search" class="ss-button__icon" />{{ text_action('search') }}</button>
                </form>
                <div class="ss-folder__body">
                    @error('rate_remove')
                        <p class="ss-field__error" role="alert">{{ $message }}</p>
                    @enderror
                    @if ($rates->isEmpty())
                        <p class="ss-muted">{{ text('admiro::admin.exchange_rates_empty') }}</p>
                    @else
                        @include('admiro::panel.exchange-rates.table', ['rates' => $rates, 'canDelete' => $canManage])
                    @endif
                    <x-admiro::pagination :paginator="$rates" />
                </div>
                <footer class="ss-folder__footer">
                    <span class="ss-folder__count"><x-admiro::icon name="credit-card" class="ss-folder__count-icon" />{{ text('admiro::dashboard.onboarding_currencies_rates_count') }} <span class="ss-badge">{{ local_number($rates->total()) }}</span></span>
                    @if ($rates->lastPage() > 1)
                        <span class="ss-folder__count ss-folder__updated">{{ text('admiro::admin.exchange_rates_page', ['page' => local_number($rates->currentPage()), 'pages' => local_number($rates->lastPage())]) }}</span>
                    @endif
                </footer>
            </div>
        </section>

        @if ($canManage)
            <section class="ss-folder" id="ss-rates-sync" role="tabpanel" aria-labelledby="ss-rates-sync-title" data-ss-tab-panel>
                <div class="ss-folder__back">
                    <div class="ss-folder__toolbar">
                        <span class="ss-muted">{{ text('admiro::admin.exchange_rates_sync_lead') }}</span>
                    </div>
                    <div class="ss-folder__body">
                        @error('sync_from')
                            <p class="ss-field__error" role="alert">{{ $message }}</p>
                        @enderror
                        @include('admiro::panel.exchange-rates.sync-form', ['idPrefix' => 'ss-rates'])
                    </div>
                    <footer class="ss-folder__footer">
                        <span class="ss-folder__count"><x-admiro::icon name="refresh" class="ss-folder__count-icon" />{{ \Simplysmart\Admiro\Enums\ExchangeRateSource::Nbp->label() }}</span>
                    </footer>
                </div>
            </section>

            <section class="ss-folder" id="ss-rates-manual" role="tabpanel" aria-labelledby="ss-rates-manual-title" data-ss-tab-panel>
                <div class="ss-folder__back">
                    <div class="ss-folder__toolbar">
                        <span class="ss-muted">{{ text('admiro::admin.exchange_rate_add_lead') }}</span>
                    </div>
                    <div class="ss-folder__body">
                        @foreach (['rate', 'rate_currency', 'rate_date'] as $field)
                            @error($field)
                                <p class="ss-field__error" role="alert">{{ $message }}</p>
                            @enderror
                        @endforeach
                        <form class="ss-exchange-rates__sync" method="POST" action="{{ route('admiro.exchange-rates.store') }}">
                            @csrf
                            <div class="ss-field">
                                <label class="ss-field__label" for="rate_currency">{{ $column('currency_id') }}</label>
                                <select class="ss-input" id="rate_currency" name="rate_currency">
                                    @foreach ($currencies as $option)
                                        <option value="{{ $option->alpha_code_3 }}" @selected(old('rate_currency') === $option->alpha_code_3)>{{ $option->alpha_code_3 }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-admiro::input id="rate_date" name="rate_date" type="date" :label="$column('rate_date')" icon="calendar" :value="old('rate_date')" required />
                            <x-admiro::input id="rate" name="rate" :label="$column('rate')" inputmode="decimal" :value="old('rate')" :placeholder="text('admiro::admin.exchange_rate_placeholder')" required />
                            <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="check" class="ss-button__icon" />{{ text_action('create') }}</button>
                        </form>
                    </div>
                    <footer class="ss-folder__footer">
                        <span class="ss-folder__count"><x-admiro::icon name="plus" class="ss-folder__count-icon" />{{ \Simplysmart\Admiro\Enums\ExchangeRateSource::Manual->label() }}</span>
                    </footer>
                </div>
            </section>
        @endif
    </div>
</x-admiro::zone.layout>
