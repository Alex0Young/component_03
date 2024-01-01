<script type="text/javascript">
  document.addEventListener('DOMContentLoaded', () => {
    if (URLSearchParams) {
      const tab = new URLSearchParams(window.location.search).get('tab');
      if (tab !== null) {
        for (let cur of document.querySelectorAll('.wp-has-current-submenu')) {
          const cc = cur.querySelector('li.current');
          if (cc !== null) cc.classList.remove('current');

          const a = cur.querySelector(`[href*="tab=${tab}"]`);
          if (a !== null) a.parentNode.classList.add('current');
        }
      }
    }
  });

  function bkcal_reg_popup(home_url, ud) {
    return '<div id="bkcal_reg_popup">' +
      '<div class="bkcal__btn__close" onclick="BkcalUI.hidePopup(true)"></div>' +
      `<img src="${home_url}/images/hands-welcome.svg"/>` +
      '<div class="bkcal_reg_popup-title"><?php echo __('Welcome Onboard!', 'booking-calendar') ?></div>' +
      '<div class="bkcal_reg_popup-text">' +
      `<div>Hey ${(ud.name ? ud.name : ud.email)}</div>` +
      '<div><?php echo addslashes(__('Your account on bkcal was successfully created and you are ready to accept appointments online.', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('Your default working days are <b>Monday-Friday</b> from <b>9am</b> to <b>5pm</b>. You can edit those on the settings tab.', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('Go ahead to customize your scheduling button look and feel.', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('Happy Scheduling,', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('The bkcal Team', 'booking-calendar')) ?></div>' +
      '</div></div>'
  }

  function bkcal_reconnect_popup() {
    return '<div id="bkcal_reg_popup">' +
      '<div class="bkcal__btn__close" onclick="BkcalUI.hidePopup(true)"></div>' +
      '<div class="bkcal_reg_popup-title"><?php echo addslashes(__('Please reconnect bkcal', 'booking-calendar')) ?></div>' +
      '<div class="bkcal_reg_popup-text">' +
      '<div><?php echo addslashes(__('Two more steps to go:', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('1. Please reconnect your bkcal account to this plugin.', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('2. RECOMMENDED: After you reconnect please schedule a demo appointment with yourself through your site to make sure that  everything works properly.', 'booking-calendar')) ?></div>' +
      '<div style="text-align:center">' +
      '<button class="bkcal__btn__blue" onclick="event.preventDefault();event.stopPropagation();BkcalMixpman.track(\'wp_sched_login_bkcal\');BkcalMixpman.track(\'wp_sched_reconnect_click\');BkcalUI.openAuthWin(false,false)">' +
      '<?php echo addslashes(__('Reconnect bkcal', 'booking-calendar')) ?></button></div>' +
      '</div></div>'
  }

  function bkcal_rate_popup() {
    return '<div id="bkcal_reg_popup">' +
      '<div class="bkcal__btn__close" onclick="BkcalUI.hidePopup(true)"></div>' +
      '<div class="bkcal_reg_popup-title"><?php echo addslashes(__('Enjoying bkcal?', 'booking-calendar')) ?></div>' +
      '<div class="bkcal_reg_popup-text">' +
      '<div><?php echo addslashes(__('Can you please help us with a BIG favor and rate bkcal 5 stars.', 'booking-calendar')) ?></div>' +
      '<div style="text-align:center">' +
      '<button class="bkcal__btn__blue" onclick="bkcal_bkcal_goToRate(event,this)">' +
      '<?php echo addslashes(__('Rate 5 Stars', 'booking-calendar')) ?></button>' +
      '&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="bkcal_bkcal_snooze_rate(event,this)"><?php echo addslashes(__('maybe later', 'booking-calendar')) ?></a>'+
      '&nbsp;&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="bkcal_bkcal_goToRate(event,this,false)"><?php echo addslashes(__('already rated', 'booking-calendar')) ?></a>'+
      '</div></div></div>'
  }

  function bkcal_migrated_popup(home_url, ud) {
    return '<div id="bkcal_reg_popup">' +
      '<div class="bkcal__btn__close" onclick="BkcalUI.hidePopup(true)"></div>' +
      `<img src="${home_url}/images/hands-welcome.svg"/>` +
      '<div class="bkcal_reg_popup-title"><?php echo addslashes(__('Fresh Scheduling Experience', 'booking-calendar')) ?></div>' +
      '<div class="bkcal_reg_popup-text">' +
      `<div><?php echo addslashes(__('Hey', 'booking-calendar')) ?> ${(ud.name ? ud.name : ud.email)}</div>` +
      '<div><?php echo addslashes(__('Thank you for updating the plugin.', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('What\'s new in this update? absolutely everything. To provide you a better experience we gave the plugin a fresh new design and coded everything from scratch.', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('Although the code is brand new, our team worked very hard to make sure that all bkcal features you had in the previous version will remain active. In any event, we advise you to take a quick review of your site just to make sure that everything works as before.', 'booking-calendar')) ?></div>' +
      `<div><?php echo addslashes(__('If you have any issues you are welcome to contact', 'booking-calendar')) ?> <a href="https://support.${BKCAL_BKCAL_SERVER_BASE}/hc/en-us" target="_blank"><?php echo __('our support', 'booking-calendar') ?></a>.</div>` +
      '<div><?php echo addslashes(__('Enjoy,', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('The bkcal Team', 'booking-calendar')) ?></div>' +
      '</div></div>'
  }

  function bkcal_deactivation_popup(home_url) {
    return '<div id="bkcal_reg_popup">' +
      '<div class="bkcal__btn__close" onclick="BkcalUI.hidePopup(true)"></div>' +
      `<img src="${home_url}/images/hands-welcome.svg"/>` +
      '<div class="bkcal_reg_popup-title"><?php echo addslashes(__('Thanks for activating bkcal scheduler', 'booking-calendar')) ?></div>' +
      '<div class="bkcal_reg_popup-text">' +
      '<div><?php echo addslashes(__('Hi', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('We\'ve noticed that you are using other bkcal plugins', 'booking-calendar')) ?></div>' +
      '<div><?php echo addslashes(__('In order to customize your scheduling button you need to deactivate them', 'booking-calendar')) ?></div>' +
      '<div><button class="bkcal__btn__blue" onclick="jQuery.ajax({' +
      '\'url\':\'<?php echo admin_url('admin-ajax.php') ?>?action=bkcal_deactivate_others\',\'method\':\'GET\',' +
      '\'success\':(resp)=>{try{if(resp==\'success\'){window.location.reload()}else{BkcalUI.hidePopup()}}catch(err){console.log(err)}}})">Deactivate plugins</button></div>' +
      '<div><?php echo addslashes(__('The bkcal Team', 'booking-calendar')) ?></div>' +
      '</div></div>'
  }
