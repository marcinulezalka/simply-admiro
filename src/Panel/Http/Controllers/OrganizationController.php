<?php

declare(strict_types=1);

/**
 * This file is part of simplysmart/admiro.
 *
 * Copyright (c) 2026 Marcin Ulezalka <marcin.ulezalka@simplysmart.pl>
 *
 * Licensed under the Simplysmart Restricted Source License 1.0.
 * See the LICENSE file distributed with this source code.
 */

namespace Simplysmart\Admiro\Panel\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Simplysmart\Admiro\Attributes\CustomAttribute;
use Simplysmart\Admiro\Attributes\CustomAttributes;
use Simplysmart\Admiro\Models\OrganizationUnitType;
use Simplysmart\Admiro\Organizations\OrganizationUnitTypeManagement;
use Simplysmart\Admiro\Panel\Enums\Permission;
use Simplysmart\Admiro\Queries\Organizations\OrganizationUnitTypeList;
use Simplysmart\Admiro\Panel\Http\AdminAudit;
use Simplysmart\Admiro\Panel\Http\AdminContext;
use Simplysmart\Admiro\Database\ColumnNames;
use Simplysmart\Admiro\Models\Organization;
use Simplysmart\Admiro\Organizations\OrganizationChangeRejected;
use Simplysmart\Admiro\Organizations\OrganizationData;
use Simplysmart\Admiro\Organizations\OrganizationForm;
use Simplysmart\Admiro\Organizations\OrganizationManagement;
use Simplysmart\Admiro\Queries\Organizations\ActiveOrganizations;
use Simplysmart\Admiro\Queries\Organizations\OrganizationList;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Organizacje (firmy i oddziały): lista (`organizations.view`), zakładanie — nowa organizacja (najwyższy poziom) albo nowa
 * podorganizacja (`kind=unit`: organizacja nadrzędna, typ jednostki ze słownika i pola tego typu — OrganizationUnitType::fields(),
 * zapisane jako pola dodatkowe karty danych z nazwą typu jako grupą; typ ze strukturą wewnętrzną zakłada departament) —, zmiany, włączanie i wyłączanie
 * (`organizations.manage`; przełączenie wraca na stronę, z której przyszło — lista albo kreator onboardingu). Każda zmiana trafia do dziennika; członków obsługuje OrganizationMemberController,
 * a markę (logo, sygnet, ikona strony; karta w formularzu edycji) OrganizationBrandController.
 */
