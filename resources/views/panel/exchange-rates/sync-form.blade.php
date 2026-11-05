{{-- Pobranie kursów z NBP za okres (exchange-rates.sync) w jednym rzędzie na białym tle: opis, daty „od” i „do” (domyślnie ostatnie 7 dni) i przycisk; na wąskim ekranie się zawija. Strona kursów i zakładka „Kursy walut i synchronizacja” zadania „Waluty” kreatora — tam z $onboarding (krok, do którego wraca kontroler) i $folder (zakładka wybrana po powrocie). $idPrefix: string; $onboarding, $folder: ?string. --}}
@php($onboarding ??= null)
@php($folder ??= null)
<form class="ss-exchange-rates__sync" method="POST" action="{{ route('admiro.exchange-rates.sync') }}">
    @csrf
    @if ($onboarding !== null)
        <input type="hidden" name="onboarding" value="{{ $onboarding }}">
    @endif
    @if ($folder !== null)
        <input type="hidden" name="folder" value="{{ $folder }}">
    @endif
    <div class="ss-exchange-rates__sync-text">
        <span class="ss-onboarding-picker__name">{{ text('admiro::admin.exchange_rates_sync') }}</span>
        <span class="ss-table__sub">{{ text('admiro::admin.exchange_rates_sync_lead') }}</span>
    </div>
    <x-admiro::input :id="$idPrefix . '-sync-from'" name="sync_from" type="date" :label="text('admiro::admin.exchange_rates_from')" :value="old('sync_from', now()->subDays(7)->toDateString())" required />
    <x-admiro::input :id="$idPrefix . '-sync-to'" name="sync_to" type="date" :label="text('admiro::admin.exchange_rates_to')" :value="old('sync_to', now()->toDateString())" required />
    <button class="ss-button ss-button--primary" type="submit"><x-admiro::icon name="refresh" class="ss-button__icon" />{{ text('admiro::admin.exchange_rates_sync_action') }}</button>
</form>
