<?php
/**
 *  Add the Bkcal widget to the "Settings" Side Menu
 */
function bkcal_bkcal_admin_actions()
{
  if (function_exists('add_menu_page')) {
    add_menu_page(
      __(BKCAL_BKCAL_WIDGET_MENU_NAME, BKCAL_BKCAL_WIDGET_MENU_NAME),
      __(BKCAL_BKCAL_WIDGET_MENU_NAME, BKCAL_BKCAL_WIDGET_SHORTCODE),
      'edit_posts',
      __FILE__,
      'bkcal_bkcal_settings_menu',
      plugins_url(BKCAL_BKCAL_WIDGET_UNIQUE_ID . '/images/settings.png'));
  }

  add_submenu_page(__FILE__, __('Add to Site', 'booking-calendar'), __('Add to Site', 'booking-calendar'), 'edit_posts', get_admin_url('','','admin').'admin.php?page='.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/bkcal-settings-functions.php&tab=bkcal-add-to-site');
  add_submenu_page(__FILE__, __('Custom Implemetation', 'booking-calendar'), __('Custom Implemetation', 'booking-calendar'), 'edit_posts', get_admin_url('','','admin').'admin.php?page='.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/bkcal-settings-functions.php&tab=bkcal-custom-impl');
  add_submenu_page(__FILE__, __('Support', 'booking-calendar'), __('Support', 'booking-calendar'), 'edit_posts', get_admin_url('','','admin').'admin.php?page='.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/bkcal-settings-functions.php&tab=bkcal-support');
  add_submenu_page(__FILE__, __('Premium', 'booking-calendar'), __('Premium', 'booking-calendar'), 'edit_posts', get_admin_url('','','admin').'admin.php?page='.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/bkcal-settings-functions.php&tab=bkcal-premium');
}

function bkcal_bkcal_add_plugins_actions($actions, $plugin_file, $plugin_data, $context)
{

  if (strpos($plugin_file, BKCAL_BKCAL_WIDGET_UNIQUE_ID) !== false) {
    array_unshift($actions, '<a href="' . get_admin_url('','','admin').'admin.php?page='.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/bkcal-settings-functions.php' . '" target="_blank">' . __('Settings') . '</a>');

    $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
    if (!isset($bkcal_bkcal_widget['uid'])) $bkcal_bkcal_widget['uid'] = '';

    if ($bkcal_bkcal_widget['uid'] && isset($_COOKIE['bkcal_is_trial']) && $_COOKIE['bkcal_is_trial'] == '1') {
      array_unshift($actions, '<a style="color:red;font-weight:800" href="' . get_admin_url('','','admin').'admin.php?page='.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/bkcal-settings-functions.php&bkcal-premium' . '" target="_blank">' . __('Upgrade to pro') . '</a>');
    }
  }

  return $actions;
}
function bkcal_bkcal_settings_menu()
{
  if (function_exists('rest_url')) {
    define('BKCAL_BKCAL_WIDGET_CALLBACK_URL', rest_url('bkcal-wordpress/v1'));
  }

  // Whitelist of valid tabs
  $valid_tabs = array(
    'bkcal-add-to-site', 
    'bkcal-custom-impl', 
    'bkcal-main', 
    'bkcal-premium', 
    'bkcal-support'
  );

  $tab = '/pages/bkcal-main.php'; // Default tab

  if (isset($_GET['tab'])) {
    $requested_tab = sanitize_text_field($_GET['tab']);
    if (in_array($requested_tab, $valid_tabs) && file_exists(dirname(__FILE__) . '/pages/' . $requested_tab . '.php')) {
      $tab = '/pages/' . $requested_tab . '.php';
    }
  }

  require_once WP_PLUGIN_DIR . '/' . BKCAL_BKCAL_WIDGET_UNIQUE_ID . $tab;
}
