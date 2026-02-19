<?php

$count = count($tpl['cars']);
if ($count > 0) {
    foreach ($tpl['cars'] as $key => $value) {
        ?>

<?php
  $modalId  = 'infoModal-' . (int)$value['id'];
  $labelId  = 'infoModalLabel-' . (int)$value['id'];
?>

<!-- GzFront / car list php -->
<!-- vehicle modal -->

<div class="modal modal-slide-down vehicle-modal" id="<?php echo $modalId; ?>"
     tabindex="-1" aria-labelledby="<?php echo $labelId; ?>"
     aria-hidden="true" data-bs-backdrop="true" data-bs-keyboard="true">

    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content border-0 rounded-4 overflow-hidden">
                  <!-- Close Button -->

                    <!-- <button class="btn-left btn-main btn-outline-light modal-select shadow-sm"  data-bs-dismiss="modal" aria-label="Close">BACK</button> -->
                     <button type="button" class="btn-close position-absolute end-0 m-3 z-1" data-bs-dismiss="modal" aria-label="Close"></button>

                  <!-- Header -->
                <div class="modal-header-custom mt-5 mt-lg-0 text-center text-white">
                     <h3 class="m-0" id="<?php echo $labelId; ?>">
                        <?php echo $value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']; ?>
                    </h3>
                    <div><?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?></div>
                    <p class="mt-2 mb-0">A modern full-size SUV offering ample interior space, advanced safety features,<br>and a smooth, fuel-efficient ride ideal for family trips.</p>
                  </div>

                  <!-- Vehicle Image -->
                  <div class="carimage text-center">
                    <!-- <img src="https://designet.gr/templates/img/jeep-renegade.png" alt="Car Image" class="img-fluid" style="max-height: 200px;"> -->

                          <?php
                          $hasImage = !empty($value['cargallery'][0]['medium']) && file_exists(UPLOAD_PATH . 'cars/medium/' . $value['cargallery'][0]['medium']);
                          if ($hasImage) { ?>
                            <img class="img-thumbnail"
                                alt="<?php echo $value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']; ?> <?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?>"
                                title="<?php echo $value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']; ?> <?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?>"
                                src="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/medium/<?php echo $value['cargallery'][0]['medium']; ?>"
                                style="max-height:200px;width:auto;height:auto;object-fit:contain;">
                            <?php foreach ($tpl['cars'][$key]['cargallery'] as $keys => $valueimg) {
                              if ($keys > 0) { ?>
                                <a style="display:none;" href="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/original/<?php echo $valueimg['medium']; ?>" class="gz-gallery" rel="group<?php echo $valueimg['car_id']; ?>">
                                  <img class="img-thumbnail" src="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/medium/<?php echo $valueimg['medium']; ?>">
                                </a>
                            <?php } } ?>
                          <?php } else { ?>
                            <img class="img-thumbnail" src="<?php echo INSTALL_URL ?>application/web/img/no-image.png" alt="no image"
                                style="max-height:200px;width:auto;height:auto;object-fit:contain;">
                          <?php } ?>


                  </div>
        <div class="modal-body">

          <div>
              <!-- Feature Cards -->
              <div class="infoModal-bg bg-white pt100">
                <div class="row g-4 modal-features">

                    <div class="col-md-8">
                      <div class="row g-2">
                                    <!-- Policies & Extras -->
                                  <div class="col-md-9 offset-lg-1">
                                    <h4 class="align-items-lg-center d-lg-flex fs-3 fw-semibold m-0 text-primary">
                                      Worry-Free Rental Benefits</h4>
                                      <p class="col-12 col-md-11 fontsize18 modal-message">Everything you need for a smooth experience already included or <span class="fw-bold">just one click away</span></p>
                                    <!-- <ul class="policies list-unstyled mt-3">
                                      <li><span aria-hidden="true" class="icon_check"></span><strong class="text-primary">Collision Damage Waiver (C.D.W.)</strong><br><span>maximum excess: €1.600</span></li>
                                      <li><span aria-hidden="true" class="icon_check"></span> <strong class="text-primary">Optional Insurance (FDW)</strong><br><span>No credit card hold required</span></li>
                                      <li><span aria-hidden="true" class="icon_check"></span> <strong class="text-primary">Free cancellation</strong><br><span>at least 24 hours' notice</span></li>
                                      <li><span aria-hidden="true" class="icon_check"></span> <strong class="text-primary">Return the vehicle</strong><br><span>with same fuel level as on pickup</span></li>
                                      <li><span aria-hidden="true" class="icon_check"></span> <strong class="text-primary">One-Way Rental</strong><br><span>Available on request</span></li>
                                      <li><span aria-hidden="true" class="icon_check"></span> <strong class="text-primary">Night Delivery</strong><br><span>Small surcharge</span></li>
                                      <li><span aria-hidden="true" class="icon_check"></span> <strong class="text-primary">Pay in cash</strong><br><span>upon receipt of car</span></li>
                                      <li><span aria-hidden="true" class="icon_check"></span> <strong class="text-primary">24Η Phone & Road Assistance</strong><br><span>upon receipt of car</span></li>
                                    </ul> -->
                                  </div>
                        <!-- Left Column -->
                        <div class="col-md-5 offset-lg-1">
                          <h4 class="text-primary">What's Included</h4>
                          <ul class="list-unstyled">
                            <li><span class="icon_check"></span> CDW & Theft Insurance</li>
                            <li><span class="icon_check"></span> Roadside Assistance</li>
                            <li><span class="icon_check"></span> VAT & Local Taxes</li>
                            <li><span class="icon_check"></span> Unlimited Mileage</li>
                            <li><span class="icon_check"></span> Free Second Driver</li>
                          </ul>
                          <h4 class="text-primary mt-4">Payment & Booking</h4>
                          <ul class="list-unstyled">
                            <li><span class="icon_check"></span> Pay on Arrival</li>
                            <li><span class="icon_check"></span> No Credit Card Required</li>
                            <li><span class="icon_check"></span> No Hidden Fees</li>
                            <li><span class="icon_check"></span> No Deposit Needed</li>
                          </ul>
                        </div>
                        <!-- Right Column -->
                        <div class="col-md-6">
                          <h4 class="text-primary">Driver & Requirements</h4>
                          <ul class="list-unstyled">
                            <li><span class="icon_check"></span> Minimum age: 21 years</li>
                            <li><span class="icon_check"></span> Valid Driving License (1+ year)</li>
                            <li><span class="icon_check"></span> Free Additional Driver</li>
                          </ul>
                          <h4 class="text-primary mt-4">Fuel & Cancellation</h4>
                          <ul class="list-unstyled">
                            <li><span class="icon_check"></span> Fuel Policy: Same to Same</li>
                            <li><span class="icon_check"></span> Free Cancellation up to 24h</li>
                          </ul>
                        </div>
                      </div>
                    </div>



                <!-- Summary Section -->
                <div class="col-md-4">
                  <div class="row gap-2 gap-md-4">
                                    <!-- LIMITED OFFER modal -->
                                      <?php
                                          if (!empty($value['special_offer'])) {
                                        ?>
                                        <div class="">
                                    <img
                                        src="<?php echo INSTALL_URL ?>/application/web/img/new/limited.png"
                                        alt="<?php echo htmlspecialchars($offerTitle); ?>"
                                        class="limited d-none d-sm-inline-block img-fluid flex-shrink-0">
                                      </div>
                                      <?php
                                      }
                                      ?>
                                  <!-- //LIMITED OFFER modal-->



                      <div class="row">
                          <div class="col-md-12 col-sm-6">
                          <div class="text-uppercase pickup_info"><strong>Pickup</strong></div>
                          <!-- June 12, 2025 • 10:00 AM -->
                          <strong class="text-black-50 m-0 text-primary"> <?php echo $_POST['pickup']; ?> • <?php echo $_POST['pickup_time']; ?>
                            <!-- Heraklion airport --></strong>
                          <div><strong><?php echo $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location']; ?></strong></div>
                        </div>
                        <div class="col-md-12 col-sm-6 mt-3 mt-md-3 mt-sm-0">
                          <div class="text-uppercase dropoff_info"><strong>Return</strong></div>
                          <strong class="text-primary m-0 text-black-50 "><?php echo $_POST['return']; ?> • <?php echo $_POST['return_time']; ?></strong>
                          <div><strong><?php echo $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location']; ?></strong></div>
                        </div>
                    </div>
                    <div class="row">
                      <div class="col-md-12 mt-3 mt-md-0">
                        <div class="text-center"><strong class="text-uppercase mr10">Total Price</strong>
                        <!-- for x day (s) -->
                        <strong class="text-muted fordays"><?php //echo sprintf('Rate Available for %d %s', (int)$tpl['days'], ($tpl['days'] > 1 ? 'day(s)' : 'day')); ?></strong>
                        </div>
                      <div class="d-flex gap-2 justify-content-center">
                        <span class="oldprice fs-4 text-strike-x fw-bold">€155</span>
                        <span class="newprice fs-3 fw-bold text-logo"><?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $value['prices']); ?></span>
                      </div>
                        </div>
                        <div class="align-items-center d-flex flex-column justify-content-end mb-1 mb-lg-0 mt-3 px-2">
                          <div><strong class="">All Taxes Included</strong></div>

                          <button type="submit" form="item-frm-id-<?php echo $value['id']; ?>" name="continue" value="<?php echo __('continue'); ?>" class="modal-select btn btn-block btn-main btn-right p-3 ripple-surface select_cars_btn shadow-sm"> SELECT </button>

                        </div>
                      </div>
                    <div class="alert alert-info mt-0">
                      <strong class="align-items-center d-inline-flex m-0 p-0"><img src="<?php echo INSTALL_URL ?>application/web/img/new/icons/shield.svg" alt="zero excess" class="me-2" style="width:24px;height:24px;">
                        Want full coverage with zero excess?</strong><br>
                      Select our Full Damage Waiver (FDW) during booking – <strong>no credit card hold needed</strong>.
                    </div>
                  </div>
                </div>

                                  <!-- Vehicle Features -->
                                  <div class="col-md-4 d-none">
                                    <h4 class="text-muted fw-semibold">Vehicle Features</h4>
                                    <ul class="list-unstyled mt-3 icon-list">
                                      <li>  <img src="https://designet.gr/templates/icons/mileage.svg" alt="" class="icon" aria-hidden="true">Unlimited mileage included</li>
                                      <li>  <img src="https://designet.gr/templates/icons/gazoline.svg" alt="" class="icon" aria-hidden="true">Gasoline engine</li>
                                      <li>  <img src="https://designet.gr/templates/icons/transmission.svg" alt="" class="icon" aria-hidden="true">Automatic transmission</li>
                                      <li>  <img src="https://designet.gr/templates/icons/small-luggage.svg" alt="" class="icon" aria-hidden="true">2 small hand luggage</li>
                                      <li>  <img src="https://designet.gr/templates/icons/large-luggage.svg" alt="" class="icon" aria-hidden="true">3 Large suitcases</li>
                                      <li>  <img src="https://designet.gr/templates/icons/bluetooth.svg" alt="" class="icon" aria-hidden="true">Bluetooth, USB ports</li>
                                      <li>  <img src="https://designet.gr/templates/icons/passengers.svg" alt="" class="icon" aria-hidden="true">5 Passengers</li>
                                      <li>  <img src="https://designet.gr/templates/icons/aircondition.svg" alt="" class="icon" aria-hidden="true">Air conditioning</li>
                                    </ul>
                                  </div>
                </div>

                <!-- Divider -->
                <!-- <hr class="my-4 shape"> -->


              </div>



            </div>
            <!-- /.content -->
              <!-- Footer Links -->


          </div>

      </div>
    </div>
</div>

        <style>
              @media only screen and (max-width:75em) { /*1200px*/
            .panel-body.wht {
                  display: none;
              }
          }
          @media only screen and (max-width:47.9375em) {  /*767px*/
            .price-text {
                line-height: 120%!important;
                display: block;
            }
          }
          @media only screen and (min-width:300px) and (max-width:767px) {
            .col-dd-8 {
              width:70%!important;
            }
            .col-dd-4 {
              width:30%!important
            }
          }
          .pricediv {
              border: none!important;
              padding: 0px!important;
              margin: 0px!important;
              background-color: white!important;
              line-height: 120%!important;
            box-shadow:none!important;
          }
          .my-auto {
              margin: auto!important;
          }
          /* price */
          .clsPriceNorm {
              font-size: 42px;
              font-weight: 700;
              color: #333;
              margin: auto;
              line-height: 100%;
          }
          .perday-price {
              font-size: 15px;
              color: #a1a1a1;
            margin-top:0px!important;
            margin-bottom:20px!important;
          }
          .initial-price {
              font-size: 26px;
              text-decoration: line-through;
              color: #e81346;
          }
          .price-text {
              font-size: 15px!important;
              color:#a1a1a1;
          }
          @media (max-width: 479px) {
              .clsPriceNorm {
              font-size: 34px;
          }
          }
        </style>

        <div class="mg-2 shadow-md">
            <form id="item-frm-id-<?php echo $value['id']; ?>" name="item-frm-<?php echo $value['id']; ?>" method="post" action="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL; ?>extra.html">
        <div class="car-container mb-3">
          <!-- NEW car header -->
           <div class="car-header d-flex flex-column flex-md-row align-items-start align-items-md-center gap-2 gap-md-3">

  <!-- Left block: titles + labels -->
  <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center gap-2 flex-grow-1 order-1">

    <!-- Titles -->
    <div class="car-title">
      <h3 class="m-0"><?php echo $value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']; ?></h3>
      <h5 class="m-0 fw-normal text-muted"><?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?></h5>
    </div>


    <!-- Labels: down from titles in mobile, next to them in lg+ -->
    <div class="car-labels d-flex align-items-center gap-2">


<?php
$targetId  = 3; $cssClass  = 'frequently-hired'; $iconFile  = 'frequently-hired.svg';
if (!empty($value['attributes'])) {
    foreach ($value['attributes'] as $attribute) {
        if (!empty($attribute['id']) && (int)$attribute['id'] === (int)$targetId) {
            $langId = $tpl['select_language']['id'] ?? null;
            $title  = $langId && !empty($attribute['i18n'][$langId]['title']) ? $attribute['i18n'][$langId]['title'] : '';
            $desc   = $langId && !empty($attribute['i18n'][$langId]['description']) ? $attribute['i18n'][$langId]['description'] : $title;
            ?>
            <div class="<?php echo $cssClass; ?> d-inline-flex align-items-center gap-1">
              <img src="<?php echo INSTALL_URL ?>application/web/img/new/icons/<?php echo $iconFile; ?>" alt="<?php echo htmlspecialchars($desc); ?>">
              <span><?php echo htmlspecialchars($title); ?></span>
            </div>
            <?php
            break;
        }
    }
}
?>

<?php
$targetId  = 2; $cssClass  = 'hybrid'; $iconFile  = 'hybrid.svg';
if (!empty($value['attributes'])) {
    foreach ($value['attributes'] as $attribute) {
        if (!empty($attribute['id']) && (int)$attribute['id'] === (int)$targetId) {
            $langId = $tpl['select_language']['id'] ?? null;
            $title  = $langId && !empty($attribute['i18n'][$langId]['title']) ? $attribute['i18n'][$langId]['title'] : '';
            $desc   = $langId && !empty($attribute['i18n'][$langId]['description']) ? $attribute['i18n'][$langId]['description'] : $title;
            ?>
            <div class="<?php echo $cssClass; ?> d-inline-flex align-items-center gap-1">
              <img src="<?php echo INSTALL_URL ?>application/web/img/new/icons/<?php echo $iconFile; ?>" alt="<?php echo htmlspecialchars($desc); ?>">
              <span><?php echo htmlspecialchars($title); ?></span>
            </div>
            <?php
            break;
        }
    }
}
?>


    </div>
  </div>


<!-- LIMITED OFFER -->
     <?php
         if (!empty($value['special_offer'])) {
       ?>
       <div class="d-md-none position-absolute special-offer-mobile">Limited Offer</div>
  <div class="car-offer d-flex align-items-center gap-2 order-3 order-md-2 w-100 w-md-auto ms-md-auto flex-wrap justify-content-md-end">
    <img
      src="<?php echo INSTALL_URL ?>/application/web/img/new/limited.png"
      alt="<?php echo htmlspecialchars($offerTitle); ?>"
      class="limited d-none d-md-inline-block img-fluid flex-shrink-0">
  </div>
    <?php
     }
    ?>
<!-- //LIMITED OFFER -->
</div>

          <!-- // NEW car header -->
          <div class="de-item-list">
            <div class="d-img position-relative">


<?php
$targetId  = 7; $cssClass  = 'special-offer'; $iconFile  = 'special-offer.svg';
if (!empty($value['attributes'])) {
    foreach ($value['attributes'] as $attribute) {
        if (!empty($attribute['id']) && (int)$attribute['id'] === (int)$targetId) {
            $langId = $tpl['select_language']['id'] ?? null;
            $title  = $langId && !empty($attribute['i18n'][$langId]['title']) ? $attribute['i18n'][$langId]['title'] : '';
            $desc   = $langId && !empty($attribute['i18n'][$langId]['description']) ? $attribute['i18n'][$langId]['description'] : $title;
            ?>
            <div class="frequently-hired <?php echo $cssClass; ?>">
              <img src="<?php echo INSTALL_URL ?>application/web/img/new/icons/<?php echo $iconFile; ?>" alt="<?php echo htmlspecialchars($desc); ?>">
              <?php echo htmlspecialchars($title); ?>
            </div>
            <?php
            break;
        }
    }
}
?>


              <div class="booking-item-car-img col-11 col-lg-12 col-md-8 col-sm-6 col-xs-10 mx-auto">
                <?php
                $hasImage = !empty($value['cargallery'][0]['medium']) && file_exists(UPLOAD_PATH . 'cars/medium/' . $value['cargallery'][0]['medium']);
                if ($hasImage) { ?>
                  <img class="img-thumbnail"
                      alt="<?php echo $value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']; ?> <?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?>"
                      title="<?php echo $value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']; ?> <?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?>"
                      src="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/medium/<?php echo $value['cargallery'][0]['medium']; ?>"
                      style="width:100%;height:auto;">
                  <?php foreach ($tpl['cars'][$key]['cargallery'] as $keys => $valueimg) {
                    if ($keys > 0) { ?>
                      <a style="display:none;" href="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/original/<?php echo $valueimg['medium']; ?>" class="gz-gallery" rel="group<?php echo $valueimg['car_id']; ?>">
                        <img class="img-thumbnail" src="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/medium/<?php echo $valueimg['medium']; ?>">
                      </a>
                  <?php } } ?>
                <?php } else { ?>
                  <img class="img-thumbnail" src="<?php echo INSTALL_URL ?>application/web/img/no-image.png" alt="no image" style="width:100%;height:auto;">
                <?php } ?>
              </div>

              <!-- car icons -->
              <div class="car-icons">
                <div class="car-icons__item">
                  <!-- Seats -->
                  <svg width="19" height="23" viewBox="0 0 19 23" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 12.6125C11.967 12.6125 14.3294 13.4955 16.0674 15.0607C17.8043 16.6251 18.7753 18.7415 18.7754 20.9426C18.7754 21.1989 18.6622 21.4506 18.4521 21.6398C18.2412 21.8298 17.95 21.9406 17.6426 21.9406C17.3353 21.9405 17.0449 21.8297 16.834 21.6398C16.6238 21.4506 16.5107 21.199 16.5107 20.9426C16.5106 19.2543 15.766 17.6402 14.4492 16.4543C13.1331 15.269 11.3522 14.6066 9.5 14.6066C7.6478 14.6066 5.86692 15.269 4.55078 16.4543C3.23403 17.6402 2.48939 19.2543 2.48926 20.9426C2.48926 21.199 2.37618 21.4506 2.16602 21.6398C1.95513 21.8297 1.66474 21.9405 1.35742 21.9406C1.05 21.9406 0.758797 21.8298 0.547852 21.6398C0.33783 21.4506 0.224609 21.1989 0.224609 20.9426C0.224737 18.7415 1.1957 16.6251 2.93262 15.0607C4.67065 13.4955 7.03295 12.6125 9.5 12.6125ZM7.50098 0.74823C8.33548 0.43693 9.24443 0.326078 10.1377 0.424988L10.5195 0.480652C11.4064 0.639555 12.2281 1.00209 12.9062 1.5285L13.1885 1.76385C13.8239 2.33614 14.2794 3.04381 14.5166 3.81464L14.6045 4.14862C14.8032 5.04842 14.7012 5.98189 14.3105 6.83124C13.9198 7.6807 13.2565 8.41069 12.4004 8.92596C11.5438 9.44142 10.5341 9.71796 9.5 9.71796C8.11276 9.71796 6.78601 9.22154 5.81152 8.34393C4.83796 7.46705 4.29688 6.28268 4.29688 5.05389C4.29692 4.25189 4.52721 3.46377 4.96582 2.76581L5.16699 2.47186C5.66494 1.80077 6.34844 1.25661 7.15039 0.892761L7.50098 0.74823ZM9.5 2.38495C8.82422 2.38495 8.16979 2.59643 7.64648 2.9826L7.42969 3.15839C6.87651 3.65668 6.56061 4.33803 6.56055 5.05389C6.56055 5.58741 6.73661 6.1068 7.0625 6.54608C7.38817 6.98502 7.84859 7.32434 8.38281 7.52362C8.9169 7.7228 9.50366 7.77437 10.0693 7.67303C10.6351 7.57167 11.1581 7.32067 11.5703 6.9494C11.9826 6.57795 12.2665 6.10153 12.3818 5.57928C12.4972 5.05663 12.4375 4.51517 12.2119 4.0246C11.9865 3.53449 11.6065 3.11969 11.124 2.82928C10.6415 2.53894 10.0764 2.38495 9.5 2.38495Z" fill="#474747" stroke="white" stroke-width="0.45"></path>
                                              </svg>
                  <span class="car-icons__label"><?php echo (int)$value['passengers']; ?></span>
                </div>

                 <?php
                  $bigBags   = isset($value['large_bags']) ? (int)$value['large_bags'] : (int)$value['bags_large'];
                  $smallBags = isset($value['small_bags']) ? (int)$value['small_bags'] : (int)$value['bags'];
                ?>

				<?php /*
                  $bigBags   = isset($value['large_bags']) ? (int)$value['large_bags'] : (isset($value['big_bags']) ? (int)$value['big_bags'] : 0);
                  $smallBags = isset($value['small_bags']) ? (int)$value['small_bags'] : (int)$value['bags'];
                */
				?>
                <div class="car-icons__item">
                  <!-- Large Bag -->
                  <svg width="28" height="24" viewBox="0 0 28 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 6.05411C9 4.91748 9 4.34916 9.12778 3.88288C9.47453 2.61755 10.4853 1.6292 11.7794 1.29016C12.2563 1.16522 12.8375 1.16522 14 1.16522C15.1625 1.16522 15.7438 1.16522 16.2206 1.29016C17.5146 1.6292 18.5255 2.61755 18.8723 3.88288C19 4.34916 19 4.91748 19 6.05411M5.5 23.1652H22.5C23.9001 23.1652 24.6003 23.1652 25.135 22.8988C25.6054 22.6645 25.9879 22.2905 26.2275 21.8306C26.5 21.3077 26.5 20.6231 26.5 19.2541V9.96522C26.5 8.5962 26.5 7.91169 26.2275 7.3888C25.9879 6.92884 25.6054 6.55489 25.135 6.32054C24.6003 6.05411 23.9001 6.05411 22.5 6.05411H5.5C4.09986 6.05411 3.3998 6.05411 2.86503 6.32054C2.39461 6.55489 2.01216 6.92884 1.77249 7.3888C1.5 7.91169 1.5 8.5962 1.5 9.96522V19.2541C1.5 20.6231 1.5 21.3077 1.77249 21.8306C2.01216 22.2905 2.39461 22.6645 2.86503 22.8988C3.3998 23.1652 4.09987 23.1652 5.5 23.1652Z" stroke="#474747" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                  <span class="car-icons__label"><?php echo $bigBags; ?></span>
                </div>

                <div class="car-icons__item">
                  <!-- Small Bag -->
                  <svg width="22" height="24" viewBox="0 0 22 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.2 6.05411C7.2 4.91748 7.2 4.34916 7.29711 3.88288C7.56064 2.61755 8.32886 1.6292 9.31233 1.29016C9.67475 1.16522 10.1165 1.16522 11 1.16522C11.8835 1.16522 12.3253 1.16522 12.6877 1.29016C13.6711 1.6292 14.4394 2.61755 14.7029 3.88288C14.8 4.34916 14.8 4.91748 14.8 6.05411M4.54 23.1652H17.46C18.5241 23.1652 19.0562 23.1652 19.4626 22.8988C19.8201 22.6645 20.1108 22.2905 20.2929 21.8306C20.5 21.3077 20.5 20.6231 20.5 19.2541V9.96522C20.5 8.5962 20.5 7.91169 20.2929 7.3888C20.1108 6.92884 19.8201 6.55489 19.4626 6.32054C19.0562 6.05411 18.5241 6.05411 17.46 6.05411H4.54C3.4759 6.05411 2.94385 6.05411 2.53742 6.32054C2.17991 6.55489 1.88924 6.92884 1.70709 7.3888C1.5 7.91169 1.5 8.5962 1.5 9.96522V19.2541C1.5 20.6231 1.5 21.3077 1.70709 21.8306C1.88924 22.2905 2.17991 22.6645 2.53742 22.8988C2.94385 23.1652 3.4759 23.1652 4.54 23.1652Z" stroke="#474747" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                  <span class="car-icons__label"><?php echo $smallBags; ?></span>
                </div>

                <div class="car-icons__item">
                  <!-- A/C -->
                      <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="mask0_30_335" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="23" height="23"><path d="M0.5 0.165222H22.5V22.1652H0.5V0.165222Z" fill="white"></path></mask><g mask="url(#mask0_30_335)"><path d="M11.5 14.6027V21.3058" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11.5 1.0246V7.72772" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M13.6484 2.21187L11.5 4.29022L9.35156 2.14178" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.35156 20.1186L11.5 18.0402L13.6484 20.1887" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M8.0625 11.1652H1.35938" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M21.6406 11.1652H14.9375" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M20.4534 13.3137L18.375 11.1652L20.5234 9.01678" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M2.54664 9.01678L4.625 11.1652L2.47656 13.3137" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></g><path d="M9.05078 13.6144L6.34375 16.3215" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M16.6563 6.00897L13.9492 8.716" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.07227 8.73749L6.34375 6.00897" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M16.6563 16.3215L13.9492 13.6144" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><mask id="mask1_30_335" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="23" height="23"><path d="M0.5 0.165222H22.5V22.1652H0.5V0.165222Z" fill="white"></path></mask><g mask="url(#mask1_30_335)"><path d="M11.5 7.72772C13.3985 7.72772 14.9375 9.26673 14.9375 11.1652C14.9375 13.0637 13.3985 14.6027 11.5 14.6027C9.60151 14.6027 8.0625 13.0637 8.0625 11.1652C8.0625 9.26673 9.60151 7.72772 11.5 7.72772Z" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></g></svg>
                  <span class="car-icons__label"><?php echo ($value['air_conditioning'] == 'T') ? 'A/C' : '-'; ?></span>
                </div>

                <div class="car-icons__item">
                  <!-- Transmission -->
                  <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.113 5.10591C19.9711 5.10591 20.6667 4.41031 20.6667 3.55224C20.6667 2.69417 19.9711 1.99857 19.113 1.99857C18.2549 1.99857 17.5593 2.69417 17.5593 3.55224C17.5593 4.41031 18.2549 5.10591 19.113 5.10591Z" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11.5 5.10591C12.358 5.10591 13.0536 4.41031 13.0536 3.55224C13.0536 2.69417 12.358 1.99857 11.5 1.99857C10.6419 1.99857 9.94629 2.69417 9.94629 3.55224C9.94629 4.41031 10.6419 5.10591 11.5 5.10591Z" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M3.88692 5.10591C4.74499 5.10591 5.4406 4.41031 5.4406 3.55224C5.4406 2.69417 4.74499 1.99857 3.88692 1.99857C3.02885 1.99857 2.33325 2.69417 2.33325 3.55224C2.33325 4.41031 3.02885 5.10591 3.88692 5.10591Z" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M3.88692 20.3319C4.74499 20.3319 5.4406 19.6363 5.4406 18.7782C5.4406 17.9202 4.74499 17.2245 3.88692 17.2245C3.02885 17.2245 2.33325 17.9202 2.33325 18.7782C2.33325 19.6363 3.02885 20.3319 3.88692 20.3319Z" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11.5 20.3319C12.358 20.3319 13.0536 19.6363 13.0536 18.7782C13.0536 17.9202 12.358 17.2245 11.5 17.2245C10.6419 17.2245 9.94629 17.9202 9.94629 18.7782C9.94629 19.6363 10.6419 20.3319 11.5 20.3319Z" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M19.113 5.1059V9.45618C19.113 10.3142 18.4173 11.0099 17.5593 11.0099H3.88696V17.2245" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M3.88696 11.0099V5.1059" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11.5 5.1059V17.2245" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M19.113 20.3319C19.9711 20.3319 20.6667 19.6363 20.6667 18.7782C20.6667 17.9202 19.9711 17.2245 19.113 17.2245C18.2549 17.2245 17.5593 17.9202 17.5593 18.7782C17.5593 19.6363 18.2549 20.3319 19.113 20.3319Z" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M19.1128 14.1172V17.2246" stroke="#474747" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                  <span class="car-icons__label">
                    <?php $t = __('transmission_short_array'); echo $t[$value['transmission']]; ?>
                  </span>
                </div>
              </div>
              <!-- /car icons -->
            </div>

            <div class="d-info align-baseline">
              <div class="d-text">
                <div class="d-atr-group">

                  <?php
                  $targetId  = 8; $cssClass  = 'features-green'; $iconFile  = 'guaranteed-car-model.svg';
                  if (!empty($value['attributes'])) {
                      foreach ($value['attributes'] as $attribute) {
                          if (!empty($attribute['id']) && (int)$attribute['id'] === (int)$targetId) {
                              $langId = $tpl['select_language']['id'] ?? null;
                              $title  = $langId && !empty($attribute['i18n'][$langId]['title']) ? $attribute['i18n'][$langId]['title'] : '';
                              $desc   = $langId && !empty($attribute['i18n'][$langId]['description']) ? $attribute['i18n'][$langId]['description'] : $title;
                              ?>
                              <div class="<?php echo $cssClass; ?> frequently-hired mb-3">
                                <img src="<?php echo INSTALL_URL ?>application/web/img/new/icons/<?php echo $iconFile; ?>" alt="<?php echo htmlspecialchars($desc); ?>">
                                &nbsp;<?php echo htmlspecialchars($title); ?>
                              </div>
                              <?php
                              break;
                          }
                      }
                  }
                  ?>


                  <!-- features list (mapped from old template keys where possible) -->
                  <ul class="features-list collapsed">
                    <li><span aria-hidden="true" class="icon_check"></span>
                      <a href="javascript:void(0);" tabindex="0"
                        data-bs-toggle="popover" data-bs-trigger="hover"
                        data-bs-html="true" title="<?php echo __('free_cancelation'); ?>"
                        data-bs-content="<?php echo __('free_cancelation'); ?>">
                        <?php echo __('free_cancelation'); ?>
                      </a>
                    </li>
                    <li><span aria-hidden="true" class="icon_check"></span>
                      <a href="javascript:void(0);" tabindex="0"
                        data-bs-toggle="popover" data-bs-trigger="hover"
                        data-bs-html="true" title="<?php echo __('included_taxes'); ?>"
                        data-bs-content="<?php echo __('included_taxes'); ?>">
                        <?php echo __('included_taxes'); ?>
                      </a>
                    </li>
                    <li><span aria-hidden="true" class="icon_check"></span>
                      <a href="javascript:void(0);" tabindex="0"
                        data-bs-toggle="popover" data-bs-trigger="hover"
                        data-bs-html="true" title="<?php echo __('free_modification'); ?>"
                        data-bs-content="<?php echo __('free_modification'); ?>">
                        <?php echo __('free_modification'); ?>
                      </a>
                    </li>
                    <li><span aria-hidden="true" class="icon_check"></span>
                      <a href="javascript:void(0);" tabindex="0"
                        data-bs-toggle="popover" data-bs-trigger="hover"
                        data-bs-html="true" title="<?php echo __('cdw_insurance'); ?>"
                        data-bs-content="<?php echo __('cdw_insurance'); ?>">
                        <?php echo __('cdw_insurance'); ?>
                      </a>
                    </li>
                  </ul>
                  <div class="mt-2">
                    <span class="toggle-features-btn">More features</span>
                  </div>
                </div>
              </div>
            </div>

            <?php
              $costperday = ($tpl['days'] > 0) ? number_format($value['prices'] / $tpl['days'], 2, ".", "") : number_format($value['prices'], 2, ".", "");
            ?>
            <div class="d-price text-center text-md-end">
              <div class="mt-4">
                <span class="mb-3"><?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $value['prices']); ?></span>
                <span><?php echo __('price_per_day'); ?>: <?php echo $costperday; ?>€</span>
                <span><?php echo sprintf('Rate Available for %d %s', (int)$tpl['days'], ($tpl['days'] > 1 ? 'day(s)' : 'day')); ?></span>
              </div>

              <div class="d-flex important-info justify-content-center justify-content-md-end">
                <button type="button" class="bg-body border-0 ripple-surface small text-nowrap" data-bs-toggle="modal" data-bs-target="#<?php echo $modalId; ?>">
                  <svg width="16px" height="16px" viewBox="0 0 22 22" xmlns="http://www.w3.org/2000/svg" style="fill-rule:evenodd;clip-rule:evenodd;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;">
                    <g transform="matrix(-1,0,0,1,22,0)"><circle cx="11" cy="11" r="10" style="fill:none;stroke:black;stroke-width:2px;"></circle></g>
                    <g transform="matrix(0,1,1,0,0,0)"><path d="M7,11L15,11" style="fill:none;stroke:black;stroke-width:2px;"></path></g>
                    <path d="M7,11L15,11" style="fill:none;stroke:black;stroke-width:2px;"></path>
                  </svg>
                  <?php //echo __('important_information') ?: 'Important information'; ?>Important information
                </button>
              </div>

              <!-- keep backend expectations: submit input with same name/value -->
              <input type="submit"
                    class="btn btn-block btn-main btn-success p-3 ripple-surface select_cars_btn"
                    name="continue"
                    value="<?php echo __('continue'); ?>">
            </div>

            <div class="clearfix"></div>
          </div>
        </div>

                <input type="hidden" name="car_id" value="<?php echo $value['id']; ?>" />
                <input type="hidden" name="pickup_location" value="<?php echo!empty($_POST['pickup_location']) ? $_POST['pickup_location'] : ''; ?>"/>
                <input type="hidden" name="return_to_pickup_location" value="<?php echo!empty($_POST['return_to_pickup_location']) ? $_POST['return_to_pickup_location'] : ''; ?>"/>
                <input type="hidden" name="return_location" value="<?php echo!empty($_POST['return_location']) ? $_POST['return_location'] : ''; ?>"/>
                <input type="hidden" name="pickup" value="<?php echo!empty($_POST['pickup']) ? $_POST['pickup'] : ''; ?>"/>
                <input type="hidden" name="pickup_time" value="<?php echo!empty($_POST['pickup_time']) ? $_POST['pickup_time'] : ''; ?>"/>
                <input type="hidden" name="return" value="<?php echo!empty($_POST['return']) ? $_POST['return'] : ''; ?>"/>
                <input type="hidden" name="return_time" value="<?php echo!empty($_POST['return_time']) ? $_POST['return_time'] : ''; ?>"/>
                <input type="hidden" name="promo_code" value="<?php echo $_POST['promo_code']; ?>"/>
                <input type="hidden" name="age" value="<?php echo!empty($_POST['age']) ? $_POST['age'] : ''; ?>"/>
				        <input type="hidden" name="region_id" value="<?php echo!empty($_POST['region_id']) ? $_POST['region_id'] : ''; ?>"/>
				        <input type="hidden" name="pickup_id" value="<?php echo (!empty($_POST['pickup_id'])) ? $_POST['pickup_id'] : '' ?>" id="pickup_id"/>
                <input type="hidden" name="return_id" value="<?php echo (!empty($_POST['return_id'])) ? $_POST['return_id'] : '' ?>" id="return_id"/>
            </form>
        </div>
        <?php
        }
    } else {
        ?>
            <div class="d-flex flex-column text-center" style="min-height: 500px; vertical-align: middle; justify-content: center; align-items: center;">
              <img class="img-thumbnail" src="<?php echo INSTALL_URL ?>application/web/img/no-cars-found.svg" alt="no image" style="min-width:240px;height:auto;object-fit:contain;">
                <?php echo __('cars_not_found'); ?>
            </div>
        <?php
    }
    ?>
