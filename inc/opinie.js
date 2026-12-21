// Opinie o wizytach w Centrum Medycznym Kasprzaka. Teksty zachowują pisownię autorów.
const OPINIE = [
  {
    autor: 'Dariusz',
    tekst: '„Bardzo dziękuję za profesjonalne podejście. Badanie Doppler wykonane skrupulatnie i drobiazgowo. Pani Doktor ma świetne podejście do pacjenta. Gorąco polecam!”',
    usluga: 'Badanie USG Doppler',
    specjalista: 'dr n. med. Dagmara Gralak-Łachowska',
    data: '2026-07-09'
  },
  {
    autor: 'A.O.',
    tekst: '„Wizyta odbyła się punktualnie, w miłej i spokojniej atmosferze, na wszystkie moje pytania i wątpliwości pani doktor udzieliła wyczerpującej odpowiedzi oraz dała zalecenia. Serdecznie polecam”',
    usluga: 'Konsultacja okulistyczna',
    specjalista: 'dr Anna Siniarska',
    data: '2026-06-27'
  },
  {
    autor: 'Kamil',
    tekst: '„Profesjonalne podejście wszystko bylo wyjaśnione bardzo przesympatyczna pani”',
    zrodlo: 'https://www.znanylekarz.pl/profil/dagmara-gralak-lachowska#profile-reviews',
    usluga: 'USG Doppler żył kończyn dolnych',
    specjalista: 'dr n. med. Dagmara Gralak-Łachowska',
    data: '2026-12-16'
  },
  {
    autor: 'Sz.W.',
    tekst: '„Wizyta odbyła się punktualnie, otrzymałem rzeczowe informacje i diagnozę. Bardzo dobry i konkretny lekarz . Masz problem z kolanem (jak u mnie) - zdecydowanie polecam tego lekarza.”',
    zrodlo: 'https://www.znanylekarz.pl/profil/sebastian-janiczek#profile-reviews',
    usluga: 'Konsultacja ortopedyczna',
    specjalista: 'lek. Sebastian Janiczek',
    data: '2026-12-08'
  },
  {
    autor: 'Anna',
    tekst: '„Bardzo miły Pan Doktor. Spokojnie zbadał wszystko i wytłumaczyl”',
    zrodlo: 'https://www.znanylekarz.pl/profil/radoslaw-pietrzak#profile-reviews',
    usluga: 'Konsultacja kardiologa dziecięcego',
    specjalista: 'dr hab. n. med. Radosław Pietrzak',
    data: '2026-12-05'
  },
  {
    autor: 'kk',
    tekst: '„Byłam dzisiaj na pierwszej wizycie i wyszłam bardzo zadowolona. Przebiegła sprawnie, wszystko zostało miło i jasno wyjaśnione. Polecam.”',
    zrodlo: 'https://www.znanylekarz.pl/placowki/centrum-medyczne-kasprzaka#facility-opinion-stats',
    usluga: 'USG piersi',
    specjalista: 'dr Sylwia Maria Szkudlińska-Pawlak',
    data: '2026-12-04'
  },
  {
    autor: 'A.K.',
    tekst: '„Przyszłam po poradę po złamaniu. Otrzymałam diagnozę i odpowiednie zalecenia. Polecam.”',
    zrodlo: 'https://www.znanylekarz.pl/profil/grzegorz-samul#profile-reviews',
    usluga: 'Konsultacja ortopedyczna',
    specjalista: 'lek. Grzegorz Samul',
    data: '2026-12-03'
  },
  {
    autor: 'Marcel',
    tekst: '„Bardzo dziękujemy za fachową pomoc w ciepłej i empatycznej atmosferze.”',
    zrodlo: 'https://www.znanylekarz.pl/profil/anna-balicka-3#profile-reviews',
    usluga: 'Konsultacja neurologopedyczna',
    specjalista: 'mgr Anna Balicka',
    data: '2026-01-09'
  },
  {
    autor: 'Patrycja',
    tekst: '„Bardzo empatyczny i konkretny lekarz. Dobre podejście do dziecka. Polecam”',
    zrodlo: 'https://www.znanylekarz.pl/profil/magdalena-katarzyna-szkilladz-skiba#profile-reviews',
    usluga: 'Konsultacja pediatryczna',
    specjalista: 'lek. Magdalena Katarzyna Szkiłłądź-Skiba',
    data: '2026-11-28'
  },
  {
    autor: 'Olga',
    tekst: '„Duże zaangażowanie ze strony p. Anny. Wiele wskazówek jak wspierać dziecko w domu.”',
    zrodlo: 'https://www.znanylekarz.pl/profil/anna-balicka-3#profile-reviews',
    usluga: 'Konsultacja neurologopedyczna',
    specjalista: 'mgr Anna Balicka',
    data: '2024-10-07'
  }
];

function potasujOpinie(opinie) {
  const kolejnosc = [...opinie];
  for (let i = kolejnosc.length - 1; i > 0; i--) {
    const losowy = Math.floor(Math.random() * (i + 1));
    [kolejnosc[i], kolejnosc[losowy]] = [kolejnosc[losowy], kolejnosc[i]];
  }
  return kolejnosc;
}

const FORMAT_DATY_OPINII = new Intl.DateTimeFormat('pl-PL', { dateStyle: 'long', timeZone: 'UTC' });
const ODSTEP_ROTACJI_OPINII = 20000;
