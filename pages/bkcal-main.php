<?php
$bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
$uid = $bkcal_bkcal_widget['uid'];
$needs_reconnect = bkcal_bkcal_check_need_to_reconnect($bkcal_bkcal_widget);
$av_plugin_list = wp_cache_get('BKCAL_BKCAL_ANOTHER_PLUGIN_LIST');

if (empty($uid)) {
  wp_enqueue_style('bkcal-main-style', BKCAL_BKCAL_CSS_PATH.'/main_v.css');
}
?>

<div class="bkcal-wrap" dir="ltr">
  <?php require_once WP_PLUGIN_DIR.'/'.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/php_assets/admin_header.php' ?>
  <div class="bkcal-wrap-inner">
    <?php if (BKCAL_BKCAL_ANOTHER_PLUGIN) { ?>
      <?php if ($av_plugin_list) {
        $plugin_str = '';

        foreach ($av_plugin_list as $bkcal_plugin_data) {
          $plugin_str .= ' or ' . $bkcal_plugin_data["Name"];
        }

        $plugin_str = substr($plugin_str, 4);
      ?>
        <div class="bkcal__page__error-container">
          <?php echo __('As you already use', 'booking-calendar') ?>&nbsp;
          <b><?php echo $plugin_str ?></b>&nbsp;
          <?php echo __('by bkcal, you can edit the scheduling widget there. Alternatively you can deactivate all other bkcal plugins installed on your site and configure your scheduling widget using this plugin. Set up widget using', 'booking-calendar') ?>
          <a href="<?php echo get_admin_url('', '', 'admin').'admin.php?page='.urlencode($bkcal_plugin_data['url']) ?>">
            <?php echo $plugin_str ?>
          </a>
          <?php echo __('or', 'booking-calendar') ?>
          <a href="javascript:void(0)" onclick="jQuery.ajax({'url':`${window.$_ajaxurl}?action=bkcal_deactivate_others&rescan=1`,'method':'GET','success':(resp)=>{try{if(resp=='success'){window.location.reload()}else{BkcalUI.hidePopup()}}catch(err){console.log(err)}}})">
            <?php echo __('deactivate all other bkcal plugins', 'booking-calendar') ?>
          </a>
        </div>
      <?php }
    } else {
      if (!empty($uid) || $needs_reconnect) { ?>
        <div class="bkcal__page__inner__section">
          <h3>
            <?php echo __('Hi', 'booking-calendar') ?>
            <?php if ($needs_reconnect) { ?>
              <small>
                <?php echo __('Re-connect below to continue to settings and edit your plugin.', 'booking-calendar') ?>
              </small>
            <?php } else { ?>
              <small>
                <?php echo __('Quickly configure your online booking settings with our online booking wizard', 'booking-calendar') ?>
              </small>
            <?php } ?>
          </h3>
          <?php if ($needs_reconnect) { ?>
            <div>
              <button class="bkcal__btn__blue start-login reconnect clickme">
                <?php echo __('Connect to bkcal', 'booking-calendar') ?>
              </button>
            </div>
          <?php } else { ?>
            <div>
              <a
                class="bkcal__btn__blue <?php echo (!isset($bkcal_bkcal_widget['start_wizard_clicked']) || !$bkcal_bkcal_widget['start_wizard_clicked'] ? 'clickme' : '') ?>"
                href="https://app.example.invalid/app/settings/calendar_settings"
                target="_blank">
                <?php echo __('Settings', 'booking-calendar') ?>
              </a>
            </div>
          <?php } ?>
        </div>
      <?php } else { ?>
        <div class="bkcal__page__inner__section">
          <h3 class="hcentered">
            <?php echo __('Welcome to bkcal!', 'booking-calendar') ?>
            <small>
              <?php echo __('bkcal is a self-service scheduling for you and your clients.<br>Save time on coordination and increase client satisfaction.', 'booking-calendar') ?>
            </small>
          </h3>
          <div class="txt_input_wrapper hcentered">
            <button style="min-width:220px" class="bkcal__btn__blue start-signup clickme" id="start-signup">
              <?php echo __('Let’s get started', 'booking-calendar') ?>
            </button>
          </div>
          <div class="bkcal__page__inner__section-footer">
            <?php echo __('Already have an account?', 'booking-calendar') ?>&nbsp;
            <a href="javascript:void(0)" class="start-login">
              <?php echo __('Connect', 'booking-calendar') ?>
            </a>
          </div>
        </div>
      <?php }
      if (empty($uid)) { ?>
        <div class="bkcal__page__inner__section">
          <h3 class="hcentered">
            <?php echo __('See it in action', 'booking-calendar') ?>
            <small><?php echo __('From visitor to client with few easy steps', 'booking-calendar') ?></small>
          </h3>
          <div class="hcentered">
            <img style="max-width:100%" src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/5f21c155293f7985099214.gif" />
          </div>
        </div>
        <div class="bkcal__page__inner__section" style="padding-bottom:0">
          <h3 class="hcentered">
            <?php echo __('Some of bkcal’s cool features', 'booking-calendar') ?>
          </h3>
          <div>
            <div class="bkcal__main__page-banner1-container flex hspaced">
              <div class="bkcal__main__page-banner1-wrapper">
                <div class="bkcal__main__page-banner-img">
                  <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/assets/hand-with-mobile.svg"/>
                </div>
                <div class="bkcal__main__page-banner-title">
                  <?php echo __('Schedule online – anytime, anywhere', 'booking-calendar') ?>
                </div>
                <div class="bkcal__main__page-banner-text">
                  <?php echo __('Our online scheduler can be accessed from anywhere, anytime!', 'booking-calendar') ?>
                </div>
              </div>
              <div class="bkcal__main__page-banner1-wrapper">
                <div class="bkcal__main__page-banner-img">
                  <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/assets/zoom.svg"/>
                </div>
                <div class="bkcal__main__page-banner-title">
                  <?php echo __('The best experience for your clients', 'booking-calendar') ?>
                </div>
                <div class="bkcal__main__page-banner-text">
                  <?php echo __('Let clients schedule online services and conduct video calls via Zoom.', 'booking-calendar') ?>
                </div>
              </div>
              <div class="bkcal__main__page-banner1-wrapper">
                <div class="bkcal__main__page-banner-img">
                  <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/assets/record-payment.svg"/>
                </div>
                <div class="bkcal__main__page-banner-title">
                  <?php echo __('Billing & Invoicing', 'booking-calendar') ?>
                </div>
                <div class="bkcal__main__page-banner-text">
                  <?php echo __('Handle your billing & Invoicing like a pro, and accept payments online', 'booking-calendar') ?>
                </div>
              </div>
            </div>
            <div class="bkcal__main__page-banner1-container flex hspaced">
              <div class="bkcal__main__page-banner1-wrapper">
                <div class="bkcal__main__page-banner-img">
                  <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/assets/team.svg"/>
                </div>
                <div class="bkcal__main__page-banner-title">
                  <?php echo __('Solo? Team? bkcal fits all', 'booking-calendar') ?>
                </div>
                <div class="bkcal__main__page-banner-text">
                  <?php echo __('Whether you’re a one-person show or manage a team of employees, we’ve got you covered!', 'booking-calendar') ?>
                </div>
              </div>
              <div class="bkcal__main__page-banner1-wrapper">
                <div class="bkcal__main__page-banner-img">
                  <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/assets/no-coding-needed.svg"/>
                </div>
                <div class="bkcal__main__page-banner-title">
                  <?php echo __('No coding needed', 'booking-calendar') ?></div>
                <div class="bkcal__main__page-banner-text">
                  <?php echo __('Integrating bkcal’s scheduling software with your online assets is super easy and requires no technical knowledge or coding.', 'booking-calendar') ?>
                </div>
              </div>
              <div class="bkcal__main__page-banner1-wrapper">
                <div class="bkcal__main__page-banner-img">
                  <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/assets/save-the-back-and-forth.svg"/>
                </div>
                <div class="bkcal__main__page-banner-title">
                  <?php echo __('Save the back-and-forth', 'booking-calendar') ?>
                </div>
                <div class="bkcal__main__page-banner-text">
                  <?php echo __('Let your calendar work for you! Automatically confirm client scheduling requests based on your availability to save time on back & forth coordination.', 'booking-calendar') ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="bkcal__page__inner__section">
          <h3 class="hcentered">
            <?php echo __('See what users say about our online scheduler', 'booking-calendar') ?>
            <small>
              <?php echo __('Rated 4.7/5 on Google My Business (308 votes)', 'booking-calendar') ?>
            </small>
          </h3>
          <div class="bkcal__main__page-cards-container flex hspaced">
            <div class="bkcal__main__page-cards-wrapper">
              <div class="bkcal__main__page-card-img">
                <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/assets/face_1.png"/>
              </div>
              <div class="bkcal__main__page-card-title orange">
                <?php echo __('Sales & marketing', 'booking-calendar') ?>
              </div>
              <div class="bkcal__main__page-card-text">
                <?php echo __('“Before it took 3 days to schedule an appointment with a client. Now it takes 30 seconds.”', 'booking-calendar') ?>
              </div>
              <div class="bkcal__main__page-card-footer">
                <b><?php echo __('Brandon Klayman', 'booking-calendar') ?></b><br>
                <?php echo __('Marketing & Sales Expert', 'booking-calendar') ?>
              </div>
            </div>
            <div class="bkcal__main__page-cards-wrapper">
              <div class="bkcal__main__page-card-img">
                <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/assets/face_2.png"/>
              </div>
              <div class="bkcal__main__page-card-title blue">
                <?php echo __('Entertainment & arts', 'booking-calendar') ?>
              </div>
              <div class="bkcal__main__page-card-text">
                <?php echo __('“I was able to triple my income because I had given clients the ability to book their own appointments”', 'booking-calendar') ?>
              </div>
              <div class="bkcal__main__page-card-footer">
                <b><?php echo __('Patrick Osei', 'booking-calendar') ?></b><br>
                <?php echo __('Recording Studio Owner', 'booking-calendar') ?>
              </div>
            </div>
            <div class="bkcal__main__page-cards-wrapper">
              <div class="bkcal__main__page-card-img">
                <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/images/assets/face_3.png"/>
              </div>
              <div class="bkcal__main__page-card-title pink">
                <?php echo __('Beauty & fashion', 'booking-calendar') ?>
              </div>
              <div class="bkcal__main__page-card-text">
                <?php echo __('“The online scheduling ability enables me to have a life as an entrepreneur and have a good flow to my day.”', 'booking-calendar') ?>
              </div>
              <div class="bkcal__main__page-card-footer">
                <b><?php echo __('Janay Mallela', 'booking-calendar') ?></b><br>
                <?php echo __('Wedding Gown Designer', 'booking-calendar') ?>
              </div>
            </div>
          </div>
        </div>
        <div class="bkcal__page__inner__section">
          <h3 class="hcentered">
            <?php echo __('It’s time to get booked online', 'booking-calendar') ?>
            <small>
              <?php echo __('Join the thousands of users who use bkcal to manage their meetings.', 'booking-calendar') ?>
            </small>
          </h3>
          <div class="txt_input_wrapper hcentered">
            <button class="bkcal__btn__blue start-signup clickme" id="start-signup">
              <?php echo __('Let’s get started', 'booking-calendar') ?>
            </button>
          </div>
          <div class="bkcal__page__inner__section-footer">
            <?php echo __('Already have an account?', 'booking-calendar') ?>&nbsp;
            <a href="javascript:void(0)" class="start-login">
              <?php echo __('Connect', 'booking-calendar') ?>
            </a>
          </div>
        </div>
      <?php } else if (!$needs_reconnect) { ?>
        <div class="bkcal__page__inner__section">
          <h3>
            <?php echo __('Your availability hours', 'booking-calendar') ?>
            <small>
              <?php echo __('Set the time during which clients can book meetings with you.', 'booking-calendar') ?>
              <a href="javascript:void(0)" onclick="BkcalUI.openEditAvailabilityWin(event)">
                <?php echo __('Edit availability', 'booking-calendar') ?>
              </a>
            </small>
          </h3>
          <div id="bkcal__time__slots">
            <mark class="bkcal__preloader__container">
              <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
            </mark>
          </div>
        </div>
        <div class="bkcal__page__inner__section">
          <h3>
            <?php echo __('Your services', 'booking-calendar') ?>
            <small>
              <?php echo __('Here are the services your clients can book with you. You can', 'booking-calendar') ?>
              <a href="javascript:void(0)" onclick="BkcalUI.openEditServicesWin(event)">
                <?php echo __('add / edit', 'booking-calendar') ?>
              </a>
              &nbsp;<?php echo __('more services', 'booking-calendar') ?>
            </small>
          </h3>
          <div class="bkcal__services__list">
            <mark class="bkcal__preloader__container">
              <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
            </mark>
          </div>
        </div>
        <div class="bkcal__page__inner__section">
          <h3>
            <?php echo __('Sync your Calendars', 'booking-calendar') ?>
            <small>
              <?php echo __('Sync your Outlook, iCal or Google Calendar with bkcal to efficiently manage your calendar & avoid double bookings', 'booking-calendar') ?>
            </small>
          </h3>
          <div>
            <button class="bkcal__btn__blue" onclick="BkcalUI.openSyncCalendarWin(event)">
              <?php echo __('Sync calendar', 'booking-calendar') ?>
            </button>
          </div>
        </div>
      <?php }
    }?>
    <?php require_once WP_PLUGIN_DIR.'/'.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/php_assets/admin_footer.php'; ?>
  </div>
