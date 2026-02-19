<?php
require 'component/header.php';
?>

    <!-- Hero -->
    <section class="hero-section d-flex align-items-end text-white">
        <div class="container z1 text-left">
            <div class="row">
                <div class="col-12" style="padding-left: 1.5rem;">
                    <h1 class="fw-bold" style="text-wrap: auto;"><?php echo $tpl['arr']['i18n'][$this->controller->tpl['select_language']['id']]['heading']; ?></h1>
                    <!-- <p class="lead">Rent your perfect car at the best price</p> -->
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#" class="text-light">Home</a></li>
                            <li class="breadcrumb-item"><a href="#" class="text-light">Locations</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><span class="text-warning">
                                <?php echo $tpl['arr']['i18n'][$this->controller->tpl['select_language']['id']]['location']; ?></span></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!-- //hero -->

        <!-- search -->
        <div class="container search-container">
                     <div class="row align-items-center" >
                                <div class="search p-4 rounded-3 shadow bgcustom">

                            <?php if (!$isListingPage): ?>
                            <!-- specific location page -->
                            <div id="search-wrapper"
                                data-current-location-id="<?php echo (int)$tpl['arr']['id'];?>"
                                data-current-location-code="<?php echo htmlspecialchars($tpl['arr']['slug'] ?? '', ENT_QUOTES);?>"
                                data-current-location-name="<?php echo htmlspecialchars($tpl['arr']['i18n'][$this->controller->tpl['select_language']['id']]['location'], ENT_QUOTES);?>">
                            </div>

                            <?php else: ?>
                                <!-- General location page: we don't want to override -->
                                <div id="search-wrapper"
                                    data-current-location-id=""
                                    data-current-location-code=""
                                    data-current-location-name="">
                                </div>
                            <?php endif; ?>
                                                    <?php
                                                        $location_arr = $tpl['location'];
                                                        $tpl['location'] = $tpl['search_location'];
                                                        require 'component/search_form.php';
                                                        $tpl['location'] = $location_arr;
                                                    ?>

                                                </div>
                                        <script>
                                                (function(){
                                                    var w   = document.getElementById('search-wrapper');
                                                    if(!w) return;

                                                    // if we are on a general page, we don't force (exit here)
                                                    <?php if ($isListingPage): ?>
                                                    return;
                                                    <?php endif; ?>

                                                    // Otherwise (if specific location) force the location selection
                                                    var wanted = (w.getAttribute('data-current-location-code')
                                                            || w.getAttribute('data-current-location-id')
                                                            || '').trim();
                                                    var label  = (w.getAttribute('data-current-location-name') || '').trim();
                                                    var sel    = document.querySelector('#pickup_location');
                                                    if (!sel || !wanted) return;

                                                    // Αν δεν υπάρχει αυτή η επιλογή στο <select>, πρόσθεσέ την
                                                    var has = Array.prototype.some.call(sel.options, function(o){
                                                        return String(o.value) === String(wanted);
                                                    });
                                                    if (!has) {
                                                        sel.appendChild(new Option(label || 'Current', wanted, true, true));
                                                    }

                                                    // after init του Select2
                                                    window.addEventListener('load', function(){
                                                        try {
                                                            jQuery(sel).val(String(wanted)).trigger('change').trigger('change.select2');
                                                        } catch(e){}
                                                    });

                                                    // Optional: τσέκαρε "Return at the same location"
                                                    var same = document.querySelector('#same_return_location, #sameLocation, input[name="same_return_location"]');
                                                    if (same){
                                                        var $ = window.jQuery || null;
                                                        if ($) { $(same).prop('checked', true).trigger('change'); }
                                                        else { same.checked = true; }
                                                    }
                                                })();
                                        </script>


                      </div>
        </div>
    </div>
          <!-- //search -->



<!--  brand authority -->
<section class="border-bottom mt-4" style="padding: 0px;">
  <div class="container py-4">
    <div class="row g-3 text-center">
      <div class="col-6 col-lg">
        <svg class="svg-inline--fa fa-calendar-check" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="calendar-check" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="" style="
    height: 50px;
"><path fill="#0075b3" d="M128 0c17.7 0 32 14.3 32 32V64H288V32c0-17.7 14.3-32 32-32s32 14.3 32 32V64h48c26.5 0 48 21.5 48 48v48H0V112C0 85.5 21.5 64 48 64H96V32c0-17.7 14.3-32 32-32zM0 192H448V464c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V192zM329 305c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-95 95-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L329 305z"></path></svg>
        <div class="fw-bold mt-1">25+ Years</div>
        <div class="small text-muted">Of Excellence</div>
      </div>
      <div class="col-6 col-lg">
        <svg class="svg-inline--fa fa-map-location-dot" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="map-location-dot" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" data-fa-i2svg="" style="
    height: 50px;
"><path fill="#0075b3" d="M408 120c0 54.6-73.1 151.9-105.2 192c-7.7 9.6-22 9.6-29.6 0C241.1 271.9 168 174.6 168 120C168 53.7 221.7 0 288 0s120 53.7 120 120zm8 80.4c3.5-6.9 6.7-13.8 9.6-20.6c.5-1.2 1-2.5 1.5-3.7l116-46.4C558.9 123.4 576 135 576 152V422.8c0 9.8-6 18.6-15.1 22.3L416 503V200.4zM137.6 138.3c2.4 14.1 7.2 28.3 12.8 41.5c2.9 6.8 6.1 13.7 9.6 20.6V451.8L32.9 502.7C17.1 509 0 497.4 0 480.4V209.6c0-9.8 6-18.6 15.1-22.3l122.6-49zM327.8 332c13.9-17.4 35.7-45.7 56.2-77V504.3L192 449.4V255c20.5 31.3 42.3 59.6 56.2 77c20.5 25.6 59.1 25.6 79.6 0zM288 152a40 40 0 1 0 0-80 40 40 0 1 0 0 80z"></path></svg>
        <div class="fw-bold mt-1">100+ Locations</div>
        <div class="small text-muted">Across Greece</div>
      </div>
      <div class="col-6 col-lg">
        <svg class="" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="car" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="" style="
    height: 50px;
