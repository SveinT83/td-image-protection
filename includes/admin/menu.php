<?php
if (!defined('ABSPATH')) exit;

//------------------------------------------------------------------------------------------
// ADMIN MENU - Add settings page to WordPress admin
//------------------------------------------------------------------------------------------
add_action('admin_menu', function () {
    add_options_page(
        'SA Image Protection',
        'SA Image Protection',
        'manage_options',
        'sa-image-protection',
        'saip_render_settings_page'
    );
});

//------------------------------------------------------------------------------------------
// RENDER SETTINGS PAGE - Display the settings page view
//------------------------------------------------------------------------------------------
function saip_render_settings_page()
{

    //---------------------------------------------
    // Return view
    //---------------------------------------------
    require SAIP_PATH . 'views/admin/settings-page.php';
}