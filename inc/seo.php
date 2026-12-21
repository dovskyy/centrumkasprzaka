<?php
// SEO wspolne dla wszystkich podstron: meta w prawdziwym <head>, dane strukturalne (JSON-LD)
// i tresc dla robotow bez JavaScriptu.
//
// Dlaczego tak: strony renderuja sie po stronie klienta (x-dc). Google wykonuje JS, ale z opoznieniem,
// a roboty AI (GPTBot, ClaudeBot, PerplexityBot) i scrapery podgladow linkow czytaja tylko surowy HTML.
// Dlatego meta i JSON-LD ida do <head> z PHP, a listy budowane w JS (lekarze, specjalizacje, cennik,
// opinie, aktualnosci) dostaja odpowiednik w <noscript>, wygenerowany z tych samych danych.
// Przegladarka z JS ignoruje <noscript>, wiec wyglad strony sie nie zmienia.

require_once __DIR__ . '/tresc.php';
require_once __DIR__ . '/uklad.php';

const CMK_NAZWA = 'Centrum Medyczne Kasprzaka';
const CMK_OG_OBRAZEK = 'uploads/CMK-interior.jpg';
const CMK_ZL_PLACOWKA = 'https://www.znanylekarz.pl/placowki/centrum-medyczne-kasprzaka';
const CMK_MAPA = 'https://www.google.com/maps/search/?api=1&query=Centrum%20Medyczne%20Kasprzaka%2C%20Marcina%20Kasprzaka%2031%2C%20Warszawa';

function cmk_h($tekst): string {
    return htmlspecialchars((string) $tekst, ENT_QUOTES, 'UTF-8');
}

function cmk_url(string $sciezka = ''): string {
    return CMK_BAZOWY_URL . '/' . ltrim($sciezka, '/');
}

// Indeksujemy tylko wersje produkcyjna: domena z CMK_BAZOWY_URL i strona w glownym katalogu.
// Staging (np. cmkasprzaka.pl/centrumkasprzaka-nowa/ - ta sama domena, ale podkatalog), localhost
// i inne adresy dostaja noindex, zeby Google nie zaindeksowal kopii strony jako duplikatu.
// Po przeniesieniu strony do glownego katalogu domeny indeksowanie wlacza sie samo.
function cmk_seo_produkcja(): bool {
    $host = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    $domena = parse_url(CMK_BAZOWY_URL, PHP_URL_HOST);
    $katalog = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return ($host === $domena || $host === 'www.' . $domena) && $katalog === '';
}

// $s: tytul, opis, sciezka (kanoniczna, wzgledem domeny), typ (og:type), obrazek, schema (lista wezlow JSON-LD).
function cmk_seo_head(array $s): void {
    $url = cmk_url($s['sciezka'] ?? '');
    $obrazek = cmk_url($s['obrazek'] ?? CMK_OG_OBRAZEK);
    $robots = cmk_seo_produkcja() && empty($s['noindex'])
        ? 'index, follow, max-image-preview:large, max-snippet:-1'
        : 'noindex, nofollow';
?>
<title><?= cmk_h($s['tytul']) ?></title>
<meta name="description" content="<?= cmk_h($s['opis']) ?>">
<meta name="robots" content="<?= $robots ?>">
<link rel="canonical" href="<?= cmk_h($url) ?>">
<meta property="og:locale" content="pl_PL">
<meta property="og:site_name" content="<?= CMK_NAZWA ?>">
<meta property="og:type" content="<?= cmk_h($s['typ'] ?? 'website') ?>">
<meta property="og:title" content="<?= cmk_h($s['tytul']) ?>">
<meta property="og:description" content="<?= cmk_h($s['opis']) ?>">
<meta property="og:url" content="<?= cmk_h($url) ?>">
<meta property="og:image" content="<?= cmk_h($obrazek) ?>">
<meta name="twitter:card" content="summary_large_image">
<?php
    $graf = array_merge([cmk_schema_witryna()], $s['schema'] ?? []);
    echo '<script type="application/ld+json">'
        . json_encode(['@context' => 'https://schema.org', '@graph' => $graf], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)
        . '</script>' . PHP_EOL;
}

// ---------- JSON-LD ----------

function cmk_schema_witryna(): array {
    return [
        '@type' => 'WebSite',
        '@id' => cmk_url('#witryna'),
        'url' => cmk_url(),
        'name' => CMK_NAZWA,
        'inLanguage' => 'pl-PL',
        'publisher' => ['@id' => cmk_url('#klinika')],
    ];
}

