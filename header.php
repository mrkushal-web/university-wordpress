<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<!--------- Header Section Start --------->

<header class="university_header">

    <div class="container">

        <div class="header_inner">

            <div class="header_logo">

                <a href="<?php echo esc_url(home_url('/')); ?>">

                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>" alt="University of Aberdeen Mumbai" width="781" height="321">

                </a>

            </div>

            <button type="button" class="mobile_menu_toggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="header_navigation">

                <span></span>
                <span></span>
                <span></span>

            </button>

            <div class="header_navigation" id="header_navigation">

                <nav class="header_menu" aria-label="Primary navigation">

                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary-menu',
                        'container'      => false,
                        'menu_class'     => 'primary-menu',
                        'fallback_cb'    => false,
                        'depth'          => 1
                    ));
                    ?>

                </nav>

                <div class="header_button">

                    <a href="#lead_popup" class="apply_now_btn" data-lead-popup="open">

                        Apply Now

                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="header_bottom">

        <div class="container">

            <div class="header_bottom_inner">

                <a href="https://www.abdn.ac.uk/" target="_blank" rel="noopener noreferrer">

                    University of Aberdeen UK

                </a>

            </div>

        </div>

    </div>

</header>

<!--------- Header Section End --------->