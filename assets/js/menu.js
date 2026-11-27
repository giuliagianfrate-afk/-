document.addEventListener('DOMContentLoaded', () => {
  const navigation = document.querySelector('#site-navigation');
  const toggle = navigation?.querySelector('.menu-toggle');
  const menu = navigation?.querySelector('.main-menu-container');

  if (!navigation || !toggle || !menu) {
    return;
  }

  const closeMenu = () => {
    navigation.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
  };

  toggle.addEventListener('click', () => {
    const isOpen = navigation.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(isOpen));
  });

  menu.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMenu);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeMenu();
      toggle.focus();
    }
  });

  window.addEventListener('resize', () => {
    if (window.matchMedia('(min-width: 768px)').matches) {
      closeMenu();
    }
  });

  const banner = document.querySelector('.banner');
  const bannerToggle = banner?.querySelector('.banner__menu-toggle');

  if (banner && bannerToggle) {
    const closeBanner = () => {
      banner.classList.remove('is-open');
      bannerToggle.setAttribute('aria-expanded', 'false');
    };

    bannerToggle.addEventListener('click', () => {
      const isOpen = banner.classList.toggle('is-open');
      bannerToggle.setAttribute('aria-expanded', String(isOpen));
    });

    banner.querySelectorAll('.banner__mobile-nav-link').forEach((link) => {
      link.addEventListener('click', closeBanner);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeBanner();
    });

    window.addEventListener('resize', () => {
      if (window.matchMedia('(min-width: 992px)').matches) closeBanner();
    });
  }
});
