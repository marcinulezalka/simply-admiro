{{-- Wykres kursów walut (Panel\Onboarding\RateChart) w zakładce „Kursy walut i synchronizacja” zadania „Waluty” — obszar #ss-rates-workspace podmieniany przez js/view-switch.js przełącznikami na pasku teczki (Wykres / Dane, okres 1 dzień, 1 tydzień, 1 miesiąc, 1 rok): nad wykresem zakres dat; legenda zawsze widoczna (próbka koloru, kod, nazwa, ostatni kurs w zł i zmiana w okresie — tekst w kolorach tekstu, kolor niesie tylko próbka); SVG z jedną osią: zmiana w procentach od pierwszego kursu waluty w okresie (waluty mają różne skale), wyciszona siatka, linia zera, linie 2 px w kolorach --ss-chart-<slot>, punkt na końcu linii z obwódką tła, przy końcu kod waluty (do czterech walut), punkty z podpowiedzią (<title>: waluta, dzień, kurs, zmiana) i większym polem najechania; z $data zamiast wykresu tabela danych okresu (panel/exchange-rates/table). Bez kursów — komunikat. $chart: wynik RateChart::build(), $data: bool (widok „Dane”). --}}
@php($plot = $chart['plot'])
@php($data ??= false)
@php($right = $chart['width'] - $plot['right'])
<div class="ss-rate-chart" id="ss-rates-workspace">
    <div class="ss-rate-chart__filters">
        @if ($chart['from'] !== null && $chart['to'] !== null)
            <span class="ss-table__sub ss-number">{{ local_date($chart['from'], 'D MMM YYYY') }} – {{ local_date($chart['to'], 'D MMM YYYY') }}</span>
        @endif
    </div>

    @if ($data && count($chart['rates']) > 0)
        @include('admiro::panel.exchange-rates.table', ['rates' => $chart['rates'], 'canDelete' => false, 'caption' => text('admiro::dashboard.onboarding_currencies_rates_latest')])
    @elseif ($data || $chart['series'] === [])
        <p class="ss-muted">{{ text('admiro::admin.exchange_rates_empty') }}</p>
    @else
        <ul class="ss-rate-chart__legend" aria-label="{{ text('admiro::dashboard.onboarding_rates_legend') }}">
            @foreach ($chart['series'] as $line)
                <li class="ss-rate-chart__legend-item">
                    <span class="ss-rate-chart__swatch" data-ss-slot="{{ $line['slot'] }}" aria-hidden="true"></span>
                    <span class="ss-rate-chart__legend-code">{{ $line['code'] }}</span>
                    <span class="ss-table__sub">{{ $line['name'] }}</span>
                    <span class="ss-number">{{ $line['rate'] }} {{ \Simplysmart\Admiro\Queries\Dictionaries\ExchangeRatesOn::BASE_CURRENCY }}</span>
                    <span class="ss-number ss-muted">{{ $line['changeLabel'] }}</span>
                </li>
            @endforeach
        </ul>

        <figure class="ss-rate-chart__figure">
            <svg class="ss-rate-chart__svg" viewBox="0 0 {{ $chart['width'] }} {{ $chart['height'] }}" role="img" aria-labelledby="ss-rate-chart-title">
                <title id="ss-rate-chart-title">{{ text('admiro::dashboard.onboarding_rates_chart_title', ['period' => $chart['period']->label()]) }}</title>
                <g class="ss-rate-chart__grid">
                    @foreach ($chart['yTicks'] as $tick)
                        <line x1="{{ $plot['left'] }}" x2="{{ $right }}" y1="{{ $tick['y'] }}" y2="{{ $tick['y'] }}" />
                        <text class="ss-rate-chart__axis" x="{{ $plot['left'] - 8 }}" y="{{ $tick['y'] }}" text-anchor="end" dominant-baseline="middle">{{ $tick['label'] }}</text>
                    @endforeach
                    @foreach ($chart['xTicks'] as $tick)
                        <text class="ss-rate-chart__axis" x="{{ $tick['x'] }}" y="{{ $chart['height'] - 8 }}" text-anchor="middle">{{ $tick['label'] }}</text>
                    @endforeach
                </g>
                <line class="ss-rate-chart__zero" x1="{{ $plot['left'] }}" x2="{{ $right }}" y1="{{ $chart['zeroY'] }}" y2="{{ $chart['zeroY'] }}" />
                @foreach ($chart['series'] as $line)
                    <g class="ss-rate-chart__series" data-ss-slot="{{ $line['slot'] }}">
                        <path class="ss-rate-chart__line" d="{{ $line['path'] }}" />
                        <circle class="ss-rate-chart__end" cx="{{ $line['end']['x'] }}" cy="{{ $line['end']['y'] }}" r="4" />
                        @if (count($chart['series']) <= 4)
                            <text class="ss-rate-chart__label" x="{{ $line['end']['x'] + 8 }}" y="{{ $line['labelY'] }}" dominant-baseline="middle">{{ $line['code'] }}</text>
                        @endif
                        @foreach ($line['points'] as $point)
                            <circle class="ss-rate-chart__hit" cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="8"><title>{{ $point['title'] }}</title></circle>
                        @endforeach
                    </g>
                @endforeach
            </svg>
            <figcaption class="ss-table__sub">{{ text('admiro::dashboard.onboarding_rates_caption') }}@if ($chart['hidden'] > 0) {{ text('admiro::dashboard.onboarding_rates_hidden', ['count' => $chart['hidden']]) }}@endif</figcaption>
        </figure>
    @endif
</div>
