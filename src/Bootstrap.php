<?php

namespace Tomorrow;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

use Tomorrow\AdvancedForms;
use Tomorrow\TimberSite;
use Tomorrow\Search;
use Tomorrow\Scripts;

class Bootstrap {

    /**
     * Initialise the main bootstrap class.
     */
    public function __construct() {

        // Initialise the main bootstrap class.
        $site = (new TimberSite);

        // Load the advanced forms class.
        AdvancedForms::init();

        // Load the Wordpress search extension class.
        Search::init();

        // Load the scripts init class.
        Scripts::init();
    }

    /**
     * Initialise the main bootstrap class.
     */
    public static function init() {
        return new self();
    }
}