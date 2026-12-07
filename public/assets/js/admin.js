import { animate, inView, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.18.2/+esm";

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const isPos = document.body.dataset.noLenis === 'true';

if (!reduced && !isPos) {
  const lenis = new Lenis({ duration: 1.05, smoothWheel: true });
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add(time => lenis.raf(time * 1000));
  gsap.ticker.lagSmoothing(0);
  document.querySelectorAll('a[href^="#"]').forEach(link => link.addEventListener('click', event => {
    event.preventDefault();
    lenis.scrollTo(link.getAttribute('href'), { offset: -84 });
  }));
}

if (!reduced) {
  gsap.registerPlugin(ScrollTrigger);

  document.querySelectorAll('.top-title h1,.admin-content h2,.admin-content h3').forEach(title => {
    const text = title.textContent.trim();
    if (!text) return;
    title.setAttribute('aria-label', text);
    title.replaceChildren(...text.split(/\s+/).flatMap((word, index, words) => {
      const mask = document.createElement('span');
      const inner = document.createElement('span');
      mask.className = 'w-mask';
      inner.className = 'w';
      inner.textContent = word;
      inner.setAttribute('aria-hidden', 'true');
      mask.append(inner);
      return index < words.length - 1 ? [mask, document.createTextNode(' ')] : [mask];
    }));
    gsap.fromTo(title.querySelectorAll('.w'),
      { yPercent: 110, opacity: 0 },
      { yPercent: 0, opacity: 1, ease: 'power3.out', stagger: 0.1,
        scrollTrigger: { trigger: title, start: 'top 90%', end: 'top 55%', scrub: 0.5 } });
  });

  document.querySelectorAll('[data-card-grid]').forEach(grid => {
    const cards = grid.querySelectorAll('[data-card]');
    if (!cards.length) return;
    inView(grid, () => animate(cards,
      { opacity: [0, 1], y: [30, 0], scale: [0.98, 1] },
      { duration: 0.5, delay: stagger(0.055), ease: [0.22, 1, 0.36, 1] }),
    { amount: 0.08 });
  });

  document.querySelectorAll('.admin-content>.panel:not(.pos-catalog):not(.pos-checkout-panel)').forEach(panel => {
    inView(panel, () => animate(panel, { opacity: [0, 1], y: [18, 0] }, { duration: 0.45, ease: [0.22, 1, 0.36, 1] }), { amount: 0.05 });
  });

  document.querySelectorAll('[data-card]').forEach(card => {
    card.addEventListener('pointerenter', () => animate(card, { y: -3 }, { duration: 0.2 }));
    card.addEventListener('pointerleave', () => animate(card, { y: 0 }, { duration: 0.25 }));
    card.addEventListener('pointerdown', () => animate(card, { scale: 0.985 }, { duration: 0.1 }));
    card.addEventListener('pointerup', () => animate(card, { scale: 1 }, { duration: 0.15 }));
  });

  window.addEventListener('load', () => ScrollTrigger.refresh());
  document.fonts.ready.then(() => ScrollTrigger.refresh());
}
