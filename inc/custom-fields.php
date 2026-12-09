<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*--------- Program Meta Permission Start ---------*/

function university_program_meta_permission( $allowed, $meta_key, $post_id ) {
    return current_user_can( 'edit_post', $post_id );
}

/*--------- Program Meta Permission End ---------*/

/*--------- Program Custom Fields Start ---------*/

function university_register_program_meta() {
    /* Academic Year */
    register_post_meta( 'program', 'academic_year', array(
        'type'              => 'string',
        'single'            => true,
        'default'           => '',
        'show_in_rest'      => true,
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => 'university_program_meta_permission',
    ) );
    /* Duration */
    register_post_meta( 'program', 'duration', array(
        'type'              => 'string',
        'single'            => true,
        'default'           => '',
        'show_in_rest'      => true,
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => 'university_program_meta_permission',
    ) );
    /* Content Sections Repeater */
    register_post_meta( 'program', 'content_sections', array(
        'type'    => 'array',
        'single'  => true,
        'default' => array(),
        'show_in_rest' => array(
            'schema' => array(
                'type'  => 'array',
                'items' => array(
                    'type' => 'object',
                    'properties' => array(
                        'title' => array(
                            'type' => 'string',
                        ),
                        'description' => array(
                            'type' => 'string',
                        ),
                        'image' => array(
                            'type'    => 'integer',
                            'minimum' => 0,
                        ),
                    ),
                    'required' => array(
                        'title',
                        'description',
                    ),
                    'additionalProperties' => false,
                ),
            ),
        ),
        'sanitize_callback' => 'university_sanitize_content_sections',
        'auth_callback'     => 'university_program_meta_permission',
    ) );
}

add_action( 'init', 'university_register_program_meta', 20 );
/*--------- Program Custom Fields End ---------*/

/*--------- Repeater Sanitization Start ---------*/

function university_sanitize_content_sections( $sections ) {
    if ( ! is_array( $sections ) ) {
        return array();
    }

    $clean_sections = array();
    foreach ( $sections as $section ) {
        if ( ! is_array( $section ) ) {
            continue;
        }

        $image_id = isset( $section['image'] ) && is_numeric( $section['image'] ) ? absint( $section['image'] ) : 0;
        $clean_sections[] = array(
            'title'       => sanitize_text_field( is_string( $section['title'] ?? null ) ? $section['title'] : '' ),
            'description' => wp_kses_post( is_string( $section['description'] ?? null ) ? $section['description'] : '' ),
            'image'       => wp_attachment_is_image( $image_id ) ? $image_id : 0,
        );
    }

    return $clean_sections;
}

/*--------- Repeater Sanitization End ---------*/

/*--------- React Admin Assets Start ---------*/

function university_program_admin_assets() {
    $screen = get_current_screen();
    if ( ! $screen || 'program' !== $screen->post_type ) {
        return;
    }

    $asset_path = get_template_directory() . '/build/admin/index.asset.php';
    if ( ! file_exists( $asset_path ) ) {
        return;
    }

    $asset = require $asset_path;
    wp_enqueue_script(
        'university-program-admin',
        get_template_directory_uri() . '/build/admin/index.js',
        $asset['dependencies'],
        $asset['version'],
        true
    );
    if ( file_exists( get_template_directory() . '/build/admin/style-index.css' ) ) {
        wp_enqueue_style(
            'university-program-admin',
            get_template_directory_uri() . '/build/admin/style-index.css',
            array(),
            $asset['version']
        );
    } elseif ( file_exists( get_template_directory() . '/build/admin/index.css' ) ) {
        wp_enqueue_style(
            'university-program-admin',
            get_template_directory_uri() . '/build/admin/index.css',
            array(),
            $asset['version']
        );
    }
}

add_action( 'enqueue_block_editor_assets', 'university_program_admin_assets' );
/*--------- React Admin Assets End ---------*/