</script>
<?php
require_once WP_PLUGIN_DIR . '/' . BKCAL_BKCAL_WIDGET_UNIQUE_ID . '/php_assets/admin_scripts.php';

$query = isset($_GET['tab']) ? $_GET['tab'] : '';
$url = $_SERVER['REQUEST_URI'];

  $menu_urls = array(
  $bkcal_bkcal_widget['uid'] ? __('Settings', 'booking-calendar') : __('Main', 'booking-calendar') => 'bkcal-settings-functions.php',
  __('Add to Site', 'booking-calendar') => 'bkcal-settings-functions.php&tab=bkcal-add-to-site',
  __('Custom Implementation', 'booking-calendar') => 'bkcal-settings-functions.php&tab=bkcal-custom-impl',
  __('Support', 'booking-calendar') => 'bkcal-settings-functions.php&tab=bkcal-support',
  __('Premium', 'booking-calendar') => 'bkcal-settings-functions.php&tab=bkcal-premium'
);

$is_current = false;
$url_found = false;
$current_name = '';
$active_marked = false;

if (bkcal_bkcal_check_need_to_reconnect($bkcal_bkcal_widget) && !BKCAL_BKCAL_ANOTHER_PLUGIN &&
  (!isset($bkcal_bkcal_widget['reconnect_showed']) || !$bkcal_bkcal_widget['reconnect_showed'])
) {
  $bkcal_bkcal_widget['reconnect_showed'] = true;
  update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);

  echo '<script type="text/javascript">
    document.addEventListener(\'DOMContentLoaded\', () => {
      window.BkcalUI.constructPopup({}, window.BkcalUI.getReconnectPopupHTML());
    })
    </script>';
}
?>

