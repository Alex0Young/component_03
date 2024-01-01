<?php
  wp_enqueue_style('bkcal-premium-style', BKCAL_BKCAL_ASSETS_PATH.'assets/style/premium_v.css');
  $bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
?>
<div class="bkcal-wrap" dir="ltr">
  <?php require_once WP_PLUGIN_DIR."/".BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/php_assets/admin_header.php' ?>
  <div class="bkcal-wrap-inner">
    <div class="bkcal__page__inner__section">
      <div class="bkcal__premium__inner__section-banner">
        <section class="bkcal__custom__inner__section-wrapper">
          <h3 class="bkcal__premium__inner-header">
            <?php echo __('Manage your business<br>from a to z with bkcal:', 'booking-calendar') ?>
            <!--<small><?php echo __('Enjoy these awesome scheduling features:', 'booking-calendar') ?></small>-->
          </h3>
          <ul>
            <li class="thumb-green"><?php echo __('Scheduling', 'booking-calendar') ?></li>
            <li class="thumb-pink"><?php echo __('Online payments', 'booking-calendar') ?></li>
            <li class="thumb-blue"><?php echo __('Billing & Invoicing', 'booking-calendar') ?></li>
            <li class="thumb-yellow"><?php echo __('Client management (CRM)', 'booking-calendar') ?></li>
            <li class="thumb-green2"><?php echo __('Marketing & coupons', 'booking-calendar') ?></li>
          </ul>
          <button class="bkcal__btn__blue clickme" onclick="bkcal_show_av_plans(event,'wp_sched_see_plans')">
            <?php echo __('Check available plans', 'booking-calendar') ?>
          </button>
          <h4>
            <?php echo __('Not sure what best fits your needs? we’d be happy to advise.', 'booking-calendar') ?>
            <a target="_blank" href="https://live.example.invalid/site/bkcal.sales/online-scheduling?service=289tixik1ymrp6hw&vtm_cp=wordpress_scheduling"><?php echo __('Click here', 'booking-calendar') ?></a>
            &nbsp;<?php echo __('to book a quick consultation with our Customer Success Team.', 'booking-calendar') ?>
          </h4>
        </section>
        <div class="bkcal__premium__inner__section-banner-img" style="background:url('<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/img.jpg')">
          <!--
          <div class="bkcal__premium__stamp"><?php echo __('just $12 a month', 'booking-calendar') ?></div>
          -->
        </div>
      </div>
    </div>
    <?php require_once WP_PLUGIN_DIR.'/'.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/php_assets/admin_footer.php'; ?>
  </div>
</div>
<script type="text/javascript">
  document.addEventListener('DOMContentLoaded', () => {
    BkcalMixpman.track('wp_sched_change_tab', { tab: 'premium' });
  });
</script>

