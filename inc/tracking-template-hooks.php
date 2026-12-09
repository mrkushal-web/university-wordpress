<?php

if (!defined('ABSPATH')) {
    exit;
}

/*--------- Dynamic Menu Tracking Start ---------*/

function university_track_menu_links($atts, $menu_item, $args, $depth) {

    if (empty($args->theme_location) || !in_array($args->theme_location, array('primary-menu', 'footer-menu'), true)) {
        return $atts;
    }

    $section = $args->theme_location === 'primary-menu' ? 'header' : 'footer';
    $label = sanitize_title($menu_item->title);

    if (!$label || strlen($label) > 100 || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $label)) {
        $label = 'menu-item-' . absint($menu_item->ID);
    }

    // The menu walker escapes attribute values when rendering them.
    $atts['data-track'] = html_entity_decode(
        program_track_attr('link', $label, $section, 'componentLink'),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );

    return $atts;

}

add_filter('nav_menu_link_attributes', 'university_track_menu_links', 10, 4);

/*--------- Dynamic Menu Tracking End ---------*/


/*--------- Generated HTML Tracking Start ---------*/

function university_track_html_links($html, $section, $label) {

    if (!is_string($html) || $html === '') {
        return $html;
    }

    $processor = new WP_HTML_Tag_Processor($html);

    while ($processor->next_tag('A')) {

        if ($processor->get_attribute('href') === null || $processor->get_attribute('data-track') !== null) {
            continue;
        }

        // The HTML tag processor escapes the raw attribute value itself.
        $processor->set_attribute('data-track', html_entity_decode(
            program_track_attr('link', $label, $section, 'componentLink'),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        ));

    }

    return $processor->get_updated_html();

}

function university_track_programme_content($content) {

    if (is_singular('program') && in_the_loop() && is_main_query()) {
        return university_track_html_links($content, 'programme-overview', 'content-link');
    }

    return $content;

}

add_filter('the_content', 'university_track_programme_content', 99);

/*--------- Generated HTML Tracking End ---------*/
