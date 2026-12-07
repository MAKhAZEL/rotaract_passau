<?php
/*
Template Name: Program Agenda
*/
$theme_images = get_stylesheet_directory_uri() . '/images/';
$agenda_months = array(
    array('month' => '2026-10', 'label' => 'agenda_month_october'),
    array('month' => '2026-11', 'label' => 'agenda_month_november'),
    array('month' => '2026-12', 'label' => 'agenda_month_december'),
    array('month' => '2027-01', 'label' => 'agenda_month_january'),
    array('month' => '2027-02', 'label' => 'agenda_month_february'),
    array('month' => '2027-03', 'label' => 'agenda_month_march'),
);
$agenda_events = array(
    array('date' => '2026-10-01', 'title' => 'agenda_event_01', 'detail' => 'agenda_detail_01'),
    array('date' => '2026-10-05', 'date_label' => 'agenda_date_orientation_week', 'title' => 'agenda_event_02', 'detail' => 'agenda_detail_02'),
    array('date' => '2026-10-15', 'title' => 'agenda_event_03', 'detail' => 'agenda_detail_03'),
    array('date' => '2026-10-21', 'title' => 'agenda_event_04', 'detail' => 'agenda_detail_04'),
    array('date' => '2026-10-22', 'title' => 'agenda_event_05', 'detail' => 'agenda_detail_05'),
    array('date' => '2026-11-05', 'title' => 'agenda_event_06', 'detail' => 'agenda_detail_06'),
    array('date' => '2026-11-06', 'title' => 'agenda_event_07', 'detail' => 'agenda_detail_07'),
    array('date' => '2026-11-19', 'date_label' => 'agenda_date_blood_donation', 'title' => 'agenda_event_08', 'detail' => 'agenda_detail_08'),
    array('date' => '2026-11-26', 'title' => 'agenda_event_09', 'detail' => 'agenda_detail_09'),
    array('date' => '2026-12-04', 'date_label' => 'agenda_date_nicholas', 'title' => 'agenda_event_10', 'detail' => 'agenda_detail_10'),
    array('date' => '2026-12-06', 'title' => 'agenda_event_11', 'detail' => 'agenda_detail_11'),
    array('date' => '2026-12-11', 'title' => 'agenda_event_12', 'detail' => 'agenda_detail_12'),
    array('date' => '2026-12-17', 'title' => 'agenda_event_13', 'detail' => 'agenda_detail_13'),
    array('date' => '2026-12-23', 'title' => 'agenda_event_14', 'detail' => 'agenda_detail_14'),
    array('date' => '2027-01-05', 'date_label' => 'agenda_date_new_year', 'title' => 'agenda_event_15', 'detail' => 'agenda_detail_15', 'unscheduled' => true),
    array('date' => '2027-01-30', 'title' => 'agenda_event_16', 'detail' => 'agenda_detail_16'),
    array('date' => '2027-02-21', 'title' => 'agenda_event_17', 'detail' => 'agenda_detail_17'),
    array('date' => '2027-02-28', 'title' => 'agenda_event_18', 'detail' => 'agenda_detail_18'),
    array('date' => '2027-03-31', 'title' => 'agenda_event_19', 'detail' => 'agenda_detail_19'),
);
$agenda_events_by_date = array();
$agenda_unscheduled_events = array();
foreach ($agenda_events as $agenda_event) {
    if (!empty($agenda_event['unscheduled'])) {
        $agenda_unscheduled_events[] = $agenda_event;
    } else {
        $agenda_events_by_date[$agenda_event['date']][] = $agenda_event;
    }
}
$agenda_weekdays = array(
    'agenda_weekday_monday',
    'agenda_weekday_tuesday',
    'agenda_weekday_wednesday',
    'agenda_weekday_thursday',
    'agenda_weekday_friday',
    'agenda_weekday_saturday',
    'agenda_weekday_sunday',
);
get_header();
?>
<main class="agenda-plan-page">
  <section class="agenda-plan" aria-labelledby="agenda-plan-title">
    <img class="agenda-plan-logo" src="<?php echo esc_url($theme_images . 'rotaract-passau-logo.png'); ?>" alt="Rotaract Club Passau" width="260" height="100">
    <header class="agenda-plan-heading">
      <p class="agenda-plan-kicker" data-i18n="agenda_calendar_kicker">ROTARACT PASSAU · EVENTS</p>
      <h1 id="agenda-plan-title" data-i18n="agenda_plan_title">Semesterplan – WiSe 2026/27</h1>
      <p class="agenda-plan-intro" data-i18n="agenda_calendar_intro">Alle Termine auf einen Blick – mit kurzen Infos zu jeder Veranstaltung.</p>
    </header>

    <?php foreach ($agenda_months as $agenda_month) :
        $month_start = new DateTimeImmutable($agenda_month['month'] . '-01', wp_timezone());
        $days_in_month = (int) $month_start->format('t');
        $first_weekday = (int) $month_start->format('N') - 1;
    ?>
      <section class="agenda-month" aria-labelledby="<?php echo esc_attr($agenda_month['month']); ?>-title">
        <h2 id="<?php echo esc_attr($agenda_month['month']); ?>-title" class="agenda-month-title" data-i18n="<?php echo esc_attr($agenda_month['label']); ?>"><?php echo esc_html($month_start->format('F Y')); ?></h2>
        <p class="agenda-calendar-scroll-hint" data-i18n="agenda_calendar_scroll_hint">Swipe horizontally to see the full month.</p>
        <div class="agenda-month-scroll" tabindex="0" role="region" aria-labelledby="<?php echo esc_attr($agenda_month['month']); ?>-title">
          <div class="agenda-weekdays">
            <?php foreach ($agenda_weekdays as $weekday_key) : ?>
              <span data-i18n="<?php echo esc_attr($weekday_key); ?>"><?php echo esc_html(substr($weekday_key, 14, 3)); ?></span>
            <?php endforeach; ?>
          </div>
          <ol class="agenda-calendar-grid" aria-label="<?php echo esc_attr($month_start->format('F Y')); ?>">
            <?php for ($blank_day = 0; $blank_day < $first_weekday; $blank_day++) : ?>
              <li class="agenda-calendar-day is-empty" aria-hidden="true"></li>
            <?php endfor; ?>
            <?php for ($day_number = 1; $day_number <= $days_in_month; $day_number++) :
                $day_date = $month_start->setDate(
                    (int) $month_start->format('Y'),
                    (int) $month_start->format('n'),
                    $day_number
                );
                $date_key = $day_date->format('Y-m-d');
                $day_events = isset($agenda_events_by_date[$date_key]) ? $agenda_events_by_date[$date_key] : array();
            ?>
              <li class="agenda-calendar-day<?php echo $day_events ? ' has-event' : ''; ?>">
                <time class="agenda-calendar-date" datetime="<?php echo esc_attr($date_key); ?>"><?php echo esc_html($day_number); ?></time>
                <?php foreach ($day_events as $agenda_event) : ?>
                  <article class="agenda-calendar-event">
                    <?php if (!empty($agenda_event['date_label'])) : ?>
                      <p class="agenda-calendar-event-date" data-i18n="<?php echo esc_attr($agenda_event['date_label']); ?>"></p>
                    <?php endif; ?>
                    <h3 data-i18n="<?php echo esc_attr($agenda_event['title']); ?>"></h3>
                    <p class="agenda-calendar-event-detail" data-i18n="<?php echo esc_attr($agenda_event['detail']); ?>"></p>
                  </article>
                <?php endforeach; ?>
              </li>
            <?php endfor; ?>
          </ol>
        </div>
        <?php if ($agenda_month['month'] === '2027-01' && $agenda_unscheduled_events) : ?>
          <aside class="agenda-unscheduled" data-i18n-aria="agenda_unscheduled_aria" aria-label="Events with dates to be confirmed">
            <?php foreach ($agenda_unscheduled_events as $agenda_event) : ?>
              <article class="agenda-calendar-event">
                <p class="agenda-calendar-event-date" data-i18n="<?php echo esc_attr($agenda_event['date_label']); ?>"></p>
                <h3 data-i18n="<?php echo esc_attr($agenda_event['title']); ?>"></h3>
                <p class="agenda-calendar-event-detail" data-i18n="<?php echo esc_attr($agenda_event['detail']); ?>"></p>
              </article>
            <?php endforeach; ?>
          </aside>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  </section>
</main>
<?php get_footer(); ?>
