<?php
// Mapa strony dla wyszukiwarek, budowana z tych samych danych co strony (data/*.json).
// Nowy wpis w aktualnosciach trafia tu automatycznie; wygasle promocje znikaja razem z nim.
// Adres zgloszony w robots.txt i w Google Search Console: https://cmkasprzaka.pl/sitemap.php
require_once __DIR__ . '/inc/seo.php';

// Podglad wersji roboczych z panelu nie moze trafic do mapy.
unset($_GET['podglad']);
$TRESC = cmk_tresc();

$dane = __DIR__ . '/data/';
$zmiana = static function (string ...$pliki): string {
    $czasy = array_map(fn($p) => is_file($p) ? filemtime($p) : 0, $pliki);
    return date('Y-m-d', max($czasy) ?: time());
};

$adresy = [
    ['', $zmiana(__DIR__ . '/index.php', $dane . 'specjalizacje.json', $dane . 'lekarze.json', $dane . 'aktualnosci.json')],
    ['specjalisci.php', $zmiana(__DIR__ . '/specjalisci.php', $dane . 'lekarze.json', $dane . 'specjalizacje.json')],
    ['cennik.php', $zmiana(__DIR__ . '/cennik.php', $dane . 'cennik.json')],
    ['aktualnosci.php', $zmiana(__DIR__ . '/aktualnosci.php', $dane . 'aktualnosci.json')],
];
foreach ($TRESC['aktualnosci'] as $a) {
    $adresy[] = [$a['href'], $a['data'] ?: $zmiana($dane . 'aktualnosci.json')];
}
$adresy[] = ['polityka-prywatnosci.php', $zmiana(__DIR__ . '/polityka-prywatnosci.php')];

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($adresy as [$sciezka, $data]) {
    echo '  <url><loc>', htmlspecialchars(cmk_url($sciezka), ENT_XML1), '</loc><lastmod>', $data, '</lastmod></url>', "\n";
}
echo '</urlset>', "\n";
