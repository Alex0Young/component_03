<?php

function bkcal_bkcal_init()
{

  if (!function_exists('register_sidebar_widget') || !function_exists('register_widget_control')) {
    return;
  }

  bkcal_bkcal_initialize_data();

  wp_register_sidebar_widget('bkcal_widget_id', 'bkcal Sidebar Widget', 'bkcal_bkcal_widget_content');
}

function bkcal_bkcal_initialize_data()
{
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);

  if (empty($bkcal_bkcal_widget) || !isset($bkcal_bkcal_widget['bkcal_init'])
    || !isset($bkcal_bkcal_widget['version']) || $bkcal_bkcal_widget['version'] != BKCAL_BKCAL_WIDGET_VERSION) {

    $version = isset($bkcal_bkcal_widget['version']) ? $bkcal_bkcal_widget['version'] : BKCAL_BKCAL_WIDGET_VERSION;
    $bkcal_bkcal_widget['version'] = BKCAL_BKCAL_WIDGET_VERSION;

    if ($version != BKCAL_BKCAL_WIDGET_VERSION) {
      $bkcal_bkcal_widget['migrated'] = true;
    } else {
      $bkcal_bkcal_widget['new_install'] = true;
    }

    if (bkcal_bkcal_is_calendar_page_available($bkcal_bkcal_widget)) {
      $bkcal_bkcal_widget['calendar_page_active'] = 1;
    } else {
      $bkcal_bkcal_widget['calendar_page_active'] = 0;
    }

    if (bkcal_bkcal_is_contact_page_available($bkcal_bkcal_widget)) {
      $bkcal_bkcal_widget['contact_page_active'] = 1;
    } else {
      $bkcal_bkcal_widget['contact_page_active'] = 0;
    }

    $bkcal_bkcal_widget = bkcal_bkcal_create_initial_parameters(false, $bkcal_bkcal_widget);
    $bkcal_bkcal_widget['bkcal_init'] = true;
  } else if ($bkcal_bkcal_widget['new_install'] != true) {
    $bkcal_bkcal_widget['new_install'] = false;
  }

  if (!$bkcal_bkcal_widget['calendar_page_active']) {
    bkcal_bkcal_trash_current_calendar_page($bkcal_bkcal_widget);
  } else {
    bkcal_bkcal_make_sure_calendar_page_published($bkcal_bkcal_widget);
  }

  if (!$bkcal_bkcal_widget['contact_page_active']) {
    bkcal_bkcal_trash_contact_page($bkcal_bkcal_widget);
  } else {
    bkcal_bkcal_make_sure_page_published($bkcal_bkcal_widget);
  }

  if (BKCAL_BKCAL_ANOTHER_PLUGIN) $bkcal_bkcal_widget['migrated_popup_showed'] = true;
  $bkcal_bkcal_widget['version'] = BKCAL_BKCAL_WIDGET_VERSION;
  update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);
}

function bkcal_bkcal_get_email($widget_params)
{
  return empty($widget_params['email']) ? get_option('admin_email') : $widget_params['email'];
}

function bkcal_bkcal_get_uid()
{
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);

  if (!isset($bkcal_bkcal_widget['uid']) || empty($bkcal_bkcal_widget['uid'])) {
    return BKCAL_BKCAL_WIDGET_DEMO_UID;
  } else {
    return $bkcal_bkcal_widget['uid'];
  }
}

function bkcal_bkcal_check_need_to_reconnect($bkcal_bkcal_widget)
{
  $needs_reconnect = false;

  if ($bkcal_bkcal_widget['migrated'] &&
    isset($bkcal_bkcal_widget['uid']) &&
    $bkcal_bkcal_widget['uid'] &&
    (
      !isset($bkcal_bkcal_widget['business_id']) ||
      !$bkcal_bkcal_widget['business_id'] ||
      $bkcal_bkcal_widget['business_id'] != $bkcal_bkcal_widget['uid']
    )
  ) {
    $needs_reconnect = true;
  }

  return $needs_reconnect;
}

function bkcal_bkcal_is_demo_user()
{
  return (bkcal_bkcal_get_uid() == BKCAL_BKCAL_WIDGET_DEMO_UID);
}

