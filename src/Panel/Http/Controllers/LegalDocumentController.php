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

use Simplysmart\Admiro\Panel\Http\AdmiroNavigation;
use Simplysmart\Admiro\Panel\Onboarding\WizardPage;
use Simplysmart\Admiro\Panel\Enums\OnboardingStep;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Simplysmart\Admiro\Panel\Enums\Permission;
use Simplysmart\Admiro\Panel\Http\AdminAudit;
use Simplysmart\Admiro\Panel\Http\AdminContext;
use Simplysmart\Admiro\Contracts\InterfaceLocales;
use Simplysmart\Admiro\Enums\LegalDocumentType;
use Simplysmart\Admiro\Legal\LegalDocumentRejected;
use Simplysmart\Admiro\Legal\LegalDocuments;
use Simplysmart\Admiro\Queries\Cookies\ConsentCounts;
use Simplysmart\Admiro\Queries\Legal\LegalDocumentVersions;

/**
 * Zadanie „Dokumenty prawne” obszaru ustawień (`settings.view`, w kreatorze przez Panel\Onboarding\WizardPage, z zakładkami
 * dokumentów; polityka cookies, polityka prywatności, klauzula RODO — dokument z adresu,
 * nieznany → 404): szkic z tytułem i treścią Markdown w każdym języku interfejsu i opublikowane wersje, przy polityce
 * cookies także liczba zgód według decyzji z ostatnich dni; zapis szkicu i publikacja nowej wersji
 * (`settings.manage`, w dzienniku zdarzeń; nowa wersja polityki cookies wymaga ponownej zgody odwiedzających).
 */
final readonly class LegalDocumentController
{
    private const int BODY_MAX_LENGTH = 100000;

    private const int CONSENT_STATS_DAYS = 30;

    public function __construct(
        private AdminContext $context,
        private LegalDocumentVersions $versions,
        private InterfaceLocales $locales,
        private AdminAudit $audit,
        private Redirector $redirect,
    ) {}

    public function index(LegalDocumentType $document, ConsentCounts $consents, WizardPage $wizard, AdmiroNavigation $navigation): View
    {
        $draft = $this->versions->draft($document);
        $isCookiePolicy = $document === LegalDocumentType::Cookies;

        return view('admiro::panel.onboarding.show', [
            ...$wizard->data(OnboardingStep::Legal, $navigation),
            'embed' => 'admiro::panel.legal-documents.body',
            'document' => $document,
            'draft' => $draft ?? $this->versions->current($document),
            'isDraft' => $draft !== null,
            'versions' => $this->versions->published($document),
            'lead' => text($isCookiePolicy ? 'admiro::admin.cookie_policy_lead' : 'admiro::admin.legal_document_lead'),
            'publishLead' => text($isCookiePolicy ? 'admiro::admin.cookie_policy_publish_lead' : 'admiro::admin.legal_document_publish_lead'),
            'consents' => $isCookiePolicy ? $consents->lastDays(self::CONSENT_STATS_DAYS) : null,
            'consentDays' => self::CONSENT_STATS_DAYS,
            'locales' => $this->locales->enabled(),
            'defaultLocale' => $this->locales->default(),
            'canManage' => $this->context->can(Permission::SettingsManage),
        ]);
    }

    public function update(Request $request, LegalDocumentType $document, LegalDocuments $documents): RedirectResponse
    {
        $locales = $this->locales->enabled();
        $rules = [];

        foreach ($locales as $locale) {
            $rules["title.{$locale}"] = ['nullable', 'string', 'max:255'];
            $rules["body.{$locale}"] = ['nullable', 'string', 'max:' . self::BODY_MAX_LENGTH];
        }

        $validated = $request->validate($rules);
        $titles = is_array($validated['title'] ?? null) ? $validated['title'] : [];
        $bodies = is_array($validated['body'] ?? null) ? $validated['body'] : [];
        $content = [];

        foreach ($locales as $locale) {
            $content[$locale] = [
                'title' => is_string($titles[$locale] ?? null) ? trim($titles[$locale]) : '',
                'body' => is_string($bodies[$locale] ?? null) ? $bodies[$locale] : '',
            ];
        }

        $documents->saveDraft($document, $content);
        $this->audit->record('legal document draft saved', context: ['document' => $document->value]);

        return $this->back($document)->with('status', text('admiro::admin.legal_document_saved', ['document' => $document->label()]));
    }

    public function publish(LegalDocumentType $document, LegalDocuments $documents): RedirectResponse
    {
        try {
            $published = $documents->publish($document, $this->locales->default());
        } catch (LegalDocumentRejected) {
            return $this->back($document)->withErrors(['document' => text('admiro::admin.legal_document_rejected')]);
        }

        $this->audit->record('legal document published', context: ['document' => $document->value, 'version' => $published->version]);

        return $this->back($document)->with('status', text('admiro::admin.legal_document_published', ['document' => $document->label(), 'version' => (string) $published->version]));
    }

    private function back(LegalDocumentType $document): RedirectResponse
    {
        return $this->redirect->route($this->context->zone()->routeName('legal-documents.index'), ['document' => $document->value]);
    }
}
