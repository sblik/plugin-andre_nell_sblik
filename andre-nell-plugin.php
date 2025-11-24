<?php
/**
 * Plugin Name: Andre Nell Plugin
 * Description: Enqueue custom JS/CSS and send Gravity Forms entries (form ID 1) to a webhook.
 * Version:     1.1.0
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

    $plugin_url  = plugin_dir_url(__FILE__);
    $plugin_path = plugin_dir_path(__FILE__);

    // Enqueue CSS
    $css_file = $plugin_path . 'assets/css/custom-styles.css';
    if (file_exists($css_file)) {
        wp_enqueue_style(
            'mca-custom-style',
            $plugin_url . 'assets/css/custom-styles.css',
            array(),
            filemtime($css_file)
        );
    }

    // Enqueue JS
    $js_file = $plugin_path . 'assets/js/custom-scripts.js';
    if (file_exists($js_file)) {
        wp_enqueue_script(
            'mca-custom-script',
            $plugin_url . 'assets/js/custom-scripts.js',
            array('jquery'),
            filemtime($js_file),
            true
        );
    }
}

add_action('wp_enqueue_scripts', 'mca_enqueue_custom_assets');

/**
 * Send Gravity Forms submission (Form ID 1) to Webhook.site
 *
 * @param array $entry The GF entry array.
 * @param array $form The GF form array.
 */
function mca_send_gf_submission_to_webhook($entry, $form)
{

    // Safety check – make sure Gravity Forms is loaded.
    if (!class_exists('GFForms')) {
        return;
    }

    // Your webhook URL
    $webhook_url = 'https://webhook.site/c7e8a03a-cec8-4f3c-8cf5-7b5f2079b96e';

    // Build payload: send both entry and form data
    $payload = array(
        'entry' => $entry,
        'form'  => $form,
        'site'  => array(
            'home_url' => home_url(),
            'site_url' => site_url(),
        ),
    );

    // Send POST request as JSON
    $response = wp_remote_post(
        $webhook_url,
        array(
            'method'      => 'POST',
            'headers'     => array(
                'Content-Type' => 'application/json',
            ),
            'body'        => wp_json_encode($payload),
            'data_format' => 'body',
            'timeout'     => 15,
        )
    );

    // Optional: simple error logging to debug.log if something goes wrong.
    if (is_wp_error($response)) {
        error_log('GF Webhook Error: ' . $response->get_error_message());
    }
}

// Hook specifically for form ID 1
add_action('gform_after_submission_1', 'mca_send_gf_submission_to_webhook', 10, 2);
