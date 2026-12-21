<?php
// Polityka prywatnosci przeniesiona ze starej strony cmkasprzaka.pl i dopasowana do obecnego serwisu.
// Strona statyczna (bez x-dc i JS). Po dodaniu nowej uslugi zewnetrznej dopisz ja w sekcji o cookies.
require_once __DIR__ . '/inc/uklad.php';
$tokeny = '_ds/cm-kasprzaka-design-system-10ef7737-e664-437d-a8ae-74af75e92b43/tokens/';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Polityka prywatności — Centrum Medyczne Kasprzaka</title>
<meta name="description" content="Polityka prywatności i informacje o plikach cookies serwisu Centrum Medycznego Kasprzaka.">
<link rel="icon" type="image/png" sizes="32x32" href="uploads/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="192x192" href="uploads/favicon-192x192.png">
<link rel="apple-touch-icon" href="uploads/favicon-180x180.png">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;500&display=swap" rel="stylesheet">
<?php foreach (['fonts', 'colors', 'typography', 'spacing', 'radius', 'elevation', 'motion', 'base'] as $arkusz): ?>
<link rel="stylesheet" href="<?= $tokeny . $arkusz ?>.css">
<?php endforeach; ?>
<style>
  :root{--font-logo:"Oswald","Segoe UI",system-ui,sans-serif;}
  body { margin:0; background:var(--white); color:var(--text-body); font-family:var(--font-body); -webkit-font-smoothing:antialiased; }
  a { color:var(--text-link); }
  a:hover { color:var(--text-link-hover); }
  *:focus-visible { outline:3px solid var(--blue-200); outline-offset:2px; }
<?php cmk_uklad_css(); ?>
  .polityka-glowa { border-bottom:1px solid var(--border-subtle); }
  .polityka-glowa .cmk-container { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; padding-block:17px; }
  .polityka-marka { display:flex; align-items:center; gap:12px; text-decoration:none; color:var(--navy-900) !important; font-family:var(--font-logo); text-transform:uppercase; font-size:16px; line-height:1.2; }
  .polityka { max-width:760px; margin:0 auto; padding:48px var(--gutter) 64px; line-height:1.65; overflow-wrap:anywhere; }
  .polityka h1 { font-family:var(--font-display); font-size:var(--text-h2); color:var(--navy-900); line-height:1.2; margin:0 0 28px; }
  .polityka h2 { font-family:var(--font-display); font-size:20px; color:var(--navy-900); margin:36px 0 12px; scroll-margin-top:16px; }
  .polityka li { margin-bottom:8px; }
</style>
</head>
<body>
<header class="polityka-glowa">
  <div class="cmk-container">
    <a class="polityka-marka" href="index.php">
      <img src="uploads/assets-1786096163757-0x49.webp" alt="" width="42" height="42">
      <span>Centrum Medyczne<br>Kasprzaka</span>
    </a>
    <a href="index.php">← Strona główna</a>
  </div>
</header>

