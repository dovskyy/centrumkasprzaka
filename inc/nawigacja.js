(() => {
  const inicjalizuj = () => {
    const naglowek = document.querySelector('#dc-root .site-header');
    if (!naglowek) return false;

    const pasek = naglowek.querySelector('.nav-progress');
    const belka = naglowek.querySelector('.header-bar');
    const nawigacja = naglowek.querySelector('.nav-links');
    const wskaznik = nawigacja.querySelector('.nav-section-indicator');
    const menu = naglowek.querySelector('.mobile-menu');
    const przelacznik = naglowek.querySelector('.nav-toggle');
    const linkStrony = nawigacja.querySelector('[aria-current="page"]');
    const sekcje = [...nawigacja.querySelectorAll('a[href^="#"]')].map(link => {
      const href = link.getAttribute('href');
      return {
        sekcja: document.getElementById(href.slice(1)),
        link,
        linkMobilny: menu.querySelector(`a[href="${href}"]`)
      };
    }).filter(pozycja => pozycja.sekcja);
    const dokument = document.scrollingElement;
    let klatka = 0;
    let aktywnaSekcja;

    const aktualizujWskaznik = () => {
      if (!linkStrony) {
        const prog = belka.offsetHeight + Math.min(96, window.innerHeight * .15);
        const nowaSekcja = sekcje.findLast(({ sekcja }) => sekcja.getBoundingClientRect().top <= prog);
        if (nowaSekcja !== aktywnaSekcja) {
          aktywnaSekcja?.link.removeAttribute('aria-current');
          aktywnaSekcja?.linkMobilny?.removeAttribute('aria-current');
          nowaSekcja?.link.setAttribute('aria-current', 'location');
          nowaSekcja?.linkMobilny?.setAttribute('aria-current', 'location');
          aktywnaSekcja = nowaSekcja;
        }
      }

      const link = linkStrony || aktywnaSekcja?.link;
      wskaznik.style.setProperty('--indicator-opacity', link ? 1 : 0);
      if (!link || !link.offsetWidth) return;
      wskaznik.style.setProperty('--indicator-x', `${link.offsetLeft + 12}px`);
      wskaznik.style.setProperty('--indicator-y', `${link.offsetTop + link.offsetHeight - 6}px`);
      wskaznik.style.setProperty('--indicator-width', `${link.offsetWidth - 24}px`);
    };

    const menuOtwarte = () => przelacznik.getAttribute('aria-expanded') === 'true';
    const synchronizujMenu = () => { menu.inert = !menuOtwarte(); };
    const obserwatorMenu = new MutationObserver(synchronizujMenu);
    obserwatorMenu.observe(przelacznik, { attributes: true, attributeFilter: ['aria-expanded'] });
    synchronizujMenu();

    document.addEventListener('keydown', event => {
      if (event.key !== 'Escape' || event.defaultPrevented || !menuOtwarte()) return;
      przelacznik.click();
      przelacznik.focus({ preventScroll: true });
    });
    document.addEventListener('click', event => {
      if (menuOtwarte() && !naglowek.contains(event.target)) przelacznik.click();
    });
    window.matchMedia('(min-width: 1121px)').addEventListener('change', event => {
      if (event.matches && menuOtwarte()) przelacznik.click();
    });

    const aktualizuj = () => {
      klatka = 0;
      const pozycja = dokument.scrollTop;
      const zakres = dokument.scrollHeight - dokument.clientHeight;
      const postep = zakres > 0 ? Math.max(0, Math.min(1, pozycja / zakres)) : 0;
      aktualizujWskaznik();
      pasek.style.setProperty('--scroll-progress', postep);

      // Odstęp między progami zapobiega przełączaniu przy zmianie wysokości nagłówka.
      const prog = naglowek.classList.contains('is-compact') ? 48 : 96;
      naglowek.classList.toggle('is-compact', pozycja > prog);
    };

    const zaplanuj = () => {
      if (!klatka) klatka = requestAnimationFrame(aktualizuj);
    };

    window.addEventListener('scroll', zaplanuj, { passive: true });
    window.addEventListener('resize', zaplanuj);
    window.addEventListener('pageshow', zaplanuj);
    const obserwatorRozmiaru = new ResizeObserver(zaplanuj);
    [naglowek.parentElement, belka, nawigacja].forEach(element => obserwatorRozmiaru.observe(element));

    const elementyDoOdsloniecia = document.querySelectorAll('#dc-root [data-reveal]');
    if (elementyDoOdsloniecia.length && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      const obserwatorOdsloniecia = new IntersectionObserver((wpisy, obserwator) => {
        wpisy.forEach(({ target, isIntersecting }) => {
          if (!isIntersecting) return;
          target.classList.add('is-revealed');
          obserwator.unobserve(target);
        });
      }, { rootMargin: '0px 0px -24px' });
      elementyDoOdsloniecia.forEach(element => obserwatorOdsloniecia.observe(element));
    }

    // Pierwszą kotwicę odszukujemy po zastąpieniu szablonu przez Reacta.
    const fragment = window.location.hash;
    requestAnimationFrame(() => {
      if (fragment && fragment === window.location.hash) {
        let id = fragment.slice(1);
        try { id = decodeURIComponent(id); } catch {}
        document.getElementById(id)?.scrollIntoView({ block: 'start', behavior: 'instant' });
      }
      aktualizuj();
    });
    return true;
  };

  if (!inicjalizuj()) {
    const obserwator = new MutationObserver(() => {
      if (inicjalizuj()) obserwator.disconnect();
    });
    obserwator.observe(document.body, { childList: true, subtree: true });
  }
})();