"><path fill="#0075b3" d="M135.2 117.4L109.1 192H402.9l-26.1-74.6C372.3 104.6 360.2 96 346.6 96H165.4c-13.6 0-25.7 8.6-30.2 21.4zM39.6 196.8L74.8 96.3C88.3 57.8 124.6 32 165.4 32H346.6c40.8 0 77.1 25.8 90.6 64.3l35.2 100.5c23.2 9.6 39.6 32.5 39.6 59.2V400v48c0 17.7-14.3 32-32 32H448c-17.7 0-32-14.3-32-32V400H96v48c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V400 256c0-26.7 16.4-49.6 39.6-59.2zM128 288a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm288 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"></path></svg>
        <div class="fw-bold mt-1">Premium Fleet</div>
        <div class="small text-muted">Locally Owned</div>
      </div>
      <div class="col-6 col-lg">
        <svg class="svg-inline--fa fa-headset" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="headset" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="" style="
    height: 50px;
"><path fill="#0075b3" d="M256 48C141.1 48 48 141.1 48 256v40c0 13.3-10.7 24-24 24s-24-10.7-24-24V256C0 114.6 114.6 0 256 0S512 114.6 512 256V400.1c0 48.6-39.4 88-88.1 88L313.6 488c-8.3 14.3-23.8 24-41.6 24H240c-26.5 0-48-21.5-48-48s21.5-48 48-48h32c17.8 0 33.3 9.7 41.6 24l110.4 .1c22.1 0 40-17.9 40-40V256c0-114.9-93.1-208-208-208zM144 208h16c17.7 0 32 14.3 32 32V352c0 17.7-14.3 32-32 32H144c-35.3 0-64-28.7-64-64V272c0-35.3 28.7-64 64-64zm224 0c35.3 0 64 28.7 64 64v48c0 35.3-28.7 64-64 64H352c-17.7 0-32-14.3-32-32V240c0-17.7 14.3-32 32-32h16z"></path></svg>
        <div class="fw-bold mt-1">24/7 Support</div>
        <div class="small text-muted">Always Available</div>
      </div>
      <div class="col-12 col-lg">
        <svg class="svg-inline--fa fa-users" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="users" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg="" style="
    height: 50px;
"><path fill="#0075b3" d="M144 0a80 80 0 1 1 0 160A80 80 0 1 1 144 0zM512 0a80 80 0 1 1 0 160A80 80 0 1 1 512 0zM0 298.7C0 239.8 47.8 192 106.7 192h42.7c15.9 0 31 3.5 44.6 9.7c-1.3 7.2-1.9 14.7-1.9 22.3c0 38.2 16.8 72.5 43.3 96c-.2 0-.4 0-.7 0H21.3C9.6 320 0 310.4 0 298.7zM405.3 320c-.2 0-.4 0-.7 0c26.6-23.5 43.3-57.8 43.3-96c0-7.6-.7-15-1.9-22.3c13.6-6.3 28.7-9.7 44.6-9.7h42.7C592.2 192 640 239.8 640 298.7c0 11.8-9.6 21.3-21.3 21.3H405.3zM224 224a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM128 485.3C128 411.7 187.7 352 261.3 352H378.7C452.3 352 512 411.7 512 485.3c0 14.7-11.9 26.7-26.7 26.7H154.7c-14.7 0-26.7-11.9-26.7-26.7z"></path></svg>
        <div class="fw-bold mt-1">50,000+</div>
        <div class="small text-muted">Happy Customers</div>
      </div>
    </div>
  </div>
</section>
<!-- // brand authority -->

<!-- location intro -->
<section class="bg-body border-bottom">
     <div class="container py-5">
  <div class="row g-4 align-items-start">

    <!-- LEFT CONTENT -->
    <div class="col-lg-8">
      <h2 class="fw-bold mb-4">Car Rental in Heraklion, Crete</h2>

      <p class="fs-5 lh-lg mb-4">
        Heraklion, the vibrant capital of Crete, serves as the perfect starting point for exploring Greece's largest island.
        Located on the northern coast, this historic city combines ancient Minoan heritage with modern Mediterranean charm,
        offering visitors access to world-renowned archaeological sites, pristine beaches, and authentic Cretan villages.
      </p>

      <p class="fs-6 lh-lg mb-0">
        Renting a car in Heraklion provides unparalleled freedom to discover Crete at your own pace. From the city center,
        you can easily reach the legendary Palace of Knossos, venture into the stunning Samaria Gorge, or drive along the
        scenic coastal roads to charming seaside towns like Agios Nikolaos and Rethymno. With convenient pickup options at
        Heraklion Airport and throughout the city, beginning your Cretan adventure has never been easier.
      </p>
    </div>

    <!-- RIGHT INFO CARD -->
    <div class="col-lg-4">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body p-4">

          <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill text-primary"></i>
            Quick Facts
          </h5>

          <ul class="list-unstyled mb-0 d-grid gap-3">

            <li class="d-flex gap-3 align-items-start">
              <i class="bi bi-geo-alt-fill text-primary fs-5"></i>
              <div>
                <div class="fw-semibold">Region</div>
                <div class="text-muted small">Heraklion, Crete</div>
              </div>
            </li>

            <li class="d-flex gap-3 align-items-start">
              <i class="bi bi-buildings text-primary fs-5"></i>
              <div>
                <div class="fw-semibold">Type</div>
                <div class="text-muted small">City &amp; Airport</div>
              </div>
            </li>

            <li class="d-flex gap-3 align-items-start">
              <i class="bi bi-airplane-engines text-primary fs-5"></i>
              <div>
                <div class="fw-semibold">Airport Code</div>
                <div class="text-muted small">HER</div>
              </div>
            </li>

            <li class="d-flex gap-3 align-items-start">
              <i class="bi bi-car-front-fill text-primary fs-5"></i>
              <div>
                <div class="fw-semibold">Pickup</div>
                <div class="text-muted small">Multiple Locations</div>
              </div>
            </li>

            <li class="d-flex gap-3 align-items-start">
              <i class="bi bi-clock-fill text-primary fs-5"></i>
              <div>
                <div class="fw-semibold">Service</div>
                <div class="text-muted small">24/7 Available</div>
              </div>
            </li>

          </ul>

        </div>
      </div>
    </div>

  </div>
