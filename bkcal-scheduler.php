<?php
/*
Plugin Name: Booking Calendar
Version: 1.0.0
Author: Example Author
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Text Domain: booking-calendar
*/

$bkcal_plug_name = __('Booking Calendar', 'booking-calendar');
$bkcal_plug_desc = __('This plugin shows your free time slot on your blog and allows you to book appointments with your clients 24x7x365. Very easy Ajax interface. Easy to setup and can be controlled completely from powerful admin area.', 'booking-calendar');

function bkcal_enqueue_admin_scripts()
{
  wp_enqueue_script('bkcal-pc', plugins_url('assets/js/pc_v.js', __FILE__));
  wp_enqueue_script('bkcal-ui', plugins_url('assets/js/utils_v.js', __FILE__));
  wp_enqueue_script('bkcal-mixpman', plugins_url('assets/js/mixpanel_v.js', __FILE__));

  wp_register_style('bkcal-style', plugins_url('assets/style/style_v.css', __FILE__));
  wp_enqueue_style('bkcal-style');
  wp_enqueue_script('jquery');
}

function bkcal_bkcal_scheduler_other_plugin_installed_warning()
{
  echo "<div id='bkcal-warning' class='error'><p><b>".
    __("Bkcal Plugin is already installed", 'booking-calendar')
    ."</b>".
    __(', please remove "<b>Booking Calendar</b>" and use the available one', 'booking-calendar').
    "</p></div>";
}

/**
 * Check if the requested plugin is already available
 */
function bkcal_bkcal_scheduler_check_plugin_available()
{
  // Check if Bkcal plugin already installed.
  $active_plugins = get_option('active_plugins');
  $found = array();

  foreach ($active_plugins as $filename) {
    if (strpos($filename, 'by-bkcal') !== false &&
      (strpos($filename, 'booking-calendar') === false ||
        strpos($filename, 'booking-calendar') > 0)
    ) {
      $found[] = $filename;
    }
  }

  return $found;
}