function bkcal_bkcal_get_page_edit_link($page_id)
{
  $page = get_page($page_id);
  return get_edit_post_link($page_id);
}

function bkcal_bkcal_clean_expert_data()
{
  return bkcal_bkcal_create_initial_parameters(true, (array)get_option(BKCAL_BKCAL_WIDGET_KEY));
}

function bkcal_bkcal_create_initial_parameters($clean = false, $old_params)
{
  $arr = create_default_widget_data($clean, $old_params);
  foreach ($arr as $key => $val) $old_params[$key] = $val;
  $arr = create_default_settings_data($old_params);
  foreach ($arr as $key => $val) $old_params[$key] = $val;
  return $old_params;
}

function create_default_widget_data($clean = false, array $old_params)
{
  if ($clean) {
    return array(
      'uid' => '',
      'name' => '',
      'email' => '',
      'migrated' => isset($old_params['migrated']) ? $old_params['migrated'] : false,
      'new_install' => false,
      'version' => BKCAL_BKCAL_WIDGET_VERSION,
      'success' => false,
      'business_id' => '',
      'wp_id' => isset($old_params['wp_id']) ? $old_params['wp_id'] : '',
      'calendar_page_active' => false,
      'calendar_page_id' => isset($old_params['calendar_page_id']) ? $old_params['calendar_page_id'] : '',
      'contact_page_active' => false,
      'page_id' => isset($old_params['page_id']) ? $old_params['page_id'] : '',
      'start_wizard_clicked' => isset($old_params['start_wizard_clicked']) ? $old_params['start_wizard_clicked'] : 0,
      'migrated_popup_showed' => isset($old_params['migrated_popup_showed']) ? $old_params['migrated_popup_showed'] : false
    );
  } else {
    $migrated = isset($old_params['migrated']) && $old_params['migrated'];

    return array(
      'uid' => $migrated && isset($old_params['uid']) ? $old_params['uid'] : '',
      'name' => $migrated && isset($old_params['first_name']) ? $old_params['first_name'] : '',
      'email' => $migrated && isset($old_params['email']) ? $old_params['email'] : '',
      'migrated' => $migrated,
      'new_install' => isset($old_params['new_install']) ? $old_params['new_install'] : false,
      'version' => BKCAL_BKCAL_WIDGET_VERSION,
      'success' => false,
      'business_id' => '',
      'wp_id' => isset($old_params['wp_id']) ? $old_params['wp_id'] : '',
      'calendar_page_active' => isset($old_params['calendar_page_active']) ? $old_params['calendar_page_active'] : false,
      'calendar_page_id' => isset($old_params['calendar_page_id']) ? $old_params['calendar_page_id'] : '',
      'contact_page_active' => isset($old_params['contact_page_active']) ? $old_params['contact_page_active'] : false,
      'page_id' => isset($old_params['page_id']) ? $old_params['page_id'] : '',
      'start_wizard_clicked' => isset($old_params['start_wizard_clicked']) ? $old_params['start_wizard_clicked'] : 0,
      'migrated_popup_showed' => isset($old_params['migrated_popup_showed']) ? $old_params['migrated_popup_showed'] : false
    );
  }
}

function create_default_settings_data(array $old_params)
{
  return array(
    'bkcal_design' => isset($old_params['bkcal_design']) ? $old_params['bkcal_design'] : ($old_params['migrated'] && $old_params['uid'] ? 1 : 0),
    'widget_img' => isset($old_params['widget_img']) ? $old_params['widget_img'] : '',
    'widget_title' => isset($old_params['widget_title']) ? $old_params['widget_title'] : '',
    'show_on_site' => isset($old_params['show_on_site']) ? $old_params['show_on_site'] : 1,
    'widget_show' => isset($old_params['widget_show']) ? $old_params['widget_show'] : 0,
    'btn_text' => isset($old_params['btn_text']) ? $old_params['btn_text'] : '',
    'btn_color' => isset($old_params['btn_color']) ? $old_params['btn_color'] : '#01dcf7',
    'txt_color' => isset($old_params['txt_color']) ? $old_params['txt_color'] : '#ffffff',
    'hover_color' => isset($old_params['hover_color']) ? $old_params['hover_color'] : '#01dcf7',
    'widget_text' => isset($old_params['widget_text']) ? $old_params['widget_text'] : '',
  );

}

