{{-- Tabela kursów walut na białym arkuszu (strona kursów i zakładka „Kursy walut i synchronizacja” zadania „Waluty” kreatora): dzień, waluta, kurs, źródło z numerem tabeli NBP; z $canDelete kolumna usunięcia kursu ręcznego (exchange-rates.destroy). $rates: iterable<ExchangeRate> (z walutą), $canDelete: bool, $caption: ?string (podpis dla czytników ekranu). --}}
@php($column = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\ExchangeRate::class, $name))
@php($caption ??= null)
<div class="ss-table-wrap ss-exchange-rates__table">
    <table class="ss-table">
        @if ($caption !== null)
            <caption class="ss-sr-only">{{ $caption }}</caption>
        @endif
        <thead>
            <tr>
                <th scope="col">{{ $column('rate_date') }}</th>
                <th scope="col">{{ $column('currency_id') }}</th>
                <th scope="col">{{ $column('rate') }}</th>
                <th scope="col">{{ $column('source') }}</th>
                @if ($canDelete)
                    <th scope="col"><span class="ss-sr-only">{{ text('admiro::admin.account_actions') }}</span></th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($rates as $rate)
                <tr>
                    <td class="ss-table__number">{{ local_date($rate->rate_date) }}</td>
                    <th scope="row">{{ $rate->currency->alpha_code_3 }}</th>
                    <td class="ss-table__number">{{ $rate->rate }}</td>
                    <td><span class="ss-badge">{{ $rate->source->label() }}</span>@if ($rate->table_number !== null) <span class="ss-muted">{{ $rate->table_number }}</span>@endif</td>
                    @if ($canDelete)
                        <td>
                            @if ($rate->source === \Simplysmart\Admiro\Enums\ExchangeRateSource::Manual)
                                <form method="POST" action="{{ route('admiro.exchange-rates.destroy', ['rate' => $rate->token]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ss-button ss-button--sm" type="submit"><x-admiro::icon name="trash" class="ss-button__icon" />{{ text('admiro::admin.exchange_rate_remove') }}</button>
                                </form>
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