</div>
</section>
<!-- // location intro -->

    <!-- car offers -->
    <section id="section-cars" class="bg-light">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-12  text-left">
                                <h2>Cheap car hire deals in Heraklion Airport</h2>
                                <p>Driving your dreams to reality with an exquisite fleet of versatile vehicles for unforgettable journeys.</p>
                                <div class="spacer-20"></div>
                            </div>

                            <div class="clearfix"></div>

                            <div id="items-carousel" class="owl-carousel wow fadeIn">

                                <div class="col-lg-12">
                                    <div class="de-item mb30">
                                        <div class="d-img">
                                            <img src="/application/web/img/new/jeep-renegade.png" class="img-fluid" alt="">
                                        </div>
                                        <div class="d-info">
                                            <div class="d-text">
                                                <h4>Jeep Renegade</h4>

                                                    <div class="car-icons d-inline-flex gap-2 flex-wrap">
                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-seats">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">5</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-large">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">1</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-small">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">2</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-ac">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">A/C</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-transmission">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">M/T</span>
                                                        </div>
                                                    </div>
                                                <div class="d-price">
                                                    Daily rate from <span>$265</span>
                                                    <a class="btn btn-effect" href="car-single.html">Rent Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="de-item mb30">
                                        <div class="d-img">
                                            <img src="/application/web/img/new/kia-stonic.png" class="img-fluid" alt="">
                                        </div>
                                        <div class="d-info">
                                            <div class="d-text">
                                                <h4>BMW M2</h4>
                                                    <div class="car-icons d-inline-flex gap-2 flex-wrap">
                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-seats">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">5</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-large">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">1</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-small">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">2</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-ac">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">A/C</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-transmission">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">M/T</span>
                                                        </div>
                                                    </div>
                                                <div class="d-price">
                                                    Daily rate from <span>$244</span>
                                                    <a class="btn btn-effect" href="car-single.html">Rent Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="de-item mb30">
                                        <div class="d-img">
                                            <img src="/application/web/img/new/toyota-aygo-2022.webp" class="img-fluid" alt="">
                                        </div>
                                        <div class="d-info">
                                            <div class="d-text">
                                                <h4>Toyota Aygo</h4>
                                                    <div class="car-icons d-inline-flex gap-2 flex-wrap">
                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-seats">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">5</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-large">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">1</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-small">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">2</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-ac">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">A/C</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-transmission">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">M/T</span>
                                                        </div>
                                                    </div>
                                                <div class="d-price">
                                                    Daily rate from <span>$167</span>
                                                    <a class="btn btn-effect" href="car-single.html">Rent Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="de-item mb30">
                                        <div class="d-img">
                                            <img src="/application/web/img/new/peugeot-108.png" class="img-fluid" alt="">
                                        </div>
                                        <div class="d-info">
                                            <div class="d-text">
                                                <h4>Peugeot 108</h4>

                                                    <div class="car-icons d-inline-flex gap-2 flex-wrap">
                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-seats">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">5</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-large">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">1</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-small">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">2</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-ac">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">A/C</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-transmission">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">M/T</span>
                                                        </div>
                                                    </div>
                                                <div class="d-price">
                                                    Daily rate from <span>$147</span>
                                                    <a class="btn btn-effect" href="car-single.html">Rent Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="de-item mb30">
                                        <div class="d-img">
                                            <img src="/application/web/img/new/volkswagen-up.png" class="img-fluid" alt="">
                                        </div>
                                        <div class="d-info">
                                            <div class="d-text">
                                                <h4>Volkswagen Up</h4>
                                                    <div class="car-icons d-inline-flex gap-2 flex-wrap">
                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-seats">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">5</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-large">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">1</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-small">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">2</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-ac">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">A/C</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-transmission">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">M/T</span>
                                                        </div>
                                                    </div>
                                                <div class="d-price">
                                                    Daily rate from <span>$238</span>
                                                    <a class="btn btn-effect" href="car-single.html">Rent Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <div class="de-item mb30">
                                        <div class="d-img">
                                            <img src="/application/web/img/new/fiat-500-hybrid.png" class="img-fluid" alt="">
                                        </div>
                                        <div class="d-info">
                                            <div class="d-text">
                                                <h4>VW Polo</h4>
                                                    <div class="car-icons d-inline-flex gap-2 flex-wrap">
                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-seats">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">5</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-large">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">1</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-luggage-small">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">2</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-ac">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">A/C</span>
                                                        </div>

                                                        <div class="car-icons__item d-inline-flex align-items-center gap-1 icon-transmission">
                                                            <div class="car-icons__icon"></div>
                                                            <span class="car-icons__label">M/T</span>
                                                        </div>
                                                    </div>
                                                <div class="d-price">
                                                    Daily rate from <span>$106</span>
                                                    <a class="btn btn-effect" href="car-single.html">Rent Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
    </section>
    <!-- // car offers -->

        <!-- testimonials -->
    <section>
        <div class="container">
            <h2>Rated & Reviewed by Real Customers</h2>
            <p>Your satisfaction is our top priority but don’t just take our word for it.</p>
            <script defer async src='https://cdn.trustindex.io/loader.js?7777fc949b42500ca526600d0d0'></script>
        </div>
    </section>
    <!-- // testimonials -->
