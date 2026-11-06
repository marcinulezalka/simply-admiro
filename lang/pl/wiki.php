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
 * Słownik pojęć (Wiki\Wiki, x-admiro::wiki-tip): <klucz>.term — słowo kluczowe, .definition — definicja w ujęciu
 * systemu, .example — przykład (opcjonalny). Paczka albo aplikacja może podać własne ujęcie pojęcia nadpisaniem.
 */
return [
    'label' => 'Wiki',
    'example' => 'Przykład',
    'usage' => 'Jak korzystać',
    'title' => 'Wiki — słownik pojęć',
    'lead' => 'Pojęcia systemu w jednym miejscu: definicje, przykłady i odpowiedzi na częste pytania. Każdy wpis ma znacznik wiki-…, do którego można linkować.',
    'search_label' => 'Szukaj w słowniku',
    'search_placeholder' => 'Pojęcie, definicja albo pytanie',
    'qa' => 'Wpis z pytaniem i odpowiedzią',
    'none' => 'Brak pojęć pasujących do „:term”.',
    'organizacja' => [
        'term' => 'Organizacja',
        'definition' => 'Firma albo jej jednostka, w której pracują konta stref. Organizacja ma swoje dane, członków i role, a organizacje układają się w drzewo: firma → oddziały → departamenty. Wyłączona organizacja zostaje w systemie z danymi, tylko jej członkowie nie mogą w niej pracować.',
        'example' => 'Grupa Medyczna Nowak (firma) → Oddział Północ (jednostka z własnymi danymi) → Poradnia kardiologiczna (departament oddziału).',
    ],
    'organizacja-operatora' => [
        'term' => 'Organizacja operatora',
        'question' => 'Czy organizację operatora można wyłączyć albo przenieść?',
        'definition' => 'Organizacja, która obsługuje aplikację. Zawsze aktywna i na najwyższym poziomie drzewa; w niej pracują administratorzy i strefy bez organizacji klientów.',
        'example' => 'Firma wdrażająca system dla swoich klientów — jej konta administratorów nie należą do żadnej organizacji klienta.',
    ],
    'departament' => [
        'term' => 'Departament',
        'question' => 'Czym departament różni się od oddziału?',
        'definition' => 'Dział jednostki: osobny kontekst pracy z własnymi członkami i rolami, ale bez własnych danych — dane należą do jednostki. Leży zawsze bezpośrednio pod jednostką i nie ma pod sobą organizacji.',
        'example' => 'Poradnia kardiologiczna w Oddziale Północ: lekarz poradni pracuje w jej kontekście, a pacjenci są pacjentami oddziału.',
    ],
    'strefa' => [
        'term' => 'Strefa',
        'question' => 'Czy jedna osoba może pracować w kilku strefach?',
        'definition' => 'Oddzielona część aplikacji z własnymi kontami, logowaniem, sesją i uprawnieniami. Jedna organizacja może mieć członków z kilku stref, ale strefy nie dzielą kont.',
        'example' => 'Strefa administratorów i strefa personelu: ta sama osoba ma dwa niezależne konta i loguje się do każdej osobno.',
    ],
    'wlasciciel' => [
        'term' => 'Właściciel',
        'definition' => 'Konto strefy z rolą właściciela w organizacji: zarządza nią w swojej strefie i dodaje kolejnych członków z rolami. Zakłada go administrator.',
        'example' => 'Administrator zakłada właściciela dla Oddziału Północ, a właściciel dodaje lekarzy i rejestrację.',
    ],
    'zasady-logowania' => [
        'term' => 'Zasady logowania',
        'question' => 'Kiedy przy logowaniu potrzebny jest kod z e-maila?',
        'definition' => 'Logujesz się adresem e-mail konta, PIN-em i kodem jednorazowym wysłanym na ten adres. Strefa decyduje, czy kod jest potrzebny przy każdym logowaniu, czy tylko na nowym urządzeniu — wtedy na zaufanym urządzeniu wystarczy PIN.',
        'example' => 'Pierwsze logowanie na nowym laptopie: adres, kod z e-maila i PIN. Kolejne na tym samym laptopie: sam PIN.',
    ],
    'pin' => [
        'term' => 'PIN',
        'definition' => 'Tajny numer Twojego konta, którym potwierdzasz logowanie i odblokowujesz ekran. Ustalasz go samodzielnie; długość PIN-u wyznacza strefa i podaje ją stopka zakładki „Zmień PIN”.',
        'usage' => 'Bezpieczeństwo → „Zmień PIN”: wyślij kod na swój adres e-mail, wpisz obecny PIN, kod z e-maila i dwa razy nowy PIN, a potem zapisz.',
    ],
    'adres-awaryjny' => [
        'term' => 'Adres awaryjny',
        'question' => 'Co zrobić, gdy zapomnę PIN-u?',
        'definition' => 'Zapasowy adres e-mail, na który przyjdzie kod pozwalający usunąć zapomniany PIN bez pomocy administratora. Do logowania nadal potrzebny jest adres konta; adres awaryjny musi być inny.',
        'usage' => 'Bezpieczeństwo → „Adres awaryjny”: wpisz adres i wyślij kod, potem wpisz kod z tej skrzynki i potwierdź. Adres można zmienić albo usunąć.',
    ],
    'zaufane-urzadzenie' => [
        'term' => 'Zaufane urządzenie',
        'definition' => 'Przeglądarka, w której logowanie potwierdził kod z e-maila i którą strefa zapamiętała. Na zaufanym urządzeniu logujesz się samym PIN-em, aż do daty ważności.',
        'usage' => 'Bezpieczeństwo → „Zaufane urządzenia”: odwołaj urządzenie, którego już nie używasz, albo wszystkie naraz. Bieżące urządzenie ma znacznik „to urządzenie”.',
    ],
    'wyloguj-wszedzie' => [
        'term' => 'Wylogowanie ze wszystkich urządzeń',
        'question' => 'Co zrobić, gdy ktoś mógł poznać mój PIN albo zalogować się na moje konto?',
        'definition' => 'Kończy wszystkie sesje tego konta, także bieżącą, i odwołuje zaufane urządzenia. Przy następnym logowaniu potrzebny będzie kod z e-maila.',
        'usage' => 'Najpierw zmień PIN, potem Bezpieczeństwo → „Wyloguj ze wszystkich urządzeń”.',
    ],
    'historia-konta' => [
        'term' => 'Historia konta',
        'definition' => 'Ostatnie zdarzenia Twojego konta: logowania i wylogowania, odrzucone PIN-y i blokady, zmiany PIN-u i adresu awaryjnego, zaufane urządzenia. Bez adresów IP i bez zdarzeń innych kont.',
        'usage' => 'Bezpieczeństwo → „Ostatnie zdarzenia konta” albo wyszukiwarka w nagłówku strony. Jeśli czegoś nie rozpoznajesz, zmień PIN i wyloguj się ze wszystkich urządzeń.',
    ],
    'motyw' => [
        'term' => 'Motyw',
        'definition' => 'Jasny albo ciemny wygląd całej aplikacji. Ciemny motyw męczy oczy mniej przy słabym świetle; bez wyboru działa motyw ustawiony w systemie.',
        'usage' => 'Personalizacja → „Motyw”: wybierz „Jasny” albo „Ciemny”. Wysoki kontrast jest w zakładce „Dostępność WCAG”.',
    ],
    'kontrast-wcag' => [
        'term' => 'Wysoki kontrast WCAG',
        'question' => 'Tekst jest dla mnie za mało wyraźny — co mogę zmienić?',
        'definition' => 'Motywy o kontraście co najmniej 7:1 (poziom AAA wytycznych WCAG 2.2): czarny tekst na białym tle albo żółty na czarnym. Zastępują motyw jasny lub ciemny.',
        'usage' => 'Personalizacja → „Dostępność WCAG” → „Wysoki kontrast”. Powrót do zwykłego wyglądu: zakładka „Motyw”.',
    ],
    'rozmiar-tekstu' => [
        'term' => 'Rozmiar tekstu',
        'definition' => 'Powiększenie całej strony razem z układem — A normalny, AA duży, AAA największy — tak że nic na siebie nie nachodzi (WCAG 1.4.4).',
        'usage' => 'Personalizacja → „Dostępność WCAG” → „Rozmiar tekstu”: wybierz A, AA albo AAA. Ten sam wybór jest w kafelku „Dostępność” w panelu bocznym.',
    ],
    'szerokosc-tresci' => [
        'term' => 'Szerokość treści',
        'definition' => 'Treść strony na całą szerokość okna albo w wyśrodkowanej kolumnie, wygodniejszej do czytania na szerokim ekranie.',
    ],
    'kolorystyka' => [
        'term' => 'Kolorystyka',
        'definition' => 'Kolor akcentu aplikacji: przycisków, odnośników i zaznaczeń. Kolorystyki do wyboru ustala strefa.',
    ],
    'kroj-pisma' => [
        'term' => 'Krój pisma',
        'definition' => 'Czcionki nagłówków i tekstu. Obok kroju bazowego strefy można wybrać jeden z krojów, które strefa udostępnia.',
    ],
];
