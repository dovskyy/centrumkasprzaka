<?php
$tokenPodgladu = '';
$konfiguracja = cmk_konfiguracja_zl($rekord);
if (isset($rekord['autoZl'])) {
    $tokenPodgladu = bin2hex(random_bytes(16));
    $_SESSION['zl'][$tokenPodgladu] = ['url' => $rekord['profilZl'], 'wynik' => $konfiguracja];
    $_SESSION['zl'] = array_slice($_SESSION['zl'], -20, null, true);
}
?>
<input type="hidden" name="tokenZl" id="tokenZl" value="<?= $tokenPodgladu ?>">
<button type="button" class="btn" id="sprawdzZl">Sprawdź profil</button>
<div id="wynikZl" role="status" style="margin:12px 0;overflow-wrap:anywhere;line-height:1.55"></div>
<button type="button" class="btn" id="podgladZl" hidden>Podgląd kalendarza</button>
<style><?php readfile(__DIR__ . '/../../inc/terminy.css'); ?></style>
<dialog id="oknoZl" style="width:min(640px,90vw);border:0;border-radius:16px;padding:20px;--blue-100:#e6f1ff;--blue-700:#124997;--radius-control:10px">
  <button type="button" class="btn" id="zamknijZl">Zamknij podgląd</button>
  <div id="kalendarzZl" style="margin-top:16px"></div>
</dialog>
<script>
(() => {
  <?php readfile(__DIR__ . '/../../inc/terminy.js'); ?>
  const pole = document.getElementById('profilZl');
  const token = document.getElementById('tokenZl');
  const sprawdz = document.getElementById('sprawdzZl');
  const wynik = document.getElementById('wynikZl');
  const podglad = document.getElementById('podgladZl');
  const okno = document.getElementById('oknoZl');
  const slot = document.getElementById('kalendarzZl');
  const id = <?= json_encode($rekord['id'] ?? '', JSON_HEX_TAG) ?>;
  let dane;
  function pokaz(info) {
    dane = info;
    wynik.replaceChildren();
    sprawdz.textContent = info.profil || info.blad ? 'Sprawdź ponownie' : 'Sprawdź profil';
    podglad.hidden = !(info.widget || info.adres);
    podglad.style.display = podglad.hidden ? 'none' : '';
    function wiersz(tekst, mocny = false) {
      const el = document.createElement(mocny ? 'strong' : 'div');
      el.textContent = tekst;
      wynik.append(el);
    }
    if (info.nazwa) wiersz(info.nazwa, true);
    for (const adres of info.placowki || []) {
      wiersz((adres.cmk ? 'Wybrano · ' : 'Pominięto · ') + adres.opis);
    }
    if (info.blad) wiersz(info.blad);
    if (info.profil && !info.adres) wiersz('Nie potwierdzono adresu CMK.');
    wiersz(info.widget ? 'Oryginalny kalendarz lekarza' : info.adres
      ? 'Indywidualne terminy tylko w CMK' : 'Po zapisaniu będzie dostępny kalendarz placówki CMK.', true);
  }
  pokaz(<?= json_encode($konfiguracja, JSON_HEX_TAG) ?>);
  if (pole.value.trim() && !token.value) {
    wynik.textContent = 'Sprawdź profil przed zapisaniem.';
    podglad.style.display = 'none';
  }
  pole.addEventListener('input', () => {
    token.value = '';
    podglad.style.display = 'none';
    wynik.textContent = pole.value.trim() ? 'Sprawdź profil przed zapisaniem.' : 'Konfiguracja automatyczna wyłączona.';
    sprawdz.textContent = 'Sprawdź profil';
  });
  sprawdz.onclick = async () => {
    if (!pole.value.trim()) {
      wynik.textContent = 'Najpierw wklej link do profilu lekarza.';
      pole.focus();
      return;
    }
    sprawdz.disabled = true;
    pole.readOnly = true;
    podglad.style.display = 'none';
    wynik.textContent = 'Sprawdzamy adresy…';
    token.value = '';
    try {
      const body = new URLSearchParams({profilZl: pole.value, csrf: pole.form.elements.csrf.value});
      const odpowiedz = await fetch('profil-zl.php', {method: 'POST', body});
      const info = await odpowiedz.json();
      token.value = info.token;
      pokaz(info);
    } catch {
      wynik.textContent = 'Nie udało się połączyć. Spróbuj ponownie.';
    } finally {
      sprawdz.disabled = false;
      pole.readOnly = false;
    }
  };
  document.getElementById('zamknijZl').onclick = () => okno.close();
  okno.onclose = () => slot.replaceChildren();
  podglad.onclick = () => {
    okno.showModal();
    if (dane.widget) {
      // Skrypt dostawcy nie powinien mieć dostępu do formularza administratora.
      const ramka = document.createElement('iframe');
      ramka.title = 'Podgląd kalendarza ZnanyLekarz';
      ramka.sandbox = 'allow-scripts allow-same-origin';
      ramka.style.cssText = 'width:100%;height:65vh;border:0';
      const profil = dane.widget.doctor;
      if (!/^[a-z0-9-]+$/.test(profil)) return;
      ramka.src = 'https://www.znanylekarz.pl/ajax/marketing/doctor/widget/big_with_calendar/' +
        profil + '/null?id=cmk-preview&opinion=false&hide_branding=true&saasonly=false';
      slot.replaceChildren(ramka);
      return;
    }
    const url = '../terminy.php?id=' + encodeURIComponent(id) + (token.value ? '&testZl=' + token.value : '');
    cmkPokazTerminy(slot, {imie: dane.nazwa || document.getElementById('imie').value, uslugiZl: dane.uslugi, kalendarzZl: dane.widget}, url);
  };
})();
</script>
