<?php

/*--------- Theme Setup Start ---------*/

function university_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('responsive-embeds');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    register_nav_menus(array(
        'primary-menu' => __('Primary Menu', 'university-theme'),
        'footer-menu'  => __('Footer Menu', 'university-theme')
    ));

}

add_action('after_setup_theme', 'university_theme_setup');

/*--------- Theme Setup End ---------*/


/*--------- Enqueue Styles Start ---------*/

function university_theme_assets() {

    wp_enqueue_style(
        'university-style',
        get_stylesheet_uri(),
        array(),
        filemtime(get_stylesheet_directory() . '/style.css')
    );

}

add_action('wp_enqueue_scripts', 'university_theme_assets');

/*--------- Enqueue Styles End ---------*/


/*--------- Theme Includes Start ---------*/

require_once get_template_directory() . '/inc/post-types.php';

require_once get_template_directory() . '/inc/custom-fields.php';

require_once get_template_directory() . '/inc/routing.php';

require_once get_template_directory() . '/inc/lead-handler.php';

require_once get_template_directory() . '/inc/tracking.php';

require_once get_template_directory() . '/inc/programme-filter.php';

/*--------- Theme Includes End ---------*/


/*--------- Frontend JavaScript Start ---------*/

function university_frontend_scripts() {

    wp_enqueue_script(
        'university-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );

}

/*--------- Frontend JavaScript End ---------*/


/*--------- WordPress Interactivity API Start ---------*/

function university_interactivity_scripts() {

    if (file_exists(get_template_directory() . '/assets/js/interactivity.js')) {

        wp_enqueue_script_module(
            'university-interactivity',
            get_template_directory_uri() . '/assets/js/interactivity.js',
            array('@wordpress/interactivity'),
            filemtime(get_template_directory() . '/assets/js/interactivity.js')
        );

    }

}

add_action('wp_enqueue_scripts', 'university_interactivity_scripts');

/*--------- WordPress Interactivity API End ---------*/


/*--------- Click Tracking JavaScript Start ---------*/

function university_tracking_scripts() {

    if (file_exists(get_template_directory() . '/assets/js/tracking.js')) {

        wp_enqueue_script(
            'university-tracking',
            get_template_directory_uri() . '/assets/js/tracking.js',
            array(),
            filemtime(get_template_directory() . '/assets/js/tracking.js'),
            true
        );

        wp_localize_script(
            'university-tracking',
            'universityTracking',
            array(
                'endpoint' => esc_url_raw(rest_url('programs/v1/track')),
                'nonce'    => wp_create_nonce('wp_rest')
            )
        );

    }

}

add_action('wp_enqueue_scripts', 'university_tracking_scripts');

/*--------- Click Tracking JavaScript End ---------*/