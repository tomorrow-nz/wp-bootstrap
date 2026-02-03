<?php

namespace Tomorrow;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

class Retailer {

	/**
	 * Initialise the retailer class.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'redirect_retailers_login' ] );
		add_action( 'init', [ $this, 'create_retailer_role' ] );
		add_action( 'af/form/editing/post_created', [ $this, 'handle_created_post_meta' ], 10, 3 );
		add_action( 'af/form/editing/post_updated', [ $this, 'handle_created_post_meta' ], 10, 3 );
		add_action( 'af/form/editing/post_created', [ $this, 'form_created_post_thumbnail' ], 10, 1 );
	}

	/**
	 * Create the retailer role with subscriber capabilities.
	 */
	public function create_retailer_role() {
		add_role( 'retailer', 'Retailer', get_role( 'subscriber' )->capabilities );
	}

	/**
	 * Redirects retailers away from the WP CMS and to the retailer portal.
	 */
	public function redirect_retailers_login() {
		if ( is_admin() && in_array( 'retailer', (array) wp_get_current_user()->roles ) && ! ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
			wp_redirect( home_url() . '/retailer' );
			exit;
		}
	}

	/**
	 * When a post is created via WP Advanced forms, assign the post to the retailer store.
	 * If the generated post is an article, assign the article to the event category.
	 */
	public function handle_created_post_meta( $post, $form, $args ) {
		if ( $post->post_type === 'offer' || $post->post_type === 'job' ) {
			$user = wp_get_current_user();
			$store = get_user_meta( $user->ID, 'store', true );

			if ( $store ) update_field( 'store', $store, $post );
		}

		if ( $post->post_type === 'post' ) {
			wp_set_object_terms( $post->ID, [ 6 ], 'category' );
		}
	}

	/**
	 * Attach post thumbnail for offer submissions.
	 */
	public function form_created_post_thumbnail( $post ) {
		$image_id = af_get_field( 'image' );

		set_post_thumbnail( $post->ID, $image_id );
	}

	/**
	 * Initialise the class.
	 */
	public static function init() {
		new self();
	}
}
