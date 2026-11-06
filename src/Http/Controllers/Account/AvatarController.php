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

use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Redirector;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Simplysmart\Admiro\Contracts\CurrentAccount;
use Simplysmart\Admiro\Contracts\CurrentZone;
use Simplysmart\Admiro\Http\AccountRoutes;
use Simplysmart\Admiro\Profile\AccountAvatar;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Zdjęcie awatara zalogowanego konta (pole upuszczania obok wizytówki w profilu): podgląd tylko dla właściciela
 * (prywatny dysk, bez pamięci podręcznej), zapis i usunięcie przez Profile\AccountAvatar; po zmianie powrót na profil.
 */
final readonly class AvatarController
{
    public const string FILE = 'avatar';

    public function __construct(
        private CurrentZone $zone,
        private CurrentAccount $current,
        private AccountAvatar $avatar,
        private Redirector $redirect,
        private ResponseFactory $responses,
    ) {}

    public function show(): Response
    {
        $file = $this->avatar->file($this->current->require()) ?? throw new NotFoundHttpException();

        return $this->responses->make($file->contents, 200, [
            'Content-Type' => $file->mimeType,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $file = $request->validate([
            self::FILE => ['required', 'file', 'image', 'mimes:' . implode(',', AccountAvatar::EXTENSIONS), 'max:' . AccountAvatar::MAX_KILOBYTES],
        ])[self::FILE];

        try {
            if (! $file instanceof UploadedFile) {
                throw new InvalidArgumentException('No avatar file.');
            }

            $this->avatar->store($this->current->require(), $this->zone->get()->name, $file);
        } catch (InvalidArgumentException) {
            throw ValidationException::withMessages([self::FILE => text('account.avatar_rejected')]);
        }

        return $this->toProfile('account.avatar_saved');
    }

    public function destroy(): RedirectResponse
    {
        $this->avatar->remove($this->current->require());

        return $this->toProfile('account.avatar_removed');
    }

    private function toProfile(string $message): RedirectResponse
    {
        return $this->redirect->route($this->zone->get()->routeName(AccountRoutes::PROFILE))->with('status', text($message));
    }
}
