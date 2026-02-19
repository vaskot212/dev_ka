<section id="top-bar">
    <div class="container">
        <div class="row">
            <?php
            if (!in_array($_REQUEST['action'], array('extra', 'reservation', 'booking', 'car_checkout'))) {
                ?>
                <div id="top1" class="col-xs-12 col-sm-6 col-md-4">
                    <div class="column mobile-centered">
                        <ul class="contact-info">
                            <li class="contact-phone">
                                <i class="bi bi-telephone"></i>
                                <a href="tel:<?php echo $tpl['option_arr_values']['site_phone']; ?>"><?php echo $tpl['option_arr_values']['site_phone']; ?></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div id="top2" class="col-xs-12 col-sm-6 col-md-8">
                    <div class="column pull-right mobile-centered text-right">
                        <div class="module  langs">
                            <div class="module-content">
                                <div class="mod-languages langs">
                                    <div class="dropdown">
                                        <form id="lang-frm-id" name="lang-frm" class="gz-nav" method="post">
                                            <span class="langboxSpan">
                                                <i class="bi bi-globe"></i>
                                            </span>
                                            <input type="hidden" id="lang-value-id" name="local" value="<?php echo $tpl['select_language']['id']; ?>" />
                                            <a href="#" data-bs-toggle="dropdown" role="button" class="dropdown-toggle">
                                                <?php
                                                if (is_file(INSTALL_PATH . UPLOAD_PATH . 'flag/' . $tpl['select_language']['flag'])) {
                                                    $is_flag = true;
                                                    ?>
                                                    <img src="<?php echo INSTALL_URL . UPLOAD_PATH . 'flag/' . $tpl['select_language']['flag']; ?>" alt="<?php echo $tpl['select_language']['language']; ?>" title="<?php echo $tpl['select_language']['language']; ?>" width="18" height="12" />
                                                    <?php
                                                    echo $tpl['select_language']['language'];
                                                } else {
                                                    $is_flag = false;
                                                    echo $tpl['select_language']['language'];
                                                }
                                                ?>
                                            </a>
                                            <ul class="dropdown-menu">
                                                <?php
                                                $link = $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                                                $url_arr = explode('/', $link);
                                                $count = count($url_arr);
                                                foreach ($tpl['languages'] as $key => $value) {
                                                    if ($count > 1) {
												if($_REQUEST['action'] == 'location'){
                                                            $url = Util::friendlyURL($tpl['arr']['slug_url_'.$value['id']]);

                                                            $link = (!empty($value['short_lang'])) ? INSTALL_URL . '' . $value['short_lang'] . '/' . $url . '.html' : INSTALL_URL . $url . '.html';
                                                        }else{

                                                            $link = (!empty($value['short_lang'])) ? INSTALL_URL . $value['short_lang'] . '/' . $url_arr[$count - 1] : INSTALL_URL . $url_arr[$count - 1];
                                                        }
                                                    } else {
                                                        $link = (!empty($value['short_lang'])) ? INSTALL_URL . $value['short_lang'] . '/' : INSTALL_URL;
                                                    }
                                                    ?>
                                                    <li class="lang">
                                                        <a href="<?php echo $link; ?>" class="dropdown-item" data-id="<?php echo $value['id']; ?>">
                                                            <?php if (is_file(INSTALL_PATH . UPLOAD_PATH . 'flag/' . $value['flag'])) { ?>
                                                                <img src="<?php echo INSTALL_URL . UPLOAD_PATH . 'flag/' . $value['flag']; ?>" alt="<?php echo $value['language']; ?>" title="<?php echo $value['language']; ?>" width="18" height="12" />
                                                                <?php
                                                                echo $value['language'];
                                                            } else {
                                                                echo $value['language'];
                                                            }
                                                            ?>
                                                        </a>
                                                    </li>
                                                <?php } ?>
                                            </ul>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } else {
                ?>
                <div id="top1" class="col-xs-12 col-sm-6 col-md-4">
                    <div class="column mobile-centered">
                        <ul class="contact-info">
                            <li class="contact-phone">
                            </li>
                        </ul>
                    </div>
                </div>
            <div id="top2" class="col-xs-12 col-sm-6 col-md-8">

            </div>
                <?php }
            ?>
        </div>
    </div>
