<?php
wp_enqueue_script('bkcal-colorpicker', BKCAL_BKCAL_ASSETS_PATH.'/assets/extra/colorpicker/js/colorpicker.js');
wp_enqueue_script('bkcal-add-to-site-script', BKCAL_BKCAL_ASSETS_PATH.'assets/js/add_to_site_v.js');
wp_enqueue_script('jquery-ui-tooltip');

wp_enqueue_style('bkcal-add-to-site-style', BKCAL_BKCAL_ASSETS_PATH.'assets/style/add_to_site_v.css');
wp_enqueue_style('bkcal-colorpicker', BKCAL_BKCAL_ASSETS_PATH.'/assets/extra/colorpicker/css/colorpicker.css');
wp_enqueue_style('jquery-ui-tooltip');

$bkcal_bkcal_widget = (array)get_option(BKCAL_BKCAL_WIDGET_KEY);

$bkcal_bkcal_widget_config = create_default_settings_data($bkcal_bkcal_widget);
foreach ($bkcal_bkcal_widget_config as $key => $val) {
    $bkcal_bkcal_widget[$key] = $val;
}

echo '<style>:root { --bkcal-schedule-button-button-color: ' . $bkcal_bkcal_widget['btn_color'] . ';
        --bkcal-schedule-button-text-color: ' . $bkcal_bkcal_widget['txt_color'] . ';
        --bkcal-schedule-button-hover-color: ' . $bkcal_bkcal_widget['hover_color'] . '}</style>';

$needs_reconnect = bkcal_bkcal_check_need_to_reconnect($bkcal_bkcal_widget);

add_filter('show_admin_bar', '__return_false');

if (BKCAL_BKCAL_ANOTHER_PLUGIN) {
    $bkcal_bkcal_widget['show_on_site'] = 0;
    $bkcal_bkcal_widget['contact_page_active'] = 0;
    $bkcal_bkcal_widget['calendar_page_active'] = 0;
}

