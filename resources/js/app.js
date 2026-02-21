import.meta.glob([
  '../images/**',
  '../fonts/**',
]);

/**
 * Sticky Header
 */
function initHeader() {
  const header = document.querySelector('[data-header]');
  if (!header) return;

  const onScroll = () => {
    header.classList.toggle('scrolled', window.scrollY > 20);
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

/**
 * Mobile Navigation
 */
function initMobileNav() {
  const toggle = document.querySelector('[data-mobile-toggle]');
  const nav = document.querySelector('[data-mobile-nav]');
  if (!toggle || !nav) return;

  const hamburger = toggle.querySelector('.hamburger-icon');
  const close = toggle.querySelector('.close-icon');

  toggle.addEventListener('click', () => {
    const isOpen = !nav.classList.contains('hidden');

    nav.classList.toggle('hidden');
    hamburger?.classList.toggle('hidden');
    close?.classList.toggle('hidden');

    toggle.setAttribute('aria-expanded', String(!isOpen));
  });

  // Close on escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !nav.classList.contains('hidden')) {
      nav.classList.add('hidden');
      hamburger?.classList.remove('hidden');
      close?.classList.add('hidden');
      toggle.setAttribute('aria-expanded', 'false');
    }
  });
}

/**
 * FAQ Accordion
 */
function initFaq() {
  document.querySelectorAll('[data-faq]').forEach((faq) => {
    faq.querySelectorAll('[data-faq-item]').forEach((item) => {
      const toggleBtn = item.querySelector('[data-faq-toggle]');
      const content = item.querySelector('[data-faq-content]');
      if (!toggleBtn || !content) return;

      toggleBtn.addEventListener('click', () => {
        const isOpen = item.classList.contains('active');

        // Close all siblings
        faq.querySelectorAll('[data-faq-item].active').forEach((openItem) => {
          if (openItem !== item) {
            openItem.classList.remove('active');
            const openContent = openItem.querySelector('[data-faq-content]');
            if (openContent) {
              openContent.classList.add('hidden');
              openContent.style.maxHeight = null;
            }
            const openToggle = openItem.querySelector('[data-faq-toggle]');
            openToggle?.setAttribute('aria-expanded', 'false');
          }
        });

        // Toggle current
        item.classList.toggle('active', !isOpen);
        toggleBtn.setAttribute('aria-expanded', String(!isOpen));

        if (!isOpen) {
          content.classList.remove('hidden');
          content.style.maxHeight = content.scrollHeight + 'px';
        } else {
          content.style.maxHeight = null;
          setTimeout(() => content.classList.add('hidden'), 300);
        }
      });
    });
  });
}

/**
 * Scroll animations (Intersection Observer)
 */
function initScrollAnimations() {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('animate-in');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
  );

  document.querySelectorAll('[data-animate]').forEach((el) => {
    observer.observe(el);
  });
}

/**
 * Smooth scroll for anchor links
 */
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const targetId = anchor.getAttribute('href');
      if (targetId === '#') return;

      const target = document.querySelector(targetId);
      if (!target) return;

      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth' });
    });
  });
}

// Init all
document.addEventListener('DOMContentLoaded', () => {
  initHeader();
  initMobileNav();
  initFaq();
  initScrollAnimations();
  initSmoothScroll();
});
