(() => {
  'use strict';
  const header = document.querySelector('[data-site-header]');
  const headerLogo = document.querySelector('[data-site-logo]');
  const agencySection = document.querySelector('#agence');
  const backToTop = document.querySelector('[data-back-to-top]');
  const footer = document.querySelector('.site-footer');
  const navigation = document.querySelector('#navigation-principale');
  const navLinks = [...document.querySelectorAll('.navbar .nav-link[href^="#"]')];
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const updateHeaderTheme = () => {
    if (!header || !agencySection) return;
    const becomesDark = window.scrollY + header.offsetHeight >= agencySection.offsetTop;
    header.classList.toggle('is-dark', becomesDark);
    if (headerLogo) headerLogo.src = becomesDark ? headerLogo.dataset.logoLight : headerLogo.dataset.logoDark;
  };
  const updateWidgetPosition = () => {
    if (!footer) return;
    const visibleFooterHeight = Math.max(0, window.innerHeight - footer.getBoundingClientRect().top);
    const offset = Math.ceil(visibleFooterHeight) + 'px';
    if (document.body.style.getPropertyValue('--visible-footer-height') !== offset) {
      document.body.style.setProperty('--visible-footer-height', offset);
    }
  };
  const updateScrollState = () => {
    updateWidgetPosition();
    header?.classList.toggle('is-scrolled', window.scrollY > 18);
    updateHeaderTheme();
    backToTop?.classList.toggle('is-visible', window.scrollY > 620);
  };
  updateScrollState();
  window.addEventListener('resize', updateWidgetPosition);
  window.addEventListener('pageshow', updateWidgetPosition);
  if (footer && 'ResizeObserver' in window) {
    new ResizeObserver(updateWidgetPosition).observe(document.body);
  }
  window.addEventListener('scroll', updateScrollState, { passive: true });
  navLinks.forEach((link) => link.addEventListener('click', () => { if (navigation?.classList.contains('show') && window.bootstrap) window.bootstrap.Collapse.getOrCreateInstance(navigation).hide(); }));
  const sections = navLinks.map((link) => document.querySelector(link.getAttribute('href'))).filter(Boolean);
  if ('IntersectionObserver' in window) { const observer = new IntersectionObserver((entries) => { const entry = entries.find((candidate) => candidate.isIntersecting); if (!entry) return; navLinks.forEach((link) => link.classList.toggle('active', link.getAttribute('href') === `#${entry.target.id}`)); }, { rootMargin: '-35% 0px -55% 0px', threshold: 0 }); sections.forEach((section) => observer.observe(section)); }
  document.querySelectorAll('[data-current-year]').forEach((node) => { node.textContent = String(new Date().getFullYear()); });
  const rotatingWord = document.querySelector('[data-rotator]'); const words = ['mieux pensés.', 'mieux construits.', 'mieux pilotés.']; let index = 0;
  if (rotatingWord && !reduceMotion) window.setInterval(() => { rotatingWord.classList.add('is-changing'); window.setTimeout(() => { index = (index + 1) % words.length; rotatingWord.textContent = words[index]; rotatingWord.classList.remove('is-changing'); }, 160); }, 3100);
})();
