<?php
/*
Template Name: Contact
*/
?>

<?php get_header(); ?>

<main class="contact-page" id="main-content">
  <section class="contact-hero" aria-labelledby="contact-title">
    <p class="contact-kicker" data-i18n="contact_kicker">ROTARACT PASSAU / THE NEXT GOOD CONVERSATION</p>
    <h1 class="contact-title" id="contact-title">
      <span data-i18n="contact_title_line_01">CONTACT</span>
      <span data-i18n="contact_title_line_02">US</span>
    </h1>
    <div class="contact-hero-note">
      <span class="contact-note-mark" aria-hidden="true">↘</span>
      <p data-i18n="contact_intro">Whether you’re wondering how to get involved, attend an event, work with the team, or inquire about a potential collaboration or partnership, reach out!</p>
    </div>
    <p class="contact-hero-index" aria-hidden="true">PASSAU · DE</p>
  </section>

  <section class="contact-details" aria-labelledby="contact-details-title">
    <header class="contact-details-heading">
      <p class="contact-section-kicker" data-i18n="contact_methods_kicker">A NOTE, A QUESTION, A HELLO</p>
      <h2 id="contact-details-title" data-i18n="contact_methods_title">START HERE.</h2>
    </header>

    <div class="contact-methods">
      <div class="contact-email-list" aria-label="Email contacts" data-i18n-aria="contact_email_list_aria">
        <p class="contact-method-label" data-i18n="contact_email_label">EMAIL</p>
        <a class="contact-email-link" href="mailto:rike28@mail.de">
          <span>rike28@mail.de</span><span class="contact-link-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="contact-email-link" href="mailto:emma.herrmann@rotaract.de">
          <span>emma.herrmann@rotaract.de</span><span class="contact-link-arrow" aria-hidden="true">↗</span>
        </a>
        <a class="contact-email-link" href="mailto:stein27@ads.uni-passau.de">
          <span>stein27@ads.uni-passau.de</span><span class="contact-link-arrow" aria-hidden="true">↗</span>
        </a>
      </div>

      <a class="contact-instagram" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer" aria-label="Find Rotaract Passau on Instagram (opens in a new tab)" data-i18n-aria="contact_instagram_aria">
        <span class="contact-instagram-top">
          <span class="contact-method-label" data-i18n="contact_follow_label">FOLLOW ALONG</span>
          <svg class="contact-instagram-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
            <circle cx="12" cy="12" r="4"></circle>
            <circle class="contact-instagram-dot" cx="18" cy="6" r="1"></circle>
          </svg>
        </span>
        <span class="contact-instagram-title" data-i18n="contact_instagram_title">Find us on Instagram.</span>
        <span class="contact-instagram-handle">@rotaractpassau</span>
        <span class="contact-instagram-arrow" aria-hidden="true">↗</span>
      </a>
    </div>
  </section>
</main>

<?php get_footer(); ?>
