import { animate, inView, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.18.2/+esm";

if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) document.documentElement.classList.remove('js');

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (!reduced && window.Lenis) {
  const lenis = new Lenis({duration:1.15,smoothWheel:true});
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add(t => lenis.raf(t*1000));
  gsap.ticker.lagSmoothing(0);
  window.lenis = lenis;
  document.querySelectorAll('a[href^="#"]').forEach(a=>a.addEventListener('click',e=>{
    e.preventDefault(); lenis.scrollTo(a.getAttribute('href'),{offset:-80});
  }));
}
const mobileMenu=document.querySelector('.mobile-menu');
mobileMenu?.addEventListener('click',()=>{
  const links=document.querySelector('.site-links');
  const open=links?.classList.toggle('open')??false;
  mobileMenu.setAttribute('aria-expanded',String(open));
});
document.querySelectorAll('.site-links a').forEach(link=>link.addEventListener('click',()=>{
  document.querySelector('.site-links')?.classList.remove('open');
  mobileMenu?.setAttribute('aria-expanded','false');
}));

function splitWords(el) {
  const textNodes=[];
  const walk=n=>{if(n.nodeType===3){if(n.nodeValue) textNodes.push(n);}else n.childNodes.forEach(walk)};
  walk(el);
  const original=el.innerText.trim().replace(/\s+/g,' '); el.setAttribute('aria-label',original); el.setAttribute('aria-hidden','false');
  textNodes.forEach(node=>{
    const grand=node.parentElement;
    const gradient=grand && grand.classList.contains('text-gradient');
    const frag=document.createDocumentFragment();
    for(const token of node.nodeValue.match(/\S+|\s+/g)||[]){
      if(/^\s+$/.test(token)){frag.appendChild(document.createTextNode(token));continue}
      const mask=document.createElement('span'); mask.className='w-mask';
      const w=document.createElement('span'); w.className='w'+(gradient?' text-gradient':''); w.textContent=token;
      w.setAttribute('aria-hidden','true'); mask.appendChild(w); frag.appendChild(mask);
    }
    node.replaceWith(frag);
  });
  return [...el.querySelectorAll('.w')];
}

if (!reduced) {
  gsap.registerPlugin(ScrollTrigger);
  const heroWords=splitWords(document.querySelector('[data-hero-title]'));
  gsap.from(heroWords,{yPercent:115,opacity:0,duration:.8,stagger:.08,ease:'power3.out'});
  document.querySelectorAll('[data-split-title]').forEach(h=>{
    const words=splitWords(h);
    gsap.fromTo(words,
      {yPercent:115,opacity:0},
      {yPercent:0,opacity:1,duration:.65,ease:'power3.out',stagger:.12,
        scrollTrigger:{trigger:h,start:'top 92%',once:true}}
    );
  });
  ScrollTrigger.create({start:50,onToggle:self=>document.querySelector('.navbar')?.classList.toggle('scrolled',self.isActive)});
  gsap.to('.progress-bar',{scaleX:1,ease:'none',scrollTrigger:{start:0,end:'max',scrub:true}});
  const parallax = gsap.matchMedia();
  parallax.add('(min-width:821px)',()=>{
    gsap.timeline({
      scrollTrigger:{
        trigger:'.hero-section',
        start:'top top',
        end:'bottom top',
        scrub:1
      }
    })
      .to('[data-hero-background]',{y:-42,ease:'none'},0)
      .to('[data-hero-text]',{y:72,ease:'none'},0)
      .to('[data-hero-foreground]',{y:118,ease:'none'},0);
  });
  document.querySelectorAll('[data-label],.section-kicker').forEach(label=>{
    gsap.from(label,{y:14,opacity:0,duration:.55,ease:'power2.out',scrollTrigger:{trigger:label,start:'top 92%',once:true}});
  });
  document.querySelectorAll('[data-card-grid]').forEach(grid=>{
    const cards=grid.querySelectorAll('[data-card]');
    inView(grid,()=>animate(cards,{opacity:[0,1],y:[48,0],scale:[0.96,1]},{duration:.6,delay:stagger(.07),ease:[.22,1,.36,1]}),{amount:.15});
  });
  document.querySelectorAll('[data-card] .card-face').forEach(el=>{
    el.addEventListener('pointerenter',()=>animate(el,{y:-6,scale:1.02},{duration:.25}));
    el.addEventListener('pointerleave',()=>animate(el,{y:0,scale:1},{duration:.35}));
    el.addEventListener('pointerdown',()=>animate(el,{scale:.97},{duration:.1}));
    el.addEventListener('pointerup',()=>animate(el,{scale:1.02},{duration:.2}));
    el.addEventListener('pointercancel',()=>animate(el,{y:0,scale:1},{duration:.2}));
  });
  window.addEventListener('load',()=>ScrollTrigger.refresh());
  document.fonts.ready.then(()=>ScrollTrigger.refresh());
}