function bkcal_activate_func()
{
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
  if (!isset($bkcal_bkcal_widget['wp_id'])) $bkcal_bkcal_widget['wp_id'] = '';
  if (!isset($bkcal_bkcal_widget['email'])) $bkcal_bkcal_widget['email'] = '';

  if (!isset($_GET['page']) || !preg_match('/' . BKCAL_BKCAL_WIDGET_UNIQUE_ID . '\//', $_GET['page'])) {
    /*
    if ((!isset($bkcal_bkcal_widget["dismiss"]) || !$bkcal_bkcal_widget["dismiss"])) {
      $bkcal_section_url = admin_url("plugins.php?page=".plugin_basename(dirname(__FILE__))."/bkcal-settings-functions.php");
      $bkcal_dismiss_url = admin_url("plugins.php?page=".plugin_basename(dirname(__FILE__))."/bkcal-settings-functions.php&dismiss=true");
      $prefix = "<p><b>" . BKCAL_BKCAL_WIDGET_PLUGIN_NAME . " - </b>";
      $suffix = "</p>";
      $class = "notice notice-success is-dismissible bkcal-notice-success";

      echo '<style>.bkcal-notice-success{background-color:#46b450;font-size:14px;color:#fff;font-weight:600}.bkcal-notice-success *{color:#fff;font-size:14px;}.bkcal-notice-success b{font-weight:900}</style>';
      echo "<div class='".$class."'>".$prefix."You still haven't completed your Booking Calendar settings. <a href='".$bkcal_section_url."'>Click here to learn more</a>, or <a href='".$bkcal_dismiss_url."'>Dismiss.</a>".$suffix."</div>";
    }
    */

    wp_enqueue_script('bkcal-mixpman', plugins_url('assets/js/mixpanel_v.js', __FILE__));

    echo '<script type="text/javascript">    
        document.addEventListener("DOMContentLoaded", function () {
          if (!window.BkcalMixpman) {
            window.BkcalMixpman = new MixpMan("78aa39b3aa49594f172cfccda537ef1a", "'.$bkcal_bkcal_widget['wp_id'].'", "'.$bkcal_bkcal_widget['email'].'");
          }
        });
        
        function bkcal_ntf_dismiss() {
          window.BkcalMixpman.track("wp_sched_close_widget_notification", { created_at: new Date().toISOString() });
          jQuery.get(`${window.$_ajaxurl}?action=bkcal_dismiss&dismiss=true`);
        }
        
        function bkcal_ntf_dismiss_switch() {
          window.BkcalMixpman.track("wp_sched_close_connect_notification", { created_at: new Date().toISOString() });
          jQuery.get(`${window.$_ajaxurl}?action=bkcal_dismiss&dismiss_switch=true`);
        }
        
        function bkcal_ntf_connect_click() {
          window.BkcalMixpman.track("wp_sched_clicked_connect_notification", { created_at: new Date().toISOString() });
        }
        
        function bkcal_ntf_turn_on_click() {
          jQuery.get(`${window.$_ajaxurl}?action=bkcal_dismiss&switch_on=true`);
          window.BkcalMixpman.track("wp_sched_clicked_widget_notification", { created_at: new Date().toISOString() });
        }
      </script>';

    if (isset($bkcal_bkcal_widget['dismiss']) && $bkcal_bkcal_widget['dismiss'] && !$bkcal_bkcal_widget['uid']) {
      if (isset($bkcal_bkcal_widget['dismiss_time'])) {
        if ((int)(microtime(true) - $bkcal_bkcal_widget['dismiss_time'])/60/60 >= 48) {
          $bkcal_bkcal_widget['dismiss'] = false;
        }
      }
    }

    if (isset($bkcal_bkcal_widget['dismiss_switch']) && $bkcal_bkcal_widget['dismiss_switch'] && !$bkcal_bkcal_widget['show_on_site']) {
      if (isset($bkcal_bkcal_widget['dismiss_switch_time'])) {
        if ((int)(microtime(true) - $bkcal_bkcal_widget['dismiss_switch_time'])/60/60 >= 48) {
          $bkcal_bkcal_widget['dismiss_switch'] = false;
        }
      }
    }

    if (!isset($bkcal_bkcal_widget['dismiss_time'])) {
      $bkcal_bkcal_widget['dismiss_time'] = microtime(true);
      update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);
    }

    if (!isset($bkcal_bkcal_widget['dismiss_switch_time'])) {
      $bkcal_bkcal_widget['dismiss_switch_time'] = microtime(true);
      update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);
    }

    if ((!isset($bkcal_bkcal_widget['dismiss']) || !$bkcal_bkcal_widget['dismiss']) && (!isset($bkcal_bkcal_widget['uid']) || !$bkcal_bkcal_widget['uid'])) {
      echo '<style>
        .wpschd_admin_notice{position:relative;display:flex;flex-wrap:wrap;background:#fff;margin-top:10px;width:calc(100% - 40px);border-radius:2px;padding:10px;box-shadow:0 0 4px 0 #ccc;align-items:flex-start}.wpschd_admin_notice-image{max-width:150px;padding-right:20px}.wpschd_admin_notice-text{padding:0 20px 0 0;flex-grow:1}.wpschd_admin_notice-text header{font-size:16px;font-weight:bold;margin-bottom:20px}.wpschd_admin_notice-text article{font-size:14px;line-height:120%;margin-bottom:20px}.bkcal__btn__blue{min-width:125px;font-size:16px;font-weight:600;color:#fff;padding:9px 16px;background-color:#00dcf7;border:none!important;border-radius:0!important;outline:none!important;cursor:pointer;transition:.3s;-webkit-backface-visibility:hidden;backface-visibility:hidden;text-decoration:none}.bkcal__btn__blue:hover{background-color:#3973ab}.wpschd_admin_notice_close{width:16px;height:16px;border:2px solid rgba(0,0,0,0.5);border-radius:50%;display:inline-block;position:absolute;top:5px;right:5px;cursor:pointer}.wpschd_admin_notice_close:before,.wpschd_admin_notice_close:after{content:\'\';position:absolute;top:calc(50% - 1px);left:20%;width:60%;height:2px;background-color:rgba(0,0,0,0.5);transition:transform 0.5s}.wpschd_admin_notice_close:before{transform:rotate(45deg)}.wpschd_admin_notice_close:after{transform:rotate(-45deg)}.wpschd_admin_notice_close:hover:before{transform:rotate(135deg)}.wpschd_admin_notice_close:hover:after{transform:rotate(-135deg)}
      </style>';

      echo '<div class="wpschd_admin_notice">
        <div class="wpschd_admin_notice_close" onclick="bkcal_ntf_dismiss();this.parentNode.remove()"></div>
        <div class="wpschd_admin_notice-image"><img src="'.BKCAL_BKCAL_ASSETS_PATH.'/images/icon-256x256.png"/></div>
        <div class="wpschd_admin_notice-text">
          <header>'.
            __('Your online booking plugin is almost ready…!', 'booking-calendar').
          '</header>
          <article>'.
            __('It’s great to see you added bkcal’s online scheduling plugin to your site.<br>To get your plugin up and running, just connect bkcal to wordpress with a few easy steps.', 'booking-calendar').
          '</article>
          <footer>
            <a class="bkcal__btn__blue" onclick="bkcal_ntf_connect_click()" href="'.get_admin_url('','','admin').'admin.php?page='.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/bkcal-settings-functions.php&show_login=true">'.
              __('Connect to bkcal', 'booking-calendar').
            '</a>
          </footer>
        </div>
      </div>';
    } else if ((!isset($bkcal_bkcal_widget['dismiss_switch']) || !$bkcal_bkcal_widget['dismiss_switch']) && !$bkcal_bkcal_widget['show_on_site']) {
      echo '<style>
        .wpschd_admin_notice{position:relative;display:flex;flex-wrap:wrap;background:#fff;margin-top:10px;width:calc(100% - 40px);border-radius:2px;padding:10px;box-shadow:0 0 4px 0 #ccc;align-items:flex-start}.wpschd_admin_notice-image{max-width:150px;padding-right:20px}.wpschd_admin_notice-text{padding:0 20px 0 0;flex-grow:1}.wpschd_admin_notice-text header{font-size:16px;font-weight:bold;margin-bottom:20px}.wpschd_admin_notice-text article{font-size:14px;line-height:120%;margin-bottom:20px}.bkcal__btn__blue{min-width:125px;font-size:16px;font-weight:600;color:#fff;padding:9px 16px;background-color:#00dcf7;border:none!important;border-radius:0!important;outline:none!important;cursor:pointer;transition:.3s;-webkit-backface-visibility:hidden;backface-visibility:hidden;text-decoration:none}.bkcal__btn__blue:hover{background-color:#3973ab}.wpschd_admin_notice_close{width:16px;height:16px;border:2px solid rgba(0,0,0,0.5);border-radius:50%;display:inline-block;position:absolute;top:5px;right:5px;cursor:pointer}.wpschd_admin_notice_close:before,.wpschd_admin_notice_close:after{content:\'\';position:absolute;top:calc(50% - 1px);left:20%;width:60%;height:2px;background-color:rgba(0,0,0,0.5);transition:transform 0.5s}.wpschd_admin_notice_close:before{transform:rotate(45deg)}.wpschd_admin_notice_close:after{transform:rotate(-45deg)}.wpschd_admin_notice_close:hover:before{transform:rotate(135deg)}.wpschd_admin_notice_close:hover:after{transform:rotate(-135deg)}
      </style>';

      echo '<div class="wpschd_admin_notice">
        <div class="wpschd_admin_notice_close" onclick="bkcal_ntf_dismiss_switch();this.parentNode.remove()"></div>
        <div class="wpschd_admin_notice-image"><img src="'.BKCAL_BKCAL_ASSETS_PATH.'/images/icon-256x256.png"/></div>
        <div class="wpschd_admin_notice-text">
          <header>'.__('Turn on the booking widget', 'booking-calendar').'</header>
          <article>'.
            __('Your clients can not book meeting online with you at the moment. Please turn the booking<br>widget on to enable your clients to book online with you', 'booking-calendar').
          '</article>
          <footer>
            <a class="bkcal__btn__blue" href="javascript:void(0)" onclick="bkcal_ntf_turn_on_click();this.closest(\'.wpschd_admin_notice\').remove()">'.
              __('Turn on Widget', 'booking-calendar').
            '</a>
          </footer>
        </div>
      </div>';
    }
  }

  if (!function_exists('get_plugins')) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
  }

  $all_plugins = get_plugins();
  $class_str = '';

  foreach ($all_plugins as $wp_file => $wp_plugin) {
    if (strpos($wp_file, 'by-bkcal') !== false &&
      (strpos($wp_file, 'booking-calendar') === false ||
        strpos($wp_file, 'booking-calendar') > 0)
    ) {
      $class_str .= ',.edit[aria-label*="' . $wp_plugin['Name'] . '"]';
    }
  }

  $prefix = '<b>' . BKCAL_BKCAL_WIDGET_PLUGIN_NAME . '</b>';
  $class = "error notice is-dismissible";
  $class_str = substr($class_str, 1);

  if ($class_str) { ?>
    <script type="text/javascript">
      document.addEventListener('DOMContentLoaded', function () {
        const plugs = document.querySelectorAll('<?php echo $class_str ?>');
        const pl = plugs.length;

        for (let i = 0; i < pl; i++) {
          plugs[i].onclick = function (ev) {
            ev.preventDefault();
            ev.stopPropagation();

            document.querySelector('.wp-header-end').insertAdjacentHTML('afterend', '<div class="<?php echo $class ?>">' +
              '<p><?php echo __('You cannot activate this plugin, because you are using', 'booking-calendar') ?> <?php echo $prefix ?></p>' +
              '<button type="button" onclick="this.parentNode.remove()" class="notice-dismiss"><span class="screen-reader-text">' +
              '<?php echo __('Dismiss this notice.', 'booking-calendar') ?>' +
              '</span></button></div>');

            window.scrollTo(0, 0);
          }
        }
      });
    </script>
  <?php }
}

