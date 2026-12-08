<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*--------- Program Rewrite Rules Start ---------*/

function university_program_rewrite_rules() {

    add_rewrite_rule(
        '^programmes/(undergraduate|postgraduate)/?$',
        'index.php?program-type=$matches[1]',
        'top'
    );

}

add_action( 'init', 'university_program_rewrite_rules', 20 );

/*--------- Program Rewrite Rules End ---------*/


/*--------- Program Type Permalink Start ---------*/

function university_program_type_permalink( $url, $term, $taxonomy ) {

    if ( 'program-type' === $taxonomy &&
        in_array( $term->slug, array( 'undergraduate', 'postgraduate' ), true ) ) {

        return home_url(
            user_trailingslashit( 'programmes/' . $term->slug )
        );

    }

    return $url;

}

add_filter( 'term_link', 'university_program_type_permalink', 10, 3 );

/*--------- Program Type Permalink End ---------*/


/*--------- Reserved Program Slugs Start ---------*/

function university_reserved_program_slugs( $is_bad_slug, $slug, $post_type ) {

    if ( 'program' === $post_type &&
        in_array( $slug, array( 'undergraduate', 'postgraduate' ), true ) ) {

        return true;

    }

    return $is_bad_slug;

}

add_filter( 'wp_unique_post_slug_is_bad_flat_slug', 'university_reserved_program_slugs', 10, 3 );

/*--------- Reserved Program Slugs End ---------*/


/*--------- Flush Rewrite Rules Start ---------*/

function university_flush_rewrite_rules() {

    flush_rewrite_rules();

}

add_action( 'after_switch_theme', 'university_flush_rewrite_rules' );

/*--------- Flush Rewrite Rules End ---------*/



/*--------- Programme Ordering Start ---------*/

function university_programme_ordering($query) {

    if (!is_admin() && $query->is_main_query()) {

        if ($query->is_tax('program-type')) {

            $query->set('orderby', 'title');
            $query->set('order', 'ASC');

        }

    }

}

add_action('pre_get_posts', 'university_programme_ordering');

/*--------- Programme Ordering End ---------*/