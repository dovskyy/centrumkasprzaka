// Dane opinii: inc/opinie.json (wstrzykiwane przez PHP jako OPINIE przed tym plikiem).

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
