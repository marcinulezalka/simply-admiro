{{-- Nowa organizacja, nowa podorganizacja albo zmiana organizacji: karty danych organizacji (z organizacją nadrzędną), kontaktowych i adresowych (x-admiro::organization.fields), a przy edycji karta marki x-admiro::organization.brand (logo, sygnet, ikona strony: podgląd, wgranie przeciągnięciem albo wyborem, usunięcie; logo trafia do e-maili organizacji). Nowa podorganizacja ($unit, `kind=unit`): nad formularzem wybór typu jednostki ze słownika (osobny formularz GET wysyłany od razu po zmianie, data-ss-autosubmit — formularz przeładowuje się z polami tego typu; bez skryptu przycisk), organizacja nadrzędna wymagana (wstępnie z `parent`), a pod kartami danych karta „Pola typu” z polami typu (OrganizationUnitType::fields(), pole unit_fields[i]; zapisane jako pola dodatkowe karty danych z nazwą typu jako grupą). $organization: ?Organization (null = nowa), $parents: Collection<Organization> (aktywne, bez edytowanej), $unit: bool, $unitTypes: ?Collection<OrganizationUnitType> (aktywne), $unitType: ?OrganizationUnitType (wybrany), $parentToken: string. --}}
@php
    $unit ??= false;
    $unitType ??= null;
    $parentToken ??= '';
    $title = $organization !== null ? text_action('edit') . ': ' . $organization->name : text($unit ? 'admiro::admin.organization_create_unit' : 'admiro::admin.organization_create');
    $fieldsOfType = $unitType?->fields() ?? [];
@endphp
<x-admiro::zone.layout :title="$title" :back="route('admiro.organizations.index')">
    @error('organization') <p class="ss-notice" role="alert"><x-admiro::icon name="alert-triangle" /> {{ $message }}</p> @enderror

    @if ($unit)
        @if ($unitTypes === null || $unitTypes->isEmpty())
            <p class="ss-notice"><x-admiro::icon name="info" /> {{ text('admiro::admin.organization_unit_types_none') }}</p>
        @else
            <form class="ss-card ss-inline-form ss-organization-kind" method="GET" action="{{ route('admiro.organizations.create') }}" data-ss-autosubmit>
                <input type="hidden" name="kind" value="{{ \Simplysmart\Admiro\Panel\Http\Controllers\OrganizationController::KIND_UNIT }}">
                @if ($parentToken !== '')
                    <input type="hidden" name="parent" value="{{ $parentToken }}">
                @endif
                <div class="ss-inline-form__text">
                    <span class="ss-onboarding-picker__name">{{ text('admiro::admin.organization_unit_type') }}</span>
                    <span class="ss-table__sub">{{ text('admiro::admin.organization_unit_type_hint') }}</span>
                </div>
                <div class="ss-field ss-inline-form__wide">
                    <label class="ss-sr-only" for="unit-type">{{ text('admiro::admin.organization_unit_type') }}</label>
                    <select class="ss-input" id="unit-type" name="type">
                        @foreach ($unitTypes as $option)
                            <option value="{{ $option->token }}" @selected($unitType?->id === $option->id)>{{ $option->name }}{{ $option->is_internal ? ' · ' . text('admiro::admin.organization_unit_type_internal') : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="ss-button" type="submit" data-ss-autosubmit-fallback>{{ text_action('filter') }}</button>
            </form>
        @endif
    @endif

    <form class="ss-form" method="POST" action="{{ $organization === null ? route('admiro.organizations.store') : route('admiro.organizations.update', ['organization' => $organization->token]) }}">
        @csrf
        @if ($organization !== null)
            @method('PUT')
        @endif
        @if ($unit && $unitType !== null)
            <input type="hidden" name="kind" value="{{ \Simplysmart\Admiro\Panel\Http\Controllers\OrganizationController::KIND_UNIT }}">
            <input type="hidden" name="type" value="{{ $unitType->token }}">
        @endif
        <x-admiro::organization.fields :organization="$organization">
            <div class="ss-field">
                <label class="ss-field__label" for="parent">{{ text('admiro::admin.organization_parent') }}</label>
                <select class="ss-input" id="parent" name="parent" @if ($unit) required @endif>
                    @unless ($unit)
                        <option value="">—</option>
                    @endunless
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->token }}" @selected(old('parent', $organization?->parent_id === $parent->id ? $parent->token : ($parentToken !== '' ? $parentToken : null)) === $parent->token)>{{ $parent->name }}</option>
                    @endforeach
                </select>
                @error('parent') <p class="ss-field__error" role="alert">{{ $message }}</p> @enderror
            </div>
        </x-admiro::organization.fields>

        @if ($unit && $unitType !== null && $fieldsOfType !== [])
            <section class="ss-card ss-organization-type-fields" aria-labelledby="unit-type-fields-title">
                <h2 class="ss-card__title" id="unit-type-fields-title"><x-admiro::icon :name="$unitType->iconName()" class="ss-button__icon" />{{ text('admiro::admin.organization_unit_type_fields', ['type' => $unitType->name]) }}</h2>
                <div class="ss-form">
                    @foreach ($fieldsOfType as $index => $field)
                        <x-admiro::input :id="'unit-field-' . $index" :name="\Simplysmart\Admiro\Panel\Http\Controllers\OrganizationController::UNIT_FIELDS . '[' . $index . ']'" :label="$field" :value="old(\Simplysmart\Admiro\Panel\Http\Controllers\OrganizationController::UNIT_FIELDS . '.' . $index)" maxlength="1000" />
                    @endforeach
                </div>
            </section>
        @endif

        <div class="ss-form-actions">
            <button class="ss-button ss-button--primary" type="submit" @if ($unit && $unitType === null) disabled @endif><x-admiro::icon name="check" class="ss-button__icon" />{{ text_action('save') }}</button>
        </div>
    </form>

    @if ($organization !== null)
        <x-admiro::organization.brand :organization="$organization" :url="static fn (\Simplysmart\Admiro\Enums\BrandAsset $asset, string $action): string => route('admiro.organizations.brand.' . $action, ['organization' => $organization->token, 'asset' => $asset->value])" :hint="text('admiro::admin.organization_brand_hint')" editable />
    @endif
</x-admiro::zone.layout>
