<?php get_header(); ?>

<!--------- Programme Banner Section Start --------->

<section class="programme_banner">

    <div class="container">

        <h1><?php single_term_title(); ?> Programmes</h1>

    </div>

</section>

<!--------- Programme Banner Section End --------->


<!--------- Programme Listing Section Start --------->

<main id="main-content" class="programme_listing">

    <div class="container">

        <div class="programme_intro">

            <?php echo university_track_html_links(wp_kses_post(term_description()), 'programme-listing', 'content-link'); ?>

        </div>

        <?php if (have_posts()) { ?>

            <div class="programme_listing_grid">

                <?php while (have_posts()) {
                    the_post(); ?>

                    <article class="programme_listing_card">

                        <a href="<?php the_permalink(); ?>" data-track="<?php echo program_track_attr('link', 'programme-' . get_the_ID(), 'programme-listing', 'componentCard'); ?>">

                            <?php if (has_post_thumbnail()) { ?>

                                <div class="programme_listing_image">

                                    <?php the_post_thumbnail('large'); ?>

                                </div>

                            <?php } ?>

                            <div class="programme_listing_content">

                                <h2><?php the_title(); ?></h2>

                                <?php if (has_excerpt()) { ?>

                                    <p><?php echo esc_html(get_the_excerpt()); ?></p>

                                <?php } ?>

                            </div>

                        </a>

                    </article>

                <?php } ?>

            </div>

            <?php echo university_track_html_links(get_the_posts_pagination(), 'programme-listing', 'pagination'); ?>

        <?php } else { ?>

            <p>No programmes found.</p>

        <?php } ?>

    </div>

</main>

<!--------- Programme Listing Section End --------->

<?php get_footer(); ?>