function bkcal_bkcal_default_if_non($arr_obj, $index, $default_value = '')
{
  return isset($arr_obj) && isset($arr_obj[$index]) ? $arr_obj[$index] : $default_value;
}

function bkcal_bkcal_add_contact($atts)
{
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
  $id = BKCAL_BKCAL_WIDGET_DEMO_UID;

  if (isset($bkcal_bkcal_widget['uid']) && $bkcal_bkcal_widget['uid']) {
    $id = $bkcal_bkcal_widget['uid'];
  }

  extract(shortcode_atts(array(
    'type' => 'contact',
    'width' => '100%',
    'height' => '450px',
  ), $atts));

  return bkcal_bkcal_create_embed_code($type, $id, $width, $height);
}

function bkcal_bkcal_add_calendar($atts)
{
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
  $id = BKCAL_BKCAL_WIDGET_DEMO_UID;

  if (isset($bkcal_bkcal_widget['uid']) && $bkcal_bkcal_widget['uid']) {
    $id = $bkcal_bkcal_widget['uid'];
  }

  extract(shortcode_atts(array(
    'type' => 'scheduler',
    'width' => '100%',
    'height' => '500px',
  ), $atts));

  return bkcal_bkcal_create_embed_code($type, $id, $width, $height);
}

function bkcal_bkcal_add_contact_page($by_ajax = false)
{
  // if (!$by_ajax && (true === DOING_CRON || true === DOING_AJAX)) return;
  if (!$by_ajax && ((defined('DOING_CRON') && DOING_CRON) || (defined('DOING_AJAX') && DOING_AJAX))) return;

  return wp_insert_post(array(
    'post_name' => 'contact-form',
    'post_title' => __('Contact Us', 'booking-calendar'),
    'post_type' => 'page',
    'post_status' => 'publish',
    'comment_status' => 'closed',
    'post_content' => '[' . BKCAL_BKCAL_WIDGET_SHORTCODE . ']'));
}

function bkcal_bkcal_bkcal_add_calendar_page($by_ajax = false)
{
  // if (!$by_ajax && (true === DOING_CRON || true === DOING_AJAX)) return;
  if (!$by_ajax && ((defined('DOING_CRON') && DOING_CRON) || (defined('DOING_AJAX') && DOING_AJAX))) return;

  return wp_insert_post(array(
    'post_name' => 'appointment-booking',
    'post_title' => __('Book Appointment', 'booking-calendar'),
    'post_type' => 'page',
    'post_status' => 'publish',
    'comment_status' => 'closed',
    'post_content' => '[' . BKCAL_BKCAL_CALENDAR_WIDGET_SHORTCODE . ']'));
}

function bkcal_bkcal_create_embed_code($type, $uid, $width, $height)
{
  if (isset($uid) && !empty($uid)) {
    $code = get_transient('embed_code' . $type . $uid . $width . $height);

    if (!$code) {
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
      curl_setopt($ch, CURLOPT_HEADER, 0);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_URL, "http://" . BKCAL_BKCAL_SERVER_URL . "/api/experts/" . urlencode($uid) . "/embed_code?type=" . $type . "&width=" . urlencode($width) . "&height=" . urlencode($height));
      curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
      curl_setopt($ch, CURLOPT_PROXY, '');
      $data = curl_exec($ch);
      curl_close($ch);

      $data = json_decode($data, true);

      if (isset($data['code'])) {
        $code = html_entity_decode($data['code']);
        // Set the embed code to be cached for an hour
        set_transient('embed_code' . $type . $uid . $width . $height, $code, 3600);
      } else {
        $code = "<iframe frameborder='0' src='//" . BKCAL_BKCAL_SERVER_URL . "/" . urlencode($uid) . "/" . $type . "/' width='" . $width . "' height='" . $height . "'></iframe>";
      }
    }
  }

  return $_SERVER['HTTPS'] && $_SERVER['HTTPS'] == 'on' ? str_replace('http://', 'https://', $code) : $code;
}