<div id="bkcal-head">
  <div>
    <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/new-logo.svg" alt="Bkcal"/>
  </div>
  <?php echo __('Online Booking by bkcal', 'booking-calendar') ?>
  <?php if ($bkcal_bkcal_widget['uid']) { ?>
  <div class="bkcal-btn-upgrade" style="display:none" onclick="bkcal_show_av_plans(event,'wp_sched_upgrade_button_clicked')">
    <?php echo __('Upgrade', 'booking-calendar') ?>
  </div>
  <?php } ?>
</div>
<div id="bkcal_admin_menu">
  <div id="bkcal_admin_menu_wrapper">
    <?php if ($query) {
      foreach ($menu_urls as $name => $val) {
        if (!$url_found) {
          $is_current = strpos($val, $query) !== false;
          $url_found = $is_current;
          if ($is_current) $current_name = $name;
        } else {
          break;
        }
      }
    }

    foreach ($menu_urls as $name => $val) {
      if (!$url_found) {
        $is_current = strpos($url, $val) !== false;
        $url_found = $is_current;
        if ($is_current) $current_name = $name;
      }

      if (!$active_marked && $current_name == $name) { ?>
        <div class="active">
          <a href="javascript:void(0)"><?php echo $name ?></a>
        </div>
        <?php $active_marked = true; ?>
      <?php } else { ?>
        <div>
          <?php $href = get_admin_url('', '', 'admin') . 'admin.php?page=' . BKCAL_BKCAL_WIDGET_UNIQUE_ID . '/' . $val; ?>
          <a href="<?php echo $href ?>"><?php echo $name ?></a>
        </div>
      <?php } ?>
    <?php } ?>
  </div>
  <div class="bkcal__page__alert-container"></div>
</div>
<script type="text/javascript">
  function bkcal_bkcal_goToRate(e, _this, open = true) {
    e.preventDefault();
    if (open) {
      window.open('https://wordpress.org/support/plugin/booking-calendar/reviews/#new-post', '_blank');
    }
    BkcalUI.hidePopup(true);
    bkcal_bkcal_put_lsr_data('<?php echo $bkcal_bkcal_widget['uid'] ?>', {
      dismiss: true,
      wait: false,
      date: new Date().getTime(),
      version: '<?php echo BKCAL_BKCAL_WIDGET_VERSION; ?>'
    });
  }

  function bkcal_bkcal_snooze_rate(e, _this) {
    e.preventDefault();
    BkcalUI.hidePopup(true);
    bkcal_bkcal_put_lsr_data('<?php echo $bkcal_bkcal_widget['uid'] ?>', {
      dismiss: false,
      wait: true,
      date: new Date().getTime(),
      version: '<?php echo BKCAL_BKCAL_WIDGET_VERSION; ?>'
    });
  }

  function bkcal_bkcal_put_lsr_data(key, val) {
    let rdata = {};
    try {
      rdata = localStorage.getItem('bkcal_rate_state');
      if (rdata !== null) {
        rdata = JSON.parse(rdata);
      } else {
        rdata = {};
      }
    } catch (err) {
      rdata = {};
    }
    rdata[key] = val;
    localStorage.setItem('bkcal_rate_state', JSON.stringify(rdata));
  }
</script>