</div>
<?php if (!BKCAL_BKCAL_ANOTHER_PLUGIN) {
  if ($uid && !$needs_reconnect) { ?>
    <?php wp_enqueue_script('bkcal-main', plugins_url('assets/js/main_v.js', str_ireplace('/pages', '', __FILE__))); ?>
  <?php } else { ?>
    <script type="text/javascript">
      document.addEventListener('DOMContentLoaded', () => {
        BkcalMixpman.track('wp_sched_main_visitor');
        BkcalMixpman.track('wp_sched_change_tab', {tab: 'main'});
        const vid = document.querySelector('.bkcal__page__main-video');

        if (vid != null) {
          vid.addEventListener('click', function () {
            if (this.lastElementChild.tagName == 'IMG') {
              this.innerHTML = '<video controls preload="metadata" src="<?php echo BKCAL_BKCAL_ASSETS_PATH; ?>/assets/media/video.mp4"></video>';
              this.firstElementChild.addEventListener('play', () => { BkcalMixpman.track('wp_sched_watch_video') })
              this.firstElementChild.play()
            }
          })
        }
        <?php if ($needs_reconnect) { ?>
        BkcalMixpman.track('wp_sched_reconnect_show');
        <?php } ?>
      })
    </script>
  <?php } ?>
<?php } ?>
<script type="text/javascript">
  function bkcal_fetch_staff(add_preloader) {
    const e = document.querySelector('.bkcal__services__list');
    if (e == null) return;
    if (add_preloader) e.innerHTML = BkcalUI.createPreloaderHTML();

    BkcalApi.getStaff()
      .then((resp1) => {
        if (window.BKCAL_BKCAL_DEBUG) console.log(resp1);

        if (resp1.error) {
          e.innerHTML = `<div>${resp1.message}</div>`;
          const avc = document.getElementById('bkcal__time__slots');
          if (avc != null) avc.innerHTML = `<div>${resp1.message}</div>`;
          return;
        }

        const staffLength = resp1.staff ? resp1.staff.length : null;

        if (staffLength) {
          BkcalApi.getServices()
            .then((resp2) => {
              if (window.BKCAL_BKCAL_DEBUG) console.log(resp2);
              e.firstElementChild.remove();

              if (resp2.services_data != undefined) {
                const serviceLength = resp2.services_data.length;

                e.insertAdjacentHTML('beforeend', '<table class="bkcal__page__inner-table"><thead>' +
                  '<tr><td><?php echo __("Service name", "booking-calendar") ?></td>' +
                  '<td><?php echo __("Service duration", "booking-calendar") ?></td>' +
                  '</tr></thead><tbody></tbody></table>');

                const tab = e.lastElementChild.lastElementChild;

                for (let i = 0; i < serviceLength; i++) {
                  const s = resp2.services_data[i];
                  tab.insertAdjacentHTML('beforeend', `<tr><td style="width:75%">${s.name}</td><td>${s.duration} minutes</td></tr>`);
                }

                if (staffLength === 1 && serviceLength) {
                  bkcal_fetch_availability(add_preloader);
                } else {
                  const avc = document.getElementById('bkcal__time__slots');
                  if (avc != null) avc.innerHTML = '';
                }
              }
            }).catch((err) => {
                console.log(err);
                e.innerHTML = '<div>Some error occurred</div>';
                const avc = document.getElementById('bkcal__time__slots');
                if (avc != null && avc) avc.innerHTML = '';
            });
        } else {
            e.parentNode.remove();
            document.querySelector('.bkcal__time__slots').remove()
        }
      })
      .catch((serr) => {
        console.log(serr);
        e.innerHTML = '<div>Some error occurred</div>';
        const avc = document.getElementById('bkcal__time__slots');
        if (avc != null && avc.firstElementChild != null) avc.firstElementChild.remove();
      })
  }
</script>
