{{-- Dziennik zdarzeń systemu w teczce (panel/audit/log): filtry na pasku, tabela wpisów ze stronicowaniem, w stopce liczba wpisów. Dane z Panel\Http\AuditLogPage: $entries, $events, $zones, $filters. --}}
<x-admiro::zone.layout :title="text('admiro::admin.audit_title')">
    @include('admiro::panel.audit.log', ['action' => route('admiro.audit.index'), 'params' => []])
</x-admiro::zone.layout>
