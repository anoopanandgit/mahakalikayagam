(() => {
  const frames = new Map();
  document.querySelectorAll('.animation-frame[data-section]').forEach(frame => {
    frames.set(frame.dataset.section, frame);
  });
  window.addEventListener('message', event => {
    const data = event.data;
    if (!data || data.type !== 'mahakali-section-height') return;
    const frame = frames.get(data.id);
    if (!frame || !Number.isFinite(data.height)) return;
    frame.style.height = Math.max(520, Math.min(2400, data.height)) + 'px';
  });
})();