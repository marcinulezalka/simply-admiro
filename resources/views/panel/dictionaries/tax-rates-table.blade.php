{{-- Tabela stawek VAT kraju na białym arkuszu teczki (strona stawek kraju i zakładka „Stawki VAT” zadania „Stawki podatkowe” kreatora): rodzaj (przy stawce domyślnej — podstawowej obowiązującej dziś — ikona wpisu domyślnego z podpowiedzią, jak ją zmienić), stawka, od, do; z $canManage przy obowiązującej stawce data i przycisk zakończenia (tax-rates.end). $country: Country, $rates: Collection<TaxRate>, $canManage: bool; w kreatorze $onboarding (krok, do którego wraca kontroler) i $folder (zakładka wybrana po powrocie). --}}
@php($column = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\TaxRate::class, $name))
@php($onboarding ??= null)
@php($folder ??= null)
@php($defaultRate = $rates->first(static fn (\Simplysmart\Admiro\Models\Dictionaries\TaxRate $rate): bool => $rate->type === \Simplysmart\Admiro\Enums\TaxRateType::Standard && $rate->valid_from->lte(today()) && ($rate->valid_to === null || $rate->valid_to->gte(today()))))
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
                    <td><span class="ss-tax-rates__type"><span class="ss-badge">{{ $rate->type->label() }}</span>@if ($defaultRate?->id === $rate->id)<x-admiro::default-badge :label="text('admiro::admin.tax_rate_default')" :title="text('admiro::admin.tax_rate_default_hint')" />@endif</span></td>
                    <th scope="row" class="ss-table__number">{{ $rate->translatedName() }}</th>
                    <td class="ss-table__number">{{ local_date($rate->valid_from) }}</td>
                    <td class="ss-table__number">{{ $rate->valid_to ? local_date($rate->valid_to) : '—' }}</td>
                    @if ($canManage)
                        <td>
                            @if ($rate->valid_to === null)
                                <form class="ss-tax-rates__end" method="POST" action="{{ route('admiro.tax-rates.end', ['country' => $country->alpha_code_2, 'rate' => $rate->token]) }}">
                                    @csrf
                                    @method('PUT')
                                    @if ($onboarding !== null)
                                        <input type="hidden" name="onboarding" value="{{ $onboarding }}">
                                        <input type="hidden" name="folder" value="{{ $folder }}">
                                    @endif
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
