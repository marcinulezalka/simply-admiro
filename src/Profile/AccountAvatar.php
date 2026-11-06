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

namespace Simplysmart\Admiro\Profile;

use Illuminate\Config\Repository;
use Illuminate\Contracts\Filesystem\Factory as FilesystemFactory;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;
use Simplysmart\Admiro\Database\ColumnNames;
use Simplysmart\Admiro\Enums\BrandAsset;
use Simplysmart\Admiro\Http\AccountRoutes;
use Simplysmart\Admiro\Mail\BrandFile;
use Simplysmart\Admiro\Models\ZoneAccount;
use Simplysmart\Admiro\Zones\ZoneDefinition;

/**
 * Zdjęcie awatara konta strefy — jedyne miejsce jego zmiany. Plik leży na prywatnym dysku `admiro.account_avatar.disk`
 * (`accounts/<strefa>/<token>/avatar-<skrót>.<rozszerzenie>`), a wpis `json_attributes.avatar` (ścieżka, MIME) zmienia
 * się przez model, więc trafia do historii tabeli kont. Bez zdjęcia awatar pokazuje inicjały w kolorze konta. Adres
 * zdjęcia (url()) podają profil i layouty stref (awatar w menu konta i stopce), więc wgrane zdjęcie widać w całym systemie.
 */
final readonly class AccountAvatar
{
    public const string ATTRIBUTE = 'avatar';

    /** Dozwolone rozszerzenia (z zawartości pliku, nie z nazwy). */
    public const array EXTENSIONS = ['png', 'jpg', 'jpeg', 'webp'];

    /** Największy rozmiar zdjęcia w KB (reguła walidacji `max`). */
    public const int MAX_KILOBYTES = 2048;

    /** Parametr adresu podglądu z wersją zdjęcia (url()). */
    public const string VERSION_PARAMETER = 'v';

    private const string PATH = 'path';

    private const string MIME = 'mime';

    private const string DIRECTORY = 'accounts/%s/%s';

    public function __construct(
        private FilesystemFactory $filesystems,
        private Repository $config,
        private UrlGenerator $urls,
    ) {}

    /**
     * Zapisuje zdjęcie i usuwa poprzednie.
     *
     * @throws InvalidArgumentException Gdy format nie jest obrazem z EXTENSIONS albo pliku nie da się odczytać.
     */
    public function store(ZoneAccount $account, string $zone, UploadedFile $file): void
    {
        $extension = strtolower((string) $file->guessExtension());
        $contents = $file->get();
        $token = $account->getAttribute(ColumnNames::TOKEN);

        if (! in_array($extension, self::EXTENSIONS, true) || ! is_string($contents) || ! is_string($token)) {
            throw new InvalidArgumentException('The avatar must be a .' . implode('/.', self::EXTENSIONS) . ' image.');
        }

        $path = sprintf(self::DIRECTORY, $zone, $token) . '/avatar-' . substr(hash('xxh3', $contents), 0, 16) . ".{$extension}";
        $previous = $this->entry($account)[self::PATH] ?? null;

        $this->disk()->put($path, $contents);
        $this->write($account, [self::PATH => $path, self::MIME => $extension === 'webp' ? 'image/webp' : BrandAsset::mimeType($extension)]);

        if ($previous !== null && $previous !== $path) {
            $this->disk()->delete($previous);
        }
    }

    public function remove(ZoneAccount $account): void
    {
        $previous = $this->entry($account)[self::PATH] ?? null;

        if ($previous === null) {
            return;
        }

        $this->write($account, null);
        $this->disk()->delete($previous);
    }

    public function has(ZoneAccount $account): bool
    {
        return $this->entry($account) !== [];
    }

    /**
     * Wersja zdjęcia do adresu podglądu (zmienia się z każdym nowym plikiem, więc przeglądarka nie pokaże starego)
     * albo null, gdy konto nie ma zdjęcia.
     */
    public function version(ZoneAccount $account): ?string
    {
        $path = $this->entry($account)[self::PATH] ?? null;

        return $path === null ? null : substr(hash('xxh3', $path), 0, 8);
    }

    /**
     * Adres podglądu zdjęcia zalogowanego konta (trasa account.avatar strefy, z wersją pliku) albo null, gdy konto nie
     * ma zdjęcia — wtedy awatar pokazuje inicjały.
     */
    public function url(ZoneDefinition $zone, ZoneAccount $account): ?string
    {
        $version = $this->version($account);

        return $version === null ? null : $this->urls->route($zone->routeName(AccountRoutes::AVATAR), [self::VERSION_PARAMETER => $version]);
    }

    /**
     * Zdjęcie konta albo null, gdy go nie ustawiono (albo zniknęło z dysku).
     */
    public function file(ZoneAccount $account): ?BrandFile
    {
        $entry = $this->entry($account);
        $path = $entry[self::PATH] ?? null;
        $contents = $path === null ? null : $this->disk()->get($path);

        return $path === null || ! is_string($contents) ? null : new BrandFile($contents, $entry[self::MIME] ?? 'application/octet-stream', basename($path));
    }

    /**
     * @return array{path?: string, mime?: string}
     */
    private function entry(ZoneAccount $account): array
    {
        $attributes = $account->getAttribute(ColumnNames::JSON_ATTRIBUTES);
        $entry = is_array($attributes) ? ($attributes[self::ATTRIBUTE] ?? null) : null;

        if (! is_array($entry) || ! is_string($entry[self::PATH] ?? null)) {
            return [];
        }

        return array_filter([self::PATH => $entry[self::PATH], self::MIME => is_string($entry[self::MIME] ?? null) ? $entry[self::MIME] : null], is_string(...));
    }

    /**
     * @param array{path: string, mime: string}|null $entry Null usuwa wpis.
     */
    private function write(ZoneAccount $account, ?array $entry): void
    {
        $attributes = $account->getAttribute(ColumnNames::JSON_ATTRIBUTES);
        $attributes = is_array($attributes) ? $attributes : [];

        if ($entry === null) {
            unset($attributes[self::ATTRIBUTE]);
        } else {
            $attributes[self::ATTRIBUTE] = $entry;
        }

        $account->forceFill([ColumnNames::JSON_ATTRIBUTES => $attributes === [] ? null : $attributes])->save();
    }

    private function disk(): Filesystem
    {
        return $this->filesystems->disk($this->config->string('admiro.account_avatar.disk'));
    }
}
