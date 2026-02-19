<?php
/**
 * View: extra_onepage.php
 * Ενιαία σελίδα Insurance + Extras + Booking Form (backend-ready).
 * Απαιτεί να έχεις περάσει εδώ τα $tpl & $_POST όπως στα υπάρχοντα views.
 */
$month_arr = __('month_arr');
$daysForExtras = (int) max(1, (int)($tpl['days'] ?? 1));
$pickupLoc  = $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location'] ?? '';
$returnLoc  = $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location'] ?? '';
$pickupDate = isset($_POST['pickup']) ? $_POST['pickup'] : '';
$pickupTime = isset($_POST['pickup_time']) ? $_POST['pickup_time'] : '';
$returnDate = isset($_POST['return']) ? $_POST['return'] : '';
$returnTime = isset($_POST['return_time']) ? $_POST['return_time'] : '';
$totalDays  = (int) ($tpl['days'] ?? 1);
?>
<div id="wrapper">
    <!-- header begin -->
    <header class="bg-white scroll-light has-topbar">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mx-auto">
                    <div class="de-flex sm-pt10">
                        <div class="de-flex-col">
                            <div class="de-flex-col">
                                <div id="logo">
                                    <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL; ?>">
                                        <img class="logo-1" src="images/logo-light.png" alt="">
                                        <img class="logo-2" src="images/logo.png" alt="">
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="de-flex-col header-col-mid">
                            <div class="d-flex gap-3 lh-1 text-center">
                                <svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M22.8077 14.5007V9.03861C22.7915 7.96496 22.5635 6.90506 22.137 5.91965C21.7104 4.93423 21.0936 4.04266 20.3218 3.29604C19.5501 2.54941 18.6386 1.96239 17.6396 1.56862C16.6406 1.17485 15.5737 0.982063 14.5 1.00131C13.4263 0.982063 12.3594 1.17485 11.3604 1.56862C10.3614 1.96239 9.44992 2.54941 8.67817 3.29604C7.90643 4.04266 7.28959 4.93423 6.86302 5.91965C6.43645 6.90506 6.20853 7.96496 6.19231 9.03861V14.5007M10.3462 25.404C9.24448 25.404 8.18794 24.9664 7.40894 24.1874C6.62994 23.4084 6.19231 22.3519 6.19231 21.2503V16.5775M10.3462 25.404C10.3462 26.0925 10.6197 26.7528 11.1065 27.2396C11.5934 27.7265 12.2538 28 12.9423 28H16.0577C16.7462 28 17.4066 27.7265 17.8935 27.2396C18.3803 26.7528 18.6538 26.0925 18.6538 25.404C18.6538 24.7155 18.3803 24.0552 17.8935 23.5683C17.4066 23.0815 16.7462 22.8079 16.0577 22.8079H12.9423C12.2538 22.8079 11.5934 23.0815 11.1065 23.5683C10.6197 24.0552 10.3462 24.7155 10.3462 25.404ZM25.9231 11.3854H23.8462C23.5707 11.3854 23.3066 11.4948 23.1119 11.6896C22.9171 11.8843 22.8077 12.1484 22.8077 12.4238V18.6543C22.8077 18.9297 22.9171 19.1938 23.1119 19.3886C23.3066 19.5833 23.5707 19.6927 23.8462 19.6927H25.9231C26.4739 19.6927 27.0022 19.4739 27.3917 19.0844C27.7812 18.6949 28 18.1667 28 17.6159V13.4622C28 12.9114 27.7812 12.3832 27.3917 11.9937C27.0022 11.6042 26.4739 11.3854 25.9231 11.3854ZM3.07692 19.6927H5.15385C5.42926 19.6927 5.6934 19.5833 5.88815 19.3886C6.0829 19.1938 6.19231 18.9297 6.19231 18.6543V12.4238C6.19231 12.1484 6.0829 11.8843 5.88815 11.6896C5.6934 11.4948 5.42926 11.3854 5.15385 11.3854H3.07692C2.52609 11.3854 1.99782 11.6042 1.60832 11.9937C1.21882 12.3832 0.999999 12.9114 0.999999 13.4622V17.6159C0.999999 18.1667 1.21882 18.6949 1.60832 19.0844C1.99782 19.4739 2.52609 19.6927 3.07692 19.6927Z" stroke="#001E48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                <div>
                                    24/7 Customer Support<br>
                                    <a href="tel:00302810228100" class="d-block" style="color:red">+30 2810 228 100</a>
                                </div>
                            </div>
                            <ul id="mainmenu">
                                <li><a class="menu-item" href="cars-list.html">Cars</a></li>
                                <li><a class="menu-item" href="quick-booking.html">Booking</a></li>
                                <li><a class="menu-item" href="account-dashboard.html">My Account</a></li>
                            </ul>
                        </div>
                        <div class="de-flex-col">
                            <div class="menu_side_area">
                                <img src="images/trust.png" alt="">
                                <span id="menu-btn"></span>
                            </div>
                        </div>
                    </div><!-- /de-flex -->
                </div>
            </div>
        </div>
    </header>
    <!-- header close -->

    <!-- content begin -->
    <div class="no-bottom no-top" id="content">
        <div id="top"></div>

        <!-- FORM: ενιαία φόρμα που πάει στο checkout -->
        <form name="gz-rental-booking-form" id="gz-rental-booking-form-id" method="post"
              action="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL; ?>car_checkout.html">

            <!-- guard fields για checkout() -->
            <input type="hidden" name="create_booking" value="1">
            <input type="hidden" name="timesend" value="<?php echo time(); ?>">
            <input type="hidden" name="promo_code" id="promo-code-id" value="<?php echo @$_POST['promo_code']; ?>">

            <!-- όλα τα προηγούμενα POST σε hidden (εκτός promo_code) -->
            <?php
            if (!empty($_POST)) {
                foreach ($_POST as $name => $value) {
                    if ($name === 'promo_code') continue;
                    if (is_array($value)) {
                        foreach ($value as $k => $v) {
                            echo '<input type="hidden" name="'.htmlspecialchars($name).'['.htmlspecialchars($k).']" value="'.htmlspecialchars($v).'">' . "\n";
                        }
                    } else {
                        echo '<input type="hidden" name="'.htmlspecialchars($name).'" value="'.htmlspecialchars($value).'">' . "\n";
                    }
                }
            }
            ?>

            <!-- container για τα auto-generated hidden των extras -->
            <div id="extras-hidden"></div>

            <section aria-label="section" class="bg-gray-100">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12"><h1 class="text-start mt-4 fs-4">Car Rental Booking</h1></div>

                        <div class="row g-custom-x">
                            <!-- Sidebar Summary -->
                            <div class="col-md-3">
                                <div class="item_filter_group-all">
                                    <div class="de-box card-noshadow border-0 sticky-md-top mt-3" style="top: 20px; z-index: 10;">
                                        <div class="mb-3">
                                            <div class="text-muted"><strong><?php echo __('pick_up'); ?></strong></div>
                                            <span class="fw-medium pickup_info"><?php echo htmlspecialchars($pickupLoc); ?></span>
                                            <span class="text-muted d-block" style="padding-left: 35px;">
                                                <i class="fa fa-calendar" aria-hidden="true"></i> <?php echo htmlspecialchars($pickupDate); ?>,
                                                <i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo htmlspecialchars($pickupTime); ?>
                                            </span>
                                        </div>
                                        <div class="mb-3">
                                            <div class="text-muted"><strong><?php echo __('drop_off'); ?></strong></div>
                                            <span class="fw-medium dropoff_info"><?php echo htmlspecialchars($returnLoc); ?></span>
                                            <span class="text-muted d-block" style="padding-left: 35px;">
                                                <i class="fa fa-calendar" aria-hidden="true"></i> <?php echo htmlspecialchars($returnDate); ?>,
                                                <i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo htmlspecialchars($returnTime); ?>
                                            </span>
                                        </div>
                                        <div class="border-top pt-3 mt-3">
                                            <div class="d-flex justify-content-between">
                                                <span><?php echo __('rental_duration'); ?>:</span>
                                                <span><?php echo (int)$totalDays; ?> <?php echo ($totalDays>1?__('days'):__('day')); ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between fw-bold">
                                                <span><?php echo __('total_price'); ?>:</span>
                                                <span id="sidebar_total"><?php echo $tpl['prices']['formated_total'] ?? ''; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Main column -->
                            <div class="col-lg-9 mt-3">
                                <!-- Insurance UI (οπτικό μόνο προς το παρόν) -->
                                <section class="extras-section py-0">
                                    <div class="containerr">
                                        <section class="premium-insurance-box bg-white card p-0">
                                            <div class="containerr">
                                                <div class="rounded-2 shadow-sm overflow-hidden">
                                                    <div class="coverage p-4 rounded-2 complete-booking">
                                                        <div class="coverage d-flex align-items-center gap-2">
                                                            <div class="text-brand">
                                                                <h3 class="mb-0">Upgrade your insurance</h3>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="p-4">
                                                        <div class="insurance-toggle-wrapper">
                                                            <div class="insurance-plan-options">
                                                                <label class="insurance-option default active" id="basicCard">
                                                                    <input type="radio" name="insurancePlan" value="basic" checked>
                                                                    <h4 class="m-0 p-0 text-warning">Basic Insurance</h4>
                                                                    <p class="p-0 m-0"><strong>Standard protection</strong> with excess &amp; deposit</p>
                                                                </label>

                                                                <label class="insurance-option" id="fullCard">
                                                                    <input type="radio" name="insurancePlan" value="full">
                                                                    <h4 class="m-0 p-0 text-success">Monza Full Protection</h4>
                                                                    <p class="p-0 m-0">No deposit, no risk, <strong>you're fully covered</strong></p>
                                                                </label>
                                                            </div>

                                                            <div class="table-responsive">
                                                                <table class="table align-middle position-relative" id="comparisonTable">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th style="background-color:transparent;"></th>
                                                                            <th style="background-color:transparent;" id="thBasic" class="fw-bold text-center">With Basic Insurance</th>
                                                                            <th style="background-color:transparent;" id="thFull"  class="fw-bold text-center">With Full Protection</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="fs-6 position-relative">
                                                                        <tr>
                                                                            <td><strong>Excess charges for damages or theft</strong></td>
                                                                            <td class="text-center text-muted comparison-col" id="basicStart"><img src="icons/x.svg"></td>
                                                                            <td class="text-center text-success comparison-col" id="fullStart"><img src="icons/check.svg"></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><strong>Credit card or deposit required</strong></td>
                                                                            <td class="text-center text-muted"><img src="icons/x.svg"></td>
                                                                            <td class="text-center text-success"><img src="icons/check.svg"></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><strong>Bodywork repairs</strong></td>
                                                                            <td class="text-center text-success"><img src="icons/check.svg"></td>
                                                                            <td class="text-center text-success"><img src="icons/check.svg"></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><strong>Towing fees</strong></td>
                                                                            <td class="text-center text-muted"><img src="icons/x.svg"></td>
                                                                            <td class="text-center text-success"><img src="icons/check.svg"></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td><strong>Total</strong></td>
                                                                            <td class="text-center"><strong>Included</strong></td>
                                                                            <td class="text-center text-success"><strong>From 10€/day</strong></td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                            <div id="basicMessage" class="insurance-message warning relative">
                                                                <h4 class="m-0 p-0 text-warning">Reminder: Basic Insurance is included</h4>
                                                                <p class="m-0 p-0"> but you're still liable up to <strong>€900</strong> in case of damage or theft.</p>
                                                            </div>

                                                            <div id="fullMessage" class="insurance-message success relative">
                                                                <h4 class="m-0 text-success">You're all set, You’re fully covered</h4>
                                                                <p class="m-0 p-0">No deposit, no excess and no stress. Most of our customers choose this option.</p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </section>

                                <!-- Extras -->
                                <div class="mt-4 rounded-2 shadow-sm overflow-hidden bg-white card p-0">
                                    <div class="complete-booking p-4 rounded-2 coverage">
                                        <div class="complete-booking d-flex align-items-center gap-2">
                                            <div class="text-brand">
                                                <h3 class="mb-0">Extras You Might Need</h3>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3 text-brand p-4">
                                        <!-- Baby seat (id=3) -->
                                        <div class="col-md-12">
                                            <div class="extra-box h-100"
                                                 data-name="Baby Seat"
                                                 data-desc="Until 3 years old."
                                                 data-price="2"
                                                 data-days="<?php echo $daysForExtras; ?>"
                                                 data-max="3"
                                                 data-id="3">
                                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center h-100">
                                                    <div class="extra-info">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <!-- icon -->
                                                            <svg xmlns="http://www.w3.org/2000/svg"width="40" height="40" viewBox="0 0 40 40"><path fill="currentColor" d="M35.8,19.8c-1.9-1.5-4-2.3-5.6-2.3c-3.6,0-4.6,0.8-5.5,1.5c-0.7,0.5-1.2,0.9-3.6,0.9c-1.8,0-4.5-0.3-8-0.8c1.7-1.3,4-2.1,5.9-2.7c3.6-1.1,6.9-1.3,6.9-1.4c0.9-0.1,1.6-0.9,1.6-1.8c0-0.9-0.8-1.6-1.7-1.6H14.3c-3.4,0-5.9,1-7.4,2.8c-0.9,1.1-1.2,2.3-1.4,3.3c-0.4-0.1-0.8-0.1-1.1-0.2c-0.2,0-0.3,0-0.5,0c-1.5,0-2.8,1.4-2.8,3.1v4.7c0,1.7,1.4,3.1,3.1,3.1h27.9c2.2,0,3.9-0.3,5-0.9c1.2-0.6,1.8-1.6,1.8-2.8C38.9,23.9,38.6,22,35.8,19.8z M36.2,25.7c-0.6,0.3-1.8,0.7-4.1,0.7H4.2c-0.6,0-1.1-0.5-1.1-1.1v-4.7c0-0.6,0.4-1.2,0.8-1.2H4c0.5,0.1,1,0.2,1.5,0.3v0.1c0,0.3-0.1,1-0.2,1.6c-0.2,1.9,0,2.8,0.5,3.5c0.4,0.4,0.9,0.7,1.4,0.7c1.2,0,1.8-1,2.1-1.4c0.3-0.5,0.7-1.3,1.2-2.3c0.2-0.4,0.4-0.8,0.7-1.1c4.4,0.7,7.6,1.1,9.8,1.1c2.8,0,3.8-0.6,4.8-1.3c0.7-0.5,1.4-1.1,4.4-1.1c2.5,0,6.8,3.3,6.8,5.2C37,24.9,36.9,25.3,36.2,25.7z"/></svg>
                                                            <div>
                                                                <h6 class="mb-0 fw-bold text-uppercase">Baby Seat</h6>
                                                                <p class="mb-0">Until 3 years old. <i>(2€ per day / per unit)</i></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="align-items-baseline align-items-sm-center d-flex extra-controls flex-column flex-sm-row gap-3 mt-3 mt-md-0">
                                                        <div class="quantity-control d-flex align-items-center border rounded px-2">
                                                            <button class="btn btn-sm btn-link p-0 px-2 decrease-btn">−</button>
                                                            <span class="px-2 quantity">0</span>
                                                            <button class="btn btn-sm btn-link p-0 px-2 increase-btn">+</button>
                                                        </div>
                                                        <div class="extra-total text-nowrap">Total: <strong>€0.00</strong></div>
                                                        <button class="btn btn-outline-success btn-sm toggle-btn" type="button">SELECT</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Child seat (id=4) -->
                                        <div class="col-md-12">
                                            <div class="extra-box h-100"
                                                 data-name="Child Seat"
                                                 data-desc="4 years or older."
                                                 data-price="2"
                                                 data-days="<?php echo $daysForExtras; ?>"
                                                 data-max="3"
                                                 data-id="4">
                                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center h-100">
                                                    <div class="extra-info">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 32 32"><g fill="currentColor"><path d="M13.178 27H25v1.78c0 .13-.105.22-.206.22H13.898a.265.265 0 0 1-.249-.204L13.178 27Z"/><path d="m16.264 16l.271 1h8.253C26.587 17 28 18.469 28 20.228v3.544c0 .433-.086.848-.241 1.229c.155.381.241.797.241 1.229v2.55c0 1.748-1.409 3.22-3.206 3.22H13.898a3.264 3.264 0 0 1-3.15-2.442l-.638-2.43a3.303 3.303 0 0 1-.08-1.285a3.308 3.308 0 0 1-.658-1.247l-1.435-4.687a2.251 2.251 0 0 1-.089-.444L4.116 5.718c-.484-1.743.58-3.51 2.3-3.955l2.464-.651a3.243 3.243 0 0 1 3.188.894c1.348-.124 2.494.833 2.788 2.041l1.066 4.282l.003.01c.21.888-.011 1.763-.59 2.415a2.82 2.82 0 0 1-.396.367l.51 1.879H21.5c.83 0 1.5.67 1.5 1.5s-.67 1.5-1.5 1.5h-5.236Zm-5.289 7h.008l.31 1.039l.001.003a1.287 1.287 0 0 0 .308.56c.233.249.56.398.915.398h12.27A1.22 1.22 0 0 0 26 23.772v-3.544A1.22 1.22 0 0 0 24.788 19h-9.796a1.18 1.18 0 0 0-.036-.184L14.19 16H11.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5h1.877l-.827-3.043h-.003L11.028 4.34l-.002.001l-.118-.434a1.231 1.231 0 0 0-1.51-.864L6.92 3.7a1.207 1.207 0 0 0-.876 1.489l3.802 14a.248.248 0 0 0 .003.135L10.975 23Zm1.068 2.95a1.3 1.3 0 0 0 .001.67l.638 2.431c.148.56.647.949 1.216.949h10.896C25.46 30 26 29.45 26 28.78v-2.55c0-.187-.04-.364-.114-.523a2.189 2.189 0 0 1-1.098.293H12.517a2.25 2.25 0 0 1-.474-.05Z"/></g></svg>
                                                            <div>
                                                                <h6 class="mb-0 fw-bold text-uppercase">Child Seat</h6>
                                                                <p class="mb-0">4 years or older. <i>(2€ per day / per unit)</i></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="align-items-baseline align-items-sm-center d-flex extra-controls flex-column flex-sm-row gap-3 mt-3 mt-md-0">
                                                        <div class="quantity-control d-flex align-items-center border rounded px-2">
                                                            <button class="btn btn-sm btn-link p-0 px-2 decrease-btn">−</button>
                                                            <span class="px-2 quantity">0</span>
                                                            <button class="btn btn-sm btn-link p-0 px-2 increase-btn">+</button>
                                                        </div>
                                                        <div class="extra-total text-nowrap">Total: <strong>€0.00</strong></div>
                                                        <button class="btn btn-outline-success btn-sm toggle-btn" type="button">SELECT</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- GPS (id=5) -->
                                        <div class="col-md-12">
                                            <div class="extra-box h-100"
                                                 data-name="GPS"
                                                 data-desc="Navigation system with real-time updates."
                                                 data-price="8"
                                                 data-days="<?php echo $daysForExtras; ?>"
                                                 data-id="5"
                                                 data-quantity="fixed">
                                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center h-100">
                                                    <div class="extra-info">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 36 36"><path fill="currentColor" d="M18 6.72a5.73 5.73 0 1 0 5.73 5.73A5.73 5.73 0 0 0 18 6.72Zm0 9.46a3.73 3.73 0 1 1 3.73-3.73A3.73 3.73 0 0 1 18 16.17Z"/><path fill="currentColor" d="M29.77 13.49a7.49 7.49 0 0 1-2-.33v.57c0 4.06-2.42 7.67-4.19 10.31l-.36.53c-1.72 2.58-4 5.47-5.23 6.9c-1.18-1.43-3.51-4.32-5.23-6.9l-.34-.57c-1.77-2.64-4.2-6.25-4.2-10.31a9.77 9.77 0 0 1 14.34-8.6a7.45 7.45 0 0 1 .52-2A11.75 11.75 0 0 0 6.22 13.73c0 4.67 2.62 8.58 4.54 11.43l.35.52a99.61 99.61 0 0 0 6.14 8l.76.89l.76-.89a99.82 99.82 0 0 0 6.14-8l.35-.53c1.91-2.85 4.53-6.75 4.53-11.42c-.01-.08-.02-.16-.02-.24Z"/><circle cx="30" cy="6" r="5" fill="currentColor"/></svg>
                                                            <div>
                                                                <h6 class="mb-0 fw-bold text-uppercase">GPS Navigation</h6>
                                                                <p class="mb-0">Navigation system with real-time updates. <i>(Per day 8€)</i></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="align-items-baseline align-items-sm-center d-flex extra-controls flex-column flex-sm-row gap-3 mt-3 mt-md-0">
                                                        <div class="quantity-control d-flex align-items-center border rounded px-2">
                                                            <button class="btn btn-sm btn-link p-0 px-2 decrease-btn">−</button>
                                                            <span class="px-2 quantity">0</span>
                                                            <button class="btn btn-sm btn-link p-0 px-2 increase-btn">+</button>
                                                        </div>
                                                        <div class="extra-total text-nowrap">Total: <strong>€0.00</strong></div>
                                                        <button class="btn btn-outline-success btn-sm toggle-btn" type="button">SELECT</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Senior Driver (id=7) / per booking (fixed) -->
                                        <div class="col-md-12">
                                            <div class="extra-box h-100"
                                                 data-name="Senior Driver"
                                                 data-desc="75 - 83 years old. Cost per booking"
                                                 data-price="0"  <!-- Βάλε cost αν υπάρχει -->
                                                 data-days="1"
                                                 data-id="7"
                                                 data-quantity="fixed">
                                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center h-100">
                                                    <div class="extra-info">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path fill="currentColor" d="M16.5 6.6c0-2.4-2-4.4-4.5-4.4s-4.5 2-4.5 4.4C7.5 9 9.5 11 12 11s4.5-2 4.5-4.4zM6.1 16.3l-.5 1.9c-.3.9-.1 1.9.5 2.7c.6.7 1.4 1.1 2.4 1.1h10c.9 0 1.8-.4 2.3-1.2c.6-.8.8-1.8.5-2.7l-.5-1.9c-.6-2.5-2.8-4.2-5.3-4.2h-4c-2.5 0-4.7 1.7-5.4 4.3z"/></svg>
                                                            <div>
                                                                <h6 class="mb-0 fw-bold text-uppercase">Senior Driver</h6>
                                                                <p class="mb-0">75 - 83 years old. <i>(Per booking)</i></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="align-items-baseline align-items-sm-center d-flex extra-controls flex-column flex-sm-row gap-3 mt-3 mt-md-0">
                                                        <div class="quantity-control d-flex align-items-center border rounded px-2" style="display:none"></div>
                                                        <div class="extra-total text-nowrap">Total: <strong>€0.00</strong></div>
                                                        <button class="btn btn-outline-success btn-sm toggle-btn" type="button">SELECT</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Additional Driver (id=8) — 1ος δωρεάν, χρεώνεται από 2ο -->
                                        <div class="col-md-12">
                                            <div class="extra-box h-100"
                                                 data-name="Additional Driver"
                                                 data-desc="Second Additional Driver"
                                                 data-price="2"
                                                 data-days="<?php echo $daysForExtras; ?>"
                                                 data-id="8"
                                                 data-max="3">
                                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center h-100">
                                                    <div class="extra-info">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path fill="currentColor" d="M16.5 6.6c0-2.4-2-4.4-4.5-4.4s-4.5 2-4.5 4.4C7.5 9 9.5 11 12 11s4.5-2 4.5-4.4zM6.1 16.3l-.5 1.9c-.3.9-.1 1.9.5 2.7c.6.7 1.4 1.1 2.4 1.1h10c.9 0 1.8-.4 2.3-1.2c.6-.8.8-1.8.5-2.7l-.5-1.9c-.6-2.5-2.8-4.2-5.3-4.2h-4c-2.5 0-4.7 1.7-5.4 4.3z"/></svg>
                                                            <div>
                                                                <h6 class="mb-0 fw-bold text-uppercase">Additional Driver</h6>
                                                                <p class="mb-0">1st driver free <i>(€2/day for each additional)</i></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="align-items-baseline align-items-sm-center d-flex extra-controls flex-column flex-sm-row gap-3 mt-3 mt-md-0">
                                                        <div class="quantity-control d-flex align-items-center border rounded px-2">
                                                            <button class="btn btn-sm btn-link p-0 px-2 decrease-btn">−</button>
                                                            <span class="px-2 quantity">0</span>
                                                            <button class="btn btn-sm btn-link p-0 px-2 increase-btn">+</button>
                                                        </div>
                                                        <div class="extra-total text-nowrap">Total: <strong>€0.00</strong></div>
                                                        <button class="btn btn-outline-success btn-sm toggle-btn" type="button">SELECT</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div><!-- /row -->
                                </div><!-- /extras card -->

                                <!-- Booking Form (backend-ready): χρησιμοποιούμε το υπάρχον component -->
                                <div class="mt-4 rounded-2 shadow-sm overflow-hidden bg-white card p-0">
                                    <div class="complete-booking p-4 rounded-2 coverage">
                                        <div class="complete-booking d-flex align-items-center gap-2">
                                            <div class="text-brand">
                                                <h3 class="mb-0">Complete Your Booking</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-4">
                                        <?php
                                        // Αυτό περιέχει *όλα* τα πεδία που περιμένει το backend (Personal Details, Payment, Terms κλπ)
                                        // και κουμπί υποβολής. Το κρατάμε για 100% συμβατότητα με checkout().
                                        require_once __DIR__ . '/component/booking_form.php';
                                        ?>
                                    </div>
                                </div>
                                <!-- // Booking Form -->

                            </div><!-- /col-lg-9 -->
                        </div><!-- /row g-custom-x -->
                    </div>
                </div>
            </section>
        </form>
    </div>
    <!-- content close -->
