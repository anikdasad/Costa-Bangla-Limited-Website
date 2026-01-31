/**
 * Lightweight animations (no build tools)
 * - AOS for scroll animations
 * - CountUp for counters
 * - Theme toggle
 */
(function () {
  // Theme Toggle
  const themeToggle = document.getElementById('themeToggle');
  const themeIcon = document.getElementById('themeIcon');
  const html = document.documentElement;
  
  function updateThemeIcon(theme) {
    if (themeIcon) {
      themeIcon.textContent = theme === 'dark' ? '☀️' : '🌙';
    }
  }
  
  // Load saved theme or use system preference
  const savedTheme = localStorage.getItem('theme');
  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  const initialTheme = savedTheme || (prefersDark ? 'dark' : 'light');
  
  // Set initial theme
  html.setAttribute('data-theme', initialTheme);
  html.setAttribute('data-bs-theme', initialTheme);
  updateThemeIcon(initialTheme);
  
  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const currentTheme = html.getAttribute('data-theme');
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      html.setAttribute('data-theme', newTheme);
      html.setAttribute('data-bs-theme', newTheme);
      localStorage.setItem('theme', newTheme);
      updateThemeIcon(newTheme);
      console.log('Theme changed to:', newTheme);
    });
  }

  // AOS
  if (window.AOS) {
    AOS.init({ duration: 750, once: true, offset: 80, easing: "ease-out" });
  }

  // CountUp
  if (window.countUp) {
    document.querySelectorAll("[data-count]").forEach((el) => {
      const end = Number(el.getAttribute("data-count") || "0");
      const counter = new countUp.CountUp(el, end, { duration: 1.8, separator: "," });
      if (!counter.error) counter.start();
    });
  }

  // Swiper (optional)
  if (window.Swiper) {
    document.querySelectorAll(".swiper").forEach((el) => {
      new Swiper(el, {
        loop: true,
        autoplay: { delay: 2600, disableOnInteraction: false },
        speed: 650,
        slidesPerView: 1,
      });
    });
  }
})();
