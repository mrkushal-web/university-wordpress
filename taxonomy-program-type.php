<?php get_header(); ?>
<?php get_template_part('template-parts/programme-listing', null, array('filter' => get_queried_object()->slug)); ?>
<?php get_footer(); ?>
