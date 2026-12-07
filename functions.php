<?php

function rotaract_assets() {
    $theme_version = 'rotaract-2026-11-25-agenda-calendar';

    wp_enqueue_style(
        'rotaract-style',
        get_stylesheet_directory_uri() . '/style.css',
        array(),
        $theme_version
    );

    wp_enqueue_script(
        'rotaract-animations',
        get_stylesheet_directory_uri() . '/assets/js/animations.js',
        array(),
        $theme_version,
        true
    );

    wp_enqueue_script(
        'rotaract-language-switcher',
        get_stylesheet_directory_uri() . '/assets/js/language-switcher.js',
        array(),
        $theme_version,
        true
    );

    if (is_front_page()) {
        wp_enqueue_style(
            'rotaract-home-restored-style',
            get_stylesheet_directory_uri() . '/assets/css/home-restored.css',
            array('rotaract-style'),
            $theme_version
        );

        wp_enqueue_script(
            'rotaract-home-hero-scroll',
            get_stylesheet_directory_uri() . '/assets/js/home-hero-scroll.js',
            array(),
            $theme_version,
            true
        );
    }

    if (is_page('work') || is_page_template('page-work.php') || get_query_var('rotaract_work')) {
        wp_enqueue_style(
            'rotaract-work-style',
            get_stylesheet_directory_uri() . '/assets/css/work.css',
            array('rotaract-style'),
            $theme_version
        );

        wp_enqueue_script(
            'rotaract-work-hero-scroll',
            get_stylesheet_directory_uri() . '/assets/js/work-hero-scroll.js',
            array(),
            $theme_version,
            true
        );

        wp_enqueue_script(
            'rotaract-work-horizontal-scroll',
            get_stylesheet_directory_uri() . '/assets/js/work-horizontal-scroll.js',
            array(),
            $theme_version,
            true
        );
    }

    if (is_page('contact') || is_page_template('page-contact.php') || get_query_var('rotaract_contact')) {
        wp_enqueue_style(
            'rotaract-contact-style',
            get_stylesheet_directory_uri() . '/assets/css/contact.css',
            array('rotaract-style'),
            $theme_version
        );
    }

    if (is_page('program') || get_query_var('rotaract_program')) {
        wp_enqueue_style(
            'rotaract-agenda-style',
            get_stylesheet_directory_uri() . '/assets/css/agenda-plan.css',
            array('rotaract-style'),
            $theme_version
        );
    }

    if (is_page('team') || is_page_template('page-team.php')) {
        wp_enqueue_style(
            'rotaract-team-style',
            get_stylesheet_directory_uri() . '/assets/css/team.css',
            array('rotaract-style'),
            $theme_version
        );
    }

}

add_action(
    'wp_enqueue_scripts',
    'rotaract_assets'
);

function rotaract_register_program_route() {
    add_rewrite_rule('^program/?$', 'index.php?rotaract_program=1', 'top');
}
add_action('init', 'rotaract_register_program_route');

function rotaract_register_work_route() {
    add_rewrite_rule('^work/?$', 'index.php?rotaract_work=1', 'top');
}
add_action('init', 'rotaract_register_work_route');

function rotaract_register_contact_route() {
    add_rewrite_rule('^contact/?$', 'index.php?rotaract_contact=1', 'top');
}
add_action('init', 'rotaract_register_contact_route');

function rotaract_register_join_route() {
    add_rewrite_rule('^join/?$', 'index.php?rotaract_join=1', 'top');
}
add_action('init', 'rotaract_register_join_route');

function rotaract_program_query_vars($query_vars) {
    $query_vars[] = 'rotaract_program';
    return $query_vars;
}
add_filter('query_vars', 'rotaract_program_query_vars');

function rotaract_work_query_vars($query_vars) {
    $query_vars[] = 'rotaract_work';
    return $query_vars;
}
add_filter('query_vars', 'rotaract_work_query_vars');

function rotaract_contact_query_vars($query_vars) {
    $query_vars[] = 'rotaract_contact';
    return $query_vars;
}
add_filter('query_vars', 'rotaract_contact_query_vars');

function rotaract_join_query_vars($query_vars) {
    $query_vars[] = 'rotaract_join';
    return $query_vars;
}
add_filter('query_vars', 'rotaract_join_query_vars');

function rotaract_program_404_override($preempt, $query) {
    if ($query->get('rotaract_program')) {
        $query->is_404 = false;
        $query->is_page = true;
        $query->is_singular = true;
        $query->is_home = false;
        return true;
    }

    return $preempt;
}
add_filter('pre_handle_404', 'rotaract_program_404_override', 10, 2);

function rotaract_work_404_override($preempt, $query) {
    if ($query->get('rotaract_work')) {
        $query->is_404 = false;
        $query->is_page = true;
        $query->is_singular = true;
        $query->is_home = false;
        return true;
    }

    return $preempt;
}
add_filter('pre_handle_404', 'rotaract_work_404_override', 10, 2);

function rotaract_contact_404_override($preempt, $query) {
    if ($query->get('rotaract_contact')) {
        $query->is_404 = false;
        $query->is_page = true;
        $query->is_singular = true;
        $query->is_home = false;
        return true;
    }

    return $preempt;
}
add_filter('pre_handle_404', 'rotaract_contact_404_override', 10, 2);

function rotaract_join_404_override($preempt, $query) {
    if ($query->get('rotaract_join')) {
        $query->is_404 = false;
        $query->is_page = true;
        $query->is_singular = true;
        $query->is_home = false;
        return true;
    }

    return $preempt;
}
add_filter('pre_handle_404', 'rotaract_join_404_override', 10, 2);

function rotaract_program_template($template) {
    if (get_query_var('rotaract_program')) {
        return get_stylesheet_directory() . '/page-program.php';
    }

    return $template;
}
add_filter('template_include', 'rotaract_program_template');

function rotaract_work_template($template) {
    if (get_query_var('rotaract_work')) {
        return get_stylesheet_directory() . '/page-work.php';
    }

    return $template;
}
add_filter('template_include', 'rotaract_work_template');

function rotaract_contact_template($template) {
    if (get_query_var('rotaract_contact')) {
        return get_stylesheet_directory() . '/page-contact.php';
    }

    return $template;
}
add_filter('template_include', 'rotaract_contact_template');

function rotaract_join_template($template) {
    if (get_query_var('rotaract_join')) {
        return get_stylesheet_directory() . '/page-join.php';
    }

    return $template;
}
add_filter('template_include', 'rotaract_join_template');

function rotaract_flush_program_route_once() {
    if (!get_option('rotaract_program_route_flushed')) {
        flush_rewrite_rules(false);
        update_option('rotaract_program_route_flushed', '1');
    }
}
add_action('init', 'rotaract_flush_program_route_once', 99);

function rotaract_flush_work_route_once() {
    if (!get_option('rotaract_work_route_flushed')) {
        flush_rewrite_rules(false);
        update_option('rotaract_work_route_flushed', '1');
    }
}
add_action('init', 'rotaract_flush_work_route_once', 99);

function rotaract_flush_contact_route_once() {
    if (!get_option('rotaract_contact_route_flushed')) {
        flush_rewrite_rules(false);
        update_option('rotaract_contact_route_flushed', '1');
    }
}
add_action('init', 'rotaract_flush_contact_route_once', 99);

function rotaract_flush_join_route_once() {
    if (!get_option('rotaract_join_route_flushed')) {
        flush_rewrite_rules(false);
        update_option('rotaract_join_route_flushed', '1');
    }
}
add_action('init', 'rotaract_flush_join_route_once', 99);