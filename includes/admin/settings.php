<?php
if (!defined('ABSPATH')) exit;

//------------------------------------------------------------------------------------------
// SETTINGS - Register plugin settings
//------------------------------------------------------------------------------------------
add_action('admin_init', function () {
    register_setting('saip_settings', 'saip_message');
    register_setting('saip_settings', 'saip_page_id');
});
