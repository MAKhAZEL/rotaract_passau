(() => {
  const section = document.querySelector('.work-projects');
  const viewport = document.querySelector('.work-projects-viewport');
  const list = document.querySelector('.work-project-list');

  if (!section || !viewport || !list) {
    return;
  }

  const media = window.matchMedia('(min-width: 761px) and (prefers-reduced-motion: no-preference)');
  let distance = 0;
  let frame = 0;

  const syncScroll = () => {
    frame = 0;
    if (!distance || !section.classList.contains('is-horizontal')) return;

    const sectionTop = section.getBoundingClientRect().top + window.scrollY;
    const progress = Math.min(1, Math.max(0, (window.scrollY - sectionTop) / distance));
    list.style.transform = `translate3d(${-distance * progress}px, 0, 0)`;
  };

  const requestSync = () => {
    if (!frame) frame = window.requestAnimationFrame(syncScroll);
  };

  const updateLayout = () => {
    section.classList.remove('is-horizontal');
    section.style.removeProperty('--work-horizontal-distance');
    list.style.removeProperty('transform');

    if (!media.matches) {
      distance = 0;
      section.style.removeProperty('height');
      return;
    }

    section.classList.add('is-horizontal');
    distance = Math.max(0, list.scrollWidth - viewport.clientWidth);
    if (!distance) {
      section.classList.remove('is-horizontal');
      section.style.removeProperty('height');
      return;
    }

    section.style.setProperty('--work-horizontal-distance', `${distance}px`);
    section.style.height = `calc(100svh + ${distance}px)`;
    requestSync();
  };

  const goToProject = (project) => {
    if (!distance || !project) return false;

    const projectPosition = Math.min(distance, Math.max(0, project.offsetLeft));
    const sectionTop = section.getBoundingClientRect().top + window.scrollY;
    const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    window.scrollTo({
      top: sectionTop + projectPosition,
      behavior
    });
    return true;
  };

  document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href^="#project-"]');
    if (!link) return;

    const project = document.querySelector(link.getAttribute('href'));
    if (goToProject(project)) {
      event.preventDefault();
      history.replaceState(null, '', link.getAttribute('href'));
    }
  });

  section.addEventListener('focusin', (event) => {
    const project = event.target.closest('.work-project');
    if (project) goToProject(project);
  });

  window.addEventListener('scroll', requestSync, { passive: true });
  window.addEventListener('resize', updateLayout);
  media.addEventListener('change', updateLayout);
  window.addEventListener('load', updateLayout, { once: true });
  updateLayout();
})();
