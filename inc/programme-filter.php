<?php
if (!defined('ABSPATH')) { exit; }

/*--------- Programme Filter Helpers Start ---------*/
function university_programme_filters() {
    $filters = array('all' => array('label' => 'All', 'url' => get_post_type_archive_link('program')));
    foreach (array('undergraduate', 'postgraduate') as $slug) {
        $term = get_term_by('slug', $slug, 'program-type');
        if ($term && !is_wp_error($term)) {
            $url = get_term_link($term);
            if (!is_wp_error($url)) {
                $filters[$slug] = array('label' => $term->name, 'url' => $url);
            }
        }
    }
    return $filters;
}

function university_programme_results($filter) {
    $filters = university_programme_filters();
    $count = 0;
    ob_start();
    foreach ($filters as $slug => $item) {
        if ($slug === 'all' || ($filter !== 'all' && $filter !== $slug)) { continue; }
        $term = get_term_by('slug', $slug, 'program-type');
        if (!$term || is_wp_error($term)) { continue; }
        $query = new WP_Query(array(
            'post_type' => 'program', 'post_status' => 'publish',
            'posts_per_page' => -1, 'no_found_rows' => true,
            'orderby' => 'title', 'order' => 'ASC',
            'tax_query' => array(array('taxonomy' => 'program-type', 'field' => 'term_id', 'terms' => $term->term_id))
        ));
        if (!$query->have_posts()) { continue; }
        $count += $query->post_count;
        ?>
        <section class="programme_group">
            <?php if ($filter === 'all') { ?>
                <div class="programme_group_heading"><h2><?php echo esc_html($item['label']); ?> Programmes</h2></div>
            <?php } ?>
            <?php if ($term->description) { ?>
                <div class="programme_intro"><?php echo university_track_html_links(wp_kses_post(wpautop($term->description)), 'programme-listing', 'content-link'); ?></div>
            <?php } ?>
            <div class="programme_grid">
                <?php while ($query->have_posts()) { $query->the_post();
                    get_template_part('template-parts/programme-card', null, array('post_id' => get_the_ID(), 'heading_level' => $filter === 'all' ? 3 : 2));
                } ?>
            </div>
        </section>
        <?php
        wp_reset_postdata();
    }
    if (!$count) { ?> <p class="programme_empty">No programmes found.</p> <?php }
    return array('html' => ob_get_clean(), 'count' => $count);
}
/*--------- Programme Filter Helpers End ---------*/

/*--------- Programme Filter REST API Start ---------*/
function university_register_programme_filter_route() {
    register_rest_route('programs/v1', '/listing', array(
        'methods' => WP_REST_Server::READABLE,
        'permission_callback' => '__return_true',
        'callback' => 'university_programme_filter_response',
        'args' => array('filter' => array('default' => 'all', 'type' => 'string', 'enum' => array('all', 'undergraduate', 'postgraduate')))
    ));
}
add_action('rest_api_init', 'university_register_programme_filter_route');

function university_programme_filter_response($request) {
    $filter = $request->get_param('filter');
    $filters = university_programme_filters();
    if (!isset($filters[$filter])) {
        return new WP_Error('invalid_programme_filter', 'Invalid programme filter.', array('status' => 400));
    }
    return rest_ensure_response(university_programme_results($filter));
}
/*--------- Programme Filter REST API End ---------*/
