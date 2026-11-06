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

use Illuminate\Support\Facades\Route;
use Simplysmart\Admiro\Panel\Enums\Permission;
use Simplysmart\Admiro\Panel\Http\AccountAction;
use Simplysmart\Admiro\Panel\Http\Controllers\AccountActionController;
use Simplysmart\Admiro\Panel\Http\Controllers\AdministratorController;
use Simplysmart\Admiro\Panel\Http\Controllers\AuditController;
use Simplysmart\Admiro\Panel\Http\Controllers\DictionaryController;
use Simplysmart\Admiro\Panel\Http\Controllers\DictionaryUpdateController;
use Simplysmart\Admiro\Panel\Http\Controllers\ExchangeRateController;
use Simplysmart\Admiro\Panel\Http\Controllers\HolidayController;
use Simplysmart\Admiro\Panel\Http\Controllers\LegalDocumentController;
use Simplysmart\Admiro\Panel\Http\Controllers\TaxRateController;
use Simplysmart\Admiro\Panel\Http\Controllers\UnitTypeController;
use Simplysmart\Admiro\Panel\Http\Controllers\OrganizationBrandController;
use Simplysmart\Admiro\Panel\Http\Controllers\OrganizationController;
use Simplysmart\Admiro\Panel\Http\Controllers\OrganizationMemberController;
use Simplysmart\Admiro\Panel\Http\Controllers\OwnerController;
use Simplysmart\Admiro\Panel\Http\Controllers\ZoneController;
use Simplysmart\Admiro\Enums\BrandAsset;
use Simplysmart\Admiro\Zones\ZonePermission;

/*
| Sekcje panelu z uprawnieniem (poziom Authenticated: Core dodaje auth:<guard>; uprawnienie sprawdza
| zone.permission w organizacji operatora). Ścieżki względne, nazwy krótkie: prefiks "admiro." daje provider.
*/

Route::middleware(ZonePermission::middleware(Permission::ZonesView))->group(static function (): void {
    Route::get('zones', [ZoneController::class, 'index'])->name('zones.index');
    Route::get('zones/{managedZone}/accounts', [ZoneController::class, 'accounts'])->name('zones.accounts');
});

Route::post('zones/{managedZone}/accounts/{account}/{action}', AccountActionController::class)
    ->whereIn('action', array_column(AccountAction::cases(), 'value'))
    ->middleware([ZonePermission::middleware(Permission::AccountsManage), 'throttle:admiro.sign-in'])
    ->name('zones.accounts.action');

Route::middleware(ZonePermission::middleware(Permission::OwnersAssign))->group(static function (): void {
    Route::get('owners/create', [OwnerController::class, 'create'])->name('owners.create');
    Route::post('owners', [OwnerController::class, 'store'])->middleware('throttle:admiro.sign-in')->name('owners.store');
});

Route::middleware(ZonePermission::middleware(Permission::UsersManage))->group(static function (): void {
    Route::post('administrators/{account}/roles', [AdministratorController::class, 'assign'])->middleware('throttle:admiro.sign-in')->name('administrators.roles.assign');
    Route::delete('administrators/{account}/roles/{role}', [AdministratorController::class, 'revoke'])->middleware('throttle:admiro.sign-in')->name('administrators.roles.revoke');
    Route::post('administrators/{account}/roles/{role}/toggle', [AdministratorController::class, 'toggle'])->middleware('throttle:admiro.sign-in')->name('administrators.roles.toggle');
});

