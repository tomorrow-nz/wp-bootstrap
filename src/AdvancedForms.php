<?php

// exit if accessed directly
if( ! defined( 'ABSPATH' ) ) exit;

// Exit if Advanced Forms is not installed
if ( ! class_exists( 'AF' ) ) return;

/**
 * Prefill form fields from URL parameters dynamically
 */
if ( ! empty($_GET ) ) {
    function prefill_form_fields_from_url($value, $field, $form, $args) {
        $field_name = $field[ 'name' ];

        // Check if a URL parameter exists that matches the form field name
        if ( isset( $_GET[$field_name] ) ) return sanitize_text_field( $_GET[ $field_name ] );

        return $value;
    }

    add_filter( 'af/field/prefill_value', 'prefill_form_fields_from_url', 10, 4 );
}