// Specjalizacje z panelu -> wartosci schema.org/MedicalSpecialty. Nieznane id sa pomijane
// (nazwa i tak trafia do knowsAbout).
const CMK_SPECJALNOSCI_SCHEMA = [
    'ginekologia' => 'Gynecologic',
    'ortopedia' => 'Musculoskeletal',
    'pediatria' => 'Pediatric',
    'neonatologia' => 'Pediatric',
    'usg' => 'Radiography',
    'kardiologia' => 'Cardiovascular',
    'flebologia' => 'Cardiovascular',
    'chirurgia-naczyniowa' => 'Surgical',
    'dermatologia' => 'Dermatology',
    'endokrynologia' => 'Endocrine',
    'onkologia' => 'Oncologic',
    'rehabilitacja' => 'Physiotherapy',
    'neurologopedia' => 'SpeechPathology',
];

// $opcje: lekarze (bool) - dolacza zespol jako employee; cennik (bool) - dolacza hasOfferCatalog.
function cmk_schema_klinika(array $TRESC, array $opcje = []): array {
    $specjalnosci = [];
    foreach ($TRESC['specjalizacje'] ?? [] as $s) {
        if (isset(CMK_SPECJALNOSCI_SCHEMA[$s['id']])) $specjalnosci[CMK_SPECJALNOSCI_SCHEMA[$s['id']]] = true;
    }
    $klinika = [
        '@type' => 'MedicalClinic',
        '@id' => cmk_url('#klinika'),
        'name' => CMK_NAZWA,
        'alternateName' => 'CM Kasprzaka',
        'legalName' => 'Centrum Medyczne Kasprzaka Sp. z o.o.',
        'taxID' => '5272935293',
        'identifier' => ['@type' => 'PropertyValue', 'propertyID' => 'REGON', 'value' => '387123910'],
        'url' => cmk_url(),
        'logo' => cmk_url('uploads/favicon-192x192.png'),
        'image' => [cmk_url('uploads/cmk_exterior.webp'), cmk_url(CMK_OG_OBRAZEK)],
        'description' => 'Prywatne centrum medyczne na warszawskiej Woli: konsultacje lekarzy specjalistów dla dzieci i dorosłych oraz diagnostyka USG bez skierowania.',
        'telephone' => '+48727500085',
        'email' => CMK_EMAIL,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'ul. Marcina Kasprzaka 31 lok. U7',
            'postalCode' => '01-211',
            'addressLocality' => 'Warszawa',
            'addressRegion' => 'mazowieckie',
            'addressCountry' => 'PL',
        ],
        'areaServed' => ['@type' => 'City', 'name' => 'Warszawa'],
        'hasMap' => CMK_MAPA,
        // Te same godziny co CMK_GODZINY_PT / CMK_GODZINY_SOB i GODZINY w index.php.
        'openingHoursSpecification' => [
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '08:00', 'closes' => '19:00'],
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Saturday', 'opens' => '08:00', 'closes' => '13:00'],
        ],
        'medicalSpecialty' => array_keys($specjalnosci),
        'knowsAbout' => array_values(array_map(fn($s) => $s['nazwa'], $TRESC['specjalizacje'] ?? [])),
        'isAcceptingNewPatients' => true,
        'currenciesAccepted' => 'PLN',
        'sameAs' => [CMK_ZL_PLACOWKA],
    ];
    if (!empty($opcje['lekarze'])) {
        $klinika['employee'] = array_map('cmk_schema_lekarz', $TRESC['lekarze'] ?? []);
    }
    if (!empty($opcje['cennik'])) {
        $klinika['hasOfferCatalog'] = cmk_schema_cennik($TRESC['cennik'] ?? []);
    }
    return $klinika;
}

// Linki do profili ZnanyLekarz - cmk_tresc() je usuwa z danych dla JS, wiec czytamy je osobno.
function cmk_profile_zl(): array {
    static $profile = null;
    if ($profile === null) {
        $profile = [];
        $plik = __DIR__ . '/../data/lekarze.json';
        foreach ((is_file($plik) ? json_decode(file_get_contents($plik), true) : []) ?: [] as $l) {
            if (!empty($l['id']) && !empty($l['profilZl'])) $profile[$l['id']] = $l['profilZl'];
        }
    }
    return $profile;
}

function cmk_czy_placeholder(string $zdjecie): bool {
    return strpos($zdjecie, 'doctor-placeholder') !== false;
}

