(() => {
  const story = document.querySelector('.home-story');
  if (!story) return;

  const stage = story.querySelector('.home-story-stage');
  const image = story.querySelector('.home-story-image');
  const title = story.querySelector('.home-story-title');
  const copy = story.querySelector('.home-story-copy');
  const kicker = story.querySelector('.home-story-kicker');
  const splitLeft = story.querySelector('.home-split-panel-left');
  const splitRight = story.querySelector('.home-split-panel-right');
  const scrollPrompt = story.querySelector('.home-story-scroll');
  const index = story.querySelector('.home-story-index');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const mobileLayout = window.matchMedia('(max-width: 640px)');
  const reveals = document.querySelectorAll('.home-reveal');
  let ticking = false;

  if (reducedMotion.matches) {
    story.classList.add('is-static');
  } else {
    story.classList.add('is-animated');
  }
  copy.inert = reducedMotion.matches ? false : true;

  if ('IntersectionObserver' in window && !reducedMotion.matches) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.16 });
    reveals.forEach((element) => observer.observe(element));
  } else {
    reveals.forEach((element) => element.classList.add('is-visible'));
  }

  const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value));
  const mix = (from, to, progress) => from + (to - from) * progress;
  const segmentProgress = (progress, start, end) => clamp((progress - start) / (end - start));

  const updateStory = () => {
    ticking = false;
    if (reducedMotion.matches) return;

    const scrollLength = Math.max(1, story.offsetHeight - window.innerHeight);
    const progress = clamp(-story.getBoundingClientRect().top / scrollLength);
    const mobile = mobileLayout.matches;
    const frames = mobile
      ? [
          { at: 0, left: 0.65, top: 0.36, width: 0.31, height: 0.36, rotate: 2 },
          { at: 0.42, left: 0.04, top: 0.27, width: 0.92, height: 0.42, rotate: 0 },
          { at: 1, left: 0.04, top: 0.2, width: 0.92, height: 0.39, rotate: 0 }
        ]
      : [
          { at: 0, left: 0.69, top: 0.21, width: 0.29, height: 0.59, rotate: 2 },
          { at: 0.42, left: 0.17, top: 0.09, width: 0.66, height: 0.83, rotate: 0 },
          { at: 1, left: 0.055, top: 0.08, width: 0.46, height: 0.84, rotate: 0 }
        ];

    const segment = progress <= frames[1].at ? 0 : 1;
    const first = frames[segment];
    const second = frames[segment + 1];
    const local = segmentProgress(progress, first.at, second.at);
    const left = mix(first.left, second.left, local);
    const top = mix(first.top, second.top, local);
    const width = mix(first.width, second.width, local);
    const height = mix(first.height, second.height, local);
    const rotation = mix(first.rotate, second.rotate, local);
    const viewportWidth = window.innerWidth;
    const viewportHeight = window.innerHeight;

    image.style.left = `${left * viewportWidth}px`;
    image.style.top = `${top * viewportHeight}px`;
    image.style.width = `${width * viewportWidth}px`;
    image.style.height = `${height * viewportHeight}px`;
    image.style.transform = `rotate(${rotation}deg)`;

    const titleProgress = segmentProgress(progress, mobile ? 0.3 : 0.18, mobile ? 0.62 : 0.53);
    title.style.transform = `translateY(${-titleProgress * (mobile ? 20 : 17)}vh) scale(${1 - titleProgress * (mobile ? 0.13 : 0.19)})`;
    title.style.opacity = `${1 - titleProgress * 0.93}`;
    kicker.style.transform = `translateY(${-titleProgress * 16}px)`;
    kicker.style.opacity = `${1 - titleProgress * 0.48}`;

    const copyProgress = segmentProgress(progress, mobile ? 0.54 : 0.84, mobile ? 0.79 : 0.98);
    copy.style.opacity = `${copyProgress}`;
    copy.style.transform = `translateY(${(1 - copyProgress) * 26}px)`;
    copy.style.pointerEvents = copyProgress > 0.85 ? 'auto' : 'none';
    copy.inert = copyProgress < 0.85;

    const splitProgress = clamp((progress - 0.2) / 0.55, 0, 1);
    const splitOffset = 18 + splitProgress * 46;
    splitLeft.style.transform = `translateX(-${splitOffset}px)`;
    splitRight.style.transform = `translateX(${splitOffset}px)`;

    const promptOpacity = 1 - segmentProgress(progress, 0.06, 0.3);
    scrollPrompt.style.opacity = `${promptOpacity}`;
    index.querySelector('span:first-child').textContent = progress < 0.34 ? '01' : progress < 0.68 ? '02' : '03';
    stage.style.setProperty('--story-progress', progress.toFixed(3));
  };

  const requestStoryUpdate = () => {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(updateStory);
    }
  };

  window.addEventListener('scroll', requestStoryUpdate, { passive: true });
  window.addEventListener('resize', requestStoryUpdate, { passive: true });
  reducedMotion.addEventListener?.('change', (event) => {
    story.classList.toggle('is-static', event.matches);
    story.classList.toggle('is-animated', !event.matches);

    if (event.matches) {
      copy.inert = false;
      [image, title, copy, kicker, scrollPrompt, splitLeft, splitRight].forEach((element) => element.removeAttribute('style'));
      stage.style.removeProperty('--story-progress');
    } else {
      requestStoryUpdate();
    }
  });
  updateStory();
})();