<!-- pickup delivery -->
<section id="pickup-delivery-info" class="py-5 bg-body">
  <div class="container py-5">

    <!-- Section Header -->
    <div class="text-center mb-5">
      <h2 class="fw-bold mb-3">Pickup &amp; Delivery Information</h2>
      <p class="text-muted fs-5 mb-0">
        Flexible options designed for your convenience
      </p>
    </div>

    <div class="row g-5 align-items-start">

      <!-- LEFT CONTENT -->
      <div class="col-lg-6">

        <h4 class="fw-semibold mb-4">How It Works</h4>

        <!-- Pickup Locations -->
        <div class="mb-4">
          <h5 class="fw-semibold d-flex align-items-center gap-2 mb-3 text-primary">
            <i class="bi bi-geo-alt-fill fs-5"></i>
            Pickup Locations
          </h5>
          <p class="lh-lg mb-0">
            Choose from multiple convenient pickup points including Heraklion International Airport (Nikos Kazantzakis),
            city center offices, or request delivery directly to your hotel, port, or accommodation.
            Our team ensures a seamless handover with comprehensive vehicle orientation.
          </p>
        </div>

        <!-- Delivery Options -->
        <div class="mb-4">
          <h5 class="fw-semibold d-flex align-items-center gap-2 mb-3 text-primary">
            <i class="bi bi-building fs-5"></i>
            Delivery Options
          </h5>
          <p class="lh-lg mb-0">
            We offer complimentary delivery to hotels within Heraklion city limits.
            Airport pickup is available 24/7 with meet-and-greet service.
            Port delivery is also available for cruise passengers arriving at Heraklion Port.
          </p>
        </div>

        <!-- Required Documents -->
        <div>
          <h5 class="fw-semibold d-flex align-items-center gap-2 mb-3 text-primary">
            <i class="bi bi-person-vcard fs-5"></i>
            Required Documents
          </h5>
          <ul class="lh-lg mb-0 ps-3">
            <li>Valid driver's license (held for minimum 1 year)</li>
            <li>International Driving Permit (for non-EU licenses)</li>
            <li>Valid passport or ID card</li>
            <li>Credit card in driver's name</li>
          </ul>
        </div>

      </div>

      <!-- RIGHT CONTENT -->
      <div class="col-lg-6">

        <!-- Map / Location Card -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body text-center py-5 bg-light rounded-4">

            <i class="bi bi-map-fill text-primary fs-1 mb-3"></i>

            <h6 class="fw-semibold mb-1">Heraklion Rental Locations</h6>
            <p class="text-muted mb-0 small">
              Airport • City Center • Port • Hotel Delivery
            </p>

          </div>
        </div>

        <!-- Support Card -->
        <div class="bg-gray-100 border-0 card shadow-sm">
          <div class="card-body p-4">

            <h6 class="fw-semibold d-flex align-items-center gap-2 mb-3">
              <i class="bi bi-headset text-primary"></i>
              Need Assistance?
            </h6>

            <p class="mb-4">
              Our local team is available 24/7 to help with pickup arrangements,
              directions, or any questions.
            </p>

            <a href="#" class="btn btn-primary rounded-pill px-4">
              Contact Support
            </a>

          </div>
        </div>

      </div>

    </div>
  </div>
