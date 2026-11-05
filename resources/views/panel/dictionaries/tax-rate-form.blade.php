{{-- Nowa stawka VAT kraju w jednym rzędzie (.ss-inline-form: rodzaj, stawka, od, szersze pole uwag, przycisk; tax-rates.store) z błędami przy polach (strona stawek kraju i zakładka „Nowa stawka” zadania „Stawki podatkowe” kreatora). $country: Country, $types: list<TaxRateType>, $idPrefix: string; w kreatorze $onboarding i $folder jak w tax-rates-table. --}}
@php($column = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\TaxRate::class, $name))
@php($onboarding ??= null)
@php($folder ??= null)
<form class="ss-inline-form" method="POST" action="{{ route('admiro.tax-rates.store', ['country' => $country->alpha_code_2]) }}">
    @csrf
    @if ($onboarding !== null)
        <input type="hidden" name="onboarding" value="{{ $onboarding }}">
        <input type="hidden" name="folder" value="{{ $folder }}">
    @endif
    <div class="ss-field">
        <label class="ss-field__label" for="{{ $idPrefix }}-type">{{ $column('type') }}</label>
        <select class="ss-input" id="{{ $idPrefix }}-type" name="type">
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected(old('type') === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
    </div>
    <x-admiro::input :id="$idPrefix . '-rate'" name="rate" :label="$column('rate')" inputmode="decimal" :value="old('rate')" :error="$errors->first('rate')" />
    <x-admiro::input :id="$idPrefix . '-valid_from'" name="valid_from" type="date" :label="$column('valid_from')" icon="calendar" :value="old('valid_from')" :error="$errors->first('valid_from')" required />
    <x-admiro::input :id="$idPrefix . '-note'" name="note" field-class="ss-inline-form__wide" :label="$column('note')" :value="old('note')" :error="$errors->first('note')" maxlength="255" />
    <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="check" class="ss-button__icon" />{{ text_action('create') }}</button>
</form>
