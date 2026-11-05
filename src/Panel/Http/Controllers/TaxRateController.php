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

use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Validation\Rule;
use Simplysmart\Admiro\Panel\Enums\OnboardingStep;
use Simplysmart\Admiro\Panel\Enums\Permission;
use Simplysmart\Admiro\Panel\Http\AdminAudit;
use Simplysmart\Admiro\Panel\Http\AdminContext;
use Simplysmart\Admiro\Enums\TaxRateType;
use Simplysmart\Admiro\Localization\Dictionary;
use Simplysmart\Admiro\Localization\DictionaryChangeRejected;
use Simplysmart\Admiro\Localization\DictionaryManagement;
use Simplysmart\Admiro\Models\Dictionaries\Country;
use Simplysmart\Admiro\Queries\Dictionaries\DictionaryList;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Stawki VAT kraju (`settings.view`): historia stawek, nowa stawka od daty i zakończenie stawki (`settings.manage`).
 */
final readonly class TaxRateController
{
    public function __construct(
        private DictionaryList $dictionaries,
        private AdminContext $context,
        private Redirector $redirect,
    ) {}

    public function index(string $country): View
    {
        $current = $this->country($country);

        return view('admiro::panel.dictionaries.tax-rates', [
            'country' => $current,
            'rates' => $this->dictionaries->taxRates($current),
            'types' => TaxRateType::cases(),
            'canManage' => $this->context->can(Permission::SettingsManage),
        ]);
    }

    public function store(Request $request, string $country, DictionaryManagement $management, AdminAudit $audit): RedirectResponse
    {
        $current = $this->country($country);
        $validated = $request->validate([
            'type' => ['required', Rule::enum(TaxRateType::class)],
            'rate' => ['nullable', 'numeric', 'between:0,100'],
            'valid_from' => ['required', 'date_format:Y-m-d'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);
        $type = TaxRateType::from(is_string($validated['type']) ? $validated['type'] : '');
        $rate = $validated['rate'] ?? null;
        $note = $validated['note'] ?? null;

        try {
            $management->addTaxRate($current, $type, is_numeric($rate) ? (string) $rate : null, $this->date($validated['valid_from']), is_string($note) ? $note : null);
        } catch (DictionaryChangeRejected) {
            return $this->back($current)->withInput()->withErrors(['rate' => text('admiro::admin.tax_rate_rejected')]);
        }

        $audit->record('tax rate added', context: ['country' => $current->alpha_code_2, 'type' => $type->value, 'rate' => is_numeric($rate) ? (string) $rate : null]);

        return $this->back($current)->with('status', text('admiro::admin.tax_rate_saved'));
    }

    public function end(Request $request, string $country, string $rate, DictionaryManagement $management, AdminAudit $audit): RedirectResponse
    {
        $current = $this->country($country);
        $taxRate = $this->dictionaries->taxRate($current, $rate) ?? throw new NotFoundHttpException();
        $validated = $request->validate(['valid_to' => ['required', 'date_format:Y-m-d']]);

        try {
            $management->endTaxRate($taxRate, $this->date($validated['valid_to']));
        } catch (DictionaryChangeRejected) {
            return $this->back($current)->withErrors(['rate_end' => text('admiro::admin.tax_rate_rejected')]);
        }

        $audit->record('tax rate ended', context: ['country' => $current->alpha_code_2, 'tax_rate_id' => $taxRate->id]);

        return $this->back($current)->with('status', text('admiro::admin.tax_rate_saved'));
    }

    private function country(string $code): Country
    {
        $country = $this->dictionaries->find(Dictionary::Countries, strtoupper($code));

        return $country instanceof Country ? $country : throw new NotFoundHttpException();
    }

    private function date(mixed $value): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('Y-m-d', is_string($value) ? $value : '')?->startOfDay() ?? throw new NotFoundHttpException();
    }

    /**
     * Powrót na stronę stawek kraju albo — z polem `onboarding` = taxes — do zadania „Stawki podatkowe” kreatora z tym
     * krajem i zakładką z pola `folder` (OnboardingController::TAX_RATES_FOLDER albo TAX_ADD_FOLDER).
     */
    private function back(Country $country): RedirectResponse
    {
        if (request()->string('onboarding')->toString() !== OnboardingStep::Taxes->value) {
            return $this->redirect->route($this->context->zone()->routeName('tax-rates.index'), ['country' => $country->alpha_code_2]);
        }

        $back = $this->redirect->route($this->context->zone()->routeName('onboarding.show'), ['step' => OnboardingStep::Taxes->value, 'tax_country' => $country->alpha_code_2]);
        $folder = request()->string('folder')->toString();

        return in_array($folder, [OnboardingController::TAX_RATES_FOLDER, OnboardingController::TAX_ADD_FOLDER], true) ? $back->with(OnboardingController::FOLDER, $folder) : $back;
    }
}
