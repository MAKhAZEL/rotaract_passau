<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

<meta charset="<?php bloginfo('charset'); ?>">

<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<div class="lang-switcher" aria-label="Language switcher">
  <span class="lang-label">Language</span>
  <div class="lang-options">
    <button class="lang-button is-active" type="button" data-lang="en">EN</button>
    <button class="lang-button" type="button" data-lang="de">DE</button>
  </div>
</div>

<header class="site-header">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="Rotaract Passau home">
    <img class="logo-image" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/rotaract-passau-logo.png'); ?>" alt="Rotaract Passau logo" width="180" height="70">
  </a>
  <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-menu">
    <span class="menu-toggle-label" data-i18n="menu">Menu</span>
    <span class="menu-toggle-line"></span>
    <span class="menu-toggle-close" data-i18n="close">Close</span>
  </button>
</header>

<nav id="site-menu" class="site-menu" aria-label="Primary navigation">
  <div class="site-menu-backdrop"></div>
  <div class="site-menu-panel">
    <div class="site-menu-inner">
      <div class="menu-column">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="menu-link" data-menu-link>
          <span class="menu-arrow"></span>
          <span class="menu-label-text" data-i18n="home">Home</span>
        </a>
        <a href="<?php echo esc_url(home_url('/about/')); ?>" class="menu-link" data-menu-link>
          <span class="menu-arrow"></span>
          <span class="menu-label-text" data-i18n="about">About</span>
        </a>
        <a href="<?php echo esc_url(home_url('/work/')); ?>" class="menu-link" data-menu-link>
          <span class="menu-arrow"></span>
          <span class="menu-label-text" data-i18n="work">Work</span>
        </a>
        <a href="<?php echo esc_url(home_url('/program/')); ?>" class="menu-link" data-menu-link>
          <span class="menu-arrow"></span>
          <span class="menu-label-text" data-i18n="agenda">Agenda</span>
        </a>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="menu-link" data-menu-link>
          <span class="menu-arrow"></span>
          <span class="menu-label-text" data-i18n="contact">Contact</span>
        </a>
        <a href="<?php echo esc_url(home_url('/team/')); ?>" class="menu-link" data-menu-link>
          <span class="menu-arrow"></span>
          <span class="menu-label-text" data-i18n="team">Team</span>
        </a>
        <a href="<?php echo esc_url(home_url('/join/')); ?>" class="menu-link" data-menu-link>
          <span class="menu-arrow"></span>
          <span class="menu-label-text" data-i18n="join">Join</span>
        </a>
      </div>
    </div>
  </div>
</nav>