<main class="polityka">
  <h1>Polityka prywatności</h1>

  <h2>1. Informacje ogólne</h2>
  <ol>
    <li>Operatorem Serwisu i administratorem danych osobowych jest Centrum Medyczne Kasprzaka Sp. z o.o., ul. Marcina Kasprzaka 31 lok. U7, 01-211 Warszawa, NIP 5272935293, REGON 387123910. Kontakt: <a href="mailto:<?= CMK_EMAIL ?>"><?= CMK_EMAIL ?></a>, tel. <a href="<?= CMK_TELEFON_HREF ?>"><?= CMK_TELEFON ?></a>.</li>
    <li>Serwis pozyskuje informacje o użytkownikach poprzez:
      <ul>
        <li>zapisywanie informacji w urządzeniach końcowych (pliki cookies, tzw. „ciasteczka”, i pamięć przeglądarki),</li>
        <li>zapisywanie technicznych logów na poziomie serwera www.</li>
      </ul>
    </li>
    <li>Niniejsza Polityka jest dokumentem informacyjnym i nie zastępuje polityki bezpieczeństwa prowadzonej przez Operatora Serwisu zgodnie z przepisami o ochronie danych osobowych.</li>
  </ol>

  <h2>2. Twoje dane</h2>
  <ol>
    <li>Serwis nie zawiera formularzy kontaktowych. Dane, które przekazujesz telefonicznie lub e-mailem, są przetwarzane w celu obsługi Twojego zgłoszenia.</li>
    <li>Masz prawo do wglądu w swoje dane, ich poprawienia oraz żądania zaprzestania ich przetwarzania w dowolnym momencie.</li>
    <li>Rezerwacja wizyt online odbywa się w serwisie ZnanyLekarz. Dane podane przy rezerwacji są przetwarzane także na zasadach opisanych w <a href="https://www.znanylekarz.pl/prywatnosc" target="_blank" rel="noopener noreferrer">polityce prywatności ZnanyLekarz</a>.</li>
  </ol>

  <h2 id="cookies">3. Pliki cookies i usługi zewnętrzne</h2>
  <ol>
    <li>Pliki cookies to dane informatyczne, w szczególności pliki tekstowe, przechowywane w urządzeniu końcowym użytkownika. Cookies „sesyjne” są usuwane po wylogowaniu lub zamknięciu przeglądarki, a „stałe” są przechowywane przez określony czas lub do ich usunięcia przez użytkownika.</li>
    <li>Serwis nie korzysta z własnych narzędzi statystycznych ani reklamowych.</li>
    <li>W pamięci przeglądarki (local storage) Serwis zapisuje informację, że animacja powitalna została już wyświetlona. Nie służy ona do identyfikacji użytkownika.</li>
    <li>Plik cookie sesji jest używany w panelu administracyjnym, przeznaczonym dla pracowników.</li>
    <li>Część treści pochodzi od podmiotów zewnętrznych, które otrzymują adres IP użytkownika i mogą zapisywać własne pliki cookies:
      <ul>
        <li><strong>Mapa Google</strong> w sekcji kontaktu na stronie głównej, wczytywana dopiero po kliknięciu przez użytkownika (<a href="https://policies.google.com/privacy?hl=pl" target="_blank" rel="noopener noreferrer">polityka prywatności Google</a>),</li>
        <li><strong>widżety ZnanyLekarz</strong>, np. kalendarz otwierany przyciskiem „Umów wizytę” (<a href="https://www.znanylekarz.pl/prywatnosc" target="_blank" rel="noopener noreferrer">polityka prywatności ZnanyLekarz</a>),</li>
        <li><strong>czcionki Google Fonts</strong> i biblioteki z serwisu <strong>unpkg.com</strong>, potrzebne do wyświetlania stron.</li>
      </ul>
    </li>
  </ol>

  <h2>4. Logi serwera</h2>
  <ol>
    <li>Informacje o niektórych zachowaniach użytkowników są logowane w warstwie serwerowej. Dane te są wykorzystywane wyłącznie w celu administrowania Serwisem i zapewnienia sprawnej obsługi usług hostingowych.</li>
    <li>Przeglądane zasoby identyfikowane są poprzez adresy URL. Zapisowi mogą podlegać: czas nadejścia zapytania i wysłania odpowiedzi, nazwa stacji klienta, informacje o błędach, adres poprzednio odwiedzanej strony, informacje o przeglądarce oraz adres IP.</li>
    <li>Dane te nie są kojarzone z konkretnymi osobami przeglądającymi strony.</li>
  </ol>

  <h2>5. Udostępnienie i powierzenie przetwarzania danych</h2>
  <ol>
    <li>Dane podlegają udostępnieniu podmiotom zewnętrznym wyłącznie w granicach prawnie dozwolonych.</li>
    <li>Dane umożliwiające identyfikację osoby fizycznej są udostępniane wyłącznie za zgodą tej osoby.</li>
    <li>Operator może mieć obowiązek udzielania informacji zebranych przez Serwis upoważnionym organom na podstawie zgodnych z prawem żądań.</li>
  </ol>

  <h2>6. Zarządzanie plikami cookies</h2>
  <ol>
    <li>Jeśli nie chcesz otrzymywać plików cookies, możesz je usunąć lub zablokować w ustawieniach przeglądarki. Wyłączenie cookies może utrudnić korzystanie z niektórych funkcji, np. kalendarza rezerwacji.</li>
    <li>Instrukcje dla przeglądarek:
      <a href="https://support.google.com/chrome/answer/95647?hl=pl" target="_blank" rel="noopener noreferrer">Chrome</a>,
      <a href="https://support.mozilla.org/pl/kb/usuwanie-ciasteczek" target="_blank" rel="noopener noreferrer">Firefox</a>,
      <a href="https://support.microsoft.com/pl-pl/edge/microsoft-edge-browsing-data-and-privacy" target="_blank" rel="noopener noreferrer">Edge</a>,
      <a href="https://support.apple.com/pl-pl/guide/safari/sfri11471/mac" target="_blank" rel="noopener noreferrer">Safari</a>.</li>
  </ol>
</main>

<?php cmk_stopka('polityka'); ?>
</body>
</html>
