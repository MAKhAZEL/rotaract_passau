<?php get_header(); ?>

<?php $theme_images = get_stylesheet_directory_uri() . '/images/'; ?>

<main class="home-restored">
  <section class="hero" aria-label="Rotaract Passau introduction">
    <div class="home-hero-stage">
      <div class="hero-copy reveal">
        <h1 class="hero-title"><span data-i18n="home_story_copy_title">ROTARACT</span> <span data-i18n="home_story_copy_title_2">PASSAU</span></h1>
        <p class="hero-text" data-i18n="home_story_copy_text">We bring people together through friendship, service and shared ambition. We turn conversations into ideas and ideas into action, creating meaningful connections in Passau and beyond.</p>
        <div class="hero-actions">
          <a href="<?php echo esc_url(home_url('/team/')); ?>" class="button" data-i18n="home_story_people_link">Meet the people</a>
          <a href="<?php echo esc_url(home_url('/about/')); ?>" class="button ghost" data-i18n="home_activity_about">What Rotaract is</a>
        </div>
      </div>

      <div class="hero-side reveal">
        <img
          class="home-board-image"
          src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/board.members/board2.jpeg'); ?>"
          alt="Rotaract Passau board members together outdoors"
          width="1200"
          height="1600"
          fetchpriority="high"
          decoding="async"
        >
        <span class="hero-side-ring" aria-hidden="true"></span>
        <span class="hero-side-badge" aria-hidden="true">ROTARACT PASSAU</span>
      </div>
    </div>
  </section>

  <section class="statement" aria-labelledby="home-statement-title">
    <p class="eyebrow reveal" data-i18n="home_values_kicker">WHAT MOVES US</p>
    <h2 id="home-statement-title" class="reveal" data-i18n="home_statement_title">We believe change starts with people, not slogans.</h2>
  </section>

  <section class="identity" aria-labelledby="home-people-title">
    <div class="reveal">
      <p class="eyebrow" data-i18n="home_people_kicker">THE PEOPLE</p>
      <h2 id="home-people-title"><span data-i18n="home_people_title">A CLUB IS</span> <span data-i18n="home_people_title_2">WHO SHOWS UP.</span></h2>
      <p class="statement-copy" data-i18n="home_people_text">Different paths, shared purpose. Rotaract Passau is made by the people who bring their ideas, time and energy to one another.</p>
      <a href="<?php echo esc_url(home_url('/team/')); ?>" class="home-inline-link" data-i18n="home_people_link">Meet our team</a>
    </div>
    <div class="stack reveal">
      <article class="identity-card">
        <h3 data-i18n="home_value_learn_title">LERNEN</h3>
        <p data-i18n="home_value_learn_text">Learn from one another, exchange ideas, develop professionally and stay curious.</p>
      </article>
      <article class="identity-card">
        <h3 data-i18n="home_value_help_title">HELFEN</h3>
        <p data-i18n="home_value_help_text">Turn shared values into meaningful community projects and practical action.</p>
      </article>
      <article class="identity-card">
        <h3 data-i18n="home_value_celebrate_title">FEIERN</h3>
        <p data-i18n="home_value_celebrate_text">Celebrate friendship, shared experiences and the people who make the club.</p>
      </article>
    </div>
  </section>

  <section class="events" aria-labelledby="home-activities-title">
    <p class="eyebrow reveal" data-i18n="home_activities_kicker">FROM IDEAS TO ACTION</p>
    <h2 id="home-activities-title" class="reveal"><span data-i18n="home_activities_title">MAKE IT</span> <span data-i18n="home_activities_title_2">MEAN SOMETHING.</span></h2>
    <p class="home-activities-text reveal" data-i18n="home_activities_text">Community projects, shared experiences and room to grow. Find the part that speaks to you.</p>
    <div class="event-grid">
      <a class="reveal" href="<?php echo esc_url(home_url('/work/')); ?>">
        <img src="<?php echo esc_url($theme_images . 'work-blood-campaign.jpeg'); ?>" alt="" width="1242" height="1600" loading="lazy" decoding="async">
        <span data-i18n="home_activity_work">Projects &amp; service</span>
      </a>
      <a class="reveal" href="<?php echo esc_url(home_url('/program/')); ?>">
        <img src="<?php echo esc_url($theme_images . 'work-run-and-dine.jpeg'); ?>" alt="" width="1242" height="1600" loading="lazy" decoding="async">
        <span data-i18n="home_activity_program">The weekly programme</span>
      </a>
      <a class="reveal" href="<?php echo esc_url(home_url('/about/')); ?>">
        <img src="<?php echo esc_url($theme_images . 'board.members/board2.jpeg'); ?>" alt="" width="1200" height="1600" loading="lazy" decoding="async">
        <span data-i18n="home_activity_about">What Rotaract is</span>
      </a>
    </div>
  </section>

  <section class="closing" aria-labelledby="home-invitation-title">
    <div class="closing-card reveal">
      <p class="eyebrow" data-i18n="home_invitation_kicker">PEOPLE · PURPOSE · PASSAU</p>
      <h2 id="home-invitation-title"><span data-i18n="home_invitation_title">THERE'S ROOM</span> <span data-i18n="home_invitation_title_2">FOR ONE MORE.</span></h2>
      <p data-i18n="home_invitation_text">Curious about what we're building together? Come meet us, discover what we do and find out where you might fit in.</p>
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="button" data-i18n="home_invitation_link">Come say hello</a>
    </div>
  </section>
</main>

<?php get_footer(); ?>
