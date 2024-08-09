<?php

namespace Tomorrow;

use Dotenv\Dotenv;
use Timber\Site;
use Timber\Timber;

// If accessed directly, exit
if ( ! defined( 'ABSPATH' ) ) exit;

Timber::init();

Timber::$dirname = [ 'templates', 'views' ];

class Bootstrap extends Site {
	public function __construct() {
        // Check if the .env file exists and load the environment variables from outside the wordpress directory
        if ( file_exists( ABSPATH . '../.env' ) ) {
            $dotenv = Dotenv::createImmutable( ABSPATH . '..' );
            $dotenv->load();
        }

		// Add filters
		add_action( 'after_setup_theme', 				[ $this, 'theme_supports' ] );
        add_action( 'acf/init', 						[ $this, 'acf_google_api_key' ] );
        add_filter( 'rest_endpoints', 					[ $this, 'disable_users_endpoint' ] );
		add_filter( 'timber/context', 					[ $this, 'add_to_context' ] );
		add_filter( 'timber/twig', 						[ $this, 'add_to_twig' ] );
		add_filter( 'timber/twig/environment/options', 	[ $this, 'update_twig_environment_options' ] );
		add_filter( 'upload_mimes', 					[ $this, 'allow_unfiltered_uploads' ] );
		add_filter( 'xmlrpc_enabled', 					'__return_false' );

        // Require each adjacent PHP file in the current directory (excluding this file)
        foreach ( glob( __DIR__ . '/*.php' ) as $file ) {
            if ( __FILE__ !== $file ) require_once $file;
        }

		parent::__construct();
	}

	/**
	 * Add global context to Timber.
	 */
	public function add_to_context( $context ) {
		$context['main_menu']   		= Timber::get_menu( 'Main Menu' );
		$context['secondary_menu']   	= Timber::get_menu( 'Secondary Menu' );
        $context['footer_menu'] 		= Timber::get_menu( 'Footer Menu' );
		$context['site']        		= $this;

		// Add ACF options page to context if ACf is installed
		if ( class_exists( 'acf' ) ) $context['options'] = get_fields( 'options' );

		return $context;
	}

	public function theme_supports() {
		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

        /**
         * Add excerpt support to pages
         */
        add_post_type_support( 'page', 'excerpt' );

        /**
         * Add support for menus
         */
		add_theme_support( 'menus' );

		/**
		 * Add support for custom logo in Appearance > Customize
		 */
		add_theme_support( 'custom-logo' );
	}

    /**
     * Register google API key for ACF Maps
     */
    public function acf_google_api_key() {
		if ( function_exists( 'acf_update_setting' ) ) acf_update_setting( 'google_api_key', 'AIzaSyDsFJivZIqBxJRK3ZWHEX3WwFHzzpdNDrY' );
    }

	/**
	 * Allow unfiltered uploads for certain users.
	 */
	public function allow_unfiltered_uploads( $mimes ) {
		$mimes['svg'] = 'image/svg+xml';

		return $mimes;
	}

	/**
	 * Append twig with various filters.
	 *
	 * @param Twig\Environment $twig get extension.
	 */
	public function add_to_twig( $twig ) {
        // Add the random filter
		$twig->addFilter( new \Twig\TwigFilter( 'random', function ( $array ) {
			return $array[ array_rand( $array ) ];
		} ) );

        // Separate any words with a slash in theme
        $twig->addFilter( new \Twig\TwigFilter( 'separate_slash', function ( $text ) {
			return preg_replace( '/\//', ' / ', $text );
        } ) );

		// Prepend the current string with the theme path
		$twig->addFilter( new \Twig\TwigFilter( 'theme', function ( $path ) {
			return get_template_directory_uri() . $path;
		} ) );
	
		return $twig;
	}

	/**
	 * Updates Twig environment options.
	 *
	 * @link https://twig.symfony.com/doc/2.x/api.html#environment-options
	 *
	 * \@param array $options An array of environment options.
	 *
	 * @return array
	 */
	function update_twig_environment_options( $options ) {
	    // $options['autoescape'] = true;

	    return $options;
	}

    /**
     * Disable access to Users in API
     */
    public function disable_users_endpoint( $endpoints ) {
        if ( isset( $endpoints['/wp/v2/users'] ) ) unset( $endpoints['/wp/v2/users'] );
        if ( isset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] ) ) unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );

        return $endpoints;
    }
}