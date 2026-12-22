<?php
// Wspolny naglowek i stopka wszystkich podstron. Zmiana tutaj = zmiana wszedzie.
//
// Uzycie na podstronie:
//   require_once __DIR__ . '/inc/uklad.php';
//   w <style> w <helmet>:  cmk_uklad_css()
//   zamiast <header>:      cmk_naglowek('cennik')
//   zamiast <footer>:      cmk_stopka('cennik')
//
// $strona: 'index' | 'specjalisci' | 'cennik' | 'aktualnosci'.
// Markup zawiera {{ ... }} i <sc-if> - przetwarza je dopiero x-dc w przegladarce,
// wiec komponent strony musi miec: menuOtwarte, toggleMenu, closeMenu,
// otworzKalendarz, otworzKalendarzZMenu.

const CMK_TELEFON      = '727 500 085';
const CMK_TELEFON_HREF = 'tel:+48727500085';
const CMK_EMAIL        = 'rejestracja@cmkasprzaka.pl';
const CMK_GODZINY_PT   = 'pon.–pt. 8:00–19:00';
const CMK_GODZINY_SOB  = 'sob. 8:00–13:00';

// Nowy adres tylko po zmianie zawartosci pliku. styles.css powtarzal importy tych samych arkuszy.
function cmk_zasoby_ui(): void {
    $dir = '_ds/cm-kasprzaka-design-system-10ef7737-e664-437d-a8ae-74af75e92b43/';
    $url = static function (string $file) use ($dir): string {
        $path = $dir . $file;
        return $path . '?v=' . substr(hash_file('sha256', __DIR__ . '/../' . $path), 0, 12);
    };
    foreach (['fonts', 'colors', 'typography', 'spacing', 'radius', 'elevation', 'motion', 'base'] as $name) {
        echo '<link rel="stylesheet" href="' . $url("tokens/$name.css") . '">' . PHP_EOL;
    }
    echo '<script src="' . $url('_ds_bundle.js') . '"></script>' . PHP_EOL;
}

// Jeden zestaw wag dla wszystkich stron - napis przy logo w naglowku uzywa 200 i 400.
function cmk_czcionki(): void { ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;700;800&display=swap" rel="stylesheet">
<?php }

function cmk_nawigacja_js(): void {
    $nawigacja = 'inc/nawigacja.js';
    $wersja = substr(hash_file('sha256', __DIR__ . '/nawigacja.js'), 0, 12);
    echo '<script defer src="' . $nawigacja . '?v=' . $wersja . '"></script>' . PHP_EOL;
}

// Na stronie glownej kotwice sa lokalne (#kontakt), na podstronach prowadza do index.php#kontakt.
function cmk_link_glowna(string $strona, string $kotwica): string {
    return ($strona === 'index' ? '' : 'index.php') . '#' . $kotwica;
}

// Pozycje menu: [etykieta, href, aktywna]. Aktywna = biezaca strona (podswietlenie + aria-current).
function cmk_menu(string $strona): array {
    return [
        ['Specjalizacje', cmk_link_glowna($strona, 'specjalizacje'), false],
        ['Specjaliści', $strona === 'index' ? '#zespol' : ($strona === 'specjalisci' ? '#lista' : 'specjalisci.php'), $strona === 'specjalisci'],
        ['Kontakt', cmk_link_glowna($strona, 'kontakt'), false],
        ['Cennik', $strona === 'cennik' ? '#cenniki' : 'cennik.php', $strona === 'cennik'],
    ];
}