</section>
 <!-- // pickup delivery -->

              <section id="section-faq" class="pt-5">
                <div class="container">
                    <div class="row mb-4">
                        <div class="col-md-2">
                                                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                            viewBox="0 0 2200 1466" style="enable-background:new 0 0 2200 1466;" width="200" xml:space="preserve">
                                        <g id="background">
                                            <rect style="fill:#ffffff00;" width="200" height="1466"/>
                                        </g>
                                        <g id="Objects">
                                            <g>
                                                <path style="fill:#1CA4E8;" d="M1776.247,744.831l25.084,153.457l-146.304-22.818c-59.465,38.937-131.129,61.669-208.267,61.669
                                                    c-14.22,0-28.244-0.772-42.048-2.278c18.74-53.708,28.893-111.237,28.893-171.082c0-186.612-98.781-350.823-248.38-446.114
                                                    c67.291-64.29,159.642-103.95,261.534-103.95c205.903,0,372.821,161.945,372.821,361.712
                                                    C1819.581,636.631,1803.903,694.283,1776.247,744.831z"/>
                                                <path style="fill:#1A1F3D;" d="M438.94,992.563l-33.89,207.257l197.593-30.813c80.308,52.581,177.102,83.278,281.277,83.278
                                                    c278.075,0,503.501-218.712,503.501-488.506S1161.995,275.274,883.92,275.274S380.419,493.986,380.419,763.779
                                                    C380.419,846.439,401.577,924.309,438.94,992.563z"/>
                                                <g>
                                                    <path style="fill:#FFFFFF;" d="M907.12,907.833h-44.173c-10.293,0-18.226-9.09-16.824-19.287
                                                        c7.556-54.954,46.473-94.109,81.226-129.072c37.131-37.357,69.197-69.619,69.197-116.529
                                                        c0-62.328-50.707-113.034-113.034-113.034c-57.285,0-104.755,42.835-112.06,98.158c-1.121,8.489-8.277,14.877-16.84,14.877
                                                        h-43.728c-9.998,0-17.873-8.603-16.906-18.554c9.357-96.33,90.789-171.877,189.534-171.877
                                                        c105.004,0,190.43,85.427,190.43,190.43c0,35.938-10.401,69.254-31.797,101.852c-17.335,26.41-38.976,48.182-59.905,69.238
                                                        c-27.845,28.015-52.408,52.727-58.556,80.489C921.964,902.297,915.082,907.833,907.12,907.833z"/>
                                                    <circle style="fill:#FFFFFF;" cx="883.512" cy="1023.847" r="51.198"/>
                                                </g>
                                            </g>
                                        </g>
                                        </svg>
                        </div>
                        <div class="col-md-8 my-auto">
                            <h2>FAQs about renting a car in Heraklion</h2>
                            <p class="m-0">Still unsure about something? Check our FAQs below or contact our support team, we’re always happy to help.</p>

                        </div>
                    </div>
                    <div class="row g-custom-x">
                        <div class="col-md-6 wow fadeInUp">
                            <div class="accordion secondary">
                                <div class="accordion-section">
                                    <div class="accordion-section-title" data-tab="#accordion-1">
                                        How do I get started with Car Rental?
                                    </div>
                                    <div class="accordion-section-content" id="accordion-1">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>

                                    <div class="accordion-section-title" data-tab="#accordion-2">
                                        Can I rent a car with a debit card??
                                    </div>
                                    <div class="accordion-section-content" id="accordion-2">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>

                                    <div class="accordion-section-title" data-tab="#accordion-3">
                                        What kind of Car Rental do I need?
                                    </div>
                                    <div class="accordion-section-content" id="accordion-3">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>

                                      <div class="accordion-section-title" data-tab="#accordion-4">
                                        What kind of Car Rental do I need?
                                    </div>
                                    <div class="accordion-section-content" id="accordion-4">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>

                                      <div class="accordion-section-title" data-tab="#accordion-5">
                                        What kind of Car Rental do I need?
                                    </div>
                                    <div class="accordion-section-content" id="accordion-5">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <style>
                            .accordion.secondary {
                                border-radius: 0.5rem;
                                overflow: hidden;
                                box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
                                }

                                .accordion-section-title {
                                background-color: #0f2146;
                                color: #ffffff;
                                padding: 1rem 1.25rem;
                                cursor: pointer;
                                font-weight: 600;
                                transition: background-color 0.3s ease;
                                border-bottom: 1px solid #e0e0e0;
                                }

                                .accordion-section-title:hover {
                                background-color: #228ef3;
                                }

                                .accordion-section-title.active {
                                background-color: #228ef3;
                                }

                                .accordion-section-content {
                                background-color: #f8f9fa;
                                padding: 1rem 1.25rem;
                                border-left: 4px solid #228ef3;
                                display: none;
                                animation: fadeIn 0.4s ease-in-out;
                                }

                                .accordion-section-content p {
                                margin: 0;
                                color: #333;
                                }

                                @keyframes fadeIn {
                                from { opacity: 0; transform: translateY(-5px); }
                                to { opacity: 1; transform: translateY(0); }
                                }

                        </style>

                        <div class="col-md-6 wow fadeInUp">
                            <div class="accordion secondary">
                                <div class="accordion-section">

                                    <div class="accordion-section-title" data-tab="#accordion-b-4">
                                        What is a rental car security deposit?
                                    </div>
                                    <div class="accordion-section-content" id="accordion-b-4">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>

                                    <div class="accordion-section-title" data-tab="#accordion-b-5">
                                        Can I cancel or modify my reservation?
                                    </div>
                                    <div class="accordion-section-content" id="accordion-b-5">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>

                                    <div class="accordion-section-title" data-tab="#accordion-b-6">
                                        Is it possible to extend my rental period?
                                    </div>
                                    <div class="accordion-section-content" id="accordion-b-6">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>
                                    <div class="accordion-section-title" data-tab="#accordion-b-7">
                                        Is it possible to extend my rental period?
                                    </div>
                                    <div class="accordion-section-content" id="accordion-b-7">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>
                                    <div class="accordion-section-title" data-tab="#accordion-b-8">
                                        Is it possible to extend my rental period?
                                    </div>
                                    <div class="accordion-section-content" id="accordion-b-8">
                                        <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga. Et harum quidem rerum facilis est et expedita distinctio.</p>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row mt-5">
                <div class="col-12 text-center">
                 <!-- <a href="locations.html" class="btn btn-effect float-end">View All faqs</a> -->
                </div>
                </div>
                    </div>

            </section>

<!-- popular routes -->
 <section id="popular-routes" class="py-5" style="background-color: #ffffff;">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="section-title">Popular Routes from Heraklion</h2>
            <p class="section-subtitle">Plan your journey across Crete with these scenic drives</p>
        </div>
        <div class="table-responsive">
            <table class="table table-routes table-hover">
                <thead class="bg-color text-white">
                    <tr>
                        <th>Destination</th>
                        <th>Distance</th>
                        <th>Driving Time</th>
                        <th>Highlights</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Knossos Palace</strong></td>
                        <td>5 km</td>
                        <td>10 minutes</td>
                        <td>Ancient Minoan archaeological site</td>
                    </tr>
                    <tr>
                        <td><strong>Agios Nikolaos</strong></td>
                        <td>65 km</td>
                        <td>1 hour</td>
                        <td>Coastal town with beautiful lake</td>
                    </tr>
                    <tr>
                        <td><strong>Rethymno</strong></td>
                        <td>78 km</td>
                        <td>1 hour 15 min</td>
                        <td>Venetian old town and fortress</td>
                    </tr>
                    <tr>
                        <td><strong>Chania</strong></td>
                        <td>143 km</td>
                        <td>2 hours</td>
                        <td>Picturesque harbor and old quarter</td>
                    </tr>
                    <tr>
                        <td><strong>Matala Beach</strong></td>
                        <td>70 km</td>
                        <td>1 hour 20 min</td>
                        <td>Famous caves and hippie village</td>
                    </tr>
                    <tr>
                        <td><strong>Elafonisi Beach</strong></td>
                        <td>220 km</td>
                        <td>3 hours 30 min</td>
                        <td>Pink sand paradise beach</td>
                    </tr>
                    <tr>
                        <td><strong>Samaria Gorge</strong></td>
                        <td>165 km</td>
                        <td>2 hours 45 min</td>
                        <td>Europe's longest gorge hiking trail</td>
                    </tr>
                    <tr>
                        <td><strong>Spinalonga Island</strong></td>
                        <td>72 km</td>
                        <td>1 hour 10 min</td>
                        <td>Historic fortress island (ferry access)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
 <!-- //popular routes -->




