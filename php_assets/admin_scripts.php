<?php
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
  if (!isset($bkcal_bkcal_widget['wp_id'])) $bkcal_bkcal_widget['wp_id'] = '';
  $needs_reconnect = bkcal_bkcal_check_need_to_reconnect($bkcal_bkcal_widget);
?>
<script type="text/javascript">
  window.$_ajaxurl = '<?php echo admin_url('admin-ajax.php') ?>';
  window.$_adminurl = '<?php echo admin_url('admin.php') ?>';
  window.BKCAL_BKCAL_LOCALE = '<?php echo get_locale() ?>';
  window.BKCAL_BKCAL_WIDGET_ID = '<?php echo BKCAL_BKCAL_WIDGET_UNIQUE_ID?>';

  if (window.BKCAL_BKCAL_LOCALE === 'en_GB') {
    window.BKCAL_BKCAL_LOCALE = 'en-gb';
  } else {
    window.BKCAL_BKCAL_LOCALE = window.BKCAL_BKCAL_LOCALE.split('_')[0];
  }

  window.BKCAL_BKCAL_DEBUG = false;
  window.BKCAL_BKCAL_ROOT = '<?php echo BKCAL_BKCAL_WIDGET_UNIQUE_ID ?>';
  window.BKCAL_BKCAL_DATA = <?php echo json_encode($bkcal_bkcal_widget)?>;
  window.BKCAL_BKCAL_SERVER_BASE = '<?php echo BKCAL_BKCAL_SERVER_BASE ?>';
  window.BKCAL_BKCAL_USE_MEET2KNOW = <?php echo BKCAL_BKCAL_USE_MEET2KNOW ? 'true' : 'false' ?>;
  window.addEventListener('bkcal_bkcal_widget_installed', () => { window.BKCAL_BKCAL_WIDGET_INSTALLED = true })

  function bkcal_bkcal_redirect(url) {
    const base = '<?php echo BKCAL_BKCAL_SERVER_BASE ?>';
    return `https://app.${base}${url}`
  }
