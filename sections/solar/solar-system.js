(() => {
  const section = document.querySelector('#yagam-cosmos');
  if (!section) return;

  const toggle = section.querySelector('.cosmos-toggle');
  const label = toggle?.querySelector('.toggle-label');
  const icon = toggle?.querySelector('.toggle-icon');

  toggle?.addEventListener('click', () => {
    const paused = section.classList.toggle('is-paused');
    toggle.setAttribute('aria-pressed', String(paused));
    if (label) label.textContent = paused ? 'ആനിമേഷൻ ആരംഭിക്കുക' : 'ആനിമേഷൻ നിർത്തുക';
    if (icon) icon.textContent = paused ? '▶' : 'Ⅱ';
  });

  // Honour the visitor's reduced-motion preference.
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (reduceMotion.matches) {
    section.classList.add('is-paused');
    if (toggle) {
      toggle.setAttribute('aria-pressed', 'true');
      if (label) label.textContent = 'ആനിമേഷൻ ആരംഭിക്കുക';
      if (icon) icon.textContent = '▶';
    }
  }

  // Pause the planetary animation while the section is off-screen to save resources.
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        section.classList.toggle('is-offscreen', !entry.isIntersecting);
      });
    }, { threshold: 0.02 });
    observer.observe(section);
  }
})();