<?php get_header(); ?>

<!--------- Main Content Start --------->
<main id="main-content" tabindex="-1">
    <?php if (have_posts()) { ?>
        <?php while (have_posts()) {
            the_post(); ?>
            <article <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php } ?>
    <?php } else { ?>
        <p><?php esc_html_e('No content found.', 'university-theme'); ?></p>
    <?php } ?>
</main>
<!--------- Main Content End --------->

<?php get_footer(); ?>