function bkcal_bkcal_make_sure_page_published($bkcal_bkcal_widget, $by_ajax = false)
{

  $page_id = bkcal_bkcal_default_if_non($bkcal_bkcal_widget, 'page_id');
  $page = get_page($page_id);

  if (empty($page)) {
    $page = get_page_by_title(__('Contact Us', 'booking-calendar'));
    $page_id = $page->ID;
  }

  if (empty($page)) {
    $page_id = bkcal_bkcal_add_contact_page($by_ajax);
  } elseif ($page->{"post_status"} == "trash") {
    wp_untrash_post($page_id);
  } elseif ($page->{"post_status"} != "publish") {
    $page_id = bkcal_bkcal_add_contact_page();
  }

  $bkcal_bkcal_widget['page_id'] = $page_id;
  $bkcal_bkcal_widget['contact_page_active'] = 'true';
  update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);
  return $bkcal_bkcal_widget;
}

function bkcal_bkcal_get_contact_url($whshd_bkcal_widget) {
  $page_id = bkcal_bkcal_default_if_non($whshd_bkcal_widget, 'page_id');
  $page = get_page($page_id);
  $page_url = '/contact-form';

  if (empty($page)) {
    $page = get_page_by_title(__('Contact Us', 'booking-calendar'));
    if (!empty($page)) return get_post_permalink($page->ID);
    return $page_url;
  } else {
    return get_post_permalink($page->ID);
  }
}

function bkcal_bkcal_get_schedule_url($whshd_bkcal_widget) {
  $page_id = bkcal_bkcal_default_if_non($whshd_bkcal_widget, 'calendar_page_id');
  $page = get_page($page_id);
  $page_url = '/appointment-booking';

  if (empty($page)) {
    $page = get_page_by_title(__('Book Appointment', 'booking-calendar'));
    if (!empty($page)) return get_post_permalink($page->ID);
    return $page_url;
  } else {
    return get_post_permalink($page->ID);
  }
}

function bkcal_bkcal_make_sure_calendar_page_published($bkcal_bkcal_widget, $by_ajax = false)
{

  $page_id = bkcal_bkcal_default_if_non($bkcal_bkcal_widget, 'calendar_page_id');
  $page = get_page($page_id);

  if (empty($page)) {
    $page = get_page_by_title(__('Book Appointment', 'booking-calendar'));
    $page_id = $page->ID;
  }

  if (empty($page)) {
    $page_id = bkcal_bkcal_bkcal_add_calendar_page($by_ajax);
  } elseif ($page->{"post_status"} == "trash") {
    wp_untrash_post($page_id);
  } elseif ($page->{"post_status"} != "publish") {
    $page_id = bkcal_bkcal_bkcal_add_calendar_page();
  }

  $bkcal_bkcal_widget['calendar_page_id'] = $page_id;
  $bkcal_bkcal_widget['calendar_page_active'] = 'true';
  update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);

  return $bkcal_bkcal_widget;
}

function bkcal_bkcal_is_contact_page_available($bkcal_bkcal_widget)
{
  if (!isset($bkcal_bkcal_widget['page_id']) || empty($bkcal_bkcal_widget['page_id'])) {
    $page = get_page_by_title(__('Contact Us', 'booking-calendar'));

    if (!empty($page) && $page->{"post_status"} == "publish") {
      return true;
    } else return false;
  } else {
    $page_id = $bkcal_bkcal_widget['page_id'];
    $page = get_page($page_id);
    return !empty($page) && $page->{"post_status"} == "publish";
  }
}

function bkcal_bkcal_is_calendar_page_available($bkcal_bkcal_widget)
{
  if (!isset($bkcal_bkcal_widget['calendar_page_id']) || empty($bkcal_bkcal_widget['calendar_page_id'])) {
    $page = get_page_by_title(__('Book Appointment', 'booking-calendar'));

    if (!empty($page) && $page->{"post_status"} == "publish") {
      return true;
    } else return false;
  } else {
    $page_id = $bkcal_bkcal_widget['calendar_page_id'];
    $page = get_page($page_id);
    return !empty($page) && $page->{"post_status"} == "publish";
  }
}

