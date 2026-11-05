{{-- Teczka „Wiki” zadania kreatora w kolorze informacji (.ss-folder--wiki) z wpisem słownika zadania (x-admiro::wiki-tip, OnboardingStep::wiki()) zamiast alertu pod nagłówkiem; zakładka to panel/onboarding/wiki-tab. $id: string (ten sam prefiks), $term: string. --}}
<section class="ss-folder ss-folder--wiki" id="ss-folder-{{ $id }}-wiki" role="tabpanel" aria-labelledby="ss-{{ $id }}-wiki-title" data-ss-tab-panel>
    <div class="ss-folder__back">
        <div class="ss-folder__body">
            <x-admiro::wiki-tip :term="$term" />
        </div>
    </div>
</section>
