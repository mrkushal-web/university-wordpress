<?php get_header(); ?>
<?php if (have_posts()) {
    while (have_posts()) {
        the_post(); ?>

        <!--------- Programme Banner Section Start --------->
        <section class="programme_banner">
            <div class="container">
                <h1><?php the_title(); ?></h1>
            </div>
        </section>
        <!--------- Programme Banner Section End --------->

        <!--------- Programme Details Section Start --------->
        <main id="main-content" tabindex="-1" class="single_programme">
            <div class="container">
                <nav class="single_programme_breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url(home_url('/')); ?>" data-track="<?php echo program_track_attr('link', 'home', 'breadcrumb', 'componentLink'); ?>">Home</a>
                    <span aria-hidden="true">/</span>
                    <a href="<?php echo esc_url(get_post_type_archive_link('program')); ?>" data-track="<?php echo program_track_attr('link', 'programmes', 'breadcrumb', 'componentLink'); ?>">
                        Programmes
                    </a>
                    <?php $program_types = get_the_terms(get_the_ID(), 'program-type'); ?>
                    <?php if ($program_types && !is_wp_error($program_types)) { ?>
                        <?php foreach ($program_types as $program_type) { ?>
                            <?php $term_link = get_term_link($program_type); ?>
                            <?php if (!is_wp_error($term_link)) { ?>
                                <span aria-hidden="true">/</span>
                                <a href="<?php echo esc_url($term_link); ?>" data-track="<?php echo program_track_attr('link', 'programme-type-' . $program_type->term_id, 'breadcrumb', 'componentLink'); ?>">
                                    <?php echo esc_html($program_type->name); ?>
                                </a>
                            <?php } ?>
                        <?php } ?>
                    <?php } ?>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page"><?php the_title(); ?></span>
                </nav>
                <?php if (post_password_required()) { ?>
                    <?php echo get_the_password_form(); ?>
                <?php } else { ?>
                    <?php if (has_post_thumbnail()) { ?>
                        <div class="single_programme_image">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php } ?>
                    <div class="single_programme_info">
                        <?php if (get_post_meta(get_the_ID(), 'academic_year', true)) { ?>
                            <div class="programme_info_item">
                                <span>Academic Year</span>
                                <h3><?php echo esc_html(get_post_meta(get_the_ID(), 'academic_year', true)); ?></h3>
                            </div>
                        <?php } ?>
                        <?php if (get_post_meta(get_the_ID(), 'duration', true)) { ?>
                            <div class="programme_info_item">
                                <span>Duration</span>
                                <h3><?php echo esc_html(get_post_meta(get_the_ID(), 'duration', true)); ?></h3>
                            </div>
                        <?php } ?>
                    </div>

                    <!--------- Programme CTA Section Start --------->
                    <div class="programme_cta" data-wp-interactive="university" <?php echo wp_interactivity_data_wp_context(array('isMenuOpen' => false)); ?>>
                        <a href="#lead_popup"
                           class="programme_cta_apply"
                           data-wp-on--click="actions.openLeadPopup"
                           aria-haspopup="dialog"
                           aria-controls="lead_popup"
                           data-track="<?php echo program_track_attr('link', 'apply-now', 'programme-overview', 'componentLink'); ?>">
                            Apply Now
                        </a>
                        <button type="button"
                                class="programme_cta_enquire"
                                data-wp-on--click="actions.openLeadPopup"
                                aria-haspopup="dialog"
                                aria-controls="lead_popup"
                                data-track="<?php echo program_track_attr('button', 'open-enquiry-form', 'programme-overview', 'componentButton'); ?>">
                            Enquire Now
                        </button>
                    </div>
                    <!--------- Programme CTA Section End --------->

                    <?php if (has_excerpt()) { ?>
                        <div class="single_programme_intro">
                            <p><?php echo esc_html(get_the_excerpt()); ?></p>
                        </div>
                    <?php } ?>
                    <?php the_content(); ?>
                    <?php if (get_post_meta(get_the_ID(), 'content_sections', true)) { ?>
                        <div class="programme_details_sections">
                            <?php foreach (get_post_meta(get_the_ID(), 'content_sections', true) as $section) { ?>
                                <section class="programme_detail_section">
                                    <?php if (!empty($section['image'])) { ?>
                                        <div class="programme_detail_image">
                                            <?php echo wp_get_attachment_image(absint($section['image']), 'large'); ?>
                                        </div>
                                    <?php } ?>
                                    <div class="programme_detail_content">
                                        <?php if (!empty($section['title'])) { ?>
                                            <h2><?php echo esc_html($section['title']); ?></h2>
                                        <?php } ?>
                                        <?php if (!empty($section['description'])) { ?>
                                            <?php echo university_track_html_links(wp_kses_post(wpautop($section['description'])), 'programme-overview', 'content-link'); ?>
                                        <?php } ?>
                                    </div>
                                </section>
                            <?php } ?>
                        </div>
                    <?php } ?>
                    <a class="back_programmes" href="<?php echo esc_url(get_post_type_archive_link('program')); ?>" data-track="<?php echo program_track_attr('link', 'back-to-programmes', 'programme-overview', 'componentLink'); ?>">
                        &larr; Back to Programmes
                    </a>
                <?php } ?>
            </div>
        </main>
        <!--------- Programme Details Section End --------->

    <?php }
} ?>
<?php get_footer(); ?>