function cmk_uklad_css(): void { ?>
  .site-footer { background:var(--surface-inverse); color:var(--navy-100); font-size:16px; }
  .footer-grid { display:grid; grid-template-columns:1.2fr 1fr .75fr; gap:32px; padding-block:var(--section-y-tight); }
  .footer-grid img { display:block; margin-bottom:16px; }
  .footer-grid h2 { font-size:17px; font-weight:600; color:white; margin-bottom:12px; line-height:1.4; }
  .footer-grid p { margin:12px 0 0; }
  .footer-grid ul { list-style:none; padding:0; margin:0; }
  .site-footer a { display:inline-block; padding-block:3px; color:inherit; overflow-wrap:anywhere; }
  .site-footer a:hover { color:white; text-decoration:underline; }
  .site-footer .footer-phone { font:600 23px/1.3 var(--font-display); color:white; }
  .footer-legal { display:flex; justify-content:space-between; align-items:baseline; gap:20px; border-top:1px solid rgba(255,255,255,.18); padding-top:20px; font-size:14px; color:var(--navy-200); }
  @media (max-width:760px) {
    .footer-grid { grid-template-columns:1fr; gap:24px; }
    .footer-grid ul { display:grid; grid-template-columns:1fr 1fr; gap:6px; }
    .footer-legal { flex-direction:column; gap:12px; }
  }
  .nav-toggle { display:none; align-items:center; justify-content:center; width:44px; height:44px; flex-shrink:0; border-radius:var(--radius-control); border:1px solid rgba(14,26,60,.14); background:transparent; color:var(--navy-900); cursor:pointer; flex-shrink:0; padding:0; }
  .nav-toggle { transition:background .2s ease, border-color .2s ease; }
  .nav-toggle[aria-expanded="true"] { background:rgba(30,172,175,.1); border-color:#1eacaf; }
  .nav-toggle line { transform-box:fill-box; transform-origin:center; transition:transform .25s ease, opacity .2s ease; }
  .nav-toggle[aria-expanded="true"] line:first-child { transform:translateY(5px) rotate(45deg); }
  .nav-toggle[aria-expanded="true"] line:nth-child(2) { opacity:0; transform:scaleX(.4); }
  .nav-toggle[aria-expanded="true"] line:last-child { transform:translateY(-5px) rotate(-45deg); }
  /* Telefon w naglowku - tylko desktop (nav-cta znika ponizej 1121px). Zwykly tekst, nie link:
     z komputera rzadko da sie zadzwonic. Typografia jak pozycje menu, oddzielony kreska. */
  .nav-phone { display:inline-flex; align-items:center; gap:8px; height:24px; padding:0 14px 0 20px; margin-left:4px; border-left:1px solid rgba(14,26,60,.12); font-family:var(--font-display); font-size:15px; font-weight:var(--weight-semibold); letter-spacing:.01em; color:var(--navy-900); cursor:default; }
  .nav-phone svg { color:var(--teal-500); flex-shrink:0; }
  /* Przycisk "Umow wizyte" w naglowku - morski, jak na stronie glownej (wczesniej styl byl tylko w index.php) */
  .cta-book-btn, .hero-phone-btn { border-radius:var(--radius-control, 8px) !important; }
  header .cta-book-btn, .hero-copy .cta-book-btn {
    background:var(--teal-500) !important;
    color:var(--white) !important;
    border:none !important;
    box-shadow:var(--shadow-xs) !important;
  }
  :is(header,.hero-copy) .cta-book-btn:is(:hover,:focus-visible) {
    background:var(--white) !important;
    color:var(--teal-600) !important;
    box-shadow:inset 0 0 0 2px var(--teal-500) !important;
  }
  html:has(.site-header) { scroll-padding-top:90px; }
  .site-header { position:sticky; top:0; z-index:50; }
  .header-bar { position:relative; background:var(--white); border-bottom:1px solid var(--border-subtle); }
  .header-inner { display:flex; align-items:center; gap:16px; padding-block:17px; }
  .nav-progress {
    position:absolute;
    inset:auto 0 0;
    height:2px;
    background:#1eacaf;
    opacity:.6;
    transform:scaleX(var(--scroll-progress, 0));
    transform-origin:left;
    pointer-events:none;
  }
  .nav-call { display:none; }
  .cta-book-btn span[aria-hidden="true"] {
    transition:transform .12s ease-in, opacity .12s ease-in;
  }
  .cta-book-btn:hover span[aria-hidden="true"], .cta-book-btn:focus-visible span[aria-hidden="true"] {
    -webkit-mask-image:none !important;
    mask-image:none !important;
    background-color:transparent !important;
    background-image:url('uploads/znany-lekarz2.webp') !important;
    background-size:contain !important;
    background-position:center !important;
    background-repeat:no-repeat !important;
    image-rendering:auto;
    animation:ctaIconIn .32s cubic-bezier(.22,1,.36,1);
  }
  @keyframes ctaIconIn {
    from { transform:scale(.55) rotate(20deg); }
    70% { transform:scale(1.12); }
    to { transform:scale(1); }
  }

  .nav-links, .nav-links a { position:relative; }
  .nav-links a::after {
    content:"";
    position:absolute;
    inset:auto 12px 4px;
    height:2px;
    border-radius:2px;
    background:var(--teal-500);
    transform:scaleX(0);
    transform-origin:right;
    transition:transform .23s ease;
  }
  .nav-links a:not([aria-current]):is(:hover,:focus-visible)::after { transform:scaleX(1); transform-origin:left; }
  .nav-links a[aria-current] { background:transparent !important; }
  .nav-links a[aria-current="location"] { color:var(--blue-700) !important; }
  .nav-section-indicator {
    position:absolute;
    left:0;
    top:0;
    width:var(--indicator-width, 0px);
    height:2px;
    border-radius:2px;
    background:#1eacaf;
    opacity:var(--indicator-opacity, 0);
    transform:translate(var(--indicator-x, 0px), var(--indicator-y, 0px));
    transition:transform .25s cubic-bezier(.22,1,.36,1), width .25s cubic-bezier(.22,1,.36,1), opacity .18s ease;
    pointer-events:none;
  }
  @media (prefers-reduced-motion:reduce) {
    .nav-links a::after { transition:none; }
    .cta-book-btn span[aria-hidden="true"] { animation:none !important; }
  }
  header :is(a,button):focus-visible { outline:3px solid var(--navy-600) !important; outline-offset:3px; }
  .nav-phone .sr-only { position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0 0 0 0); white-space:nowrap; }
  @media (max-width:1120px) {
    html:has(.site-header) { scroll-padding-top:78px; }
    .nav-links, .nav-cta { display:none !important; }
    .header-inner { gap:8px; padding-block:10px; }
    .nav-toggle { display:inline-flex; }
    .nav-call { margin-left:auto; display:flex; align-items:center; justify-content:center; gap:8px; min-width:44px; height:44px; color:var(--navy-900); font-weight:600; white-space:nowrap; }
    .nav-call svg { width:21px; height:21px; }
    .mobile-menu {
      position:absolute;
      inset:calc(100% + 8px) 12px auto;
      display:grid;
      grid-template-rows:0fr;
      border:1px solid var(--border-subtle);
      border-radius:var(--radius-card);
      background:var(--white);
      box-shadow:0 12px 30px rgba(14,26,60,.16);
      opacity:0;
      transform:translateY(-8px);
      visibility:hidden;
      transition:grid-template-rows .28s cubic-bezier(.22,1,.36,1), transform .28s cubic-bezier(.22,1,.36,1), opacity .2s ease, visibility 0s .28s;
    }
    .header-bar:has(.nav-toggle[aria-expanded="true"]) + .mobile-menu {
      grid-template-rows:1fr;
      transform:translateY(0);
      visibility:visible;
      opacity:1;
      transition-delay:0s;
    }
    .mobile-menu-content { min-height:0; max-height:calc(100dvh - 96px); overflow:auto; overscroll-behavior:contain; }
    .mobile-menu-list { display:grid; gap:4px; padding:10px; }
    .mobile-menu-list > a {
      display:flex; align-items:center; justify-content:space-between; gap:12px;
      min-height:48px; padding:10px 14px; border-radius:var(--radius-md);
      color:var(--navy-900); font:var(--weight-semibold) 16px/1.35 var(--font-display);
      text-decoration:none; transition:background .18s ease, color .18s ease;
    }
    .mobile-menu-list > a::after {
      content:""; width:7px; height:7px; margin-right:3px;
      border:solid currentColor; border-width:1.5px 1.5px 0 0;
      transform:rotate(45deg); opacity:.5;
    }
    .mobile-menu-list > a:is(:hover,:focus-visible) { background:var(--navy-050); }
    .mobile-menu-list > a[aria-current] { background:rgba(30,172,175,.1); color:var(--navy-900); }
    .mobile-menu-booking { border-top:1px solid var(--border-subtle); padding-top:10px; margin-top:4px; }
    .mobile-menu-list :is(a,button):focus-visible { outline-offset:-3px; }
  }
  @media (min-width:1121px) {
    .mobile-menu { display:none !important; }
    .header-inner { transition:padding-block .25s cubic-bezier(.22,1,.36,1); }
    .header-bar { transition:box-shadow .25s ease; }
    .site-header.is-compact .header-inner { padding-block:8px; }
    .site-header.is-compact .header-bar { box-shadow:var(--shadow-md); }
  }
  @media (max-width:520px) {
    .nav-call span { display:none; }
    .header-inner .brand-text { font-size:15px !important; }
  }
  /* Przyciski "Zadzwon": na urzadzeniach z myszka (PC/Mac) zamiast napisu pokazujemy sam numer,
     bo z komputera rzadko da sie zadzwonic - numer trzeba po prostu przeczytac. */
  .tel-na-desktop { display:none; }
  @media (hover:hover) and (pointer:fine) {
    .tel-na-telefon { display:none; }
    .tel-na-desktop { display:inline; letter-spacing:.02em; }
  }
  /* Przyciski w granatowych boksach CTA: na telefonie jeden pod drugim, na cala szerokosc boksu. */
  @media (max-width:620px) {
    .cta-guziki { width:100%; flex-direction:column; }
  }
<?php }