function cmk_schema_lekarz(array $l): array {
    $osoba = ['@type' => 'Person', 'name' => $l['imie']];
    if (!empty($l['tytul'])) $osoba['honorificPrefix'] = $l['tytul'];
    if (!empty($l['podtytul'])) $osoba['jobTitle'] = $l['podtytul'];
    if (!empty($l['zakres'])) $osoba['description'] = $l['zakres'];
    if (!empty($l['zdjecie']) && !cmk_czy_placeholder($l['zdjecie'])) $osoba['image'] = cmk_url($l['zdjecie']);
    $profil = cmk_profile_zl()[$l['id'] ?? ''] ?? null;
    if ($profil) $osoba['sameAs'] = [$profil];
    $osoba['worksFor'] = ['@id' => cmk_url('#klinika')];
    return $osoba;
}

// "180 zł" -> 180; "od 200 zł" -> minPrice; cokolwiek innego -> oferta bez ceny.
function cmk_schema_oferta(array $p): array {
    $oferta = [
        '@type' => 'Offer',
        'itemOffered' => array_filter(['@type' => 'Service', 'name' => $p['nazwa'] ?? '', 'description' => $p['opis'] ?? null]),
    ];
    $cena = trim((string) ($p['cena'] ?? ''));
    if (preg_match('/^(od\s+)?(\d[\d\s]*(?:[.,]\d{1,2})?)\s*(zł|pln)?$/iu', $cena, $m)) {
        $kwota = (float) str_replace([' ', ','], ['', '.'], $m[2]);
        if ($m[1] !== '') {
            $oferta['priceSpecification'] = ['@type' => 'PriceSpecification', 'minPrice' => $kwota, 'priceCurrency' => 'PLN'];
        } else {
            $oferta['price'] = $kwota;
            $oferta['priceCurrency'] = 'PLN';
        }
    }
    return $oferta;
}

function cmk_schema_cennik(array $cennik): array {
    return [
        '@type' => 'OfferCatalog',
        'name' => 'Cennik',
        'url' => cmk_url('cennik.php'),
        'itemListElement' => array_map(fn($kat) => [
            '@type' => 'OfferCatalog',
            'name' => $kat['kategoria'] ?? '',
            'itemListElement' => array_map('cmk_schema_oferta', $kat['pozycje'] ?? []),
        ], $cennik),
    ];
}

// $pozycje: [[nazwa, sciezka], ...] bez strony glownej (dodawana automatycznie).
function cmk_schema_okruszki(array $pozycje): array {
    $lista = [['Strona główna', '']];
    foreach ($pozycje as $p) $lista[] = $p;
    $elementy = [];
    foreach ($lista as $i => [$nazwa, $sciezka]) {
        $elementy[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $nazwa, 'item' => cmk_url($sciezka)];
    }
    return ['@type' => 'BreadcrumbList', 'itemListElement' => $elementy];
}

function cmk_schema_wpis(array $a): array {
    $wpis = [
        '@type' => 'BlogPosting',
        'headline' => $a['tytul'],
        'description' => $a['zajawka'] ?? '',
        'url' => cmk_url($a['href']),
        'mainEntityOfPage' => cmk_url($a['href']),
        'inLanguage' => 'pl-PL',
        'author' => ['@id' => cmk_url('#klinika')],
        'publisher' => ['@id' => cmk_url('#klinika')],
        'image' => cmk_url($a['okladka'] ?? CMK_OG_OBRAZEK),
    ];
    if (!empty($a['data'])) $wpis['datePublished'] = $a['data'];
    return $wpis;
}

// ---------- Tresc dla robotow bez JS (<noscript>) ----------

function cmk_ns_specjalizacje(array $specjalizacje): void {
    echo '<noscript><ul>';
    foreach ($specjalizacje as $s) {
        echo '<li><a href="specjalisci.php?spec=' . rawurlencode($s['id']) . '">' . cmk_h($s['nazwa']) . '</a>'
            . (!empty($s['opis']) ? ' — ' . cmk_h($s['opis']) : '') . '</li>';
    }
    echo '</ul></noscript>' . PHP_EOL;
}

