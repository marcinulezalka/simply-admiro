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

use Illuminate\Database\Migrations\Migration;
use Simplysmart\Admiro\Database\ColumnNames;
use Simplysmart\Admiro\Database\Seeders\OrganizationUnitTypeSeeder;
use Simplysmart\Admiro\Models\OrganizationUnitType;

/**
 * Nowe typy jednostek „Rejestracja” i „Jednostka ogólna” (seeder dodaje tylko brakujące) oraz pola podorganizacji
 * typów domyślnych w `json_attributes.fields` — tylko gdy typ nie ma jeszcze własnej listy; zapis przez model, więc
 * historia ma wpis. Cofnięcie nie zmienia danych.
 */
return new class extends Migration {
    public function up(): void
    {
        app(OrganizationUnitTypeSeeder::class)->run();

        OrganizationUnitType::query()->whereIn('code', array_keys(OrganizationUnitTypeSeeder::FIELDS))->each(static function (OrganizationUnitType $type): void {
            $attributes = $type->json_attributes ?? [];

            if (isset($attributes[OrganizationUnitType::FIELDS])) {
                return;
            }

            $attributes[OrganizationUnitType::FIELDS] = OrganizationUnitTypeSeeder::FIELDS[$type->code] ?? [];
            $type->forceFill([ColumnNames::JSON_ATTRIBUTES => $attributes])->save();
        });
    }

    public function down(): void {}
};
