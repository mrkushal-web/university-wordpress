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
    <noscript>
        <style>
            @media (max-width: 991px) {
                .university_header .header_inner { flex-wrap: wrap; }
                .university_header .mobile_menu_toggle { display: none; }
                .university_header .header_navigation { display: flex; position: static; flex-direction: column; align-items: stretch; }
            }
        </style>
    </noscript>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip_link" href="#main-content" data-track="<?php echo program_track_attr('link', 'skip-to-content', 'header', 'componentLink'); ?>">Skip to content</a>

<!--------- Header Section Start --------->
<header class="university_header" data-wp-interactive="university" <?php echo wp_interactivity_data_wp_context(array('isMenuOpen' => false)); ?> data-wp-on-document--click="actions.closeMenuOnOutsideClick" data-wp-on-document--keydown="actions.closeMenuOnEscape" data-wp-on-window--resize="actions.closeMenuOnResize">
    <div class="container">
        <div class="header_inner">
            <div class="header_logo">
                <a href="<?php echo esc_url(home_url('/')); ?>" data-track="<?php echo program_track_attr('link', 'home-logo', 'header', 'componentLink'); ?>">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>" alt="University of Aberdeen Mumbai" width="781" height="321">
                </a>
            </div>
            <button type="button" class="mobile_menu_toggle" aria-label="Open navigation menu" aria-expanded="false" aria-controls="header_navigation" data-wp-on--click="actions.toggleMenu" data-wp-bind--aria-expanded="context.isMenuOpen" data-wp-bind--aria-label="state.menuLabel" data-wp-class--active="context.isMenuOpen" data-track="<?php echo program_track_attr('button', 'mobile-menu-toggle', 'header', 'componentButton'); ?>">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="header_navigation" id="header_navigation" data-wp-class--active="context.isMenuOpen" data-wp-on--click="actions.closeMenuOnLinkClick">
                <nav class="header_menu" aria-label="Primary navigation">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary-menu',
                        'container'      => false,
                        'menu_class'     => 'primary_menu',
                        'fallback_cb'    => false,
                        'depth'          => 1
                    ));
                    ?>

                </nav>
                <div class="header_button">
                    <button type="button" class="apply_now_btn" data-lead-popup="open" data-wp-on--click="actions.openLeadPopup" aria-haspopup="dialog" aria-controls="lead_popup" data-track="<?php echo program_track_attr('button', 'apply-now', 'header', 'componentButton'); ?>">
                        Apply Now
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="header_bottom">
        <div class="container">
            <div class="header_bottom_inner">
                <a href="https://www.abdn.ac.uk/" target="_blank" rel="noopener noreferrer" data-track="<?php echo program_track_attr('link', 'university-aberdeen-uk', 'header', 'componentLink'); ?>">
                    University of Aberdeen UK
                </a>
            </div>
        </div>
    </div>
</header>
<!--------- Header Section End --------->