<?php if (BKCAL_BKCAL_DEBUG) { ?>
  window.BKCAL_BKCAL_DEBUG = true;
  console.log(window.BKCAL_BKCAL_DATA);
<?php } ?>
  function bkcal_show_av_plans(ev, ev_name) {
    ev.preventDefault();
    ev.stopPropagation();
    <?php if (isset($bkcal_bkcal_widget['uid']) && $bkcal_bkcal_widget['uid']) { ?>
    const url = bkcal_bkcal_redirect('/app/settings/upgrade_page');
    <?php } else { ?>
    const url = 'https://www.<?php echo BKCAL_BKCAL_SERVER_BASE; ?>/pricing';
    <?php } ?>

    // removed because bkcal can not be open in iframe
    // BkcalUI.constructPopup(
    //   { useWrapper: true, width: '100%', height: '100%' },
    //   `<iframe src="${url}"></iframe>`
    // )

    // added instead of the popup/dialog to be opened in a new tab
    window.open(url, '_blank');

    if (ev_name) {
      BkcalMixpman.track(ev_name);
    }
  }
  document.addEventListener('DOMContentLoaded', () => {
    const vc = document.querySelector('.bkcal-wrap');
    if (vc != null) vc.style.opacity = '1';
  });

  window.BKCAL_BKCAL_VERSION = '<?php echo BKCAL_BKCAL_WIDGET_VERSION; ?>';
  window.BkcalUI = new UIController('<?php echo plugins_url(BKCAL_BKCAL_WIDGET_UNIQUE_ID) ?>',<?php echo json_encode($bkcal_bkcal_widget) ?>);
  window.BkcalApi = new ApiController('<?php echo $bkcal_bkcal_widget['wp_id'] ?>', '<?php echo BKCAL_BKCAL_WIDGET_CALLBACK_URL ?>');
  window.BkcalMixpman = new MixpMan('78aa39b3aa49594f172cfccda537ef1a', '<?php echo $bkcal_bkcal_widget['wp_id']?>', '<?php echo $bkcal_bkcal_widget['email']?>');

  window.dispatchEvent(new CustomEvent('bkcal_api_initialized', {
    bubbles: true,
    detail: { BkcalApi: BkcalApi }
  }));

  if (URLSearchParams) {
    const search_params = new URLSearchParams(window.location.search);

    if (search_params.has('show_login')) {
      search_params.delete('show_login');

      if (window.history.replaceState) {
        window.history.replaceState({}, null, window.location.origin + window.location.pathname + '?' + search_params.toString());
      }
    }
  }
  <?php if (isset($_GET['show_login']) && (!isset($bkcal_bkcal_widget['uid']) || !$bkcal_bkcal_widget['uid'])) echo 'window.BkcalUI.openAuthWin(true);'; ?>
  <?php if (isset($bkcal_bkcal_widget['uid']) && $bkcal_bkcal_widget['uid']) { ?>
  (function(){
    try {
      let rdata = localStorage.getItem('bkcal_rate_state');
      if (rdata !== null) {
        rdata = JSON.parse(rdata);
        if (!rdata['<?php echo $bkcal_bkcal_widget['uid'] ?>']) {
          rdata['<?php echo $bkcal_bkcal_widget['uid'] ?>'] = {
            dismiss: false,
            wait: false,
            date: new Date().getTime(),
            version: '<?php echo BKCAL_BKCAL_WIDGET_VERSION; ?>'
          }
        }
      } else {
        rdata = {
          '<?php echo $bkcal_bkcal_widget['uid'] ?>': {
            dismiss: false,
            wait: false,
            date: new Date().getTime(),
            version: '<?php echo BKCAL_BKCAL_WIDGET_VERSION; ?>'
          }
        };
      }

      const rd = rdata['<?php echo $bkcal_bkcal_widget['uid'] ?>'];
      if (rd.dismiss && rd.version === '<?php echo BKCAL_BKCAL_WIDGET_VERSION; ?>') {
        return false;
      }
      if (rd.wait) {
        const day = 24 * 60 * 60 * 1000;
        const diffDays = Math.round(Math.abs((rd.date - new Date().getTime()) / day));
        if (diffDays < 2) {
          return false;
        }
      }
      document.addEventListener('DOMContentLoaded', () => {
        window.BkcalUI.constructPopup({}, bkcal_rate_popup());
      })
    } catch (e) {
      if (window.BKCAL_BKCAL_DEBUG) console.log(e)
    }
  })();
  <?php } ?>
<?php if (
  $bkcal_bkcal_widget['new_install'] &&
  (!isset($bkcal_bkcal_widget['track_new']) || !$bkcal_bkcal_widget['track_new'])
) { ?>
  BkcalMixpman.track('wp_sched_added_to_new_site');

  <?php
    $bkcal_bkcal_widget['track_new'] = true;
    update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);
  ?>
<?php } ?>
  if (!BkcalApi.isInstalled()) {
    BkcalApi.install().then((data) => {
      <?php if (BKCAL_BKCAL_DEBUG) echo 'console.log(data);' . PHP_EOL ?>

      window.dispatchEvent(new CustomEvent('bkcal_bkcal_widget_installed', {
        bubbles: true,
        detail: { data: data }
      }));

      if (data.success && data.wp_id) {
        BkcalApi.wpid = data.wp_id;
        bkcal_sync_business();
        BkcalApi.saveData('wp_id', data.wp_id).then((res) => {});
      }
    }).catch(function (err) { console.log(err) });
  } else {
    BkcalApi.install()
      .then(() => bkcal_sync_business());
  }