$av_plugin_list = wp_cache_get('BKCAL_BKCAL_ANOTHER_PLUGIN_LIST');
?>
<div class="bkcal-wrap" dir="ltr">
    <?php require_once WP_PLUGIN_DIR . "/" . BKCAL_BKCAL_WIDGET_UNIQUE_ID . '/php_assets/admin_header.php' ?>
    <!--
    <?php if ($bkcal_bkcal_widget['uid']) { ?>
        <div class="bkcal-wrap-left-banner">
            <img onclick="bkcal_show_av_plans(event,'wp_sched_upgrade_banner_clicked')" src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/upgrade_banner.png"/>
        </div>
    <?php } ?>
    -->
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
                    As you already use <b><?php echo $plugin_str ?></b> by bkcal, you can edit the scheduling widget there.
                    Alternatively you can deactivate all other bkcal plugins installed on your site and configure your scheduling
                    widget using this plugin. Set up widget using
                    <a href="<?php echo get_admin_url('', '', 'admin') . 'admin.php?page=' . urlencode($bkcal_plugin_data['url']) ?>">
                        <?php echo $plugin_str ?>
                    </a>
                    or
                    <a href="javascript:void(0)" onclick="jQuery.ajax({'url':`${window.$_ajaxurl}?action=bkcal_deactivate_others&rescan=1`,'method':'GET','success':(resp)=>{try{if(resp=='success'){window.location.reload()}else{BkcalUI.hidePopup()}}catch(err){console.log(err)}}})">
                        deactivate all other bkcal plugins
                    </a>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="bkcal__page__inner__section <?php echo $bkcal_bkcal_widget['show_on_site'] && (($bkcal_bkcal_widget['uid'] || !$bkcal_bkcal_widget['bkcal_design'])) ? 'no-margin' : '' ?>">
                <h3>
                    <?php echo $bkcal_bkcal_widget['migrated'] ? __('Show widget on site', 'booking-calendar') : __('Show on site', 'booking-calendar') ?>
                    <div class="bkcal__toggle__checkbox-container" style="float: right">
                        <input type="checkbox"
                            <?php echo BKCAL_BKCAL_ANOTHER_PLUGIN ? 'disabled' : '' ?>
                            name="show_on_site" id="show_on_site" class="bkcal__toggle__checkbox"
                            <?php echo $bkcal_bkcal_widget['show_on_site'] ? 'checked' : '' ?>
                            value="<?php echo $bkcal_bkcal_widget['show_on_site'] ?>"
                            onchange="bkcal_widget_show_toggle(this,this.checked)">
                        <label class="input__toggle" for="show_on_site"><span></span></label>
                    </div>
                    <?php if ($bkcal_bkcal_widget['uid'] && !$needs_reconnect) { ?>
                        <small class="bkcal__toggle__checkbox-show-text<?php echo($bkcal_bkcal_widget['show_on_site'] ? '' : ' hidden') ?>">
                            <?php echo __('Hooray! Your clients can book with you right from your site', 'booking-calendar') ?>
                        </small>
                    <?php } else { ?>
                        <small class="bkcal__toggle__checkbox-show-text<?php echo($bkcal_bkcal_widget['show_on_site'] ? '' : ' hidden') ?>">
                            <?php echo __('The widget will be added to your site once you connect to bkcal', 'booking-calendar') ?>
                            <p><button class="bkcal__btn__blue start-signup-add clickme">
                                <?php echo __('Connect to bkcal', 'booking-calendar') ?>
                            </button></p>
                        </small>
                    <?php } ?>
                    <small class="bkcal__toggle__checkbox-hide-text<?php echo(!$bkcal_bkcal_widget['show_on_site'] ? '' : ' hidden') ?>">
                        <?php if (BKCAL_BKCAL_ANOTHER_PLUGIN) { ?>
                            <?php echo __('The scheduling widget is already shown on your site by another bkcal plugin you use. Hence, we disabled the option to turn this switch on.', 'booking-calendar') ?>
                        <?php } else { ?>
                            <?php echo __('Turn the switch on to add bkcal`s scheduling widget to your site!', 'booking-calendar') ?>
                            <?php if (!$bkcal_bkcal_widget['uid'] || $needs_reconnect) { ?>
                                <p><button class="bkcal__btn__blue start-signup-add clickme">
                                    <?php echo __('Connect to bkcal', 'booking-calendar') ?>
                                </button></p>
                            <?php } ?>
                        <?php } ?>
                    </small>
                </h3>
            </div>
            <?php if ($bkcal_bkcal_widget['uid'] || !$bkcal_bkcal_widget['bkcal_design']) { ?>
                <div class="bkcal__page__inner__section <?php echo !$bkcal_bkcal_widget['show_on_site'] ? 'hidden' : '' ?>">
                    <form class="bkcal__page__inner__section-banner <?php echo !$bkcal_bkcal_widget['bkcal_design'] ? 'content-stretched' : '' ?>">
                        <div class="bkcal__page__inner__section-banner-img <?php echo $bkcal_bkcal_widget['bkcal_design'] ? 'hidden' : '' ?>">
                            <header>
                                <?php echo __('Mobile preview', 'booking-calendar') ?>
                                <div><?php echo __('(also supported on desktop)', 'booking-calendar') ?></div>
                            </header>
                            <div class="bkcal__widget__preview__container">
                                <div class="bkcal__widget__preview__container-inner <?php echo !$bkcal_bkcal_widget['widget_show'] ? 'no-background' : '' ?>">
                                    <div class="bkcal__widget__preview__container-inner-powered <?php echo !$bkcal_bkcal_widget['widget_show'] ? 'hidden_from_view' : '' ?>">
                                        <!--Powered by bkcal-->
                                    </div>
                                    <div class="bkcal__widget__preview__container-inner-header flex vcentered <?php echo !$bkcal_bkcal_widget['widget_show'] ? 'hidden_from_view' : '' ?>">
                                        <?php if (!empty($bkcal_bkcal_widget['widget_img'])) {
                                            echo wp_get_attachment_image($bkcal_bkcal_widget['widget_img']);
                                        } ?>
                                        <span>
                                            <?php echo !empty($bkcal_bkcal_widget['widget_title']) ? stripslashes($bkcal_bkcal_widget['widget_title']) : __('Let\'s talk!', 'booking-calendar') ?>
                                        </span>
                                    </div>
                                    <div class="bkcal__widget__preview__container-inner-text <?php echo !$bkcal_bkcal_widget['widget_show'] ? 'hidden_from_view' : '' ?>">
                                        <?php echo !empty($bkcal_bkcal_widget['widget_text']) ? stripslashes($bkcal_bkcal_widget['widget_text']) : __('Thanks for stopping by! We’re here to help…', 'booking-calendar') ?>
                                    </div>
                                    <div class="bkcal__widget__preview__container-inner-button">
                                        <button onclick="event.preventDefault();event.stopPropagation();" class="bkcal_schedule_button<?php echo !$bkcal_bkcal_widget['widget_show'] ? ' big' : '' ?>">
                                            <?php echo !empty($bkcal_bkcal_widget['btn_text']) ? stripslashes($bkcal_bkcal_widget['btn_text']) : __('Schedule Now', 'booking-calendar') ?>
                                        </button>
                                        <!--<span class="bkcal_burger_btn"><span></span></span>-->
                                    </div>
                                </div>
                                <iframe id="preview_iframe" src="//<?php echo $_SERVER['SERVER_NAME'] ?>?WPSCHD_DISABLE_BUTTON=1" width="153" height="335"></iframe>
                                <script type="text/javascript">
                                    document.querySelector('#preview_iframe').addEventListener('load', function () {
                                        this.contentWindow.document.head.insertAdjacentHTML('afterbegin', '<style>html{zoom:0.4}#wpadminbar{display:none!important}</style>');
                                    })
                                </script>
                                <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/assets/phone-mockup-2.svg" alt="phone mockup"/>
                            </div>
                        </div>
                        <?php if ($bkcal_bkcal_widget['uid']) { ?>
                            <section>
                                <h3 class="no-margin">
                                    <?php echo __('Take design from', 'booking-calendar') ?>&nbsp;
                                    <i class="bkcal_info" title="<?php echo __('You can either set the widget design here, or on bkcal website if you wish to utilize more advanced features', 'booking-calendar') ?>">i</i>
                                </h3>
                                <div class="bkcal__input__select txt_input">
                                    <select name="design" onchange="bkcal_toggle_design_view(this,this.value)">
                                        <option value="0" <?php echo $bkcal_bkcal_widget['bkcal_design'] ? '' : 'selected' ?>>
                                            <?php echo __('Plugin', 'booking-calendar') ?>
                                        </option>
                                        <option value="1" <?php echo $bkcal_bkcal_widget['bkcal_design'] ? 'selected' : '' ?>>
                                            bkcal
                                        </option>
                                    </select>
                                    <div class="bkcal__input__select-selected">
                                        <?php echo __('Plugin', 'booking-calendar') ?>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" onclick="bkcal_show_edit_livesite(event)">
                                    <?php echo __('Edit on bkcal', 'booking-calendar') ?>
                                </a>
                            </section>
                        <?php } ?>
                        <section <?php echo $bkcal_bkcal_widget['bkcal_design'] ? 'class="hidden"' : '' ?>>
                            <h3 <?php echo !($bkcal_bkcal_widget['migrated'] && $bkcal_bkcal_widget['uid']) ? 'class="no-margin"' : '' ?>>
                                <?php echo __('Design', 'booking-calendar') ?>
                            </h3>
                        </section>
                        <section <?php echo $bkcal_bkcal_widget['bkcal_design'] ? 'class="hidden"' : '' ?>>
                            <h4><?php echo __('Button text', 'booking-calendar') ?></h4>
                            <input type="text" placeholder="<?php echo __('Schedule Now', 'booking-calendar') ?>" style="width: 100%;" class="txt_input" name="btn_text" oninput="bkcal_design_change(this)" value="<?php echo stripslashes($bkcal_bkcal_widget['btn_text']) ?>">
                        </section>
                        <section class="divided flex flex-wrap hspaced <?php echo $bkcal_bkcal_widget['bkcal_design'] ? 'hidden' : '' ?>">
                            <div>
                                <h4><?php echo __('Button color', 'booking-calendar') ?></h4>
                                <span class="color_input" style="--selected-color: <?php echo $bkcal_bkcal_widget['btn_color'] ?>" selected-color="<?php echo $bkcal_bkcal_widget['btn_color'] ?>" style="width: 100%;">
                                    <input type="text" placeholder="#01DCF7" class="txt_input" name="btn_color" readonly value="<?php echo $bkcal_bkcal_widget['btn_color'] ?>">
                                </span>
                            </div>
                            <div>
                                <h4><?php echo __('Text color', 'booking-calendar') ?></h4>
                                <span class="color_input" style="--selected-color: <?php echo $bkcal_bkcal_widget['txt_color'] ?>" selected-color="<?php echo $bkcal_bkcal_widget['txt_color'] ?>" style="width: 100%;">
                                    <input type="text" placeholder="#FFFFFF" class="txt_input" name="txt_color" readonly value="<?php echo $bkcal_bkcal_widget['txt_color'] ?>">
                                </span>
                            </div>
                            <div>
                                <h4><?php echo __('Hover color', 'booking-calendar') ?></h4>
                                <span class="color_input" style="--selected-color: <?php echo $bkcal_bkcal_widget['hover_color'] ?>" selected-color="<?php echo $bkcal_bkcal_widget['hover_color'] ?>" style="width: 100%;">
                                    <input type="text" placeholder="#01DCF7" class="txt_input" name="hover_color" readonly value="<?php echo $bkcal_bkcal_widget['hover_color'] ?>">
                                </span>
                            </div>
                        </section>
                        <section <?php echo $bkcal_bkcal_widget['bkcal_design'] ? 'class="hidden"' : '' ?>>
                            <h3>
                                <?php echo __('Pop up after 5 seconds', 'booking-calendar') ?>
                                <div class="bkcal__toggle__checkbox-container" style="float: right">
                                    <input type="checkbox" id="widget_show" class="bkcal__toggle__checkbox" name="widget_show" onchange="bkcal_widget_popup_toggle(this.checked)" <?php echo $bkcal_bkcal_widget['widget_show'] ? 'checked' : '' ?>>
                                    <label class="input__toggle" for="widget_show"><span></span></label>
                                </div>
                            </h3>
                        </section>
                        <section class="bkcal_section_toggle-view <?php echo !$bkcal_bkcal_widget['widget_show'] || $bkcal_bkcal_widget['bkcal_design'] ? 'hidden_from_view' : '' ?>">
                            <h4><?php echo __('Widget title', 'booking-calendar') ?></h4>
                            <input type="text" placeholder="<?php echo __('Let\'s Talk!', 'booking-calendar') ?>" style="width: 100%;" oninput="bkcal_design_change(this)" class="txt_input" name="widget_title" value="<?php echo stripslashes($bkcal_bkcal_widget['widget_title']) ?>">
                        </section>
                        <section class="bkcal_section_toggle-view <?php echo !$bkcal_bkcal_widget['widget_show'] || $bkcal_bkcal_widget['bkcal_design'] ? 'hidden_from_view' : '' ?>">
                            <h4><?php echo __('Widget text', 'booking-calendar') ?></h4>
                            <input type="text" placeholder="<?php echo __('Thanks for stopping by! We’re here to help…', 'booking-calendar') ?>" style="width: 100%;" oninput="bkcal_design_change(this)" class="txt_input" name="widget_text" value="<?php echo stripslashes($bkcal_bkcal_widget['widget_text']) ?>">
                        </section>
                        <section class="bkcal_section_toggle-view bkcal_image_attach_container <?php echo !$bkcal_bkcal_widget['widget_show'] || $bkcal_bkcal_widget['bkcal_design'] ? 'hidden_from_view' : '' ?>">
                            <h4><?php echo __('Widget image (Optional)', 'booking-calendar') ?></h4>
                            <input type="file" name="widget_img" accept="image/*" onchange="bkcal_onFileInputChange(this)">
                            <input type="text" placeholder="Upload image" style="width: 100%;" class="file_input" readonly onclick="this.previousElementSibling.click()">
                            <a href="javascript:void(0)" onclick="bkcal_clear_fileinput(event,this)">
                                <?php echo __('Clear', 'booking-calendar') ?>
                            </a>
                            <div class="bkcal_selected_image_wrapper">
                                <?php if (!empty($bkcal_bkcal_widget['widget_img'])) { ?>
                                    <?php echo wp_get_attachment_image($bkcal_bkcal_widget['widget_img']); ?>
                                    <span class="delete_button bkcal__btn__close" onclick="bkcal_del_attachment(this)">
                                        <input type="checkbox" class="onchange_hidden" id="widget_img_clear" name="widget_img_clear" onchange="this.value=this.checked?1:0">
                                        <label for="widget_img_clear" class="onchange_hidden"></label>
                                    </span>
                                <?php } ?>
                            </div>
                        </section>
                        <section <?php echo $bkcal_bkcal_widget['bkcal_design'] ? 'class="hidden"' : '' ?>>
                            <button class="bkcal__btn__blue" onclick="event.preventDefault();event.stopPropagation();bkcal_save_design(this,this.closest('form'));">
                                <?php echo __('Save', 'booking-calendar') ?>
                            </button>
                        </section>
                        <section <?php echo $bkcal_bkcal_widget['bkcal_design'] ? 'class="hidden"' : '' ?>>
                            <h4>
                                <?php echo __('Not satisfied with the result?', 'booking-calendar') ?>
                                &nbsp;&nbsp;
                                <a href="javascript:void(0)" onclick="bkcal_reset_design(this)">
                                    <?php echo __('Reset to default', 'booking-calendar') ?>
                                </a>
                            </h4>
                        </section>
                    </form>
                </div>
            <?php } ?>
            <?php if ($bkcal_bkcal_widget['uid'] || $needs_reconnect) { ?>
                <div class="bkcal__page__inner__section no-hide">
                    <h3>
                        <?php echo __('Contact Form', 'booking-calendar') ?>
                        <div style="float:right;text-align:right">
                            <div class="bkcal__toggle__checkbox-container">
                                <input type="checkbox" name="contact_page_active"
                                    id="contact_page_active" <?php echo BKCAL_BKCAL_ANOTHER_PLUGIN ? 'disabled' : '' ?>
                                    class="bkcal__toggle__checkbox" <?php echo $bkcal_bkcal_widget['contact_page_active'] ? 'checked' : '' ?>
                                    value="<?php echo $bkcal_bkcal_widget['contact_page_active'] ?>"
                                    onchange="bkcal_switch_contact_page(event,this)">
                                <label class="input__toggle" for="contact_page_active"><span></span></label>
                            </div>
                            <div class="<?php echo $bkcal_bkcal_widget['contact_page_active'] ? '' : 'hidden' ?>">
                                <a href="<?php echo bkcal_bkcal_get_contact_url($bkcal_bkcal_widget);?>" target="_blank">
                                    <?php echo __('Preview', 'booking-calendar') ?>
                                </a>
                            </div>
                        </div>
                        <?php if (!BKCAL_BKCAL_ANOTHER_PLUGIN) { ?>
                            <small class="bkcal__toggle__checkbox-hide-text<?php echo(!$bkcal_bkcal_widget['contact_page_active'] ? '' : ' hidden') ?>">
                                <?php echo __('Turn switch on to add your bkcal contact form on your website', 'booking-calendar') ?>
                            </small>
                            <small class="bkcal__toggle__checkbox-hide-text<?php echo($bkcal_bkcal_widget['contact_page_active'] ? '' : ' hidden') ?>">
                                <?php echo __('Your bkcal contact form is active on your site.', 'booking-calendar') ?>
                                <a href="https://app.<?php echo BKCAL_BKCAL_SERVER_BASE ?>/app/my-livesite?section=website-widgets" target="_blank">
                                    <?php echo __('Edit form', 'booking-calendar') ?>
                                </a>
                            </small>
                        <?php } else { ?>
                            <small class="bkcal__toggle__checkbox-hide-text">
                                <?php echo __('The scheduling widget is already presented on your site. We block the option to turn contact page on here as well.', 'booking-calendar') ?>
                            </small>
                        <?php } ?>
                    </h3>
                </div>
                <div class="bkcal__page__inner__section no-hide">
                    <h3>
                        <?php echo __('Scheduling Page', 'booking-calendar') ?>
                        <div style="float:right;text-align:right">
                            <div class="bkcal__toggle__checkbox-container">
                                <input type="checkbox" name="calendar_page_active"
                                    id="calendar_page_active" <?php echo BKCAL_BKCAL_ANOTHER_PLUGIN ? 'disabled' : '' ?>
                                    class="bkcal__toggle__checkbox" <?php echo $bkcal_bkcal_widget['calendar_page_active'] ? 'checked' : '' ?>
                                    value="<?php echo $bkcal_bkcal_widget['calendar_page_active'] ?>"
                                    onchange="bkcal_switch_calendar_page(event,this)">
                                <label class="input__toggle" for="calendar_page_active"><span></span></label>
                            </div>
                            <div class="<?php echo $bkcal_bkcal_widget['calendar_page_active'] ? '' : 'hidden' ?>">
                                <a href="<?php echo bkcal_bkcal_get_schedule_url($bkcal_bkcal_widget);?>" target="_blank">
                                    <?php echo __('Preview', 'booking-calendar') ?>
                                </a>
                            </div>
                        </div>
                        <?php if (!BKCAL_BKCAL_ANOTHER_PLUGIN) { ?>
                            <small class="bkcal__toggle__checkbox-hide-text<?php echo(!$bkcal_bkcal_widget['calendar_page_active'] ? '' : ' hidden') ?>">
                                <?php echo __('Turn switch on to add a scheduling page to your website', 'booking-calendar') ?>
                            </small>
                            <small class="bkcal__toggle__checkbox-hide-text<?php echo($bkcal_bkcal_widget['calendar_page_active'] ? '' : ' hidden') ?>">
                                <?php echo __('Your scheduling page is active on your site', 'booking-calendar') ?>
                            </small>
                        <?php } else { ?>
                            <small class="bkcal__toggle__checkbox-hide-text">
                                <?php echo __('The scheduling widget is already presented on your site. We block the option to turn scheduling page on here as well.', 'booking-calendar') ?>
                            </small>
                        <?php } ?>
                    </h3>
                </div>
            <?php } ?>
            <?php if (($bkcal_bkcal_widget['uid'] || $needs_reconnect) && !BKCAL_BKCAL_ANOTHER_PLUGIN) { ?>
                <div class="bkcal__page__inner__section no-hide">
                    <h3>
                        <?php echo __('More options', 'booking-calendar') ?>
                        <small>
                            <?php echo __('Enable clients to book meetings with you right from your Facebook / Google page', 'booking-calendar') ?>
                        </small>
                    </h3>
                    <div class="bkcal__page__inner__section-no-padding flex flex-wrap hspaced">
                        <div class="bkcal__page__add-to-site__more-options">
                            <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/assets/white-copy.png"/>
                            <div>
                                <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/assets/google-2015-logo.png"/>
                                <article>
                                    <?php echo __('Add a book button to your Google page', 'booking-calendar') ?>
                                </article>
                                <a href="javascript:void(0)" onclick="BkcalUI.openSyncGoogleWin()">
                                    <?php echo __('Add Google Reserve', 'booking-calendar') ?>
                                </a>
                            </div>
                        </div>
                        <div class="bkcal__page__add-to-site__more-options">
                            <img src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/assets/white.png"/>
                            <div>
                                <img style="margin-bottom:5px" src="<?php echo BKCAL_BKCAL_ASSETS_PATH ?>/images/assets/facebook-logo-2019.png"/>
                                <article>
                                    <?php echo __('Add a book button to your Facebook page', 'booking-calendar') ?>
                                </article>
                                <a href="javascript:void(0)" onclick="BkcalUI.openSyncFacebookWin()">
                                    <?php echo __('Add on Facebook', 'booking-calendar') ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
        <?php require_once WP_PLUGIN_DIR.'/'.BKCAL_BKCAL_WIDGET_UNIQUE_ID.'/php_assets/admin_footer.php'; ?>
    </div>
</div>
