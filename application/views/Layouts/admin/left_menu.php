<?php $menu = __('menu'); ?>
<div class="leftside-menu">
    <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="logo text-center logo-light">
        <span class="logo-lg">
            Car Rental Script
        </span>
        <span class="logo-sm">
            CRS
        </span>
    </a>
    <div class="h-100" id="leftside-menu-container" data-simplebar>
        <ul class="side-nav">
            <li class="side-nav-item">
                <div class="row navbar-vertical-label mb-2">
                    <div class="col ">
                        <hr class="mb-0 mt-0 navbar-vertical-divider">
                    </div>
                </div>
            </li>
            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzAdmin' && $_REQUEST['action'] == 'dashboard') ? "menuitem-active" : ""; ?>">
                <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzAdmin&action=dashboard" class="side-nav-link <?php echo ($_REQUEST['controller'] == 'GzAdmin' && $_REQUEST['action'] == 'dashboard') ? "active" : ""; ?>">
                    <i class="uil-home-alt"></i>
                    <span> <?php echo __('dashboard'); ?> </span>
                </a>
            </li>
            <li class="side-nav-item">
                <div class="row navbar-vertical-label mt-2 mb-2">
                    <div class="col ">
                        <hr class="mb-0 mt-0 navbar-vertical-divider">
                    </div>
                </div>
            </li>
            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzBooking') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#bookings-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzBooking') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="uil uil-cart"></i>
                    <span> <?php echo __('bookings'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzBooking') ? "show" : ""; ?>" id="bookings-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzBooking' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzBooking&action=index"><?php echo __('all_bookings'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzBooking' && $_REQUEST['action'] == 'create') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzBooking&action=create"><?php echo __('add_bookings'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>


            <?php
            if ($this->controller->isAdmin()) {
                ?>
				            <li class="side-nav-item">
                <div class="row navbar-vertical-label mt-2 mb-2">
                    <div class="col ">
                        <hr class="mb-0 mt-0 navbar-vertical-divider">
                    </div>
                </div>
            </li>
            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzTypes') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#types-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzTypes') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="mdi mdi-car-lifted-pickup"></i>
                    <span> <?php echo __('type'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzTypes') ? "show" : ""; ?>" id="types-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzTypes' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzTypes&action=index"><?php echo __('all_types'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzTypes' && $_REQUEST['action'] == 'create') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzTypes&action=create"><?php echo __('add_type'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>


            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzInventory') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#inventory-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzInventory') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="mdi mdi-car"></i>
                    <span> <?php echo __('cars_and_rates'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzInventory') ? "show" : ""; ?>" id="inventory-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzInventory' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzInventory&action=index"><?php echo __('all_cars_and_rates'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzInventory' && $_REQUEST['action'] == 'create') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzInventory&action=create"><?php echo __('add_cars_and_rates'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzInventory' && $_REQUEST['action'] == 'block') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzInventory&action=block"><?php echo __('car_blocking'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <div class="row navbar-vertical-label mt-2 mb-2">
                    <div class="col ">
                        <hr class="mb-0 mt-0 navbar-vertical-divider">
                    </div>
                </div>
            </li>
            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzRegion') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#regions-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzRegion') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="mdi mdi-map-marker-outline"></i>
                    <span> <?php echo __('regions'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzRegion') ? "show" : ""; ?>" id="regions-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzRegion' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzRegion&action=index"><?php echo __('regions'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzRegion' && $_REQUEST['action'] == 'create') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzRegion&action=create"><?php echo __('add_region'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzOfficeLocations') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#locations-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzOfficeLocations') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="mdi mdi-map-marker-outline"></i>
                    <span> <?php echo __('office_locations'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzOfficeLocations') ? "show" : ""; ?>" id="locations-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzOfficeLocations' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzOfficeLocations&action=index"><?php echo __('locations'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzOfficeLocations' && $_REQUEST['action'] == 'create') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzOfficeLocations&action=create"><?php echo __('add_locations'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzRoutes') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#routs-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzRoutes') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="mdi mdi-map-marker-outline"></i>
                    <span> <?php echo __('oneway_routes'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzRoutes') ? "show" : ""; ?>" id="routs-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzRoutes' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzRoutes&action=index"><?php echo __('oneway_routes'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzRoutes' && $_REQUEST['action'] == 'create') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzRoutes&action=create"><?php echo __('add_route'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <div class="row navbar-vertical-label mt-2 mb-2">
                    <div class="col ">
                        <hr class="mb-0 mt-0 navbar-vertical-divider">
                    </div>
                </div>
            </li>
            <li class="side-nav-item <?php echo (@$_REQUEST['controller'] == 'GzPriceManager' || $_REQUEST['controller'] == 'GzDiscount' || $_REQUEST['controller'] == 'GzExtra') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#price-manager-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzOfficeLocations') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="mdi mdi-account-cash-outline"></i>
                    <span> <?php echo __('price_manager'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo (@$_REQUEST['controller'] == 'GzPriceManager' || $_REQUEST['controller'] == 'GzDiscount' || $_REQUEST['controller'] == 'GzExtra') ? "show" : ""; ?>" id="price-manager-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPriceManager' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPriceManager&action=index"><?php echo __('price_plan'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzDiscount' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzDiscount&action=index"><?php echo __('discount'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzExtra' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzExtra&action=index"><?php echo __('extra'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzPackage') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#packages-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzPackage') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="mdi mdi-basket"></i>
                    <span> <?php echo __('packages'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzPackage') ? "show" : ""; ?>" id="packages-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPackage' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPackage&action=index"><?php echo __('packages'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPackage' && $_REQUEST['action'] == 'create') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPackage&action=create"><?php echo __('add_package'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzAttribute') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#attributes-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzAttribute') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="mdi mdi-bag-personal"></i>
                    <span> <?php echo __('attributes'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzAttribute') ? "show" : ""; ?>" id="attributes-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzAttribute' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzAttribute&action=index"><?php echo __('attributes'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzAttribute' && $_REQUEST['action'] == 'create') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzAttribute&action=create"><?php echo __('add_attribute'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>
                <li class="side-nav-item">
                    <div class="row navbar-vertical-label mt-2 mb-2">
                        <div class="col ">
                            <hr class="mb-0 mt-0 navbar-vertical-divider">
                        </div>
                    </div>
                </li>
                <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzUser') ? "menuitem-active" : ""; ?>">
                    <a data-bs-toggle="collapse" href="#GzUser" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzUser') ? "true" : "false"; ?>" aria-controls="GzUser" class="side-nav-link">
                        <i class="mdi mdi-account-circle-outline"></i>
                        <span> <?php echo __('users'); ?> </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzUser') ? "show" : ""; ?>" id="GzUser">
                        <ul class="side-nav-second-level">
                            <li class="<?php echo ($_REQUEST['controller'] == 'GzUser' && $_REQUEST['action'] == 'index') ? "active" : ""; ?>">
                                <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzUser&action=index"><?php echo __('all_users'); ?></a>
                            </li>
                            <li class="<?php echo ($_REQUEST['controller'] == 'GzUser' && $_REQUEST['action'] == 'create') ? "active" : ""; ?>">
                                <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzUser&action=create"><?php echo __('add_users'); ?></a>
                            </li>
                        </ul>
                    </div>
                </li>
				
			            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzPages') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#pages-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzPages') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="uil-copy-alt"></i>
                    <span> <?php echo __('pages'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzPages') ? "show" : ""; ?>" id="pages-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'home') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=home"><?php echo __('home'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'about_us') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=about_us"><?php echo __('about_us'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'car_fleet') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=car_fleet"><?php echo __('car_fleet'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'book_now') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=book_now"><?php echo __('book_now'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'rental_policy') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=rental_policy"><?php echo __('rental_policy'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'privacy_policy') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=privacy_policy"><?php echo __('privacy_policy'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'faqs') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=faqs"><?php echo __('faqs'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'contact_us') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=contact_us"><?php echo __('contact_us'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'site_map') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=site_map"><?php echo __('site_map'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzPages' && $_REQUEST['action'] == 'reviews') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzPages&action=reviews"><?php echo __('reviews'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>
            <?php } ?>
            <li class="side-nav-item <?php echo ($_REQUEST['controller'] == 'GzStatistic') ? "menuitem-active" : ""; ?>">
                <a data-bs-toggle="collapse" href="#stats-menu-id" aria-expanded="<?php echo ($_REQUEST['controller'] == 'GzStatistic') ? "true" : "false"; ?>" aria-controls="post" class="side-nav-link">
                    <i class="mdi mdi-chart-bell-curve"></i>
                    <span> <?php echo __('stats'); ?> </span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse <?php echo ($_REQUEST['controller'] == 'GzStatistic') ? "show" : ""; ?>" id="stats-menu-id">
                    <ul class="side-nav-second-level">
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzStatistic' && $_REQUEST['action'] == 'cars') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzStatistic&action=cars"><?php echo __('car_stats'); ?></a>
                        </li>
                        <li class="<?php echo ($_REQUEST['controller'] == 'GzStatistic' && $_REQUEST['action'] == 'booking') ? "active" : ""; ?>">
                            <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzStatistic&action=booking"><?php echo __('booking_stats'); ?></a>
                        </li>
                    </ul>
                </div>
            </li>
             <li class="side-nav-item">
                <div class="row navbar-vertical-label mt-2 mb-2">
                    <div class="col ">
                        <hr class="mb-0 mt-0 navbar-vertical-divider">
                    </div>
                </div>
            </li>
            <?php if ($this->controller->isAdmin()) { ?>
                <li class="side-nav-item <?php echo (@$_REQUEST['controller'] == 'GzSettings' && @$_REQUEST['action'] != 'languages') ? "menuitem-active" : ""; ?>">
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzSettings&action=index" class="side-nav-link">
                        <i class="mdi mdi-cog-outline"></i>
                        <span> <?php echo __('settings'); ?> </span>
                    </a>
                </li>
                <li class="side-nav-item <?php echo (@$_REQUEST['controller'] == 'GzSettings' && @$_REQUEST['action'] == 'languages') ? "menuitem-active" : ""; ?>">
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzSettings&action=languages" class="side-nav-link">
                        <i class="mdi mdi-keyboard"></i>
                        <span> <?php echo __('Languages'); ?> </span>
                    </a>
                </li>


                <li class="side-nav-item <?php echo (@$_REQUEST['controller'] == 'GzBackup') ? "menuitem-active" : ""; ?>">
                    <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=GzBackup&action=index" class="side-nav-link">
                        <i class="mdi mdi-archive-arrow-down-outline"></i>
                        <span> <?php echo __('backup'); ?> </span>
                    </a>
                </li>
                <li class="side-nav-item">
                    <div class="row navbar-vertical-label mt-2 mb-2">
                        <div class="col ">
                            <hr class="mb-0 mt-0 navbar-vertical-divider">
                        </div>
                    </div>
                </li>
				
				<li class="side-nav-item <?php echo (@$_REQUEST['controller'] == 'GzInstall') ? "menuitem-active" : ""; ?>">
                <a href="<?php echo INSTALL_URL; ?>admin.php?controller=GzInstall&action=index" class="side-nav-link link-nav">
                    <i class="mdi mdi-monitor-cellphone"></i>
                    <span> <?php echo __('menu_install'); ?> </span>
                </a>
            </li>
            <li class="side-nav-item <?php echo (@$_REQUEST['controller'] == 'GzPreview') ? "menuitem-active" : ""; ?>">
                <a href="<?php echo INSTALL_URL; ?>" class="side-nav-link link-nav" target="_blank">
                    <i class="mdi mdi-monitor-eye"></i>
                    <span> <?php echo __('menu_preview'); ?> </span>
                </a>
            </li>
            <?php } ?>

            </ul>
    </div>
</div>