// Etykieta przycisku tel: - na telefonie $napis, na komputerze numer telefonu.
function cmk_tel_etykieta(string $napis): string {
    return '<span class="tel-na-telefon">' . $napis . '</span><span class="tel-na-desktop">' . CMK_TELEFON . '</span>';
}

function cmk_naglowek(string $strona): void {
    $menu = cmk_menu($strona);
    $ikonaTelefonu = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>';
    $linkDesktop = 'padding:10px 12px; border-radius:var(--radius-control); font-family:var(--font-display); font-size:15px; text-decoration:none; white-space:nowrap;';
    $nieaktywny = 'font-weight:var(--weight-medium); color:var(--navy-800);';
    $aktywny = 'font-weight:var(--weight-semibold); color:var(--blue-700); background:var(--blue-050);';
    $hover = 'color:var(--blue-700);';
?>
  <header class="site-header">

    <div class="header-bar">
      <div class="cmk-container header-inner">
        <a href="<?= $strona === 'index' ? '#' : 'index.php' ?>" style="display:flex; align-items:center; gap:12px; text-decoration:none; color:var(--navy-900);">
          <img src="uploads/assets-1786096163757-0x49.webp" alt="" width="42" height="42" style="display:block; width:42px; height:42px; flex-shrink:0;">
          <span class="brand-text" style="font-family:var(--font-logo); font-weight:400; text-transform:uppercase; font-size:17px; letter-spacing:var(--tracking-heading); line-height:1.2; max-width:170px;">Centrum Medyczne <span style="font-weight:200; display:block;">Kasprzaka</span></span>
        </a>
        <nav class="nav-links" aria-label="Główna" style="margin-left:auto; display:flex; align-items:center; gap:4px; flex-wrap:wrap;">
<?php foreach ($menu as [$etykieta, $href, $czyAktywna]): if ($czyAktywna): ?>
          <a href="<?= $href ?>" aria-current="page" style="<?= $linkDesktop ?> <?= $aktywny ?>"><?= $etykieta ?></a>
<?php else: ?>
          <a href="<?= $href ?>" style="<?= $linkDesktop ?> <?= $nieaktywny ?> transition:var(--transition-control);" style-hover="<?= $hover ?>"><?= $etykieta ?></a>
<?php endif; endforeach; ?>
          <span class="nav-section-indicator" aria-hidden="true"></span>
        </nav>
        <div class="nav-cta" style="margin-left:auto; display:flex; align-items:center; gap:10px; flex-shrink:0; white-space:nowrap;">
          <span class="nav-phone"><span class="sr-only">Rejestracja: </span><?= $ikonaTelefonu ?><?= CMK_TELEFON ?></span>
          <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" class="cta-book-btn" onClick="{{ otworzKalendarz }}" icon="calendar-check" hint-size="auto,46px">Umów wizytę</x-import>
        </div>
        <a class="nav-call" href="<?= CMK_TELEFON_HREF ?>" aria-label="Zadzwoń do rejestracji, <?= CMK_TELEFON ?>">
          <?= $ikonaTelefonu ?><span><?= CMK_TELEFON ?></span>
        </a>
        <button type="button" class="nav-toggle" aria-label="Menu główne" aria-controls="mobile-menu" aria-expanded="{{ menuOtwarte }}" onClick="{{ toggleMenu }}">
          <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"></line><line x1="4" y1="12" x2="20" y2="12"></line><line x1="4" y1="17" x2="20" y2="17"></line></svg>
        </button>
      </div>
      <div class="nav-progress" aria-hidden="true"></div>
    </div>

    <nav id="mobile-menu" class="mobile-menu" aria-label="Główna" inert="">
      <div class="mobile-menu-content">
        <div class="mobile-menu-list">
<?php foreach ($menu as [$etykieta, $href, $czyAktywna]): ?>
          <a href="<?= $href ?>"<?= $czyAktywna ? ' aria-current="page"' : '' ?> onClick="{{ closeMenu }}"><?= $etykieta ?></a>
<?php endforeach; ?>
          <div class="mobile-menu-booking">
            <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" class="cta-book-btn" onClick="{{ otworzKalendarzZMenu }}" icon="calendar-check" style="width:100%; justify-content:center;" hint-size="100%,46px">Umów wizytę</x-import>
          </div>
        </div>
      </div>
    </nav>
  </header>
<?php }

