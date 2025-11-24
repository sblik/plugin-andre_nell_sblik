<?php
/**
 * Plugin Name: Andre Nell Plugin
 * Description: Enqueue your own custom JavaScript and CSS files into WordPress.
 * Version:     1.0.0
 * Author:      Andre Nell
 * Text Domain: andre-nell-plugin
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue custom JS & CSS
 */
function mca_enqueue_custom_assets()
{

    $plugin_url = plugin_dir_url(__FILE__);

    // Enqueue CSS
    wp_enqueue_style(
        'mca-custom-style',
        $plugin_url . 'assets/css/custom-styles.css',
        array(),        // dependencies
        filemtime(plugin_dir_path(__FILE__) . 'assets/css/custom-styles.css') // cache-busting
    );

    // Enqueue JS
    wp_enqueue_script(
        'mca-custom-script',
        $plugin_url . 'assets/js/custom-scripts.js',
        array('jquery'),                                                      // dependencies
        filemtime(plugin_dir_path(__FILE__) . 'assets/js/custom-scripts.js'), // cache-busting
        true                // load in footer
    );
}

add_action('wp_enqueue_scripts', 'mca_enqueue_custom_assets');
