<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*--------- Programs Post Type Start ---------*/

function university_register_programs() {

    register_post_type( 'program', array(
        'labels' => array(
            'name'          => __( 'Programs', 'university-theme' ),
            'singular_name' => __( 'Program', 'university-theme' ),
            'add_new'       => __( 'Add New', 'university-theme' ),
            'add_new_item'  => __( 'Add New Program', 'university-theme' ),
            'edit_item'     => __( 'Edit Program', 'university-theme' ),
            'all_items'     => __( 'All Programs', 'university-theme' ),
            'search_items'  => __( 'Search Programs', 'university-theme' ),
            'not_found'     => __( 'No programs found', 'university-theme' ),
        ),
        'public'       => true,
        'has_archive'  => 'programmes',
        'show_in_rest' => true,
        'hierarchical' => false,
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'rewrite'      => array(
            'slug'       => 'programmes',
            'with_front' => false,
        ),
        'supports' => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'custom-fields',
        ),
    ) );

}

add_action( 'init', 'university_register_programs' );

/*--------- Programs Post Type End ---------*/


/*--------- Program Taxonomy Start ---------*/

function university_register_program_taxonomy() {

    register_taxonomy( 'program-type', array( 'program' ), array(
        'labels' => array(
            'name'          => __( 'Program Types', 'university-theme' ),
            'singular_name' => __( 'Program Type', 'university-theme' ),
            'search_items'  => __( 'Search Program Types', 'university-theme' ),
            'all_items'     => __( 'All Program Types', 'university-theme' ),
            'edit_item'     => __( 'Edit Program Type', 'university-theme' ),
            'add_new_item'  => __( 'Add New Program Type', 'university-theme' ),
            'menu_name'     => __( 'Program Types', 'university-theme' ),
        ),
        'public'            => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => array(
            'slug'       => 'program-type',
            'with_front' => false,
        ),
    ) );

}

add_action( 'init', 'university_register_program_taxonomy', 11 );

/*--------- Program Taxonomy End ---------*/