function cmk_stopka(string $strona): void {
    $serwis = [];
    if ($strona !== 'index') $serwis[] = ['Strona główna', 'index.php'];
    $serwis[] = ['Specjaliści', $strona === 'specjalisci' ? '#lista' : 'specjalisci.php'];
    $serwis[] = ['Zakres usług', cmk_link_glowna($strona, 'specjalizacje')];
    $serwis[] = ['Cennik', 'cennik.php'];
    $serwis[] = ['Aktualności', 'aktualnosci.php'];
    $serwis[] = ['Kontakt', cmk_link_glowna($strona, 'kontakt')];
    // Strona glowna ma wiekszy dolny odstep stopki (miejsce pod plywajacy widget).
    $dolnyOdstep = $strona === 'index' ? '96px' : '40px';
?>
  <footer class="site-footer">
    <div class="cmk-container">
      <div class="footer-grid">
        <div>
          <img src="uploads/assets-1786096163757-0x49.webp" alt="" width="42" height="42">
          <h2>Centrum Medyczne Kasprzaka</h2>
          ul. Marcina Kasprzaka 31 lok. U7<br>01-211 Warszawa
        </div>
        <div>
          <h2>Rejestracja</h2>
          <a class="footer-phone" href="<?= CMK_TELEFON_HREF ?>"><?= CMK_TELEFON ?></a><br>
          <a href="mailto:<?= CMK_EMAIL ?>"><?= CMK_EMAIL ?></a>
          <p><?= CMK_GODZINY_PT ?><br><?= CMK_GODZINY_SOB ?></p>
        </div>
        <nav aria-label="Stopka – serwis">
          <h2>Na skróty</h2>
          <ul>
<?php foreach ($serwis as [$etykieta, $href]): ?>
            <li><a href="<?= $href ?>"><?= $etykieta ?></a></li>
<?php endforeach; ?>
          </ul>
        </nav>
      </div>
      <div class="footer-legal" style="padding-bottom:<?= $dolnyOdstep ?>">
        <div>
          © <?= date('Y') ?> Centrum Medyczne Kasprzaka Sp. z o.o. · NIP 5272935293 · REGON 387123910<br>
          Podmiot leczniczy wpisany do Rejestru Podmiotów Wykonujących Działalność Leczniczą prowadzonego przez Wojewodę Mazowieckiego.
        </div>
        <div style="display:flex; gap:20px; white-space:nowrap;">
          <a href="polityka-prywatnosci.php">Polityka prywatności</a>
          <a href="panel/">Panel</a>
        </div>
      </div>
    </div>
  </footer>
<?php }
