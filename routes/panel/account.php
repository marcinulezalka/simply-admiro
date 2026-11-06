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
use Simplysmart\Admiro\Panel\Enums\OnboardingStep;
use Simplysmart\Admiro\Panel\Enums\Permission;
use Simplysmart\Admiro\Panel\Http\Controllers\DashboardController;
use Simplysmart\Admiro\Panel\Http\Controllers\OnboardingController;
use Simplysmart\Admiro\Panel\Http\Controllers\SearchController;
use Simplysmart\Admiro\Panel\Http\Controllers\WikiController;
use Simplysmart\Admiro\Zones\ZonePermission;

/*
| Trasy dla zalogowanych administratorów (poziom Authenticated: Core dodaje auth:<guard>).
| Ścieżki względne, nazwy krótkie: prefiks URL, prefiks nazw "admiro." i middleware daje provider.
*/

Route::get('/', DashboardController::class)->name('dashboard');
Route::view('favorites', 'admiro::panel.favorites')->name('favorites');
Route::view('board', 'admiro::panel.board')->name('board');
Route::get('wiki', WikiController::class)->name('wiki');

Route::get('search', [SearchController::class, 'index'])->name('search');
Route::get('search/suggest', [SearchController::class, 'suggest'])->middleware('throttle:60,1')->name('search.suggest');

/*
| Obszar ustawień (dawny onboarding): przegląd zadań i zadanie pod settings/{krok}; zadania z własnym kontrolerem
| (OnboardingStep::OWN_ROUTES: typy jednostek, dokumenty prawne, aktualizacje słowników) mają trasy w zone.php.
*/
$wizardSteps = array_values(array_diff(array_column(OnboardingStep::cases(), 'value'), array_keys(OnboardingStep::OWN_ROUTES)));

Route::get('settings', [OnboardingController::class, 'index'])->name('settings.index');
Route::get('settings/languages/{code}/translations', [OnboardingController::class, 'translations'])
    ->where('code', '[a-z]{2,3}')
    ->middleware(ZonePermission::middleware(Permission::SettingsManage))
    ->name('settings.translations');
Route::get('settings/languages/translations/template', [OnboardingController::class, 'translationsTemplate'])
    ->middleware(ZonePermission::middleware(Permission::SettingsManage))
    ->name('settings.translations.template');
Route::get('settings/languages/translations/export', [OnboardingController::class, 'exportTranslations'])
    ->middleware(ZonePermission::middleware(Permission::SettingsManage))
    ->name('settings.translations.export');
Route::post('settings/languages/translations', [OnboardingController::class, 'importTranslations'])
    ->middleware([ZonePermission::middleware(Permission::SettingsManage), 'throttle:admiro.sign-in'])
    ->name('settings.translations.import');
Route::post('settings/languages/regional', [OnboardingController::class, 'saveRegional'])
    ->middleware([ZonePermission::middleware(Permission::SettingsManage), 'throttle:admiro.sign-in'])
    ->name('settings.regional');
Route::get('settings/{step}', [OnboardingController::class, 'show'])->whereIn('step', $wizardSteps)->name('settings.show');
Route::post('settings/{step}/confirm', [OnboardingController::class, 'confirm'])
    ->whereIn('step', $wizardSteps)
    ->middleware([ZonePermission::middleware(Permission::SettingsManage), 'throttle:admiro.sign-in'])
    ->name('settings.confirm');
