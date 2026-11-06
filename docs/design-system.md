# Design system

> **Status: koncepcja.** Dziś obowiązuje statyczny CSS na tokenach (`public/assets/css/tokens.css`,
> `base.css`, `app.css`); tokeny semantyczne z §2 i strony logowania już go używają. Dokument opisuje docelowy wygląd interfejsu i przejście paczek na
> Tailwind 4 z własnym Vite. Tokeny, komponenty i build powstają w kolejnych krokach.

## 1. Filozofia: Clean & Soft Enterprise

Funkcjonalność systemów B2B (dane, procesy, statusy) z lekkością interfejsów konsumenckich:

- dużo przestrzeni, miękkie zaokrąglenia, łagodny kontrast;
- czytelna hierarchia: szara, drobna etykieta → ciemna, wyraźna wartość;
- białe karty na bardzo jasnym tle zamiast ciężkich tabel, ostrych krawędzi i głębokich cieni;
- akcent tylko tam, gdzie użytkownik ma coś zrobić.

## 2. Tokeny

Wartości (kolory, promienie, cienie, fonty, odstępy) są wyłącznie w tokenach. Komponenty i
widoki używają tokenów **semantycznych** (`--ss-color-surface`), nigdy palety bazowej ani wartości
wpisanych na sztywno — zasada z obecnego `tokens.css` zostaje. Kolumna Tailwind pokazuje
odpowiednik, którym opisujemy wygląd w rozmowach i promptach.

| Token | Rola | Jasny | Ciemny | Tailwind (jasny) |
| --- | --- | --- | --- | --- |
| `--ss-color-bg` | tło strony | `#f8fafc` | `#020617` | `bg-slate-50` |
| `--ss-color-surface` | karta, panel, top bar | `#ffffff` | `#0f172a` | `bg-white` |
| `--ss-color-surface-muted` | karta w karcie, pole wyszukiwarki, aktywna pigułka | `#f1f5f9` | `#1e293b` | `bg-slate-100` |
| `--ss-color-border` | ramka karty | `#f3f4f6` | `#1e293b` | `border-gray-100` |
| `--ss-color-border-strong` | ramka pola formularza, separator | `#e5e7eb` | `#334155` | `border-gray-200` |
| `--ss-color-text` | wartości, nagłówki | `#111827` | `#f9fafb` | `text-gray-900` |
| `--ss-color-muted` | etykiety, metadane | `#6b7280` | `#9ca3af` | `text-gray-500` |
| `--ss-color-accent` | akcja główna, element aktywny | `#1f2937` (grafit) | `#f3f4f6` | `bg-gray-800` |
| `--ss-color-accent-hover` | hover akcji głównej | `#111827` | `#ffffff` | `bg-gray-900` |
| `--ss-color-on-accent` | tekst na akcencie | `#ffffff` | `#111827` | `text-white` |
| `--ss-color-accent-text` | fragment w `*gwiazdkach*` (`.ss-accent-text`; strefa może dać kolor marki, akcent przycisków bez zmian) | `var(--ss-color-accent)` | `var(--ss-color-accent)` | `text-gray-800` |
| `--ss-radius-card` | karty, panele, modale | `1rem` | | `rounded-2xl` |
| `--ss-radius-control` | pola, kontrolki | `0.875rem` | | `rounded-xl` |
| `--ss-radius-button` | przyciski, przyciski z ikoną, przełącznik motywu, klawisze PIN (strefa może dać `--ss-radius-pill`) | `var(--ss-radius-control)` | | `rounded-xl` |
| `--ss-radius-input` | pola formularzy `.ss-input` (strefa może dać `--ss-radius-pill`, karty zostają bez zmian) | `var(--ss-radius-control)` | | `rounded-xl` |
| `--ss-radius-pill` | pigułki, awatar, wyszukiwarka | `9999px` | | `rounded-full` |
| `--ss-icon-stroke` | grubość kreski ikon liniowych `.ss-icon` (wygrywa z atrybutem plików; strefa może dać grubszą, miększą kreskę) | `1.75` | | `stroke-[1.75]` |
| `--ss-auth-title-size` | tytuł karty logowania `.ss-auth__title` | `1.5rem` | | `text-2xl` |
| `--ss-auth-header-space` | dodatkowy odstęp między nagłówkiem a formularzem karty logowania (ponad odstęp karty) | `0rem` | | `mb-0` |
| `--ss-auth-legal-border`, `--ss-auth-legal-space` | separator nad odnośnikami prawnymi karty logowania (`.ss-auth__legal`): linia i odstęp nad wierszem; znika z wierszem | `none`, `0rem` | | `border-t`, `pt-6` |
| `--ss-link-decoration` | podkreślenie odnośników `.ss-link` poza najechaniem i fokusem (strefa może dać `none`: podkreślenie tylko pod kursorem) | `underline` | | `underline` |
| `--ss-auth-control-height` | wysokość pól formularza logowania | `2.5rem` | | `min-h-10` |
| `--ss-auth-button-height` | wysokość przycisków formularza logowania (bez `.ss-button--sm`/`--lg`) | `var(--ss-auth-control-height)` | | `h-10` |
| `--ss-shadow-raised` | elementy wyniesione | | | `shadow-sm` |
| `--ss-shadow-overlay` | modal, dropdown | | | `shadow-lg` |
| `--ss-color-canvas` | tło treści powłoki aplikacji (`.ss-shell`), w jasnym motywie bardzo delikatnie szare, ciemniejsze od białej nawigacji | `#f5f6f8` | `#0b0d12` | `bg-gray-50` |
| `--ss-color-sidebar` | panel menu bocznego | `#ffffff` | `#141821` | `bg-white` |
| `--ss-color-sidebar-hover` | pozycja menu pod kursorem | slate-900 4% | biel 6% | `bg-slate-900/4` |
| `--ss-shadow-soft` | aktywna pozycja menu, karty i wyszukiwarka w powłoce | | | `shadow-sm` + miękki cień |
| `--ss-color-surface-inverse` | karta odwrócona (wyróżniona kolorem) | `#171717` | `#f3f4f6` | `bg-neutral-900` |
| `--ss-color-on-inverse` | tekst na karcie odwróconej | `#ffffff` | `#111827` | `text-white` |
| `--ss-color-muted-inverse` | etykiety na karcie odwróconej (7,2:1 / 6,9:1) | `#a3a3a3` | `#4b5563` | `text-neutral-400` |
| `--ss-radius-frame` | rama z kartami | `1.75rem` | | `rounded-[28px]` |
| `--ss-frame-padding` | odstęp ramy i między kartami w ramie | `0.75rem` | | `p-3` |
| `--ss-radius-nested` | karta w ramie: promień ramy minus odstęp | `1rem` | | `rounded-2xl` |
| `--ss-shadow-frame` | miękki cień ramy | | | `shadow-sm` + rozmyty |
| `--ss-shadow-elevated` | jedna wyróżniona, wyniesiona karta widoku | | | `shadow-2xl` |

- **Logo Laravela** (`public/assets/img/vendor/laravel.svg`, z oficjalnego repozytorium
  `laravel/art`, znak towarowy Laravel Holdings) występuje tylko jako informacja „Zbudowane na”,
  monochromatycznie przez `currentColor`, nigdy w czerwieni ani jako element marki simplysmart.
- **Akcent to grafit**, spójny z czarno-białą marką. Logo zostaje wyłącznie czarne albo białe
  (zob. [brand/README.md](../brand/README.md)).
- Kolory stanów (sukces, ostrzeżenie, błąd, informacja) dostają osobne tokeny semantyczne
  przy pierwszym komponencie, który ich potrzebuje; zawsze z tekstem lub ikoną, nie samym kolorem.
  Tokeny stanów (tekst/ikona i tło; kontrast co najmniej 4,8:1 w obu motywach):

  | Stan | Znaczenie | Tekst / ikona (jasny · ciemny) | Tło (jasny · ciemny) |
  | --- | --- | --- | --- |
  | `success` | akcja się udała | `#15803d` · `#4ade80` | `#f0fdf4` · `#052e16` |
  | `info` | informacja, bez potrzeby działania | `#1d4ed8` · `#60a5fa` | `#eff6ff` · `#172554` |
  | `warning` | wymaga uwagi, akcja wykonana | `#92400e` · `#fbbf24` | `#fffbeb` · `#451a03` |
  | `danger` | błąd: akcja się nie udała (też błędy pól) | `#b91c1c` · `#f87171` | `#fef2f2` · `#450a0a` |

  Tokeny: `--ss-color-<stan>` i `--ss-color-<stan>-surface`.
- Logo i panel marki używają `--ss-color-brand` / `--ss-color-on-brand` (czerń albo biel), nie
  `--ss-color-text`, bo grafitowy tekst nie jest kolorem marki.
- Typografia: `--ss-font-sans` (font interfejsu: przyciski, pola, menu boczne, zakładki, tabele, odznaki, etykiety,
  przełączniki, toasty; font systemowy, dopóki marka nie ma własnego), `--ss-font-base` (treść strony, `body`;
  domyślnie `--ss-font-sans`, np. szeryfowy font treści przy bezszeryfowych kontrolkach), `--ss-font-display` (tytuł
  logowania, domyślnie `--ss-font-sans`) i `--ss-font-accent` (fragment w `*gwiazdkach*`, domyślnie font otoczenia);
  strefa podmienia je w swoim arkuszu fontami z `fonts` w configu strefy. Skala:

| Element | Tailwind | Kolor |
| --- | --- | --- |
| Metadane nad tytułem, etykiety pól | `text-xs` / `text-sm` | `--ss-color-muted` |
| Wartości, treść | `text-sm` / `text-base` | `--ss-color-text` |
| Tytuł karty | `text-base font-semibold` | `--ss-color-text` |
| Tytuł strony (nagłówek kontekstowy) | `text-[1.75rem] font-bold`, opis pod nim `font-mono text-sm` | `--ss-color-text`, opis `--ss-color-muted` |

## 3. Motyw ciemny

Każdy token semantyczny ma wartość ciemną (tabela wyżej): tło prawie czarne, karty o stopień
jaśniejsze, ramki zamiast bieli, akcent odwrócony (jasny przycisk z ciemnym tekstem). Widoki
**nie** powtarzają klas `dark:` — motyw przełączają wyłącznie tokeny.

- **Tokeny:** wartość z wariantem ciemnym to `light-dark(jasny, ciemny)` w jednej linii (w cieniu tylko kolor cienia).
  O wariancie decyduje `color-scheme`: domyślnie motyw systemu, a wybór użytkownika ustawia `data-theme="light|dark"`
  na `<html>` (`:root[data-theme=…] { color-scheme: … }` w `tokens.css`). W Tailwind te same tokeny trafią do `@theme`.
- **Przełącznik** `x-admiro::theme-toggle`: przełącznik segmentowy z czterema motywami (`Enums\Theme`) — jasny,
  ciemny, kontrast WCAG (`contrast`: czerń na bieli) i duży kontrast WCAG (`contrast-yellow`: żółty na czarnym); wybrany
  segment ma `aria-pressed="true"`, etykiety w `title` i dla czytników ekranu. Stoi w ustawieniach konta (strona
  „Personalizacja”, `account.appearance`; menu boczne aplikacji i strony logowania go nie mają), na stronach treści i na stronie design systemu. Wybór zapisuje przeglądarka (`localStorage`), a `js/theme.js` w `<head>` każdej strony
  (`x-admiro::page`) stosuje go przed narysowaniem (bez błysku). Bez skryptu przełącznik jest ukryty i obowiązuje
  motyw systemu.
- **Motywy wysokiego kontrastu (WCAG 2.2 AAA):** bloki `:root[data-theme="contrast"]` i `[data-theme="contrast-yellow"]`
  na końcu `tokens.css` podmieniają wszystkie tokeny semantyczne na wartości o kontraście co najmniej 7:1 (ramki pełne,
  stany w odróżnialnych kolorach z tekstem lub ikoną). Stoją po kolorystykach, więc `data-palette` w nich nie działa.
  Strona design systemu pokazuje w tabeli tylko wartości jasne i ciemne.
