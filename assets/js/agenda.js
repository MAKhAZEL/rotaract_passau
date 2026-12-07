(() => {
  const root = document.querySelector('.agenda-page');
  const data = window.rotaractAgendaData;

  if (!root || !data) {
    return;
  }

  const eventList = document.getElementById('agenda-events');
  const categoryNavigation = document.getElementById('agenda-category-navigation');
  const semesterTitle = document.getElementById('agenda-program-heading');
  const status = document.getElementById('agenda-status');
  const dialog = document.getElementById('agenda-dialog');
  const dialogClose = document.getElementById('agenda-dialog-close');
  let activeCategory = 'all';
  let activeEvent = null;
  let lastEventButton = null;

  const language = () => document.body.dataset.lang === 'de' ? 'de' : 'en';
  const localized = (value) => typeof value === 'string' ? value : value?.[language()] || value?.en || '';
  const dateFormatter = (options) => new Intl.DateTimeFormat(language() === 'de' ? 'de-DE' : 'en-GB', options);
  const makeElement = (tag, className, text) => {
    const element = document.createElement(tag);
    if (className) element.className = className;
    if (text) element.textContent = text;
    return element;
  };
  const eventDate = (event) => new Date(`${event.date}T12:00:00`);
  const eventDateText = (event, options) => {
    const customLabel = localized(event.dateLabel);
    if (customLabel) return customLabel;
    if (!event.date) return language() === 'de' ? 'Termin folgt' : 'Date to be confirmed';

    const formatter = dateFormatter(options);
    const start = eventDate(event);
    if (!event.dateEnd) return formatter.format(start);

    const end = new Date(`${event.dateEnd}T12:00:00`);
    return typeof formatter.formatRange === 'function'
      ? formatter.formatRange(start, end)
      : `${formatter.format(start)} – ${formatter.format(end)}`;
  };

  const renderCategoryNavigation = () => {
    categoryNavigation.replaceChildren();
    const options = [
      { id: 'all', en: 'All events', de: 'Alle Termine', color: 'all' },
      ...data.tracks
    ];

    options.forEach((category) => {
      const button = makeElement('button', 'agenda-track-button', localized(category));
      button.type = 'button';
      button.dataset.category = category.id;
      button.setAttribute('aria-pressed', String(activeCategory === category.id));
      button.addEventListener('click', () => {
        activeCategory = category.id;
        categoryNavigation.querySelectorAll('.agenda-track-button').forEach((item) => {
          item.setAttribute('aria-pressed', String(item.dataset.category === activeCategory));
        });
        eventList.querySelectorAll('.agenda-event-item').forEach((item) => {
          item.hidden = activeCategory !== 'all' && item.dataset.track !== activeCategory;
        });
      });
      categoryNavigation.append(button);
    });
  };

  const openEvent = (event, button) => {
    activeEvent = event;
    lastEventButton = button;
    const category = data.tracks.find((track) => track.id === event.track);

    document.getElementById('agenda-dialog-category').textContent = localized(category);
    document.getElementById('agenda-dialog-title').textContent = localized(event.title);
    document.getElementById('agenda-dialog-date').textContent = eventDateText(event, {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    });
    document.getElementById('agenda-dialog-description').textContent = localized(event.description);

    if (!dialog.open) {
      dialog.showModal();
    }
    dialogClose.focus();
  };

  const renderSchedule = () => {
    semesterTitle.textContent = localized(data.semester);
    eventList.replaceChildren();

    data.events.forEach((event) => {
      const category = data.tracks.find((track) => track.id === event.track);
      const item = makeElement('li', 'agenda-event-item');
      item.dataset.track = event.track;
      item.dataset.date = event.date;

      const button = makeElement('button', 'agenda-event-card');
      button.type = 'button';
      button.dataset.color = category.color;
      button.setAttribute('aria-haspopup', 'dialog');
      button.setAttribute('aria-label', `${localized(event.title)}, ${eventDateText(event, {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      })}`);

      const date = makeElement(event.date ? 'time' : 'span', 'agenda-event-date');
      if (event.date) date.dateTime = event.date;
      date.textContent = eventDateText(event, { day: 'numeric', month: 'short', year: 'numeric' });
      const title = makeElement('strong', 'agenda-event-title', localized(event.title));
      const categoryLabel = makeElement('span', 'agenda-event-category', localized(category));
      button.append(date, title, categoryLabel);
      button.addEventListener('click', () => openEvent(event, button));
      item.append(button);
      eventList.append(item);
    });

    const count = data.events.length;
    status.textContent = language() === 'de'
      ? `Wintersemesterprogramm: ${count} Termine.`
      : `Winter semester programme: ${count} events.`;
    renderCategoryNavigation();
  };

  dialogClose.addEventListener('click', () => dialog.close());
  dialog.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && dialog.open) {
      event.preventDefault();
      dialog.close();
    }
  });
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });
  dialog.addEventListener('close', () => {
    if (lastEventButton?.isConnected) lastEventButton.focus();
  });

  window.addEventListener('rotaract:languagechange', () => {
    renderSchedule();
    if (dialog.open && activeEvent) openEvent(activeEvent, lastEventButton);
  });

  renderSchedule();
})();