function cmk_ns_lekarze(array $lekarze, array $specjalizacje = []): void {
    $nazwySpec = array_column($specjalizacje, 'nazwa', 'id');
    echo '<noscript><ul>';
    foreach ($lekarze as $l) {
        $imie = trim(($l['tytul'] ?? '') . ' ' . $l['imie']);
        echo '<li><article>';
        if (!empty($l['zdjecie']) && !cmk_czy_placeholder($l['zdjecie'])) {
            echo '<img src="' . cmk_h($l['zdjecie']) . '" alt="' . cmk_h($imie . ' — ' . ($l['podtytul'] ?? '')) . '">';
        }
        echo '<h3>' . cmk_h($imie) . '</h3>';
        if (!empty($l['podtytul'])) echo '<p>' . cmk_h($l['podtytul']) . '</p>';
        if (!empty($l['zakres'])) echo '<p>Zakres: ' . cmk_h($l['zakres']) . '</p>';
        if (!empty($l['pacjenci'])) echo '<p>Pacjenci: ' . cmk_h($l['pacjenci']) . '</p>';
        $spec = array_filter(array_map(fn($id) => $nazwySpec[$id] ?? null, $l['specjalizacje'] ?? []));
        if ($spec) echo '<p>Specjalizacje: ' . cmk_h(implode(', ', $spec)) . '</p>';
        echo '</article></li>';
    }
    echo '</ul></noscript>' . PHP_EOL;
}

function cmk_opinie(): array {
    $plik = __DIR__ . '/opinie.json';
    return is_file($plik) ? (json_decode(file_get_contents($plik), true) ?: []) : [];
}

function cmk_ns_opinie(array $opinie): void {
    echo '<noscript>';
    foreach ($opinie as $o) {
        echo '<figure><blockquote>' . cmk_h($o['tekst']) . '</blockquote><figcaption>'
            . cmk_h($o['autor']) . ' · wizyta zweryfikowana · ' . cmk_h($o['usluga'] ?? '')
            . (!empty($o['data']) ? ' · <time datetime="' . cmk_h($o['data']) . '">' . cmk_h($o['data']) . '</time>' : '')
            . (!empty($o['specjalista']) ? ' · ' . cmk_h($o['specjalista']) : '')
            . '</figcaption></figure>';
    }
    echo '</noscript>' . PHP_EOL;
}

function cmk_ns_aktualnosci(array $aktualnosci): void {
    echo '<noscript><ul>';
    foreach ($aktualnosci as $a) {
        echo '<li><article><h3><a href="' . cmk_h($a['href']) . '">' . cmk_h($a['tytul']) . '</a></h3>'
            . '<p>' . cmk_h($a['typEtykieta']) . (!empty($a['terminOpis']) ? ' · ' . cmk_h($a['terminOpis']) : '') . '</p>'
            . (!empty($a['zajawka']) ? '<p>' . cmk_h($a['zajawka']) . '</p>' : '')
            . '</article></li>';
    }
    echo '</ul></noscript>' . PHP_EOL;
}

// trescHtml jest juz bezpiecznym HTML-em z cmk_tresc_html().
function cmk_ns_wpis(array $a): void {
    echo '<noscript><article>'
        . '<p>' . cmk_h($a['typEtykieta']) . (!empty($a['terminOpis']) ? ' · ' . cmk_h($a['terminOpis']) : '')
        . (!empty($a['dataDoOpis']) ? ' · Ważne do ' . cmk_h($a['dataDoOpis']) : '') . '</p>';
    foreach ($a['zdjecia'] ?? [] as $z) echo '<img src="' . cmk_h($z) . '" alt="' . cmk_h($a['tytul']) . '">';
    echo $a['trescHtml'] ?? '';
    if (!empty($a['ctaUrl'])) echo '<p><a href="' . cmk_h($a['ctaUrl']) . '">' . cmk_h($a['ctaEtykieta'] ?: 'Więcej') . '</a></p>';
    echo '</article></noscript>' . PHP_EOL;
}

function cmk_ns_cennik(array $cennik): void {
    echo '<noscript>';
    foreach ($cennik as $kat) {
        echo '<h3>' . cmk_h($kat['kategoria']) . '</h3><table><thead><tr><th>Usługa</th><th>Czas</th><th>Cena</th></tr></thead><tbody>';
        foreach ($kat['pozycje'] ?? [] as $p) {
            echo '<tr><td>' . cmk_h($p['nazwa']) . (!empty($p['opis']) ? ' (' . cmk_h($p['opis']) . ')' : '') . '</td>'
                . '<td>' . cmk_h($p['czas'] ?? '') . '</td><td>' . cmk_h($p['cena'] ?? '') . '</td></tr>';
        }
        echo '</tbody></table>';
    }
    echo '</noscript>' . PHP_EOL;
}
