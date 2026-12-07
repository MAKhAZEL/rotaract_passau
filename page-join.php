<?php get_header(); ?>

<main>
  <section class="page-intro">
    <div class="reveal">
      <div class="eyebrow" data-i18n="join">Join</div>
      <h1 data-i18n="join_title">A seat for everyone.</h1>
      <p class="hero-text" data-i18n="join_intro">
        Whether you are new to Rotaract or already active in your community, there is a place for you here.
      </p>
    </div>
  </section>

  <section class="page-grid">
    <article class="page-card reveal">
      <div class="eyebrow" data-i18n="join_step_01_label">Step 01</div>
      <h2 data-i18n="join_step_01_title">Reach out.</h2>
      <p data-i18n="join_step_01_text">
        Send us a message and tell us what interests you most about getting involved.
      </p>
    </article>

    <article class="page-card reveal">
      <div class="eyebrow" data-i18n="join_step_02_label">Step 02</div>
      <h2 data-i18n="join_step_02_title">Join the community.</h2>
      <p data-i18n="join_step_02_text">
        Come to our next event, meeting or project and meet the people behind the movement.
      </p>
    </article>

    <article class="page-card reveal">
      <div class="eyebrow" data-i18n="join_step_03_label">Step 03</div>
      <h2 data-i18n="join_step_03_title">Start contributing.</h2>
      <p data-i18n="join_step_03_text">
        Bring your ideas, energy and skills, and help us shape what comes next.
      </p>
    </article>
  </section>

  <section class="closing reveal">
    <h2 class="pointer-words" data-i18n="join_cta_title">Ready to take part?</h2>
    <div class="join-actions">
      <a href="https://spond.com/invite/WZPOF" class="join-action-primary" target="_blank" rel="noopener noreferrer" data-i18n="join_spond_link">
        Join us on Spond <span aria-hidden="true">↗</span>
      </a>
      <a href="<?php echo esc_url(home_url('/program/')); ?>" class="join-action-secondary" data-i18n="join_agenda_link">
        See the agenda <span aria-hidden="true">↗</span>
      </a>
    </div>
    <p class="join-contact-prompt">
      <span data-i18n="join_contact_prompt">Have a question first? Reach out on</span>
      <a href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer" data-i18n="join_instagram_link">Instagram</a>
      <span data-i18n="join_contact_or">or use the</span>
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" data-i18n="join_contact_link">contact details</a>.
    </p>
  </section>
</main>

<?php get_footer(); ?>
