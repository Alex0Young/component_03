<?php
wp_enqueue_script('bkcal_prism', BKCAL_BKCAL_ASSETS_PATH.'/assets/extra/prism/prism.js');
wp_enqueue_script('bkcal-custom-script', BKCAL_BKCAL_ASSETS_PATH.'/assets/js/custom_v.js');

wp_enqueue_style('bkcal-prism', BKCAL_BKCAL_ASSETS_PATH.'/assets/extra/prism/prism.css');
wp_enqueue_style('bkcal-custom-style', BKCAL_BKCAL_CSS_PATH. '/custom_v.css');

$bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);
?>
<div class="bkcal-wrap" dir="ltr">
  <?php require_once WP_PLUGIN_DIR . '/' . BKCAL_BKCAL_WIDGET_UNIQUE_ID . '/php_assets/admin_header.php' ?>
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
        <?php echo __('Turn your own site elements into SMART booking buttons', 'booking-calendar') ?>
        <small>
          <?php echo __('Super simple HTML will enable you to use your own buttons and release the full power of bkcal Scheduling.', 'booking-calendar') ?>
        </small>
      </h3>
    </div>
    <div class="bkcal__page__inner__section">
      <div class="bkcal__custom__inner__section-banner">
        <div class="bkcal__page__inner__section-banner-img">
          <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/dark(1).jpg" alt="phone mockup"/>
        </div>
        <section class="bkcal__custom__inner__section-wrapper">
          <h3>
            <?php echo __('Scheduling Button', 'booking-calendar') ?>
            <small>
              <?php echo __('Turn any element on your site into a scheduling button', 'booking-calendar') ?>
            </small>
          </h3>
        </section>
        <section class="bkcal__custom__inner__section-wrapper">
          <h4>
            <?php echo __('You can design your own button and place it anywhere you want on your site. Once a visitor clicks on it, your scheduling page on bkcal will open.', 'booking-calendar') ?>
          </h4>
        </section class="bkcal__custom__inner__section-wrapper">
        <!--
        <section>
            <a href="javascript:void(0)" onclick="bkcal_get_sample_html(this)">Show sample HTML</a>
        </section>
        -->
        <section class="bkcal__custom__inner__section-wrapper">
          <div class="bkcal__page__inner__section-code">
            <pre>
              <code class="language-markup">
                &lt;button class="livesite-schedule"&gt;
                <?php echo __('Schedule now', 'booking-calendar') ?>
                &lt;/button&gt;
              </code>
            </pre>
          </div>
        </section>
      </div>
    </div>
    <div class="bkcal__page__inner__section">
      <div class="bkcal__custom__inner__section-banner">
        <div class="bkcal__page__inner__section-banner-img">
          <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/dark.jpg" alt="phone mockup"/>
        </div>
        <section class="bkcal__custom__inner__section-wrapper">
          <h3>
            <?php echo __('Send Parameters', 'booking-calendar') ?>
            <small>
              <?php echo __('Ease the scheduling process by adding parameters', 'booking-calendar') ?>
            </small>
          </h3>
        </section>
        <section class="bkcal__custom__inner__section-wrapper">
          <h4>
            <?php echo __('Instead of making your clients manually fill the meeting details (i.e. choosing the service, time, price etc), you can simply send those as parameters when the user initiates the scheduling process.', 'booking-calendar') ?>
          </h4>
        </section>
        <!--
        <section class="bkcal__custom__inner__section-wrapper">
            <a href="javascript:void(0)" onclick="bkcal_get_sample_html(this)">Show sample HTML</a>
        </section>
        -->
        <section class="bkcal__custom__inner__section-wrapper">
          <div class="bkcal__page__inner__section-code">
            <pre>
              <code class="language-markup">
                &lt;!-- <?php echo __('You can pass the parameters as one options string by using the data-options attribute', 'booking-calendar') ?> --&gt;<br>
                &lt;button class="livesite-schedule" data-options="date:01012020"&gt;
                <?php echo __('Schedule now', 'booking-calendar') ?>
                &lt;/button&gt;
              </code>
            </pre>
          </div>
        </section>
      </div>
    </div>
    <div class="bkcal__page__inner__section">
      <h3>
        <?php echo __('Using bkcal’s LiveSite SDK', 'booking-calendar') ?>
        <small>
          <?php echo __('Bkcal LiveSite SDK offers a wealth of engagement tools to drive more business and deliver amazing customer service through your website. Please review the', 'booking-calendar') ?>
          <a href="https://example.invalid/docs/website-embedded-actions" target="_blank" onclick="BkcalMixpman.track('wp_sched_read_more_faq')">
            <?php echo __('full documentation', 'booking-calendar') ?>
          </a>&nbsp;
          <?php echo __('for more details', 'booking-calendar') ?>
        </small>
      </h3>
      <div class="bkcal__page__inner__section-code">
        <header>HTML</header>
        <pre>
          <code class="language-markup">
            &lt;!-- <?php echo __('You can pass the parameters as one options string by using the data-options attribute', 'booking-calendar') ?> --&gt;
            &lt;button class="livesite-contact" data-options="title:<?php echo __('Registration to your English Class', 'booking-calendar') ?>"&gt;<?php echo __('Register to English Class', 'booking-calendar') ?>&lt;/button&gt;
          </code>
        </pre>
      </div>
      <div class="bkcal__page__inner__section-code">
        <header>JavaScript</header>
        <pre>
          <code class="language-js">LiveSite.schedule({email: email, first_name: first_name, last_name: last_name});</code>
        </pre>
      </div>
      <h4 style="margin-top:30px;margin-bottom:20px;font-weight:600">
        <?php echo __('Parameters list', 'booking-calendar') ?>
        <small>
          <?php echo __('Below you will find the parameters that you can pass with every scheduling action. Using those parameters will help you provide a quick and smooth scheduling experience', 'booking-calendar') ?>
        </small>
      </h4>
      <div>
        <table class="bkcal__page__inner-table">
          <thead>
          <tr>
            <td><?php echo __('Option', 'booking-calendar') ?></td>
            <td><?php echo __('Description', 'booking-calendar') ?></td>
          </tr>
          </thead>
          <tbody>
          <tr>
            <td>date</td>
            <td>
              <?php echo __('Preselect date to show the scheduling on (MMDDYY or MMDDYYYY)', 'booking-calendar') ?>
            </td>
          </tr>
          <tr>
            <td>service</td>
            <td><?php echo __('Preselect a service by it\'s uid', 'booking-calendar') ?></td>
          </tr>
          <tr>
            <td>service_name</td>
            <td>
              <?php echo __('Show only services matching the name (only if service not provided)', 'booking-calendar') ?>
            </td>
          </tr>
          <tr>
            <td>staff</td>
            <td><?php echo __('Preselect staff by it\'s uid', 'booking-calendar') ?>'</td>
          </tr>
          <tr>
            <td>order</td>
            <td>
              <?php echo __('services_first (default) to show the service selection step before a staff is selected or staff_first to show the staff selection step first and then show the services selection according to the selected staff member', 'booking-calendar') ?>
            </td>
          </tr>
          <tr>
            <td>email</td>
            <td>
              <?php echo __('Pre-fill email for the appointment', 'booking-calendar') ?>
            </td>
          </tr>
          <tr>
            <td>first_name</td>
            <td>
              <?php echo __('Pre-fill first_name for the appointment', 'booking-calendar') ?>
            </td>
          </tr>
          <tr>
            <td>last_name</td>
            <td>
              <?php echo __('Pre-fill last_name for the appointment', 'booking-calendar') ?>
            </td>
          </tr>
          <tr>
            <td>phone</td>
            <td><?php echo __('Pre-fill phone for the appointment', 'booking-calendar') ?></td>
          </tr>
          <tr>
            <td>agenda</td>
            <td><?php echo __('Pre-fill agenda for the appointment', 'booking-calendar') ?></td>
          </tr>
          <tr>
            <td>source</td>
            <td>
              <?php echo __('Action source, will be displayed in the engagement', 'booking-calendar') ?>
            </td>
          </tr>
          </tbody>
        </table>
      </div>
    </div>
    <?php require_once WP_PLUGIN_DIR.'/'.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/php_assets/admin_footer.php'; ?>
  </div>
</div>


