<?php
function cmk_konfiguracja_zl(array $lekarz): array {
    if (isset($lekarz['autoZl'])) return $lekarz['autoZl'];
    if (!empty($lekarz['bezMapyZl'])) return [];
    $mapa = require __DIR__ . '/adresy-zl.php';
    return ['adres' => $mapa[$lekarz['id'] ?? ''] ?? null];
}

function cmk_profil_zl(string $url): array {
    if (!preg_match('~^https://(?:www\.)?znanylekarz\.pl/(?:profil/)?([a-z0-9-]{2,120})(?:/[a-z0-9/-]*)?(?:[?#].*)?$~iD', $url, $m)) {
        throw new RuntimeException('Wklej link do profilu lekarza z www.znanylekarz.pl.');
    }
    $slug = strtolower($m[1]);
    $curl = curl_init('https://www.znanylekarz.pl/profil/' . $slug);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
        CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_ENCODING => '',
    ]);
    $html = curl_exec($curl);
    if (!$html || curl_getinfo($curl, CURLINFO_RESPONSE_CODE) !== 200) {
        throw new RuntimeException('Nie udało się pobrać profilu. Sprawdź link i spróbuj ponownie.');
    }
    return cmk_odczytaj_profil_zl($html, $slug);
}

function cmk_odczytaj_profil_zl(string $html, string $slug): array {
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    $widget = $xpath->query('//booking-widget[@entity-type="doctor"]')->item(0);
    $id = $widget ? (int) $widget->getAttribute('entity-id') : 0;
    $adresy = json_decode($widget ? $widget->getAttribute(':addresses-extra-data') : '', true);
    $nazwa = trim(preg_replace('/\s+/u', ' ', $xpath->evaluate('string(//h1//*[@data-id="profile-fullname-wrapper"])')));
    if (!$id || !$nazwa || !is_array($adresy) || !$adresy) {
        throw new RuntimeException('Nie udało się potwierdzić danych lekarza i jego adresów.');
    }
    $wynik = ['nazwa' => $nazwa, 'placowki' => [], 'profil' => $slug];
    foreach ($adresy as $a) {
        $ulica = trim($a['street'] ?? '');
        $nazwaAdresu = trim($a['name'] ?? '');
        $cmk = $nazwaAdresu === 'Centrum Medyczne Kasprzaka' && $ulica === 'Marcina Kasprzaka 31 lokal. U7'
            && ($a['city'] ?? '') === 'Warszawa' && !empty($a['id']);
        $wynik['placowki'][] = ['opis' => trim("$nazwaAdresu $ulica") ?: 'Inny adres', 'cmk' => $cmk];
        if ($cmk) $wynik['adres'] = [$slug, $id, (int) $a['id']];
    }
    if (isset($wynik['adres']) && count($adresy) === 1) {
        $wynik['widget'] = ['doctor' => $slug, 'type' => 'big_with_calendar', 'opinion' => 'false', 'hide-branding' => 'true'];
    } elseif (isset($wynik['adres'])) {
        $adres = $wynik['adres'][2];
        // Ten sam rodzaj wizyty może mieć różne identyfikatory w różnych gabinetach.
        $uslugi = [];
        foreach ($xpath->query("//button[@data-doctor-id='$id' and @data-address-id='$adres' and @data-address-service-id]") as $btn) {
            $kod = $btn->getAttribute('data-address-service-id');
            $opis = $xpath->evaluate('normalize-space(.//span[@class="sr-only"])', $btn);
            $opis = ltrim($opis, ', ');
            if (ctype_digit($kod) && $opis !== '') $uslugi[$kod] = $opis;
        }
        $wynik['uslugi'] = $uslugi;
    }
    return $wynik;
}