Route::middleware(ZonePermission::middleware(Permission::OrganizationsManage))->group(static function (): void {
    Route::get('organizations/create', [OrganizationController::class, 'create'])->name('organizations.create');
    Route::post('organizations', [OrganizationController::class, 'store'])->middleware('throttle:admiro.sign-in')->name('organizations.store');
    Route::get('organizations/{organization}/edit', [OrganizationController::class, 'edit'])->name('organizations.edit');
    Route::put('organizations/{organization}', [OrganizationController::class, 'update'])->middleware('throttle:admiro.sign-in')->name('organizations.update');
    Route::post('organizations/{organization}/toggle', [OrganizationController::class, 'toggle'])->middleware('throttle:admiro.sign-in')->name('organizations.toggle');
    Route::put('organizations/{organization}/parent', [OrganizationController::class, 'move'])->middleware('throttle:admiro.sign-in')->name('organizations.move');
    Route::delete('organizations/{organization}/members/{managedZone}/{account}', [OrganizationMemberController::class, 'remove'])->middleware('throttle:admiro.sign-in')->name('organizations.members.remove');
    Route::get('organizations/{organization}/brand/{asset}', [OrganizationBrandController::class, 'show'])->whereIn('asset', array_column(BrandAsset::cases(), 'value'))->name('organizations.brand.show');
    Route::post('organizations/{organization}/brand/{asset}', [OrganizationBrandController::class, 'store'])->whereIn('asset', array_column(BrandAsset::cases(), 'value'))->middleware('throttle:admiro.sign-in')->name('organizations.brand.store');
    Route::delete('organizations/{organization}/brand/{asset}', [OrganizationBrandController::class, 'destroy'])->whereIn('asset', array_column(BrandAsset::cases(), 'value'))->middleware('throttle:admiro.sign-in')->name('organizations.brand.destroy');
});

Route::middleware(ZonePermission::middleware(Permission::OrganizationsView))->group(static function (): void {
    Route::get('organizations', [OrganizationController::class, 'index'])->name('organizations.index');
    Route::get('organizations/{organization}/members', [OrganizationMemberController::class, 'index'])->name('organizations.members');
});

Route::get('audit', AuditController::class)->middleware(ZonePermission::middleware(Permission::AuditView))->name('audit.index');

Route::middleware(ZonePermission::middleware(Permission::SettingsView))->group(static function (): void {
    Route::get('settings/legal/{document}', [LegalDocumentController::class, 'index'])->name('legal-documents.index');
    Route::get('settings/unit-types', [UnitTypeController::class, 'index'])->name('unit-types.index');
    Route::get('settings/dictionary-updates', [DictionaryUpdateController::class, 'index'])->name('dictionary-updates.index');
});

Route::middleware([ZonePermission::middleware(Permission::SettingsManage), 'throttle:admiro.sign-in'])->group(static function (): void {
    Route::post('settings/dictionaries/{dictionary}/{code}/toggle', [DictionaryController::class, 'toggle'])->name('dictionaries.toggle');
    Route::post('settings/dictionary-updates/{dictionaryRequest}/approve', [DictionaryUpdateController::class, 'approve'])->name('dictionary-updates.approve');
    Route::post('settings/dictionary-updates/{dictionaryRequest}/reject', [DictionaryUpdateController::class, 'reject'])->name('dictionary-updates.reject');
    Route::post('settings/taxes/{country}', [TaxRateController::class, 'store'])->where('country', '[A-Za-z]{2}')->name('tax-rates.store');
    Route::put('settings/taxes/{country}/{rate}', [TaxRateController::class, 'end'])->where('country', '[A-Za-z]{2}')->name('tax-rates.end');
    Route::post('settings/currencies/rates/sync', [ExchangeRateController::class, 'sync'])->name('exchange-rates.sync');
    Route::post('settings/currencies/rates', [ExchangeRateController::class, 'store'])->name('exchange-rates.store');
    Route::delete('settings/currencies/rates/{rate}', [ExchangeRateController::class, 'destroy'])->name('exchange-rates.destroy');
    Route::put('settings/legal/{document}', [LegalDocumentController::class, 'update'])->name('legal-documents.update');
    Route::post('settings/legal/{document}/publish', [LegalDocumentController::class, 'publish'])->name('legal-documents.publish');
    Route::post('settings/calendar/holidays/sync', [HolidayController::class, 'sync'])->name('holidays.sync');
    Route::post('settings/calendar/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::delete('settings/calendar/holidays/{country}/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');
    Route::post('settings/unit-types', [UnitTypeController::class, 'store'])->name('unit-types.store');
    Route::put('settings/unit-types/{unitType}', [UnitTypeController::class, 'update'])->name('unit-types.update');
    Route::post('settings/unit-types/{unitType}/toggle', [UnitTypeController::class, 'toggle'])->name('unit-types.toggle');
});
