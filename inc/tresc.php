<?php
require_once __DIR__ . '/../inc/widget-zl.php';
require_once __DIR__ . '/aktualnosci.php';

define('CMK_BAZOWY_URL', 'https://cmkasprzaka.pl');

function cmk_tresc() {
    $katalog = __DIR__ . '/../data/';
    $kolekcje = ['specjalizacje', 'lekarze', 'cennik', 'aktualnosci'];

    // Podglad wersji roboczej: ?podglad=1 + wazna sesja panelu pokazuje *.draft.json
    // zamiast opublikowanej tresci. Bez zalogowania parametr jest ignorowany.
    $pokazDrafty = false;
    if (($_GET['podglad'] ?? '') === '1') {
        require_once __DIR__ . '/../panel/auth.php';
        $pokazDrafty = cmk_is_logged_in();
    }

    $tresc = [];
    foreach ($kolekcje as $nazwa) {
        $plikDraft = $katalog . $nazwa . '.draft.json';
        $plikOpublikowany = $katalog . $nazwa . '.json';
        $plik = ($pokazDrafty && file_exists($plikDraft)) ? $plikDraft : $plikOpublikowany;
        $tresc[$nazwa] = file_exists($plik) ? json_decode(file_get_contents($plik), true) : [];
    }
    $tresc['aktualnosci'] = cmk_normalizuj_aktualnosci($tresc['aktualnosci']);
    $tresc['lekarze'] = array_map('cmk_uzupelnij_zdjecie_lekarza', $tresc['lekarze'] ?? []);
    return $tresc;
}

// Zdjecie PNG/JPG z wygenerowanym obok odpowiednikiem .webp (ta sama nazwa) jest podmieniane na WebP -
// kilkanascie razy lzejszy. Dane w panelu moga dalej wskazywac na stary plik.
function cmk_wersja_webp($sciezka) {
    if (!is_string($sciezka) || !preg_match('/\.(png|jpe?g)$/i', $sciezka)) return $sciezka;
    $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $sciezka);
    return is_file(__DIR__ . '/../' . $webp) ? $webp : $sciezka;
}

// Lekarz bez wgranego zdjecia (zdjecie: null w danych) dostaje domyslny placeholder
// dobrany po polu "plec" - zeby karty na /specjalisci.php nigdy nie byly puste.
function cmk_uzupelnij_zdjecie_lekarza($lekarz) {
    if (empty($lekarz['zdjecie'])) {
        $lekarz['zdjecie'] = ($lekarz['plec'] ?? '') === 'M'
            ? 'uploads/doctor-placeholder-male.png'
            : 'uploads/doctor-placeholder-female.png';
    }
    $lekarz['zdjecie'] = cmk_wersja_webp($lekarz['zdjecie']);
    $zl = cmk_konfiguracja_zl($lekarz);
    $lekarz['kalendarzZl'] = $zl['widget'] ?? null;
    $lekarz['terminyCmk'] = !empty($zl['adres']);
    $lekarz['uslugiZl'] = $zl['uslugi'] ?? [];
    unset($lekarz['autoZl'], $lekarz['profilZl']);
    unset($lekarz['widgetCmk'], $lekarz['widgetHtml']);
    return $lekarz;
}
