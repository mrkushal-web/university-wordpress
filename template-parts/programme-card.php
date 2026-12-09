<?php
if (!defined('ABSPATH')) { exit; }
$post_id = absint($args['post_id'] ?? get_the_ID());
if (get_post_type($post_id) !== 'program' || get_post_status($post_id) !== 'publish') { return; }
$heading_tag = ($args['heading_level'] ?? 3) === 2 ? 'h2' : 'h3';
?>
<!--------- Programme Card Start --------->
<article class="programme_listing_card programme_shared_card">
    <a href="<?php echo esc_url(get_permalink($post_id)); ?>" data-track="<?php echo program_track_attr('link', 'programme-' . $post_id, 'programme-listing', 'componentCard'); ?>">
        <?php if (has_post_thumbnail($post_id)) { ?>
            <div class="programme_listing_image">
                <?php
                $alt = get_post_meta(get_post_thumbnail_id($post_id), '_wp_attachment_image_alt', true);
                echo get_the_post_thumbnail($post_id, 'large', array(
                    'loading' => 'lazy',
                    'alt' => $alt !== '' ? $alt : get_the_title($post_id),
                ));
                ?>
            </div>
        <?php } ?>
        <div class="programme_listing_content">
            <<?php echo $heading_tag; ?>><?php echo esc_html(get_the_title($post_id)); ?></<?php echo $heading_tag; ?>>
            <?php if (get_post_meta($post_id, 'academic_year', true)) { ?>
                <p>Academic Year: <?php echo esc_html(get_post_meta($post_id, 'academic_year', true)); ?></p>
            <?php } ?>
            <?php if (get_post_meta($post_id, 'duration', true)) { ?>
                <p>Duration: <?php echo esc_html(get_post_meta($post_id, 'duration', true)); ?></p>
            <?php } ?>
        </div>
    </a>
</article>
<!--------- Programme Card End --------->