<!-- nearby locations -->
<section id="nearby-locations" class="py-5 bg-white">
  <div class="container py-5">

    <div class="text-center mb-5">
      <h2 class="fw-bold">Nearby Rental Locations</h2>
      <p class="text-muted fs-5">
        Explore our convenient pickup points across Crete
      </p>
    </div>

    <div class="row g-3">

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="" class="destination-card">
                <div class="destination-info">  <i class="fa fa-plane text-primary"></i>

                    <div>
                        <p class="destination-title mb-1">Heraklion Airport</p>
                        <p class="destination-subtitle mb-0">Heraklion Region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="" class="destination-card">
                <div class="destination-info">
                    <i class="fa fa-hotel text-warning"></i>
                    <div>
                        <p class="destination-title mb-1">Agios Nikolaos</p>
                        <p class="destination-subtitle mb-0">Agios Nikolaos region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="" class="destination-card">
                <div class="destination-info">
                    <i class="fa fa-hotel text-warning"></i>
                    <div>
                        <p class="destination-title mb-1">Rethymno</p>
                        <p class="destination-subtitle mb-0">Rethymno region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="" class="destination-card">
                <div class="destination-info">
                    <i class="fa fa-hotel text-warning"></i>
                    <div>
                        <p class="destination-title mb-1">Chania</p>
                        <p class="destination-subtitle mb-0">Chania region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="" class="destination-card">
                <div class="destination-info">
                    <i class="fa fa-hotel text-warning"></i>
                    <div>
                        <p class="destination-title mb-1">Malia</p>
                        <p class="destination-subtitle mb-0">Heraklion region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="" class="destination-card">
                <div class="destination-info">
                    <i class="fa fa-hotel text-warning"></i>
                    <div>
                        <p class="destination-title mb-1">Hersonissos</p>
                        <p class="destination-subtitle mb-0">Heraklion region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="" class="destination-card">
                <div class="destination-info">
                    <i class="fa fa-hotel text-warning"></i>
                    <div>
                        <p class="destination-title mb-1">Archanes</p>
                        <p class="destination-subtitle mb-0">Heraklion region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="" class="destination-card">
                <div class="destination-info">
                    <i class="fa fa-hotel text-warning"></i>
                    <div>
                        <p class="destination-title mb-1">Matala</p>
                        <p class="destination-subtitle mb-0">Heraklion region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
    </div>
  </div>