- **Wysoki kontrast** (motywy `contrast`, `contrast-yellow`): poza tokenami odnośniki są podkreślone, fokus to gruby
  dwukolorowy pierścień (kolor tekstu z obwódką w kolorze tła), a karty, pola i przyciski mają pełne obramowanie zamiast
  cieni; bez wyboru system z `prefers-contrast: more` dostaje kontrast czarno-biały.
- **Elementy tylko dla jednego motywu** (np. dwa obrazy banera): klasy `.ss-theme-light` / `.ss-theme-dark`, zgodne
  z wyborem i z motywem systemu (kontrast czarno-biały liczy się jako jasny, żółto-czarny jako ciemny).
- **Kolorystyka strefy (warstwa bazowa):** arkusz strefy (`stylesheets`) nadpisuje w `:root` tylko tokeny semantyczne
  (`light-dark()` dla obu motywów), np. tło, powierzchnie, tekst i akcent bazowy `--ss-color-accent-base`
  (`--ss-color-accent` jest z niego liczony) — nigdy klas komponentów. Kontrast tekstu co najmniej 4,5:1.
- **Kolorystyki do wyboru (warstwa nakładana):** `Enums\Palette` (teal, indigo, blue, emerald, violet) z tokenami
  `--ss-palette-<paleta>-{accent,accent-hover,info,info-surface,inverse}` w `tokens.css`. Atrybut `data-palette` na
  `<html>` (`:root[data-palette=…]`, wygrywa z `:root` arkusza strefy) podmienia akcent, informację i kartę odwróconą
  w obu motywach; powierzchnie zostają ze strefy. Strefa wybiera oferowane kolorystyki w configu (`palettes`);
  `x-admiro::palette-switch` pokazuje „Domyślna” (kolory bazowe) i listę z próbkami; layouty (aplikacja, logowanie)
  go nie wyświetlają — przełącznik jest na stronie „Personalizacja” w ustawieniach konta (strefa z `palettes`) i w sekcji
  „Kolorystyki” design systemu, a każda strona stosuje zapisany wybór. `x-admiro::page` dostaje te same `palettes` i `paletteScope`
  (meta `ss-palettes` przed `js/theme.js`), więc wybór — zapamiętany w przeglądarce osobno dla każdej strefy — działa
  bez błysku; kolorystyka spoza listy strefy jest pomijana. Bez skryptu przełącznik jest ukryty.
- **Rozmiar tekstu, szerokość treści i krój (`Enums\AppearancePreference`):** strona „Personalizacja” ma też przełączniki
  `x-admiro::preference-toggle` (opcje z `View\AppearanceChoices`, segmenty jak przełącznik motywu, wybrany
  z `aria-pressed="true"`): rozmiar tekstu A / AA / AAA (`Enums\TextSize`, `:root[data-text-size]` — cała strona
  skalowana `zoom` 1,125 / 1,25 jak powiększenie przeglądarki, WCAG 1.4.4), szerokość treści (`Enums\LayoutWidth`:
  pełna albo wyśrodkowana kolumna `.ss-main` do `--ss-centered-width`, `:root[data-layout-width="centered"]`) i —
  gdy strefa je ma (`font_styles`, `Zones\ZoneFontStyle`) — krój: „Domyślny” (krój bazowy strefy) i kroje strefy
  z próbką „Aa”. Krój to `data-font` na `<html>`: arkusz strefy przestawia dla `:root[data-font="<klucz>"]` tokeny
  `--ss-font-*` i daje próbce `[data-ss-font-sample="<klucz>"]` jej rodzinę. Wszystko zapamiętuje przeglądarka
  (`js/theme.js` w `<head>`, bez błysku; krój — jak kolorystyka — osobno dla strefy, z meta `ss-fonts`), wartość
  domyślna usuwa atrybut. Bez skryptu przełączniki są ukryte.

## 4. Powierzchnie

- **Karta:** `--ss-color-surface`, ramka 1px `--ss-color-border`, `--ss-radius-card`, bez cienia,
  wewnętrzny odstęp `p-6` (telefon `p-4`).
- **Karta w karcie:** bez ramki, tło `--ss-color-surface-muted`, mniejszy promień.
- **Cień** tylko dla elementów nad płaszczyzną: rozwinięte menu, dropdown, modal, przyklejony
  pasek przy przewijaniu. Karta w siatce nigdy nie ma cienia.
- **Rama z kartami** (`.ss-frame`, `.ss-frame--row`): kilka kart obok siebie na wspólnej ramie (tło
  `surface`, odstęp `--ss-frame-padding`, promień `--ss-radius-frame`, cień `--ss-shadow-frame`). Karty
  w ramie mają jednolite tło i różnią się kolorem (`.ss-card--tinted` jasna, `.ss-card--inverse`
  odwrócona) oraz promień zagnieżdżony `--ss-radius-nested` (rama minus odstęp: krawędzie równoległe).
  Jedna wyróżniona karta widoku może być wyniesiona (`.ss-card--elevated`, `--ss-shadow-elevated`) —
  jedyny wyjątek od „karta bez cienia”.
- **Przyciski z ikonami**: `x-admiro::icon` z klasą `.ss-button__icon` przed tekstem (akcja, np. odśwież)
  albo po nim (przejście dalej, strzałka); `.ss-button--pill` dla akcji w ramie. Na karcie odwróconej akcja
  główna odwraca kolory sama.
- **Rozmiary przycisków** (tokeny `--ss-button-height`, `-padding`, `-icon`, `-gap`, `-font` ustawiane przez
  modyfikator): `.ss-button--sm` — 36px wysokości, wcięcie 12px, ikona 16px, odstęp ikony 6px, tekst 14px (tabele,
  karty); domyślny średni — 40px, 16px, ikona 20px, odstęp 8px, tekst 16px; `.ss-button--lg` — 56px, 20px, ikona
  24px, odstęp 8px, tekst 18px (jedna duża akcja ekranu). Pigułka (`--pill`) ma te same wymiary.
- **Panel przycisków (przełącznik segmentowy)** `.ss-tabs` — wybór jednej opcji (motyw, zakres okresu, dostępność, sekcja); segmenty jako odnośniki (`aria-current`) albo przyciski (`button.ss-tabs__link`, `aria-pressed`), ikona `.ss-tabs__icon`; sekcja „Panele przycisków” w design systemie. Dwa rodzaje: klasyczny `.ss-tabs--classic` — pojedyncza ramka, tło powierzchni, płaski wybrany segment (jak przełącznik motywu); wypukły (domyślny): pigułka z podwójnym obrysem — wewnętrzna
  ramka i zewnętrzny pierścień oddzielony tłem powierzchni (`--ss-segment-ring`, jasny odcień akcentu;
  `--ss-segment-stroke`, `--ss-segment-gap`), tło przygaszone; wybrany segment w akcencie, przestrzenny
  (`--ss-shadow-segment`: cienie wewnętrzne — ciemniejszy u góry, jasny i w kolorze akcentu u dołu — i poświata
  akcentu pod spodem); w motywach wysokiego kontrastu bez cieni, pierścień w kolorze ramki. Wygląd czytany z tokenów na panelu (`--ss-segment-bg`, `--ss-segment-halo`, `--ss-segment-margin` i powyższe), więc arkusz strefy daje jeden rodzaj wszystkim panelom. Plakietka może mieć ikonę `.ss-badge__icon` (np. stan „bezpieczne”).
- Tabele tylko dla list wielu rekordów; pojedynczy rekord pokazujemy w kartach (punkt 5).

## 5. Warstwy layoutu

Strona składa się z poziomych warstw, od ogólnej do szczegółowej:

```
┌ Top bar ───────────────────────────────────────────────┐
│ logo        [   wyszukiwarka   ]          ikony  awatar │
├ Nawigacja modułowa ────────────────────────────────────┤
│ ◇ Moduł   (◆ Aktywny)   ◇ Moduł   ◇ Moduł               │
├ Nagłówek kontekstowy ──────────────────────────────────┤
│ ← powrót   metadane · metadane                          │
│ Duży tytuł                                [Eksport PDF] │
├ Stepper ───────────────────────────────────────────────┤
│ ● ─── ● ─── ◉ ─── ○ ─── ○                               │
├ Siatka kart ───────────────────────────────────────────┤
│ ┌ Karta ────────────┐ ┌ Karta ────────────┐            │
│ │ Etykieta  Wartość │ │ Etykieta  Wartość │            │
│ └───────────────────┘ └───────────────────┘            │
└────────────────────────────────────────────────────────┘
```

| Warstwa | Zawartość | Telefon |
| --- | --- | --- |
| **Top bar** | tło `surface`; logo inline SVG (`currentColor`), szeroka wyszukiwarka w pigułce `surface-muted` na środku, ikony akcji, awatar | wyszukiwarka zwija się do ikony |
| **Nawigacja modułowa** | ikona + etykieta (`text_*`); aktywna pozycja = pigułka `surface-muted` i tekst `text`, pozostałe `muted` | przewijanie poziome, bez łamania wiersza |
| **Nagłówek kontekstowy** | link powrotu, metadane (`text-xs`, `muted`, np. numer, data przez `local_date`), duży tytuł, akcje po prawej (np. eksport PDF: etykieta `text_file` / `text_action`); najwyżej jedna akcja główna w kolorze akcentu | akcje pod tytułem |
| **Stepper** | etapy procesu z ikonami połączone cienką linią; stany: zakończony (akcent), bieżący (akcent, wyróżniony), przyszły (`border-strong`). Etapy to przypadki enuma `status` rekordu (zob. [baza-danych.md](baza-danych.md)), etykiety z jego tłumaczeń | pionowo albo tylko bieżący etap z licznikiem „3 z 5” |
| **Tło płótna** | pod wszystkimi warstwami layoutu aplikacji duży logotyp simplysmart na środku okna (`x-admiro::app.backdrop`, `.ss-backdrop`), wtopiony w płótno: kolor marki `--ss-color-brand` (czerń albo biel) z kryciem 3,5%, proporcje logo bez zmian; strefa z `backdrop` = `zone-logo` (`Enums\AppBackdrop`, `View\ZoneLogos::backdrop()`) ma zamiast niego swoje logo przy dolnej krawędzi okna, dolną krawędzią napisu równo z dołem okna — przycina go stopka na dole (`.ss-backdrop--bottom`); czysta dekoracja (`aria-hidden`), bez motywów wysokiego kontrastu i wydruku | logotyp na prawie całą szerokość |
| **Siatka kart** | niezależne karty; w karcie pary etykieta (`muted`, lewa) → wartość (`text`, prawa). Etykieta z `text_data($model, $kolumna)`, wartość sformatowana `local_*` | jedna kolumna; para etykieta nad wartością |

### Layout stref (`Enums\AppLayout::Zone`)

Strefy (poza strefą administratorów, która zostaje na Workspace) po zalogowaniu mają osobny bazowy layout `x-admiro::app.zone-layout` (`app_layout` = `zone` albo `Contracts\ZoneAppLayout`), wybierany przez `x-admiro::zone.layout`. Role i konteksty różnią się tylko treścią, nie layoutem.

