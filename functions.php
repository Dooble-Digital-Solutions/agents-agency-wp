<?php
/**
 * Agents Agency Theme Functions
 *
 * @package agents-agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme Setup
 */
function agents_agency_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );
}
add_action( 'after_setup_theme', 'agents_agency_setup' );

/**
 * Enqueue Scripts and Styles
 */
function agents_agency_scripts() {
    // Google Fonts — Inter
    wp_enqueue_style(
        'google-fonts-inter',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap',
        array(),
        null
    );

    // Theme base style
    wp_enqueue_style(
        'agents-agency-style',
        get_stylesheet_uri(),
        array( 'google-fonts-inter' ),
        '1.0.0'
    );

    // Main CSS
    wp_enqueue_style(
        'agents-agency-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array( 'agents-agency-style' ),
        '1.0.0'
    );

    // Smooth scroll JS
    wp_enqueue_script(
        'agents-agency-smooth-scroll',
        get_template_directory_uri() . '/assets/js/smooth-scroll.js',
        array(),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'agents_agency_scripts' );
