{{-- Jedno pole wyszukiwania szczegółowego dziennika zdarzeń, powiązane atrybutem form z ukrytym formularzem #ss-audit-filters (panel/audit/log, wysyłany od razu po zmianie): `dates` — od i do jedno pod drugim, `event` — zdarzenie z czytelną nazwą, `zone` — strefa. Z $labelled widoczna etykieta nad polem (menu błyskawicy w kreatorze), bez niej etykieta tylko dla czytników ekranu (wiersz pod nagłówkami kolumn). $field: string, $labelled: bool, $idPrefix: string, $filters, $events, $zones jak w panel/audit/log. --}}
@php($column = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\AuditEvent::class, $name))
@php($labelClass = $labelled ? 'ss-field__label' : 'ss-sr-only')
@if ($field === 'dates')
    <span class="ss-audit__dates">
        <label class="{{ $labelClass }}" for="{{ $idPrefix }}-from">{{ text('admiro::admin.audit_from') }}</label>
        <input class="ss-input ss-folder__filter" id="{{ $idPrefix }}-from" name="from" type="date" value="{{ $filters['from'] }}" title="{{ text('admiro::admin.audit_from') }}" form="ss-audit-filters">
        <label class="{{ $labelClass }}" for="{{ $idPrefix }}-to">{{ text('admiro::admin.audit_to') }}</label>
        <input class="ss-input ss-folder__filter" id="{{ $idPrefix }}-to" name="to" type="date" value="{{ $filters['to'] }}" title="{{ text('admiro::admin.audit_to') }}" form="ss-audit-filters">
    </span>
@elseif ($field === 'event')
    <label class="{{ $labelClass }}" for="{{ $idPrefix }}-event">{{ $column('event') }}</label>
    <select class="ss-input ss-folder__filter" id="{{ $idPrefix }}-event" name="event" form="ss-audit-filters">
        <option value="">{{ text('audit.all_events') }}</option>
        @foreach ($events as $event)
            <option value="{{ $event }}" @selected($filters['event'] === $event)>{{ \Simplysmart\Admiro\View\AuditEventLabel::of($event) }}</option>
        @endforeach
    </select>
@else
    <label class="{{ $labelClass }}" for="{{ $idPrefix }}-zone">{{ $column('zone') }}</label>
    <select class="ss-input ss-folder__filter" id="{{ $idPrefix }}-zone" name="zone" form="ss-audit-filters">
        <option value="">—</option>
        @foreach ($zones as $auditZone)
            <option value="{{ $auditZone->name }}" @selected($filters['zone'] === $auditZone->name)>{{ $auditZone->name }}</option>
        @endforeach
    </select>
@endif