function bkcal_admin_footer_script()
{
  global $pagenow;
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);

  if ('plugins.php' === $pagenow) {
    echo '<script type="text/javascript">
        function bkcal_send_deactivate_feedback(ev, data) {
          ev.preventDefault();
          ev.stopPropagation();
        
          if (data.close) {
            tb_remove();
            return;
          }
        
          if (data.msg && window.BkcalMixpman) {
            BkcalMixpman.track("wp_sched_deactivation", { reason: data.msg });
          } else if (data.el != undefined && window.BkcalMixpman) {
            if (data.el == null) {
              BkcalMixpman.track("wp_sched_deactivation", { reason: "no reason" });
            } else BkcalMixpman.track("wp_sched_deactivation", { reason: data.el.textContent });
          }
        
          if (window.bkcal_deactivate_url != undefined && window.bkcal_deactivate_url != null) {
            window.location.href = window.bkcal_deactivate_url;
          }
        }
        
        function bkcal_bkcal_snooze_rate(e, _this) {
          e.preventDefault();
          bkcal_bkcal_put_lsr_data("' . $bkcal_bkcal_widget['uid'] . '", {
            dismiss: false,
            wait: true,
            date: new Date().getTime(),
            version: "' . BKCAL_BKCAL_WIDGET_VERSION . '"
          });
        }
        
        function bkcal_bkcal_put_lsr_data(key, val) {
          let rdata = {};
          try {
            rdata = localStorage.getItem("bkcal_rate_state");
            if (rdata !== null) {
              rdata = JSON.parse(rdata);
            } else {
              rdata = {};
            }
          } catch (err) {
            rdata = {};
          }
          rdata[key] = val;
          localStorage.setItem("bkcal_rate_state", JSON.stringify(rdata));
        }
        
        function bkcal_bkcal_goToRate(e, _this, open = true) {
          e.preventDefault();
          if (open) {
            window.open("https://wordpress.org/support/plugin/booking-calendar/reviews/#new-post", "_blank");
          }
          bkcal_bkcal_put_lsr_data("' . $bkcal_bkcal_widget['uid'] . '", {
            dismiss: true,
            wait: false,
            date: new Date().getTime(),
            version: "' . BKCAL_BKCAL_WIDGET_VERSION . '"
          });
        }
        
        (function () {
          jQuery("[data-slug=\'booking-calendar\'] .deactivate a").click(function () {
            window.bkcal_deactivate_url = this.getAttribute("href");
            tb_show("'.__('Quick feedback', 'booking-calendar').'", "/?TB_inline&inlineId=bkcal__deactivate__modal-container");
            jQuery("#TB_window").addClass("bkcal_tb_window");
            jQuery("#TB_ajaxContent").addClass("bkcal_tb_content");
            return false;
          });';

        if ($bkcal_bkcal_widget['uid']) {
          echo '
          try {
            let rdata = localStorage.getItem("bkcal_rate_state");
            if (rdata !== null) {
              rdata = JSON.parse(rdata);
              if (!rdata["' . $bkcal_bkcal_widget['uid']  . '"]) {
                rdata["' . $bkcal_bkcal_widget['uid'] . '"] = {
                  dismiss: false,
                  wait: false,
                  date: new Date().getTime(),
                  version: "' . BKCAL_BKCAL_WIDGET_VERSION . '"
                }
              }
            } else {
              rdata = {
                "' . $bkcal_bkcal_widget['uid'] . '": {
                  dismiss: false,
                  wait: false,
                  date: new Date().getTime(),
                  version: "' . BKCAL_BKCAL_WIDGET_VERSION . '"
                }
              };
            }
            const rd = rdata["' . $bkcal_bkcal_widget['uid'] . '"];
            if (rd.dismiss && rd.version === "' . BKCAL_BKCAL_WIDGET_VERSION . '") return false;
            if (rd.wait) {
              const day = 24 * 60 * 60 * 1000;
              const diffDays = Math.round(Math.abs((rd.date - new Date().getTime()) / day));
              if (diffDays < 2) return false;
            }
            document.addEventListener("DOMContentLoaded", () => {
              const txt = `<div class="notice notice-info" style="position:relative">
                <button type="button" class="notice-dismiss" onclick="this.parentNode.remove()"></button>
                <div style="font-size:20px;font-weight:bold;margin-top:10px"><img style="vertical-align:middle" src="' . plugins_url(BKCAL_BKCAL_WIDGET_UNIQUE_ID . '/images/settings.png') . '"/>&nbsp;&nbsp;' . addslashes(__('Enjoying bkcal?', 'booking-calendar')) . '</div>
                <div style="font-size:16px;margin-top:10px">
                <div>' . addslashes(__('Can you please help us with a BIG favor and rate bkcal 5 stars.', 'booking-calendar')) . '</div>
                <div style="text-align:left;margin:10px 0">
                <button class="button-primary" onclick="bkcal_bkcal_goToRate(event,this);this.closest(\'.notice\').remove()">
                ' . addslashes(__('Rate 5 Stars', 'booking-calendar')) . '</button>
                &nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" style="text-decoration:none" onclick="bkcal_bkcal_snooze_rate(event,this);this.closest(\'.notice\').remove()">' . addslashes(__('maybe later', 'booking-calendar')) . '</a>
                &nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" style="text-decoration:none" onclick="bkcal_bkcal_goToRate(event,this,false);this.closest(\'.notice\').remove()">' . addslashes(__('already rated', 'booking-calendar')) . '</a>
                </div></div></div>`;
              document.querySelector(".wp-header-end").insertAdjacentHTML("afterend", txt);
            })
          } catch (e) {
            if (window.BKCAL_BKCAL_DEBUG) console.log(e)
          }';
          }
        echo '
        }())
      </script>';

    wp_register_style('bkcal-plugins-page-style', plugins_url('assets/style/plugins_page_v.css', __FILE__));

    wp_enqueue_script('thickbox');
    wp_enqueue_script('bkcal-plugins-page-script');
    wp_enqueue_style('thickbox');
    wp_enqueue_style('bkcal-plugins-page-style');

    wp_enqueue_script('bkcal-mixpman', plugins_url('assets/js/mixpanel_v.js', __FILE__));

    echo '<script type="text/javascript">    
      document.addEventListener("DOMContentLoaded", function () {  
        if (!window.BkcalMixpman) {
          window.BkcalMixpman = new MixpMan("78aa39b3aa49594f172cfccda537ef1a", "'.$bkcal_bkcal_widget['wp_id'].'", "'.$bkcal_bkcal_widget['email'].'");
        }});' .

      ($bkcal_bkcal_widget['just_activated'] ? 'window.setTimeout(function(){BkcalMixpman.track("wp_sched_activate")},2000)' : '') .

      '</script>
      <div id="bkcal__deactivate__modal-container" style="display:none;">
        <form id="bkcal__deactivate__modal-container-inner">
          <h3>'.
            __('If you have a moment, please let us know why you are deactivating:', 'booking-calendar').
          '</h3>
          <section>
            <div><input name="reason" type="radio"><label>'.__('The plugin didn\'t work', 'booking-calendar').'</label></div>
            <div><input name="reason" type="radio"><label>'.__('I don\'t like to share this information with you', 'booking-calendar').'</label></div>
            <div><input name="reason" type="radio"><label>'.__('It\'s a temporary deactivation. I\'m just debugging an issue', 'booking-calendar').'</label></div>
            <div><input name="reason" type="radio"><label>'.__('I found a better plugin', 'booking-calendar').'</label></div>
            <div><input name="reason" type="radio"><label>'.__('Other', 'booking-calendar').'</label></div>
          </section>
          <section>
            <button onclick="bkcal_send_deactivate_feedback(event,{el:document.querySelector(\'#bkcal__deactivate__modal-container-inner :checked ~ label\')})">'.__('Skip & deactivate', 'booking-calendar').'</button>
            <button onclick="bkcal_send_deactivate_feedback(event,{msg:\'support\'})">'.__('We can help: Support Service', 'booking-calendar').'</button>
            <button onclick="bkcal_send_deactivate_feedback(event,{close:true})"><b>'.__('Cancel', 'booking-calendar').'</b></button>
          </section>
        </form>
      </div>';

    if ($bkcal_bkcal_widget['just_activated']) {
      $bkcal_bkcal_widget['just_activated'] = false;
      update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);
    }
  }
}

