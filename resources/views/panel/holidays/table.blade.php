{{-- Tabela dni wolnych kraju w roku na białym arkuszu (strona świąt i zakładka „Kalendarz” zadania „Kalendarz i święta” kreatora): dzień z dniem tygodnia, nazwa, źródło; z $canDelete kolumna usunięcia wpisu ręcznego (holidays.destroy). $holidays: iterable<Holiday>, $country: ?Country, $canDelete: bool; bez wpisów — wiersz z komunikatem. --}}
@php($column = static fn (string $name): string => text_data(\Simplysmart\Admiro\Models\Dictionaries\Holiday::class, $name))
<div class="ss-table-wrap">
    <table class="ss-table">
        <thead>
            <tr>
                <th scope="col">{{ $column('holiday_date') }}</th>
                <th scope="col">{{ $column('name') }}</th>
                <th scope="col">{{ $column('source') }}</th>
                @if ($canDelete)
                    <th scope="col"><span class="ss-sr-only">{{ text('admiro::admin.account_actions') }}</span></th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($holidays as $holiday)
                <tr>
                    <td class="ss-table__number">{{ local_date($holiday->holiday_date) }} <span class="ss-muted">{{ local_day($holiday->holiday_date->dayOfWeekIso, 'dd') }}</span></td>
                    <th scope="row">{{ $holiday->name }}</th>
                    <td><span class="ss-badge">{{ $holiday->source->label() }}</span></td>
                    @if ($canDelete)
                        <td>
                            @if ($holiday->source === \Simplysmart\Admiro\Enums\HolidaySource::Manual)
                                <form method="POST" action="{{ route('admiro.holidays.destroy', ['country' => $country?->alpha_code_2, 'holiday' => $holiday->token]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="ss-button" type="submit">{{ text('admiro::admin.holiday_remove') }}</button>
                                </form>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ $canDelete ? 4 : 3 }}" class="ss-muted">{{ text('admiro::admin.holidays_empty') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