</section>
 <!-- //nearby locations -->



     <style>
        section#location-container-id {
            padding: 0px;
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

        #contact_form {
        font-size: 0.85rem;
        }
        #contact_form h6 {
        font-size: 0.85rem;
        }
        .form-control, .date-time-field select{
            font-size: 0.rem;
        }

        .select2-container--default .select2-selection--single {
        height: 38px;
        padding: 6px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        line-height: 1.5;
        display: flex;
        align-items: center;
        box-sizing: border-box;
        }


        .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal;
        padding-left: 0;
        padding-right: 10px;
        font-weight: 500;
        }


        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
            top: 0;
            right: 0px;
            margin: 0px;
            padding: 0px;
        }

        input[type="text"].datepicker,
        input[type="text"].form-control,
        input[type="text"].flatpickr-input {
        height: 38px;
        padding: 6px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        line-height: 1.5;
        box-sizing: border-box;
        font-weight: 500;
        }

        /* Optional - alignment fix */
        input[type="text"].datepicker {
        display: flex;
        align-items: center;
        }

        span.select2.select2-container.select2-container--default {
            margin: 0px;
        }

        .select2-selection__arrow b {
        display: none !important;
        }
        .select2-selection__arrow::after {
        content: "";
        display: inline-block;
        width: 20px;
        height: 20px;
        background-image: url("data:image/svg+xml;utf8,<svg fill='%23333' height='12' viewBox='0 0 20 20' width='12' xmlns='http://www.w3.org/2000/svg'><path d='M5.516 7.548a.75.75 0 011.06 0L10 10.972l3.424-3.424a.75.75 0 111.06 1.06l-4 4a.75.75 0 01-1.06 0l-4-4a.75.75 0 010-1.06z'/></svg>");
        background-repeat: no-repeat;
        background-size: contain;
        transition: transform 0.3s ease;
        transform: translateY(-50%) rotate(0deg);
        position: absolute;
        top: 50%;
        right: 5px;
        transform-origin: center;
        pointer-events: none;
        }


        .select2-container--open .select2-selection--single .select2-selection__arrow::after {
        transform: translateY(-50%) rotate(180deg);
        }
        .select2-container--default .select2-results__option--selectable {
            font-size: 0.9rem
        }
        .dropdown-label {
        background: #fff;
        color: #777;
        font-size: 13px;
        font-weight: 500;
        border-bottom: 1px solid #eee;
        padding: 6px 12px 4px;
        margin-bottom: 4px;
        }
        input.select2-search__field:focus-visible {
            outline: none;
            border:none!important
        }


        .customDatepicker {
            font-size: 14px;
            color: #000;
            padding-left: 40px!important;
            position: relative;
            font-weight: 400;
            background-image: url(/application/web/img/new/icons/calendar.svg)!important;
            background-size: 17px 17px!important;
            background-position: 14px center!important;
            background-repeat: no-repeat!important;
            border: 1px solid #e9e9e9;
        }
        .select2-wrapper.clock-icon .select2-container--default .select2-selection--single {
        background-image: url(/application/web/img/new/icons/clock.svg);
        background-repeat: no-repeat;
        background-position: 12px center;
        background-size: 17px 17px;
        padding-left: 40px !important;
        }

        /* age */
        .driver-age-group {
        display: flex;
        align-items: center;
        gap: 12px;
        font-family: inherit;
        }

        .driver-age-label {
        color: #000000;
        font-weight: 500;
        margin-right: 8px;
        }

        .driver-age-options {
        display: flex;
        gap: 8px;
        }

        .age-option {
        position: relative;
        }

        .age-option input[type="radio"] {
        display: none;
        }

        .age-option span {
        display: inline-block;
        padding: 0px 6px;
        border: 1px solid #000000;
        border-radius: 4px;
        background: transparent;
        color: #000000;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.2s ease;
        }

        .age-option input[type="radio"]:checked + span {
        background: #0f2146a6;
        color: #ffffff;
        border-color: transparent;
        }
        /* // age */

        .select2-with-icon + .select2-container--default .select2-selection--single {
        background-image: url('/application/web/img/new/icons/clock.svg');
        background-repeat: no-repeat!important;
        background-position: 10px center;
        background-size: 17px 17px!important;
        padding-left: 36px !important;
        }
        @media only screen and (min-width:62em) and (max-width:87.4375em) {
        .col-xl-12.mt-2.mb-2 {
            position:absolute
        }
            button.btn.btn-fullwidth.btn-main.p-2 {
            margin-top: 16px;
        }
        }
        .search {
        border-radius: 24px !important;
            }
        @media only screen and (min-width:1399px) {
        .search {
        height: 165px;
        width: 1385px;
        margin: auto;
        align-content: center;
            }
        }
        .btn-fullwidth {
            border-radius: 24px;
        }

        .image-hover-move {
        transition: transform 0.3s ease;
        display: inline-block;
        }

        .image-hover-move:hover {
        transform: translateX(-20px);
        }
        button#formSearchSubmit {
            background: #0F2146;
            background-image: linear-gradient(135deg, #0081bc, #002f7f, #002f7f, #0081bc);
            background-size: 300% 100%!Important;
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
        .bgcustom {
            background-color: #f3fff1 !important;
        }

        .d-price .btn-effect {
            position:absolute;
            right:0;
            bottom:5px
        }


        .d-price .btn-effect {
            position:absolute;
            right:0;
            bottom:5px
        }
        .btn-effect {
            background: #0F2146;
            background-image: linear-gradient(135deg, #0081bc, #002f7f, #002f7f, #0081bc);
            background-size: 300% 100%!Important;
            border-radius: 12px;
            text-transform: uppercase;
            display: inline-block;
            float: right;
            position: relative;
            color:#ffffff;
            font-weight:bolder;
        }
        .btn-effect:hover {
        background-image: linear-gradient(135deg, #002f7f, #0081bc, #0081bc, #002f7f);
            background-position: 99% 0;
            -webkit-box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
            -moz-box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
            box-shadow: 2px 2px 20px 0px rgba(var(--primary-color-rgb), 0.5);
            color:#ffffff
        }


                body {
            background-color: #f8f7fc;
            }
            .hero-section {
            height: 575px;
            background-image: url('/application/web/img/new/hero/her-koules.jpg');
            background-size: cover!important;
            background-position: center!important;
            background-repeat: no-repeat!important;
            position: relative;
            }
            .hero-section::after {
                content: "";
                display: block;
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(180deg, rgb(111 168 249 / 30%) 25%, rgba(114, 111, 249, .8) 75%, rgb(111 188 249 / 90%) 100%) !important;
                z-index: 0;
            }
            .search-container {
                margin-top: -85px;
                position: relative;
            }
            .select2 {
                background-color: white;
            }
            section#section-cars {
                padding-top: 40px;
            }
            .de-item:hover {
            background: rgba(0,187,255,0.16);
            background: linear-gradient(328deg,rgba(0,187,255,0.16) 0%, rgba(255,255,255,0) 50%, rgba(0,187,255,0.16) 100%);
            background: -webkit-linear-gradient(328deg,rgba(0,187,255,0.16) 0%, rgba(255,255,255,0) 50%, rgba(0,187,255,0.16) 100%);
            background: -moz-linear-gradient(328deg,rgba(0,187,255,0.16) 0%, rgba(255,255,255,0) 50%, rgba(0,187,255,0.16) 100%);
            }
            .breadcrumb-item+.breadcrumb-item:before {
                color: #ffffff;
            }

                .support-wrapper {
                justify-content: center;
                align-items: center;
                min-height: 150px;
                background-color: lightgray;
                border-radius: 24px;
            }

            .accordion.secondary {
                border-radius: 0.5rem;
                overflow: hidden;
                box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
                }

                .accordion-section-title {
                background-color: #0f2146;
                color: #ffffff;
                padding: 1rem 1.25rem;
                cursor: pointer;
                font-weight: 600;
                transition: background-color 0.3s ease;
                border-bottom: 1px solid #e0e0e0;
                }
                 .accordion-section-title:hover {
                 background-color: #228ef3;
                 }
                 .accordion-section-title.active {
                 background-color: #228ef3;
                 }
                 .accordion-section-content {
                 background-color: #f8f9fa;
                 padding: 1rem 1.25rem;
                 border-left: 4px solid #228ef3;
                 display: none;
                 animation: fadeIn 0.4s ease-in-out;
                 }
                 .accordion-section-content p {
                 margin: 0;
                 color: #333;
                 }
                 @keyframes fadeIn {
                 from { opacity: 0; transform: translateY(-5px); }
                 to { opacity: 1; transform: translateY(0); }
                 }

                 .aspect-ratio-box {
            position: relative;
            width: 100%;
            padding-top: 133.33%; /* 3:4 portrait */
            overflow: hidden;
            border-radius: 12px;
            }

            .location-card {
                position: absolute;
                top: 0;
                bottom: 0;
                left: 0;
                right: 0;
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                border-radius: 12px;
                overflow: hidden;
                display: flex;
                align-items: center;
                background-color: #e3e3e3;
                border-radius: 0.75rem;
                color: #0f2146;
                font-weight: 600;
                text-decoration: none;
                z-index: 0;
                transition: color 0.3s ease-in-out;
                background-repeat: no-repeat!important;

                transition: transform 0.4s ease;
            will-change: transform;
            }
            .location-card:hover {
            transform: scale(1.05);
            }

            .location-name {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 12px;
            background: linear-gradient(to top, rgb(15 33 70), transparent);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            }
            .location-name p {
                line-height: 130%;
            }

            /* arrows and dots */
            /* Arrows */
            .carousel-nav {
            font-size: 24px;
            color: #333;
            background: white;
            border: 1px solid #ddd;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: all 0.3s ease;
            }

            .carousel-nav:hover {
            background-color: #0f2146;
            color: white;
            border-color: transparent;
            }

            .owl-nav {
            position: absolute;
            top: 35%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 10px;
            pointer-events: none;
            }

            .owl-nav button {
            pointer-events: auto;
            }

            /* Dots */
            .owl-dots {
            text-align: center;
            margin-top: 20px;
            }

            .owl-dot {
            width: 10px;
            height: 10px;
            background: #ccc;
            display: inline-block;
            margin: 0 5px;
            border-radius: 50%;
            transition: all 0.3s ease;
            }

            .owl-dot.active {
            background: #65ecff;
            }

            .location-card::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(to right, rgb(255 255 255), rgb(243 243 245 / 0%), rgb(0 205 255 / 80%),  rgb(34 142 243 / 0%));
                background-size: 300% 100%;
                background-position: 0% 50%;
                opacity: 0;
                z-index: -1;
                transition: opacity 0.1s ease-in-out;
            }

            .location-card:hover::before {
                opacity: 1;
                animation: sweepGradient 0.3s ease forwards;
            }

            @keyframes sweepGradient {
                from {
                background-position: 0% 50%;
                }
                to {
                background-position: 100% 50%;
                }
            }

                .location-card:hover {
                color: white;
                }

                .location-card::before {
                background-size: 200% 100%;
                background-position: 0% 50%;
                }

                .location-card i {
                font-size: 1.5rem;
                color: #0f2146;
                margin-right: 0.8rem;
                transition: color 0.3s ease;
                }

                .location-card:hover i,
                .location-card:hover .location-arrow {
                color: white;
                }

                .location-info {
                display: flex;
                align-items: center;
                }

                .location-title {
                font-size: 1rem;
                margin: 0;
                }

                .location-subtitle {
                font-size: 0.8rem;
                font-weight: normal;
                margin: 0;
                color: #6c757d;
                transition: color 0.3s;
                }

                .location-card:hover .location-subtitle {
                color: white;
                }

                .location-arrow {
                font-size: 1.25rem;
                color: #bbb;
                transition: color 0.3s ease;
                }
                section#section-faq {
                padding: 0px 0px 60px 0px;
                }



                 .destination-card {
                    justify-content: space-between;
                    position: relative;
                    display: flex;
                    align-items: center;
                    background-color: #e3e3e3;
                    padding: 0.8rem;
                    border-radius: 0.75rem;
                    overflow: hidden;
                    color: #0f2146;
                    font-weight: 600;
                    text-decoration: none;
                    z-index: 0;
                    transition: color 0.3s ease-in-out;
                }

                .destination-card::before {
                    content: '';
                    position: absolute;
                    inset: 0;
                    background: linear-gradient(to right, #f3f3f5, #f3f3f5, #0f2146, #228ef3);
                    background-size: 300% 100%;
                    background-position: 0% 50%;
                    opacity: 0;
                    z-index: -1;
                    transition: opacity 0.1s ease-in-out;
                }

                .destination-card:hover::before {
                    opacity: 1;
                    animation: sweepGradient 0.3s ease forwards;
                }

                @keyframes sweepGradient {
                    from {
                    background-position: 0% 50%;
                    }
                    to {
                    background-position: 100% 50%;
                    }
                }

                .destination-card:hover {
                    color: white;
                }

                .destination-card i {
                    font-size: 1.5rem;
                    color: #0f2146;
                    margin-right: 0.8rem;
                    transition: color 0.3s ease;
                }

                .destination-card:hover i,
                .destination-card:hover .destination-arrow {
                    color: white;
                }

                .destination-info {
                    display: flex;
                    align-items: center;
                }

                .destination-title {
                    font-size: 1rem;
                    margin: 0;
                }

                .destination-subtitle {
                    font-size: 0.8rem;
                    font-weight: normal;
                    margin: 0;
                    color: #6c757d;
                    transition: color 0.3s;
                }

                .destination-card:hover .destination-subtitle {
                    color: white;
                }

                .destination-arrow {
                    font-size: 1.25rem;
                    color: #bbb;
                    transition: color 0.3s ease;
                }

    </style>