<?php require_once __DIR__ . '/inc/tresc.php'; require_once __DIR__ . '/inc/uklad.php'; require_once __DIR__ . '/inc/ikony.php'; require_once __DIR__ . '/inc/seo.php'; $TRESC = cmk_tresc(); ?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php cmk_seo_head([
  'tytul' => 'Centrum Medyczne Kasprzaka — przychodnia specjalistyczna i USG, Warszawa Wola',
  'opis' => 'Centrum Medyczne przy ul. Kasprzaka 31 na Woli w Warszawie. Ginekolog, pediatra, kardiolog, ortopeda, dermatolog i USG bez skierowania. Umów wizytę online.',
  'sciezka' => '',
  'schema' => [cmk_schema_klinika($TRESC, ['lekarze' => true])],
]); ?>
<link rel="icon" type="image/png" sizes="32x32" href="uploads/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="192x192" href="uploads/favicon-192x192.png">
<link rel="apple-touch-icon" href="uploads/favicon-180x180.png">
<script>window.TRESC = <?= json_encode($TRESC, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
<script src="./support.js"></script>
<?php cmk_nawigacja_js(); ?>
<?php cmk_czcionki(); ?>
<style>
  :root{--font-logo:"Oswald","Segoe UI",system-ui,sans-serif;}
  #intro-reveal{position:fixed;inset:0;z-index:9999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:18px;background:linear-gradient(120deg,#0e1a3c 0%,#16265c 48%,#1d4ed8 100%);animation:introOverlayOut var(--intro-duration,3s) ease forwards;}
  #intro-reveal .intro-reveal__mark{position:relative;width:120px;height:120px;display:flex;align-items:center;justify-content:center;}
  #intro-reveal .intro-reveal__ring{position:absolute;width:120px;height:120px;border-radius:50%;border:1px solid rgba(255,255,255,.35);opacity:0;transform:scale(.3);animation:introRing .9s cubic-bezier(.16,1,.3,1) .05s forwards;}
  #intro-reveal .intro-reveal__logo{position:relative;width:96px;height:96px;opacity:0;transform:scale(.72);filter:drop-shadow(0 12px 30px rgba(0,0,0,.35));animation:introLogoIn .7s cubic-bezier(.16,1,.3,1) .15s forwards;}
  #intro-reveal .intro-reveal__text{opacity:0;transform:translateY(8px);font-family:var(--font-logo,inherit);font-weight:300;text-transform:uppercase;font-size:26px;line-height:1.15;letter-spacing:.02em;color:#fff;text-align:center;animation:introTextIn .6s ease .5s forwards;}
  @keyframes introLogoIn{0%{opacity:0;transform:scale(.72);}65%{opacity:1;transform:scale(1.08);}100%{opacity:1;transform:scale(1);}}
  @keyframes introRing{0%{opacity:.6;transform:scale(.3);}70%{opacity:0;transform:scale(1.7);}100%{opacity:0;transform:scale(1.7);}}
  @keyframes introTextIn{0%{opacity:0;transform:translateY(8px);}100%{opacity:1;transform:translateY(0);}}
  @keyframes introOverlayOut{0%,62%{opacity:1;visibility:visible;pointer-events:auto;}100%{opacity:0;visibility:hidden;pointer-events:none;}}
  @keyframes startHome { from { opacity:1; } to { opacity:1; } }
  #intro-reveal::before {
    content:"";
    position:absolute;
    animation:startHome calc(var(--intro-duration,3s) - 240ms) linear;
  }
  html{scrollbar-gutter:stable;}
  html.intro-active{overflow:hidden;}
  html:not(.intro-active) #intro-reveal{display:none;}
  @media (prefers-reduced-motion: reduce){#intro-reveal{display:none !important;}}
</style>
<script>
(function(){
  if(window.location.hash || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  try{
    var firstRun = !localStorage.getItem('cmkIntroSeenEver');
    if(firstRun) localStorage.setItem('cmkIntroSeenEver','1');
    document.documentElement.style.setProperty("--intro-duration", (firstRun ? 2.8 : 2.4) + "s");
  }catch(e){}
  document.documentElement.classList.add('intro-active','intro-wait');
})();
</script>
<script defer src="./inc/home.js?v=<?= substr(hash_file('sha256', __DIR__ . '/inc/home.js'), 0, 12) ?>"></script>
<style><?php readfile(__DIR__ . '/inc/terminy.css'); ?></style>
</head>
<body>
<div id="intro-reveal" aria-hidden="true">
  <div class="intro-reveal__mark">
    <div class="intro-reveal__ring"></div>
    <img src="uploads/assets-1786096163757-0x49.webp" alt="" class="intro-reveal__logo" width="96" height="96">
  </div>
  <div class="intro-reveal__text">Centrum Medyczne<br><span style="font-weight:200;">Kasprzaka</span></div>
</div>
<script>
(function(){
  const el = document.getElementById('intro-reveal');
  const root = document.documentElement;
  if (!root.classList.contains('intro-active')) { el.remove(); return; }
  function startHome() {
    if (root.classList.contains('intro-wait')) {
      root.classList.remove('intro-wait');
      document.dispatchEvent(new Event('cmk:home-start'));
    }
  }
  function finish(event) {
    if (event && event.target !== el) return;
    startHome();
    if (event && event.animationName !== 'introOverlayOut') return;
    clearTimeout(fallback);
    root.classList.remove('intro-active');
    el.remove();
  }
  const fallback = setTimeout(finish, 3400);
  el.addEventListener('animationend', finish);
  el.addEventListener('animationcancel', finish);
})();
</script>
<x-dc>
<helmet>
<?php cmk_zasoby_ui(); ?>
<style>
  body { margin:0; background:var(--white); color:var(--text-body); font-family:var(--font-body); -webkit-font-smoothing:antialiased; }
  a { color:var(--text-link); }
  a:hover { color:var(--text-link-hover); }
  *:focus-visible { outline:3px solid var(--blue-200); outline-offset:2px; }
  @media (prefers-reduced-motion: reduce) { * { animation:none !important; transition:none !important; } }

<?php cmk_uklad_css(); ?>

  .spec-header-wrap {
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:24px;
    margin-bottom:32px;
  }
  .spec-slider-controls {
    display:flex;
    align-items:center;
    gap:10px;
    flex-shrink:0;
    margin-bottom:8px;
  }
  .spec-swipe-indicator { display:none; }
  @media (max-width:760px) {
    .spec-header-wrap { flex-direction:column; align-items:flex-start; gap:16px; margin-bottom:12px; }
    .spec-slider-controls { display:none !important; }
    .spec-swipe-indicator { display:flex; font-size:13px; color:var(--text-muted); align-items:center; justify-content:center; gap:6px; margin:-4px 0 16px; }
  }
  .spec-slider-btn {
    width:44px;
    height:44px;
    border-radius:var(--radius-control);
    border:1px solid rgba(14,26,60,.14);
    background:var(--white);
    color:var(--navy-900);
    display:grid;
    place-items:center;
    cursor:pointer;
    transition:all .35s cubic-bezier(.16,1,.3,1);
    box-shadow:0 2px 6px rgba(14,26,60,.04);
  }
  .spec-slider-btn:hover {
    background:var(--blue-600);
    color:var(--white);
    border-color:var(--blue-600);
    transform:translateY(-2px);
    box-shadow:0 6px 16px rgba(15,98,208,.22);
  }
  .spec-slider-btn:active { transform:scale(.96); }

  .spec-grid { 
    display:flex; 
    gap:18px; 
    overflow-x:auto; 
    scroll-snap-type:x mandatory; 
    scroll-behavior:smooth; 
    -webkit-overflow-scrolling:touch; 
    padding:6px 4px 20px; 
    margin-top:0; 
    scrollbar-width:none; 
  }
  @media (min-width:1200px) {
    #specjalizacje:has(.spec-card--more:nth-child(-n+5)) .spec-slider-controls { display:none; }
  }
  .spec-grid::-webkit-scrollbar { display:none; }

  .spec-card {
    --accent:var(--blue-600);
    --wash:#e4f0ff;
    --edge:#cedff4;
    position:relative;
    isolation:isolate;
    overflow:hidden;
    flex:0 0 max(208px, calc((100% - 72px) / 5));
    scroll-snap-align:start;
    display:flex;
    flex-direction:column;
    gap:25px;
    padding:20px;
    border-radius:var(--radius-card);
    border:1px solid var(--edge);
    background:linear-gradient(155deg,var(--wash),#fff 88%);
    box-shadow:0 3px 8px rgba(14,26,60,.04);
    transition:var(--transition-control);
  }
  .spec-card:nth-child(even):not(.spec-card--more) {
    --accent:#087b79;
    --wash:#e0f5f2;
    --edge:#c7e5e3;
  }
  .spec-card__art {
    position:absolute;
    z-index:-1;
    width:142px;
    height:142px;
    top:-28px;
    right:-23px;
    color:var(--accent);
    opacity:.13;
    transform:rotate(-12deg);
    mask-image:linear-gradient(black 50%,transparent 90%);
    pointer-events:none;
    transition:transform .35s ease, opacity .35s ease;
  }
  .spec-card__icon {
    display:grid;
    place-items:center;
    width:50px;
    height:50px;
    border-radius:var(--radius-md);
    background:white;
    color:var(--accent);
    box-shadow:0 2px 6px rgba(14,26,60,.08);
  }
  .spec-card__body { display:flex; flex-direction:column; gap:7px; }
  .spec-card__title {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:6px;
    font:var(--weight-bold) 19px/1.25 var(--font-display);
    overflow-wrap:anywhere;
    letter-spacing:var(--tracking-heading);
    color:var(--navy-900);
  }
  .spec-card__action { display:flex; color:var(--accent); transition:transform .2s ease; }
  .spec-card__desc { font-size:15px; line-height:1.42; color:var(--text-muted); }
  .spec-card--more {
    --accent:white;
    --edge:var(--navy-700);
    background:linear-gradient(145deg,var(--navy-700),var(--navy-900));
  }
  .spec-card--more .spec-card__icon { background:rgba(255,255,255,.12); }
  .spec-card--more .spec-card__desc { color:var(--navy-100); }
  .spec-card--more .spec-card__title { color:white; }
  .spec-card:is(:hover,:focus-visible) {
    text-decoration:none;
    border-color:var(--accent);
    box-shadow:0 7px 14px rgba(14,26,60,.10);
  }
  .spec-card--more:is(:hover,:focus-visible) { border-color:var(--navy-500); }
  .spec-card:is(:hover,:focus-visible) .spec-card__art { opacity:.2; }
  @media (prefers-reduced-motion:no-preference) {
    .spec-card:is(:hover,:focus-visible) { transform:translateY(-3px); }
    .spec-card:is(:hover,:focus-visible) .spec-card__art { transform:rotate(-6deg) scale(1.07); }
    .spec-card:is(:hover,:focus-visible) .spec-card__action { transform:translateX(3px); }
  }

  .visit-section {
    background:var(--surface-subtle);
  }
  .visit-layout {
    position:relative;
    max-width:var(--container-max);
    margin-inline:auto;
    padding:var(--section-y) var(--gutter);
    display:grid;
    grid-template-columns:minmax(0, 5fr) minmax(0, 7fr);
    grid-template-areas:"heading photo" "topics photo";
    gap:24px;
  }
  .visit-heading {
    grid-area:heading;
    z-index:1;
  }
  .visit-heading h2 {
    margin:0;
  }
  .visit-heading p {
    margin:8px 0 0;
    color:var(--text-muted);
  }
  .visit-photo {
    grid-area:photo;
    position:absolute;
    inset:0;
    display:block;
    width:100%;
    height:100%;
    object-fit:cover;
    object-position:55% 44%;
    border-radius:var(--radius-sm);
    mask-image:linear-gradient(to right, transparent, #000 30%);
  }
  .visit-topics {
    grid-area:topics;
    z-index:1;
    margin:0;
    padding:0;
    list-style:none;
  }
  .visit-topics li {
    padding:14px 0;
    border-top:1px solid var(--border-subtle);
  }
  .visit-topics li:last-child {
    padding-bottom:0;
  }
  .visit-topics h3 {
    margin:0;
    color:var(--navy-900);
    font-size:17px;
    line-height:1.35;
  }
  .visit-topics p {
    margin:4px 0 0;
    color:var(--text-muted);
    font-size:16px;
    line-height:1.45;
  }
  @media (max-width:800px) {
    .visit-layout {
      grid-template-columns:minmax(0, 1fr);
      grid-template-areas:"heading" "photo" "topics";
    }
    .visit-photo {
      position:static;
      height:auto;
      mask-image:none;
    }
  }

  .hero-copy { max-width:620px; padding-bottom:44px; }
  .hero-awards {
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:10px 18px;
    margin-bottom:24px;
    color:var(--white);
  }
  .hero-awards__label {
    display:grid;
    gap:3px;
    margin:0;
    font:700 15px/1.2 var(--font-display);
  }
  .hero-awards__label span {
    color:rgba(255,255,255,.78);
    font:400 12px/1.2 var(--font-display);
  }
  .hero-awards__years {
    display:flex;
    align-items:center;
    gap:8px;
    margin:0;
    padding:0;
    list-style:none;
  }
  .hero-awards__years li {
    position:relative;
    isolation:isolate;
    display:grid;
    place-items:center;
    min-width:58px;
    min-height:46px;
    font:700 18px/1 var(--font-display);
    font-variant-numeric:tabular-nums;
  }
  .hero-awards__years li::before {
    content:"";
    position:absolute;
    z-index:-1;
    inset:-4px 0;
    background:url("uploads/znany-lekarz.webp") center / 80px no-repeat;
    filter:grayscale(100%);
    opacity:.30;
  }
  @media (hover:hover) and (prefers-reduced-motion:no-preference) {
    .hero-awards__years li::before {
      transition:transform .28s ease, opacity .28s ease;
    }
    .hero-awards__years li:hover::before {
      transform:translateY(-3px) scale(1.06);
      opacity:.44;
    }
  }
  .hero-phone-btn {
    flex-shrink:0;
    background: var(--white) !important;
    color: var(--navy-900) !important;
    border: 1px solid var(--border-subtle) !important;
    transition: all 0.35s ease !important;
  }
  .hero-phone-btn:hover, .hero-phone-btn:focus-visible {
    background: var(--white) !important;
    color: var(--navy-700) !important;
    border-color: var(--grey-300) !important;
    box-shadow: 0 8px 24px rgba(14, 26, 60, 0.12), 0 2px 8px rgba(14, 26, 60, 0.06) !important;
    transform: translateY(-2px);

  }
  @media (max-width:760px) {
    .hero-copy { padding-bottom:32px; margin-top:-25px; }
    .hero-phone-btn { width:56px !important; padding:0 !important; }
    .hero-phone-label { display:none; }
  }
  /* Telefony: "Umow" wypelnia wiersz, a przycisk telefonu konczy sie na prawym marginesie. */
  @media (max-width:620px) {
    .hero-guziki { flex-wrap:nowrap !important; }
    .hero-guziki .cta-book-btn { flex:1; }
  }

  @media (max-width: 900px) {
    .hero-bg-img {
      width: 100% !important;
      transform: none !important;
      -webkit-mask-image: none !important;
      mask-image: none !important;
      opacity: 0.3 !important;
      object-position: center center !important;
    }
    .hero-bg-grad-x {
      background: linear-gradient(to bottom, #0e1a3c 0%, rgba(14,26,60,0.85) 35%, rgba(14,26,60,0.2) 65%, transparent 100%) !important;
    }
    .hero-header-wrap {
      gap: 16px !important;
    }
  }

  /* Umów wizytę — na hover ikonka kalendarza "przeobraża się" w logo ZnanyLekarz,
     a guzik z niebieskiego przechodzi na biały. */
  .cta-book-btn { transition:background .35s ease, border-color .35s ease, color .35s ease; }
  .cta-book-btn:hover, .cta-book-btn:focus-visible {
    background:var(--white) !important;
    color:var(--success-600) !important;
    border-color:var(--border-default) !important;

  }

  @media (max-width:380px) {
    .hero-copy .cta-book-btn { padding-inline:12px !important; font-size:14px !important; }
    .hero-header-wrap .hero-h1 { font-size:10vw !important; }
    .hero-header-wrap img { height:64px !important; }
  }

  .u-sr-only { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0 0 0 0); white-space:nowrap; border:0; }
  .u-num { font-variant-numeric:tabular-nums; }

  /* Zespol/Specjalisci na stronie glownej: na desktopie stale 4 kolumny (jeden pelny rzad),
     ponizej 780px od razu 1 kolumna - bez posredniego stanu 2/3 kolumn, w ktorym ostatnia
     karta wpadalaby w samotny "dokladany" wiersz. Piata+ karta ukryta zawsze (bezpiecznik,
     gdyby w panelu zaznaczono wiecej niz 4 lekarzy "Pokaz na stronie glownej"), a na mobile
     dodatkowo ukryta 4. karta - zostaja dokladnie 3.  */
  .zespol-siatka { display:grid; grid-template-columns:repeat(4, 1fr); gap:18px; margin-top:40px; }
  .zespol-siatka > article:nth-child(n+5) { display:none; }
  .zespol-karta {
    display:flex; flex-direction:column;
    border-radius:var(--radius-card); overflow:hidden; background:var(--white);
    border:1px solid var(--border-subtle); box-shadow:var(--shadow-xs);
    transition:border-color .22s ease, box-shadow .22s ease;
  }
  .zespol-foto { height:230px; background:var(--gradient-wash); overflow:hidden; border-bottom:1px solid var(--border-subtle); }
  .zespol-karta:focus-within { border-color:rgba(30,172,175,.45); box-shadow:var(--shadow-md); }
  @media (hover:hover) and (pointer:fine) {
    .zespol-karta:hover { border-color:rgba(30,172,175,.45); box-shadow:var(--shadow-md); }
  }
  .zespol-imie { margin:0; font:var(--weight-bold) 19px/1.25 var(--font-display); color:var(--navy-900); }
  .zespol-specjalizacja { margin:6px 0 16px; font-size:14px; line-height:1.45; color:var(--navy-700); }
  @media (max-width:780px) {
    .zespol-siatka { grid-template-columns:1fr; max-width:420px; margin-left:auto; margin-right:auto; }
    .zespol-siatka > article:nth-child(n+4) { display:none; }
  }

  .sekcja-z-linkiem { display:flex; align-items:flex-end; justify-content:space-between; gap:24px; }
  .link-sekcji { display:inline-flex; align-items:center; gap:8px; min-height:44px; font:var(--weight-bold) 15px var(--font-display); }
  .link-sekcji svg { flex-shrink:0; }
  .sekcja-z-linkiem > .link-sekcji { flex-shrink:0; }
  @media (max-width:760px) {
    .sekcja-z-linkiem { flex-direction:column; align-items:flex-start; gap:4px; }
  }
  /* Drugi link pod kartami - tylko w ukladzie 1-kolumnowym, gdzie gorny zostaje daleko nad ekranem. */
  .link-sekcji.zespol-wiecej { display:none; }
  @media (max-width:780px) {
    .link-sekcji.zespol-wiecej { display:flex; justify-content:center; margin-top:20px; }
  }

  /* Sekcja opinii */
  .reviews-section { background:var(--surface-subtle); }
  .reviews-inner {
    max-width:var(--container-max);
    margin:0 auto;
    padding:var(--section-y-tight) var(--gutter);
  }
  .reviews-panel {
    display:grid;
    grid-template-columns:minmax(0,1fr);
    gap:16px;
    margin-top:clamp(20px,3vw,32px);
    padding:clamp(20px,3vw,36px);
    background:var(--white);
    border-radius:var(--radius-card);
  }
  .reviews-meta { flex:0 0 auto; max-width:300px; }
  .reviews-sources { display:flex; flex-wrap:wrap; gap:0 16px; }
  .reviews-source { display:inline-flex; align-items:center; gap:7px; min-height:44px; font:700 14px var(--font-display); }
  .reviews-source img, .reviews-source svg { display:block; flex:none; }
  .reviews-award {
    margin:4px 0 0;
    padding-inline-start:9px;
    border-inline-start:2px solid var(--success-600);
    color:var(--navy-700);
    font-size:13px;
    line-height:1.4;
  }
  .reviews-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:clamp(18px,2.4vw,32px);
    min-width:0;
  }
  @media (prefers-reduced-motion:no-preference) {
    .reviews-grid { transition:opacity 1100ms ease-out; }
    .reviews-grid--zanik { opacity:0; transition:opacity 650ms ease-in; }
  }
  .review {
    min-width:0;
    margin:0;
    padding-inline-start:clamp(18px,2.4vw,32px);
    border-inline-start:1px solid var(--border-subtle);
  }
  .review:first-child { padding-inline-start:0; border-inline-start:0; }
  .review-text { margin:0 0 12px; color:var(--navy-900); font-size:17px; line-height:1.5; }
  .review figcaption { color:var(--navy-700); font-size:13px; line-height:1.45; }
  .review figcaption strong { color:var(--navy-900); }
  .reviews-swipe { display:none; }
  @media (width > 620px) {
    .review { display:flex; flex-direction:column; }
    .review figcaption { margin-top:auto; }
  }
  @media (max-width:620px) {
    .reviews-swipe {
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap:8px;
      margin:0;
      padding-top:12px;
      border-top:1px solid var(--border-subtle);
      color:var(--navy-700);
      font-size:13px;
    }
    .reviews-grid {
      display:flex;
      gap:14px;
      overflow-x:auto;
      padding:0 0 10px;
      scroll-snap-type:x mandatory;
      scrollbar-width:thin;
      scrollbar-color:var(--grey-300) transparent;
    }
    .review {
      flex:0 0 calc(100% - 20px);
      padding-inline-start:14px;
      scroll-snap-align:start;
    }
    .review:last-child { scroll-snap-align:end; }
    .review-text { font-size:16px; }
  }
  /* Karta mapy — podgląd do kliknięcia, iframe dociąga się dopiero na żądanie */
  .mapa-karta { position:relative; height:340px; border-radius:var(--radius-photo); overflow:hidden; border:1px solid var(--border-subtle); background:var(--navy-050); }
  .mapa-karta iframe { display:block; width:100%; height:100%; border:0; }
  @media (max-width:560px) {
    .mapa-karta { height:400px; }
  }

  @keyframes kalOverlayIn { from { opacity:0; } to { opacity:1; } }
  @keyframes kalCardIn { from { opacity:0; transform:translateY(22px) scale(.95); } to { opacity:1; transform:translateY(0) scale(1); } }
  .kalendarz-overlay { animation:kalOverlayIn .22s ease both; }
  .kalendarz-card { animation:kalCardIn .38s cubic-bezier(.16,1,.3,1) both; }
  @media (prefers-reduced-motion: reduce) {
    .kalendarz-overlay, .kalendarz-card { animation:none; }
  }

  .ak-wrap { max-width:var(--container-max); margin:auto; padding:var(--section-y-tight) var(--gutter); }
  .ak-head { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:22px; }
  .ak-head h2 { margin:0; letter-spacing:var(--tracking-display); }
  .ak-list { display:grid; grid-template-columns:minmax(0,1.9fr) minmax(0,1fr); column-gap:clamp(24px,3vw,48px); }
  .ak-card { display:flex; align-items:center; gap:18px; min-width:0; color:var(--blue-600); }
  .ak-card:hover { text-decoration:none; }
  .ak-copy { flex:1; min-width:0; }
  .ak-meta, .ak-cta { font:var(--weight-bold) 14px/1.45 var(--font-display); }
  .ak-meta .ak-term::before { content:"/"; margin:0 10px; }
  .ak-card h3 {
    margin:10px 0 0; font-size:clamp(18px,1.6vw,22px); line-height:1.22;
    letter-spacing:var(--tracking-display); text-wrap:balance; overflow-wrap:anywhere;
    display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:3; overflow:hidden;
  }
  .ak-card:is(:hover,:focus-visible) h3 { color:inherit; }
  .ak-arrow { flex:none; }
  .ak-side { grid-column:2; justify-content:space-between; padding:18px 0; }
  .ak-side + .ak-side { border-top:1px solid var(--navy-200); }
  @media (min-width:901px) {
    .ak-side:nth-child(2):last-child { grid-row:1/3; }
  }
  .ak-lead { grid-row:1/3; gap:clamp(18px,2.4vw,36px); min-height:236px; }
  .ak-lead:only-child { grid-column:1/-1; }
  .ak-lead h3 { font-size:clamp(28px,2.65vw,38px); line-height:1.12; margin:18px 0 30px; }
  .ak-cta { display:inline-flex; align-items:center; gap:8px; font-size:16px; }
  .ak-img { width:48%; align-self:stretch; height:auto; min-height:0; object-fit:cover; contain:size; border-radius:var(--radius-photo); }
  .ak-img--grafika { object-fit:contain; }
  .ak-side .ak-img { order:-1; flex:none; align-self:center; width:52px; height:52px; border-radius:var(--radius-sm); }
  .ak-date { width:40%; display:grid; justify-items:center; font:var(--weight-bold) 24px/1.2 var(--font-display); }
  .ak-date b { font-size:clamp(96px,10vw,148px); line-height:1; letter-spacing:-.07em; padding-right:.07em; }
  .ak-poster {
    background:var(--gradient-hero); color:var(--white); border-radius:var(--radius-photo);
    padding-left:clamp(20px,2.3vw,34px); gap:8px;
  }
  .ak-poster .ak-copy { padding:24px 0; }
  .ak-poster h3, .ak-poster:hover { color:var(--white); }
  .ak-poster .ak-img { width:42%; object-fit:contain; padding:clamp(10px,1.4vw,20px); }
  .ak-poster:is(:hover,:focus-visible) .ak-cta { text-decoration:underline; text-underline-offset:5px; }
  @media (prefers-reduced-motion:no-preference) {
    .ak-arrow { transition:transform .2s ease; }
    .ak-card:is(:hover,:focus-visible) .ak-arrow { transform:translate(3px,-3px); }
  }
  @media (max-width:900px) {
    .ak-list { grid-template-columns:1fr; }
    .ak-lead { grid-row:auto; min-height:200px; margin-bottom:10px; }
    .ak-side { grid-column:1; padding:14px 0; }
    .ak-head { margin-bottom:14px; }
    .ak-meta, .ak-all { font-size:13px; }
    .ak-side h3 { margin-top:5px; }
  }
  @media (max-width:560px) {
    .ak-all { text-transform:capitalize; }
    .ak-all span { display:none; }
    .ak-lead { min-height:156px; gap:14px; }
    .ak-img, .ak-date { width:36%; }
    .ak-lead h3 { font-size:clamp(20px,5.5vw,26px); margin:10px 0 16px; -webkit-line-clamp:4; }
    .ak-meta { font-size:12px; }
    .ak-meta .ak-term::before { margin:0 5px; }
    .ak-cta { font-size:14px; }
    .ak-poster { padding-left:14px; gap:4px; }
    .ak-poster .ak-copy { padding:16px 0; }
    .ak-poster .ak-img { width:37%; padding:6px; }
    .ak-date { font-size:16px; }
    .ak-date b { font-size:clamp(44px,12vw,70px); }
  }

<?php readfile(__DIR__ . '/inc/home.css'); ?>
</style>
</helmet>

<div lang="pl" style="min-height:100vh; background:var(--white);">

<?php cmk_naglowek('index'); ?>

  <main id="tresc">

    <section class="home-hero" aria-labelledby="hero-h" style="position: relative; overflow: hidden; background: #0e1a3c; color: var(--white);">
      
      <!-- Tło ze zdjęciem po prawej stronie (zmniejszona skala) -->
      <div aria-hidden="true" style="position: absolute; inset: 0; z-index: 0; background: #0e1a3c;">
        <img class="hero-bg-img" fetchpriority="high" src="uploads/cmk_exterior.webp" alt="" style="position: absolute; right: 0; top: 0; bottom: 0; width: 75%; max-width: 1150px; height: 100%; object-fit: cover; object-position: right center; filter: brightness(0.9) contrast(1.15) saturate(0.9); -webkit-mask-image: linear-gradient(to right, transparent 0%, black 30%); mask-image: linear-gradient(to right, transparent 0%, black 30%); transform: translateY(-20px) rotate(-3.5deg) scale(1.15); transform-origin: right center;">
        <!-- Gradient z lewej łagodnie tonujący zdjęcie -->
        <div class="hero-bg-grad-x" style="position: absolute; inset: 0; background: linear-gradient(to right, #0e1a3c 0%, rgba(14,26,60,0.95) 25%, rgba(14,26,60,0.3) 60%, transparent 100%); pointer-events: none;"></div>
        <!-- Gradient od dołu do przyciemnienia sekcji -->
        <div class="hero-bg-grad-y" style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(14,26,60,0.9) 0%, rgba(14,26,60,0.3) 30%, transparent 100%); pointer-events: none;"></div>
      </div>

      <div style="position: relative; z-index: 1; max-width: var(--container-max); margin: 0 auto; padding: 72px var(--gutter) 0; display: flex; align-items: center; min-height: 540px;">
        <div class="hero-copy">

          <div class="hero-header-wrap" style="display: flex; align-items: center; gap: 24px; margin: 0 0 20px;">
            <img src="uploads/assets-1786096163757-0x49.webp" alt="Logo CMK" style="height: clamp(80px, 9vw, 120px); width: auto; object-fit: contain; flex-shrink: 0;">
            <h1 class="hero-h1" id="hero-h" style="margin:0; font-family:var(--font-logo); font-size:45px; font-weight:400; text-transform:uppercase; letter-spacing:var(--tracking-display); line-height:var(--leading-tight); color:var(--white);">Centrum Medyczne <span style="font-weight:200;">Kasprzaka</span></h1>
          </div>
          <p style="margin:0 0 20px; font-size:var(--text-body-lg); line-height:var(--leading-body); color:rgba(255,255,255,.78); max-width:520px; text-wrap:pretty;">Konsultacje doświadczonych lekarzy i diagnostyka USG bez skierowania. Zapewniamy profesjonalną opiekę i szybkie terminy.</p>
          <div class="hero-awards">
            <p class="hero-awards__label" id="hero-awards-label">Najlepsza jakość <span>wg ZnanyLekarz.pl</span></p>
            <ul class="hero-awards__years" aria-labelledby="hero-awards-label" role="list">
              <li>2025</li>
              <li>2024</li>
            </ul>
          </div>
          <div class="hero-guziki" style="display:flex; flex-wrap:wrap; gap:12px; white-space:nowrap;">
            <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" class="cta-book-btn" onClick="{{ otworzKalendarz }}" size="lg" icon="calendar-check" hint-size="auto,56px">Umów wizytę online</x-import>
            <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" class="hero-phone-btn" aria-label="Zadzwoń do rejestracji, <?= CMK_TELEFON ?>" as="a" href="<?= CMK_TELEFON_HREF ?>" variant="onDark" size="lg" icon="phone" hint-size="auto,56px"><span class="hero-phone-label">Zadzwoń: <?= CMK_TELEFON ?></span></x-import>
          </div>
        </div>
      </div>
    </section>

    <section id="specjalizacje" aria-labelledby="spec-h" style="background:var(--white);">
      <div style="max-width:var(--container-max); margin:0 auto; padding:var(--section-y) var(--gutter);">
        <div class="spec-header-wrap">
          <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.SectionHeading" title="Wybierz specjalizację" lead="Poradnie dla dzieci i dorosłych oraz własna pracownia USG — wszystko pod jednym adresem." hint-size="100%,160px"></x-import>
          <div class="spec-slider-controls">
            <button type="button" class="spec-slider-btn spec-slider-btn--prev" aria-label="Poprzednie specjalizacje" onClick="{{ przewinSpecjalizacjeLewo }}">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            </button>
            <button type="button" class="spec-slider-btn spec-slider-btn--next" aria-label="Następne specjalizacje" onClick="{{ przewinSpecjalizacjePrawo }}">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </button>
          </div>
        </div>
        <div class="spec-swipe-indicator">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8l4 4-4 4M7 16l-4-4 4-4M21 12H3"/></svg>
          Przesuń, aby zobaczyć więcej
        </div>
        <svg aria-hidden="true" style="position:absolute; width:0; height:0; overflow:hidden;">
          <defs>
            <?php
            // Sprite budowany z ikon faktycznie uzywanych przez kafle na stronie glownej -
            // panel pozwala wybrac dowolna z 43 ikon w assets/specialties/, wiec sprite
            // musi je dociagac dynamicznie zamiast trzymac na sztywno w markupie.
            $ikonyDoWyswietlenia = [];
            foreach ($TRESC['specjalizacje'] as $s) {
                if (!empty($s['naStronieGlownej']) && !empty($s['ikona'])) $ikonyDoWyswietlenia[$s['ikona']] = true;
            }
            foreach (array_keys($ikonyDoWyswietlenia) as $ikonaId) {
                echo cmk_ikona_symbol($ikonaId);
            }
            ?>
          </defs>
        </svg>
        <?php cmk_ns_specjalizacje(array_values(array_filter($TRESC['specjalizacje'], fn($s) => !empty($s['naStronieGlownej'])))); ?>
        <div class="spec-grid">
          <sc-for list="{{ specjalizacje }}" as="s" hint-placeholder-count="3">
            <a href="specjalisci.php?spec={{ s.id }}" class="spec-card">
              <svg class="spec-card__art" aria-hidden="true" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon-{{ s.ikona }}"></use></svg>
              <span class="spec-card__icon" aria-hidden="true">
                <svg width="38" height="38" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><use href="#icon-{{ s.ikona }}"></use></svg>
              </span>
              <div class="spec-card__body">
                <span class="spec-card__title">{{ s.nazwa }}
                  <span class="spec-card__action" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                  </span>
                </span>
                <span class="spec-card__desc">{{ s.opis }}</span>
              </div>
            </a>
          </sc-for>
          <a href="specjalisci.php" class="spec-card spec-card--more">
            <span class="spec-card__icon" aria-hidden="true">
              <svg width="38" height="38" viewBox="0 0 38 38" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <rect x="6" y="6" width="10" height="10" rx="2"/><rect x="22" y="6" width="10" height="10" rx="2"/>
                <rect x="6" y="22" width="10" height="10" rx="2"/><rect x="22" y="22" width="10" height="10" rx="2"/>
              </svg>
            </span>
            <div class="spec-card__body">
              <span class="spec-card__title">Wszystkie specjalizacje
                <span class="spec-card__action" aria-hidden="true">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </span>
              </span>
              <span class="spec-card__desc">Kardiologia, USG i&nbsp;więcej</span>
            </div>
          </a>
        </div>
      </div>
    </section>

    <section class="visit-section" aria-labelledby="dlaczego-h">
      <div class="visit-layout">
        <header class="visit-heading">
          <h2 id="dlaczego-h">Jak wygląda wizyta?</h2>
          <p>Wizyty odbywają się przy ul. Kasprzaka 31 w Warszawie.</p>
        </header>
        <img src="uploads/doctor-patient.webp" alt="Lekarka Centrum Medycznego Kasprzaka rozmawia z pacjentem podczas konsultacji" class="visit-photo" width="2528" height="1686" loading="lazy">
        <ul class="visit-topics" role="list">
          <li>
            <h3>Umówienie wizyty</h3>
            <p>Wybierz dogodny termin online lub skontaktuj się z rejestracją telefonicznie.</p>
          </li>
          <li>
            <h3>Spotkanie ze specjalistą</h3>
            <p>W trakcie wizyty omówisz, co Cię sprowadza, i zadasz pytania.</p>
          </li>
          <li>
            <h3>Po wizycie</h3>
            <p>Jeśli potrzebujesz dalszych badań lub opieki, specjalista omówi z Tobą dostępne możliwości.</p>
          </li>
        </ul>
      </div>
    </section>

    <section id="zespol" aria-labelledby="zespol-h" style="background:var(--white);">
      <div style="max-width:var(--container-max); margin:0 auto; padding:var(--section-y) var(--gutter);">
        <div class="sekcja-z-linkiem">
          <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.SectionHeading" title="Specjaliści" lead="Doświadczeni lekarze specjaliści i diagności. Rzetelna wiedza medyczna, precyzyjna diagnostyka i czas poświęcony każdemu pacjentowi." hint-size="100%,160px"></x-import>
          <a class="link-sekcji" href="specjalisci.php">
            Zobacz wszystkich specjalistów
            <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19 19 5M5 5h14v14"/></svg>
          </a>
        </div>
        <?php cmk_ns_lekarze(array_values(array_filter($TRESC['lekarze'], fn($l) => !empty($l['naStronieGlownej']))), $TRESC['specjalizacje']); ?>
        <div class="zespol-siatka">
          <sc-for list="{{ lekarzeTeaser }}" as="l" hint-placeholder-count="4">
            <article class="zespol-karta">
              <div class="zespol-foto">
                <img src="{{ l.zdjecie }}" alt="{{ l.imie }}" style="display:block; width:100%; height:100%; object-fit:cover; object-position:center 15%;">
              </div>
              <div style="flex:1; display:flex; flex-direction:column; padding:18px 20px 20px;">
                <h3 class="zespol-imie">{{ l.imie }}</h3>
                <p class="zespol-specjalizacja">{{ l.podtytul }}</p>
                <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:auto; padding-top:14px; border-top:1px solid var(--border-subtle);">
                  <span style="font-size:14px; color:var(--text-muted);">Terminy online</span>
                  <button type="button" onClick="{{ l.otworzKalendarzDlaNiego }}" style="background:var(--blue-100); color:var(--blue-700); font-family:var(--font-display); font-weight:var(--weight-semibold); font-size:14px; padding:9px 16px; border-radius:var(--radius-control); border:none; cursor:pointer; white-space:nowrap;" style-hover="background:var(--blue-200);">Umów</button>
                </div>
              </div>
            </article>
          </sc-for>
        </div>
        <a class="link-sekcji zespol-wiecej" href="specjalisci.php">
          Zobacz wszystkich specjalistów
          <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19 19 5M5 5h14v14"/></svg>
        </a>
      </div>
    </section>

    <section id="opinie" class="reviews-section" aria-label="Opinie pacjentów">
      <div class="reviews-inner">
        <header class="sekcja-z-linkiem">
          <x-import id="opinie-h" component-from-global-scope="CMKasprzakaDesignSystem_10ef77.SectionHeading" title="Opinie pacjentów" lead="Dziękujemy, że piszecie o swoich wizytach. Dzięki Wam wiemy, co robimy dobrze i co warto poprawić." hint-size="100%,160px"></x-import>
          <div class="reviews-meta">
            <div class="reviews-sources">
              <!-- ID kotwicy jest używane przez opcjonalny widget opinii ZnanyLekarz. Atrybuty widgetu dodawaj wyłącznie jako kompletny zestaw z panelu. -->
              <a id="zl-opinie-anchor" class="reviews-source"
                 href="https://www.znanylekarz.pl/placowki/centrum-medyczne-kasprzaka#facility-opinion-stats"
                 target="_blank" rel="noopener noreferrer nofollow" aria-label="Opinie na ZnanyLekarz (otwiera się w nowej karcie)">
                <img src="uploads/znany-lekarz.webp" alt="" width="20" height="20">
                ZnanyLekarz <span aria-hidden="true">↗</span>
              </a>
              <a class="reviews-source" href="https://www.google.com/maps/search/?api=1&amp;query=Centrum%20Medyczne%20Kasprzaka%2C%20Marcina%20Kasprzaka%2031%2C%20Warszawa"
                 target="_blank" rel="noopener noreferrer" aria-label="Opinie w Google (otwiera się w nowej karcie)">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24">
                  <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                  <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                  <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                  <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                Google <span aria-hidden="true">↗</span>
              </a>
            </div>
            <p class="reviews-award">Wyróżnienie ZnanyLekarz „Najlepsza jakość” · 2025 i 2024</p>
          </div>
        </header>
        <?php cmk_ns_opinie(cmk_opinie()); ?>
        <div class="reviews-panel">
          <p class="reviews-swipe" aria-hidden="true">Przesuń, aby przeczytać drugą opinię <span>→</span></p>
          <div id="reviews-grid" class="{{ klasaListyOpinii }}" role="region" aria-label="Wybrane opinie pacjentów" tabindex="0">
            <sc-for list="{{ widoczneOpinie }}" as="opinia" hint-placeholder-count="2">
              <figure class="review">
                <p class="review-text">{{ opinia.tekst }}</p>
                <figcaption>
                  <strong>{{ opinia.autor }}</strong> · wizyta zweryfikowana<br>
                  {{ opinia.usluga }} · <time datetime="{{ opinia.data }}">{{ opinia.dataOpis }}</time><br>
                  {{ opinia.specjalista }}
                </figcaption>
              </figure>
            </sc-for>
          </div>
        </div>
      </div>
    </section>

    <sc-if value="{{ saAktualnosci }}">
      <section id="aktualnosci" aria-labelledby="aktualnosci-h">
        <div class="ak-wrap">
          <div class="ak-head">
            <h2 id="aktualnosci-h">Aktualności</h2>
            <a class="link-sekcji ak-all" href="aktualnosci.php" aria-label="Zobacz wszystkie aktualności">
              <span>Zobacz</span> wszystkie
              <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19 19 5M5 5h14v14"/></svg>
            </a>
          </div>
          <?php cmk_ns_aktualnosci(array_slice($TRESC['aktualnosci'], 0, 3)); ?>
          <div class="ak-list">
            <sc-for list="{{ aktualnosciTeaser }}" as="a" hint-placeholder-count="3">
              <a href="{{ a.href }}" class="ak-card {{ a.klasa }}">
                <div class="ak-copy">
                  <div class="ak-meta">{{ a.typEtykieta }}<sc-if value="{{ a.termin }}"><span class="ak-term">{{ a.termin }}</span></sc-if></div>
                  <h3>{{ a.tytul }}</h3>
                  <sc-if value="{{ a.glowny }}">
                    <span class="ak-cta">{{ a.link }}
                      <svg class="ak-arrow" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 19 19 5M5 5h14v14"/></svg>
                    </span>
                  </sc-if>
                </div>
                <sc-if value="{{ a.obraz }}">
                  <img class="ak-img {{ a.klasaObrazu }}" src="{{ a.obraz }}" alt="" loading="lazy">
                </sc-if>
                <sc-if value="{{ a.dzien }}">
                  <div class="ak-date"><b>{{ a.dzien }}</b>{{ a.miesiac }}</div>
                </sc-if>
                <sc-if value="{{ !a.glowny }}">
                  <svg class="ak-arrow" aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 19 19 5M5 5h14v14"/></svg>
                </sc-if>
              </a>
            </sc-for>
          </div>
        </div>
      </section>
    </sc-if>

    <section id="kontakt" aria-labelledby="info-h" style="background:var(--white);">
      <div style="max-width:var(--container-max); margin:0 auto; padding:var(--section-y) var(--gutter);">
        <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.SectionHeading" title="Praktyczne informacje" hint-size="100%,110px"></x-import>
        <div class="contact-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap:18px; margin-top:40px;">
          <!-- TODO: potwierdzić adres. Tu jest 01-211, a readme design systemu podaje "lok. U7, 01-255". -->
          <div style="background:var(--white); border:1px solid var(--border-subtle); border-radius:var(--radius-card); box-shadow:var(--shadow-xs); padding:26px;">
            <div style="font-family:var(--font-display); font-size:var(--text-eyebrow); font-weight:var(--weight-bold); letter-spacing:var(--tracking-eyebrow); text-transform:uppercase; color:var(--blue-600); margin-bottom:12px;">Adres</div>
            <p style="margin:0; font-size:var(--text-body-size); line-height:var(--leading-body); color:var(--navy-900);"><a href="https://www.google.com/maps/search/?api=1&amp;query=Centrum%20Medyczne%20Kasprzaka%2C%20Marcina%20Kasprzaka%2031%2C%20Warszawa" target="_blank" rel="noopener noreferrer" style="color:var(--navy-900); text-decoration:none;" style-hover="color:var(--blue-700); text-decoration:underline;">ul. Marcina Kasprzaka 31 lok. U7<br>01-211 Warszawa, Wola</a></p>
            <p style="margin:10px 0 0; font-size:var(--text-body-sm); line-height:var(--leading-body); color:var(--text-muted);">Wejście od strony ulicy, parter.</p>
          </div>
          <div style="background:var(--white); border:1px solid var(--border-subtle); border-radius:var(--radius-card); box-shadow:var(--shadow-xs); padding:26px;">
            <div style="font-family:var(--font-display); font-size:var(--text-eyebrow); font-weight:var(--weight-bold); letter-spacing:var(--tracking-eyebrow); text-transform:uppercase; color:var(--blue-600); margin-bottom:12px;">Godziny przyjęć</div>
            <p style="margin:0 0 14px; font-size:var(--text-body-size); line-height:var(--leading-body); color:var(--navy-900);"><?= CMK_GODZINY_PT ?><br><?= CMK_GODZINY_SOB ?><br>niedz. nieczynne</p>
            <span aria-live="polite" style="{{ statusStyl }}">
              <span aria-hidden="true" style="{{ statusKropka }}"></span>{{ statusOtwarcia }}
            </span>
          </div>
          <div style="background:var(--white); border:1px solid var(--border-subtle); border-radius:var(--radius-card); box-shadow:var(--shadow-xs); padding:26px; display:flex; flex-direction:column;">
            <div style="font-family:var(--font-display); font-size:var(--text-eyebrow); font-weight:var(--weight-bold); letter-spacing:var(--tracking-eyebrow); text-transform:uppercase; color:var(--blue-600); margin-bottom:12px;">Dojazd</div>
            <p style="margin:0 0 18px; font-size:var(--text-body-sm); line-height:var(--leading-body); color:var(--text-muted);">Tramwaj i autobus — przystanek przy ul. Kasprzaka. Parking dla pacjentów przed budynkiem.</p>
            <a href="https://www.google.com/maps/dir/?api=1&amp;destination=Centrum%20Medyczne%20Kasprzaka%2C%20Marcina%20Kasprzaka%2031%2C%20Warszawa" target="_blank" rel="noopener noreferrer" style="margin-top:auto; align-self:flex-start; display:inline-flex; align-items:center; gap:8px; min-height:44px; padding:10px 18px; border-radius:var(--radius-pill); background:var(--blue-100); color:var(--blue-700); font-family:var(--font-display); font-size:14px; font-weight:var(--weight-semibold); text-decoration:none; transition:var(--transition-control);" style-hover="background:var(--blue-200); text-decoration:none;">
              <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
              Wyznacz trasę
            </a>
          </div>
          <div style="background:var(--white); border:1px solid var(--border-subtle); border-radius:var(--radius-card); box-shadow:var(--shadow-xs); padding:26px;">
            <div style="font-family:var(--font-display); font-size:var(--text-eyebrow); font-weight:var(--weight-bold); letter-spacing:var(--tracking-eyebrow); text-transform:uppercase; color:var(--blue-600); margin-bottom:12px;">Rejestracja</div>
            <p style="margin:0 0 6px; font-size:var(--text-body-size);"><a href="tel:+48727500085" style="text-decoration:none;">727 500 085</a></p>
            <p style="margin:0; font-size:var(--text-body-size);"><a href="mailto:rejestracja@cmkasprzaka.pl" style="text-decoration:none; word-break:break-all;">rejestracja@cmkasprzaka.pl</a></p>
          </div>
        </div>

        <!-- Mapa doczytywana na klik: bez zgody użytkownika nie leci żadne żądanie do Google. -->
        <div class="mapa-karta" style="margin-top:18px;">
          <sc-if value="{{ mapaWlaczona }}" hint-placeholder-val="{{ false }}">
            <iframe src="https://www.google.com/maps?q=Centrum+Medyczne+Kasprzaka,+Marcina+Kasprzaka+31,+Warszawa&amp;output=embed" title="Mapa dojazdu — Centrum Medyczne Kasprzaka, ul. Marcina Kasprzaka 31 w Warszawie" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </sc-if>
          <sc-if value="{{ mapaWylaczona }}" hint-placeholder-val="{{ true }}">
            <div style="height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:14px; padding:32px 24px; text-align:center;">
              <span aria-hidden="true" style="display:grid; place-items:center; width:44px; height:44px; border-radius:var(--radius-md); background:var(--blue-050); color:var(--blue-600);">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
              </span>
              <p style="margin:0; font-family:var(--font-display); font-size:16.5px; font-weight:var(--weight-bold); color:var(--navy-900);">ul. Marcina Kasprzaka 31 lok. U7, Warszawa Wola</p>
              <button type="button" onClick="{{ wlaczMape }}" style="display:inline-flex; align-items:center; gap:8px; min-height:46px; padding:12px 22px; border-radius:var(--radius-control); border:none; background:var(--blue-600); color:var(--white); font-family:var(--font-display); font-size:15px; font-weight:var(--weight-semibold); cursor:pointer; transition:var(--transition-control);" style-hover="background:var(--blue-700);">Pokaż mapę Google</button>
              <p style="margin:0; max-width:420px; font-size:var(--text-caption); line-height:1.5; color:var(--text-muted);">Załadowanie mapy nawiąże połączenie z serwerami Google. Trasę wyznaczysz też bez ładowania mapy — przyciskiem „Wyznacz trasę”.</p>
            </div>
          </sc-if>
        </div>
      </div>
    </section>

    <section class="booking" aria-labelledby="cta-h" style="background:var(--surface-subtle);">
      <div style="max-width:var(--container-max); margin:0 auto; padding:var(--section-y) var(--gutter);">
        <div class="booking-panel" style="background:var(--gradient-hero); border-radius:28px; color:var(--white); padding:56px 48px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:28px;">
          <div style="max-width:600px;">
            <h2 id="cta-h" style="margin:0 0 12px; font-family:var(--font-display); font-size:var(--text-h2); font-weight:var(--weight-extrabold); letter-spacing:var(--tracking-display); line-height:var(--leading-heading); color:var(--white);">Wolne terminy widoczne online</h2>
            <p style="margin:0; font-size:var(--text-body-lg); line-height:var(--leading-body); color:rgba(255,255,255,.78);">Kalendarz wizyt prowadzimy w serwisie ZnanyLekarz. Można też umówić się telefonicznie w godzinach pracy recepcji.</p>
          </div>
          <div class="cta-guziki" style="display:flex; flex-wrap:wrap; gap:12px; white-space:nowrap;">
            <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" class="cta-book-btn" onClick="{{ otworzKalendarz }}" size="lg" icon="calendar-check" hint-size="auto,56px">Umów wizytę</x-import>
            <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" as="a" href="tel:+48727500085" variant="onDark" size="lg" icon="phone" hint-size="auto,56px"><?= cmk_tel_etykieta('Zadzwoń') ?></x-import>
          </div>
        </div>
      </div>
    </section>

  </main>

<?php cmk_stopka('index'); ?>

  <sc-if value="{{ pokazPasek }}" hint-placeholder-val="{{ false }}">
    <sc-if value="{{ fabMenuOtwarte }}">
      <div onClick="{{ closeFabMenu }}" aria-hidden="true" style="position:fixed; inset:0; z-index:55; background:rgba(255,255,255,.6); backdrop-filter:blur(4px); -webkit-backdrop-filter:blur(4px);"></div>
    </sc-if>
    <div role="region" aria-label="Szybki kontakt" style="position:fixed; right:20px; bottom:20px; z-index:60; display:flex; flex-direction:column; align-items:flex-end; gap:16px;">
      
      <sc-if value="{{ fabMenuOtwarte }}">
        <div style="display:flex; flex-direction:column; gap:12px; align-items:flex-end; animation:kalCardIn .2s ease-out both;">
          <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" as="a" href="tel:+48727500085" onClick="{{ closeFabMenu }}" variant="secondary" icon="phone" size="lg" style="box-shadow:var(--shadow-lg); min-width:180px; justify-content:center;" hint-size="auto,56px"><?= cmk_tel_etykieta('Zadzwoń') ?></x-import>
          <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" class="cta-book-btn" onClick="{{ otworzKalendarz }}" icon="calendar-check" size="lg" style="box-shadow:var(--shadow-lg); min-width:180px; justify-content:center;" hint-size="auto,56px">Umów wizytę</x-import>
        </div>
      </sc-if>
      
      <button type="button" onClick="{{ toggleFabMenu }}" aria-label="Opcje kontaktu" aria-expanded="{{ fabMenuOtwarte }}" style="width:64px; height:64px; border-radius:50%; background:var(--action-primary); color:var(--white); border:none; box-shadow:var(--shadow-lg); display:grid; place-items:center; cursor:pointer; transition:transform .2s;" style-hover="transform:scale(1.05);">
        <sc-if value="{{ !fabMenuOtwarte }}">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
        </sc-if>
        <sc-if value="{{ fabMenuOtwarte }}">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </sc-if>
      </button>
      
    </div>
  </sc-if>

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

  <sc-if value="{{ widgetLekarzaOtwarty }}" hint-placeholder-val="{{ false }}">
    <div class="kalendarz-overlay" role="dialog" aria-modal="true" aria-labelledby="widget-lekarza-h" onClick="{{ zamknijWidgetLekarza }}" style="position:fixed; inset:0; z-index:100; display:flex; align-items:center; justify-content:center; padding:20px; background:rgba(10,19,48,.6); backdrop-filter:blur(10px) saturate(140%); -webkit-backdrop-filter:blur(10px) saturate(140%);">
      <div class="kalendarz-card" onClick="{{ zatrzymaj }}" style="width:100%; max-width:560px; max-height:min(680px, 90vh); display:flex; flex-direction:column; background:var(--white); border-radius:var(--radius-lg); box-shadow:var(--shadow-lg); overflow:hidden; border-top:4px solid #00A99D;">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; padding:20px 24px; border-bottom:1px solid var(--border-subtle);">
          <div style="display:flex; align-items:center; gap:12px;">
            <img src="uploads/znany-lekarz.webp" alt="ZnanyLekarz.pl" style="width:32px; height:32px; border-radius:8px; flex-shrink:0; object-fit:contain;">
            <h2 id="widget-lekarza-h" style="margin:0; font-family:var(--font-display); font-size:20px; font-weight:var(--weight-extrabold); color:var(--navy-900);">ZnanyLekarz.pl</h2>
          </div>
          <button type="button" onClick="{{ zamknijWidgetLekarza }}" aria-label="Zamknij" style="flex-shrink:0; width:36px; height:36px; border-radius:var(--radius-pill); border:1px solid var(--border-subtle); background:var(--white); color:var(--navy-800); cursor:pointer; display:grid; place-items:center;" style-hover="background:#E6F5F3; color:#00A99D; border-color:#00A99D;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="6" y1="6" x2="18" y2="18"></line><line x1="18" y1="6" x2="6" y2="18"></line></svg>
          </button>
        </div>
        <div id="zl-lekarz-widget-slot" style="padding:24px; overflow-y:auto; min-height:320px;"></div>
        <div style="padding:16px 24px 24px; border-top:1px solid var(--border-subtle); display:flex; justify-content:flex-end;">
          <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" variant="secondary" onClick="{{ zamknijWidgetLekarza }}" hint-size="auto,46px">Zamknij</x-import>
        </div>
      </div>
    </div>
  </sc-if>

</div>

</x-dc>
<script type="text/x-dc" data-dc-script>
// Godziny przyjęć — jedyne źródło prawdy dla statusu "Otwarte teraz".
// Klucz to dzień tygodnia wg Date#getDay (0 = niedziela), wartość [godzina otwarcia, godzina zamknięcia].
const GODZINY = { 1: [8, 19], 2: [8, 19], 3: [8, 19], 4: [8, 19], 5: [8, 19], 6: [8, 13], 0: null };
// Z przyimkiem w tablicy, bo wtorek wymaga "we", a nie "w".
const DNI_KIEDY = ['w niedzielę', 'w poniedziałek', 'we wtorek', 'w środę', 'w czwartek', 'w piątek', 'w sobotę'];

// Treść wstrzyknięta przez PHP z data/*.json (patrz inc/tresc.php) — jedyne źródło prawdy,
// współdzielone z specjalisci.php.
const SPECJALIZACJE = window.TRESC.specjalizacje;
const LEKARZE = window.TRESC.lekarze;
// PHP odfiltrowuje wygasłe wpisy i umieszcza przypięte na początku.
const AKTUALNOSCI = window.TRESC.aktualnosci.slice(0, 3).map((a, i) => {
  const promocja = a.typ === 'promocja';
  const termin = promocja && a.dataDoOpis ? 'do ' + a.dataDoOpis : a.terminOpis;
  const obraz = a.okladka;
  const klasaObrazu = a.grafikaOkladki ? 'ak-img--grafika' : '';
  if (i > 0) return { ...a, glowny: false, klasa: 'ak-side', termin, obraz, klasaObrazu };

  const [dzien, miesiac, rok] = obraz ? [] : a.dataWydarzeniaOpis.split(' ');
  return {
    ...a,
    glowny: true,
    klasa: promocja ? 'ak-lead ak-poster' : 'ak-lead',
    obraz, klasaObrazu,
    dzien, miesiac,
    termin: dzien ? rok : termin,
    link: promocja ? 'Sprawdź ofertę' : 'Czytaj więcej'
  };
});

<?php readfile(__DIR__ . '/inc/terminy.js'); ?>
const OPINIE = <?= json_encode(cmk_opinie(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
<?php readfile(__DIR__ . '/inc/opinie.js'); ?>

class Component extends DCLogic {
  // "teraz" nie jest nigdzie czytane — służy wyłącznie za wyzwalacz przerysowania co minutę,
  // żeby renderVals policzył status otwarcia od nowa.
  state = {
    pokazPasek: false, szeroki: true, menuOtwarte: false, kalendarzOtwarty: false,
    widgetLekarzaOtwarty: false, mapaWlaczona: false, fabMenuOtwarte: false, teraz: Date.now(),
    indeksOpinii: 0, opinieZanikaja: false
  };
  kolejnoscOpinii = potasujOpinie(OPINIE);
  aktualizuj = () => {
    const waski = window.innerWidth < 1120;
    const next = waski && window.scrollY > 420;
    if (next !== this.state.pokazPasek || !waski !== this.state.szeroki) {
      this.setState({ pokazPasek: next, szeroki: !waski, ...(next ? {} : { fabMenuOtwarte: false }) });
    }
    if (window.innerWidth > 1120 && this.state.menuOtwarte) {
      this.setState({ menuOtwarte: false });
    }
  };
  wlaczMape = () => this.setState({ mapaWlaczona: true });

  // Czas liczony w strefie placówki, nie przeglądarki — inaczej pacjent spoza Polski zobaczy zły status.
  czasWarszawski() {
    const czesci = new Intl.DateTimeFormat('en-US', {
      timeZone: 'Europe/Warsaw', weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23'
    }).formatToParts(new Date());
    const pobierz = (t) => (czesci.find((c) => c.type === t) || {}).value;
    const dzien = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].indexOf(pobierz('weekday'));
    return { dzien, minuty: Number(pobierz('hour')) * 60 + Number(pobierz('minute')) };
  }
  statusOtwarcia() {
    const { dzien, minuty } = this.czasWarszawski();
    if (dzien < 0) return null;
    const dzis = GODZINY[dzien];
    if (dzis && minuty >= dzis[0] * 60 && minuty < dzis[1] * 60) {
      return { otwarte: true, tekst: 'Otwarte teraz — do ' + dzis[1] + ':00' };
    }
    if (dzis && minuty < dzis[0] * 60) {
      return { otwarte: false, tekst: 'Zamknięte — otwieramy dziś o ' + dzis[0] + ':00' };
    }
    for (let i = 1; i <= 7; i++) {
      const kolejny = (dzien + i) % 7;
      if (GODZINY[kolejny]) {
        const kiedy = i === 1 ? 'jutro' : DNI_KIEDY[kolejny];
        return { otwarte: false, tekst: 'Zamknięte — otwieramy ' + kiedy + ' o ' + GODZINY[kolejny][0] + ':00' };
      }
    }
    return null;
  }

  // Widget opinii montowany dopiero, gdy sekcja wjeżdża w viewport — wejście na stronę nie ciągnie JS-a strony trzeciej.
  zamontujWidgetOpinii = () => {
    const kotwica = document.getElementById('zl-opinie-anchor');
    if (!kotwica || this.widgetOpiniiZamontowany) return;
    // Bez wygenerowanego w panelu atrybutu data-zlw-type nie ma czego montować — zostaje link jako fallback.
    if (!kotwica.getAttribute('data-zlw-type')) return;
    this.widgetOpiniiZamontowany = true;
    const s = document.createElement('script');
    s.id = 'zl-opinie-widget';
    s.src = 'https://www.znanylekarz.pl/platform/js/widget.js';
    document.body.appendChild(s);
  };
  toggleMenu = () => this.setState({ menuOtwarte: !this.state.menuOtwarte });
  closeMenu = () => this.setState({ menuOtwarte: false });
  toggleFabMenu = () => this.setState({ fabMenuOtwarte: !this.state.fabMenuOtwarte });
  closeFabMenu = () => this.setState({ fabMenuOtwarte: false });
  // Ogolny kalendarz placowki - bez zadnej logiki per-lekarz, dokladnie jak przed
  // wprowadzeniem widgetow dla poszczegolnych lekarzy.
  otworzKalendarz = (e) => {
    if (e && e.preventDefault) e.preventDefault();
    document.body.style.overflow = 'hidden';
    this.setState({ kalendarzOtwarty: true, fabMenuOtwarte: false });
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
  otworzWidgetLekarza = (e, lekarz) => {
    if (e && e.preventDefault) e.preventDefault();
    document.body.style.overflow = 'hidden';
    this.setState({ widgetLekarzaOtwarty: true, fabMenuOtwarte: false });
    setTimeout(() => {
      const kontener = document.getElementById('zl-lekarz-widget-slot');
      if (kontener) cmkPokazTerminy(kontener, lekarz);
    }, 0);
  };
  zamknijWidgetLekarza = () => {
    document.body.style.overflow = '';
    this.setState({ widgetLekarzaOtwarty: false });
  };
  przewinSpecjalizacjeLewo = () => {
    const el = document.querySelector('.spec-grid');
    if (el) el.scrollBy({ left: -320, behavior: 'smooth' });
  };
  przewinSpecjalizacjePrawo = () => {
    const el = document.querySelector('.spec-grid');
    if (el) el.scrollBy({ left: 320, behavior: 'smooth' });
  };
  zmienPareOpinii = () => {
    const indeksOpinii = (this.state.indeksOpinii + 2) % this.kolejnoscOpinii.length;
    if (indeksOpinii === 0) {
      const ostatniaPara = this.kolejnoscOpinii.slice(-2);
      const [pierwsza, druga, ...pozostale] = potasujOpinie(OPINIE.filter((opinia) => !ostatniaPara.includes(opinia)));
      this.kolejnoscOpinii = [pierwsza, druga, ...potasujOpinie([...pozostale, ...ostatniaPara])];
    }
    this.setState({ indeksOpinii, opinieZanikaja: false }, () => {
      const lista = document.getElementById('reviews-grid');
      if (lista) lista.scrollLeft = 0;
    });
  };
  nastepneOpinie = () => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      this.zmienPareOpinii();
      return;
    }
    this.setState({ opinieZanikaja: true }, () => {
      this.przejscieOpinii = setTimeout(this.zmienPareOpinii, 650);
    });
  };
  zatrzymaj = (e) => { if (e && e.stopPropagation) e.stopPropagation(); };
  obslugaKlawiszy = (e) => {
    if (e.key === 'Escape' && this.state.kalendarzOtwarty) this.zamknijKalendarz();
    if (e.key === 'Escape' && this.state.widgetLekarzaOtwarty) this.zamknijWidgetLekarza();
  };
  componentDidMount() {
    this.aktualizuj();
    window.addEventListener('scroll', this.aktualizuj, { passive: true });
    window.addEventListener('resize', this.aktualizuj);
    window.addEventListener('keydown', this.obslugaKlawiszy);
    this.zegar = setInterval(() => this.setState({ teraz: Date.now() }), 60000);
    this.zegarOpinii = setInterval(this.nastepneOpinie, ODSTEP_ROTACJI_OPINII);
    setTimeout(() => {
      const sekcja = document.getElementById('opinie');
      if (!sekcja) return;
      if (!('IntersectionObserver' in window)) { this.zamontujWidgetOpinii(); return; }
      this.obserwatorOpinii = new IntersectionObserver((wpisy, obs) => {
        if (!wpisy.some((w) => w.isIntersecting)) return;
        obs.disconnect();
        this.obserwatorOpinii = null;
        this.zamontujWidgetOpinii();
      }, { rootMargin: '200px' });
      this.obserwatorOpinii.observe(sekcja);
    }, 0);
  }
  componentWillUnmount() {
    window.removeEventListener('scroll', this.aktualizuj);
    window.removeEventListener('resize', this.aktualizuj);
    window.removeEventListener('keydown', this.obslugaKlawiszy);
    if (this.zegar) clearInterval(this.zegar);
    if (this.obserwatorOpinii) this.obserwatorOpinii.disconnect();
    clearInterval(this.zegarOpinii);
    clearTimeout(this.przejscieOpinii);
    document.body.style.overflow = '';
  }
  renderVals() {
    const status = this.statusOtwarcia();
    const pigulka = 'display:inline-flex; align-items:center; gap:8px; padding:7px 14px; border-radius:var(--radius-pill); font-family:var(--font-display); font-size:13.5px; font-weight:var(--weight-semibold);';
    const kropka = 'width:8px; height:8px; border-radius:50%; flex-shrink:0; background:currentColor;';
    return {
      specjalizacje: SPECJALIZACJE.filter((s) => s.naStronieGlownej),
      widoczneOpinie: this.kolejnoscOpinii.slice(this.state.indeksOpinii, this.state.indeksOpinii + 2).map((opinia) => ({
        ...opinia, dataOpis: FORMAT_DATY_OPINII.format(new Date(opinia.data))
      })),
      klasaListyOpinii: this.state.opinieZanikaja ? 'reviews-grid reviews-grid--zanik' : 'reviews-grid',
      przewinSpecjalizacjeLewo: this.przewinSpecjalizacjeLewo,
      przewinSpecjalizacjePrawo: this.przewinSpecjalizacjePrawo,
      // Limit widocznych kart robi CSS (.zespol-siatka), nie JS - na desktopie siatka
      // pokazuje do 4 kart w jednym rzedzie, na mobile ukrywa 4. karte (zostaja 3),
      // zeby zaden rozmiar ekranu nie "dokladal" samotnego, niepelnego wiersza.
      lekarzeTeaser: LEKARZE.filter((l) => l.naStronieGlownej).map((l) => ({
        ...l,
        otworzKalendarzDlaNiego: (l.kalendarzZl || l.terminyCmk) ? (e) => this.otworzWidgetLekarza(e, l) : this.otworzKalendarz
      })),
      saAktualnosci: AKTUALNOSCI.length > 0,
      aktualnosciTeaser: AKTUALNOSCI,
      pokazPasek: this.state.pokazPasek,
      szeroki: this.state.szeroki,
      menuOtwarte: this.state.menuOtwarte,
      toggleMenu: this.toggleMenu,
      closeMenu: this.closeMenu,
      kalendarzOtwarty: this.state.kalendarzOtwarty,
      otworzKalendarz: this.otworzKalendarz,
      otworzKalendarzZMenu: this.otworzKalendarzZMenu,
      zamknijKalendarz: this.zamknijKalendarz,
      widgetLekarzaOtwarty: this.state.widgetLekarzaOtwarty,
      zamknijWidgetLekarza: this.zamknijWidgetLekarza,
      zatrzymaj: this.zatrzymaj,
      mapaWlaczona: this.state.mapaWlaczona,
      mapaWylaczona: !this.state.mapaWlaczona,
      wlaczMape: this.wlaczMape,
      fabMenuOtwarte: this.state.fabMenuOtwarte,
      toggleFabMenu: this.toggleFabMenu,
      closeFabMenu: this.closeFabMenu,
      statusOtwarcia: status ? status.tekst : '',
      statusStyl: status
        ? pigulka + (status.otwarte
            ? ' background:var(--success-100); color:var(--success-600);'
            : ' background:var(--grey-100); color:var(--grey-600);')
        : 'display:none;',
      statusKropka: kropka
    };
  }
}
</script>
</body>
</html>
