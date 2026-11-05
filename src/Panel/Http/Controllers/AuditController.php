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
use Illuminate\Http\Request;
use Simplysmart\Admiro\Panel\Http\AdminContext;
use Simplysmart\Admiro\Panel\Http\AuditLogPage;

/**
 * Dziennik zdarzeń (`audit.view`): logowania, blokady, role i akcje administratorów, od najnowszych, z filtrami
 * strefy, zdarzenia, frazy i zakresu dat (z gotowymi zakresami rok, miesiąc, tydzień, dzień), w teczce (panel/audit/log, dane z AuditLogPage — wspólne z zadaniem „Dziennik
 * zdarzeń” kreatora). Pierwsze otwarcie zamyka krok onboardingu „Dziennik zdarzeń”.
 */
final readonly class AuditController
{
    public function __invoke(Request $request, AuditLogPage $page, AdminContext $context): View
    {
        $data = $page->data($request);
        $kept = array_filter(['zone' => $data['filters']['zone'], 'event' => $data['filters']['event'], 'q' => $data['filters']['q']]);

        return view('admiro::panel.audit.index', $data + ['periods' => $page->periods($context->zone()->routeName('audit.index'), $kept, $data['filters'])]);
    }
}
