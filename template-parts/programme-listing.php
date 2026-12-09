<?php
if (!defined('ABSPATH')) { exit; }
$filters = university_programme_filters();
$filter = $args['filter'] ?? 'all';
if (!isset($filters[$filter])) { $filter = 'all'; }
$heading = $filter === 'all' ? 'Our Programmes' : $filters[$filter]['label'] . ' Programmes';
$results = university_programme_results($filter);
?>
<div data-wp-interactive="university-programmes" <?php echo wp_interactivity_data_wp_context(array(
    'selectedFilter' => $filter,
    'filters' => $filters,
    'endpoint' => rest_url('programs/v1/listing'),
    'loading' => false,
    'error' => '',
    'count' => $results['count'],
    'siteName' => get_bloginfo('name')
)); ?> data-wp-on-window--popstate="actions.restoreFilter">
    <!--------- Breadcrumb Section Start --------->
    <section class="breadcrumb_section">
        <div class="container">
            <nav class="breadcrumb_nav" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>" data-track="<?php echo program_track_attr('link', 'home', 'breadcrumb', 'componentLink'); ?>">Home</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo esc_url($filters['all']['url']); ?>" data-track="<?php echo program_track_attr('link', 'programmes', 'breadcrumb', 'componentLink'); ?>" data-wp-bind--hidden="state.isAll" <?php if ($filter === 'all') { echo 'hidden'; } ?>>Programmes</a>
                <span data-wp-bind--hidden="state.isAll" <?php if ($filter === 'all') { echo 'hidden'; } ?> aria-hidden="true">/</span>
                <span aria-current="page" data-wp-text="state.breadcrumb"><?php echo esc_html($filter === 'all' ? 'Programmes' : $filters[$filter]['label']); ?></span>
            </nav>
            <h1 data-wp-text="state.heading"><?php echo esc_html($heading); ?></h1>
        </div>
    </section>
    <!--------- Breadcrumb Section End --------->
    <!--------- Programmes Section Start --------->
    <main id="main-content" tabindex="-1" class="programmes_section">
        <div class="container">
            <nav class="programme_filters" aria-label="Filter programmes">
                <?php foreach ($filters as $slug => $item) { ?>
                    <a href="<?php echo esc_url($item['url']); ?>" class="programme_filter<?php echo $filter === $slug ? ' active' : ''; ?>" <?php if ($filter === $slug) { echo 'aria-current="page"'; } ?>
                        <?php echo wp_interactivity_data_wp_context(array('filterKey' => $slug)); ?>
                        data-wp-on--click="actions.selectFilter" data-wp-class--active="state.isSelected" data-wp-bind--aria-current="state.filterCurrent"
                        data-track="<?php echo program_track_attr('link', 'filter-' . $slug, 'programme-listing', 'componentLink'); ?>"><?php echo esc_html($item['label']); ?></a>
                <?php } ?>
            </nav>
            <p class="programme_filter_status" role="status" aria-live="polite" data-wp-text="state.status"><?php echo esc_html(sprintf(_n('%d programme found.', '%d programmes found.', $results['count'], 'university-theme'), $results['count'])); ?></p>
            <div data-wp-bind--aria-busy="state.busy">
                <div id="university_programme_results" data-wp-ignore><?php echo $results['html']; ?></div>
            </div>
        </div>
    </main>
    <!--------- Programmes Section End --------->
</div>