final readonly class OrganizationController
{
    /** Rodzaj zakładanej organizacji (`kind`): podorganizacja z typem i polami typu. */
    public const string KIND_UNIT = 'unit';

    /** Pole formularza z wartościami pól typu podorganizacji (indeks = pozycja w OrganizationUnitType::fields()). */
    public const string UNIT_FIELDS = 'unit_fields';

    public function __construct(
        private OrganizationList $organizations,
        private OrganizationManagement $management,
        private OrganizationForm $form,
        private AdminContext $context,
        private AdminAudit $audit,
        private Redirector $redirect,
    ) {}

    public function index(): View
    {
        $organizations = $this->organizations->all();

        return view('admiro::panel.organizations.index', [
            'organizations' => $organizations,
            'names' => $organizations->pluck(ColumnNames::NAME, ColumnNames::ID)->all(),
            'canManage' => $this->context->can(Permission::OrganizationsManage),
        ]);
    }

    public function create(Request $request, ActiveOrganizations $active, OrganizationUnitTypeList $types): View
    {
        $unit = $request->string('kind')->toString() === self::KIND_UNIT;
        $available = $unit ? $types->active() : null;

        return view('admiro::panel.organizations.form', [
            'organization' => null,
            'parents' => $active->all(),
            'unit' => $unit,
            'unitTypes' => $available,
            'unitType' => $available === null ? null : ($types->findActive($request->string('type')->toString()) ?? $available->first()),
            'parentToken' => $request->string('parent')->toString(),
        ]);
    }

    public function store(Request $request, ActiveOrganizations $active, OrganizationUnitTypeList $types, OrganizationUnitTypeManagement $unitTypes, CustomAttributes $attributes): RedirectResponse
    {
        $unit = $request->string('kind')->toString() === self::KIND_UNIT;
        [$data, $parent] = $this->validated($request, $active, $unit);
        $type = $unit ? $types->findActive($request->string('type')->toString()) : null;

        if ($unit && ($parent === null || $type === null)) {
            return $this->rejected();
        }

        try {
            $organization = $type?->is_internal === true ? $this->management->createDepartment($data, $parent) : $this->management->create($data, $parent);
        } catch (OrganizationChangeRejected) {
            return $this->rejected();
        }

        if ($type !== null) {
            $unitTypes->assign($organization, $type);
            $attributes->save($organization, [CustomAttributes::DEFAULT_SECTION => $this->typeFields($type, $request->input(self::UNIT_FIELDS))]);
        }

        $this->audit->record('organization created', organizationId: $organization->id);

        return $this->toIndex('organization_created');
    }

    public function edit(string $organization, ActiveOrganizations $active): View
    {
        $current = $this->organization($organization);

        return view('admiro::panel.organizations.form', [
            'organization' => $current,
            'parents' => $active->all()->reject(static fn(Organization $parent): bool => $parent->id === $current->id),
        ]);
    }

    public function update(Request $request, string $organization, ActiveOrganizations $active): RedirectResponse
    {
        $current = $this->organization($organization);
        [$data, $parent] = $this->validated($request, $active);

        try {
            $this->management->update($current, $data, $parent);
        } catch (OrganizationChangeRejected) {
            return $this->rejected();
        }

        $this->audit->record('organization updated', organizationId: $current->id);

        return $this->toIndex('organization_updated');
    }

    public function toggle(string $organization): RedirectResponse
    {
        $current = $this->organization($organization);
        $active = $current->getAttribute(ColumnNames::IS_ACTIVE) !== true;

        try {
            $this->management->setActive($current, $active);
        } catch (OrganizationChangeRejected) {
            return $this->rejected();
        }

        $this->audit->record($active ? 'organization enabled' : 'organization disabled', organizationId: $current->id);
        $fallback = route($this->context->zone()->routeName('organizations.index'));

        return $this->redirect->back(fallback: $fallback)->with('status', text('admiro::admin.' . ($active ? 'organization_enabled' : 'organization_disabled')));
    }

    /**
     * Przeniesienie jednostki w drzewie (pole `parent`: token aktywnej organizacji albo pusty — najwyższy poziom; np.
     * przeciągnięcie w drzewie kreatora onboardingu); `activate` włącza przy tym wyłączoną organizację (przeciągnięcie
     * z wyników wyszukiwania do drzewa aktywnych). Odmowa Core (cykl, operator, departament) to błąd formularza.
     */
    public function move(Request $request, string $organization, ActiveOrganizations $active): RedirectResponse
    {
        $current = $this->organization($organization);
        $validated = $request->validate(['parent' => ['nullable', 'string', 'max:' . Organization::TOKEN_LENGTH], 'activate' => ['nullable', 'boolean']]);
        $token = $validated['parent'] ?? null;
        $parent = is_string($token) && $token !== '' ? $active->find($token) ?? throw new NotFoundHttpException() : null;
        $activate = $request->boolean('activate') && $current->getAttribute(ColumnNames::IS_ACTIVE) !== true;

        try {
            $this->management->move($current, $parent);

            if ($activate) {
                $this->management->setActive($current, true);
            }
        } catch (OrganizationChangeRejected) {
            return $this->rejected();
        }

        $this->audit->record('organization moved', organizationId: $current->id, context: ['parent' => $parent?->token]);

        if ($activate) {
            $this->audit->record('organization enabled', organizationId: $current->id);
        }
        $fallback = route($this->context->zone()->routeName('organizations.index'));

        return $this->redirect->back(fallback: $fallback)->with('status', text('admiro::admin.organization_moved', ['name' => $current->name]));
    }

    /**
     * Dane organizacji (Organizations\OrganizationForm) i organizacja nadrzędna w jednej walidacji.
     *
     * @return array{OrganizationData, Organization|null}
     */
    private function validated(Request $request, ActiveOrganizations $active, bool $unit = false): array
    {
        $validated = $request->validate([
            ...$this->form->rules(),
            'parent' => [$unit ? 'required' : 'nullable', 'string', 'max:' . Organization::TOKEN_LENGTH],
            ...($unit ? [
                'type' => ['required', 'string'],
                self::UNIT_FIELDS => ['nullable', 'array', 'max:' . CustomAttributes::MAX_ROWS],
                self::UNIT_FIELDS . '.*' => ['nullable', 'string', 'max:' . CustomAttributes::VALUE_MAX],
            ] : []),
        ]);
        $parent = is_string($validated['parent'] ?? null) ? $active->find($validated['parent']) : null;

        return [$this->form->data($validated), $parent];
    }

    private function organization(string $token): Organization
    {
        return $this->organizations->find($token) ?? throw new NotFoundHttpException();
    }

    /**
     * Pola typu podorganizacji jako pola dodatkowe karty danych: grupa — nazwa typu, nazwa — pole typu, wartość
     * z formularza (po pozycji); pole bez wartości pominięte.
     *
     * @return list<CustomAttribute>
     */
    private function typeFields(OrganizationUnitType $type, mixed $values): array
    {
        $rows = [];

        foreach ($type->fields() as $index => $field) {
            $value = is_array($values) && is_string($values[$index] ?? null) ? trim($values[$index]) : '';

            if ($value !== '') {
                $rows[] = new CustomAttribute($type->name, $field, $value);
            }
        }

        return $rows;
    }

    private function rejected(): RedirectResponse
    {
        return $this->redirect->back()->withInput()->withErrors(['organization' => text('admiro::admin.organization_rejected')]);
    }

    private function toIndex(string $message): RedirectResponse
    {
        return $this->redirect->route($this->context->zone()->routeName('organizations.index'))->with('status', text('admiro::admin.' . $message));
    }
}
