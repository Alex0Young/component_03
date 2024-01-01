<?php
$bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
$uid = $bkcal_bkcal_widget["uid"];
?>
<script type="text/javascript">
  document.addEventListener('DOMContentLoaded', () => {
    BkcalMixpman.track('wp_sched_change_tab', {tab: 'support'});
  })
</script>
<div class="bkcal-wrap" dir="ltr">
  <?php require_once WP_PLUGIN_DIR . '/' . BKCAL_BKCAL_WIDGET_UNIQUE_ID . '/php_assets/admin_header.php'; ?>
  <!--
  <?php if ($bkcal_bkcal_widget['uid']) { ?>
    <div class="bkcal-wrap-left-banner">
      <img onclick="bkcal_show_av_plans(event,'wp_sched_upgrade_banner_clicked')" src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/upgrade_banner.png"/>
    </div>
  <?php } ?>
  -->
  <div class="bkcal-wrap-inner">
    <div class="bkcal__page__inner__section">
      <h3>
        <?php echo __('Hi', 'booking-calendar') ?> <?php if (!empty($uid)) echo !empty($bkcal_bkcal_widget['name']) ? $bkcal_bkcal_widget['name'] : $bkcal_bkcal_widget['email']; ?>
        <small>
          <?php echo __('No worries! We are here to assist', 'booking-calendar') ?>
        </small>
      </h3>
    </div>
    <div class="bkcal__page__inner__section-divided flex hspaced">
      <section>
        <div class="bkcal__support__inner__section-banner-img flex vcentered hcentered">
          <img style="margin-bottom:13px" src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/assets/contact-us.svg" alt="contact us"/>
        </div>
        <h3 class="hcentered">
          <?php echo __('Contact Us', 'booking-calendar') ?>
          <small>
            <?php echo __('Have questions? email our support team and get answers to any question you may have', 'booking-calendar') ?>
          </small>
        </h3>
        <div class="hcentered">
          <a href="https://support.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/hc/en-us" target="_blank" onclick="BkcalMixpman.track('wp_sched_contact_support')">
            <?php echo __('Contact Us', 'booking-calendar') ?>
          </a>
        </div>
      </section>
      <section>
        <div class="bkcal__support__inner__section-banner-img flex vcentered hcentered">
          <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/assets/rate-us.svg" alt="rate us"/>
        </div>
        <h3 class="hcentered">
          <?php echo __('Rate Us', 'booking-calendar') ?>
          <small>
            <?php echo __('Enjoying bkcal Scheduling? Please rate us 5 stars and help us spread the word', 'booking-calendar') ?>
          </small>
        </h3>
        <div class="hcentered">
          <a href="https://wordpress.org/support/plugin/booking-calendar/reviews/" target="_blank" onclick="BkcalMixpman.track('wp_sched_rate')">
            <?php echo __('Rate Now', 'booking-calendar') ?>
          </a>
        </div>
      </section>
    </div>
    <div class="bkcal__page__inner__section">
      <h3>
        <?php echo __('Frequetly Asked Questions', 'booking-calendar') ?>
      </h3>
      <div>
        <ul class="bkcal__plus__list">
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header>
              <?php echo __('What is a service (also known as a meeting type / event type)?', 'booking-calendar') ?>
            </header>
            <section>
              <?php echo __('When a client books a meeting he has to choose a meeting type (aka service) from your service list. Each new Bkcal account is configured with several default services that you can customize according to your needs. You can also create as many additional services as you require. To learn more click', 'booking-calendar') ?>&nbsp;
              <a href="https://support.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/hc/en-us/articles/227896348-Configuring-your-services-menu" target="_blank">
                <?php echo __('here', 'booking-calendar') ?>
              </a>.
            </section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header>
              <?php echo __('Can clients book an appointment with me outside my working hours?', 'booking-calendar') ?>
            </header>
            <section>
              <?php echo __('When using online scheduling your clients will be able to book an appointment at any time. However, you can customize the hours of availability to your liking. By default the set working days & hours are Mon-Fri 9am-5pm.', 'booking-calendar') ?>
            </section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header>
              <?php echo __('Can I set different working hours for certain dates?', 'booking-calendar') ?>
            </header>
            <section>
              <?php echo __('Yes. You can change and alter your availability status according to your needs. Check it out', 'booking-calendar') ?>&nbsp;
              <a href="https://app.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/app/settings/settings__my_availability" target="_blank">
                <?php echo __('here', 'booking-calendar') ?>
              </a>
            </section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header>
              <?php echo __('Can I set specific working days & hours for a specific service?', 'booking-calendar') ?>
            </header>
            <section>
              <?php echo __('Yes. you can customize and align your working hours per service to your availability. For example: if you provide manicure services only on Mondays and Thursdays you can define specific availability only for that service.', 'booking-calendar') ?>
            </section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header>
              <?php echo __('Do I need to confirm the meeting after a client schedules online?', 'booking-calendar') ?>
            </header>
            <section>
              <?php echo __('By default the meeting requests are automatically accepted (i.e. your clients will get a booking confirmation right after they schedule). If you wish, you can turn off the auto accept feature and manually confirm / decline every meeting request. Turn off auto accept', 'booking-calendar') ?>&nbsp;
              <a href="https://app.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/app/settings/services?tab=settings" target="_blank">
                <?php echo __('here', 'booking-calendar') ?>
              </a>
            </section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header>
              <?php echo __('Can I send reminders to clients?', 'booking-calendar') ?>
            </header>
            <section>
              <?php echo __('Yes, By default your clients will get a reminder email 30 minutes before the meeting. You can change how many minutes / hours / days in advance, they will get the alert. You can also create another reminder if needed. Reminders can also be sent via sms. Customize your reminders', 'booking-calendar') ?>&nbsp;
              <a href="https://app.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/app/settings/messages" target="_blank">
                <?php echo __('here', 'booking-calendar') ?>
              </a>
            </section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header>
              <?php echo __('Can I sync my calendar with Bkcal?', 'booking-calendar') ?>
            </header>
            <section>
              <?php echo __('Yes, Bkcal’s calendar enables you to sync with all other calendars such as Gmail, iCal, Outlook etc. With a click of a button your Bkcal calendar will be integrated to your prepared calendar. You will be able to see all the meetings that are scheduled on bkcal, and most importantly avoid double bookings. You can sync your calendar', 'booking-calendar') ?>&nbsp;
              <a href="https://app.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/app/settings/calendar_settings" target="_blank">
                <?php echo __('here', 'booking-calendar') ?>
              </a>
            </section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header>
              <?php echo __('I want to use bkcal’s scheduling button just on specific pages on my site. Is it possible?', 'booking-calendar') ?>
            </header>
            <section>
              <?php echo __('Yes. Instructions are available', 'booking-calendar') ?>&nbsp;
              <a href="https://support.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/hc/en-us/articles/227892408-Add-the-Client-Portal-Widget-on-Selected-Pages-Wordpress" target="_blank">
                <?php echo __('here', 'booking-calendar') ?>
              </a>
            </section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header>
              <?php echo __('What information can I ask my clients to provide during scheduling?', 'booking-calendar') ?>
            </header>
            <section>
              <?php echo __('Bkcal enables you to fully personalize your meeting form. You can ask your clients to provide any type of information while they schedule a meeting. For example: a phone number, address, date of birth etc. You can customize your meeting form', 'booking-calendar') ?>&nbsp;
              <a href="https://app.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/app/settings/client_card" target="_blank">
                <?php echo __('here', 'booking-calendar') ?>
              </a>
            </section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header><?php echo __('Is bkcal HIPAA compliant?', 'booking-calendar') ?></header>
            <section><?php echo __('Yes, bkcal is HIPAA compliant.', 'booking-calendar') ?></section>
          </li>
          <li>
            <input type="checkbox" class="bkcal__plus__toggle"><label></label>
            <header><?php echo __('More unanswered questions?', 'booking-calendar') ?></header>
            <section>
              <?php echo __('Head to', 'booking-calendar') ?>&nbsp;
              <a href="https://www.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/FAQ" target="_blank">example.invalid/FAQ
              </a>
            </section>
          </li>
        </ul>
      </div>
    </div>
    <?php require_once WP_PLUGIN_DIR . '/' . BKCAL_BKCAL_WIDGET_UNIQUE_ID . '/php_assets/admin_footer.php'; ?>
  </div>
</div>
<script type="text/javascript">
  jQuery('.bkcal__plus__toggle').click(() => {
    BkcalMixpman.track('wp_sched_read_answer')
  })
</script>
