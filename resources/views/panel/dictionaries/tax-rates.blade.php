{{-- Stawki VAT kraju w teczkach (.ss-folders, js/tabs.js) jak strona kursów walut: „Stawki VAT” — tabela panel/dictionaries/tax-rates-table (błąd zakończenia `rate_end` i `valid_to` w tej teczce), w stopce liczba stawek i obowiązujących dziś; z settings.manage także „Dodaj stawkę” — panel/dictionaries/tax-rate-form. Po błędzie dodania wybrana jest teczka dodania z błędami przy polach. $country: Country, $rates: Collection<TaxRate> (od najnowszych), $types: list<TaxRateType>, $canManage: bool. --}}
@php($addOpen = $canManage && $errors->hasAny(['type', 'rate', 'valid_from', 'note']))
@php($inForce = $rates->filter(static fn (\Simplysmart\Admiro\Models\Dictionaries\TaxRate $rate): bool => $rate->valid_from->lte(today()) && ($rate->valid_to === null || $rate->valid_to->gte(today())))->count())
<x-admiro::zone.layout :title="text('admiro::admin.tax_rates_title') . ': ' . $country->translatedName()" :back="route('admiro.dictionaries.index', ['dictionary' => 'countries'])" icon="invoice">
    <div class="ss-folders ss-tax-rates" data-ss-tabs>
        <div class="ss-folders__tabs" role="tablist" aria-label="{{ text('admiro::admin.tax_rates_title') }}" hidden data-ss-tabs-list>
            <button class="ss-folder__tab" type="button" role="tab" id="ss-tax-rates-list-title" aria-controls="ss-tax-rates-list" aria-selected="{{ $addOpen ? 'false' : 'true' }}" data-ss-tab><x-admiro::icon name="invoice" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::admin.tax_rates_title') }}</span></button>
            @if ($canManage)
                <button class="ss-folder__tab" type="button" role="tab" id="ss-tax-rates-add-title" aria-controls="ss-tax-rates-add" aria-selected="{{ $addOpen ? 'true' : 'false' }}" data-ss-tab><x-admiro::icon name="plus" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::admin.tax_rate_add') }}</span></button>
            @endif
        </div>

        <section class="ss-folder" id="ss-tax-rates-list" role="tabpanel" aria-labelledby="ss-tax-rates-list-title" data-ss-tab-panel>
            <div class="ss-folder__back">
                <div class="ss-folder__toolbar">
                    @if ($country->flag_icon !== null)
                        <x-admiro::flag :icon="$country->flag_icon" />
                    @endif
                    <span class="ss-muted">{{ $country->translatedName() }} · {{ $country->alpha_code_2 }}</span>
                </div>
                <div class="ss-folder__body">
                    @foreach (['rate_end', 'valid_to'] as $field)
                        @error($field)
                            <p class="ss-field__error" role="alert">{{ $message }}</p>
                        @enderror
                    @endforeach
                    @include('admiro::panel.dictionaries.tax-rates-table', ['country' => $country, 'rates' => $rates, 'canManage' => $canManage])
                </div>
                <footer class="ss-folder__footer">
                    <span class="ss-folder__count"><x-admiro::icon name="invoice" class="ss-folder__count-icon" />{{ text('admiro::admin.tax_rates_count') }} <span class="ss-badge">{{ local_number($rates->count()) }}</span></span>
                    <span class="ss-folder__count"><x-admiro::icon name="check" class="ss-folder__count-icon" />{{ text('admiro::admin.tax_rates_in_force') }} <span class="ss-badge">{{ local_number($inForce) }}</span></span>
                </footer>
            </div>
        </section>

        @if ($canManage)
            <section class="ss-folder" id="ss-tax-rates-add" role="tabpanel" aria-labelledby="ss-tax-rates-add-title" data-ss-tab-panel>
                <div class="ss-folder__back">
                    <div class="ss-folder__toolbar">
                        <span class="ss-muted">{{ text('admiro::admin.tax_rate_add_lead', ['country' => $country->translatedName()]) }}</span>
                    </div>
                    <div class="ss-folder__body">
                        @include('admiro::panel.dictionaries.tax-rate-form', ['country' => $country, 'types' => $types, 'idPrefix' => 'tax-rate'])
                    </div>
                    <footer class="ss-folder__footer">
                        <span class="ss-folder__count"><x-admiro::icon name="flag" class="ss-folder__count-icon" />{{ $country->translatedName() }}</span>
                    </footer>
                </div>
            </section>
        @endif
    </div>
</x-admiro::zone.layout>
