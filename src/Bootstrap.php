<?php

namespace Tomorrow;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

class Bootstrap extends TimberSite {

    /**
     * Initialise the main bootstrap class.
     */
    public function __construct() {
        parent::__construct();
        
        // Load the advanced forms class.
        AdvancedForms::init();

        // Load the Wordpress search extension class.
        Search::init();

        // Load the scripts init class.
        Scripts::init();
    }

    <?php

namespace Tomorrow;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

class Bootstrap extends TimberSite {

    /**
     * Initialise the main bootstrap class.
     */
    public function __construct() {
        parent::__construct();
        
        // Load the advanced forms class.
        AdvancedForms::init();

        // Load the Wordpress search extension class.
        Search::init();

        // Load the scripts init class.
        Scripts::init();
    }

    /**
     * Allow the context to be extended by child classes.
     */
    public function add_to_context( $context )
    {
        $context = parent::add_to_context( $context );

        return $context;
    }
}