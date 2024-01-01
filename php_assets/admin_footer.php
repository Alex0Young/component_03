<?php if (isset($bkcal_bkcal_widget["uid"]) && $bkcal_bkcal_widget['uid']) { ?>
  <div class="bkcal_footer">
    <?php echo __('You are connected to bkcal as', 'booking-calendar')?>
    <?php echo isset($bkcal_bkcal_widget['email']) && $bkcal_bkcal_widget['email'] ? $bkcal_bkcal_widget['email'] : $bkcal_bkcal_widget['uid']; ?>
    |
    <a href="javascript:void(0)" id="switch-account"><?php echo __('Sign out', 'booking-calendar')?></a>
  </div>
<?php } ?>
<div class="bkcal_fab_widget">
  <div class="bkcal_fab_button">
    <img width="64" height="64" src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/fab-button.svg"/>
    <div class="glow__orb">
      <div class="glow__orb__shine"></div>
      <div class="glow__orb__light"></div>
    </div>
  </div>
  <div class="bkcal_fab_widget_button-container">
    <div class="bkcal_fab_widget_button" onclick="bkcal_show_av_plans(event,'wp_sched_bot_upgrade')">
      <div class="bkcal_fab_widget_button-text"><?php echo __('Upgrade', 'booking-calendar')?></div>
      <div class="bkcal_fab_widget_button-img">
        <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/rocket-launch-light.svg"/>
      </div>
    </div>
    <div class="bkcal_fab_widget_button" onclick="bkcal_fab_schedule_demo(event)">
      <div class="bkcal_fab_widget_button-text"><?php echo __('Schedule a demo', 'booking-calendar')?></div>
      <div class="bkcal_fab_widget_button-img">
        <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/desktop-light-1.svg"/>
      </div>
    </div>
    <div class="bkcal_fab_widget_button" onclick="bkcal_fab_support(event)">
      <div class="bkcal_fab_widget_button-text"><?php echo __('Support & Docs', 'booking-calendar')?></div>
      <div class="bkcal_fab_widget_button-img">
        <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/user-headset-light.svg"/>
      </div>
    </div>
    <div class="bkcal_fab_widget_button" onclick="bkcal_fab_suggest(event)">
      <div class="bkcal_fab_widget_button-text"><?php echo __('Suggest a feature', 'booking-calendar')?></div>
      <div class="bkcal_fab_widget_button-img">
        <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/lightbulb-on-light.svg"/>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  document.querySelector('.bkcal_fab_button').onclick = function () {
    this.classList.toggle('active');
  };

  function bkcal_fab_schedule_demo() {
    window.open("https://live.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/site/bkcal.sales/online-scheduling?service=289tixik1ymrp6hw&vtm_cp=wordpress_plugin_scheduling", "_blank");
    BkcalMixpman.track('wp_sched_bot_demo');
  }

  function bkcal_fab_support() {
    window.open("https://support.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/hc/en-us/sections/206185508-Wordpress", "_blank");
    BkcalMixpman.track('wp_sched_bot_support');
  }

  function bkcal_fab_suggest() {
    window.open("https://www.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/contact", "_blank");
    BkcalMixpman.track('wp_sched_bot_suggest');
  }
</script>

