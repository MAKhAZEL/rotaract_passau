(() => {
  const section = document.querySelector('.work-hero');
  const stage = section?.querySelector('.work-hero-stage');

  if (!section || !stage) return;

  const media = window.matchMedia('(min-width: 761px) and (prefers-reduced-motion: no-preference)');
  let distance = 0;
  let frame = 0;

  const setProgress = () => {
    frame = 0;
    if (!distance || !section.classList.contains('is-scroll-driven')) return;

    const sectionTop = section.getBoundingClientRect().top + window.scrollY;
    const progress = Math.min(1, Math.max(0, (window.scrollY - sectionTop) / distance));
    const tablet = window.innerWidth <= 900;
    const viewportWidth = window.innerWidth;

    stage.style.setProperty('--work-image-x', `${-viewportWidth * (tablet ? 0.43 : 0.31) * progress}px`);
    stage.style.setProperty('--work-image-scale', `${1 + (tablet ? 0.1 : 0.24) * progress}`);
    stage.style.setProperty('--work-image-rotation', `${2 * (1 - progress)}deg`);
    stage.style.setProperty('--work-title-x', `${viewportWidth * (tablet ? 0.48 : 0.4) * progress}px`);
    stage.style.setProperty('--work-title-scale', `${1 - (tablet ? 0.6 : 0.58) * progress}`);
    stage.style.setProperty('--work-kicker-x', `${viewportWidth * (tablet ? 0.45 : 0.405) * progress}px`);
    stage.style.setProperty('--work-note-x', `${viewportWidth * (tablet ? 0.5 : 0.43) * progress}px`);
    stage.style.setProperty('--work-stack-scale', `${1 - 0.35 * progress}`);
  };

  const requestProgress = () => {
    if (!frame) frame = window.requestAnimationFrame(setProgress);
  };

  const updateLayout = () => {
    section.classList.remove('is-scroll-driven');
    for (const property of [
      '--work-image-x',
      '--work-image-scale',
      '--work-image-rotation',
      '--work-title-x',
      '--work-title-scale',
      '--work-kicker-x',
      '--work-note-x',
      '--work-stack-scale'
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