| Element | Zawartość |
| --- | --- |
| **Nagłówek** | ikona strony i nad tytułem zawsze odnośnik ze strzałką ←: na podstronie „Wstecz”; na stronie startowej (`home` w `x-admiro::zone.layout`) „Zmień kontekst” (kotwica przełącznika), gdy konto ma co najmniej dwa konteksty, a inaczej „Wyloguj” (formularz POST, `backSignOut` w `x-admiro::app.context`); pod nim duży tytuł |
| **Treść** | slot strony na tle płótna (logo strefy); widok w przygotowaniu (`Contracts\ZonePageProgress::pageInProgress()`) dostaje na środku napis „TEMP” (`.ss-temp-mark`) |
| **Stopka — lewo** | awatar, nazwa i identyfikator konta; menu tylko z „Mój profil” (`ZoneSettingsMenu::profileItem()`) i „Wyloguj”, a obok w drugiej kolumnie „Twoje jednostki” — lista jednostek konta za cienką linią, na jednolitym tle menu: każda subtelnie jak przycisk zegara (ikona rodzaju, nazwa, rodzaj i NIP) jako odnośnik do danych jednostki (`Contracts\ZoneUnitLinks`, domyślnie pulpit jednostki), bieżąca z obwódką (`ZoneContexts::units()`, `x-admiro::organization.item`) |
| **Stopka — środek** | wyszukiwarka: „+” (szybkie dodawanie, `SearchBox::$actions`, akcja główna na górze z separatorem — `$primaryAction`), błyskawica (szybkie akcje bez dodawania, `SearchBox::$findActions`; `[]` = pusty dropdown; menu jak jasna teczka `admiro::search.folder`, w layoucie stref także „+” — u góry zakładka z ikoną i tytułem, odnośniki (ikona i tekst) na tle, pod nimi kartka w kropki, a tło wypustką z falą obejmuje od dołu przycisk; pod kartką błyskawicy dolna sekcja — jasny pasek od lewej do prawej krawędzi teczki — z polem komend systemu `admiro::search.commands`: subtelne pole z delikatną szarą obwódką i wyciszonym przyciskiem Enter wewnątrz, wysyłane w tle: na czas zapisu loader zamiast strzałki Entera, potem puste pole na kolejne zadanie i odświeżona lista TODO — błyskawica (jak w polu teczki; po otwarciu listy żółto-czerwona) z wybraną komendą `Enums\QuickCommand`, domyślnie `todo:`, lista komend pod nim, pole i Enter; `todo:` zapisuje zadanie konta), pole, suwaki z multiwyborem zakresów (`SearchBox::$scopes`), Enter |
| **Stopka — prawo** | przełącznik kontekstu z rolami wciętymi pod organizacją (`tree`), przycisk „Zablokuj ekran” (ikona lock-screen, Qlementine; jak Win+L: konto zostaje zalogowane, powrót PIN-em — Auth\ScreenLock) i data otwierająca dwa panele boczne jak harmonijka (`x-admiro::app.side-panels`): kalendarz przy krawędzi okna (na dole, bez tła pod spodem i bez kreski, kafelki po dwa w rzędzie jak szybkie ustawienia systemu — ikona i podpis na przygaszonym tle przycisku, delikatna ramka: ustawienia, a „Dostępność” — jeden kafelek rozwijany z podpisanymi grupami trybu kolorów oraz rozmiaru tekstu z powiększeniem, każdy tryb z ikoną i nazwą; pod miesiącem i podglądem dnia, nad kafelkami, lista zadań TODO konta przewijana osobno), z jego krawędzi powiadomienia, wsunięte pod kalendarz bez przerwy (zakładki powiadomień i komunikatów systemowych; lista zadań TODO konta — `x-admiro::app.tasks`: numer zgłoszenia, nazwa, stan, tytuł, opis, projekt, klient, termin, opóźnienie; pole wyboru oznacza wykonanie — stoi w panelu kalendarza); każdy panel zamyka się osobno, a po zamknięciu kalendarza powiadomienia przesuwają się do krawędzi okna |

Karta obracana `x-admiro::flip-card` (np. wizytówka i karta postępu na pulpicie strefy): przycisk w prawym górnym rogu obraca kartę na odwrót z dodatkową treścią (np. konteksty konta `x-admiro::app.context-list`), a opcjonalny drugi odwrót (slot `alternate`, przycisk z ikoną flagi obok — np. dane kontaktowe `x-admiro::organization.contact`) ma własny przycisk, zjechanie kursorem, Esc albo „Wróć” — z powrotem.

Bez mapy strony i bez menu bocznego: nawigacja to pulpit, wyszukiwarka i odnośniki na stronach.

### Layout stref z kolumnami (`Enums\AppLayout::Columns`)

Wariant layoutu stref (`app_layout` = `columns` albo `Contracts\ZoneAppLayout`, np. tylko na stronach obszaru ustawień): ten sam nagłówek i ta sama stopka z podstawową nawigacją co w `Zone`, a treść w kolumnach (`x-admiro::app.columns`, `.ss-columns`).

| Element | Zawartość |
| --- | --- |
| **Lewe menu** | pudełko na wysokość okna, przyklejone pod jego górną krawędzią, z własnym przewijaniem — także palcem na ekranie dotykowym, bez przewijania strony pod spodem (`overscroll-behavior: contain`); treść ze slotu `left` w `x-admiro::zone.layout` (pusty slot — pusty kontener), a bez niego na stronie ustawień kategorie ustawień (`x-admiro::app.settings-nav`); bez obu kolumny nie ma. Węziej niż 64rem stoi nad treścią, do połowy wysokości okna |
| **Treść** | zwykła treść strony (slot) |
| **Sidebar wiki** | prawy panel wiki i podpowiedzi (`x-admiro::app.sidebar-wiki`, `js/sidebar-wiki.js`): nagłówek jak w panelu powiadomień (ikona `book-open` na kafelku, tytuł, pinezka i ×), pod wiki zadania TODO konta (pole „/todo:” zapisujące w tle i lista `x-admiro::app.tasks` w zakresie `sidebar`, ok. 40% wysokości); otwiera go kafelek „Wiki” w narzędziach panelu kalendarza (widoczny tylko na stronie z sidebarem) — wysuwa się z prawej nad treść (×, Esc, klik obok chowają), a pinezka przypina go jako stałą kolumnę na wysokość okna z własnym przewijaniem (stan w przeglądarce, od 64rem); nieprzypięty nie zajmuje kolumny; bez skryptu stoi przypięty |

**Szybkie akcje teczek** (`x-admiro::folder-actions`, `js/folder-actions.js`): sama ikona błyskawicy na pierwszym miejscu, przed zakładkami `.ss-folders`, jako dropdown (rozwinięte menu leży nad teczką) z „Zapisz” (wysyła formularz wybranej teczki oznaczony `form[data-ss-folder-form]`) i „Anuluj” (odnośnik `cancelUrl`, powrót bez zmian).

**Zakładki jako osobne strony**: gdy zakładki oznaczają relacje między widokami, każda ma własną trasę —
`.ss-folders__tabs` to wtedy `<nav>` z odnośnikami `<a class="ss-folder__tab">` (bieżąca z `aria-current="page"`,
wygląd wybranej zakładki), bez `data-ss-tabs` i bez `js/tabs.js`, a strona rysuje tylko teczkę bieżącej zakładki.

**Linki przy zakładkach teczek** (`.ss-folders__links`): `<nav>` zaraz po `.ss-folders__tabs` z odnośnikami `.ss-folders__link` (tekst i ikona `arrow-right`) — przypięty do prawej strony rzędu zakładek, poza `role="tablist"`, np. do stron tematycznych modułu.

**Pole komend w pasku teczki** (`x-admiro::folder-search`, `js/live-search.js`, `js/command-box.js`): w `.ss-folder__toolbar` każdej teczki białe pole jak pole komend menu błyskawicy (`.ss-command--folder`): na początku „+” z dropdownem akcji teczki (slot `add`, np. „Dodaj gabinet” otwierający modal), z `layouts` dropdown układu — ikona pokazuje bieżący układ, menu wybiera listę albo siatkę, z `tree` także drzewo (`js/folder-layout.js`: `data-ss-layout` na elemencie wyników, wybór w `localStorage`; lista to zwarte wpisy w jednej ramce — tylko część główna wiersza i jego główna akcja (`data-ss-row-action` na bezpośrednim dziecku `.ss-record-row__side`, np. ikona „Edytuj”) —, siatka to wpisy jako teczki z zakładką tylko z główną akcją, a drzewo to pełne wiersze z faktami, akcjami i edycją w tabeli z wcięciem `data-ss-depth`; wiersze rodziców `.ss-record-row--tree` i fakty `.ss-record-row__fact--tree` są widoczne tylko w drzewie; wiersz z otwartą edycją zostaje pełny w każdym układzie), przycisk komendy z błyskawicą w miejscu „/” (co 12 s drży jak piorun, bez animacji przy `prefers-reduced-motion`; najechana albo z otwartą listą — także błyskawica szybkich akcji teczek — żółto-czerwona jak w stopce) i wybraną komendą, pole i wyciszony Enter. Domyślna komenda `szukaj:` to formularz GET (`action`, ukryte `params`, parametr `name`) podmieniający na żywo tylko element wyników o id `results`; z `commandUrl` przycisk rozwija też komendy `Enums\QuickCommand` (np. `todo:`), a wybór przepina pole do formularza komend (atrybuty `form`, zapis w tle).

**Modal** (`x-admiro::dialog`, `js/dialog.js`): natywny `<dialog>` z tytułem, × i treścią (np. formularz dodania wpisu teczki); otwiera go `[data-ss-dialog-open="<id>"]` — najlepiej odnośnik do strony z otwartym modalem (bez skryptu przeładowanie), `open` rysuje go otwartego (po błędzie walidacji: ukryte pole z id modalu w `old()`).

**Pusty stan teczki** (`x-admiro::folder-empty`, `.ss-folder-empty`): zamiast wiersza „Brak.” pośrodku duża ikona na miękkim kole (domyślnie `folder-open`), tytuł, opis i akcja (np. przycisk otwierający modal dodania); `as="li"` w liście wierszy podmienianej przez wyszukiwanie.

**Wiki strefy**: każda strefa ma stronę wiki konta `account.wiki` (wszystkie wpisy `Wiki\Wiki` z wyszukiwaniem `q`), do której prowadzi komenda `wiki:` (`Enums\QuickCommand::Wiki`) pola komend błyskawicy i teczki; wpis Q&A ma pod ikoną znacznik „Q&A” (`.ss-wiki-tip__qa-badge`).

**Kolor wiki**: wpisy `.ss-wiki-tip` i kafelek nagłówka sidebaru wiki używają tokenów `--ss-color-wiki` / `--ss-color-wiki-surface` (niebieskie jak w admiro), których strefy i palety nie zmieniają — w przeciwieństwie do `--ss-color-info`.

**Wiki strony dodaje się wyłącznie w ramach sidebar-wiki**: slot `sidebar-wiki` w `x-admiro::zone.layout` (wpisy słownika `x-admiro::wiki-tip`, podpowiedzi do strony), nie w treści strony. Bez slotu panel pokazuje „Brak podpowiedzi dla tej strony.”.

## 6. Kolor i dostępność

- Kontrast tekstu co najmniej WCAG AA 4.5:1. `--ss-color-muted` (`#6b7280`) ma 4.8:1 na bieli —
  to najjaśniejszy dopuszczalny szary dla tekstu; jaśniejsze szarości tylko dla ramek i ikon
  dekoracyjnych.
- Akcent wyłącznie dla elementów aktywnych i akcji głównej — jedna akcja główna na widok,
  pozostałe jako przyciski drugorzędne (ramka `border-strong`, tło `surface`).
- Widoczny fokus klawiatury (obwódka w kolorze akcentu) na każdym elemencie interaktywnym.
- Stan nigdy nie jest przekazywany samym kolorem: zawsze tekst lub ikona.
- Wykresy: paleta kategoryczna `--ss-chart-1` … `--ss-chart-8` (niebieski, pomarańczowy, morski, żółty, magenta,
  zielony, fiolet, czerwony; `light-dark()` z osobnymi stopniami dla ciemnego motywu), sprawdzona walidatorem palety
  (rozróżnialność przy zaburzeniach widzenia barw i bez nich, na białym i ciemnym tle). Kolor serii wybiera
  `data-ss-slot` (1–8), w stałej kolejności encji, nigdy według rangi; dziewiątej barwy nie ma. Jasne morski, żółty
  i magenta mają kontrast poniżej 3:1 z bielą, więc wykres zawsze ma legendę z nazwą serii i tabelę danych. Jedna oś
  Y — wartości o różnych skalach (np. kursy walut) pokazuje się jako zmianę w procentach od wspólnego początku.
  Linie 2 px z zaokrąglonymi końcami, wyciszona siatka, tekst w kolorach tekstu (kolor niesie tylko znacznik).
  Wzorzec: `.ss-rate-chart` (wykres kursów walut w kreatorze onboardingu, SVG liczony na serwerze). Trend wartości
  (`.ss-trend`): strzałka w górę `--ss-color-success`, w dół `--ss-color-danger`, bez zmian — wyciszona kreska, zawsze
  z liczbą i tekstem kierunku dla czytników ekranu.

