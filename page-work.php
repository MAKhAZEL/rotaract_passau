<?php
/*
Template Name: Work
*/

$theme_images = get_stylesheet_directory_uri() . '/images/';
?>

<?php get_header(); ?>

<main class="work-page">
  <section class="work-hero" aria-labelledby="work-title">
    <div class="work-hero-stage">
      <p class="work-kicker" data-i18n="work_hero_kicker">ROTARACT PASSAU / PEOPLE · PURPOSE · PASSAU</p>

      <h1 class="work-title" id="work-title">
        <span data-i18n="work_title_line_01">OUR</span>
        <span data-i18n="work_title_line_02">WORK</span>
      </h1>

      <nav class="work-stack" aria-label="Jump to a project" data-i18n-aria="work_project_nav">
        <a class="work-stack-card work-stack-card-food" href="#project-buy-one-more" aria-label="Jump to the Buy 1 More project" data-i18n-aria="work_stack_food_aria" data-episode="03">
          <span>03 /         <span data-i18n="work_project_03_title">Kauf 1 Mehr</span></span>
          <span aria-hidden="true">↗</span>
        </a>
        <a class="work-stack-card work-stack-card-blood" href="#project-blood-donation" aria-label="Jump to the blood donation project" data-i18n-aria="work_stack_blood_aria" data-episode="02">
          <span>02 / <span data-i18n="work_project_02_title">Blood donation</span></span>
          <span aria-hidden="true">↗</span>
        </a>
        <a class="work-stack-card work-stack-card-party" href="#project-profs" aria-label="Jump to the Profs@Turntables project" data-i18n-aria="work_stack_party_aria" data-episode="01">
          <span>01 / <span data-i18n="work_project_01_title">Profs@Turntables</span></span>
          <span aria-hidden="true">↗</span>
        </a>
      </nav>

      <a class="work-feature" href="<?php echo esc_url(home_url('/team/')); ?>">
        <img
          src="<?php echo esc_url($theme_images . 'board.members/board2.jpeg'); ?>"
          alt="Rotaract Passau members together outdoors"
          width="1200"
          height="1600"
          fetchpriority="high"
          decoding="async"
        >
        <span class="work-feature-caption">
          <span>
            <span class="work-feature-label" data-i18n="work_feature_label">THE PEOPLE BEHIND THE WORK</span>
            <span class="work-feature-title" data-i18n="work_feature_title">Passau, together.</span>
          </span>
          <span class="work-feature-arrow" aria-hidden="true">↗</span>
        </span>
      </a>

      <p class="work-hero-note" data-i18n="work_hero_note">REAL PEOPLE. LOCAL ACTION. A FEW GOOD STORIES.</p>
      <a class="work-scroll-link" href="#work-projects">
        <span data-i18n="work_scroll">SCROLL TO THE PROJECTS</span>
        <span aria-hidden="true">↓</span>
      </a>
    </div>
  </section>

  <section class="work-projects" id="work-projects" aria-labelledby="work-projects-title">
    <div class="work-projects-stage">
      <header class="work-projects-heading">
        <div>
          <p class="work-section-kicker" data-i18n="work_projects_kicker">A SELECTION OF WHAT WE DO</p>
          <h2 id="work-projects-title" data-i18n="work_projects_title">GOOD THINGS, IN GOOD COMPANY.</h2>
        </div>
        <p class="work-projects-intro" data-i18n="work_projects_intro">A few chapters from our work in Passau: made with our neighbours, partners and the people who show up.</p>
      </header>

      <div class="work-projects-viewport">
        <div class="work-project-list">
      <article class="work-project work-project-party" id="project-profs">
        <a class="work-project-link" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art" aria-hidden="true">
            <span class="work-art-index">EP. 01</span>
            <span class="work-art-title" data-i18n-html="work_project_01_art">PROFS<br>@<br>TURNTABLES</span>
            <span class="work-art-stamp">PASSAU<br>ROTARACT × LEO</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_01_category">Benefit party · Annual</span>
              <span data-i18n="work_project_01_when">A yearly collaboration</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_01_title">Profs@Turntables</span>
            <span class="work-project-description" data-i18n="work_project_01_text">Together with LEO-Club Passau, we invite university professors to the DJ decks. Last year, €7,500 went to three local organisations: Frauenhaus Passau, Kinderschutzbund Passau and Passauer Tafel.</span>
            <span class="work-project-cta"><span data-i18n="work_project_01_cta">Follow Rotaract Passau</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-blood" id="project-blood-donation">
        <a class="work-project-link" href="https://www.blutspendedienst.com/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art work-project-art--photo">
            <img class="work-art-photo" src="<?php echo esc_url($theme_images . 'work-blood-campaign.jpeg'); ?>" alt="Rotaract members promoting a blood donation campaign" width="1242" height="1600" loading="lazy" decoding="async">
            <span class="work-art-index">EP. 02</span>
            <span class="work-art-title" data-i18n-html="work_project_02_art">GIVE<br>A LITTLE.<br>HELP A LOT.</span>
            <span class="work-art-date" data-i18n="work_project_02_date">28—29 MAY 2026</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_02_category">Community · Blood donation</span>
              <span data-i18n="work_project_02_when">28—29 May 2026</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_02_title">Blutspende</span>
            <span class="work-project-description" data-i18n="work_project_02_text">Rotaract Passau supported the DRK blood donation service at its local blood drive. Every donation matters: one donation can help up to three people.</span>
            <span class="work-project-cta"><span data-i18n="work_project_02_cta">Visit the DRK blood service</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-food" id="project-buy-one-more">
        <a class="work-project-link" href="https://www.caritas-passau.de/hilfe-und-beratung/passauer-tafel/passauer-tafel" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art" aria-hidden="true">
            <span class="work-art-index">EP. 03</span>
            <span class="work-art-title" data-i18n-html="work_project_03_art">BUY<br>ONE<br>MORE.</span>
            <span class="work-art-stamp" data-i18n="work_project_03_stamp">PASSAU FOOD ASSISTANCE</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_03_category">Community · Food collection</span>
              <span data-i18n="work_project_03_when">A recurring club activity</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_03_title">Kauf-1-Mehr</span>
            <span class="work-project-description" data-i18n="work_project_03_text">At least once each semester, we invite shoppers to add one more food item to their basket for the Passauer Tafel. The personal ask and generous response make this a direct, rewarding way to help.</span>
            <span class="work-project-cta"><span data-i18n="work_project_03_cta">Learn about the Passauer Tafel</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-action" id="project-action-day">
        <a class="work-project-link" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art work-project-art--photo">
            <img class="work-art-photo" src="<?php echo esc_url($theme_images . 'work-action-day.jpeg'); ?>" alt="Rotaract and Rotary members cycling together across a bridge" width="1242" height="1600" loading="lazy" decoding="async">
            <span class="work-art-index">EP. 04</span>
            <span class="work-art-title" data-i18n-html="work_project_04_art">ACTION<br>DAY</span>
            <span class="work-art-stamp" data-i18n="work_project_04_stamp">PASSAU → SCHÄRDING</span>
            <img class="work-art-photo-detail" src="<?php echo esc_url($theme_images . 'work-cycling-trail.jpeg'); ?>" alt="Members continuing the group cycle along a wooded trail" width="1242" height="1600" loading="lazy" decoding="async">
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_04_category">Community · Cycling</span>
              <span data-i18n="work_project_04_when">Last May</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_04_title">Action Day mit Rotary</span>
            <span class="work-project-description" data-i18n="work_project_04_text">Our Action Days with Rotary always include a sport. Last May, we cycled from Passau to Schärding in Austria, with a snack break, ice cream and plenty of good conversation along the way.</span>
            <span class="work-project-cta"><span data-i18n="work_project_04_cta">Follow Rotaract Passau</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-bingo" id="project-bingo">
        <a class="work-project-link" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art work-project-art--photo">
            <img class="work-art-photo" src="<?php echo esc_url($theme_images . 'work-bingo.jpeg'); ?>" alt="Rotaract members playing bingo with residents" width="1242" height="1600" loading="lazy" decoding="async">
            <span class="work-art-index">EP. 05</span>
            <span class="work-art-title" data-i18n-html="work_project_05_art">BINGO!<br>GOOD<br>COMPANY.</span>
            <span class="work-art-stamp" data-i18n="work_project_05_stamp">HEILIG-GEIST</span>
            <img class="work-art-photo-detail" src="<?php echo esc_url($theme_images . 'work-bingo-detail.jpeg'); ?>" alt="A wider view of the Rotaract bingo afternoon" width="1242" height="1600" loading="lazy" decoding="async">
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_05_category">Community · Senior visits</span>
              <span data-i18n="work_project_05_when">Regular afternoons</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_05_title">Bingo-Nachmittag im Altenheim</span>
            <span class="work-project-description" data-i18n="work_project_05_text">At our regular bingo afternoons at Seniorenheim Heilig-Geist, a few hours of good cheer come first—though the friendly competitive spirit is never far behind. We love sharing smiles and small prizes, from flowers to chocolate.</span>
            <span class="work-project-cta"><span data-i18n="work_project_05_cta">Follow Rotaract Passau</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-dinner" id="project-run-and-dine">
        <a class="work-project-link" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art work-project-art--photo">
            <img class="work-art-photo" src="<?php echo esc_url($theme_images . 'work-run-and-dine.jpeg'); ?>" alt="Rotaract members sharing a Run &amp; Dine meal" width="1242" height="1600" loading="lazy" decoding="async">
            <span class="work-art-index">EP. 06</span>
            <span class="work-art-title" data-i18n-html="work_project_06_art">RUN<br>&amp; DINE</span>
            <span class="work-art-stamp" data-i18n="work_project_06_stamp">A TABLE, SHARED</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_06_category">Club life · Shared dinner</span>
              <span data-i18n="work_project_06_when">Start of semester</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_06_title">Run and Dine</span>
            <span class="work-project-description" data-i18n="work_project_06_text">At the start of the semester, members host one course at home before sending everyone along to the next table. It is a lovely way to get to know each other over dinner, and many members still remember their first Run and Dine.</span>
            <span class="work-project-cta"><span data-i18n="work_project_06_cta">Follow Rotaract Passau</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-picnic" id="project-picnic">
        <a class="work-project-link" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art" aria-hidden="true">
            <span class="work-art-index">EP. 07</span>
            <span class="work-art-title" data-i18n-html="work_project_07_art">A LITTLE<br>MORE<br>TOGETHER.</span>
            <span class="work-art-stamp" data-i18n="work_project_07_stamp">INNWIESE · PASSAU</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_07_category">Club life · Picnic</span>
              <span data-i18n="work_project_07_when">Informal get-together</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_07_title">Picknick (Plauder-Meeting)</span>
            <span class="work-project-description" data-i18n="work_project_07_text">On the Innwiese by the university, everyone brings a snack or drink to share. It is a relaxed chance to catch up and get to know each other beyond our community projects.</span>
            <span class="work-project-cta"><span data-i18n="work_project_07_cta">Follow Rotaract Passau</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-talks" id="project-talks">
        <a class="work-project-link" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art" aria-hidden="true">
            <span class="work-art-index">EP. 08</span>
            <span class="work-art-title" data-i18n-html="work_project_08_art">GOOD<br>QUESTIONS.<br>NEW IDEAS.</span>
            <span class="work-art-stamp" data-i18n="work_project_08_stamp">A NEW PERSPECTIVE</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_08_category">Learning · Guest talks</span>
              <span data-i18n="work_project_08_when">Each semester</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_08_title">Vorträge</span>
            <span class="work-project-description" data-i18n="work_project_08_text">Each semester, we organise talks that open a window into a new subject. Past guests have shared perspectives on robotics, investments and the day-to-day reality of hands-on professions.</span>
            <span class="work-project-cta"><span data-i18n="work_project_08_cta">Follow Rotaract Passau</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-nikolaus" id="project-nikolaus">
        <a class="work-project-link" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art work-project-art--photo">
            <img class="work-art-photo" src="<?php echo esc_url($theme_images . 'work-st-nicholas.jpeg'); ?>" alt="Rotaract members wearing festive hats and preparing small gifts" width="1242" height="1600" loading="lazy" decoding="async">
            <span class="work-art-index">EP. 09</span>
            <span class="work-art-title" data-i18n-html="work_project_09_art">ST<br>NICHOLAS<br>ACTION</span>
            <span class="work-art-stamp" data-i18n="work_project_09_stamp">A SEASONAL ROTARACT ACTION</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_09_category">Community · Seasonal action</span>
              <span data-i18n="work_project_09_when">During the winter season</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_09_title">St Nicholas action</span>
            <span class="work-project-description" data-i18n="work_project_09_text">A festive Rotaract Passau community action, captured with members preparing small gifts during the winter season.</span>
            <span class="work-project-cta"><span data-i18n="work_project_09_cta">Follow Rotaract Passau</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-dult" id="project-dult">
        <a class="work-project-link" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art work-project-art--photo">
            <img class="work-art-photo" src="<?php echo esc_url($theme_images . 'work-dult.jpeg'); ?>" alt="Rotaract members enjoying the Passauer Dult together" width="1242" height="1600" loading="lazy" decoding="async">
            <span class="work-art-index">EP. 10</span>
            <span class="work-art-title" data-i18n-html="work_project_10_art">PASSAU<br>DULT</span>
            <span class="work-art-stamp" data-i18n="work_project_10_stamp">A SHARED NIGHT OUT</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_10_category">Club life · Community</span>
              <span data-i18n="work_project_10_when">A shared visit</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_10_title">Passauer Dult</span>
            <span class="work-project-description" data-i18n="work_project_10_text">Members of Rotaract Passau sharing an evening together at the Passauer Dult.</span>
            <span class="work-project-cta"><span data-i18n="work_project_10_cta">Follow Rotaract Passau</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-hsg" id="project-hsg-info">
        <a class="work-project-link" href="https://www.instagram.com/rotaractpassau/" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art" aria-hidden="true">
            <span class="work-art-index">EP. 11</span>
            <span class="work-art-title" data-i18n-html="work_project_11_art">MEET<br>ROTARACT.</span>
            <span class="work-art-stamp" data-i18n="work_project_11_stamp">PASSAU · CAMPUS</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_11_category">Community · Outreach</span>
              <span data-i18n="work_project_11_when">Meet us on campus</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_11_title">Meet Rotaract</span>
            <span class="work-project-description" data-i18n="work_project_11_text">Members share information about Rotaract Passau and the club’s work at a campus information stand.</span>
            <span class="work-project-cta"><span data-i18n="work_project_11_cta">Follow Rotaract Passau</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>

      <article class="work-project work-project-donation" id="project-tafel-donation">
        <a class="work-project-link" href="https://www.caritas-passau.de/hilfe-und-beratung/passauer-tafel/passauer-tafel" target="_blank" rel="noopener noreferrer">
          <span class="work-project-art work-project-art--photo">
            <img class="work-art-photo" src="<?php echo esc_url($theme_images . 'work-tafel-cheque.jpeg'); ?>" alt="Rotaract Passau and LEO-Club Passau presenting a donation cheque to the Passauer Tafel" width="1242" height="1600" loading="lazy" decoding="async">
            <span class="work-art-index">EP. 12</span>
            <span class="work-art-title" data-i18n-html="work_project_12_art">GOOD<br>FOR<br>PASSAU.</span>
            <span class="work-art-stamp" data-i18n="work_project_12_stamp">€2,500 · 9 FEBRUARY 2026</span>
          </span>
          <span class="work-project-copy">
            <span class="work-project-meta">
              <span data-i18n="work_project_12_category">Community · Local support</span>
              <span data-i18n="work_project_12_when">9 February 2026</span>
            </span>
            <span class="work-project-title" data-i18n="work_project_12_title">Supporting the Passauer Tafel</span>
            <span class="work-project-description" data-i18n="work_project_12_text">On 9 February 2026, Rotaract Passau and LEO-Club Passau presented a €2,500 donation to the Passauer Tafel.</span>
            <span class="work-project-cta"><span data-i18n="work_project_12_cta">Learn about the Passauer Tafel</span><span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </article>
        </div>
      </div>
    </div>
  </section>

  <section class="work-outro" aria-labelledby="work-outro-title">
    <p class="work-section-kicker" data-i18n="work_outro_kicker">YOUR CHAPTER COULD BE NEXT</p>
    <h2 id="work-outro-title" data-i18n="work_outro_title">GOOD IDEAS<br>LIKE GOOD COMPANY.</h2>
    <a href="<?php echo esc_url(home_url('/join/')); ?>" class="work-outro-link">
      <span data-i18n="work_outro_cta">Find your way in</span>
      <span aria-hidden="true">↗</span>
    </a>
  </section>
</main>

<?php get_footer(); ?>