</section>
<header id="header" class="flex">
    <div class="container">
        <div class="row" style="position: relative;">
            <div id="logo" class="col-xs-10 col-sm-3 col-md-3">
                <div class="column">
                    <a class="logo" href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL; ?>">
                        <img class="hidden-xs default-logo" src="<?php echo INSTALL_URL; ?>application/web/upload/logo/smart-carrental-logo_sm.webp" alt="Smart Car Rental logo" title="Smart-carrental.com">
                    </a>
                </div>
            </div>
            <div id="menu" class="col-xs-1 col-sm-9 col-md-9" style="position: static;">
                <?php
                if (!in_array($_REQUEST['action'], array('extra', 'reservation', 'booking', 'car_checkout'))) {
                    ?>
                    <div class="column">
                        <div class="megamenu-wrapper">
                            <a id="offcanvas-toggler" href="#" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                                <i class="bi bi-justify" aria-hidden="true" title="Menu"></i>
                            </a>
                            <ul class="megamenu-parent hidden-sm d-none d-sm-block">
                                <li class="menu-item <?php echo (empty($_REQUEST['action']) || $_REQUEST['action'] == 'index') ? "current-item active" : ""; ?>">
                                    <a href="<?php
                                    echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                                    ;
                                    ?>">
                                        <i class="bi bi-house-door-fill"></i>
                                        <?php echo __('home'); ?>
                                    </a>
                                </li>
                                <li class="menu-item <?php echo ($_REQUEST['action'] == 'about_us') ? "current-item active" : ""; ?>">
                                    <a href="<?php
                                    echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                                    ;
                                    ?>about-us.html">
                                        <i class="bi bi-people-fill"></i>
                                        <?php echo __('about_us'); ?>
                                    </a>
                                </li>
                                <li class="menu-item <?php echo ($_REQUEST['action'] == 'car_fleet') ? "current-item active" : ""; ?>">
                                    <a href="<?php
                                    echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                                    ;
                                    ?>car-fleet.html">
                                        <i class="bi bi-car-front"></i>
                                        <?php echo __('car_fleet'); ?>
                                    </a>
                                </li>
                                <li class="menu-item <?php echo ($_REQUEST['action'] == 'reservation') ? "current-item active" : ""; ?>">
                                    <a href="<?php
                                    echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                                    ;
                                    ?>reservation.html">
                                        <i class="bi bi-hand-thumbs-up-fill"></i>
                                        <?php echo __('book_now'); ?>
                                    </a>
                                </li>
                                <li class="menu-item <?php echo ($_REQUEST['action'] == 'rental_policy') ? "current-item active" : ""; ?>">
                                    <a href="<?php
                                    echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                                    ;
                                    ?>rental-policy.html">
                                        <i class="bi bi-file-earmark"></i>
                                        <?php echo __('rental_policy'); ?>
                                    </a>
                                </li>
                                <li class="menu-item <?php echo ($_REQUEST['action'] == 'faqs') ? "current-item active" : ""; ?>">
                                    <a href="<?php
                                    echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                                    ;
                                    ?>faqs.html">
                                        <i class="bi bi-patch-question-fill"></i>
                                        <?php echo __('faqs'); ?>
                                    </a>
                                </li>
                                <li class="menu-item <?php echo ($_REQUEST['action'] == 'contact_us') ? "current-item active" : ""; ?>">
                                    <a href="<?php
                                    echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                                    ;
                                    ?>contact-us.html">
                                        <i class="bi bi-envelope"></i>
                                        <?php echo __('contact_us'); ?>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</header>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel" style="width: 300px;">
    <div class="offcanvas-header">
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="module">
            <div class="module-content">
                <ul class="nav menu mod-list">
                    <li class="item current active">
                        <a href="<?php
                        echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                        ;
                        ?>">
                            <i class="bi bi-house-door-fill"></i>
                            <?php echo __('home'); ?>
                        </a>
                    </li>
                    <li class="item">
                        <a href="<?php
                        echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                        ;
                        ?>about-us.html">
                            <i class="bi bi-people-fill"></i>
                            <?php echo __('about_us'); ?>
                        </a>
                    </li>
                    <li class="item">
                        <a href="<?php
                        echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                        ;
                        ?>car-fleet.html">
                            <i class="bi bi-car-front"></i>
                            <?php echo __('car_fleet'); ?>
                        </a>
                    </li>
                    <li class="item">
                        <a href="<?php
                        echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                        ;
                        ?>reservation.html">
                            <i class="bi bi-hand-thumbs-up-fill"></i>
                            <?php echo __('book_now'); ?>
                        </a>
                    </li>
                    <li class="item">
                        <a href="<?php
                        echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                        ;
                        ?>rental-policy.html">
                            <i class="bi bi-file-earmark"></i>
                            <?php echo __('rental_policy'); ?>
                        </a>
                    </li>
                    <li class="item">
                        <a href="<?php
                        echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                        ;
                        ?>contact-us.html">
                            <i class="bi bi-envelope"></i>
                            <?php echo __('contact_us'); ?>
                        </a>
                    </li>
                    <li class="item">
                        <a href="<?php
                        echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                        ;
                        ?>privacy-policy.html">
                            <i class="bi bi-file-earmark"></i>
                            <?php echo __('privacy_policy'); ?>
                        </a>
                    </li>
                    <li class="item">
                        <a href="<?php
                        echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                        ;
                        ?>faqs.html">
                            <i class="bi bi-patch-question-fill"></i>
                            <?php echo __('faqs'); ?>
                        </a>
                    </li>
                    <li class="item">
                        <a href="<?php
                        echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                        ;
                        ?>site-map.html">
                            <i class="bi bi-diagram-3-fill"></i>
                            <?php echo __('site_map'); ?>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="module-content mt-4">
                <div class="row">
                    <?php
                    foreach ($tpl['location'] as $key => $value) {
                        if ($value['show_to_menu'] == 1) {
                            ?>
                            <div class="col-12">
                                <?php $url = Util::friendlyURL($value['slug_url_'.$this->controller->tpl['select_language']['id']]); ?>
                                <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' . $url . '.html' : INSTALL_URL . $url . '.html'; ?>" class="btn btn-location btn-lg btn-block col-12">
                                    <i class="bi bi-broadcast-pin"></i>
                                    <?php echo $value['i18n'][$this->controller->tpl['select_language']['id']]['location']; ?>
                                </a>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="module-content mt-2">
                <div class="row">
                    <div class="col-12">
                        <hr>
                    </div>
                </div>
            </div>
            <div class="module-content">
                <div class="row">
                    <div class="col-12">
                        <strong class="text-nav-strong">
                            <?php echo __('header_title_1'); ?>
                        </strong>
                    </div>
                </div>
            </div>
            <div class="module-content mt-3">
                <div class="row">
                    <div class="col-12">
                        <div class="media">
                            <div class="pull-left">
                                <div class="icon">
                                    <span class="icon-container">
                                        <i aria-hidden="true" aria-label="Phone" class="bi bi-headset"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="media-body">
                                <div class="media-content">
                                    <div class="addon-title feature-box-title media-heading">
                                        <a href="tel:<?php echo $tpl['option_arr_values']['site_phone']; ?>"><?php echo __('phone'); ?></a>
                                    </div>
                                    <div class="addon-text">
                                        <a href="tel:<?php echo $tpl['option_arr_values']['site_phone']; ?>"><?php echo $tpl['option_arr_values']['site_phone']; ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="media">
                            <div class="pull-left">
                                <div class="icon">
                                    <span class="icon-container">
                                        <i aria-hidden="true" class="bi bi-broadcast-pin"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="media-body">
                                <div class="media-content">
                                    <div class="addon-title feature-box-title media-heading">
                                        <a target="_blank" href="<?php echo $tpl['option_arr_values']['google_map_link']; ?>">
                                            <?php echo __('address'); ?>
                                        </a>
                                    </div>
                                    <div class="addon-text">
                                        <a target="_blank" href="<?php echo $tpl['option_arr_values']['google_map_link']; ?>"><?php echo $tpl['option_arr_values']['site_phone']; ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="media">
                            <div class="pull-left">
                                <div class="icon">
                                    <span class="icon-container">
                                        <i aria-hidden="true" class="bi bi-info-circle-fill"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="media-body">
                                <div class="media-content">
                                    <div class="addon-title feature-box-title media-heading">
                                        <?php echo __('header_title_2'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="media">
                            <div class="pull-left">
                                <div class="icon">
                                    <span class="icon-container">
                                        <i aria-hidden="true" class="bi bi-envelope"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="media-body">
                                <div class="media-content">
                                    <div class="addon-title feature-box-title media-heading">
                                        <a href="mailto:<?php echo $tpl['option_arr_values']['site_email_1']; ?>"><?php echo $tpl['option_arr_values']['site_email_1']; ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="module-content mt-2">
            <div class="row">
                <div class="col-12">
                    <hr>
                </div>
            </div>
        </div>
        <div class="module-content mt-3">
            <div class="row">
                <div class="col-12 text-center">
                    <a href="<?php
                    echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
                    ?>faqs.html" style="white-space: nowrap;" class="btn btn-secondary btn-lg">
                       <?php echo __('faqs'); ?>
                        <i style="margin-left:5px;margin-right:-1px;" class="bi bi-life-preserver"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="local-id" style="display: none;"><?php echo $tpl['select_language']['id']; ?></div>