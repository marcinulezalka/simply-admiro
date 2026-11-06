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

namespace Simplysmart\Admiro\Http\Controllers\Account;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Simplysmart\Admiro\Auth\AccessRevocationReason;
use Simplysmart\Admiro\Auth\Devices\DeviceCookie;
use Simplysmart\Admiro\Auth\PinLength;
use Simplysmart\Admiro\Auth\Recovery\RecoveryEmailRegistration;
use Simplysmart\Admiro\Auth\RevokeAccountAccess;
use Simplysmart\Admiro\Auth\SignIn\SignOut;
use Simplysmart\Admiro\Contracts\CurrentAccount;
use Simplysmart\Admiro\Contracts\CurrentZone;
use Simplysmart\Admiro\Contracts\TrustedDeviceRepository;
use Simplysmart\Admiro\Http\AccountRoutes;
use Simplysmart\Admiro\Queries\Audit\AccountHistory;
use Simplysmart\Admiro\Zones\ZoneRedirects;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * Bezpieczeństwo zalogowanego konta na jednej stronie: zmiana PIN-u (sekcja `pin`), zapasowy adres e-mail
 * (sekcja `recovery`, RecoveryEmailController), zaufane urządzenia
 * (sekcja `devices`, gdy strefa je ma), ostatnie zdarzenia konta z wyszukiwarką frazy (`q`) i wylogowanie ze wszystkich
 * urządzeń.
 * Dawne adresy sekcji (`account.pin`, `account.devices`) przekierowują do kotwicy na tej stronie.
 */
final readonly class SecurityController
{
    /** Fraza wyszukiwarki historii konta w nagłówku strony (z frazą wybrana jest zakładka „Historia”). */
    public const string SEARCH_FIELD = 'q';

    /** Kotwica zakładki „Historia”. */
    public const string SECTION_HISTORY = 'history';

    public function __construct(
        private CurrentZone $zone,
        private CurrentAccount $account,
        private Redirector $redirect,
    ) {}

    public function show(Request $request, TrustedDeviceRepository $devices, DeviceCookie $cookie, AccountHistory $history, RecoveryEmailRegistration $recovery): View
    {
        $zone = $this->zone->get();
        $settings = $zone->auth();
        $accountId = $this->account->id() ?? throw new AccessDeniedHttpException();
        $term = $request->query(self::SEARCH_FIELD);
        $term = is_string($term) && trim($term) !== '' ? trim($term) : null;

        return view('admiro::account.security', [
            'currentPinLength' => PinLength::accepted(),
            'pinLength' => $settings->pinLength,
            'codeLength' => $settings->codeLength,
            'devices' => $settings->trustedDevicesEnabled ? $devices->activeFor($accountId) : null,
            'currentSelector' => $settings->trustedDevicesEnabled ? $cookie->read($zone, $request)?->selector : null,
            'term' => $term,
            'history' => $history->recent($zone->name, $accountId, search: $term),
            'lastEvent' => $history->recent($zone->name, $accountId, 1)->first(),
            'recoveryEmail' => $this->account->require()->recoveryEmail(),
            'pendingRecoveryEmail' => $recovery->pending($request),
        ]);
    }

    /**
     * Dawny adres sekcji: przekierowanie do jej kotwicy na stronie bezpieczeństwa.
     */
    public function section(string $section): RedirectResponse
    {
        return self::redirectTo($this->redirect, $this->zone, $section);
    }

    /**
     * Wylogowanie ze wszystkich urządzeń: nowa epoka konta (każda sesja w strefie wygasa), odwołanie zaufanych
     * urządzeń i wylogowanie bieżącej sesji; powrót do logowania z komunikatem.
     */
    public function signOutEverywhere(Request $request, RevokeAccountAccess $revoke, SignOut $signOut): RedirectResponse
    {
        $zone = $this->zone->get();

        $revoke->handle($zone, $this->account->require(), AccessRevocationReason::SignedOutEverywhere);
        $signOut->handle($request);

        return $this->redirect->route($zone->routeName(ZoneRedirects::LOGIN_ROUTE))->with('status', text('account.signed_out_everywhere'));
    }

    /**
     * Strona bezpieczeństwa przewinięta do sekcji (`pin`, `devices`); dla kontrolerów zmian w tych sekcjach.
     */
    public static function redirectTo(Redirector $redirect, CurrentZone $zone, string $section): RedirectResponse
    {
        return $redirect->to($redirect->getUrlGenerator()->route($zone->get()->routeName(AccountRoutes::SECURITY)) . '#' . $section);
    }
}
