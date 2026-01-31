/**
 * Premium motion (GSAP + ScrollTrigger)
 * - Reveal animations
 * - Hero entrance
 * - Counters triggered on view
 *
 * No build tools required.
 */
(function () {
  if (!window.gsap || !window.ScrollTrigger) return;

  gsap.registerPlugin(ScrollTrigger);

  // Respect reduced motion
  const reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (reduceMotion) return;

  // Hero entrance
  gsap.from(".hero-title", { y: 18, opacity: 0, duration: 0.8, ease: "power2.out" });
  gsap.from(".hero-sub", { y: 14, opacity: 0, duration: 0.7, delay: 0.12, ease: "power2.out" });
  gsap.from(".hero-cta", { y: 10, opacity: 0, duration: 0.6, delay: 0.22, ease: "power2.out" });
  gsap.from(".hero-card", { y: 12, opacity: 0, duration: 0.7, delay: 0.18, ease: "power2.out" });

  // Animated logo (if present)
  const logo = document.querySelector('#logo');
  const brandText = document.querySelector('.brand-text');
  if (logo) {
    const ring = logo.querySelector('.logo-ring');
    const core = logo.querySelector('.logo-core');
    // stroke-draw the ring
    if (ring) {
      const length = ring.getTotalLength ? ring.getTotalLength() : 150;
      ring.style.strokeDasharray = length;
      ring.style.strokeDashoffset = length;
      gsap.to(ring, { strokeDashoffset: 0, duration: 0.9, ease: 'power2.out' });
    }
    // pop the core
    if (core) {
      gsap.fromTo(core, { scale: 0, transformOrigin: '50% 50%' }, { scale: 1, duration: 0.6, delay: 0.6, ease: 'back.out(1.4)' });
    }
    // reveal brand text
    if (brandText) {
      gsap.from(brandText, { opacity: 0, y: 6, duration: 0.6, delay: 0.95, ease: 'power2.out' });
    }
  }

  // Navbar scroll effect
  window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (navbar) {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
    }
  });

  // Reveal groups
  const revealUp = gsap.utils.toArray(".reveal-up");
  revealUp.forEach((el, i) => {
    gsap.from(el, {
      opacity: 0,
      y: 26,
      duration: 0.65,
      delay: i * 0.08,
      ease: "power2.out",
      scrollTrigger: { trigger: el, start: "top 85%", once: true },
    });
  });

  const revealScale = gsap.utils.toArray(".reveal-scale");
  revealScale.forEach((el) => {
    gsap.from(el, {
      opacity: 0,
      scale: 0.95,
      duration: 0.6,
      ease: "power2.out",
      scrollTrigger: { trigger: el, start: "top 88%", once: true },
    });
  });

  // Stagger section entrance
  const sections = gsap.utils.toArray("section");
  sections.forEach((section) => {
    gsap.from(section, {
      opacity: 0,
      y: 30,
      duration: 0.7,
      scrollTrigger: { trigger: section, start: "top 90%", once: true },
    });
  });

  // Counters (CountUp optional)
  const counterEls = document.querySelectorAll("[data-count]");
  counterEls.forEach((el) => {
    const end = Number(el.getAttribute("data-count") || "0");
    ScrollTrigger.create({
      trigger: el,
      start: "top 90%",
      once: true,
      onEnter: () => {
        if (window.countUp) {
          const counter = new countUp.CountUp(el, end, { duration: 1.6, separator: "," });
          if (!counter.error) counter.start();
          else el.textContent = String(end);
        } else {
          el.textContent = String(end);
        }
      },
    });
  });

  // Subtle parallax on hero background
  const hero = document.querySelector(".hero");
  if (hero) {
    gsap.to(hero, {
      backgroundPosition: "50% 30%",
      ease: "none",
      scrollTrigger: { trigger: hero, start: "top top", end: "bottom top", scrub: 0.4 },
    });
  }
})();
