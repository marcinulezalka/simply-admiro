{{-- Lewa kolumna stron konta (profil, bezpieczeństwo, wygląd) z pozycjami menu konta pod awatarem (Zones\ZoneSettingsMenu::accountItems()) w wyglądzie listy zadań kreatora onboardingu: karty-odnośniki z ikoną w kafelku, nazwą i krótkim opisem (account.nav_lead.<route>), bieżąca z ramką akcentu (aria-current="page"), a na dole karta wylogowania (POST auth.logout). Strony konta stoją w siatce .ss-onboarding-wizard: ta kolumna, obok treść strony (slot). Tylko w układach bez bocznego menu (AppLayout::Workspace i Zone); układy Sidebar i Columns mają te pozycje w swoim menu ustawień, więc dostają samą treść. $zone: ZoneDefinition (strefa żądania, przekazywana jawnie — komponent nie widzi zmiennych widoku). --}}
@props(['zone'])
@php
    $withNav = in_array($zone->appLayout, [\Simplysmart\Admiro\Enums\AppLayout::Workspace, \Simplysmart\Admiro\Enums\AppLayout::Zone], true);
    $accountItems = app(\Simplysmart\Admiro\Zones\ZoneSettingsMenu::class)->accountItems($zone);
    $leads = [text('account.nav_lead.profile'), text('account.nav_lead.security'), text('account.nav_lead.appearance')];
@endphp
@if (! $withNav)
    {{ $slot }}
@else
<div class="ss-onboarding-wizard ss-account-pages">
    <nav class="ss-onboarding-wizard__nav" aria-label="{{ text('account.menu') }}">
        <ol class="ss-onboarding-wizard__steps ss-account-nav">
            @foreach ($accountItems as $index => $item)
                <li class="ss-onboarding-wizard__step">
                    <a class="ss-onboarding-wizard__step-link" href="{{ $item->url }}"{!! $item->current ? ' aria-current="page"' : '' !!}>
                        <x-admiro::icon :name="$item->icon" class="ss-icon--tile ss-onboarding-wizard__step-icon" />
                        <span class="ss-onboarding-wizard__step-text">
                            <span class="ss-onboarding-wizard__step-title">{{ $item->label }}</span>
                            <span class="ss-onboarding-wizard__step-lead">{{ $leads[$index] ?? '' }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
            <li class="ss-onboarding-wizard__step">
                <form method="POST" action="{{ route($zone->routeName('auth.logout')) }}">
                    @csrf
                    <button class="ss-onboarding-wizard__step-link ss-account-nav__sign-out" type="submit">
                        <x-admiro::icon name="log-out" class="ss-icon--tile ss-onboarding-wizard__step-icon" />
                        <span class="ss-onboarding-wizard__step-text">
                            <span class="ss-onboarding-wizard__step-title">{{ text('sign_in.sign_out') }}</span>
                            <span class="ss-onboarding-wizard__step-lead">{{ text('account.nav_lead.sign_out') }}</span>
                        </span>
                    </button>
                </form>
            </li>
        </ol>
    </nav>
    <div class="ss-account-pages__content">
        {{ $slot }}
    </div>
</div>
@endif
