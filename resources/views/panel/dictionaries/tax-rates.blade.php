{{-- Stawki VAT kraju w teczkach (.ss-folders, js/tabs.js) jak strona kursów walut: „Stawki VAT” — tabela na białym arkuszu (rodzaj, stawka, od, do) z zakończeniem obowiązującej stawki (data i przycisk w wierszu; błąd zakończenia `rate_end` i `valid_to` w tej teczce), w stopce liczba stawek i obowiązujących dziś; z settings.manage także „Dodaj stawkę” — formularz w jednym rzędzie (.ss-inline-form: rodzaj, stawka, od, uwagi). Po błędzie dodania wybrana jest teczka dodania z błędami przy polach. $country: Country, $rates: Collection<TaxRate> (od najnowszych), $types: list<TaxRateType>, $canManage: bool. --}}
@php($column = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\TaxRate::class, $name))
@php($addOpen = $canManage && $errors->hasAny(['type', 'rate', 'valid_from', 'note']))
@php($inForce = $rates->filter(static fn (\Simplysmart\Admiro\Models\Dictionaries\TaxRate $rate): bool => $rate->valid_from->lte(today()) && ($rate->valid_to === null || $rate->valid_to->gte(today())))->count())
<x-admiro::zone.layout :title="text('admiro::admin.tax_rates_title') . ': ' . $country->translatedName()" :back="route('admiro.dictionaries.index', ['dictionary' => 'countries'])">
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
                    <div class="ss-table-wrap">
                        <table class="ss-table">
                            <thead>
                                <tr>
                                    <th scope="col">{{ $column('type') }}</th>
                                    <th scope="col">{{ $column('rate') }}</th>
                                    <th scope="col">{{ $column('valid_from') }}</th>
                                    <th scope="col">{{ $column('valid_to') }}</th>
                                    @if ($canManage)
                                        <th scope="col"><span class="ss-sr-only">{{ text('admiro::admin.account_actions') }}</span></th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rates as $rate)
                                    <tr>
                                        <td><span class="ss-badge">{{ $rate->type->label() }}</span></td>
                                        <th scope="row" class="ss-table__number">{{ $rate->translatedName() }}</th>
                                        <td class="ss-table__number">{{ local_date($rate->valid_from) }}</td>
                                        <td class="ss-table__number">{{ $rate->valid_to ? local_date($rate->valid_to) : '—' }}</td>
                                        @if ($canManage)
                                            <td>
                                                @if ($rate->valid_to === null)
                                                    <form class="ss-tax-rates__end" method="POST" action="{{ route('admiro.tax-rates.end', ['country' => $country->alpha_code_2, 'rate' => $rate->token]) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <label class="ss-sr-only" for="valid-to-{{ $rate->token }}">{{ $column('valid_to') }}</label>
                                                        <input class="ss-input ss-folder__filter" id="valid-to-{{ $rate->token }}" name="valid_to" type="date" required>
                                                        <button class="ss-button ss-button--sm" type="submit">{{ text('admiro::admin.tax_rate_end') }}</button>
                                                    </form>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr><td colspan="{{ $canManage ? 5 : 4 }}" class="ss-muted">{{ text('admiro::admin.tax_rates_empty') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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
                        <form class="ss-inline-form" method="POST" action="{{ route('admiro.tax-rates.store', ['country' => $country->alpha_code_2]) }}">
                            @csrf
                            <div class="ss-field">
                                <label class="ss-field__label" for="type">{{ $column('type') }}</label>
                                <select class="ss-input" id="type" name="type">
                                    @foreach ($types as $type)
                                        <option value="{{ $type->value }}" @selected(old('type') === $type->value)>{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-admiro::input id="rate" name="rate" :label="$column('rate')" inputmode="decimal" :value="old('rate')" :error="$errors->first('rate')" />
                            <x-admiro::input id="valid_from" name="valid_from" type="date" :label="$column('valid_from')" icon="calendar" :value="old('valid_from')" :error="$errors->first('valid_from')" required />
                            <x-admiro::input id="note" name="note" field-class="ss-inline-form__wide" :label="$column('note')" :value="old('note')" :error="$errors->first('note')" maxlength="255" />
                            <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="check" class="ss-button__icon" />{{ text_action('create') }}</button>
                        </form>
                    </div>
                    <footer class="ss-folder__footer">
                        <span class="ss-folder__count"><x-admiro::icon name="flag" class="ss-folder__count-icon" />{{ $country->translatedName() }}</span>
                    </footer>
                </div>
            </section>
        @endif
    </div>
</x-admiro::zone.layout>
