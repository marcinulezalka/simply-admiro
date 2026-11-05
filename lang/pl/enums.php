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

return [

    'tax_rate_exempt_short' => 'zw',

    'social_network' => [
        'linkedin' => 'LinkedIn',
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'github' => 'GitHub',
        'youtube' => 'YouTube',
    ],

    'task_status' => [
        'open' => 'Otwarte',
        'in_progress' => 'W toku',
        'check' => 'Do sprawdzenia',
        'done' => 'Wykonane',
    ],

    'quick_command' => [
        'todo' => [
            'label' => 'Dodaj zadanie',
            'placeholder' => 'Nazwa zadania',
        ],
        'wiki' => [
            'label' => 'Szukaj w wiki',
            'placeholder' => 'Pojęcie albo pytanie',
        ],
    ],

    'dictionary_update_status' => [
        'pending' => 'Czeka na administratora',
        'approved' => 'Zatwierdzona, w kolejce',
        'done' => 'Wykonana',
        'failed' => 'Nieudana',
        'rejected' => 'Odrzucona',
    ],

    'record_status' => [
        'draft' => 'Szkic',
        'pending' => 'Oczekuje',
        'active' => 'Aktywny',
        'blocked' => 'Zablokowany',
        'migrating' => 'Migracja',
        'quarantined' => 'Kwarantanna',
        'archived' => 'Zarchiwizowany',
    ],

    'tax_rate_type' => [
        'standard' => 'Podstawowa',
        'reduced' => 'Obniżona',
        'super-reduced' => 'Super obniżona',
        'zero' => 'Zerowa',
        'exempt' => 'Zwolniona (zw)',
    ],

    'measure_unit_kind' => [
        'count' => 'Sztuki',
        'mass' => 'Masa',
        'length' => 'Długość',
        'area' => 'Powierzchnia',
        'volume' => 'Objętość',
        'time' => 'Czas',
        'energy' => 'Energia',
        'service' => 'Usługa',
        'packaging' => 'Opakowanie',
    ],

    'continent' => [
        'europe' => 'Europa',
        'asia' => 'Azja',
        'north-america' => 'Ameryka Północna',
        'south-america' => 'Ameryka Południowa',
        'africa' => 'Afryka',
        'oceania' => 'Oceania',
        'antarctica' => 'Antarktyda',
    ],

    'exchange_rate_source' => [
        'nbp' => 'NBP (tabela A)',
        'manual' => 'ręczny',
    ],

    'holiday_source' => [
        'nager' => 'kalendarz świąt',
        'manual' => 'ręczny',
    ],

];
