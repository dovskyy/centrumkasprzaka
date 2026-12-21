function cmkOryginalnyKalendarz(kontener, opcje) {
  const link = document.createElement('a');
  link.className = link.id = 'zl-url';
  link.href = 'https://www.znanylekarz.pl/profil/' + opcje.doctor;
  link.rel = 'nofollow';
  link.textContent = 'Umów wizytę w ZnanyLekarz';
  link.setAttribute('data-zlw-a11y-title', 'Kalendarz wizyt ZnanyLekarz');
  for (const [klucz, wartosc] of Object.entries(opcje)) {
    link.setAttribute('data-zlw-' + klucz, wartosc);
  }
  kontener.replaceChildren(link);
  document.getElementById('zl-widget-s')?.remove();
  const skrypt = document.createElement('script');
  skrypt.id = 'zl-widget-s';
  skrypt.src = 'https://platform.docplanner.com/js/widget.js';
  document.body.appendChild(skrypt);
}

async function cmkPokazTerminy(kontener, lekarz, podgladUrl) {
  if (lekarz.kalendarzZl) return cmkOryginalnyKalendarz(kontener, lekarz.kalendarzZl);
  const naglowek = document.createElement('strong');
  naglowek.textContent = lekarz.imie + ' · Centrum Medyczne Kasprzaka';
  const opis = document.createElement('p');
  opis.setAttribute('role', 'status');
  opis.style.cssText = 'font-size:14px;line-height:1.45;margin:8px 0;color:var(--text-muted,#546179)';
  opis.textContent = 'Sprawdzamy terminy…';
  const lista = document.createElement('div');
  lista.style.cssText = 'margin:14px 0 18px';
  const kontakt = document.createElement('div');
  kontakt.className = 'cmk-kontakt';
  const telefon = document.createElement('a');
  telefon.href = 'tel:+48727500085';
  telefon.className = 'cmk-tel';
  telefon.setAttribute('aria-label', 'Zadzwoń do recepcji, 727 500 085');
  telefon.innerHTML = '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path></svg><span class="cmk-numer">727 500 085</span><span class="cmk-dzwon">Zadzwoń</span>';
  const placowka = document.createElement('a');
  placowka.href = 'https://www.znanylekarz.pl/placowki/centrum-medyczne-kasprzaka';
  placowka.target = '_blank';
  placowka.rel = 'noopener noreferrer nofollow';
  placowka.className = 'cmk-placowka';
  placowka.setAttribute('aria-label', 'Kalendarz placówki CMK na ZnanyLekarz, otwiera się w nowej karcie');
  placowka.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-12 5 2 2 4-4"/></svg>Kalendarz placówki';
  const pytanie = document.createElement('strong');
  pytanie.textContent = 'Więcej terminów?';
  kontakt.append(pytanie, telefon, placowka);
  kontener.replaceChildren(naglowek, opis, lista, kontakt);
  try {
    const odpowiedz = await fetch(podgladUrl || ('terminy.php?id=' + encodeURIComponent(lekarz.id) + (new URLSearchParams(location.search).get('podglad') === '1' ? '&podglad=1' : '')));
    if (!odpowiedz.ok) throw new Error();
    const terminy = await odpowiedz.json();
    const uslugi = Object.entries(lekarz.uslugiZl || {}).filter(([kod]) => /^\d+$/.test(kod));
    if (!terminy.length || !uslugi.length) {
      opis.textContent = terminy.length
        ? 'Nie udało się potwierdzić usług tego specjalisty. Wybierz usługę w kalendarzu CMK.'
        : 'ZnanyLekarz nie pokazuje obecnie terminów online dla tego specjalisty w CMK. O dostępność zapytaj w rejestracji.';
      return;
    }
    const etykieta = document.createElement('label');
    etykieta.textContent = 'Rodzaj wizyty';
    etykieta.style.cssText = 'display:block;font-weight:600;margin:16px 0 8px';
    const wybor = document.createElement('select');
    wybor.style.cssText = 'display:block;width:100%;margin-top:6px;padding:12px;border:1px solid #bacadb;border-radius:10px;background:white;color:inherit;font:inherit;font-size:16px';
    wybor.add(new Option('Wybierz usługę', ''));
    for (const [kod, nazwa] of uslugi) wybor.add(new Option(nazwa, kod));
    etykieta.appendChild(wybor);
    opis.before(etykieta);
    const dzien = new Intl.DateTimeFormat('pl-PL', {
      timeZone: 'Europe/Warsaw', weekday: 'short', day: 'numeric', month: 'long'
    });
    const godzina = new Intl.DateTimeFormat('pl-PL', {
      timeZone: 'Europe/Warsaw',
      hour: '2-digit', minute: '2-digit'
    });
    terminy.sort((a, b) => Date.parse(a.czas) - Date.parse(b.czas));
    function aktualizuj() {
      lista.replaceChildren();
      lista.hidden = !wybor.value;
      opis.textContent = wybor.value
        ? 'Wybierz godzinę. Dostępność usługi potwierdzisz na ZnanyLekarz.'
        : 'Nie widzisz swojej usługi? Sprawdź kalendarz całej placówki poniżej.';
      if (!wybor.value) return;
      const wszystkie = cmkGodzinyUslugi(terminy, wybor.value);
      function linkTerminu(termin) {
        const link = document.createElement('a');
        link.href = termin.url + '/' + wybor.value;
        link.rel = 'noopener noreferrer nofollow';
        link.target = '_blank';
        link.textContent = godzina.format(new Date(termin.czas));
        link.className = 'cmk-godzina';
        link.setAttribute('aria-label', dzien.format(new Date(termin.czas)) + ', ' + link.textContent);
        return link;
      }
      const rozmiar = 12;
      let start = 0;
      const siatka = document.createElement('div');
      const pierwszaData = document.createElement('strong');
      pierwszaData.setAttribute('aria-live', 'polite');
      function strzalka(znak, etykieta, krok) {
        const przycisk = document.createElement('button');
        przycisk.type = 'button';
        przycisk.textContent = znak;
        przycisk.setAttribute('aria-label', etykieta);
        przycisk.onclick = () => {
          start += krok;
          pokazStrone();
        };
        return przycisk;
      }
      const wstecz = strzalka('‹', 'Poprzednie godziny', -rozmiar);
      const dalej = strzalka('›', 'Następne godziny', rozmiar);
      const naglowekDnia = document.createElement('div');
      naglowekDnia.className = 'cmk-dzien';
      naglowekDnia.appendChild(pierwszaData);
      lista.appendChild(naglowekDnia);
      if (wszystkie.length > rozmiar) {
        const strony = document.createElement('div');
        strony.className = 'cmk-strony';
        strony.append(wstecz, dalej);
        naglowekDnia.appendChild(strony);
      }
      lista.appendChild(siatka);
      function pokazStrone() {
        const koniec = Math.min(start + rozmiar, wszystkie.length);
        wstecz.disabled = start === 0;
        dalej.disabled = koniec === wszystkie.length;
        siatka.replaceChildren();
        let data, grupa;
        for (const termin of wszystkie.slice(start, koniec)) {
          const nowaData = termin.czas.slice(0, 10);
          if (data !== nowaData) {
            data = nowaData;
            const tytul = grupa ? document.createElement('strong') : pierwszaData;
            tytul.textContent = dzien.format(new Date(termin.czas));
            if (grupa) siatka.appendChild(tytul);
            grupa = document.createElement('div');
            grupa.className = 'cmk-godziny';
            siatka.appendChild(grupa);
          }
          grupa.appendChild(linkTerminu(termin));
        }
      }
      pokazStrone();
      if (!wszystkie.length) opis.textContent = 'Brak pełnego terminu dla tej usługi. Zapytaj w recepcji.';
    }
    wybor.onchange = aktualizuj;
    aktualizuj();
  } catch {
    opis.textContent = 'Nie udało się pobrać terminów. Sprawdź kalendarz CMK.';
  }
}

// Dla tych usług podgląd CMK zwraca każdą minutę wolnego okna.
// Wybieramy tylko pełne wizyty, bez dopisywania godzin spoza podglądu.
function cmkGodzinyUslugi(terminy, kod) {
  const minuty = {
    5415638: 15, // konsultacja pediatryczna online
    6550486: 20, // konsultacja pediatryczna
    6550530: 20, // dziecko chore – weekend
    6550538: 20, // bilans zdrowia
  }[kod];
  if (!minuty) return terminy;
  const wynik = [];
  let start = 0;
  while (start < terminy.length) {
    let koniec = start + 1;
    while (koniec < terminy.length &&
      Date.parse(terminy[koniec].czas) - Date.parse(terminy[koniec - 1].czas) === 60000) {
      koniec++;
    }
    for (let i = start; i + minuty <= koniec; i += minuty) wynik.push(terminy[i]);
    start = koniec;
  }
  return wynik;
}