function bkcal_set_rest()
{

  register_rest_route('bkcal-wordpress/v1', '/actions/(?P<action>.+)', array(
    'methods' => array('GET', 'POST'),
    'callback' => 'bkcal_callback',
  ), true);
}

function bkcal_update_message($data, $r)
{
  if (isset($data['upgrade_notice'])) {
    printf(
      '<div class="update-message">%s</div>',
      wpautop($data['upgrade_notice'])
    );
  }
}

function bkcal_bkcal_check_redirect()
{
  if (get_option('bkcal_bkcal_redirect_needed', false)) {
    delete_option('bkcal_bkcal_redirect_needed');
    exit(wp_redirect(get_admin_url('','','admin').'admin.php?page='.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/bkcal-settings-functions.php'));
  }
}

function bkcal_bkcal_activation_func()
{
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);

  if (BKCAL_BKCAL_ANOTHER_PLUGIN) {
    $av_plugin_list = wp_cache_get('BKCAL_BKCAL_ANOTHER_PLUGIN_LIST');
    $bkcal_bkcal_widget['deactivate_showed'] = true;

    $found = array();
    foreach ($av_plugin_list as $av_plugin) $found[] = $av_plugin['file'];
    deactivate_plugins($found);

    add_option('bkcal_bkcal_redirect_needed', true);
  }

  $bkcal_bkcal_widget['just_activated'] = true;
  update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);
}

