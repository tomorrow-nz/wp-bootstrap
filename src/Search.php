<?php

namespace Tomorrow;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

class Search {
    public function __construct() {
        // Bail if ACF is not installed
        if ( ! class_exists( 'acf' ) ) return;

        // Extend WordPress search to include custom fields
        add_filter( 'posts_join', [ $this, 'acf_search_join' ] );
        add_filter( 'posts_where', [ $this, 'acf_search_where' ] );
        add_filter( 'posts_distinct', [ $this, 'acf_search_distinct' ] );
    }

    /**
     * Extend WordPress search to include custom fields
     */
    public function acf_search_join( $join ) {
        global $wpdb;

        if ( is_search() ) $join .=' LEFT JOIN '.$wpdb->postmeta. ' ON '. $wpdb->posts . '.ID = ' . $wpdb->postmeta . '.post_id ';

        return $join;
    }

    /**
     * Modify the search query with posts_where
     * http://codex.wordpress.org/Plugin_API/Filter_Reference/posts_where
     */
    public function acf_search_where( $where ) {
        global $pagenow, $wpdb;

        if ( is_search() ) {
            $where = preg_replace(
                "/\(\s*". $wpdb->posts . ".post_title\s+LIKE\s*(\'[^\']+\')\s*\)/",
                "(". $wpdb->posts . ".post_title LIKE $1) OR (" . $wpdb->postmeta . ".meta_value LIKE $1)", $where );
        }

        return $where;
    }

    /**
     * Prevent duplicates
     * http://codex.wordpress.org/Plugin_API/Filter_Reference/posts_distinct
     */
    public function acf_search_distinct( $where ) {
        global $wpdb;

        if ( is_search() ) return "DISTINCT";

        return $where;
    }

    /**
     * Initialise the class
     */
    public static function init() {
        new self();
    }
}