function bkcal_bkcal_trash_contact_page($widget_params)
{
  if (isset($widget_params['page_id']) && !empty($widget_params['page_id'])) {
    $page_id = $widget_params['page_id'];
    $page = get_page($page_id);
    if (!empty($page) && $page->{"post_status"} == "publish") wp_trash_post($page_id);
  } else {
    $page = get_page_by_title(__('Contact Us', 'booking-calendar'));
    if (!empty($page) && $page->{"post_status"} == "publish") wp_trash_post($page->ID);
  }
}

function bkcal_bkcal_trash_current_calendar_page($widget_params)
{
  if (isset($widget_params['calendar_page_id']) && !empty($widget_params['calendar_page_id'])) {
    $page_id = $widget_params['calendar_page_id'];
    $page = get_page($page_id);
    if (!empty($page) && $page->{"post_status"} == "publish") wp_trash_post($page_id);
  } else {
    $page = get_page_by_title(__('Book Appointment', 'booking-calendar'));
    if (!empty($page) && $page->{"post_status"} == "publish") wp_trash_post($page->ID);
  }
}

function bkcal_bkcal_widget_content($args)
{
  echo bkcal_bkcal_add_contact();
}

function bkcal_bkcal_widget_admin()
{
  wp_enqueue_style('bkcal-widgets-style', plugins_url('assets/style/widgets_page.css', __FILE__));
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
  $uid = $bkcal_bkcal_widget['uid']; ?>
  <script type="text/javascript">
    jQuery(function ($) {
      $('#bkcal_config #start-login')
        .click(function (ev) {
          ev.preventDefault();
          ev.stopPropagation();
          BkcalMixpman.track('wp_sched_login_bkcal');
          BkcalUI.openAuthWin(false, false);
        });
      $('#bkcal_config #switch-account')
        .click(function (ev) {
          BkcalMixpman.track('wp_sched_logout')
          $.post(`${window.$_ajaxurl}?action=bkcal_logout`);
          BkcalUI.openAuthWin(false, true);
        });
      $('#bkcal_config .preview')
        .click(function (e) {
          var link = $(e.currentTarget);
          var height = link.data().height ? link.data().height : 600;
          var width = link.data().width ? link.data().width : 600;
          var specs = 'directories=0, height=' + height + ', width=' + width + ', location=0, menubar=0, scrollbars=0, status=0, titlebar=0, toolbar=0';
          window.open(link.attr('href'), '_blank', specs);
          e.preventDefault();
        });
    });
  </script>
  <div id="bkcal_config" dir="ltr">
    <?php if (!$uid) { ?>
      <h3>
        <?php echo __('To use Bkcal\'s sidebar please', 'booking-calendar') ?>
        <button class="bkcal__btn__blue" id="start-login">
          <?php echo __('Connect to bkcal', 'booking-calendar') ?>
        </button>
      </h3>
    <?php } else { ?>
      <h3>
        <?php echo __('Contact requests will be sent to this email:', 'booking-calendar') ?>
      </h3>
      <div>
        <input class="txt_input" type="text" disabled="disabled" value="<?php echo $bkcal_bkcal_widget["email"] ?>"/>
        <a href="javascript:void(0)" id="switch-account">
          <?php echo __('Change Email', 'booking-calendar') ?>
        </a>
      </div>
      <div class="no-space">
        <a href="https://app.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/app/my-livesite?section=website-widgets" target="_blank">
          <?php echo __('Edit', 'booking-calendar') ?>
        </a>
        <a class="preview" href="//<?php echo BKCAL_BKCAL_SERVER_URL ?>/contact_widget?v=<?php echo bkcal_bkcal_get_uid() ?>&ver=2" data-width="200" data-height="500">
          <?php echo __('Preview', 'booking-calendar') ?>
        </a>
      </div>
    <?php } ?>
  </div>
  <?php
} ?>
