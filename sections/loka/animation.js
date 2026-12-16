(() => {
  const scene = document.getElementById('posterScene');
  const field = document.getElementById('leafField');
  const button = document.getElementById('motionToggle');
  if (!scene || !field) return;

  // Scatter individual leaves over the tree canopy and foreground, with varied timing.
  const count = window.matchMedia('(max-width: 600px)').matches ? 10 : 18;
  for (let i = 0; i < count; i++) {
    const leaf = document.createElement('span');
    leaf.className = 'floating-leaf';
    leaf.style.setProperty('--start-x', `${38 + Math.random() * 58}%`);
    leaf.style.setProperty('--start-y', `${12 + Math.random() * 65}%`);
    leaf.style.setProperty('--leaf-size', `${9 + Math.random() * 15}px`);
    leaf.style.setProperty('--duration', `${7 + Math.random() * 9}s`);
    leaf.style.setProperty('--delay', `${-Math.random() * 14}s`);
    field.appendChild(leaf);
  }

  button?.addEventListener('click', () => {
    const paused = scene.classList.toggle('is-paused');
    button.setAttribute('aria-pressed', String(paused));
    button.querySelector('.toggle-symbol').textContent = paused ? '▶' : 'Ⅱ';
    button.querySelector('.toggle-text').textContent = paused ? 'ആനിമേഷൻ ആരംഭിക്കുക' : 'ആനിമേഷൻ നിർത്തുക';
  });

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (reduce.matches) {
    scene.classList.add('is-paused');
    if (button) {
      button.setAttribute('aria-pressed', 'true');
      button.querySelector('.toggle-symbol').textContent = '▶';
      button.querySelector('.toggle-text').textContent = 'ആനിമേഷൻ ആരംഭിക്കുക';
    }
  }

  // Gentle mouse parallax on desktop; disabled on touch screens and reduced-motion devices.
  if (!reduce.matches && window.matchMedia('(pointer:fine)').matches) {
    scene.addEventListener('pointermove', event => {
      const rect = scene.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width - .5;
      const y = (event.clientY - rect.top) / rect.height - .5;
      const art = scene.querySelector('.artwork-layer');
      if (art && !scene.classList.contains('is-paused')) {
        art.style.animation = 'none';
        art.style.transform = `scale(1.04) translate3d(${x * -7}px, ${y * -5}px, 0)`;
      }
    });
    scene.addEventListener('pointerleave', () => {
      const art = scene.querySelector('.artwork-layer');
      if (art) {
        art.style.animation = '';
        art.style.transform = '';
      }
    });
  }
})();