<?php get_header(); ?>

<!--------- Breadcrumb Section Start --------->

<section class="breadcrumb_section">

    <div class="container">

        <nav class="breadcrumb_nav" aria-label="Breadcrumb">

            <a href="<?php echo esc_url(home_url('/')); ?>" data-track="<?php echo program_track_attr('link', 'home', 'breadcrumb', 'componentLink'); ?>">Home</a>

            <span>/</span>

            <span aria-current="page">Programmes</span>

        </nav>

        <h1>Our Programmes</h1>

    </div>

</section>

<!--------- Breadcrumb Section End --------->


<!--------- Programmes Section Start --------->

<main id="main-content" class="programmes_section">

    <div class="container">

        <?php

        $program_types = get_terms(array(
            'taxonomy'   => 'program-type',
            'hide_empty' => true,
            'orderby'    => 'name',
            'order'      => 'DESC'
        ));

        ?>

        <?php if (!is_wp_error($program_types) && !empty($program_types)) { ?>

            <?php foreach ($program_types as $program_type) { ?>

                <section class="programme_group">

                    <div class="programme_group_heading">

                        <h2>
                            <?php echo esc_html($program_type->name); ?> Programmes
                        </h2>

                        <?php if ($program_type->description) { ?>

                            <p><?php echo esc_html($program_type->description); ?></p>

                        <?php } ?>

                    </div>

                    <?php

                    $programmes = new WP_Query(array(
                        'post_type'      => 'program',
                        'post_status'    => 'publish',
                        'posts_per_page' => -1,
                        'orderby'        => 'title',
                        'order'          => 'ASC',
                        'tax_query'      => array(
                            array(
                                'taxonomy' => 'program-type',
                                'field'    => 'term_id',
                                'terms'    => $program_type->term_id
                            )
                        )
                    ));

                    ?>

                    <?php if ($programmes->have_posts()) { ?>

                        <div class="programme_grid">

                            <?php while ($programmes->have_posts()) {
                                $programmes->the_post(); ?>

                                <article class="programme_card">

                                    <?php if (has_post_thumbnail()) { ?>

                                        <a href="<?php the_permalink(); ?>" class="programme_image" data-track="<?php echo program_track_attr('link', 'programme-' . get_the_ID(), 'programme-listing', 'componentCard'); ?>">

                                            <?php the_post_thumbnail('large'); ?>

                                        </a>

                                    <?php } ?>

                                    <div class="programme_content">

                                        <h3>

                                            <a href="<?php the_permalink(); ?>" data-track="<?php echo program_track_attr('link', 'programme-' . get_the_ID(), 'programme-listing', 'componentCard'); ?>">
                                                <?php the_title(); ?>
                                            </a>

                                        </h3>

                                        <?php if (get_post_meta(get_the_ID(), 'duration', true)) { ?>

                                            <span class="programme_duration">

                                                <?php echo esc_html(get_post_meta(get_the_ID(), 'duration', true)); ?>

                                            </span>

                                        <?php } ?>

                                        <?php if (has_excerpt()) { ?>

                                            <p><?php echo esc_html(get_the_excerpt()); ?></p>

                                        <?php } ?>

                                        <a href="<?php the_permalink(); ?>" class="programme_link" data-track="<?php echo program_track_attr('link', 'programme-' . get_the_ID(), 'programme-listing', 'componentCard'); ?>">

                                            View Programme <span aria-hidden="true">&rarr;</span>

                                        </a>

                                    </div>

                                </article>

                            <?php } ?>

                        </div>

                    <?php } ?>

                    <?php wp_reset_postdata(); ?>

                </section>

            <?php } ?>

        <?php } else { ?>

            <p>No programmes found.</p>

        <?php } ?>

    </div>

</main>

<!--------- Programmes Section End --------->

<?php get_footer(); ?>