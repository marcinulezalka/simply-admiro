{{-- Teczka dziennika zdarzeń (.ss-folders) na stronie dziennika i w zadaniu „Dziennik zdarzeń” kreatora. Wyszukiwanie szczegółowe (kiedy: od i do, zdarzenie z czytelną nazwą, strefa — panel/audit/filter-field, pola powiązane atrybutem form z ukrytym formularzem GET #ss-audit-filters na $action, wysyłanym od razu po zmianie, data-ss-autosubmit; fraza `q` zostaje w nim jako ukryte pole) stoi z $filterRow (strona dziennika) jako jeden wiersz pod nagłówkami kolumn tabeli z przyciskiem zapasowym w ostatniej kolumnie, a bez niego (kreator) — w menu błyskawicy wyszukiwarki zadania. Pasek: na stronie dziennika ($search) wyszukiwarka frazy i zakresy dat (rok, miesiąc, tydzień, dzień — AuditLogPage::periods()), w kreatorze — gdzie wyszukiwarka i zakresy są w nagłówku karty — tylko „Wyczyść filtry”, gdy któryś jest ustawiony. Arkusz: tabela (kiedy, zdarzenie, strefa, konto, kto, organizacja, IP, kontekst) ze stronicowaniem; stopka: liczba wpisów i strona. $entries: LengthAwarePaginator<AuditEvent>, $events: list<string>, $zones: list<ZoneDefinition>, $filters: array{q: ?string, zone: ?string, event: ?string, from: ?string, to: ?string}, $action: string, $search, $filterRow: bool (domyślnie true), $periods: list<NavigationItem> (tylko z $search). --}}
@php
    $byName = collect($zones)->keyBy('name');
    $column = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\AuditEvent::class, $name);
    $search ??= true;
    $filterRow ??= true;
    $periods ??= [];
    $filtered = array_filter($filters) !== [];
@endphp
<div class="ss-folders ss-audit">
    <div class="ss-folders__tabs">
        <h3 class="ss-folder__tab" id="ss-audit-title" aria-current="page"><x-admiro::icon name="history" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::admin.audit_title') }}</span></h3>
    </div>

    <section class="ss-folder" aria-labelledby="ss-audit-title">
        <div class="ss-folder__back">
            <div class="ss-folder__toolbar">
                @if ($search)
                    <form class="ss-folder__filters" role="search" method="GET" action="{{ $action }}">
                        @foreach (['zone', 'event', 'from', 'to'] as $kept)
                            @if ($filters[$kept] !== null)
                                <input type="hidden" name="{{ $kept }}" value="{{ $filters[$kept] }}">
                            @endif
                        @endforeach
                        <label class="ss-sr-only" for="ss-audit-q">{{ text('admiro::dashboard.onboarding_audit_search_label') }}</label>
                        <input class="ss-input ss-folder__filter" id="ss-audit-q" name="q" type="search" value="{{ $filters['q'] }}">
                        <button class="ss-button ss-button--primary ss-button--sm" type="submit"><x-admiro::icon name="search" class="ss-button__icon" />{{ text('layout.search_submit') }}</button>
                    </form>
                    <nav class="ss-audit__periods" aria-label="{{ text('admiro::dashboard.onboarding_audit_periods') }}">
                        @foreach ($periods as $period)
                            <a @class(['ss-button', 'ss-button--sm', 'ss-button--primary' => $period->current]) href="{{ $period->url }}" @if ($period->current) aria-current="true" @endif>{{ $period->label }}</a>
                        @endforeach
                    </nav>
                @endif
                @if ($filtered)
                    <a class="ss-link ss-folder__toolbar-end" href="{{ $action }}">{{ text('admiro::admin.audit_clear') }}</a>
                @endif
            </div>
            <div class="ss-folder__body">
                <form id="ss-audit-filters" method="GET" action="{{ $action }}" data-ss-autosubmit>
                    @if ($filters['q'] !== null)
                        <input type="hidden" name="q" value="{{ $filters['q'] }}">
                    @endif
                </form>
                <div class="ss-table-wrap">
                    <table class="ss-table ss-audit__table">
                        <thead>
                            <tr>
                                @foreach (['occurred_at', 'event', 'zone', 'account_id', 'actor_id', 'organization_id', 'ip', 'context'] as $name)
                                    <th scope="col">{{ $column($name) }}</th>
                                @endforeach
                            </tr>
                            @if ($filterRow)
                                <tr class="ss-audit__filter-row">
                                    <td>@include('admiro::panel.audit.filter-field', ['field' => 'dates', 'labelled' => false, 'idPrefix' => 'ss-audit'])</td>
                                    <td>@include('admiro::panel.audit.filter-field', ['field' => 'event', 'labelled' => false, 'idPrefix' => 'ss-audit'])</td>
                                    <td>@include('admiro::panel.audit.filter-field', ['field' => 'zone', 'labelled' => false, 'idPrefix' => 'ss-audit'])</td>
                                    <td colspan="4"></td>
                                    <td class="ss-audit__filter-submit">
                                        <button class="ss-button ss-button--sm" type="submit" form="ss-audit-filters" data-ss-autosubmit-fallback><x-admiro::icon name="search" class="ss-button__icon" />{{ text_action('filter') }}</button>
                                    </td>
                                </tr>
                            @endif
                        </thead>
                        <tbody>
                            @forelse ($entries as $entry)
                                <tr>
                                    <td class="ss-table__number">{{ local_date($entry->occurred_at) }} {{ $entry->occurred_at->format('H:i:s') }}</td>
                                    <td><span class="ss-badge">{{ \Simplysmart\Admiro\View\AuditEventLabel::of($entry->event, $entry->zone !== null ? $byName->get($entry->zone) : null) }}</span></td>
                                    <td>{{ $entry->zone ?? '—' }}</td>
                                    <td>{{ $entry->account_id ?? '—' }}</td>
                                    <td>{{ $entry->actor_id === null ? '—' : $entry->actor_zone . ':' . $entry->actor_id }}</td>
                                    <td>{{ $entry->organization_id ?? '—' }}</td>
                                    <td class="ss-muted">{{ $entry->ip ?? '—' }}</td>
                                    <td class="ss-muted">{{ $entry->context === null ? '—' : json_encode($entry->context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="ss-muted">{{ text('admiro::admin.audit_empty') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-admiro::pagination :paginator="$entries" />
            </div>
            <footer class="ss-folder__footer">
                <span class="ss-folder__count"><x-admiro::icon name="history" class="ss-folder__count-icon" />{{ text('admiro::admin.audit_count') }} <span class="ss-badge">{{ local_number($entries->total()) }}</span></span>
                @if ($entries->lastPage() > 1)
                    <span class="ss-folder__count ss-folder__updated">{{ text('admiro::admin.exchange_rates_page', ['page' => local_number($entries->currentPage()), 'pages' => local_number($entries->lastPage())]) }}</span>
                @endif
            </footer>
        </div>
    </section>
</div>
