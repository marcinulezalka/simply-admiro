{{-- Teczka „Wiki” w kolorze informacji (.ss-folder--wiki) z opisem strony albo zadania (slot, np. x-admiro::wiki-tip albo lista objaśnień) zamiast tekstów pod nagłówkiem i na paskach teczek; zakładka to x-admiro::folder-wiki-tab z tym samym id. id: string. --}}
@props(['id'])
<section class="ss-folder ss-folder--wiki" id="ss-folder-{{ $id }}-wiki" role="tabpanel" aria-labelledby="ss-{{ $id }}-wiki-title" data-ss-tab-panel>
    <div class="ss-folder__back">
        <div class="ss-folder__body">
            {{ $slot }}
        </div>
    </div>
</section>
