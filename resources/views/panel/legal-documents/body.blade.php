{{-- Treść zadania „Dokumenty prawne” w obszarze ustawień (LegalDocumentController, widok admiro::panel.onboarding.show, `embed`): zakładki dokumentów (bieżący z aria-current), dalej dokument prawny Core (polityka cookies, polityka prywatności albo klauzula RODO): przy polityce cookies liczba zgód według decyzji z ostatnich dni, formularz szkicu (tytuł i treść Markdown w każdym języku interfejsu; bez settings.manage tylko do odczytu) z zapisem i publikacją nowej wersji, lista opublikowanych wersji z odnośnikiem do strony dokumentu. $document: Enums\LegalDocumentType, $draft: ?LegalDocument (szkic albo bieżąca wersja), $isDraft: bool, $versions: Collection<LegalDocument>, $lead: string, $publishLead: string, $consents: ?array<string, int> (tylko polityka cookies), $consentDays: int, $locales: list<string>, $defaultLocale: string, $canManage: bool. --}}
<nav aria-label="{{ text('admiro::dashboard.onboarding_legal_title') }}">
    <ul class="ss-tabs">
        @foreach (\Simplysmart\Admiro\Enums\LegalDocumentType::cases() as $type)
            <li><a class="ss-tabs__link" href="{{ route('admiro.legal-documents.index', ['document' => $type->value]) }}" @if ($type === $document) aria-current="page" @endif><x-admiro::icon :name="$type->icon()" class="ss-tabs__icon" />{{ $type->label() }}</a></li>
        @endforeach
    </ul>
</nav>
<p class="ss-notice"><x-admiro::icon name="info" /> {{ $lead }}</p>
@error('document') <p class="ss-notice" role="alert"><x-admiro::icon name="alert-triangle" /> {{ $message }}</p> @enderror

@if ($consents !== null)
    <section class="ss-card" aria-labelledby="cookie-consents">
        <h2 class="ss-card__title" id="cookie-consents">{{ text('admiro::admin.cookie_policy_consents', ['days' => $consentDays]) }}</h2>
        <dl class="ss-pairs">
            @foreach (\Simplysmart\Admiro\Enums\ConsentDecision::cases() as $decision)
                <div class="ss-pairs__row"><dt>{{ $decision->label() }}</dt><dd class="ss-table__number">{{ local_number($consents[$decision->value] ?? 0) }}</dd></div>
            @endforeach
        </dl>
    </section>
@endif

<form class="ss-card" method="POST" action="{{ route('admiro.legal-documents.update', ['document' => $document->value]) }}">
    @csrf
    @method('PUT')
    <h2 class="ss-card__title">{{ $isDraft ? text('admiro::admin.legal_document_draft') : text('admiro::admin.legal_document_new_draft') }}</h2>
    <p class="ss-card__lead ss-muted">{{ text('admiro::admin.legal_document_markdown_hint', ['locale' => strtoupper($defaultLocale)]) }}</p>
    <fieldset class="ss-form ss-fieldset" @disabled(! $canManage)>
        @foreach ($locales as $locale)
            @php($content = $draft?->content($locale) ?? ['title' => '', 'body' => ''])
            <x-admiro::input :id="'title-' . $locale" :name="'title[' . $locale . ']'" :label="text('admiro::admin.legal_document_field_title', ['locale' => strtoupper($locale)])" :value="old('title.' . $locale, $content['title'])" maxlength="255" />
            <div class="ss-field">
                <label class="ss-field__label" for="body-{{ $locale }}">{{ text('admiro::admin.legal_document_field_body', ['locale' => strtoupper($locale)]) }}</label>
                <textarea class="ss-input" id="body-{{ $locale }}" name="body[{{ $locale }}]" rows="14">{{ old('body.' . $locale, $content['body']) }}</textarea>
            </div>
        @endforeach
        @if ($canManage)
            <div class="ss-form-actions">
                <button class="ss-button" type="submit"><x-admiro::icon name="check" class="ss-button__icon" />{{ text('admiro::admin.legal_document_save') }}</button>
            </div>
        @endif
    </fieldset>
</form>

@if ($canManage && $isDraft)
    <form class="ss-card ss-card--tinted" method="POST" action="{{ route('admiro.legal-documents.publish', ['document' => $document->value]) }}">
        @csrf
        <h2 class="ss-card__title">{{ text('admiro::admin.legal_document_publish') }}</h2>
        <p class="ss-card__lead ss-muted">{{ $publishLead }}</p>
        <div class="ss-form-actions">
            <button class="ss-button ss-button--primary" type="submit">{{ text('admiro::admin.legal_document_publish_action') }}</button>
        </div>
    </form>
@endif

<section class="ss-card ss-card--flush" aria-labelledby="legal-versions">
    <h2 class="ss-card__title ss-card__title--inset" id="legal-versions">{{ text('admiro::admin.legal_document_versions') }}</h2>
    <div class="ss-table-wrap">
        <table class="ss-table">
            <thead>
                <tr>
                    <th scope="col">{{ text_data(\Simplysmart\Admiro\Models\LegalDocument::class, 'version') }}</th>
                    <th scope="col">{{ text_data(\Simplysmart\Admiro\Models\LegalDocument::class, 'published_at') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($versions as $version)
                    <tr>
                        <th scope="row" class="ss-table__number">{{ $version->version }}@if ($loop->first) <a class="ss-link" href="{{ route($document->routeName()) }}">{{ text('admiro::admin.legal_document_current') }}</a>@endif</th>
                        <td class="ss-table__number">{{ $version->published_at === null ? '—' : local_date($version->published_at) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="ss-muted">{{ text('admiro::admin.legal_document_empty') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
