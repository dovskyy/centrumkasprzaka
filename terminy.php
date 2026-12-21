<?php
// Nie osadzamy oryginalnego HTML. Link „kolejne dni” otwiera profil ze wszystkimi adresami.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__ . '/inc/widget-zl.php';
$id = $_GET['id'] ?? '';
$adres = null;
$plik = __DIR__ . '/data/lekarze.json';
if (isset($_GET['testZl']) || isset($_GET['podglad'])) {
    require_once __DIR__ . '/panel/auth.php';
    if (cmk_is_logged_in()) {
        if (isset($_GET['testZl'])) {
            $adres = $_SESSION['zl'][(string) $_GET['testZl']]['wynik']['adres'] ?? null;
        } elseif (is_file(__DIR__ . '/data/lekarze.draft.json')) {
            $plik = __DIR__ . '/data/lekarze.draft.json';
        }
    }
    session_write_close();
}
if (!isset($_GET['testZl']) && is_string($id) && $id !== '') {
    foreach (json_decode(file_get_contents($plik), true) ?? [] as $l) {
        if (($l['id'] ?? null) === $id) {
            $adres = cmk_konfiguracja_zl($l)['adres'] ?? null;
            break;
        }
    }
}
if (!$adres || !function_exists('curl_init')) exit('[]');
[$profil, $lekarz, $adres] = $adres;
$domena = 'https://www.znanylekarz.pl';
$url = "$domena/ajax/marketing/doctor/widget/calendar_for_website/$profil/$adres?id=cmk&fullwidth=true";
$curl = curl_init($url);
curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 3,
    CURLOPT_TIMEOUT => 6,
    CURLOPT_FAILONERROR => true,
]);
$html = curl_exec($curl);
if (!$html || curl_getinfo($curl, CURLINFO_RESPONSE_CODE) !== 200) {
    http_response_code(502);
    exit('[]');
}

$sciezka = "$domena/booking/wybierz-wizyte/$lekarz/$adres/";
$wzorzec = '~\bdata-href="' . preg_quote($sciezka, '~')
    . '(\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d[+]0[12]:00)(?:\?[^"]*)?"~';
preg_match_all($wzorzec, $html, $wyniki);
$terminy = [];
foreach (array_unique($wyniki[1]) as $czas) {
    $data = DateTimeImmutable::createFromFormat(DateTimeInterface::ATOM, $czas);
    if ($data && $data->format(DateTimeInterface::ATOM) === $czas && $data->getTimestamp() > time()) {
        $terminy[] = ['czas' => $czas, 'url' => $sciezka . $czas];
    }
}
// Podgląd czasem zwraca każdą minutę okna. Odstępy dla podstawowych
// konsultacji sprawdzone w kalendarzu placówki. Nie generujemy nowych godzin.
$odstep = [
    'magdalena-kurzatkowska' => 30,
][$profil] ?? null;
if ($odstep) {
    usort($terminy, fn($a, $b) => strtotime($a['czas']) <=> strtotime($b['czas']));
    $poprzedni = null;
    $poczatek = null;
    foreach ($terminy as $i => $termin) {
        $czas = strtotime($termin['czas']);
        if ($czas - $poprzedni !== 60) {
            $poczatek = $czas;
        }
        if (($czas - $poczatek) % ($odstep * 60) !== 0) {
            unset($terminy[$i]);
        }
        $poprzedni = $czas;
    }
}
echo json_encode(array_values($terminy));