<?php if (
  $bkcal_bkcal_widget['migrated'] &&
  (!isset($bkcal_bkcal_widget['migrated_popup_showed']) || !$bkcal_bkcal_widget['migrated_popup_showed']) &&
  !BKCAL_BKCAL_ANOTHER_PLUGIN
) { ?>
  // BkcalUI.constructPopup({}, BkcalUI.getMigratedPopupHTML(<?php echo json_encode($bkcal_bkcal_widget) ?>));
  BkcalMixpman.track('wp_sched_upgrade');
  <?php
    $bkcal_bkcal_widget['migrated_popup_showed'] = true;
    update_option(BKCAL_BKCAL_WIDGET_KEY, $bkcal_bkcal_widget);
  ?>
<?php } ?>
  function bkcal_sync_business() {
  <?php if ($bkcal_bkcal_widget['uid'] && !$needs_reconnect) { ?>
    BkcalApi.getBusiness()
      .then((data) => {
        if (BKCAL_BKCAL_DEBUG) console.log(data);
        const plan = data.plan;
        if (!plan) return;

        const ac = document.querySelector('.bkcal__page__alert-container');
        if (ac === null) return false;
        ac.innerHTML = '';

        if (typeof plan.expires_on === 'string') {
          const d = new Date(plan.expires_on);
          const now = new Date();
          const bkcal_premium_url = '<?php echo get_admin_url('','','admin').'admin.php?page='.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/bkcal-premium.php' ?>';

          if (d.getTime() < now.getTime()) {
            ac.classList.add('bkcal-danger');
            ac.innerHTML = `${data.business_data.name}, your trial ended. Please upgrade to enjoy bkcal&nbsp;&nbsp;<a href="${bkcal_premium_url}">Upgrade now</a>`;
          } else {
            const day = 24 * 60 * 60 * 1000;
            const diffDays = Math.round(Math.abs((d - now) / day));

            if (diffDays <= 5) {
              ac.classList.add('bkcal-warning');
              ac.innerHTML = `${data.business_data.name}, your trial ends in ${diffDays} days&nbsp;&nbsp;<a href="${bkcal_premium_url}">Upgrade now</a>`;
            }
          }

          if (URLSearchParams) {
            const search_params = new URLSearchParams(window.location.search);

            if (search_params.has('registered') && search_params.get('registered') == 'true') {
              BkcalUI.constructPopup({
                // onClose: (eve) => { BkcalUI.openEditSettingsWin(eve) }
              }, BkcalUI.getRegPopupHTML(BKCAL_BKCAL_DATA));

              search_params.delete('registered');

              if (window.history.replaceState) {
                window.history.replaceState({}, null, window.location.origin + window.location.pathname + '?' + search_params.toString());
              }
            }
          }
        }

        if (plan.plan_name && plan.plan_name.toLowerCase() === 'trial') {
          localStorage.setItem('bkcal_is_trial', 1);
          document.cookie = "bkcal_is_trial=1; expires = Thu, 01 Jan 9999 00:00:00 GMT";
          jQuery('.bkcal-btn-upgrade').show();
        } else {
          localStorage.removeItem('bkcal_is_trial');
          document.cookie = "bkcal_is_trial= ; expires = Thu, 01 Jan 1970 00:00:00 GMT";
        }
      })
      .catch((err) => { console.log(err) });
    <?php } ?>
  }

  jQuery(function ($) {
    $('.start-login')
      .click(function (ev) {
        ev.preventDefault();
        ev.stopPropagation();
        BkcalMixpman.track('wp_sched_login_bkcal');
        BkcalUI.openAuthWin(false, false);
        if (ev.target.classList.contains('reconnect')) BkcalMixpman.track('wp_sched_reconnect_click');
      });
    $('.start-signup')
      .click(function () {
        BkcalMixpman.track('wp_sched_join_bkcal', {tab: 'main'});
        BkcalUI.openAuthWin(true, false);
      });
    $('.start-signup-add')
      .click(function () {
        BkcalMixpman.track('wp_sched_join_bkcal', {tab: 'add'});
        BkcalUI.openAuthWin(true, false);
      });
    $('#switch-account')
      .click(function () {
        BkcalMixpman.track('wp_sched_logout')
        jQuery.post(`${window.$_ajaxurl}?action=bkcal_logout`);
        BkcalUI.openAuthWin(false, true);
      });
    $('#bkcal__input-email').keypress(function (e) { if (e.keyCode == 13) $('#start-signup').click() });
  });
</script>
