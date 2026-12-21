<?php
require_once __DIR__ . '/inc/tresc.php'; require_once __DIR__ . '/inc/uklad.php'; require_once __DIR__ . '/inc/seo.php';
$TRESC = cmk_tresc();

// Strona renderuje sie po stronie klienta, wiec Google/scraper Facebooka widza tylko to,
// co jest w tym prawdziwym <head> - <helmet> w <x-dc> ponizej przetwarza dopiero przegladarka.
$slug = isset($_GET['post']) ? (string) $_GET['post'] : '';
$wpisPhp = null;
if ($slug !== '') {
    foreach ($TRESC['aktualnosci'] as $a) {
        if ($a['id'] === $slug) { $wpisPhp = $a; break; }
    }
    if ($wpisPhp === null) http_response_code(404); // martwy link po wygasłej/usunietej promocji
}

$seoOpisListy = 'Aktualności, ogłoszenia i promocje Centrum Medycznego Kasprzaka przy ul. Kasprzaka 31 w Warszawie.';
if ($wpisPhp !== null) {
    $seo = [
        'tytul' => $wpisPhp['tytul'] . ' — Centrum Medyczne Kasprzaka',
        'opis' => $wpisPhp['zajawka'] !== '' ? $wpisPhp['zajawka'] : $seoOpisListy,
        'sciezka' => $wpisPhp['href'],
        'typ' => 'article',
        'obrazek' => $wpisPhp['okladka'] ?? CMK_OG_OBRAZEK,
        'schema' => [
            cmk_schema_klinika($TRESC),
            cmk_schema_wpis($wpisPhp),
            cmk_schema_okruszki([['Aktualności', 'aktualnosci.php'], [$wpisPhp['tytul'], $wpisPhp['href']]]),
        ],
    ];
} else {
    $seo = [
        'tytul' => 'Aktualności — Centrum Medyczne Kasprzaka, Warszawa Wola',
        'opis' => $seoOpisListy,
        'sciezka' => 'aktualnosci.php',
        // Nieistniejacy wpis (404) nie powinien trafic do indeksu.
        'noindex' => $slug !== '',
        'schema' => [cmk_schema_klinika($TRESC), cmk_schema_okruszki([['Aktualności', 'aktualnosci.php']])],
    ];
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" sizes="32x32" href="uploads/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="192x192" href="uploads/favicon-192x192.png">
<link rel="apple-touch-icon" href="uploads/favicon-180x180.png">
<?php cmk_seo_head($seo); ?>
<script>window.TRESC = <?= json_encode($TRESC, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
<script src="./support.js"></script>
<?php cmk_nawigacja_js(); ?>
<?php cmk_czcionki(); ?>
<?php if (!$wpisPhp): ?>
<style>
  :root{--font-logo:"Oswald","Segoe UI",system-ui,sans-serif;}
  #intro-reveal{position:fixed;inset:0;z-index:9999;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:18px;background:linear-gradient(120deg,#0e1a3c 0%,#16265c 48%,#1d4ed8 100%);animation:introOverlayOut var(--intro-duration,2s) ease forwards;}
  #intro-reveal .intro-reveal__mark{position:relative;width:120px;height:120px;display:flex;align-items:center;justify-content:center;}
  #intro-reveal .intro-reveal__ring{position:absolute;width:120px;height:120px;border-radius:50%;border:1px solid rgba(255,255,255,.35);opacity:0;transform:scale(.3);animation:introRing .9s cubic-bezier(.16,1,.3,1) .05s forwards;}
  #intro-reveal .intro-reveal__logo{position:relative;width:96px;height:96px;opacity:0;transform:scale(.72);filter:drop-shadow(0 12px 30px rgba(0,0,0,.35));animation:introLogoIn .7s cubic-bezier(.16,1,.3,1) .15s forwards;}
  #intro-reveal .intro-reveal__text{opacity:0;transform:translateY(8px);font-family:var(--font-logo,inherit);font-weight:300;text-transform:uppercase;font-size:26px;line-height:1.15;letter-spacing:.02em;color:#fff;text-align:center;animation:introTextIn .6s ease .5s forwards;}
  @keyframes introLogoIn{0%{opacity:0;transform:scale(.72);}65%{opacity:1;transform:scale(1.08);}100%{opacity:1;transform:scale(1);}}
  @keyframes introRing{0%{opacity:.6;transform:scale(.3);}70%{opacity:0;transform:scale(1.7);}100%{opacity:0;transform:scale(1.7);}}
  @keyframes introTextIn{0%{opacity:0;transform:translateY(8px);}100%{opacity:1;transform:translateY(0);}}
  @keyframes introOverlayOut{0%,62%{opacity:1;visibility:visible;pointer-events:auto;}93%{opacity:0;visibility:visible;pointer-events:none;}100%{opacity:0;visibility:hidden;pointer-events:none;}}
  html.intro-active,html.intro-active body{overflow:hidden;}
  @media (prefers-reduced-motion: reduce){#intro-reveal{display:none !important;}}
</style>
<script>
(function(){
  if(window.location.hash || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  try{
    var firstRun = !localStorage.getItem('cmkIntroSeenEver');
    if(firstRun) localStorage.setItem('cmkIntroSeenEver','1');
    document.documentElement.style.setProperty('--intro-duration', (2 + (firstRun ? 0.5 : 0)) + 's');
  }catch(e){}
  document.documentElement.classList.add('intro-active');
})();
</script>
<?php endif; ?>
</head>
<body>
<?php if (!$wpisPhp): ?>
<div id="intro-reveal" aria-hidden="true">
  <div class="intro-reveal__mark">
    <div class="intro-reveal__ring"></div>
    <img src="uploads/assets-1786096163757-0x49.webp" alt="" class="intro-reveal__logo" width="96" height="96">
  </div>
  <div class="intro-reveal__text">Centrum Medyczne<br><span style="font-weight:200;">Kasprzaka</span></div>
</div>
<script>
(function(){
  var el = document.getElementById('intro-reveal');
  if(!el) return;
  if(!document.documentElement.classList.contains('intro-active')){ el.remove(); return; }
  el.addEventListener('animationend', function(e){
    if(e.target !== el) return;
    document.documentElement.classList.remove('intro-active');
    el.remove();
  });
})();
</script>
<?php endif; ?>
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

  @keyframes kalOverlayIn { from { opacity:0; } to { opacity:1; } }
  @keyframes kalCardIn { from { opacity:0; transform:translateY(22px) scale(.95); } to { opacity:1; transform:translateY(0) scale(1); } }
  .kalendarz-overlay { animation:kalOverlayIn .22s ease both; }
  .kalendarz-card { animation:kalCardIn .38s cubic-bezier(.16,1,.3,1) both; }
  @media (prefers-reduced-motion: reduce) {
    .kalendarz-overlay, .kalendarz-card { animation:none; }
  }

  .wpis-strona { background:var(--navy-050); }
  .wpis-uklad { max-width:var(--container-max); margin:auto; padding:24px var(--gutter) clamp(36px,6vw,80px); }
  .wpis-powrot {
    display:inline-flex; align-items:center; gap:8px; min-height:44px; margin-bottom:12px;
    color:var(--blue-700); font:var(--weight-semibold) 15px var(--font-display);
  }
  .wpis-kolumny { display:grid; grid-template-columns:minmax(0,1fr) minmax(230px,26%); gap:clamp(16px,2.4vw,32px); align-items:start; }
  .wpis-kolumny--sam { grid-template-columns:minmax(0,900px); }
  .wpis-karta {
    padding:clamp(26px,3vw,42px) clamp(26px,4vw,54px); border:1px solid var(--border-subtle); border-radius:var(--radius-xl);
    background:var(--white); box-shadow:var(--shadow-xs);
  }
  .wpis-naglowek { display:flex; align-items:center; gap:clamp(12px,3vw,32px); }
  .wpis-naglowek > div { flex:1; min-width:0; }
  .wpis-meta { display:flex; align-items:center; gap:6px 12px; flex-wrap:wrap; margin-bottom:14px; font-size:14px; color:var(--text-muted); }
  .wpis-karta h1 {
    margin:0; font-size:clamp(29px,3.8vw,52px); font-weight:var(--weight-semibold);
    line-height:1.12; text-wrap:pretty; overflow-wrap:anywhere;
  }
  .wpis-grafika { flex:none; width:clamp(60px,10vw,128px); height:auto; }
  .wpis-cta { margin-top:26px; }
  .wpis-sasiedzi { display:grid; gap:10px; }
  .wpis-sasiedzi h2 { margin:2px 0; font-size:20px; }
  .wpis-skrot {
    display:grid; grid-template-columns:minmax(0,1fr) auto; gap:6px 12px; align-items:center;
    padding:16px; border:1px solid var(--border-subtle); border-radius:var(--radius-card);
    background:var(--white); color:var(--navy-900);
  }
  .wpis-skrot:hover { border-color:var(--blue-200); }
  .wpis-skrot small { grid-column:1/-1; color:var(--text-muted); font-size:13px; }
  .wpis-skrot strong { font:var(--weight-semibold) 16px/1.35 var(--font-display); overflow-wrap:anywhere; }
  .wpis-skrot svg { color:var(--blue-700); }
  .wpis-galeria { display:grid; grid-template-columns:1fr; gap:12px; margin-top:28px; }
  .wpis-galeria img { display:block; width:100%; object-fit:cover; border-radius:var(--radius-card); }
  .wpis-galeria.promocja img, .miniatura.promocja { object-fit:contain; }
  .miniatura { display:block; width:96px; height:96px; object-fit:cover; border-radius:var(--radius-md); }
  .miniatura--grafika { padding:4px; background:var(--blue-050); }
  .wpis-galeria:not(.wpis-galeria-2):not(.wpis-galeria-3plus) img { max-height:460px; }
  .wpis-galeria-2 { grid-template-columns:repeat(2,minmax(0,1fr)); }
  .wpis-galeria-2 img { height:280px; }
  .wpis-galeria-3plus { grid-template-columns:repeat(auto-fit, minmax(min(100%,200px),1fr)); }
  .wpis-galeria-3plus img { height:220px; }
  .wpis-galeria-3plus img:first-child { grid-column:1 / -1; height:340px; }
  @media (max-width:820px) {
    .wpis-kolumny { grid-template-columns:minmax(0,1fr); }
  }
  @media (max-width:560px) {
    .wpis-uklad { padding-top:12px; }
    .wpis-karta { padding:20px; }
    .wpis-galeria-2, .wpis-galeria-3plus { grid-template-columns:1fr; }
    .wpis-galeria-2 img, .wpis-galeria-3plus img:first-child { height:220px; }
    .miniatura { width:56px; height:56px; }
  }

  /* Animacja jak w kaflach specjalizacji na stronie glownej (.spec-card w index.php). */
  .ak-wpis {
    display:block; padding:24px; border:1px solid var(--border-subtle); border-radius:var(--radius-card);
    background:var(--surface-card); box-shadow:var(--shadow-xs); transition:var(--transition-control);
  }
  .ak-wpis:is(:hover,:focus-visible) { text-decoration:none; border-color:var(--blue-600); box-shadow:0 7px 14px rgba(14,26,60,.10); }
  .miniatura--grafika { transition:transform .35s ease; }
  @media (prefers-reduced-motion:no-preference) {
    .ak-wpis:is(:hover,:focus-visible) { transform:translateY(-3px); }
    .ak-wpis:is(:hover,:focus-visible) .miniatura--grafika { transform:rotate(-6deg) scale(1.07); }
  }

  .ak-filtry { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:32px; }
  .ak-filtr { padding:9px 16px; border-radius:var(--radius-control); font-family:var(--font-display); font-size:14px; font-weight:var(--weight-medium); cursor:pointer; transition:var(--transition-control); }

  #wpis-tresc {
    display:flex; flex-direction:column; gap:16px; margin-top:24px;
    font-size:clamp(17px,1.5vw,19px); line-height:1.65; color:var(--navy-800); overflow-wrap:anywhere;
  }
  #wpis-tresc p { margin:0; }
  #wpis-tresc > p:first-child { font-size:clamp(18px,1.8vw,22px); font-weight:var(--weight-medium); color:var(--navy-900); }
  #wpis-tresc h2 { margin:8px 0 0; font-size:clamp(20px,2vw,26px); color:var(--navy-900); }
  #wpis-tresc ul { margin:0; padding-left:22px; display:flex; flex-direction:column; gap:6px; }
  #wpis-tresc strong { font-weight:var(--weight-semibold); color:var(--navy-900); }
  #wpis-tresc a { color:var(--blue-600); text-decoration:underline; }
</style>
</helmet>

<div lang="pl" style="min-height:100vh; background:var(--white);">

<?php cmk_naglowek('aktualnosci'); ?>

  <main>

    <?php if ($wpisPhp): ?>
    <div class="wpis-strona">
      <div class="wpis-uklad">
        <a class="wpis-powrot" href="aktualnosci.php">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m7 7-7-7 7-7"/></svg>
          Wszystkie aktualności
        </a>
        <div class="wpis-kolumny {{ wpisUklad }}">
          <article class="wpis-karta" aria-labelledby="tytul">
            <header class="wpis-naglowek">
              <div>
                <div class="wpis-meta">
                  <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Badge" tone="{{ wpis.typTone }}">{{ wpis.typEtykieta }}</x-import>
                  <sc-if value="{{ wpis.terminOpis }}"><span>{{ wpis.terminOpis }}</span></sc-if>
                  <sc-if value="{{ wpis.dataDoOpis }}"><span>Ważne do {{ wpis.dataDoOpis }}</span></sc-if>
                </div>
                <h1 id="tytul"><?= cmk_h($wpisPhp['tytul']) ?></h1>
              </div>
              <?php if ($wpisPhp['grafikaOkladki']): ?>
                <img class="wpis-grafika" src="<?= cmk_h($wpisPhp['okladka']) ?>" width="128" height="128" alt="">
              <?php endif; ?>
            </header>

            <?php cmk_ns_wpis($wpisPhp); ?>
            <sc-if value="{{ wpis.trescHtml }}">
              <div id="wpis-tresc"></div>
            </sc-if>

            <sc-if value="{{ wpis.ctaUrl }}">
              <div class="wpis-cta">
                <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Button" as="a" href="{{ wpis.ctaUrl }}" icon-after="chevron-right" hint-size="auto,46px">{{ wpisCtaEtykieta }}</x-import>
              </div>
            </sc-if>

            <sc-if value="{{ wpisMaZdjecia }}">
              <div class="wpis-galeria {{ wpis.typ }} {{ wpisGaleriaKlasa }}">
                <sc-for list="{{ wpis.zdjecia }}" as="src" hint-placeholder-count="1">
                  <img src="{{ src }}" alt="" loading="lazy">
                </sc-for>
              </div>
            </sc-if>
          </article>

          <sc-if value="{{ wpisMaSasiadow }}">
            <nav class="wpis-sasiedzi" aria-labelledby="wpis-sasiedzi-h">
              <h2 id="wpis-sasiedzi-h">Inne aktualności</h2>
              <sc-for list="{{ wpisSasiedzi }}" as="a" hint-placeholder-count="2">
                <a class="wpis-skrot" href="{{ a.href }}">
                  <small>{{ a.typEtykieta }}</small>
                  <strong>{{ a.tytul }}</strong>
                  <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19 19 5M5 5h14v14"/></svg>
                </a>
              </sc-for>
            </nav>
          </sc-if>
        </div>
      </div>
    </div>
    <?php else: ?>
      <section aria-labelledby="tytul" style="background:var(--gradient-hero); color:var(--white);">
        <div style="max-width:var(--container-max); margin:0 auto; padding:var(--section-y-tight) var(--gutter);">
          <nav aria-label="Ścieżka" style="display:flex; align-items:center; gap:8px; font-size:14px; color:rgba(255,255,255,.66); margin-bottom:20px;">
            <a href="index.php" style="color:rgba(255,255,255,.82); text-decoration:none;">Strona główna</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page" style="color:var(--white);">Aktualności</span>
          </nav>
          <h1 id="tytul" style="margin:0; font-size:var(--text-display-2); font-weight:var(--weight-semibold); color:var(--white);">Aktualności</h1>
        </div>
      </section>

      <section aria-labelledby="lista-h" style="background:var(--white);">
        <div style="max-width:800px; margin:0 auto; padding:var(--section-y-tight) var(--gutter) var(--section-y);">
          <h2 id="lista-h" style="position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0 0 0 0);">Lista aktualności</h2>

          <sc-if value="{{ pokazFiltry }}">
            <div class="ak-filtry">
              <sc-for list="{{ filtry }}" as="f" hint-placeholder-count="3">
                <button type="button" class="ak-filtr" onClick="{{ f.wybierz }}" style="{{ f.styl }}">{{ f.etykieta }}</button>
              </sc-for>
            </div>
          </sc-if>

          <sc-if value="{{ brakAktualnosci }}">
            <p style="margin:0; font-size:var(--text-body-size); color:var(--text-muted);">Na razie nie mamy żadnych ogłoszeń — zaglądaj tu od czasu do czasu.</p>
          </sc-if>
          <sc-if value="{{ brakWynikowFiltra }}">
            <p style="margin:0; font-size:var(--text-body-size); color:var(--text-muted);">Brak wpisów w tej kategorii.</p>
          </sc-if>

          <?php cmk_ns_aktualnosci($TRESC['aktualnosci']); ?>
          <sc-if value="{{ pokazListe }}">
            <div style="display:flex; flex-direction:column; gap:18px;">
              <sc-for list="{{ aktualnosciWidoczne }}" as="a" hint-placeholder-count="3">
                <a href="{{ a.href }}" class="ak-wpis">
                    <div style="display:flex; gap:18px; align-items:flex-start;">
                      <sc-if value="{{ a.okladka }}">
                        <div style="position:relative; flex-shrink:0;">
                          <img src="{{ a.okladka }}" alt="" loading="lazy" class="miniatura {{ a.typ }} {{ a.klasaMiniatury }}">
                          <sc-if value="{{ a.wiecejZdjec }}">
                            <span style="position:absolute; right:4px; bottom:4px; padding:2px 6px; border-radius:var(--radius-pill); background:rgba(14,26,60,.72); color:var(--white); font-size:11px; font-weight:var(--weight-semibold);">{{ a.wiecejZdjec }}</span>
                          </sc-if>
                        </div>
                      </sc-if>
                      <div style="min-width:0;">
                        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:8px;">
                          <x-import component-from-global-scope="CMKasprzakaDesignSystem_10ef77.Badge" tone="{{ a.typTone }}">{{ a.typEtykieta }}</x-import>
                          <span style="font-size:13px; color:var(--text-muted);">{{ a.terminOpis }}</span>
                        </div>
                        <h3 style="margin:0 0 8px; font-family:var(--font-display); font-size:19px; font-weight:var(--weight-bold); color:var(--navy-900);">{{ a.tytul }}</h3>
                        <p style="margin:0; font-size:14.5px; line-height:1.6; color:var(--text-muted);">{{ a.zajawka }}</p>
                      </div>
                    </div>
                </a>
              </sc-for>
            </div>
          </sc-if>
        </div>
      </section>
    <?php endif; ?>

  </main>

<?php cmk_stopka('aktualnosci'); ?>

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
// Treść wstrzyknięta przez PHP z data/aktualnosci.json, juz znormalizowana i posortowana
// (patrz inc/aktualnosci.php: cmk_normalizuj_aktualnosci) - zero duplikowania tej logiki tutaj.
const AKTUALNOSCI = window.TRESC.aktualnosci;

// Kolejnosc i etykiety filtrow w archiwum; TYP_TONE steruje kolorem Badge (patrz DS Badge.jsx).
const TYP_KOLEJNOSC = ['promocja', 'aktualnosc', 'wydarzenie'];
const TYP_FILTR_ETYKIETA = { promocja: 'Promocje', aktualnosc: 'Aktualności', wydarzenie: 'Wydarzenia' };
const TYP_TONE = { promocja: 'brand', wydarzenie: 'teal', aktualnosc: 'neutral' };

function chipStyl(aktywny) {
  return 'border:1px solid ' + (aktywny ? 'var(--blue-600)' : 'var(--border-default)')
    + '; background:' + (aktywny ? 'var(--blue-600)' : 'var(--white)')
    + '; color:' + (aktywny ? 'var(--white)' : 'var(--navy-800)') + ';';
}

class Component extends DCLogic {
  state = { menuOtwarte: false, kalendarzOtwarty: false, filtr: 'wszystkie' };

  toggleMenu = () => this.setState({ menuOtwarte: !this.state.menuOtwarte });
  closeMenu = () => this.setState({ menuOtwarte: false });
  ustawFiltr = (kod) => this.setState({ filtr: kod });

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

    // Tresc wpisu jest juz bezpiecznym HTML-em wyliczonym przez cmk_tresc_html() w PHP
    // (patrz inc/aktualnosci.php) - wstrzykujemy go przez innerHTML zamiast sc-for po akapitach,
    // zeby ##/**/list/link renderowaly sie jako prawdziwe znaczniki. Ten sam wzorzec co
    // wstrzykiwanie widgetu ZnanyLekarz w specjalisci.php (runtime dc nie ma dyrektywy raw-HTML).
    const idZUrl = new URLSearchParams(location.search).get('post');
    const wpisZrodlo = idZUrl ? AKTUALNOSCI.find(a => a.id === idZUrl) : null;
    const kontenerTresci = document.getElementById('wpis-tresc');
    if (wpisZrodlo && kontenerTresci) kontenerTresci.innerHTML = wpisZrodlo.trescHtml || '';
  }
  componentWillUnmount() {
    window.removeEventListener('keydown', this.obslugaKlawiszy);
    document.body.style.overflow = '';
  }

  renderVals() {
    const idZUrl = new URLSearchParams(location.search).get('post');
    const wpisZrodlo = idZUrl ? AKTUALNOSCI.find(a => a.id === idZUrl) : null;

    const wspolne = {
      menuOtwarte: this.state.menuOtwarte, toggleMenu: this.toggleMenu, closeMenu: this.closeMenu,
      kalendarzOtwarty: this.state.kalendarzOtwarty,
      otworzKalendarz: this.otworzKalendarz,
      otworzKalendarzZMenu: this.otworzKalendarzZMenu,
      zamknijKalendarz: this.zamknijKalendarz,
      zatrzymaj: this.zatrzymaj
    };

    if (wpisZrodlo) {
      const n = wpisZrodlo.zdjecia.length;
      const indeks = AKTUALNOSCI.indexOf(wpisZrodlo);
      const sasiedzi = [AKTUALNOSCI[indeks - 1], AKTUALNOSCI[indeks + 1]].filter(Boolean);
      return {
        ...wspolne,
        wpis: { ...wpisZrodlo, typTone: TYP_TONE[wpisZrodlo.typ] || 'neutral' },
        wpisMaZdjecia: n > 0,
        wpisGaleriaKlasa: n === 2 ? 'wpis-galeria-2' : (n >= 3 ? 'wpis-galeria-3plus' : ''),
        wpisCtaEtykieta: wpisZrodlo.ctaEtykieta || 'Dowiedz się więcej',
        wpisSasiedzi: sasiedzi,
        wpisMaSasiadow: sasiedzi.length > 0,
        wpisUklad: sasiedzi.length ? '' : 'wpis-kolumny--sam'
      };
    }

    const typyObecne = TYP_KOLEJNOSC.filter(typ => AKTUALNOSCI.some(a => a.typ === typ));
    const filtry = [{ kod: 'wszystkie', etykieta: 'Wszystkie' }]
      .concat(typyObecne.map(typ => ({ kod: typ, etykieta: TYP_FILTR_ETYKIETA[typ] })))
      .map(f => ({ ...f, wybierz: () => this.ustawFiltr(f.kod), styl: chipStyl(f.kod === this.state.filtr) }));

    const aktualnosciWidoczne = AKTUALNOSCI
      .filter(a => this.state.filtr === 'wszystkie' || a.typ === this.state.filtr)
      .map(a => ({
        ...a,
        typTone: TYP_TONE[a.typ] || 'neutral',
        klasaMiniatury: a.grafikaOkladki ? 'miniatura--grafika' : '',
        wiecejZdjec: a.zdjecia.length > 1 ? ('+' + (a.zdjecia.length - 1)) : ''
      }));

    return {
      ...wspolne,
      pokazFiltry: typyObecne.length > 1,
      filtry,
      aktualnosciWidoczne,
      pokazListe: aktualnosciWidoczne.length > 0,
      brakAktualnosci: AKTUALNOSCI.length === 0,
      brakWynikowFiltra: AKTUALNOSCI.length > 0 && aktualnosciWidoczne.length === 0
    };
  }
}
</script>
</body>
</html>
