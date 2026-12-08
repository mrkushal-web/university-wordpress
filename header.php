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

<header class="site_header">

    <div class="container">

        <div class="site_logo">

            <?php if (has_custom_logo()) {
                the_custom_logo();
            } else { ?>

                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <?php bloginfo('name'); ?>
                </a>

            <?php } ?>

        </div>

        <nav class="primary_menu" aria-label="<?php esc_attr_e('Primary navigation', 'university-theme'); ?>">

            <?php wp_nav_menu(array(
                'theme_location' => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => false
            )); ?>

        </nav>

    </div>

</header>

<!--------- Header Section End --------->