<?php
if (!defined('ABSPATH')) exit;

//------------------------------------------------------------------------------------------
// ENQUEUE - Enqueue scripts and styles for frontend
//------------------------------------------------------------------------------------------
add_action('wp_enqueue_scripts', function () {

    //---------------------------------------------
    // Check if admin area
    //---------------------------------------------
    if (is_admin()) return;

    //---------------------------------------------
    // Popup - Enqueue scripts and styles
    //---------------------------------------------
    wp_enqueue_script(
        'saip-popup',
        SAIP_URL . 'assets/popup.js',
        [],
        '1.0',
        true
    );

    //---------------------------------------------
    // Load stylesheets
    //---------------------------------------------
    wp_enqueue_style(
        'saip-style',
        SAIP_URL . 'assets/popup.css'
    );

    //---------------------------------------------
    // Localize script variables
    //---------------------------------------------
    wp_localize_script('saip-popup', 'SAIP', [
        'message' => get_option('saip_message'),
        'link'    => get_permalink(get_option('saip_page_id'))
    ]);
});