function bkcal_bkcal_deactivation_func()
{
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
  $bkcal_bkcal_widget['deactivate_showed'] = false;
  $bkcal_bkcal_widget['reconnect_showed'] = false;
  update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);
}

function bkcal_bkcal_this_screen()
{
  $screen = get_current_screen();

  if (strpos($screen->id, 'booking-calendar') !== false) {
    add_action('admin_enqueue_scripts', 'bkcal_enqueue_admin_scripts');
    bkcal_bkcal_init();
  }
}

function bkcal_register_wp_rest_settings()
{
  define('BKCAL_BKCAL_WIDGET_CALLBACK_URL', rest_url(null, 'bkcal-wordpress/v1'));
}

function bkcal_bkcal_load_translations()
{
  load_plugin_textdomain('booking-calendar', false, dirname(plugin_basename( __FILE__ )) . '/languages/');
}

if (WP_DEBUG && WP_DEBUG_DISPLAY && (defined('DOING_AJAX') && DOING_AJAX)) {
  @ ini_set('display_errors', 1);
}

$av_plugins = bkcal_bkcal_scheduler_check_plugin_available('bkcal_scheduler');

if (!function_exists('get_plugins')) {
  require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

$all_plugins = get_plugins();

if ($av_plugins) {
  define('BKCAL_BKCAL_ANOTHER_PLUGIN', 1);
  $all_plugin_data = array();

  foreach ($all_plugins as $wp_file => $wp_plugin) {
    if (in_array($wp_file, $av_plugins)) {
      $wp_plugin['file'] = $wp_file;

      if (strpos($wp_file, 'crm-customer-relationship-management-by-bkcal') !== false ||
        strpos($wp_file, 'lead-capturing-call-to-actions-by-bkcal') !== false) {
        $wp_plugin['url'] = plugin_dir_path($wp_file) . 'bkcal-settings-functions.php';
        array_unshift($all_plugin_data, $wp_plugin);
      } else if (strpos($wp_file, 'paypal-payment-button-by-bkcal') !== false ||
        strpos($wp_file, 'event-registration-calendar-by-bkcal') !== false ||
        strpos($wp_file, 'contact-form-with-a-booking-calendar') !== false
      ) {
        $wp_plugin['url'] = 'live-site';
        $all_plugin_data[] = $wp_plugin;
      } else {
        $all_plugin_data[] = $wp_plugin;
      }
    }
  }

  wp_cache_set('BKCAL_BKCAL_ANOTHER_PLUGIN_LIST', $all_plugin_data);
  foreach ($all_plugin_data as $av_plugin) $found[] = $av_plugin['file'];
  deactivate_plugins($found);
  delete_option('bkcal_bkcal_redirect_needed');

  if (BKCAL_BKCAL_ANOTHER_PLUGIN) {
    header('Location: '.get_admin_url('','','admin').'admin.php?page=booking-calendar/bkcal-settings-functions.php');
  }
} else {
  define('BKCAL_BKCAL_ANOTHER_PLUGIN', 0);
  wp_cache_set('BKCAL_BKCAL_ANOTHER_PLUGIN_LIST', array());
}

define('BKCAL_BKCAL_USE_MEET2KNOW', false);
define('BKCAL_BKCAL_DEBUG', (isset($_GET['BKCAL_DEBUG']) && $_GET['BKCAL_DEBUG'] == 'true' ? true : false));
define('BKCAL_BKCAL_SERVER_PREFIX', "www.");
define('BKCAL_BKCAL_SERVER_BASE', BKCAL_BKCAL_USE_MEET2KNOW ? "meet2know.com" : "example.invalid"); /* Don't include the protocol, added dynamically */
define('BKCAL_BKCAL_SERVER_URL', BKCAL_BKCAL_SERVER_PREFIX . BKCAL_BKCAL_SERVER_BASE);
define('BKCAL_BKCAL_WIDGET_VERSION', '1.0.0');
define('BKCAL_BKCAL_WIDGET_PLUGIN_NAME', __('Booking Calendar by Bkcal', 'booking-calendar'));
define('BKCAL_BKCAL_WIDGET_KEY', 'bkcal_scheduler');
define('BKCAL_BKCAL_WIDGET_API_KEY', 'wp-v-schd');
define('BKCAL_BKCAL_WIDGET_INVITE_CODE', 'WP-V-SCHD');
define('BKCAL_BKCAL_WIDGET_MENU_NAME', __('Bkcal Online Scheduling', 'booking-calendar'));
define('BKCAL_BKCAL_WIDGET_SHORTCODE', 'BkcalBookingCalendar');
define('BKCAL_BKCAL_CALENDAR_WIDGET_SHORTCODE', 'BkcalSchedulingCalendar');
define('BKCAL_BKCAL_WIDGET_UNIQUE_ID', basename(__DIR__));
define('BKCAL_BKCAL_WIDGET_UNIQUE_LOCATION', __FILE__);
define('BKCAL_BKCAL_WIDGET_SHOW_EMAIL_PRIVACY', 'true');
define('BKCAL_BKCAL_WIDGET_DEMO_UID', 'wordpress.demo');  /*	Bkcal.com/meet2know.com demo user uid: wordpress.demo */

$assets_path = plugin_dir_url( __FILE__ );
if (is_ssl() && strpos($assets_path, 'http:') !== false) {
  $assets_path = str_replace('http:', 'https:', $assets_path);
}

define('BKCAL_BKCAL_ASSETS_PATH', $assets_path);
define('BKCAL_BKCAL_JS_PATH', BKCAL_BKCAL_ASSETS_PATH.'assets/js');
define('BKCAL_BKCAL_CSS_PATH', BKCAL_BKCAL_ASSETS_PATH.'assets/style');

require_once(WP_PLUGIN_DIR."/".BKCAL_BKCAL_WIDGET_UNIQUE_ID."/bkcal-utility-functions.php");
require_once(WP_PLUGIN_DIR."/".BKCAL_BKCAL_WIDGET_UNIQUE_ID."/bkcal-widgets-functions.php");
require_once(WP_PLUGIN_DIR."/".BKCAL_BKCAL_WIDGET_UNIQUE_ID."/bkcal-settings-functions.php");
require_once(WP_PLUGIN_DIR."/".BKCAL_BKCAL_WIDGET_UNIQUE_ID."/bkcal-api-functions.php");
require_once(WP_PLUGIN_DIR."/".BKCAL_BKCAL_WIDGET_UNIQUE_ID."/bkcal-ajax-function.php");
/* --- Static initializer for Wordpress hooks --- */

//add_action('rest_api_init', 'bkcal_register_wp_rest_settings');
add_filter('plugin_action_links', 'bkcal_bkcal_add_plugins_actions', 10, 4);
add_action('current_screen', 'bkcal_bkcal_this_screen');
add_action('admin_init', 'bkcal_bkcal_check_redirect');
add_action('admin_menu', 'bkcal_bkcal_admin_actions');
add_action('wp_head', 'bkcal_bkcal_add_active_engage');

add_action('admin_notices', 'bkcal_activate_func');
add_action('admin_footer', 'bkcal_admin_footer_script');
add_action('plugins_loaded', 'bkcal_bkcal_load_translations', 0);

add_shortcode(BKCAL_BKCAL_WIDGET_SHORTCODE, 'bkcal_bkcal_add_contact');
add_shortcode(BKCAL_BKCAL_CALENDAR_WIDGET_SHORTCODE, 'bkcal_bkcal_add_calendar');

register_activation_hook(__FILE__, 'bkcal_bkcal_activation_func');
register_deactivation_hook(__FILE__, 'bkcal_bkcal_deactivation_func');

// REST Endpoint
add_action('rest_api_init', 'bkcal_set_rest');

if (function_exists('register_sidebar_widget') && function_exists('register_widget_control')) {
  wp_register_sidebar_widget('bkcal_widget_id', 'bkcal Sidebar Widget', 'bkcal_bkcal_widget_content');
  wp_register_widget_control('bkcal_widget_id', 'bkcal Sidebar Widget', 'bkcal_bkcal_widget_admin');
}

global $pagenow;

if ('plugins.php' === $pagenow) {
 // $file = basename(__FILE__);
 // $folder = basename(dirname(__FILE__));
 // $hook = "in_plugin_update_message-{$folder}/{$file}";
 // add_action($hook, 'bkcal_update_message', 20, 2);
} ?>
