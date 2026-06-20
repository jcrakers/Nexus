<?php
/**
 * Nexus functions and definitions
 *
 * @package Nexus
 */

if (!defined('_S_VERSION')) {
    // Replace the version number of the theme on each release.
    define('_S_VERSION', '0.1.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function nexus_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');

    // Add support for Block Styles.
    add_theme_support('wp-block-styles');

    // Add support for full and wide align images.
    add_theme_support('align-wide');

    // Add support for responsive embedded content.
    add_theme_support('responsive-embeds');

    // Add support for custom line height controls.
    add_theme_support('custom-line-height');

    // Add support for experimental link color control.
    add_theme_support('experimental-link-color');

    // Add support for custom units.
    add_theme_support('custom-units');

    // Add support for custom spacing.
    add_theme_support('custom-spacing');

    // Add support for custom logo.
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 100,
            'width'       => 400,
            'flex-width'  => true,
            'flex-height' => true,
        )
    );

    // Register navigation menus.
    register_nav_menus(
        array(
            'primary' => esc_html__('Primary Menu', 'nexus'),
            'footer'  => esc_html__('Footer Menu', 'nexus'),
        )
    );
}
add_action('after_setup_theme', 'nexus_setup');

/**
 * Enqueue scripts and styles.
 */
function nexus_scripts() {
    // Enqueue theme stylesheet.
    wp_enqueue_style('nexus-style', get_stylesheet_uri(), array(), _S_VERSION);
}
add_action('wp_enqueue_scripts', 'nexus_scripts');

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function nexus_pingback_header() {
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'nexus_pingback_header');
