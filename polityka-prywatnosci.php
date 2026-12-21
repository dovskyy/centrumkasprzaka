<?php
// Polityka prywatnosci przeniesiona ze starej strony cmkasprzaka.pl i dopasowana do obecnego serwisu.
// Uzywa x-dc tylko dla wspolnego naglowka (menu, kalendarz). Po dodaniu nowej uslugi zewnetrznej dopisz ja w sekcji o cookies.
require_once __DIR__ . '/inc/seo.php';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php cmk_seo_head([
  'tytul' => 'Polityka prywatności — Centrum Medyczne Kasprzaka',
  'opis' => 'Polityka prywatności i informacje o plikach cookies serwisu Centrum Medycznego Kasprzaka.',
  'sciezka' => 'polityka-prywatnosci.php',
  'schema' => [cmk_schema_klinika(cmk_tresc()), cmk_schema_okruszki([['Polityka prywatności', 'polityka-prywatnosci.php']])],
]); ?>
<link rel="icon" type="image/png" sizes="32x32" href="uploads/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="192x192" href="uploads/favicon-192x192.png">
<link rel="apple-touch-icon" href="uploads/favicon-180x180.png">
<script src="./support.js"></script>
<?php cmk_nawigacja_js(); ?>
<?php cmk_czcionki(); ?>
<style>:root{--font-logo:"Oswald","Segoe UI",system-ui,sans-serif;}</style>
</head>
<body>
<x-dc>
<helmet>
<?php cmk_zasoby_ui(); ?>
<style>
  body { margin:0; background:var(--white); color:var(--text-body); font-family:var(--font-body); -webkit-font-smoothing:antialiased; }
  a { color:var(--text-link); }
  a:hover { color:var(--text-link-hover); }
  *:focus-visible { outline:3px solid var(--blue-200); outline-offset:2px; }
<?php cmk_uklad_css(); ?>
  .polityka { max-width:760px; margin:0 auto; padding:48px var(--gutter) 64px; line-height:1.65; overflow-wrap:anywhere; }
  .polityka h1 { font-family:var(--font-display); font-size:var(--text-h2); color:var(--navy-900); line-height:1.2; margin:0 0 28px; }
  .polityka h2 { font-family:var(--font-display); font-size:20px; color:var(--navy-900); margin:36px 0 12px; scroll-margin-top:16px; }
  .polityka li { margin-bottom:8px; }

  @keyframes kalOverlayIn { from { opacity:0; } to { opacity:1; } }
  @keyframes kalCardIn { from { opacity:0; transform:translateY(22px) scale(.95); } to { opacity:1; transform:translateY(0) scale(1); } }
  .kalendarz-overlay { animation:kalOverlayIn .22s ease both; }
  .kalendarz-card { animation:kalCardIn .38s cubic-bezier(.16,1,.3,1) both; }
  @media (prefers-reduced-motion: reduce) {
    .kalendarz-overlay, .kalendarz-card { animation:none; }
  }
</style>
</helmet>

<div lang="pl" style="min-height:100vh; background:var(--white);">

