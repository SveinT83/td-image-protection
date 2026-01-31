<?php
/**
 * Plugin Name: TD - Image Protection
 * Description: Hindrer nedlasting av bilder og viser informasjons-popup.
 * Version: 1.0.0
 * Author: Svein Tore - Trønder Data
 */

if (!defined('ABSPATH')) exit;

//------------------------------------------------------------------------------------------
// SETTINGS - Add a settings link to the plugin actions
//------------------------------------------------------------------------------------------
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'saip_add_settings_link');
function saip_add_settings_link($links) {
    $url = admin_url('options-general.php?page=sa-image-protection');
    $settings_link = '<a href="' . esc_url($url) . '">Innstillinger</a>';
    array_unshift($links, $settings_link);
    return $links;
}

//------------------------------------------------------------------------------------------
// DEFINE CONSTANTS - Path and URL to the plugin
//------------------------------------------------------------------------------------------
define('SAIP_PATH', plugin_dir_path(__FILE__));
define('SAIP_URL', plugin_dir_url(__FILE__));

//------------------------------------------------------------------------------------------
// INCLUDES - Load plugin includes
//------------------------------------------------------------------------------------------
require SAIP_PATH . 'includes/admin/menu.php';
require SAIP_PATH . 'includes/admin/settings.php';
require SAIP_PATH . 'includes/frontend/enqueue.php';