## 7. Komponenty Blade (docelowo)

Wspólne komponenty powstają w Core jako `x-admiro::…`:

| Komponent | Warstwa |
| --- | --- |
| `page` | szablon bazowy (zaimplementowany): `<head>` z meta `title`, `description`, `keywords`, `tags` (`article:tag`, np. `json_tags` rekordu), `robots`; każdy layout (`auth.layout`, `zone.layout`) składa się z niego |
| `logo`, `styles` | logo SVG inline (`currentColor`) i style Core inline z nonce CSP (zaimplementowane; do czasu builda z §8) |
| `app/welcome` | domyślna strona startowa aplikacji (zaimplementowana): rama `.ss-frame` z dwiema kartami o zagnieżdżonych zaokrągleniach — karta z opisem, funkcjami Core jako ikona, tytuł i opis, stopką z logo Laravela i plakietką z numerem wersji bez nazwy admiro („wersja 0.3.0”, `View\CoreVersion`, plik `VERSION`; opis też jej nie wymienia) oraz kartą marki (logo simplysmart na środku — odnośnik do `admiro.welcome.website`, `WELCOME_WEBSITE`, w nowej karcie — pod nim kafelki z bardzo delikatnym gradientem i przygaszonym logo zarejestrowanych stref, `View\ZoneLogos`, `.ss-welcome__zones`, bez stref z `welcome_logo` = `false`, np. panelu administratorów; logo strefy z `website` prowadzi do jej strony w nowej karcie); aplikacja nadpisuje ją plikiem `resources/views/welcome.blade.php` |
| `BrandNames::highlight()` | wyróżnienie nazw simplysmart i admiro w tekście (`View\BrandNames`, klasa `.ss-brand-name`): najpierw escapuje, potem pogrubia; `BrandNames::withLogo()` zamiast nazwy simplysmart wstawia logo SVG w linii tekstu (`.ss-logo-inline`, nagłówek strony startowej); w treściach piszemy „admiro”, nie `simplysmart/admiro` ani „Core” |
| `icon` | ikona liniowa inline z `public/assets/img/icons/<name>.svg` (zaimplementowany; `stroke="currentColor"`, dekoracyjna `aria-hidden`, klasa `.ss-icon`); rysunki z zestawu [Lucide](https://lucide.dev) (ISC, zaokrąglone końce i łączenia, kreska 1,75 we wspólnym nagłówku Core, w CSS z tokenu `--ss-icon-stroke`; źródło i licencja w `docs/zaleznosci.md`); nowa ikona to plik SVG 24×24 z Lucide z tym samym nagłówkiem |
| `.ss-badge` | plakietka (klasa CSS do czasu komponentu): pigułka `surface-muted`, drobny tekst, np. wersja; `--outline` — delikatny obrys bez wypełnienia, kolor z `--success`, `--warning`, `--danger`, `--info` albo `--muted` (np. stan kroku onboardingu) |
| `layout` | szkielet strony: top bar, nawigacja, slot treści |
| `top-bar`, `module-nav` | top bar, nawigacja modułowa |
| `context-header` | nagłówek kontekstowy `x-admiro::app.context` (zaimplementowany): ikona w jasnym kafelku z półprzezroczystą obwódką, wypełniona delikatnym odcieniem swojego koloru, w wysokości tytułu z opisem (`icon`; w strefie z bieżącej pozycji menu albo mapy strony), nad tytułem link „Wstecz” (`back`; w strefie — bez `back` strona nadrzędna w hierarchii adresów jak w okruszkach (najbliższy krótszy adres ze stroną GET strefy, inaczej dashboard; nie historia przeglądarki), bez linku na dashboardzie — strona zerowego poziomu, `Zones\ZoneRedirects::backUrl()`), duży tytuł, pod nim opis krojem mono (`meta`; layout strefy go nie pokazuje), slot `actions` jako panel z ramką po prawej; próbka w design systemie (sekcja „Nagłówek strony”) |
| `stepper` | stepper sterowany enumem statusu |
| `auth.layout` | strony logowania stref (zaimplementowany): tytuł, wstęp `lead`, komunikat stanu, slot `actions` na akcje drugorzędne, pod nimi przycisk „Strona główna” (`.ss-auth__home`, przycisk z ikoną domu do `url('/')`, jak na stronach błędów; strefa wyłącza go `auth.home_link` = false); pola i przyciski mają wysokość `--ss-auth-control-height` (pole bez pionowego wcięcia, więc wysokość daje token); dwa układy (`Enums\AuthLayout`, `auth.layout` strefy, prop `layout`): `centered` — jedna karta z logo, `split` — rama `.ss-frame` z kartą marki (`.ss-card--inverse`, `.ss-card--elevated`; logo simplysmart, logo SVG strefy z `auth.logo` albo baner strefy z `auth.brand` jako `<picture>` z wersją dla ciemnego motywu, `.ss-auth__brand--image`) po lewej i kartą formularza (`.ss-card--tinted`) po prawej (na telefonie i tablecie jedna pod drugą, karta formularza na całą szerokość ramy), `split-reversed` — to samo w odbiciu lustrzanym (`.ss-auth--reversed`, od 56rem `row-reverse`: formularz po lewej, marka po prawej; na telefonie marka nad formularzem); z banerem (`.ss-auth--image`) karta banera nie ma ramki ani tła, na szerokim ekranie jej wysokość wynika z proporcji obrazu (baner bez obcinania, karta formularza dopasowuje się do niego), a karta formularza nachodzi na nią o `--ss-radius-nested` i zakrywa jej zaokrąglenie (arkusz strefy może to zmienić); tło strony to delikatny gradient (`--ss-color-auth-from` → `--ss-color-auth-to`, odrobina akcentu w rogu) w każdym motywie; bez przełącznika motywu (obowiązuje motyw systemu albo zapisany wybór); na dole karty formularza drobny wiersz: odnośniki prawne strefy (`legal_links`), polityka cookies i ustawienia cookies (`.ss-auth__legal`; cookies tylko z opublikowaną polityką albo skryptami zgody) — logowanie nie ma stopki strony simplysmart; wygląd wyłącznie z klas design systemu |
| `content.layout` | strona treści (zaimplementowany; np. polityka prywatności): pasek `content.bar` z powrotem (`back`) i odnośnikami cookies nad i pod treścią (bez przełącznika motywu; odnośniki `.ss-link` bez podkreślenia, podkreślone pod kursorem), spis treści `.ss-toc` z `toc` (`list<array{id, label}>`, na szerokim ekranie przyklejony po lewej), karta dokumentu z nagłówkiem (`eyebrow`, tytuł z opcjonalną ikoną `icon`, `lead`) i treścią w `.ss-prose` (tekst do 70ch, bloki na całą szerokość; odnośniki pogrubione w kolorze akcentu, podkreślone dopiero pod kursorem i przy fokusie); na stronie polityki cookies lista cookies `.ss-cookie-list` jako panele `.ss-card--muted` na całą szerokość z zawijaniem długich wartości i przycisk ustawień z ikoną, opcjonalna karta „Zobacz także” (slot `related`, odnośniki `.ss-related`) |
| `card`, `field` | karta i para etykieta–wartość |
| `button` | warianty: główny (akcent), drugorzędny; do czasu komponentu klasy CSS `.ss-button`, `.ss-button--primary`, `.ss-button--block` |

Formularze (do czasu komponentów) składają się z klas statycznego CSS: `.ss-form`, `.ss-field` z
`.ss-field__label` i `.ss-field__error` (z `id` wskazywanym przez `aria-describedby` pola i
`aria-invalid="true"`), `.ss-input` (`.ss-input--code` dla kodu i PIN-u), `.ss-link`,
`.ss-notice` (komunikat `role="status"`).
| `flag` | flaga kraju lub języka z `flag_icon` (zaimplementowany; inline SVG 4:3, `.ss-flag`, dekoracyjna) |

Strefy składają z nich swoje widoki. Aplikacja zmienia pojedynczy komponent plikiem w
`resources/views/vendor/admiro/` (odwrócone nadpisywanie, zob. `CLAUDE.md` szkieletu).
Teksty tylko przez `text_*` / `local_*`.

### Strona design systemu

`/design-system` (trasa `simplysmart.design-system`, przy kilku językach `/{locale}/design-system`) pokazuje na
żywo tokeny i komponenty: kolory (jasny i ciemny), typografię, promienie, cienie, odstępy, przyciski,
formularze, komunikaty, karty, ikony i markę. Tokeny czyta `View\DesignTokens` wprost z `tokens.css`
(rozwiązuje `var()` dla obu motywów), ikony to pliki z `img/icons/`, więc nowy token lub ikona pojawia się na
stronie bez zmian w widoku; nowy komponent dopisujemy do `resources/views/design-system/index.blade.php`.
Domyślnie działa tylko poza produkcją (`DESIGN_SYSTEM_PAGE`, sprawdzane przy żądaniu; wyłączona = 404) i nie
jest indeksowana.

Nawigacja (komponent `x-admiro::design-system.nav`, karta po lewej) ma dwie grupy: **Fundamenty** (sekcje
strony) i **Widoki** — gotowe ekrany aplikacji pod `/design-system/views/{widok}` (`simplysmart.design-system.view`),
pogrupowane w rozwijane obszary (`Enums\DesignSystemArea`, natywne `<details>`, obszar bieżącego widoku
rozwinięty): **Autoryzacja** (logowanie klasyczne i na dwóch kartach, kod z e-maila, błędny kod, PIN, PIN z otwartą
klawiaturą ekranową, zbyt wiele prób, ustawienie i potwierdzenie PIN-u, wygasła sesja logowania, „Nie pamiętam PIN-u”
oraz jego warianty: rozwinięty zapasowy adres i oczekujący kod resetu w polach cyfr), **Panel aplikacji** (pulpit,
lista rekordów, szczegóły rekordu, formularz, menu boczne), **Strony treści** (polityka prywatności na `content.layout`) i **Błędy** (401, 403, 404, 419, 429, 500, 503). Ekrany
logowania i strony błędów to podglądy prawdziwych plików produkcyjnych (`admiro::auth.*`, `app/errors/*`):
logowanie na pierwszej strefie z logowaniem, z jej ustawieniami, błędami pól i stanami wariantów (`keypadOpen`,
`recoveryOpen`, `codePending`; `View\DesignSystem\SignInPreviews`).

### Karty statystyk

Statystyki pulpitów i kolumn bocznych pokazujemy w szablonie `x-admiro::stat-card` (`.ss-stat-card`; próbki w sekcji
„Karty statystyk” strony design systemu). Wygląd: Clean & Soft — jedna liczba na kartę, dużo powietrza, kolor tylko
jako ton statystyki.

- **Budowa:** karta z większym promieniem (`--ss-radius-card` × 1,5), ramką i bez cienia; u góry kafelek z ikoną
  w kolorze tonu i nazwa (`label`; z `href` odnośnik ze strzałką), po prawej opcjonalne akcje (slot `actions`, np.
  okrągły „+”); pod nimi panel — karta w karcie z zagnieżdżonym promieniem i delikatnym odcieniem tonu — z dużą liczbą
  (`value`, 2,5rem, cyfry tabelaryczne, ciasny odstęp liter), jednostką (`unit`, mniejsza, wyciszona, przy górze
  liczby) i pigułką trendu (`trend`, np. „+12%”: biała pigułka z tekstem w kolorze tonu), a pod liczbą opis (`note`).
- **Ton** (`tone`): `accent` (domyślny), `success`, `warning`, `danger`, `info` — koloruje kafelek, odcień panelu,
  trend, miernik i bieżący słupek; dobieramy go do znaczenia liczby (np. brak przydziału — `warning`, gdy jest
  co poprawić), nie dla ozdoby.
- **Miernik** (`meter`: `value`, `max`, podpisy `low`/`high`): pasek od niskiego do wysokiego — wypełniona część
  w gradiencie tonu w ukośne paski z poświatą i wartością w lewym dolnym rogu, za pionową kreską reszta (wyciszona)
  z maksimum w prawym; `role="meter"`.
- **Słupki** (`bars`: `values`, `labels`, `current`, `label`): krótka seria (np. dni tygodnia, działy) — słupki
  wyciszone, bieżący (domyślnie ostatni) w gradiencie tonu z poświatą; podpis wartości w `title`, całość `role="img"`.
- **Wypełniona** (`filled`): panel w gradiencie tonu z tekstem w kolorze powierzchni — tylko jedna wyróżniona
  statystyka na widok (np. prognoza).
- **Bez stylów inline (CSP):** szerokość wypełnienia i wysokość słupków to `data-ss-level` z `View\StatLevel`
  (procent co 5), zamieniany w CSS na `--ss-level`.
- Karty układamy w `.ss-grid` albo jedną pod drugą w wąskiej kolumnie; dodatkowa treść (np. lista) trafia do slotu
  pod liczbą. Stara klasa `.ss-stat` zostaje tylko dla prostych liczb w `.ss-card`.

### Pola, maski i awatary

- **Pole** `x-admiro::input`: etykieta nad polem, subtelna ikona w tle po lewej (przygaszona, pełna przy
  fokusie), podpowiedź i błąd powiązane przez `aria-describedby` (`aria-invalid` przy błędzie). Popularne pola
  mają ikonę: e-mail `mail`, osoba `user`, firma `building`, adres `map-pin`, data `calendar`.
- **Podpowiedzi w polach** (placeholder): sam przykład formatu, bez „np.” (np. `jan.kowalski@przyklad.pl`), na neutralnych, fikcyjnych danych, nigdy zamiast
  etykiety ani instrukcji (znika przy pisaniu); kolor `--ss-color-muted` z pełnym kryciem (kontrast 4,8:1). Wspólne
  teksty w grupie `placeholders.*` (e-mail, imię, nazwisko, imię i nazwisko, firma, adres, wyszukiwanie, notatka) i wzór
  `placeholders.example`; maski biorą go przez `InputMask::placeholder()`. Pola kodu i PIN-u nie mają podpowiedzi.
- **Pole PIN-u** `x-admiro::pin-field` (kroki logowania z PIN-em, ustawienie PIN-u, zmiana PIN-u w bezpieczeństwie):
  `.ss-input--code` (cyfry rozstrzelone, w rozmiarze tekstu pól) z opcjonalną subtelną ikoną po lewej (prop `icon`;
  w logowaniu `lock`) i przyciskiem klawiatury ekranowej po prawej (`.ss-input-wrap--keypad`, ikona `keypad`), który otwiera
  modal `.ss-keypad` (natywny `<dialog>` nazwany etykietą pola, `js/pin-keypad.js`) w kolorach karty formularza
  logowania (tło surface-muted, ramka border-strong), o szerokości siatki klawiszy: u góry pole z kropkami wpisanych
  cyfr, pod nim klawisze — klasyczne przyciski z zaokrąglonymi rogami 64 × 52 px tuż obok siebie (odstęp 4 px, wciśnięty opada o 1 px) — (1–9, w dolnym rzędzie „C” czyści, „0” na środku, `backspace` w prawym dolnym rogu
  usuwa ostatnią cyfrę), a na dole „Zatwierdź PIN” z ikoną Entera (`corner-down-left`) na całą szerokość i pod nim
  „Wstecz” jako link (zamyka okno) — pole, klawisze i stopka mają tę samą szerokość. Enter albo „Zatwierdź PIN” przy
  PIN-ie krótszym niż `minlength` pokazuje komunikat w oknie (`layout.keypad.too_short`); przy poprawnym zamyka okno
  i przechodzi dalej: otwiera klawiaturę następnego pustego pola PIN (np. powtórzenia), a z ostatniego wysyła
  formularz (`requestSubmit`). Enter w samym polu działa tak samo bez okna. Wartość z klawiatury ekranowej dostaje
  `setCustomValidity`, bo przeglądarka nie sprawdza `minlength` wartości wpisanej skryptem — za krótki PIN nie wyśle
  formularza. Kropki pokazują liczbę wpisanych cyfr (liczba także dla czytników ekranu), cyfry trafiają do pola na
  bieżąco (do `maxlength`). Bez skryptu przycisk jest ukryty. Z `keypad-inline` (krok PIN-u logowania) klawiatura
  nie jest modalem: przycisk w polu wysuwa spod pola kartę `.ss-keypad__card` (tło surface-muted, ramka, klawisze
  w trzech równych kolumnach tuż obok siebie, nad nimi tylko komunikat za krótkiego PIN-u, bez kropek i stopki)
  między polem a przyciskiem formularza: szuflada `.ss-keypad__drawer` rośnie od zera, a karta zsuwa się spod pola
  (`data-ss-keypad-expanded`, `aria-expanded`); drugie kliknięcie albo Escape chowa ją z powrotem. Enter w karcie
  działa jak „Zatwierdź PIN”: poprawny PIN chowa kartę pod pole, a potem formularz idzie dalej; przycisk formularza
  „Zatwierdź” (`sign_in.pin_submit`, ikona Entera `corner-down-left`) przy wysuniętej karcie też najpierw ją chowa.
  Bez animacji przy `prefers-reduced-motion`. „Nie pamiętam PIN-u” jest linkiem wyśrodkowanym tuż pod przyciskiem
  „Zatwierdź” (`.ss-auth__submit`: przycisk na całą szerokość, link pod nim).
- **Wiersze rekordów** `.ss-record-rows` / `.ss-record-row` (wygląd wierszy języków w panelu ustawień, np. w teczce
  `.ss-folder`): część główna (`__main`: ikona w kafelku, `__text` z `__name` i `__sub`), fakty `<dl class="__facts">`
  (`__fact`: etykieta mono nad wartością), akcje po prawej (`__side`) i rozwijane szczegóły pod spodem (`__details`);
  `--primary` — ramka akcentu, `--muted` — rekord wyłączony albo pusta lista.
- **Potwierdzanie akcji** (`js/confirm-action.js`, `.ss-confirm`, w każdej stronie przez `x-admiro::page`): usuwanie
  (formularz `DELETE`) i przyciski `data-ss-confirm` (`accept` dla akceptacji) wymagają drugiego kliknięcia — na pierwszym
  przycisku, w tym samym miejscu i na wierzchniej warstwie, pojawia się „Potwierdź” (tekst w kolorze błędu) albo
  „Potwierdzam” (akcent) w tym samym stylu i rozmiarze, więc wiersz ma zawsze jeden przycisk; wokół obwódki biegnie
  odliczanie jak wskazówka zegara, po 4 s (albo Escape) wraca stan wyjściowy. `data-ss-confirm="off"` wyłącza; bez skryptu
  formularz wysyła się od razu.
- **Lista zadań** `x-admiro::checklist.progress` i `x-admiro::checklist.steps` (pozycje `View\Checklist\ChecklistItem`:
  numer, nazwa, opis, ikona, odnośnik, zrobione, etykieta nad nazwą, stan z tonem plakietki; klasy `.ss-onboarding*`):
  zakładka postępu do slotu `actions` nagłówka (klasa slotu `ss-context__actions--progress`; etykieta „Zrobione X z Y”,
  pasek, rozwijana lista zadań z plakietkami stanu i przełącznik ukrywania zrobionych — `js/hide-done.js`, wybór
  zapamiętany pod `storage-key`) oraz numerowane karty-odnośniki zadań na tle strony (`id` listy = `list-id`
  przełącznika; zrobione wyszarzone). Teksty podaje strona. Używa ich przegląd onboardingu panelu i listy zadań stref.
- **Wizytówka organizacji** `x-admiro::organization.card` (`.ss-business-card`): karta w proporcjach wizytówki Dane kontaktowe to osobny komponent `x-admiro::organization.contact`; `:contact="false"` pokazuje wizytówkę bez nich (np. gdy są na odwrocie karty obracanej); slot `actions` dodaje odnośniki na dole karty.
  z motywem w tle (poświata akcentu w rogu i koncentryczne łuki) i miękkim, płytkim cieniem; u góry podpis (`kicker`) krojem mono
  w rzędzie z ikoną odnośnika, pod nim nazwa skrócona krojem nagłówków i numery rejestrowe (NIP zawsze — pusty jako „—”, REGON i KRS, gdy są;
  krój mono), dosunięte do dołu karty, bez linii oddzielającej, adres z krajem, telefon stacjonarny (`phone`), komórkowy (`smartphone`),
  e-mail i e-mail do rozliczeń (ikona paragonu `receipt`; nazwy pól w `title`; puste pomijane); z `href` cała karta jest
  odnośnikiem z ikoną `external-link` w rogu — pod kursorem i przy fokusie jej strzałka wysuwa się po skosie z ramki, karta stoi w miejscu. **Telefon z prefiksem kraju** (`.ss-phone`): wąska lista
  prefiksów (`PL +48`) obok pola numeru. Karta izoluje warstwy, więc strefa może podmienić motyw tła własnym `::before`
  (`z-index: -1`, przycięty krawędzią karty).
- **Obszar ustawień** (`.ss-settings-area`, layout Workspace z `Contracts\ZoneAppLayout::settingsArea()`): strony
  ustawień tworzą jeden obszar jak ustawienia systemu — po lewej grupy menu ustawień jako lista kategorii (karty-odnośniki
  z ikoną w kafelku, bieżąca w ramce akcentu, jak kroki kreatora; od 64rem przyklejona), po prawej parametry strony.
- **Odnośnik nad tytułem** (`x-admiro::app.context`): domyślnie „Wstecz” ze strzałką; `backLabel` i `backIcon` zmieniają
  etykietę i ikonę, a adres `#ss-context-switch` otwiera menu przełącznika kontekstu (`js/app-shell.js`).
- **Pole kodu z e-maila** `x-admiro::code-field` (krok kodu logowania, kod resetu PIN-u): osobne pole na każdą cyfrę
  (`.ss-code`, `.ss-code__cell`, `js/code-field.js`); cyfra przechodzi do następnej komórki, Backspace w pustej wraca,
  strzałki przesuwają, wklejenie i autouzupełnianie rozkładają cały kod. Kod trafia do ukrytego pola `name`; bez skryptu
  zostaje jedno zwykłe pole `.ss-input--code` z ikoną `shield-check`.
- **Ekran „Nie pamiętam PIN-u”** (`.ss-forgot`): albo/albo — nagłówek-odnośnik „Masz zapasowy adres e-mail?” (`<details>`)
  rozwija formularz zapasowego adresu i ukrywa kroki bez zapasowego adresu, zwinięcie przywraca kroki; otwarty od razu,
  gdy czeka kod albo są błędy. Przyciski standardowe, „Wróć do logowania” drugorzędny.
- **Maski** `Enums\InputMask` (telefon, kod pocztowy, NIP, PESEL, numer rachunku): wzór (`9` cyfra, `A` litera),
  klawiatura numeryczna, ikona i przykład w placeholderze, bez przypisu z formatem pod polem (format narzuca maska).
  `js/input-mask.js` formatuje w trakcie pisania i przy wklejaniu; bez skryptu pole przyjmuje tekst, a format pokazuje
  przykład w placeholderze.
- **Kraj z flagą** `x-admiro::flag-select`: lista wyboru z flagą wybranej opcji jako ikoną w polu (kraj adresu,
  prefiks telefonu). Strona niesie tylko kody flag i szablon adresu; obrazek SVG przychodzi z trasy
  `admiro.flags.show` (długi cache), a `js/flag-select.js` podmienia go po zmianie wyboru.
- **Karta-teczka** `x-admiro::folder-card`: karta w wyglądzie teczki — nagłówek z ikoną na wypustce-zakładce
  (`.ss-folder__tab--title`, nie przełącza widoku), treść w ciele teczki, opcjonalna stopka (slot `footer`); z `extraTitle`
  i slotem `extra` druga wypustka (np. „Pola dodatkowe”) przełącza dwie części ciała teczki (`js/folder-card.js`, bez skryptu
  obie widoczne). Z `editable` karta formularza ma dwa stany (`js/edit-card.js`, `[data-ss-edit-card]`): podgląd — dane
  w formie prezentacyjnej (`.ss-folder-card__preview`, `.ss-preview`: bez etykiet, tytuł, wiersze, fakty w jednym wierszu,
  tylko wypełnione) i sam przycisk „Edytuj” — oraz edycja — pola (`.ss-folder-card__form`) z „Zapisz” i „Anuluj” (przywraca
  wartości karty). Przyciski z atrybutem `hidden` zawsze znikają (`.ss-button[hidden]`, `.ss-icon-button[hidden]`). Zapis wysyła cały formularz (pola
  wszystkich kart, jeden wpis historii rekordu); karta z błędem walidacji (`editing`) otwiera się od razu w edycji, a bez
  skryptu karta zostaje zwykłym formularzem z „Zapisz”.
- **Pola dodatkowe** `x-admiro::attributes-editor` (`Attributes\CustomAttributes`, `json_attributes.custom.<sekcja>`,
  `js/attributes-editor.js`): podgląd „grupa · nazwa — wartość” i edytor — „Dodaj pole” dopisuje wiersz grupa – nazwa –
  wartość z uchwytem przeciągania (kolejność, także strzałkami na uchwycie) i „Usuń”; wiersz bez nazwy nie jest
  zapisywany, a sekcja bez pól zawsze ma pierwszy pusty wiersz. Edytor leży w formularzu, zwykle w zakładce „Pola
  dodatkowe” karty-teczki.
- **Formularz danych organizacji** `x-admiro::organization.fields`: karty-teczki dane organizacji → dane adresowe → dane
  kontaktowe, nagłówek z ikoną na wypustce, każde pole w osobnym wierszu, każdy telefon w wierszu „prefiks z flagą +
  numer”; z `editable` karty w dwóch stanach (podgląd prezentacyjny — nazwa, pod nią NIP, REGON, KRS w jednym wierszu,
  adres w dwóch wierszach z flagą kraju, telefony z prefiksem — i edycja), z `disabled` sam podgląd, z `customFields`
  przy każdej karcie zakładka „Pola dodatkowe” (sekcje `default`, `address`, `contact`). Wartości z maską pokazuje
  `Enums\InputMask::format()` (np. NIP `123-456-32-18`).
- **Autozapis** `form[data-ss-autosave]` (`js/autosave.js`, dla formularzy bez kart w dwóch stanach): zmiana pola wysyła formularz w tle z
  `Accept: application/json` (kontroler odpowiada JSON-em, walidacja — 422 z `errors`), stan w `.ss-autosave`
  (`data-ss-autosave-status`, teksty `layout.autosave.*`), błędy pod polami; bez przycisku „Zapisz” — przycisk
  `[data-ss-autosave-fallback]` widać tylko bez skryptu.
- **Awatar** `x-admiro::avatar`: zdjęcie albo inicjały (`View\Initials`: pierwsza i ostatnia część zaczynająca
  się wielką literą, bez „dr” itp.), rozmiary `sm`, `md`, `lg`, `accent` dla bieżącego użytkownika. Jest
  dekoracyjny — nazwę podaje tekst obok (`.ss-person`). Pokazujemy go wszędzie, gdzie prezentujemy osoby.
- **Kolor awatara** (`Enums\AvatarColor`, tokeny `--ss-avatar-<kolor>-bg` / `-fg`, kontrast co najmniej 6,4:1):
  nowe konto dostaje kolor z adresu e-mail (`json_attributes.avatar_color`), użytkownik zmienia go w profilu
  (`x-admiro::avatar-colors`); awatar przyjmuje `color`, a ta sama osoba ma ten sam kolor na każdym ekranie.
- **Menu boczne**: u góry awatar z imieniem i nazwiskiem (albo nazwą) i drugą linią (organizacja, rola) jako
  menu konta, pod nim akcje (zwijanie, przełącznik kontekstu `contexts` — np. organizacja albo widok pracy, bieżący
  z haczykiem — i powiadomienia), na dole subtelne logo (3rem).

### Okresy i kalendarz

- **Nagłówek okresu** `.ss-period`: zakładki zakresu (`.ss-tabs`, np. dzień / tydzień / miesiąc), przyciski
  poprzedni i następny (`.ss-icon-button` z nazwą dla czytników), nazwa okresu (`aria-live="polite"`) i „Dziś”.
- **Kalendarz miesiąca** `.ss-calendar` (tydzień od poniedziałku, nazwy dni z `local_day`): dzień z numerem,
  treścią (np. liczba zamówień) i wskaźnikiem; dziś `aria-current="date"` z obwódką akcentu; dni spoza miesiąca
  przygaszone; nieczynne z opisem tekstowym; święto / dzień wolny `.ss-calendar__day--holiday` (tło ostrzeżenia)
  z nazwą `.ss-calendar__holiday` — dni wolne daje `Queries\Dictionaries\HolidaysIn` (w legendzie próbka tej klasy).
- **Dostępność w siatce**: komórki w godzinach dostępności `.ss-cell--open` (bardzo lekkie tło akcentu), poza nimi
  `.ss-cell--closed` (subtelne ukośne kreskowanie); zawsze z legendą `.ss-legend` i opisem tekstowym w pustej
  komórce dla czytników ekranu.
- **Wskaźnik obłożenia** `.ss-meter` na natywnym `<meter>` (`low`, `high`, `optimum="0"`): kolor akcentu,
  ostrzeżenia albo błędu, zawsze z wartością liczbową obok w tekście.

### Toasty i powiadomienia

- **Toasty** (`x-admiro::toasts`, typy `Enums\ToastType`, obiekt `View\Toast`): alerty po akcji w prawym
  dolnym rogu ekranu (na wąskim ekranie wyśrodkowane), potem w zakładce komunikatów systemowych panelu powiadomień. Kolor mówi, czego dotyczy komunikat (tabela stanów wyżej), a zawsze towarzyszą mu ikona typu i nazwa
  (tytuł albo prefiks dla czytników). Błąd (`danger`) ma `role="alert"` i zostaje do zamknięcia; pozostałe mają
  `role="status"` i znikają po 6 s (`js/toasts.js`; pauza przy najechaniu i fokusie). Toast może mieć jedną
  akcję (link, np. „Zobacz”, „Cofnij”). Layouty aplikacji, logowania i strony publicznej strefy pokazują toasty
  z sesji (`Toast::fromFlash()`): akcja flashuje `Toast::SESSION_KEY` z listą `Toast::toArray()`, a krótki komunikat
  `status` (`Toast::STATUS_KEY`, np. „Wylogowano” po wylogowaniu) staje się toastem powodzenia — komunikaty z sesji
  nie trafiają do szarego `.ss-notice` w karcie. Na ekranach logowania także błędy walidacji kroku (np. zły kod,
  słaby PIN) są globalnymi toastami błędu (`Toast::fromErrors()`), a pola nie są oznaczane na czerwono. Wariant
  `inline` to próbki w treści strony.
- **Powiadomienia** (`View\Notifications\NotificationPanel`, `NotificationItem`, `x-admiro::notification`):
  dzwonek pod nazwą konta w menu bocznym z licznikiem nieprzeczytanych (liczba także w tekście dla czytników) i panelem
  (`<details data-ss-dropdown>`, jak menu konta: otwarcie jednego zamyka drugie); pełna lista na osobnej stronie.
- **Switch zamiast checkboxa**: w formularzach każde pole tak/nie to `x-admiro::switch` (także „Zapamiętaj
  to urządzenie” przy logowaniu); `name` i `value` zostają jak w checkboxie. Wybór jednej z kilku opcji to
  `.ss-choices`.

### Zgoda na cookies

- **Baner i ustawienia** `x-admiro::cookie-consent` (w szablonie bazowym `x-admiro::page`, więc na każdej
  stronie każdej strefy): natywne `<dialog>` otwierane modalnie (fokus w oknie, tło `::backdrop`, Esc), oba okna
  tej samej szerokości (do 48rem); przyciski każdego okna (`.ss-consent__actions`) w jednym wierszu, po równo,
  a na wąskim telefonie (poniżej 36rem) jeden pod drugim.
  - Baner `.ss-consent__banner`: tytuł, opis, trzy przyciski — „Zezwól na wszystkie” (główny), „Odrzuć”
    i „Dostosuj” (drugorzędne, obrys) — i odnośnik do polityki.
  - Okno ustawień `.ss-consent__settings`: kategorie (`Enums\CookieCategory`) jako `x-admiro::switch`
    (niezbędne zablokowane, „Zawsze włączone”), lista cookies kategorii w `<details>`, przyciski i zamknięcie
    `.ss-icon-button`; zamknięcie bez decyzji przywraca baner.
  - Logika w `js/cookie-consent.js` (inline z nonce CSP): ciasteczko zgody, rejestr zgód, skrypty opcjonalne
    `<script type="text/plain" data-ss-consent-script>` uruchamiane po zgodzie.
- **Odnośniki** `x-admiro::cookie-links` („Ustawienia cookies” — każdy element z `data-ss-cookie-settings`
  otwiera okno; „Polityka cookies”) w stopce logowania, w pasku stron treści i w menu konta layoutu aplikacji.
- Baner pojawia się tylko, gdy opublikowano politykę cookies albo paczka zarejestrowała skrypt opcjonalny.

### Logowanie

- Nagłówek karty logowania (`x-admiro::auth.layout`, prop `title`) może mieć wyróżniony fragment w `*gwiazdkach*`:
  `View\AccentText` zamienia go na `.ss-accent-text` (kursywa w kolorze akcentu), a w `<title>` zostaje sam tekst.
- Notka pod formularzem (prop `note`, `.ss-auth__note`): mniejszy, przygaszony tekst, np. o blokadzie po błędnych
  PIN-ach. Teksty kroków podmienia paczka strefy (`docs/strefy.md`).

### E-maile

- E-maile stref (`Mail\ZoneMailable`, `docs/strefy.md` „E-maile strefy”) mają ramę `admiro::mail.frame`: tabele
  600 px, logo osadzone w wiadomości, biała karta treści z ramką i zaokrągleniem, stopka (informacja o wysyłce
  automatycznej, odnośniki prawne strefy, copyright). Style inline w kolorach `mail.palette` strefy — domyślnie
  wartości z palety design systemu (tło slate-50, karta biała, ramka gray-200, tekst gray-900, przytłumiony gray-500,
  akcent gray-800), bo klienci poczty nie czytają tokenów `--ss-*`.
- Kod logowania jest wyróżniony (32 px, krój o stałej szerokości), a akcja (np. „Zaufane urządzenia”) to przycisk
  w kolorze akcentu. Logo tylko PNG/JPG.
- Podgląd pliku marki w formularzu (logo, sygnet, ikona strony organizacji w panelu): `.ss-brand-preview`.

### Strony błędów

`resources/views/app/errors/<kod>.blade.php` (komponent `x-admiro::error.layout`, teksty `errors.*`): rama
z kartą marki z dużym kodem i kartą z tytułem, opisem i akcjami (strona główna, powrót; dla 500 i 503 „Spróbuj
ponownie”). Katalog `resources/views/app/` jest ostatnią ścieżką `view.paths`, więc Laravel sam używa tych stron,
a aplikacja nadpisuje pojedynczą plikiem `resources/views/errors/<kod>.blade.php`. Bez sesji, bazy i skryptów;
w produkcji maskowanie błędów pokazuje 404 zamiast 401/403/405/419/429. Lista widoków to enum `Enums\DesignSystemView` (nowy widok = nowy
przypadek, jego obszar w `area()` i plik w `resources/views/design-system/views/`). Nawigacja i trasa czytają
**katalog** `Contracts\DesignSystemCatalog` (singleton, `Providers\DesignSystemServiceProvider` wpisuje do niego
widoki Core): paczka strefy dokłada własne obszary i widoki w swoim providerze
(`callAfterResolving(DesignSystemCatalog::class, …)`, `addArea()`, `addView()` z leniwymi danymi), bez zmian
w Core — np. makiety swoich ekranów; klucze są unikalne w aplikacji. Widoki na pełnym layoucie aplikacji mają nad
sobą pasek `x-admiro::design-system.strip` (powrót i widoki tego samego obszaru), powłoka aplikacji to
`x-admiro::design-system.shell`, a przykładowe dane (faktury, status jako enum sterujący stepperem) jedno
źródło `View\Demo\DemoInvoices`.

**Layout aplikacji z menu bocznym** `x-admiro::app.layout`: menu po lewej (`View\Navigation\NavigationGroup`
z `NavigationItem`: etykieta, adres, ikona, bieżąca pozycja przez `aria-current`, licznik, podpozycje `children` —
pozycja z nimi jest gałęzią `.ss-sidebar__tree` (`<details>` z chevronem, rozwinięta, gdy ona albo podpozycja jest
bieżąca), a podpozycje bez ikon (`.ss-sidebar__sublist`) łączą linie drzewa spod ikony pozycji z zaokrąglonym łukiem
do każdej (`--ss-sidebar-tree-line`); w menu zwiniętym do ikon gałąź jest zwykłym odnośnikiem pozycji; obszary widoków
w nawigacji design systemu mają te same linie), zwijane do ikon
i rozwijane przyciskiem w top barze (stan w `localStorage`), na telefonie wysuwane z boku (tło i Esc zamykają);
wariant layoutu z `app_layout` strefy (`Enums\AppLayout`, prop `variant`): `sidebar` jak wyżej albo `workspace`
(`.ss-shell--workspace`: bez menu bocznego i mapy strony; u góry kopia paska stopki — ten sam komponent `x-admiro::app.workspace-bar` (`position=top`, `.ss-workspace-footer--top`: przyklejony do góry, menu konta, wyszukiwarki i podpowiedzi otwierane w dół, identyfikatory z prefiksem `ss-top-` — prop `idPrefix` wyszukiwarki, kalendarza i zakładek powiadomień; `#ss-context-switch` ma tylko stopka), panel z zegara pod nim — nawigacja to menu konta, wyszukiwarka (strony z
`Contracts\ZoneSitemap::sitemap()`) i odnośniki na stronach; stopka nie ma odnośników ani skrótów; pod treścią przyklejona do dołu, biała, półprzezroczysta stopka `.ss-workspace-footer`: po lewej konto (awatar, imię i nazwisko,
`.ss-workspace-footer__account`) z menu nad stopką — konto, ustawienia, profile społecznościowe strefy
`social_links` i wylogowanie na dole — po lewej nic więcej; globalna wyszukiwarka na środku w stylu okna czatu (`x-admiro::app.search compose`,
`.ss-search--compose`: szare tło, „+” z akcjami dodawania `SearchBox::$actions` (partial `admiro::search.actions`: nagłówek „Dodaj” `.ss-search__menu-title` oddzielony linią od pozycji), suwaki zakresów zamiast lupy —
przełączniki z ikonami `SearchScope::$icon` — i zaokrąglony przycisk szukania ze strzałką Entera zamiast skrótu „/”; podpowiedzi i menu nad
polem), po prawej jedna wspólna ramka narzędzi
(`.ss-workspace-footer__tools`: obwódka bez podziałek, przyciski w środku bez własnych ramek; każdy
dalej otwiera swój panel) — wybór kontekstu nie jest osobnym przyciskiem: stoi w menu konta (awatar) pod pozycjami konta,
nad wylogowaniem, bez separatorów, na innym tle z zaokrąglonymi rogami (`.ss-workspace-footer__contexts`; `x-admiro::app.context-list` z `title=false` — bez wiersza „Przełącz kontekst”; grupa ról bez organizacji ma nagłówek „Kontekst”, `account.context`, a pod nim organizację kontekstu — `.ss-context-switch__organization`, `NavigationGroup::$description`; `.ss-workspace-footer__account-panel--contexts`
— szersze, przewijane; menu konta ma wtedy id `#ss-context-switch`; konteksty z
`Zones\ZoneContexts`: w strefie z `role_contexts` tylko organizacje, jednostki i departamenty, w których konto ma rolę, każda jako grupa z nazwą i ikoną rodzaju (organizacja i jednostka `building`, departament `grid`; nazwa rodzaju w podpowiedzi) z rolami konta — rola administracyjna (delegująca inne role) z wypełnionym ludzikiem `user-filled`, pozostałe z konturem `user`, jedno
kliknięcie — `account.context.switch` — ustawia organizację i rolę); w ramce narzędzi zegar (`x-admiro::app.calendar`: ikona kalendarza, duża godzina krojem mono i mniejsza data „27.10.2026”, odświeżane
co minutę, z licznikiem nieprzeczytanych powiadomień; `js/calendar-panel.js`, `View\Calendar\CalendarMonth` z `CalendarMonths`),
który otwiera z prawej, na wysokość obszaru treści, panel boczny `.ss-side-panel` z sekcjami obok siebie w dwóch kolumnach (na wąskim ekranie jedna pod drugą) —
rozsuwanymi razem, zwijanymi osobno (`<details open>` z chevronem): powiadomienia (`x-admiro::app.notification-tabs`: przełącznik kategorii
`.ss-tabs--slider` — powiadomienia, komunikaty systemowe — toasty bieżącej strony —, skrzynka e-mail i, gdy strefa je daje przez
`Contracts\ZoneNotifications`, ostatnie wpisy dziennika zdarzeń) i kalendarz (miesiąc `.ss-mini-calendar`, dni wolne z kropką,
podgląd wybranego dnia); na dole wiersz `.ss-side-panel__tools` z samym kołem zębatym ustawień (tryby kolorów i rozmiar tekstu są
na stronie „Personalizacja”); koło zębate prowadzi do ustawień (pierwszy skrót
strefy z ikoną `settings`, np. ustawienia globalne; bez niego ustawienia konta). Dzwonka i szybkich ustawień w stopce nie ma); globalna wyszukiwarka `View\Navigation\SearchBox` na środku top baru (formularz GET, skrót „/”; opcjonalnie zakresy
„Szukaj w” — `SearchScope`, checkboksy `in[]` w menu przy polu — i podpowiedzi w trakcie pisania z `suggestUrl`:
fragment HTML z widoku `admiro::search.suggestions` z grupami `SearchResultGroup` i wynikami `SearchResult` z flagami
albo ikoną, lista `role="listbox"` obsługiwana strzałkami, Enter i Esc, `js/global-search.js`); formularze
`data-ss-autosubmit` wysyłają się po zmianie pola, np. przełącznik włącz/wyłącz w wierszu tabeli — także pole powiązane z takim formularzem atrybutem `form`, gdy leży w innym formularzu (`js/autosubmit.js`,
bez skryptu zostaje przycisk `data-ss-autosubmit-fallback`); tło treści powłoki (`--ss-color-canvas`) jest w jasnym
motywie bardzo delikatnie szare, a nawigacja biała; konto z menu pod awatarem (`account.items`, `<details>`, działa bez skryptu; skrypt zamyka je kliknięciem obok
i Esc); nagłówek kontekstowy
`x-admiro::app.context` (też w powłoce widoków design systemu). Menu ma najwyżej `--ss-sidebar-width`, a dłuższe
pozycje, imię i druga linia zawijają się do kolejnych wierszy (bez wielokropka). Każda grupa pozycji to osobna lista
(`.ss-sidebar__section`: nazwa grupy i pozycje w zaokrąglonym bloku z cienką ramką na jaśniejszym tle
`--ss-sidebar-section`, bieżąca pozycja na tle `surface-muted`), grupy dzielą większe odstępy zamiast kresek. Na szerokim ekranie menu przylega
do krawędzi okna (bez marginesów i zaokrągleń, ramka z prawej). Pod nazwą konta ikony: zwijanie menu, przełącznik
kontekstu, ustawienia (ikona suwaków `.ss-sidebar__settings-toggle`, `settings`: `View\Navigation\SettingsMenu`; na
stronach ustawień wypełniona akcentem) i dzwonek powiadomień. Na dole menu przycisk „Wyloguj” (`signOut`, formularz POST
`.ss-sidebar__sign-out`) i subtelne, wyśrodkowane logo simplysmart (35% szerokości menu,
`.ss-sidebar__brand-toggle`), które odsłania pełnoszeroką stopkę strony simplysmart (`x-admiro::brand-footer`,
`.ss-footer`: odnośniki prawne strefy `legalLinks`, cookies, copyright, przełącznik motywu, duże logo): powłoka `.ss-shell`
przesuwa się w górę nad stopką, dłuższa strona najpierw płynnie przewija się na dół, a przewinięcie w górę chowa stopkę;
bez stałego menu (poniżej 64rem) stopka jest na końcu strony. Na stronie ustawień (`settings->active`)
menu pokazuje zamiast pozycji aplikacji „Wróć do aplikacji”, tytuł „Ustawienia” i grupy ustawień (`docs/strefy.md`). Skrypt `public/assets/js/app-shell.js`
osadza `x-admiro::scripts` z nonce CSP; bez skryptu menu zostaje rozwinięte. Dodatkowe arkusze przez prop
`stylesheets` (po `View\CoreAssets::STYLESHEETS`). Szerokości: `--ss-sidebar-width`, `--ss-sidebar-collapsed-width`.

Klasy ogólne do czasu komponentów: `.ss-card`, `.ss-card--muted` i `.ss-card--link` (cała karta jako odnośnik, np. skrót
do sekcji) (§4), `.ss-icon--tile` (ikona w kafelku
`surface-muted`), `.ss-onboarding-wizard` (kreator onboardingu: od 64rem pionowa lista zadań obok karty zadania — karty-odnośniki z numerem
w kółku, który po zrobieniu zmienia się w haczyk, nazwą, opisem (zrobione zamiast opisu „Zadanie N” krojem mono, `__step-number`) i ikoną, połączone linią; bieżące z ramką akcentu —,
karta zadania bez plakietki stanu pod tytułem i z ikoną zadania otwierającą dropdown z informacjami — numer z liczbą zadań, stan, ostatnia aktualizacja (`__info`, `__info-panel`, `__facts`, data `__completed`), w prawym górnym rogu wyszukiwarką zadania (`__search`: po lewej błyskawica `.ss-search__quick` ze wszystkimi szybkimi akcjami zadania — dodawanie i np. import/eksport tłumaczeń —, po prawej wyróżniony okrągły przycisk Enter `.ss-search__send` `__search-submit` zamiast lupy) i stopką: od lewej, bez etykiet, przyciski z ikonami pozostałych zadań w ich kolejności (`__tasks`, `__task-link`; niezrobione wypełnione kolorem akcentu, zrobione `--done` — ikona na białym tle; nazwa i stan w podpowiedzi);
zadania „Języki” i „Organizacje” na wspólnym wzorze `.ss-onboarding-picker` (języki: `.ss-onboarding-languages` — nagłówek, wiersz języka domyślnego z ustawieniami regionalnymi, a nieustawione w przerywanej ramce, potem język na wiersz; wyszukiwanie na żywo `form[data-ss-live-search]`, `js/live-search.js`): panel włączonych pozycji nad wyszukiwarką z podpowiedziami — przy organizacjach z akcją zakładania w menu błyskawicy —, wyniki w panelach z przełącznikami zapisywanymi od razu; zadania słownikowe — kraje, waluty, kalendarz, podatki — w teczce `.ss-folders` (w jasnym motywie tylna warstwa, nieaktywne zakładki i obrys odrobinę ciemniejsze od tła strony, żeby się z nim nie zlewały) jak „Języki”: zakładka-nagłówek, pas z przełącznikiem Aktywne / Niedostępne — tylko kraje i waluty — i układem lista / siatka, arkusz z wierszami albo kafelkami wyłączonych wpisów, stopka z licznikami i datą ostatniej aktualizacji; „Waluty” z drugą zakładką „Kursy walut i synchronizacja” — na pasku z lewej przełączniki Wykres / Dane i okresu 1 dzień / tydzień / miesiąc / rok (`.ss-tabs--slider`, podmiana `#ss-rates-workspace`); w arkuszu wykres `.ss-rate-chart` albo tabela danych (`panel/exchange-rates/table`); pobranie z NBP (od, do) w menu błyskawicy wyszukiwarki zadania; w stopce bez daty aktualizacji; w wierszu waluty trend `.ss-trend` zamiast kolumny synchronizacji; „Kalendarz i święta” z zakładkami „Pobierz święta <rok>” (`.ss-inline-form`) i „Kalendarz” (filtr kraju i roku na pasku `.ss-folder__filter`, tabela `panel/holidays/table` wspólna ze stroną świąt) zamiast przycisków w wierszach; strony konta (profil, bezpieczeństwo, wygląd) w układach bez bocznego menu (Workspace, Zone) z lewą kolumną `x-admiro::account.nav` — pozycje menu konta jako karty listy zadań kreatora, bieżąca z ramką akcentu, na dole wylogowanie; profil, bezpieczeństwo i wygląd konta w podstawowym kontenerze stron konta `x-admiro::account.panel` (karta zadania kreatora `.ss-card .ss-onboarding-wizard__panel`: ikona z dropdownem „Ostatnie zmiany” — slot `info` —, tytuł i w prawym górnym rogu — z `action` — wyszukiwarka strony z błyskawicą szybkich akcji i okrągłym Enter; w stopce od lewej, bez etykiet, ikony pozostałych stron konta i wylogowania jak przyciski zadań w stopce kreatora); w kartach `x-admiro::folder-card editable` „Anuluj”, a na końcu wiersza po prawej „Zapisz”; profil w dwóch kolumnach (`.ss-profile-layout`: kontener i obok niezależny box „Zdarzenia konta”), w kontenerze „Dane konta” jako `x-admiro::folder-card editable` z `edit-button` false, której podglądem (`.ss-profile-preview`) jest wizytówka konta (`.ss-business-card .ss-profile-card`, z etykietą — ikona i napis w kolorze konta, `.ss-profile-card__tag--<kolor>`) i obok pole upuszczania zdjęcia awatara na resztę szerokości i wysokość wizytówki (`.ss-profile-avatar`, `.ss-drop-zone`); „Edytuj” i „Usuń awatar” na pasku teczki nad treścią (slot `toolbar` karty `x-admiro::folder-card`, `.ss-folder__toolbar`) jak przyciski zadania „Waluty”, a po nim formularz z „Zapisz” i „Anuluj”; bezpieczeństwo w teczkach z zakładkami wybieranymi kotwicą sekcji (`.ss-security`, arkusze `.ss-security__sheet`; wyszukiwarka filtruje historię i wybiera jej zakładkę), a objaśnienia w niebieskiej zakładce „Wiki” na końcu (`x-admiro::folder-wiki-tab`, `x-admiro::folder-wiki`) — każde jako osobny wpis słownika (`x-admiro::wiki-tip` w `.ss-wiki__list`: `wiki-zasady-logowania`, `wiki-pin`, `wiki-adres-awaryjny`, `wiki-zaufane-urzadzenie`, `wiki-wyloguj-wszedzie`, `wiki-historia-konta`) i wygląd w teczkach z zakładkami jak bezpieczeństwo (`.ss-appearance`, arkusze `.ss-security__sheet`: „Motyw” — jasny i ciemny —, „Dostępność WCAG” — wysoki kontrast i rozmiar tekstu A / AA / AAA —, szerokość, kolorystyka, krój i „Wiki” z wpisami `wiki-motyw`, `wiki-kontrast-wcag`, `wiki-rozmiar-tekstu`, `wiki-szerokosc-tresci`, `wiki-kolorystyka`, `wiki-kroj-pisma`), „Moje organizacje”, a w prawej kolumnie „Zdarzenia konta” (`.ss-profile-events`) na jednolitym arkuszu bez kropek (`.ss-folder__body--plain`); zakładka „Wiki” teczki w kolorze informacji (`.ss-folder__tab--wiki`, teczka `.ss-folder--wiki`: tło `--ss-color-info-surface`, tekst `--ss-color-info`) z wpisem słownika zadania zamiast alertu pod nagłówkiem (partiale `panel/onboarding/wiki-tab` i `wiki-folder`; w „Profilach i uprawnieniach” i „Organizacjach”); dziennik zdarzeń w teczce `panel/audit/log` na swojej stronie i jako zadanie kreatora: wyszukiwanie szczegółowe (pola `panel/audit/filter-field` z atrybutem `form`, wysyłane od razu po zmianie) na stronie dziennika jako jeden wiersz pod nagłówkami kolumn (`.ss-audit__filter-row`), a w kreatorze — w menu błyskawicy zwykłej wyszukiwarki zadania, pod zakresami dat (rok, miesiąc, tydzień, dzień; `.ss-audit__menu-filters`), na stronie dziennika wyszukiwarka i zakresy (`.ss-audit__periods`) na pasku, „Wyczyść filtry”, w stopce liczba wpisów; zadanie „Waluty” ma też zakładki „Kursy walut” (filtr waluty i okresu na pasku, stronicowanie, usuwanie kursu ręcznego) i „Kurs ręczny”, a „Kalendarz i święta” — „Nowy dzień wolny”; osobnych stron ustawień, słowników, kursów, świąt i stawek VAT nie ma — wszystko jest zadaniem obszaru ustawień (`/settings/{krok}`; w „Stawkach podatkowych” zakończenie stawki w wierszu `.ss-tax-rates__end`, „Nowa stawka” `.ss-inline-form` z szerszym polem `__wide`); te same partiale `panel/dictionaries/tax-rates-table` i `tax-rate-form` są zakładkami zadania „Stawki podatkowe”, a kraj wybrany w pierwszej zakładce (`.ss-onboarding-languages__row--selected`) — tak jak wiersz wpisu domyślnego (`--default`) — ma delikatnie ciemniejsze tło z lekkim gradientem, z przezroczystą ramką — samo tło), `.ss-dictionary-code` (kod wpisu
słownika z flagami krajów), `.ss-onboarding` (strona onboardingu: postęp w zakładce zwisającej z górnej krawędzi strony, z prawej — panel akcji
`.ss-context__actions--progress` z przerywaną ramką bez górnej krawędzi i delikatnym cieniem; ciemny przycisk z ikoną
`goal` (`.ss-onboarding__progress-button`, kolory odwrócone), obok etykieta mono i pod nią pasek `.ss-progress`, natywny
`<progress>` w kolorze akcentu; rozwija listę zadań, na telefonie w panelu wysuwanym z prawej krawędzi okna z nagłówkiem
i przyciskiem zamknięcia `[data-ss-dropdown-close]` — a pod nim, na tle strony bez karty, lista numerowana kart-odnośników wszystkich zadań
z dużym, przygaszonym numerem w tle; zrobione wyszarzone w kolorach hovera `.ss-card--muted`, z haczykiem), `.ss-button:disabled`, oraz warstwy layoutu z §5: `.ss-app`, `.ss-topbar` (z `.ss-search`
i `.ss-avatar`), `.ss-module-nav` (aktywna pozycja przez `aria-current="page"`), `.ss-main`, `.ss-context`,
`.ss-stepper` (`--done`, `--current` z `aria-current="step"`, `--next`; stan także tekstem `.ss-sr-only`; komponent
`x-admiro::stepper` z `steps` i indeksem `current`, teksty `layout.steps.*`), stronicowanie
`x-admiro::pagination` (poprzednia/następna, „Strona X z Y”; przy jednej stronie nic), podpis odręczny
`x-admiro::signature-pad` (płótno, obraz PNG w ukrytym polu, „Wyczyść”; skrypt raz na stronę), plakietka jako przycisk
(`button.ss-badge`, np. odebranie roli),
`.ss-grid` (`--3`, `--wide`), `.ss-stat` (proste liczby; statystyki pulpitu — `x-admiro::stat-card`, wyżej), `.ss-list`, `.ss-table`, `.ss-pairs`, `.ss-form-layout`,
`.ss-form-actions`, `.ss-form-row`, `.ss-fieldset`, `.ss-choices` z `.ss-choice` (wybór jednej opcji jako
pigułki), `.ss-grid--4`, `.ss-card__title--inset`, `.ss-table--grid`, `.ss-table__sub`, `.ss-icon-button`,
`.ss-shell`, `.ss-sidebar`, `.ss-tabs` (zakładki sekcji, bieżąca przez `aria-current`), `.ss-card__footer`,
`.ss-account-menu` oraz przełącznik `x-admiro::switch` (`.ss-switch`: checkbox z `role="switch"`, opis
i podpowiedź powiązana przez `aria-describedby`). Panele stref składają z nich swoje widoki, a widoki z `/design-system/views` są wzorem.

## 8. Build assetów: Vite w każdej paczce, uruchamiany ze szkieletu (docelowo)

Jedno `npm run dev` / `npm run build` w szkielecie buduje assety szkieletu i wszystkich paczek.
Każda paczka (także admiro) ma własny Vite, a szkielet tylko je uruchamia.

- **Paczka:** `package.json` (`"private": true`, `"name": "@simplysmart/<paczka>"`, skrypty
  `build` = `vite build`, `dev` = `vite build --watch`), `vite.config.js` i źródła w
  `resources/css/`, `resources/js/`. Tailwind 4 w podejściu CSS-first: `@theme` mapuje tokeny
  `--ss-*` na klasy (`bg-surface`, `text-muted`, `rounded-card`…), `@source` wskazuje widoki
  paczki. Wynik trafia do `public/build/` paczki z własnym `manifest.json` i nie jest commitowany.
- **Szkielet:** jedna, ogólna zmiana — w `package.json` `"workspaces": ["packages/simplysmart/*"]`
  i skrypty `dev`/`build` wołające orkiestrator. `vite.config.js` szkieletu zostaje stockowy.
  Nowa paczka nie wymaga żadnej zmiany w szkielecie.
- **Orkiestrator** (narzędzia deweloperskie `simplysmart/admiro`, skrypt Node `bin/assets.mjs {dev|build}`): znajduje
  paczki z `package.json`. `build` buduje je kolejno, a na końcu szkielet; błąd jednej paczki
  kończy build kodem ≠ 0. `dev` uruchamia równolegle Vite szkieletu i `dev` każdej paczki —
  samo `npm run dev --workspaces` nie wystarczy, bo npm uruchamia workspace'y po kolei, a tryb
  watch się nie kończy.
- **Zależności:** `vite`, `tailwindcss`, `@tailwindcss/vite` w `devDependencies` paczki;
  workspaces instalują je raz, w `node_modules` szkieletu. Nowe zależności wymagają zgody i
  wpisu w [zaleznosci.md](zaleznosci.md).
- **Serwowanie:** komenda Core `php artisan admiro:assets` tworzy symlink
  `public/vendor/<paczka>` → `public/` paczki w `vendor/simplysmart/<paczka>/` (`--copy` kopiuje,
  gdy hosting nie obsługuje symlinków). `public/vendor/` jest generowane i ignorowane przez git.
- **Widoki:** komponent `x-admiro::assets package="…" :entries="[…]"` opakowuje
  `Vite::useBuildDirectory('vendor/<paczka>/build')->withEntryPoints(…)`; strefy używają go
  zamiast `@vite`. Hashe w nazwach plików z manifestu zastępują `?v=` z pliku `VERSION`.
- **Tryb dev:** paczki przebudowują się przy zmianie (odświeżenie strony), HMR działa tylko dla
  zasobów szkieletu. HMR paczek (osobny port na paczkę) można dodać później.
- **Wdrożenie:** zob. [wdrozenie.md](wdrozenie.md#assety).
- **Do czasu przejścia** nowe style dopisujemy w obecnym statycznym CSS na tych samych tokenach,
  więc migracja zmieni sposób budowania, nie wygląd.

## 9. Zasady dla kodu i promptów AI

Rób:

- karty: tło `surface`, ramka 1px `border`, `rounded-2xl`, bez cienia;
- etykieta szara i mała, wartość ciemna i wyraźna;
- jedna akcja główna w kolorze akcentu na widok;
- tylko tokeny semantyczne i klasy z `@theme`;
- teksty przez `text_*`, liczby, kwoty i daty przez `local_*`.

Nie rób:

- ciężkich cieni, ostrych narożników, gęstych tabel dla pojedynczego rekordu;
- kolorów spoza tokenów i klas `dark:` w widokach;
- kolorowego logo ani innego koloru akcentu niż grafit;
- literałów tekstu w widokach.
