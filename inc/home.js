(() => {
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  if (reduced.matches || !window.IntersectionObserver || !Element.prototype.animate) return;

  function init() {
    const main = document.querySelector('#dc-root #tresc');
    if (!main?.querySelector('.booking-panel')) return false;

    const pending = new Set();
    const running = new Set();
    const small = matchMedia('(max-width:800px)');
    let cardsStart = 0;

    function play(el, from, to, delay, duration) {
      const animation = el.animate([from,to], {
        duration, delay, easing:'cubic-bezier(.2,.7,.25,1)', fill:'backwards'
      });
      running.add(animation);
      animation.onfinish = animation.oncancel = () => running.delete(animation);
    }

    function show(el) {
      observer.unobserve(el);
      pending.delete(el);
      el.removeAttribute('data-pending');
    }

    const observer = new IntersectionObserver(entries => {
      const groups = new Map();
      for (const {target:el,isIntersecting,boundingClientRect} of entries) {
        if (!isIntersecting || !pending.has(el)) continue;
        show(el);
        if (boundingClientRect.top < 72 || el.matches(':focus-within')) continue;

        const order = groups.get(el.parentElement) || 0;
        groups.set(el.parentElement,order+1);
        let delay = Math.min(order,3) * (small.matches ? 50 : 85);
        if (el.matches('.spec-header-wrap')) {
          cardsStart = performance.now() + 350;
          play(el,{opacity:0},{opacity:1},0,440);
        } else if (el.matches('.visit-layout')) {
          play(el,{opacity:0},{opacity:1},0,600);
        } else if (el.matches('h2,.mapa-karta')) {
          play(el,{clipPath:'inset(0 0 95% 0)',translate:'0 18px'},
            {clipPath:'inset(0 0 0% 0)',translate:'0 0'},delay,880);
        } else {
          const card = el.matches('.spec-card');
          if (card) delay = Math.max(0,cardsStart-performance.now()) + order * 125;
          play(el,{opacity:0,translate:card || small.matches ? '0 12px' : '0 24px'},
            {opacity:1,translate:'0 0'},delay,card ? 620 : 740);
        }
        const photo = el.querySelector('.zespol-foto,.ak-img');
        if (photo) {
          play(photo,{clipPath:'inset(0 0 42% 0)'},{clipPath:'inset(0 0 0% 0)'},delay,950);
          play(photo.querySelector('img') || photo,{transform:'scale(1.09)'},{transform:'scale(1)'},delay,1150);
        }
      }
    });

    // Prepare below-fold content before it can enter the viewport. Never
    // hide already visible content on a deep link or restored scroll position.
    const intro = document.documentElement.classList.contains('intro-wait');
    const targets = main.querySelectorAll([
      '.spec-header-wrap','.spec-card','.visit-layout','#zespol h2','#opinie h2',
      '#aktualnosci h2','#kontakt h2','.zespol-karta','.review','.ak-card',
      '.contact-grid > div','.mapa-karta','.booking-panel'
    ].join(','));
    for (const el of targets) {
      if (intro || el.getBoundingClientRect().top >= innerHeight) pending.add(el);
    }
    pending.forEach(el => el.setAttribute('data-pending',''));

    function start() {
      pending.forEach(el => observer.observe(el));
    }
    if (intro) document.addEventListener('cmk:home-start',start,{once:true});
    else start();

    main.addEventListener('focusin',event => {
      const target = event.target.closest('[data-pending]');
      if (target) show(target);
      running.forEach(a => {
        if (a.effect.target.contains(event.target)) a.cancel();
      });
    });
    reduced.addEventListener('change',() => {
      observer.disconnect();
      pending.forEach(show);
      running.forEach(a => a.cancel());
    },{once:true});
    return true;
  }

  // support.js mounts the homepage asynchronously.
  if (!init()) {
    const mount = new MutationObserver(() => { if (init()) mount.disconnect(); });
    mount.observe(document.body,{subtree:true,childList:true});
  }
})();
