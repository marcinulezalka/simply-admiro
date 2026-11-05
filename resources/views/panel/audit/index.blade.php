{{-- Dziennik zdarzeń systemu w teczce (panel/audit/log): na pasku wyszukiwarka frazy i zakresy dat, wiersz filtrów pod nagłówkami kolumn tabeli wpisów ze stronicowaniem, w stopce liczba wpisów. Dane z Panel\Http\AuditLogPage: $entries, $events, $zones, $filters, $periods. --}}
<x-admiro::zone.layout :title="text('admiro::admin.audit_title')">
    @include('admiro::panel.audit.log', ['action' => route('admiro.audit.index'), 'search' => true])
</x-admiro::zone.layout>
