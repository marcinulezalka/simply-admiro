{{-- Teczka „Wiki” zadania kreatora (x-admiro::folder-wiki) z wpisem słownika zadania (x-admiro::wiki-tip, OnboardingStep::wiki()) zamiast alertu pod nagłówkiem; zakładka to panel/onboarding/wiki-tab. $id: string (ten sam prefiks), $term: string. --}}
<x-admiro::folder-wiki :id="$id">
    <x-admiro::wiki-tip :term="$term" />
</x-admiro::folder-wiki>
