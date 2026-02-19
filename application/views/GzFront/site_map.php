<?php
require 'component/header.php';
?>
<section id="maintitle">
    <div class="container mt-3">
        <div class="row">
            <div class="col-md-1"></div>
            <div class="col-md-10">
                <h1 class="addon-title">
                    <?php echo $tpl['page']['i18n'][$tpl['select_language']['id']]['main_title']; ?>
                </h1>
                <div class="addon-wrapper mt-4">
                    <div class="hidden-xs clearfix">
                        <div class="progress">
                            <div aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"  class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" data-width="100%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-1"></div>
            </div>
        </div>
    </div>
</section>
<section id="toptitle">
    <div class="container mt-4">
        <div class="row" id="site-map-container-id">
            <div class="col-md-4">
                <div class="treeview-contaienr">
                    <a class="btn btn-treeview collapsed" data-bs-toggle="collapse" href="#SubMenus" role="button" aria-expanded="false" aria-controls="SubMenus">
                        <?php echo __('sub_menus'); ?>
                    </a>
                </div>
                <div class="collapse" id="SubMenus">
                    <ul class="list-group">
                        <?php
                        foreach ($tpl['location'] as $key => $value) {
                            if($value['show_to_menu'] == 1){
                            ?>
                            <li class="list-group-item">
                                <?php $url = Util::friendlyURL($value['slug_url_' . $this->controller->tpl['select_language']['id']]); ?>
                                <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' . $url . '.html' : INSTALL_URL . $url . '.html'; ?>">
                                    <?php echo $value['i18n'][$this->controller->tpl['select_language']['id']]['location']; ?>
                                </a>
                            </li>
                        <?php } 
                        
                            } ?>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="treeview-contaienr">
                    <a class="btn btn-treeview collapsed" data-bs-toggle="collapse" href="#BottomMenu" role="button" aria-expanded="false" aria-controls="BottomMenu">
                        <?php echo __('bottom_menu'); ?>
                    </a>
                </div>
                <div class="collapse" id="BottomMenu">
                    <ul class="list-group" >
                        <li class="list-group-item"> 
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>"> 
                                <?php echo __('home'); ?>
                            </a>
                        </li>
                        <li class="list-group-item"> 
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>about-us.html"> 
                                <?php echo __('about_us'); ?>
                            </a>
                        </li>
                        <li class="list-group-item"> 
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>car-fleet.html"> 
                                <?php echo __('car_fleet'); ?>
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>reservation.html"> 
                                <?php echo __('book_now'); ?>
                            </a>
                        </li>
                        <li class="list-group-item"> 
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>rental-policy.html"> 
                                <?php echo __('rental_policy'); ?>
                            </a>
                        </li>
                        <li class="list-group-item"> 
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>contact-us.html"> 
                                <?php echo __('contact_us'); ?>
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>privacy-policy.html"> 
                                <?php echo __('privacy_policy'); ?>
                            </a>
                        </li>
                        <li class="list-group-item"> 
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>faqs.html"> 
                                <?php echo __('faqs'); ?>
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>site-map.html">
                                <?php echo __('site_map'); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="treeview-contaienr">
                    <a class="btn btn-treeview collapsed" data-bs-toggle="collapse" href="#MainMenu" role="button" aria-expanded="false" aria-controls="MainMenu">
                        <?php echo __('main_menu'); ?>
                    </a>
                </div>
                <div class="collapse" id="MainMenu">
                    <ul class="list-group" >
                        <li class="list-group-item <?php echo (empty($_REQUEST['action']) || $_REQUEST['action'] == 'index') ? "current-item active" : ""; ?>">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>">
                                Home
                            </a>
                        </li>
                        <li class="list-group-item <?php echo ($_REQUEST['action'] == 'about_us') ? "current-item active" : ""; ?>">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>about-us.html">
                                About Us
                            </a>
                        </li>
                        <li class="list-group-item <?php echo ($_REQUEST['action'] == 'car_fleet') ? "current-item active" : ""; ?>">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>car-fleet.html">
                                Car Fleet
                            </a>
                        </li>
                        <li class="list-group-item <?php echo ($_REQUEST['action'] == 'reservation') ? "current-item active" : ""; ?>">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>reservation.html">
                                Book Now
                            </a>
                        </li>
                        <li class="list-group-item <?php echo ($_REQUEST['action'] == 'rental_policy') ? "current-item active" : ""; ?>">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>rental-policy.html">
                                Rental Policy
                            </a>
                        </li>
                        <li class="list-group-item <?php echo ($_REQUEST['action'] == 'faqs') ? "current-item active" : ""; ?>">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>faqs.html">
                                FAQ's
                            </a>
                        </li>
                        <li class="list-group-item <?php echo ($_REQUEST['action'] == 'contact_us') ? "current-item active" : ""; ?>">
                            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;; ?>contact-us.html">
                                Contact Us
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>