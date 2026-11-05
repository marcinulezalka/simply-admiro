{{-- Teczka dziennika zdarzeń (.ss-folders) na stronie dziennika i w zadaniu „Dziennik zdarzeń” kreatora: na pasku filtr (strefa, zdarzenie z czytelną nazwą, zakres dat — kompaktowe pola .ss-folder__filter, GET na $action z $params jako ukrytymi polami), na arkuszu tabela (kiedy, zdarzenie, strefa, konto, kto, organizacja, IP, kontekst) ze stronicowaniem, w stopce liczba wpisów i strona. $entries: LengthAwarePaginator<AuditEvent>, $events: list<string>, $zones: list<ZoneDefinition>, $filters: array{zone: ?string, event: ?string, from: ?string, to: ?string}, $action: string, $params: array<string, string> (np. krok kreatora). --}}
@php
    $byName = collect($zones)->keyBy('name');
    $column = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\AuditEvent::class, $name);
    $params ??= [];
@endphp
<div class="ss-folders ss-audit">
    <div class="ss-folders__tabs">
        <h3 class="ss-folder__tab" id="ss-audit-title" aria-current="page"><x-admiro::icon name="history" class="ss-folder__tab-icon" /><span class="ss-card__title">{{ text('admiro::admin.audit_title') }}</span></h3>
    </div>

    <section class="ss-folder" aria-labelledby="ss-audit-title">
        <div class="ss-folder__back">
            <form class="ss-folder__toolbar ss-folder__filters" method="GET" action="{{ $action }}">
                @foreach ($params as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endforeach
                <label class="ss-sr-only" for="ss-audit-zone">{{ $column('zone') }}</label>
                <select class="ss-input ss-folder__filter" id="ss-audit-zone" name="zone">
                    <option value="">{{ $column('zone') }}: —</option>
                    @foreach ($zones as $auditZone)
                        <option value="{{ $auditZone->name }}" @selected($filters['zone'] === $auditZone->name)>{{ $auditZone->name }}</option>
                    @endforeach
                </select>
                <label class="ss-sr-only" for="ss-audit-event">{{ $column('event') }}</label>
                <select class="ss-input ss-folder__filter" id="ss-audit-event" name="event">
                    <option value="">{{ text('audit.all_events') }}</option>
                    @foreach ($events as $event)
                        <option value="{{ $event }}" @selected($filters['event'] === $event)>{{ \Simplysmart\Admiro\View\AuditEventLabel::of($event) }}</option>
                    @endforeach
                </select>
                <label class="ss-sr-only" for="ss-audit-from">{{ text('admiro::admin.audit_from') }}</label>
                <input class="ss-input ss-folder__filter" id="ss-audit-from" name="from" type="date" value="{{ $filters['from'] }}" title="{{ text('admiro::admin.audit_from') }}">
                <label class="ss-sr-only" for="ss-audit-to">{{ text('admiro::admin.audit_to') }}</label>
                <input class="ss-input ss-folder__filter" id="ss-audit-to" name="to" type="date" value="{{ $filters['to'] }}" title="{{ text('admiro::admin.audit_to') }}">
                <button class="ss-button ss-button--primary ss-button--sm" type="submit"><x-admiro::icon name="search" class="ss-button__icon" />{{ text_action('filter') }}</button>
            </form>
            <div class="ss-folder__body">
                <div class="ss-table-wrap">
                    <table class="ss-table">
                        <thead>
                            <tr>
                                @foreach (['occurred_at', 'event', 'zone', 'account_id', 'actor_id', 'organization_id', 'ip', 'context'] as $name)
                                    <th scope="col">{{ $column($name) }}</th>
                                @endforeach
                            </tr>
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