</div>

<!-- Insurance JS -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const radios = document.querySelectorAll('input[name="insurancePlan"]');
  const basicCard = document.getElementById('basicCard');
  const fullCard  = document.getElementById('fullCard');
  const basicMessage = document.getElementById('basicMessage');
  const fullMessage  = document.getElementById('fullMessage');

  function updateInsuranceUI(value) {
    basicCard.classList.remove("active", "show-label");
    fullCard.classList.remove("active", "show-label");
    basicMessage.style.display = "none";
    fullMessage.style.display = "none";

    document.querySelectorAll("#comparisonTable th, #comparisonTable td")
      .forEach(cell => cell.classList.remove("highlight-col-basic","highlight-col-full"));

    if (value === 'basic') {
      basicCard.classList.add('active','show-label');
      basicMessage.style.display = 'block';
      document.querySelectorAll("thead tr th:nth-child(2), tbody tr td:nth-child(2)")
        .forEach(cell => cell.classList.add("highlight-col-basic"));
    } else {
      fullCard.classList.add('active','show-label');
      fullMessage.style.display = 'block';
      document.querySelectorAll("thead tr th:nth-child(3), tbody tr td:nth-child(3)")
        .forEach(cell => cell.classList.add("highlight-col-full"));
    }
  }

  radios.forEach(radio => radio.addEventListener('change', () => updateInsuranceUI(radio.value)));
  const checked = document.querySelector('input[name="insurancePlan"]:checked');
  if (checked) updateInsuranceUI(checked.value);
});
</script>

