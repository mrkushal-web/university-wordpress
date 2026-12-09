<?php get_header(); ?>
<main id="main-content" tabindex="-1">

    <!--------- Hero Slider Section Start --------->
    <section class="hero_slider" aria-label="University highlights" data-wp-interactive="university" <?php echo wp_interactivity_data_wp_context(array( 'currentSlide'=> 0, 'totalSlides' => 3, 'isSliderReady' => false )); ?> data-wp-init="callbacks.initSlider" data-wp-on--keydown="actions.handleSliderKeyboard">
        <div class="hero_slides" id="hero_slides">
            <div class="hero_slide active" <?php echo wp_interactivity_data_wp_context(array( 'slideIndex'=> 0)); ?> data-wp-class--active="state.isActiveSlide" data-wp-bind--aria-hidden="state.slideAriaHidden">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner-1.webp'); ?>" alt="Mumbai city skyline" width="1764" height="888" fetchpriority="high" decoding="async">
            </div>
            <div class="hero_slide" aria-hidden="true" <?php echo wp_interactivity_data_wp_context(array( 'slideIndex'=> 1)); ?> data-wp-class--active="state.isActiveSlide" data-wp-bind--aria-hidden="state.slideAriaHidden">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner-2.webp'); ?>" alt="Illustration of a modern university campus" width="1764" height="888" fetchpriority="low" decoding="async">
            </div>
            <div class="hero_slide" aria-hidden="true" <?php echo wp_interactivity_data_wp_context(array( 'slideIndex'=> 2)); ?> data-wp-class--active="state.isActiveSlide" data-wp-bind--aria-hidden="state.slideAriaHidden">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/banner-3.webp'); ?>" alt="Illustration of university student life" width="1764" height="888" fetchpriority="low" decoding="async">
            </div>
        </div>
        <div class="hero_overlay"></div>
        <div class="hero_content">
            <div class="container">
                <a class="hero_content_link" href="<?php echo esc_url(get_post_type_archive_link('program')); ?>" data-track="<?php echo program_track_attr('link', 'explore-programmes', 'homepage-hero', 'componentLink'); ?>">
                    <h1>Join the University of Aberdeen in India</h1>
                    <p>
                        Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world
                        <span class="hero_link_arrow" aria-hidden="true">&rarr;</span>
                    </p>
                </a>
            </div>
        </div>
        <button type="button" class="hero_arrow hero_prev" aria-label="Previous slide" aria-controls="hero_slides" data-wp-on--click="actions.previousSlide" data-wp-bind--hidden="!context.isSliderReady" hidden data-track="<?php echo program_track_attr('button', 'previous-slide', 'homepage-hero', 'componentButton'); ?>">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M15 5L8 12L15 19" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
        <button type="button" class="hero_arrow hero_next" aria-label="Next slide" aria-controls="hero_slides" data-wp-on--click="actions.nextSlide" data-wp-bind--hidden="!context.isSliderReady" hidden data-track="<?php echo program_track_attr('button', 'next-slide', 'homepage-hero', 'componentButton'); ?>">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M9 5L16 12L9 19" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
        <div class="hero_pagination" data-wp-bind--hidden="!context.isSliderReady" hidden>
            <button type="button" class="hero_dot active" aria-label="Go to slide 1" aria-current="true" <?php echo wp_interactivity_data_wp_context(array( 'slideIndex'=> 0)); ?> data-wp-on--click="actions.selectSlide" data-wp-class--active="state.isActiveSlide" data-wp-bind--aria-current="state.dotAriaCurrent" data-track="<?php echo program_track_attr('button', 'slide-1', 'homepage-hero', 'componentButton'); ?>">
            </button>
            <button type="button" class="hero_dot" aria-label="Go to slide 2" <?php echo wp_interactivity_data_wp_context(array( 'slideIndex'=> 1)); ?> data-wp-on--click="actions.selectSlide" data-wp-class--active="state.isActiveSlide" data-wp-bind--aria-current="state.dotAriaCurrent" data-track="<?php echo program_track_attr('button', 'slide-2', 'homepage-hero', 'componentButton'); ?>">
            </button>
            <button type="button" class="hero_dot" aria-label="Go to slide 3" <?php echo wp_interactivity_data_wp_context(array( 'slideIndex'=> 2)); ?> data-wp-on--click="actions.selectSlide" data-wp-class--active="state.isActiveSlide" data-wp-bind--aria-current="state.dotAriaCurrent" data-track="<?php echo program_track_attr('button', 'slide-3', 'homepage-hero', 'componentButton'); ?>">
            </button>
        </div>
        <span class="screen-reader-text hero_status" aria-live="polite" aria-atomic="true" data-wp-text="state.slideStatus">Slide 1 of 3</span>
    </section>
    <!--------- Hero Slider Section End --------->

    <!--------- Careers and Employability Section Start --------->
    <section class="careers_section">
        <div class="container">
            <div class="careers_heading">
                <h2>Careers and Employability</h2>
            </div>
            <div class="careers_grid">
                <div class="careers_image">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/careers.webp'); ?>" alt="Students at the university campus" width="687" height="385" loading="lazy" decoding="async">
                </div>
                <div class="careers_content">
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                    <p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                    <div class="careers_button">
                        <a href="<?php echo esc_url(get_post_type_archive_link('program')); ?>" class="careers_btn" data-track="<?php echo program_track_attr('link', 'see-more', 'careers-employability', 'componentLink'); ?>">
                            See More
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
        <!--------- Careers and Employability Section End --------->

    <!--------- Our Programmes Section Start --------->
    <section class="home_programmes">
        <div class="container">
            <div class="home_programmes_heading">
                <h2>Our Programmes</h2>
            </div>
            <div class="home_programmes_grid">
                <?php
                $programme_types = array(
                    'undergraduate',
                    'postgraduate'
                );
                foreach ($programme_types as $programme_slug) {
                    $programme_type = get_term_by(
                        'slug',
                        $programme_slug,
                        'program-type'
                    );
                    if (!$programme_type || is_wp_error($programme_type)) {
                        continue;
                    }

                    $programme_link = get_term_link($programme_type);
                    if (is_wp_error($programme_link)) {
                        continue;
                    }
                ?>

                    <article class="home_programme_card">
                        <div class="home_programme_image">
                            <a href="<?php echo esc_url($programme_link); ?>" data-track="<?php echo program_track_attr('link', 'programme-type-' . $programme_slug, 'homepage-programmes', 'componentCard'); ?>">
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $programme_slug . '.webp'); ?>" alt="<?php echo esc_attr($programme_type->name . ' Programmes'); ?>" width="<?php echo $programme_slug === 'undergraduate' ? 616 : 584; ?>" height="<?php echo $programme_slug === 'undergraduate' ? 343 : 311; ?>" loading="lazy" decoding="async">
                            </a>
                        </div>
                        <div class="home_programme_content">
                            <h3>
                                <a href="<?php echo esc_url($programme_link); ?>" data-track="<?php echo program_track_attr('link', 'programme-type-' . $programme_slug, 'homepage-programmes', 'componentCard'); ?>">
                                    <?php echo esc_html($programme_type->name); ?> Programmes
                                </a>
                            </h3>
                            <p><?php echo esc_html($programme_slug === 'undergraduate' ? 'Explore undergraduate study options and build a foundation for your future career.' : 'Explore postgraduate study options and develop your specialist knowledge and skills.'); ?></p>
                            <a href="<?php echo esc_url($programme_link); ?>" class="home_programme_link" aria-label="<?php echo esc_attr('See more ' . $programme_type->name . ' Programmes'); ?>" data-track="<?php echo program_track_attr('link', 'programme-type-' . $programme_slug, 'homepage-programmes', 'componentCard'); ?>">
                                <span>See More</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                <?php } ?>
            </div>
        </div>
    </section>
    <!--------- Our Programmes Section End --------->

</main>
<?php get_footer(); ?>
