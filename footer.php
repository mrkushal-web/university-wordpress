<!--------- Footer Section Start --------->

<footer class="site_footer">

    <div class="container">

        <div class="footer_menu">

            <?php wp_nav_menu(array(
                'theme_location' => 'footer-menu',
                'container'      => false,
                'fallback_cb'    => false
            )); ?>

        </div>

        <div class="copyright">

            <p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></p>

        </div>

    </div>

</footer>

<!--------- Footer Section End --------->

<?php wp_footer(); ?>

</body>
</html>