<style>
.form-check-label{font-size:.95rem}
.insurance-toggle-wrapper{max-width:720px;margin:2rem auto}
.insurance-plan-options{display:flex;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem}
.insurance-option{flex:1 1 250px;border:2px solid #ccc;border-radius:10px;padding:1.25rem;cursor:pointer;transition:.3s;position:relative;background:#fff}
label#basicCard.active{border-color:#cccccc;background:#fff3cd}
label#fullCard.active{border-color:#198754;background:#e9f7ef}
.insurance-option.show-label::after{content:"Included in your booking";position:absolute;top:-20px;left:20px;background:#000;color:#fff;padding:2px 8px;border-radius:5px;font-weight:bold;font-size:14px}
.insurance-option input[type=radio]{display:none}
.insurance-message{padding:1rem 1.25rem;border-radius:.5rem;border:1px solid;display:none}
.insurance-message.success{background:#d1e7dd;border-color:#badbcc;color:#0f5132;padding-left:90px}
.insurance-message.warning{background:#fff3cd;border-color:#ffeeba;color:#856404;margin-top:30px;padding-left:80px}
#basicMessage:before{content:"";background-image:url(icons/warning.svg);transform:translateY(-50%);position:absolute;top:50%;left:20px;width:40px;height:40px;background-repeat:no-repeat}
#fullMessage:before{content:"";background-image:url(icons/stars.svg);transform:translateY(-50%);position:absolute;top:50%;left:20px;width:60px;height:60px}
.highlight-col-basic{background:#fff3cd!important;color:#906c00}
.highlight-col-full{background:#e9f7ef!important;color:#198754}
#thBasic{color:#906c00} #thFull{color:#22592f}
.text-warning{color:#906c00!important} .text-success{color:#22592f!important}
</style>

<!-- Extras JS (sync με backend) -->
<script>
document.addEventListener("DOMContentLoaded", () => {
  const extras   = document.querySelectorAll(".extra-box");
  const hiddenWrap = document.getElementById("extras-hidden");

  function syncHidden(extraId, qty){
    hiddenWrap.querySelectorAll(`[data-extra="${extraId}"]`).forEach(n => n.remove());
    if (qty > 0) {
      const idInput = document.createElement('input');
      idInput.type = 'hidden';
      idInput.name = 'extra_id[]';
      idInput.value = extraId;
      idInput.setAttribute('data-extra', extraId);
      hiddenWrap.appendChild(idInput);

      const valInput = document.createElement('input');
      valInput.type = 'hidden';
      valInput.name = `extra_value[${extraId}]`;
      valInput.value = qty;
      valInput.setAttribute('data-extra', extraId);
      hiddenWrap.appendChild(valInput);
    }
  }

  extras.forEach(box => {
    const isFixed  = box.dataset.quantity === 'fixed';
    const qtySpan  = box.querySelector(".quantity");
    const totalLbl = box.querySelector(".extra-total strong");
    const btnPlus  = box.querySelector(".increase-btn");
    const btnMinus = box.querySelector(".decrease-btn");
    const btnToggle= box.querySelector(".toggle-btn");

    const price   = parseFloat(box.dataset.price || '0');
    const days    = parseInt(box.dataset.days || '1', 10);
    const max     = box.dataset.max ? parseInt(box.dataset.max, 10) : Infinity;
    const extraId = parseInt(box.dataset.id, 10);

    const updateTotal = () => {
      let qty = isFixed ? (box.classList.contains("selected") ? 1 : 0) : parseInt(qtySpan?.innerText || '0', 10);

      // Additional Driver (id=8): first driver free
      let chargeQty = qty;
      if (extraId === 8) chargeQty = Math.max(0, qty - 1);

      const total = (chargeQty * price * days).toFixed(2);
      if (totalLbl) totalLbl.innerText = `€${total}`;
      if (btnToggle) btnToggle.innerText = qty > 0 ? "SELECTED" : "SELECT";
      box.classList.toggle("selected", qty > 0);

      syncHidden(extraId, qty);
    };

    if (!isFixed) {
      btnPlus?.addEventListener("click", () => {
        let v = parseInt(qtySpan.innerText || '0', 10);
        if (v < max) { qtySpan.innerText = v + 1; updateTotal(); }
      });
      btnMinus?.addEventListener("click", () => {
        let v = parseInt(qtySpan.innerText || '0', 10);
        if (v > 0) { qtySpan.innerText = v - 1; updateTotal(); }
      });
    }

    btnToggle?.addEventListener("click", () => {
      if (isFixed) {
        box.classList.toggle("selected");
      } else {
        let v = parseInt(qtySpan.innerText || '0', 10);
        qtySpan.innerText = v > 0 ? 0 : 1;
      }
      updateTotal();
    });

    updateTotal();
  });
});
</script>

<style>
.extra-box.selected{background:linear-gradient(90deg, rgb(26 43 79) 1%, rgb(12 112 255) 99.98%);color:#fff}
.extra-box.selected .extra-info p,.extra-box.selected button,.extra-box.selected .extra-total,.extra-box.selected .extra-info h6{color:#fff}
.extra-box.selected button:active,.extra-box.selected button:focus{color:#000!important}
.quantity-control span{min-width:24px;text-align:center}
.extra-box[data-quantity="fixed"] .quantity-control{display:none!important}
.quantity-control .btn-link:hover{box-shadow:none;background:#959595}
</style>

<!-- (προαιρετικά) Bootstrap popovers init αν έχεις σχετικά data-bs-toggle="popover" -->
<script>
document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function(el) {
  if (window.bootstrap && bootstrap.Popover) {
    new bootstrap.Popover(el, {container:'body', trigger:'hover', html:true, placement:'top'});
  }
});
</script>


<?php
$__files = get_included_files();
error_log("Included files count=".count($__files));
// προαιρετικά: foreach ($__files as $f) error_log($f);