(() => {
  const section = document.querySelector('.home-restored .hero');
  const stage = section?.querySelector('.home-hero-stage');

  if (!section || !stage) return;

  const media = window.matchMedia('(min-width: 901px) and (prefers-reduced-motion: no-preference)');
  let distance = 0;
  let frame = 0;

  const setProgress = () => {
    frame = 0;
    if (!distance || !section.classList.contains('is-scroll-driven')) return;

    const sectionTop = section.getBoundingClientRect().top + window.scrollY;
    const progress = Math.min(1, Math.max(0, (window.scrollY - sectionTop) / distance));
    const width = stage.clientWidth;

    stage.style.setProperty('--home-image-x', `${-width * 0.52 * progress}px`);
    stage.style.setProperty('--home-image-scale', `${1 + 0.12 * progress}`);
    stage.style.setProperty('--home-copy-x', `${width * 0.49 * progress}px`);
    stage.style.setProperty('--home-copy-scale', `${1 - 0.32 * progress}`);
    stage.style.setProperty('--home-copy-surface-opacity', `${0.92 * progress}`);
  };

  const requestProgress = () => {
    if (!frame) frame = window.requestAnimationFrame(setProgress);
  };

  const updateLayout = () => {
    section.classList.remove('is-scroll-driven');
    for (const property of [
      '--home-image-x',
      '--home-image-scale',
      '--home-copy-x',
      '--home-copy-scale',
      '--home-copy-surface-opacity'
    ]) {
      stage.style.removeProperty(property);
    }

    if (!media.matches) {
      distance = 0;
      return;
    }

    section.classList.add('is-scroll-driven');
    distance = Math.max(0, (section.offsetHeight - stage.offsetHeight) * 0.75);
    requestProgress();
  };

  window.addEventListener('scroll', requestProgress, { passive: true });
  window.addEventListener('resize', updateLayout);
  media.addEventListener('change', updateLayout);
  window.addEventListener('load', updateLayout, { once: true });
  updateLayout();
})();
