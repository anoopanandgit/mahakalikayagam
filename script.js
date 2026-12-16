(() => {
  const loader = document.querySelector('.loader');
  const hideLoader = () => loader?.classList.add('hide');
  window.addEventListener('load', () => window.setTimeout(hideLoader, 450));
  window.setTimeout(hideLoader, 1800);

  const menuButton = document.querySelector('.menu-button');
  const nav = document.querySelector('.navigation');
  menuButton?.addEventListener('click', () => {
    const opened = nav.classList.toggle('open');
    menuButton.setAttribute('aria-expanded', String(opened));
    menuButton.setAttribute('aria-label', opened ? 'മെനു അടയ്ക്കുക' : 'മെനു തുറക്കുക');
  });
  nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    nav.classList.remove('open');
    menuButton?.setAttribute('aria-expanded', 'false');
  }));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      nav?.classList.remove('open');
      menuButton?.setAttribute('aria-expanded', 'false');
    }
  });

  // കൗണ്ട്ഡൗൺ: 2027 മേയ് 11, ഇന്ത്യൻ സമയം അർദ്ധരാത്രി.
  const eventStart = new Date('2027-05-11T00:00:00+05:30').getTime();
  const counter = {
    days: document.getElementById('days'),
    hours: document.getElementById('hours'),
    minutes: document.getElementById('minutes'),
    seconds: document.getElementById('seconds')
  };
  const updateCountdown = () => {
    const remaining = Math.max(0, eventStart - Date.now());
    const values = {
      days: Math.floor(remaining / 86400000),
      hours: Math.floor((remaining % 86400000) / 3600000),
      minutes: Math.floor((remaining % 3600000) / 60000),
      seconds: Math.floor((remaining % 60000) / 1000)
    };
    Object.entries(values).forEach(([key, value]) => {
      if (counter[key]) counter[key].textContent = key === 'days'
        ? String(value).padStart(3, '0')
        : String(value).padStart(2, '0');
    });
  };
  updateCountdown();
  window.setInterval(updateCountdown, 1000);

  // ഹീറോ ചിത്രത്തിന് മൗസ് ഉപകരണങ്ങളിൽ മാത്രം ലളിതമായ 3D പാരലാക്സ്.
  const hero = document.querySelector('.hero');
  const visual = document.querySelector('[data-tilt]');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (hero && visual && !reducedMotion && window.matchMedia('(pointer:fine)').matches) {
    hero.addEventListener('pointermove', event => {
      const rect = hero.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width - 0.5;
      const y = (event.clientY - rect.top) / rect.height - 0.5;
      visual.style.transform = `translate3d(${x * 11}px, ${y * 9}px, 0) rotateY(${x * 2.5}deg)`;
    });
    hero.addEventListener('pointerleave', () => {
      visual.style.transform = 'translate3d(0,0,0) rotateY(0)';
    });
  }

  // ഉള്ളടക്കം സ്ക്രീനിലേക്ക് വരുമ്പോൾ മൃദുവായി പ്രത്യക്ഷപ്പെടുന്നു.
  const targets = document.querySelectorAll(
    '.welcome-heading,.welcome-text,.facts-strip,.fire-copy,.meaning-copy,.devi-art,.ritual,.temple-copy,.gallery-grid figure,.invitation-content,.visit-copy,.map-card,.faq-list details'
  );
  targets.forEach(item => item.classList.add('reveal'));
  if ('IntersectionObserver' in window && !reducedMotion) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    targets.forEach(item => observer.observe(item));
  } else {
    targets.forEach(item => item.classList.add('visible'));
  }
})();