<div id="gz-pagination-id">
    <div class="gzHolder"></div>
</div>


<!-- NEW -->


<!-- vehicle modal Modal -->
<script>
  document.addEventListener('shown.bs.modal', function (e) {
    if (e.target.classList.contains('modal-slide-down')) {
      document.body.classList.add('info-modal-open');
    }
  });
  document.addEventListener('hidden.bs.modal', function (e) {
    if (e.target.classList.contains('modal-slide-down')) {
      document.body.classList.remove('info-modal-open');
    }
  });

</script>

    <!-- // vehicle modal Modal -->

    <!--toggle features list -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.car-container').forEach(function(card){
      var btn = card.querySelector('.toggle-features-btn');
      var ul  = card.querySelector('.features-list');
      if (!btn || !ul) return;

      btn.addEventListener('click', function() {
        ul.classList.toggle('collapsed');
        btn.textContent = ul.classList.contains('collapsed') ? 'More Features' : 'Less Features';
      });
    });
  });

  document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function(el) {
    new bootstrap.Popover(el, {
      //container: 'body',
      trigger: 'hover',
      html: true,
      offset: [10, 0] ,
      placement: 'left'
    });
  });
</script>
<!--// toggle features list -->

<!-- // NEW -->

  <style>
    .special-offer-mobile {
        background-color: #eb4323;
        color: #ffffff;
        z-index: 1;
        right: 0;
        padding: 2px 10px;
        font-size: 12px;
        text-transform: uppercase;
        font-weight: 800;
        border-bottom-left-radius: 10px;
        top: 0;
    }
      .modal-dialog.modal-dialog-centered.modal-xl {
          margin-top: 0px;
      }
      .modal .container-fluid {
          pointer-events: none;
      }
      .text-logo {
        color:#0f2146;
      }
      .text-strike-x {
        position: relative;
        display: inline-block;
        padding: 0 0.1em;
      }
      .text-strike-x::before,
      .text-strike-x::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 80%;
        height: 2px;
        background-color: rgb(167, 0, 0);
        transform-origin: center;
        pointer-events: none;
      }
      .text-strike-x::before {
        transform: translate(-50%, -50%) rotate(35deg);
      }
      .text-strike-x::after {
        transform: translate(-50%, -50%) rotate(-35deg);
      }
      .vehicle-modal img.limited {
          position: relative;
          left: -18px;
      }
      .vehicle-modal .until {
          line-height: 1.2;
          text-align: center;
          font-size: 1.25rem;
          letter-spacing: -1px;
          text-transform: capitalize;
          font-weight: 600;
          font-style: italic;
          padding: 0px 20px 0px 0px;
          color: #ffffff;
          margin: auto;
      }
      .vehicle-modal .car-offer {
          margin-left: 0;
          align-items: center;
          display: flex;
          gap: 8px;
          font-weight: 800;
          text-transform: uppercase;
          font-size: 1.25rem;
          background-color: #c60606;
          border-radius: 17px;
          height: 36px;
          border: 4px #ffffff;
          border-style: double;
          width: max-content;
      }
      @media (min-width: 577px) {
            .vehicle-modal .modal-dialog-centered {
            max-width: 1230px;
      }
      }
      @media (max-width: 576px) {
            .vehicle-modal .modal-dialog-centered {
            max-width: 576px;
      }
      }

          /* Slide Down Effect */
      .modal.modal-slide-down .modal-dialog {
        transform: translateY(-250px);
        transition: transform 0.4s ease-out, opacity 0.4s ease-out;
        opacity: 0;
      }

      .modal.modal-slide-down.show .modal-dialog {
        transform: translateY(0);
        opacity: 1;
      }
    /* Gradient Header */
    .modal-header-custom {
      /* background: linear-gradient(to bottom, #003366, #1a2a40); */
      color: #0f2146;
    }

    /* Responsive font tweaks */
    @media (max-width: 768px) {
      .modal-header-custom h4 {
        font-size: 1.25rem;
      }
      .modal-header-custom p {
        font-size: 0.875rem;
      }
    }
    /* .modal-message {
      padding-left: 40px;
      } */
      .modal-select {
          border-radius: 5px;
          border-top-left-radius: 5px;
          border-top-right-radius: 5px;
          border-bottom-right-radius: 5px;
          border-bottom-left-radius: 5px;
          -moz-border-radius: 5px;
          -webkit-border-radius: 5px;
          border-top-left-radius: 5px;
          border-top-right-radius: 5px;
          border-bottom-right-radius: 5px;
          border-bottom-left-radius: 5px;
            }

      .btn-right:after, .btn-left:before {
        color: #ffffff;
      }

      .modal-open .modal {
          line-height: normal;
      }
      .modal-features {
          padding: 0px 40px 0px 40px;
          }
      .infoModal-bg {
          border-radius: 20px;
          background-color: #ffffff !important;
          border: 1px solid #aecdfa;
          filter: drop-shadow(0 0 .95rem rgba(0, 0, 0, .12));
      }
          .vehicle-modal .modal-body {
          margin-top: -110px;
      }
      /* hide scrollbar when modal is open */
      body.modal-open {
        overflow: hidden !important;
      }
      body.modal-open::-webkit-scrollbar {
        display: none;
      }
      /* //hide scrollbar when modal is open */
    .btn-close {
        background: transparent url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='%23fff' d='M.293.293a1 1 0 011.414 0L8 6.586 14.293.293a1 1 0 111.414 1.414L9.414 8l6.293 6.293a1 1 0 01-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 01-1.414-1.414L6.586 8 .293 1.707a1 1 0 010-1.414z'/%3E%3C/svg%3E") center / 1em auto no-repeat !important;
        border: 1px solid white;
        border-radius: 100%;
        padding: 10px;
    }
      .vehicle-modal h1, .vehicle-modal h2, .vehicle-modal h3, .vehicle-modal h4, .vehicle-modal h5, .vehicle-modal h6 {
          color:rgb(255, 255, 255);
      }
      .vehicle-modal .modal-content, .vehicle-modal .modal-dialog-centered {
          display: -webkit-box;
          display: -ms-flexbox;
          display: flex;
          background: transparent;
      }
      .vehicle-modal .modal-content {
          -webkit-box-shadow: none;
          box-shadow:none;
      }
      body.modal-open {
          overflow-x: hidden!important;
          overflow-y: auto!important;
        position: relative;
        padding-right: 0 !important;
      }
      body.info-modal-open .modal-backdrop.show {
        background-color: #001940 !important;;
        opacity: 1 !important;
      }
      body.modal-open {
        padding-right: 0 !important;
        margin-right: 0 !important;
      }
        /* Light shadow button */
        button.btn-primary:hover {
          background-color: #004bb5;
        }

      .fontsize18 {
              font-size: 18px;
      }
      hr.my-4.shape {
          background: linear-gradient(90deg, rgb(0 83 255) 50%, rgb(255 255 255) 100%);
          height: 4px;
      }
      ul.policies {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 0.5rem 0.5rem;
          list-style: none;
          padding: 0;
          margin: 0;
      }

      ul.policies li {
        position: relative;
        padding-left: 1.5rem;
      }

      ul.policies li .icon_check {
        position: absolute;
        top: 0.15rem;
        left: 0;
        color: green;
        font-size: 1rem;
        line-height: 1;
      }
      .icon-list {
        list-style: none;
        padding: 0;
        margin: 0;
      }

      .icon-list li {
          display: flex;
          align-items: flex-start;
          gap: 0.75rem;
          margin-bottom: 0.5rem;
          line-height: 1.4;
          color: #000000;
      }
      .icon-list .icon {
          flex: 0 0 20px;
          width: 20px;
          object-fit: contain;
          margin-top: 2px;
      }

      .carimage {
        z-index: 2;
      }
      .pt80 {
          padding-top: 20px;
      }
      .pt100 {
          padding-top: 100px;
      }

      a, button, input, select, textarea, .card, .modal-content {
        transition: all 0.3s ease;
      }
      .fade-enter-active,
      .fade-leave-active {
        transition: opacity 0.3s ease;
      }
      .fade-enter, .fade-leave-to {
        opacity: 0;
      }
      body.info-modal-open,
      html.info-modal-open {
        overflow: hidden !important;
        padding-right: 0 !important;
      }
      button#formSearchSubmit {
          background: #0F2146;
          background-image: linear-gradient(135deg, #0081bc, #002f7f, #002f7f, #0081bc);
          background-size: 300% 100%!Important;
          margin-left: -70px;
          border-radius: 12px;
          text-transform: uppercase;
      }

      button#formSearchSubmit:hover {
            background-image: linear-gradient(135deg, #002f7f, #0081bc, #0081bc, #002f7f);
          background-position: 99% 0;
          -webkit-box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
          -moz-box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
          box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
      }
      .item_filter_group {
          background-color: #ffffff;
          filter: drop-shadow(0 0 .95rem rgba(0, 0, 0, .12));
      }
      #section-cars {
          background: #e6e6e6;
          background: linear-gradient(180deg, rgb(255 255 255) 0%, rgb(215 235 255) 100%);
      }
      .car-container {
          padding: 0px;
          background: #ffffff;
          border: solid 1px #dddddd;
          border-radius: 6px;
          -moz-border-radius: 6px;
          -webkit-border-radius: 6px;
          filter: drop-shadow(0 0 .95rem rgba(0, 0, 0, .12));
      }
      .car-container:hover {
          -webkit-box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
          -moz-box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
          box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
      }
    .de-item-list {
        box-shadow: none!important;
        border: none;
        justify-content: space-around;
        display: flex;
    }

      .car-header {
        position: relative;
        overflow: hidden;
        padding:20px;
      border-top-left-radius: 6px;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 0;
        border-bottom-left-radius: 0;
      }
      .car-header::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(
          270deg,
          rgba(255, 255, 255, 0.36) 0%,
          rgba(199, 254, 255, 1)     66%
        );
        z-index: 0;
        opacity: 1;
        transition: opacity 0.4s ease-in-out;
      }
      .car-header::after {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(
          90deg,
          rgb(120 172 255) 1%,
          rgb(0 224 255)   99.98%
        );
        z-index: 0;
        opacity: 0;
        transition: opacity 0.4s ease-in-out;
      }
      .car-header > * {
        position: relative;
        z-index: 1;
      }
      .car-header:hover::after {
        opacity: 1;
      }
      .car-header:hover::before {
        opacity: 0;
      }
      .car-header {
          display: flex;
          flex-direction: row;
          align-items: center;
          gap: 16px;
          justify-content: space-between;
      }
      .car-header h3 {
          font-size: 24px;
          color: #0f2146;
      }
      .frequently-hired {
          background-color: #EB4323;
          border-radius: 10px;
          color: #ffffff;
          font-size: 12px;
          font-weight: bold;
          padding: 0px 8px 0px 8px;
          text-transform: uppercase;
          align-items: center;
          display: inline-flex;
          gap: 2px;
      }
      .hybrid {
          background-color: #474747;
          border-radius: 10px;
          color: #ffffff;
          font-size: 12px;
          font-weight: bold;
          padding: 0px 8px 0px 8px;
          text-transform: uppercase;
          align-items: center;
          display: flex;
          gap: 2px;
      }

      .car-labels {
          flex-direction: row;
          display: flex;
          gap: 8px;
      }
      .bg-red {
          background-color: #c60606;
          color: #ffffff;
      }
      /* .car-offer {
          margin-left: auto;
          align-items: center;
          display: flex;
          gap: 8px;
          font-weight: 800;
          text-transform: uppercase;
          font-size: 1.25rem;
          background-color: #c60606;
          border-radius: 17px;
          height: 36px;
          border: 4px #ffffff;
          border-style: double;
      } */
      /* img.limited {
          position: absolute;
          left: -40px;
      } */
      .car-header:hover h3, .car-header:hover h5, .car-header:hover .car-offer span {
          color: #ffffff!important;
      }
      .until {
          line-height: 1.2;
          text-align: center;
          font-size: 1.25rem;
          letter-spacing: -1px;
          text-transform: capitalize;
          font-weight: 600;
          font-style: italic;
          padding: 5px 20px 5px 50px;
          border-radius: 10px;
          color: #ffffff;
      }
      .until__label, .until__date {
          filter: drop-shadow(0 0 .95rem rgba(0, 0, 0, .12));
          /* color: #eb4323; */
      }
      p.import-info {
          color: #004CB8;
      }

      .car-icons {
          display: flex;
          align-items: center;
          gap: 8px;
          font-family: sans-serif;
          font-size: 0.9rem;
          color: #444;
          justify-content: center;
      }
      span.car-icons__label {
          font-weight: bold;
          font-size: 16px;
          font-family: inter;
      }
      .car-icons__item {
        display: flex;
        align-items: center;
        gap: 3px;
      }
      .car-icons__svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
      }

      .important-info {
          font-weight: 600;
          text-align: center;
          margin: 16px;
      }
      @media (max-width: 600px) {
        .car-icons {
          gap: 16px;
        }
        .car-icons__svg {
          width: 18px;
          height: 18px;
        }
      }

      .special-offer {
          background-color: #D9E000;
          color: #0f2146;
          position: absolute;
          top: 0px;
      }
      .features-green {
          background-color: #D9E000;
          color: #0f2146;
      }
      .features-list {
            list-style: none;
            padding: 0;
            margin: 0;
            columns: 1!important;
            -webkit-columns: 1!important;
          }
          .features-list li {
          position: relative;
          margin-bottom: 8px;
          font-size: 0.95em;
          color: #4D5B7C;
          line-height: 1.4;
          font-weight: 500;
      }
          span.icon_check {
          color: green;
      }
          @media (max-width: 600px) {
            .features-list li {
              padding-left: 24px;
              margin-bottom: 10px;
              font-size: 0.95rem;
            }
            .features-list li::before {
              font-size: 1rem;
            }
          }
          a.btn-main {
          font-size: 18px;
          font-weight: 700;
          background-color: #1ecb15;
      }
      a.btn-border.btn-invert, .small-border, .icon-box, #slider-carousel .owl-thumb-item.active img, .de_form input[type="checkbox"] + label:before, .profile_avatar img {
          border-color: #1ecb15;
      }
      .item_filter_group:hover {
          -webkit-box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
          -moz-box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
          box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
      }
      .editsearch {
          display: flex;
          padding: 10px 0px;
          align-items: center;
          gap: 32px;
          font-weight: 800;
          color: #0f2146;
          letter-spacing: -1px;
          text-transform: capitalize;
      }
      .fa-11x {
          font-size: 1.45em;
          color: #006bff;
          padding-bottom: 5px;
      }
      .text-lightgrey
      {
          color: gray;
      }

      .pickup span:first-of-type, .dropoff span:first-of-type {
          margin-right: 16px;
      }
      .pickup span, .dropoff span {
          font-weight: 600;
      }
      .pr40 {
          padding-right: 40px;
          line-height: 130%;
      }

      .popover {
        background-color: #003366;
        border: 2px solid #0055aa;
        border-radius: 0.5rem;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.25);
        max-width: 280px;
      }

      .popover.bs-popover-top .popover-arrow::before,
      .popover.bs-popover-bottom .popover-arrow::before,
      .popover.bs-popover-left .popover-arrow::before,
      .popover.bs-popover-right .popover-arrow::before {
        border-top-color: #0055aa !important;
      }
      .popover.bs-popover-top .popover-arrow::after {
        border-top-color: #003366 !important;
      }
      .popover.bs-popover-bottom .popover-arrow::after {
        border-bottom-color: #003366 !important;
      }
      .popover.bs-popover-left .popover-arrow::after {
        border-left-color: #003366 !important;
      }
      .popover.bs-popover-right .popover-arrow::after {
        border-right-color: #003366 !important;
      }


      .popover-header {
        background-color: #0055aa;
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        border-bottom: 1px solid #004080;
        padding: 0.5rem 0.75rem;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
      }

      .popover-body {
        background-color: #003366;
        color: #f0f0f0;
        font-size: 0.875rem;
        line-height: 1.4;
        padding: 0.75rem;
      }

      .popover:hover {
        box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.4);
      }

      .popover-body a {
        color: #FFD700;
        text-decoration: underline;
      }
      .popover-body a:hover {
        color: #fff;
      }

      /* NEW FOR MODAL */
      .modal {
        padding: 0px !important;
      }
      .custom-top-modal .modal-dialog {
        margin: 0;
        max-width: 100%;
      }

      .custom-top-modal .modal-content {
        border-radius: 0;
        border: none;
      }
      /* Responsive Flex Layout */
      .form-search {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: flex-end;
      }

      .form-search .form-group {
        flex: 1 1 180px;
        min-width: 160px;
      }

      .btn-close {
        position: absolute;
        right: 20px;
        top: 20px;
      }

      .form-check-input[type=checkbox]:checked:after {
          width: .55rem;
      }
      * {
          background-size: auto !important;
          background-repeat: repeat !important;
      }
      .spacer-18 {
          width: 100%;
          height: 15px;
          display: block;
          clear: both;
      }
          .flex-container {
          display: flex;
          align-items: center;
          gap: 10px;
      }
      .flex-container .full-width {
          flex: 1;
      }
      .flex-container .half-width {
          flex: 1;
          max-width: 50%;
      }
      .flex-container .hidden {
          display: none;
      }
      /* Custom styles for the switch */
      .switch-label {
          display: flex;
          align-items: center;
          cursor: pointer;
          margin-top: 10px;
      }

      .switch-checkbox {
          display: none;
      }
      .switch-slider {
          width: 40px;
          height: 20px;
          background-color: #ccc;
          border-radius: 20px;
          position: relative;
          margin-right: 10px;
          transition: background-color 0.3s;
      }
      .switch-slider::before {
          content: "";
          position: absolute;
          width: 18px;
          height: 18px;
          background-color: white;
          border-radius: 50%;
          top: 1px;
          left: 1px;
          transition: transform 0.3s;
      }
      .switch-checkbox:checked + .switch-slider {
          background-color: #4CAF50;
      }
      .switch-checkbox:checked + .switch-slider::before {
          transform: translateX(20px);
      }
      .features-list.collapsed li:nth-child(n+4) {
          display: none;
        }
        .toggle-features-btn {
          cursor: pointer;
          color: #0d6efd;
          text-decoration: underline;
          font-size: 0.95rem;
        }

  </style>


