(function(){
  const elements = document.querySelectorAll('.reveal');
  const nav = document.querySelector('.site-header');
  const menuToggle = document.querySelector('.menu-toggle');
  const siteMenu = document.getElementById('site-menu');
  const menuLinks = document.querySelectorAll('[data-menu-link]');
  const teamMembers = document.querySelectorAll('.team-member');

  teamMembers.forEach((member, index) => {
    const header = member.querySelector('.team-header');
    const content = member.querySelector('.team-content');

    if (!header || !content) {
      return;
    }

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = header.className;
    trigger.innerHTML = header.innerHTML;
    header.replaceWith(trigger);

    content.id = `team-member-content-${index + 1}`;
    content.hidden = true;
    trigger.setAttribute('aria-controls', content.id);
    trigger.setAttribute('aria-expanded', 'false');

    trigger.addEventListener('click', () => {
      const shouldExpand = trigger.getAttribute('aria-expanded') !== 'true';

      teamMembers.forEach((otherMember) => {
        const otherTrigger = otherMember.querySelector('.team-header');
        const otherContent = otherMember.querySelector('.team-content');
        const isExpanded = otherMember === member && shouldExpand;

        if (otherTrigger && otherContent) {
          otherTrigger.setAttribute('aria-expanded', String(isExpanded));
          otherContent.hidden = !isExpanded;
          otherMember.classList.toggle('is-expanded', isExpanded);
        }
      });
    });
  });

  const pointerTargets = [...document.querySelectorAll('.pointer-words, h1, h2, h3, p, .eyebrow, .team-name, .team-role, .menu-link')]
    .filter((target) => !target.closest('.home-story'));
  const loadingNumber = document.getElementById('loadingNumber');
  const logoReveal = document.getElementById('logoReveal');
  const scrollCircle = document.getElementById('scrollCircle');
  const scrollMotto = document.getElementById('scrollMotto');
  const heroWords = document.querySelectorAll('.hero-word');
  let lastScroll = 0;

  if (elements.length && typeof IntersectionObserver !== 'undefined') {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
        }
      });
    }, { threshold: 0.2 });

    elements.forEach((element) => observer.observe(element));
  }

  pointerTargets.forEach((target) => {
    target.addEventListener('pointermove', (event) => {
      if (event.pointerType === 'touch') {
        return;
      }

      const rect = target.getBoundingClientRect();
      const offsetX = Math.max(0, Math.min(1, (event.clientX - rect.left) / rect.width));
      const offsetY = ((event.clientY - rect.top) / rect.height) - 0.5;

      target.classList.add('is-reflecting');
      target.style.setProperty('--reflection-position', `${offsetX * 100}%`);
      target.style.setProperty('--water-shift', `${offsetY * -2}px`);
      target.style.setProperty('--water-skew', `${(offsetX - 0.5) * 1.2}deg`);
    });

    target.addEventListener('pointerleave', () => {
      target.classList.remove('is-reflecting');
      target.style.removeProperty('--reflection-position');
      target.style.removeProperty('--water-shift');
      target.style.removeProperty('--water-skew');
    });
  });

  const aboutCards = document.querySelectorAll('.about-card');

  if (aboutCards.length) {
    const closeAboutCard = (card) => {
      card.classList.remove('is-expanded');
      card.setAttribute('aria-expanded', 'false');
      const closeButton = card.querySelector('.about-card-close');
      if (closeButton) {
        closeButton.remove();
      }
    };

    aboutCards.forEach((card) => {
      card.setAttribute('tabindex', '0');
      card.setAttribute('role', 'button');
      card.setAttribute('aria-expanded', 'false');

      const handleCardToggle = (event) => {
        if (event.target.closest('.about-card-close')) {
          closeAboutCard(card);
          return;
        }

        if (card.dataset.redirect) {
          window.location.href = card.dataset.redirect;
          return;
        }

        if (card.classList.contains('is-expanded')) {
          closeAboutCard(card);
          return;
        }

        aboutCards.forEach((otherCard) => {
          if (otherCard !== card) {
            closeAboutCard(otherCard);
          }
        });

        card.classList.add('is-expanded');
        card.setAttribute('aria-expanded', 'true');

        const closeButton = document.createElement('button');
        closeButton.type = 'button';
        closeButton.className = 'about-card-close';
        closeButton.textContent = 'Close';
        closeButton.addEventListener('click', (closeEvent) => {
          closeEvent.stopPropagation();
          closeAboutCard(card);
        });

        card.appendChild(closeButton);
      };

      card.addEventListener('click', handleCardToggle);
      card.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          handleCardToggle(event);
        }
      });
    });
  }

  heroWords.forEach((word) => {
    word.addEventListener('mouseenter', () => {
      heroWords.forEach((item) => item.classList.remove('is-active'));
      word.classList.add('is-active');
    });

    word.addEventListener('mouseleave', () => {
      word.classList.remove('is-active');
    });
  });

  if (menuToggle && siteMenu) {
    menuToggle.addEventListener('click', () => {
      const isOpen = siteMenu.classList.toggle('is-open');
      menuToggle.classList.toggle('is-active', isOpen);
      menuToggle.setAttribute('aria-expanded', String(isOpen));
      menuToggle.setAttribute('data-cursor-text', isOpen ? 'Close' : 'Open');
      document.body.classList.toggle('menu-open', isOpen);
    });

    menuLinks.forEach((link) => {
      link.addEventListener('click', () => {
        siteMenu.classList.remove('is-open');
        menuToggle.classList.remove('is-active');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('data-cursor-text', 'Open');
        document.body.classList.remove('menu-open');
      });
    });
  }

  let progress = 0;
  const loadingInterval = window.setInterval(() => {
    progress += 1;
    if (loadingNumber) {
      loadingNumber.textContent = `${progress}%`;
      loadingNumber.classList.add('is-visible');
    }

    if (progress >= 100) {
      window.clearInterval(loadingInterval);
      if (logoReveal) {
        logoReveal.classList.add('is-visible');
      }
      window.setTimeout(() => {
        if (loadingNumber) {
          loadingNumber.style.opacity = '0';
        }
      }, 1200);
    }
  }, 15);

  window.addEventListener('scroll', () => {
    const currentScroll = window.scrollY;
    if (nav) {
      if (currentScroll > lastScroll && currentScroll > 120) {
        nav.classList.add('nav-hidden');
      } else {
        nav.classList.remove('nav-hidden');
      }
    }

    const introHeight = window.innerHeight;
    const progressRatio = Math.min(1, currentScroll / (introHeight * 1.2));
    const size = 8 + progressRatio * 1800;

    if (scrollCircle) {
      scrollCircle.style.width = `${size}px`;
      scrollCircle.style.height = `${size}px`;
      scrollCircle.style.opacity = `${0.3 + progressRatio * 0.7}`;
    }

    if (scrollMotto) {
      scrollMotto.classList.toggle('is-visible', progressRatio > 0.2);
    }

    const teamSection = document.getElementById('team');
    if (teamSection) {
      const teamOffset = teamSection.getBoundingClientRect().top;
      if (teamOffset < window.innerHeight * 0.75) {
        teamSection.classList.add('is-visible');
      }
    }

    lastScroll = currentScroll;
  });
})();
