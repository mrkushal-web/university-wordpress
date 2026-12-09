<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<!--------- Footer Section Start --------->

<footer class="university_footer">

    <div class="footer_top">

        <div class="container">

            <div class="footer_grid">

                <div class="footer_information">

                    <div class="footer_logo">

                        <a href="<?php echo esc_url(home_url('/')); ?>" data-track="<?php echo program_track_attr('link', 'home-logo', 'footer', 'componentLink'); ?>">

                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>" alt="University of Aberdeen Mumbai" width="781" height="321">

                        </a>

                    </div>

                    <div class="footer_address">

                        <p>
                            The University of Aberdeen<br>
                            India Location,<br>
                            Mumbai
                        </p>

                        <p>
                            Tel: <a href="tel:+911212121212" data-track="<?php echo program_track_attr('link', 'telephone', 'footer', 'componentLink'); ?>">+91-1212121212</a>
                        </p>

                    </div>

                    <div class="footer_quick_links">

                        <a href="<?php echo esc_url(home_url('/contact-us/')); ?>" data-track="<?php echo program_track_attr('link', 'contact-us', 'footer', 'componentLink'); ?>">
                            Contact Us
                        </a>

                        <a href="<?php echo esc_url(home_url('/student-policies/')); ?>" data-track="<?php echo program_track_attr('link', 'student-policies', 'footer', 'componentLink'); ?>">
                            Student Policies
                        </a>

                    </div>

                </div>

                <div class="footer_social">

                    <h3>Connect With Us</h3>

                    <div class="footer_social_links">

                        <a href="https://x.com/" target="_blank" rel="noopener noreferrer" aria-label="X" data-track="<?php echo program_track_attr('link', 'social-x', 'footer', 'componentLink'); ?>">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor" d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.64 7.584H.47l8.6-9.835L0 1.154h7.594l5.243 6.932 6.064-6.933zM17.61 20.644h2.039L6.488 3.24H4.3z"/>
                            </svg>

                        </a>

                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" data-track="<?php echo program_track_attr('link', 'social-instagram', 'footer', 'componentLink'); ?>">

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="2" y="2" width="20" height="20" rx="6"/>
                                <circle cx="12" cy="12" r="4.5"/>
                                <circle cx="18" cy="6" r="1" fill="currentColor" stroke="none"/>
                            </svg>

                        </a>

                        <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" data-track="<?php echo program_track_attr('link', 'social-linkedin', 'footer', 'componentLink'); ?>">

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="currentColor" d="M22.23 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.46c.98 0 1.77-.77 1.77-1.73V1.73C24 .77 23.21 0 22.23 0zM7.12 20.45H3.56V9h3.56v11.45zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM20.45 20.45H16.9v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.13 1.45-2.13 2.94v5.67H9.37V9h3.41v1.56h.05a3.74 3.74 0 0 1 3.36-1.85c3.6 0 4.26 2.37 4.26 5.45v6.29z"/>
                            </svg>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="footer_bottom">

        <div class="container">

            <nav class="footer_menu" aria-label="Footer navigation">

                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer-menu',
                    'container'      => false,
                    'menu_class'     => 'footer_menu_list',
                    'fallback_cb'    => false,
                    'depth'          => 1
                ));
                ?>

            </nav>

            <div class="footer_copyright">

                <p>&copy; <?php bloginfo('name'); ?></p>

            </div>

        </div>

    </div>

</footer>

<!--------- Footer Section End --------->

<?php get_template_part('inc/lead-form'); ?>

<?php wp_footer(); ?>

</body>

</html>