<?php cmk_naglowek('polityka'); ?>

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

  <sc-if value="{{ kalendarzOtwarty }}" hint-placeholder-val="{{ false }}">
    <div class="kalendarz-overlay" role="dialog" aria-modal="true" aria-labelledby="kalendarz-h" onClick="{{ zamknijKalendarz }}" style="position:fixed; inset:0; z-index:100; display:flex; align-items:center; justify-content:center; padding:20px; background:rgba(10,19,48,.6); backdrop-filter:blur(10px) saturate(140%); -webkit-backdrop-filter:blur(10px) saturate(140%);">
      <div class="kalendarz-card" onClick="{{ zatrzymaj }}" style="width:100%; max-width:560px; max-height:min(680px, 90vh); display:flex; flex-direction:column; background:var(--white); border-radius:var(--radius-lg); box-shadow:var(--shadow-lg); overflow:hidden; border-top:4px solid #00A99D;">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; padding:20px 24px; border-bottom:1px solid var(--border-subtle);">
          <div style="display:flex; align-items:center; gap:12px;">
            <img src="uploads/znany-lekarz.webp" alt="ZnanyLekarz.pl" style="width:32px; height:32px; border-radius:8px; flex-shrink:0; object-fit:contain;">
            <h2 id="kalendarz-h" style="margin:0; font-family:var(--font-display); font-size:20px; font-weight:var(--weight-extrabold); color:var(--navy-900);">ZnanyLekarz.pl</h2>
          </div>
          <button type="button" onClick="{{ zamknijKalendarz }}" aria-label="Zamknij" style="flex-shrink:0; width:36px; height:36px; border-radius:var(--radius-pill); border:1px solid var(--border-subtle); background:var(--white); color:var(--navy-800); cursor:pointer; display:grid; place-items:center;" style-hover="background:#E6F5F3; color:#00A99D; border-color:#00A99D;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="6" y1="6" x2="18" y2="18"></line><line x1="18" y1="6" x2="6" y2="18"></line></svg>
          </button>
        </div>
        <div style="padding:24px; overflow-y:auto; min-height:320px;">
          <a id="zl-widget-anchor" href="https://www.znanylekarz.pl/placowki/centrum-medyczne-kasprzaka" data-zl-widget-facility="centrum-medyczne-kasprzaka" rel="nofollow" data-placement="inline" data-zlw-type="facility-calendar-listing-with-saas-only">Umów wizytę</a>
        </div>
        <div style="padding:16px 24px 24px; border-top:1px solid var(--border-subtle); display:flex; justify-content:flex-end;">
          <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" variant="secondary" onClick="{{ zamknijKalendarz }}" hint-size="auto,46px">Zamknij</x-import>
        </div>
      </div>
    </div>
  </sc-if>


</div>

</x-dc>
<script type="text/x-dc" data-dc-script>
class Component extends DCLogic {
  state = { menuOtwarte: false, kalendarzOtwarty: false };

  toggleMenu = () => this.setState({ menuOtwarte: !this.state.menuOtwarte });
  closeMenu = () => this.setState({ menuOtwarte: false });

  otworzKalendarz = (e) => {
    if (e && e.preventDefault) e.preventDefault();
    document.body.style.overflow = 'hidden';
    this.setState({ kalendarzOtwarty: true });
    setTimeout(() => {
      if (!document.getElementById('zl-widget-anchor')) return;
      const stary = document.getElementById('zl-facility-widget');
      if (stary) stary.remove();
      const s = document.createElement('script');
      s.id = 'zl-facility-widget';
      s.src = 'https://www.znanylekarz.pl/platform/js/widget.js';
      document.body.appendChild(s);
    }, 0);
  };
  zamknijKalendarz = () => {
    document.body.style.overflow = '';
    this.setState({ kalendarzOtwarty: false });
  };
  otworzKalendarzZMenu = (e) => {
    this.closeMenu();
    this.otworzKalendarz(e);
  };
  zatrzymaj = (e) => { if (e && e.stopPropagation) e.stopPropagation(); };

  componentDidMount() {
    this.obslugaKlawiszy = (e) => {
      if (e.key === 'Escape' && this.state.kalendarzOtwarty) this.zamknijKalendarz();
    };
    window.addEventListener('keydown', this.obslugaKlawiszy);
  }
  componentWillUnmount() {
    window.removeEventListener('keydown', this.obslugaKlawiszy);
    document.body.style.overflow = '';
  }

  renderVals() {
    return {
      menuOtwarte: this.state.menuOtwarte, toggleMenu: this.toggleMenu, closeMenu: this.closeMenu,
      kalendarzOtwarty: this.state.kalendarzOtwarty,
      otworzKalendarz: this.otworzKalendarz,
      otworzKalendarzZMenu: this.otworzKalendarzZMenu,
      zamknijKalendarz: this.zamknijKalendarz,
      zatrzymaj: this.zatrzymaj
    };
  }
}
</script>
</body>
</html>
