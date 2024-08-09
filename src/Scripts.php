<?php

// exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

( defined( 'WP_ENV' ) == 'dev' || defined( 'WP_ENV' ) == 'development' )
    ? add_action( 'wp_enqueue_scripts', 'development_dependencies' )
    : add_action( 'wp_enqueue_scripts', 'production_dependencies' );

/**
 * Load development dependencies
 */
function development_dependencies() {
    function scaffold_dev_server_script() {
        // Check the response of the dev server
        $response = wp_remote_get( 'http://localhost:8080/src/js/main.js' );

        // If the response is an error, load the production scripts
        if ( is_wp_error( $response ) ) {
            production_dependencies();
            return;
        } else {
            echo '<script type="module" crossorigin src="http://localhost:8080/src/js/main.js"></script>';
        }
    }

    add_action('wp_head', 'scaffold_dev_server_script');
}

/**
 * Load main JS dependencies
 */
function production_dependencies() {
    $manifest = json_decode( file_get_contents( get_template_directory() . '/dist/manifest.json'), true );

    // Ensure the manifes file was parsed correctly
    if ( is_array( $manifest ) ) {
        // Loop through the manifest array and enqueue the stylesheets
        wp_enqueue_style( 'main', get_template_directory_uri() . '/dist/' . $manifest['src/js/main.css']['file'] );
        wp_enqueue_script( 'main', get_template_directory_uri() . '/dist/' . $manifest['src/js/main.js']['file'], [], '', true );
    }
}

/**
 * Load main JS dependencies used in the WP theme
 */
function initialise_external_dependencies() {
    // Bail if ACF is not installed
    if ( ! class_exists( 'acf' ) ) return;
    
	// Load mapbox scripts on relevant pages
    $sections = get_field( 'sections' );

    // Update map bool to true if the brand or team member component is found
    if ( is_array( $sections ) ) {
        foreach ( $sections as $section ) {
            // If the section is a map, enqueue the mapbox scripts
            if ( in_array( $section[ 'acf_fc_layout' ], [ 'contact_information' ] ) ) {
                wp_enqueue_script( 'mapbox-js', 'https://api.mapbox.com/mapbox-gl-js/v3.5.2/mapbox-gl.js', null, '3.5.2', false );
                wp_enqueue_style( 'mapbox-styles', 'https://api.mapbox.com/mapbox-gl-js/v3.5.2/mapbox-gl.css', null, '3.5.2', false );
            }
        }
    }
}

add_action( 'wp_enqueue_scripts', 'initialise_external_dependencies' );

/**
 * Initialise the CMS dependencies
 */
function initialise_cms_dependencies() {
    wp_enqueue_style( 'login-style', get_template_directory_uri() . '/src/css/login.css', null, '1.0.0', false );
}

add_action( 'login_enqueue_scripts', 'initialise_cms_dependencies' );

/**
 * Remove WP enqueued theme styles
 */
function remove_global_styles(){
    wp_dequeue_style( 'global-styles' );
}

add_action( 'wp_enqueue_scripts', 'remove_global_styles' );

/**
 *  Remove Emoji Icons 
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Remove Gutenberg Block Library CSS from loading on the frontend
 */
function remove_wp_block_library_css() {
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );
}

add_action( 'wp_enqueue_scripts', 'remove_wp_block_library_css' );

/**
 * Remove SEO framework html comments around scripts
 */
add_filter( 'the_seo_framework_indicator', '__return_false' );

/**
 * Remove unnecessary styles for front end forms
 */
function form_remove_enqueues() {
	// Stylized select (including user and post fields)
	wp_dequeue_script( 'select2' );
	wp_dequeue_style( 'select2' );

	// Time picker
	wp_dequeue_script( 'acf-timepicker' );
	wp_dequeue_style( 'acf-timepicker' );

	// Color picker
	wp_dequeue_script( 'wp-color-picker' );
	wp_dequeue_style( 'wp-color-picker' );
}

add_action( 'af/form/before_title', 'form_remove_enqueues' );