<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

use Tomorrow\AdvancedForms;
use Tomorrow\Bootstrap;
use Tomorrow\Search;
use Tomorrow\Scripts;

// Initialise the main bootstrap class.
$site = (new Bootstrap);

// Load the advanced forms class.
AdvancedForms::init();

// Load the Wordpress search extension class.
Search::init();

// Load the scripts init class.
Scripts::init();