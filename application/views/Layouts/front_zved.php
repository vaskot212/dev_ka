<!DOCTYPE HTML>
<html class="no-js" lang="<?php echo (!empty($tpl['select_language']['short_lang'])) ? $tpl['select_language']['short_lang'] : 'en'; ?>">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <?php require INSTALL_PATH . 'application/views/GzFront/component/meta.php'; ?>
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0">
        <meta name="format-detection" content="telephone=no">
        <link rel="icon" sizes="32x32" type="image/x-icon" href="<?php echo INSTALL_URL . UPLOAD_PATH . 'image/'; ?>favicon-32x32.png">
        <link rel="icon" sizes="32x32" type="image/x-icon" href="<?php echo INSTALL_URL . UPLOAD_PATH . 'image/'; ?>favicon-16x16.png">
        <?php require INSTALL_PATH . 'application/views/GzFront/component/head.php'; ?>
        <?php
        foreach ($this->controller->js as $js) {
            echo '<script type="text/javascript" src="' . (isset($js['remote']) && $js['remote'] ? NULL : INSTALL_URL) . $js['path'] . $js['file'] . '"></script>';
        }
        ?>
    </head>
    <body>
        <div id="container-url-id" style="display: none;"><?php echo INSTALL_URL; ?></div>
        <div class="body-wrapper off-canvas-menu-wrap">
            <div class="body-innerwrapper body_innerwrapper_overflow">
                <?php
                require $content_tpl;
                ?>
            </div>
        </div>
        <?php
        require INSTALL_PATH . 'application/views/GzFront/component/footer.php';
        ?>
        <?php
        if (!(isset($_COOKIE['acceptCookies']) || ACCEPT_COOKIES == 1)) {
            ?>
            <div class="cc_content">
                <div class="cc_wrapper">
                    <div class="cc_background"></div>
                    <div class="cc_dialog py-3">
                        <form id="acceptCookiesFrmId" action="" method="post">
                            <div class="row">
                                <input type="hidden" name="acceptCookies" id="acceptCookiesId" value="0" />
                                <div class="col-12 col-md-12 col-lg-12">
                                    <div class="cc_title">
                                        <?php echo __('website_uses_cookies'); ?>
                                    </div>
                                    <div class="cc_text mb-2">
                                        <?php echo __('website_txt_cookies'); ?>
                                    </div>
                                    <div class="cc_checkboxes mb-2 mb-md-0" style="display: none;">
                                        <input type="checkbox" id="necessary" value="necessary" name="necessary" disabled="" checked="checked">
                                        <label for="necessary" class="mb-0 ml-3"> <?php echo __('necessary_cookies'); ?></label><br>
                                        <input type="checkbox" id="analytics" value="analytics" name="analytics" checked="checked">
                                        <label for="analytics" class="mb-0 ml-3"> <?php echo __('analytics'); ?></label><br>
                                        <input type="checkbox" id="marketing" value="marketing" name="marketing" checked="checked">
                                        <label for="marketing" class="mb-0 ml-3"> <?php echo __('marketing'); ?></label><br>
                                    </div>
                                </div>
                                <div class="col-12 col-md-12 col-lg-12 d-flex">
                                    <a data-bs-toggle="modal" id="showSettings" href="#" class="wcc-btn wcc-btn-customize" data-btn-txt="<?php echo __('hide_settings'); ?>"><?php echo __('show_settings'); ?></a>
                                    <button id="rejectCookies" class="wcc-btn wcc-btn-customize" data-btn-txt="<?php echo __('hide_settings'); ?>"><?php echo __('reject_all'); ?></button>
                                    <button onclick="consentGrantedAdStorage" id="setCookies" class="wcc-btn wcc-btn-customize wcc-btn-accept" data-btn-txt="<?php echo __('accept_selection'); ?>"><?php echo __('accept_all'); ?></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="wcc-modal-id" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"><?php echo __('customize_consent_preferences'); ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="wcc-preference-content-wrapper" data-tag="detail-description" style="color:#212121"> 
                                <p><?php echo __('cookies_help_1'); ?></p>
                                <p><?php echo __('cookies_help_2'); ?> </p>
                                <p style="display: none;"><?php echo __('cookies_help_3'); ?></p>
                                <p style="display: none;"><?php echo __('cookies_help_4'); ?></p> 
                                <button class="wcc-show-desc-btn" data-tag="hide-desc-button" aria-label="Show less"><?php echo __('show_more'); ?></button>
                            </div>
                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                <div class="accordion-item">
                                    <h2 class="wcc-accordion-header">
                                        <button class="accordion-button wcc-accordion-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                            <?php echo __('necessary'); ?>
                                        </button>
                                        <span class="wcc-always-active"><?php echo __('always_active'); ?></span>
                                    </h2>
                                    <div class="wcc-accordion-header-des" data-tag="detail-category-description" style="color:#212121">
                                        <p><?php echo __('necessary_1'); ?></p>
                                    </div>
                                    <div id="flush-collapseOne" class="accordion-collapse collapse " data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="wcc-audit-table">
                                                <ul class="wcc-cookie-des-table">
                                                    <li>
                                                        <div><?php echo __('cookie'); ?></div>
                                                        <div><?php echo __('GzCarRentalBookinScript'); ?></div>
                                                    </li>
                                                    <li>
                                                        <div><?php echo __('duration'); ?></div>
                                                        <div>1 <?php echo __('hour'); ?></div>
                                                    </li>
                                                    <li>
                                                        <div><?php echo __('cookie_description'); ?></div>
                                                        <div>
                                                            <p><?php echo __('cookie_description_1'); ?></p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="wcc-accordion-header">
                                        <button class="accordion-button wcc-accordion-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse5" aria-expanded="false" aria-controls="flush-collapseThree">
                                            <?php echo __('functional'); ?>
                                        </button>
                                    </h2>
                                    <div class="wcc-accordion-header-des" data-tag="detail-category-description" style="color:#212121"> 
                                        <p class="wcc-empty-cookies-text"><?php echo __('functional_1'); ?></p>
                                    </div>
                                    <div id="flush-collapse5" class="accordion-collapse collapse " data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="wcc-audit-table" data-tag="audit-table" style="color:#212121;background-color:#f4f4f4;border-color:#ebebeb"><p class="wcc-empty-cookies-text"><?php echo __('functional_2'); ?></p></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="wcc-accordion-header">
                                        <button class="accordion-button wcc-accordion-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                            <?php echo __('analytics'); ?>
                                        </button>
                                        <div class="form-check form-switch" data-tag="detail-category-toggle">
                                            <input type="checkbox" id="wccSwitchanalyticsCheckbox" class="form-check-input" name="analytics" role="switch" id="flexSwitchCheckDefault" aria-label="Enable Analytics" value="1">
                                        </div>
                                    </h2>
                                    <div class="wcc-accordion-header-des" data-tag="detail-category-description" style="color:#212121"> 
                                        <p><?php echo __('analytics_1'); ?></p>
                                    </div>
                                    <div id="flush-collapseTwo" class="accordion-collapse collapse " data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="wcc-audit-table">
                                                <div class="wcc-audit-table" data-tag="audit-table" style="color:#212121;background-color:#f4f4f4;border-color:#ebebeb">
                                                    <ul class="wcc-cookie-des-table">
                                                        <li>
                                                            <div><?php echo __('cookie'); ?></div>
                                                            <div><?php echo __('gcl_au'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('duration'); ?></div>
                                                            <div><?php echo __('duration_1'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('cookie_description'); ?></div>
                                                            <div><?php echo __('google_tag_manager_sets'); ?></div>
                                                        </li>
                                                    </ul>
                                                    <ul class="wcc-cookie-des-table">
                                                        <li>
                                                            <div><?php echo __('cookie'); ?></div>
                                                            <div><?php echo __('ga'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('duration'); ?></div>
                                                            <div><?php echo __('duration_2'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('cookie_description'); ?></div>
                                                            <div><?php echo __('google_analytics_sets'); ?></div>
                                                        </li>
                                                    </ul>
                                                    <ul class="wcc-cookie-des-table">
                                                        <li>
                                                            <div><?php echo __('cookie'); ?></div>
                                                            <div><?php echo __('gid'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('duration'); ?></div>
                                                            <div><?php echo __('duration_3'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('cookie_description'); ?></div>
                                                            <div><?php echo __('google_analytics_sets_1'); ?></div>
                                                        </li>
                                                    </ul>
                                                    <ul class="wcc-cookie-des-table">
                                                        <li>
                                                            <div><?php echo __('cookie'); ?></div>
                                                            <div><?php echo __('gat_UA'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('duration'); ?></div>
                                                            <div><?php echo __('duration_4'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('cookie_description'); ?></div>
                                                            <div><?php echo __('behaviour_tracking'); ?>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <ul class="wcc-cookie-des-table">
                                                        <li>
                                                            <div><?php echo __('cookie'); ?></div>
                                                            <div><?php echo __('ga_'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('duration'); ?></div>
                                                            <div><?php echo __('duration_5'); ?></div>
                                                        </li>
                                                        <li>
                                                            <div><?php echo __('cookie_description'); ?></div>
                                                            <div><?php echo __('google_analytics_sets_2'); ?></div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="wcc-accordion-header">
                                        <button class="accordion-button wcc-accordion-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                            <?php echo __('performance'); ?>
                                        </button>
                                    </h2>
                                    <div class="wcc-accordion-header-des" data-tag="detail-category-description" style="color:#212121"> 
                                        <p class="wcc-empty-cookies-text"><?php echo __('performance_1'); ?></p>
                                    </div>
                                    <div id="flush-collapseThree" class="accordion-collapse collapse " data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="wcc-audit-table" data-tag="audit-table" style="color:#212121;background-color:#f4f4f4;border-color:#ebebeb"><p class="wcc-empty-cookies-text">No cookies to display.</p></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="wcc-accordion-header">
                                        <button class="accordion-button wcc-accordion-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse4" aria-expanded="false" aria-controls="flush-collapseThree">
                                            <?php echo __('others'); ?>
                                        </button>
                                    </h2>
                                    <div class="wcc-accordion-header-des" data-tag="detail-category-description" style="color:#212121"> 
                                        <p class="wcc-empty-cookies-text"><?php echo __('others_1'); ?></p>
                                    </div>
                                    <div id="flush-collapse4" class="accordion-collapse collapse " data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="wcc-audit-table" data-tag="audit-table" style="color:#212121;background-color:#f4f4f4;border-color:#ebebeb"><p class="wcc-empty-cookies-text"><?php echo __('no_cookies'); ?></p></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="wcc-btn wcc-btn-reject" id="rejectAll" aria-label="Reject All" data-tag="detail-reject-button" style="color:#000000;background-color:transparent;border-color:#000000">
                                <?php echo __('reject_all'); ?>
                            </button>
                            <button class="wcc-btn wcc-btn-preferences" id="setPreferences" aria-label="Save My Preferences" data-tag="detail-save-button" style="color:#000000;background-color:transparent;border-color:#000000">
                                <?php echo __('save_my_preferences'); ?> 
                            </button>
                            <button onclick="consentGrantedAdStorage" id="acceptAll" class="wcc-btn wcc-btn-accept" aria-label="Accept All" data-tag="detail-accept-button" style="color:#FFFFFF;background-color:#000000;border-color:#000000"> 
                                <?php echo __('accept_selection'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </body>
    <?php
    $cli_ad_storage_cookie = isset($_COOKIE['cookielawinfo_ad_storage']) ? $_COOKIE['cookielawinfo_ad_storage'] : 'no';
    $cli_ad_user_data_cookie = isset($_COOKIE['cookielawinfo_ad_user_data']) ? $_COOKIE['cookielawinfo_ad_user_data'] : 'no';
    $cli_ad_personalization_cookie = isset($_COOKIE['cookielawinfo_ad_personalization']) ? $_COOKIE['cookielawinfo_ad_personalization'] : 'no';
    $cli_analytics_cookie = isset($_COOKIE['cookielawinfo_analytics_cookie']) ? $_COOKIE['cookielawinfo_analytics_cookie'] : 'no';
    ?>
    <script>
// Define dataLayer and the gtag function.
        window.dataLayer = window.dataLayer || [];
        function gtag() {
            dataLayer.push(arguments);
        }

// Set default consent to 'denied' as a placeholder
// Determine actual values based on your own requirements
        gtag('consent', 'default', {
            'ad_storage': '<?php echo ($cli_ad_storage_cookie == "yes") ? "granted" : "denied"; ?>',
            'ad_user_data': '<?php echo ($cli_ad_user_data_cookie == "yes") ? "granted" : "denied"; ?>',
            'ad_personalization': '<?php echo ($cli_ad_personalization_cookie == "yes") ? "granted" : "denied"; ?>',
            'analytics_storage': '<?php echo ($cli_analytics_cookie == "yes") ? "granted" : "denied"; ?>'
        });
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $tpl['option_arr_values']['google_tag_id']; ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());
        gtag('config', '<?php echo $tpl['option_arr_values']['google_tag_id']; ?>');
    </script>

    <!-- Create one update function for each consent parameter -->
    <script>
        if (document.getElementById('setCookies')) {
            document.getElementById('setCookies').addEventListener('click', function (event) {
                event.preventDefault();
                
                document.getElementById("acceptCookiesId").value = '1';
                
                consentGrantedAdStorage();
            });
        }
        if (document.getElementById('setPreferences')) {
            document.getElementById('setPreferences').addEventListener('click', function (event) {
                event.preventDefault();
                
                document.getElementById("acceptCookiesId").value = '1';
                
                consentGrantedAdStorage();
            });
        }
        if (document.getElementById('rejectAll')) {
            document.getElementById('rejectAll').addEventListener('click', function (event) {
                document.getElementById("acceptCookiesId").value = '1';
                event.preventDefault();
                //consentGrantedAdStorage();
            });
        }

        if (document.getElementById('acceptAll')) {
            document.getElementById('acceptAll').addEventListener('click', function (event) {
                event.preventDefault();
                
                document.getElementById("acceptCookiesId").value = '1';
                
                consentGrantedAdStorage();
            });
        }
        function consentGrantedAdStorage() {
            const wccSwitchanalytics = document.getElementById('wccSwitchanalytics');
            if (wccSwitchanalytics && wccSwitchanalytics.value === '1') {
                gtag('consent', 'update', {
                    'ad_storage': 'granted',
                    'ad_user_data': 'granted',
                    'ad_personalization': 'granted',
                    'analytics_storage': 'granted'
                });
            } else {
                gtag('consent', 'update', {
                    'ad_storage': 'granted',
                    'ad_user_data': 'granted',
                    'ad_personalization': 'granted',
                    'analytics_storage': 'denied'
                });
            }
            var form = document.getElementById('acceptCookiesFrmId');
            form.submit();
        }
    </script>

</html>