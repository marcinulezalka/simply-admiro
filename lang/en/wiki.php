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

/*
 * Glossary (Wiki\Wiki, x-admiro::wiki-tip): <key>.term — keyword, .definition — the system's definition,
 * .example — an example (optional). A package or the application may override a term with its own definition.
 */
return [
    'label' => 'Wiki',
    'example' => 'Example',
    'usage' => 'How to use',
    'title' => 'Wiki — glossary',
    'lead' => 'The system’s terms in one place: definitions, examples and answers to common questions. Every entry has a wiki-… tag you can link to.',
    'search_label' => 'Search the glossary',
    'search_placeholder' => 'Term, definition or question',
    'qa' => 'Entry with a question and answer',
    'none' => 'No terms match “:term”.',
    'organizacja' => [
        'term' => 'Organization',
        'definition' => 'A company or one of its units where zone accounts work. An organization has its own data, members and roles, and organizations form a tree: company → branches → departments. A disabled organization stays in the system with its data; only its members cannot work in it.',
        'example' => 'Nowak Medical Group (company) → North Branch (a unit with its own data) → Cardiology clinic (a department of the branch).',
    ],
    'organizacja-operatora' => [
        'term' => 'Operator organization',
        'question' => 'Can the operator organization be disabled or moved?',
        'definition' => 'The organization that runs the application. Always active and at the top of the tree; administrators and zones without customer organizations work in it.',
        'example' => 'A company deploying the system for its customers — its administrator accounts belong to no customer organization.',
    ],
    'departament' => [
        'term' => 'Department',
        'question' => 'How does a department differ from a branch?',
        'definition' => 'A division of a unit: a separate work context with its own members and roles, but without its own data — the data belongs to the unit. It always sits directly under the unit and has no organizations under it.',
        'example' => 'The cardiology clinic in the North Branch: its doctor works in its context, and the patients are the branch’s patients.',
    ],
    'strefa' => [
        'term' => 'Zone',
        'question' => 'Can one person work in several zones?',
        'definition' => 'A separate part of the application with its own accounts, sign-in, session and permissions. One organization may have members from several zones, but zones never share accounts.',
        'example' => 'The administrators’ zone and the staff zone: the same person has two independent accounts and signs in to each separately.',
    ],
    'wlasciciel' => [
        'term' => 'Owner',
        'definition' => 'A zone account with the owner role in an organization: it manages the organization in its zone and adds further members with roles. An administrator creates it.',
        'example' => 'An administrator creates the owner for the North Branch, and the owner adds doctors and reception.',
    ],
    'zasady-logowania' => [
        'term' => 'Sign-in rules',
        'question' => 'When does signing in need a code from my e-mail?',
        'definition' => 'You sign in with your account e-mail, your PIN and a one-time code sent to that address. The zone decides whether the code is needed at every sign-in or only on a new device — then a trusted device needs your PIN only.',
        'example' => 'First sign-in on a new laptop: address, e-mailed code and PIN. The next ones on the same laptop: PIN only.',
    ],
    'pin' => [
        'term' => 'PIN',
        'definition' => 'Your account’s secret number that confirms sign-in and unlocks the screen. You choose it yourself; the zone sets its length, shown in the footer of the “Change PIN” tab.',
        'usage' => 'Security → “Change PIN”: send a code to your e-mail, enter your current PIN, the e-mailed code and the new PIN twice, then save.',
    ],
    'adres-awaryjny' => [
        'term' => 'Recovery e-mail',
        'question' => 'What do I do if I forget my PIN?',
        'definition' => 'A spare e-mail address that receives a code letting you remove a forgotten PIN without an administrator. Signing in still needs your account address; the recovery address must be a different one.',
        'usage' => 'Security → “Recovery e-mail”: enter the address and send a code, then enter the code from that mailbox and confirm. You can change or remove the address.',
    ],
    'zaufane-urzadzenie' => [
        'term' => 'Trusted device',
        'definition' => 'A browser where you signed in with an e-mailed code and which the zone remembers. On a trusted device you sign in with your PIN only, until its expiry date.',
        'usage' => 'Security → “Trusted devices”: revoke a device you no longer use, or all of them at once. The current device is marked “this device”.',
    ],
    'wyloguj-wszedzie' => [
        'term' => 'Signing out of all devices',
        'question' => 'What do I do if someone may know my PIN or have signed in to my account?',
        'definition' => 'Ends every session of this account, including the current one, and revokes trusted devices. The next sign-in will need an e-mailed code.',
        'usage' => 'Change your PIN first, then Security → “Sign out of all devices”.',
    ],
    'historia-konta' => [
        'term' => 'Account history',
        'definition' => 'Recent events of your account: sign-ins and sign-outs, rejected PINs and lockouts, PIN and recovery e-mail changes, trusted devices. No IP addresses and no events of other accounts.',
        'usage' => 'Security → “Recent account events” or the search in the page header. If you do not recognize something, change your PIN and sign out of all devices.',
    ],
    'motyw' => [
        'term' => 'Theme',
        'definition' => 'The light or dark look of the whole application. The dark theme is easier on the eyes in low light; without a choice the system theme applies.',
        'usage' => 'Personalization → “Theme”: choose “Light” or “Dark”. High contrast is in the “WCAG accessibility” tab.',
    ],
    'kontrast-wcag' => [
        'term' => 'WCAG high contrast',
        'question' => 'The text is not clear enough for me — what can I change?',
        'definition' => 'Themes with a contrast of at least 7:1 (level AAA of the WCAG 2.2 guidelines): black text on white or yellow on black. They replace the light or dark theme.',
        'usage' => 'Personalization → “WCAG accessibility” → “High contrast”. Back to the usual look: the “Theme” tab.',
    ],
    'rozmiar-tekstu' => [
        'term' => 'Text size',
        'definition' => 'Enlarges the whole page together with its layout — A normal, AA large, AAA largest — so nothing overlaps (WCAG 1.4.4).',
        'usage' => 'Personalization → “WCAG accessibility” → “Text size”: choose A, AA or AAA. The same choice is in the “Accessibility” tile of the side panel.',
    ],
    'szerokosc-tresci' => [
        'term' => 'Content width',
        'definition' => 'Page content across the whole window or in a centered column, easier to read on a wide screen.',
    ],
    'kolorystyka' => [
        'term' => 'Colour scheme',
        'definition' => 'The accent colour of the application: buttons, links and selections. The zone sets which colour schemes you can choose.',
    ],
    'kroj-pisma' => [
        'term' => 'Typeface',
        'definition' => 'Fonts of headings and text. Besides the zone’s base typeface you can choose one of the typefaces the zone offers.',
    ],
];
