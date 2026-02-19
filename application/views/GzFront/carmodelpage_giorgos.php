<?php require 'component/header.php'; ?>

<div class="container py-5">

    <!-- ------ TITLE ------ -->
    <div class="mb-4">
<h2 class="fw-bold">
    <?php
        $langId = $this->controller->tpl['select_language']['id'];
        $car    = $tpl['car'];
        $make   = $car['i18n'][$langId]['make'] ?? $car['make'];
        $model  = $car['i18n'][$langId]['model'] ?? $car['model'];

        // Full string from DB
        $fullName = trim($make . ' ' . $model);

        // Full multilingual phrase list
        $similarPhrases = [
            // EN
            'or similar', 'or equivalent',
            // GR
            'ή παρόμοιο', 'ή αντίστοιχο',
            // DE
            'oder ähnlich', 'oder vergleichbar', 'oder gleichwertig',
            // FR
            'ou similaire', 'ou équivalent',
            // IT
            'o simile', 'o equivalente',
            // ES
            'o similar', 'o equivalente',
            // PT
            'ou similar', 'ou equivalente',
            // NL
            'of gelijkwaardig', 'of vergelijkbaar',
            // PL
            'lub podobny', 'lub równoważny',
            // CZ
            'nebo podobné', 'nebo ekvivalentní',
            // SK
            'alebo podobné', 'alebo ekvivalentné',
            // HU
            'vagy hasonló', 'vagy egyenértékű',
            // RO
            'sau similar', 'sau echivalent',
            // BG
            'или подобен', 'или еквивалентен',
            // RU
            'или аналогичный', 'или эквивалентный',
            // UA
            'або подібний', 'або еквівалентний',
            // SE
            'eller liknande', 'eller motsvarande',
            // DK
            'eller lignende', 'eller tilsvarende',
            // NO
            'eller lignende', 'eller tilsvarende',
            // FI
            'tai vastaava'
        ];

        // Replace detected phrase
        foreach ($similarPhrases as $phrase) {
            if (stripos($fullName, $phrase) !== false) {
                $fullName = str_ireplace(
                    $phrase,
                    '<span class="gradient-text">'.$phrase.'</span>',
                    $fullName
                );
                break;
            }
        }

        echo $fullName;
    ?>
</h2>


        <div class="text-muted">
            <?php echo htmlspecialchars($car['category']); ?>
        </div>
    </div>

    <!-- ------ GALLERY + RIGHT COLUMN ------ -->
    <div class="row g-4 d-flex align-items-stretch">

        <!-- LEFT COLUMN – GALLERY -->
        <div class="col-lg-7 d-flex">
            <div class="card shadow-3 rounded-4 p-3 flex-fill">
                <div id="carGallery" class="carousel slide" data-mdb-ride="carousel">

                    <!-- CAROUSEL IMAGES -->
                    <div class="carousel-inner rounded-4">
                        <?php if (!empty($tpl['images'])): ?>
                            <?php foreach ($tpl['images'] as $index => $img): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <img src="<?php echo INSTALL_URL . UPLOAD_PATH . 'cars/original/' . $img['original']; ?>"
                                         class="d-block w-100"
                                         style="aspect-ratio:400/249; object-fit:none; width: 400px; margin: auto;"
                                         alt="<?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>">
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="carousel-item active">
                                <img src="/no-image.jpg" class="d-block w-100" style="aspect-ratio:400/249; object-fit:cover;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Arrows -->
                <button class="carousel-control-prev" type="button" data-mdb-target="#carGallery" data-mdb-slide="prev">
                    <i class="bi bi-chevron-left fs-1 text-primary"></i>
                </button>

                <button class="carousel-control-next" type="button" data-mdb-target="#carGallery" data-mdb-slide="next">
                    <i class="bi bi-chevron-right fs-1 text-primary"></i>
                </button>


                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN – TOP FEATURES YOU'LL GET -->
        <div class="col-lg-5 d-flex">
            <div class="card shadow-3 rounded-4 p-4 flex-fill">
                <h4 class="fw-bold mb-4 gradient-text">Top Features You'll Get</h4>

                <div class="d-flex flex-column gap-3">

                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-check-circle-fill text-primary fs-3"></i>
                        <div>
                            <h6 class="fw-semibold mb-1">Easy Online Booking</h6>
                            <p class="text-muted small mb-0">Quick and simple reservation process.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-lightning-charge-fill text-primary fs-3"></i>
                        <div>
                            <h6 class="fw-semibold mb-1">Fast Car Pickup</h6>
                            <p class="text-muted small mb-0">Get on the road in minutes.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-stars text-primary fs-3"></i>
                        <div>
                            <h6 class="fw-semibold mb-1">Clean & Maintained Vehicles</h6>
                            <p class="text-muted small mb-0">Sanitized before every rental.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-headset text-primary fs-3"></i>
                        <div>
                            <h6 class="fw-semibold mb-1">Excellent Support</h6>
                            <p class="text-muted small mb-0">Friendly 24/7 assistance.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- ------ HIGHLIGHTS ------ -->
    <div class="row g-4 mt-4">

        <div class="col-md-3">
            <div class="card p-3 shadow-1 text-center rounded-4">
                <i class="bi bi-credit-card fs-1 text-primary"></i>
                <h6 class="fw-bold mt-2">No credit card required</h6>
                <p class="small text-muted">Book without a credit card.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-1 text-center rounded-4">
                <i class="bi bi-life-preserver fs-1 text-primary"></i>
                <h6 class="fw-bold mt-2">24/7 roadside assistance</h6>
                <p class="small text-muted">We’re here anytime, anywhere.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-1 text-center rounded-4">
                <i class="bi bi-shield-check fs-1 text-primary"></i>
                <h6 class="fw-bold mt-2">Full insurance options</h6>
                <p class="small text-muted">Upgrade your coverage anytime.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-1 text-center rounded-4">
                <i class="bi bi-piggy-bank fs-1 text-primary"></i>
                <h6 class="fw-bold mt-2">Budget friendly</h6>
                <p class="small text-muted">Affordable daily rates.</p>
            </div>
        </div>

    </div>

    <!-- ------ SPECIFICATIONS ------ -->
    <div class="card p-4 shadow-1 rounded-4 mt-4">
        <h4 class="fw-bold mb-3 gradient-text">Specifications</h4>

        <div class="row g-3">

            <div class="col-6">
                <i class="bi bi-people fs-4 text-primary"></i>
                <?php echo (int)$car['passengers']; ?> Passengers
            </div>

            <?php if (isset($car['bags_large'])): ?>
            <div class="col-6">
                <i class="bi bi-bag fs-4 text-primary"></i>
                <?php echo (int)$car['bags_large']; ?> Large Luggage
            </div>
            <?php endif; ?>

            <?php if (isset($car['bags'])): ?>
            <div class="col-6">
                <i class="bi bi-bag-heart fs-4 text-primary"></i>
                <?php echo (int)$car['bags']; ?> Small Luggage
            </div>
            <?php endif; ?>

            <div class="col-6">
                <i class="bi bi-door-closed fs-4 text-primary"></i>
                <?php echo (int)$car['doors']; ?> Doors
            </div>

              <div class="col-6">
                <i class="bi bi-fuel-pump fs-4 text-primary"></i>
                <?php echo (int)$car['fuel']; ?> Fuel
            </div>


            <div class="col-6">
                <i class="bi bi-gear fs-4 text-primary"></i>
                <?php echo htmlspecialchars($car['transmission']); ?>
            </div>

            <?php if (!empty($car['air_conditioning'])): ?>
            <div class="col-6">
                <i class="bi bi-snow fs-4 text-primary"></i>
                Air Conditioning
            </div>
            <?php endif; ?>

            <?php if (empty($car['bluetooth'])): ?>
            <div class="col-6">
                <i class="bi bi-bluetooth fs-4 text-primary"></i>
                Bluetooth
            </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- ------ DESCRIPTION ------ -->
    <div class="card p-4 shadow-1 rounded-4 mt-4 col-md-12 mx-auto">
        <h4 class="fw-bold gradient-text">
            <?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>
        </h4>
        <p class="text-muted mt-2">
           <?php echo htmlspecialchars($car['description'] . ' ' . $car['description']); ?>
        </p>
    </div>

    <!-- ------ OPTIONAL EXTRAS ------ -->
    <div class="card p-4 shadow-1 rounded-4 mt-4">
        <h4 class="fw-bold mb-4 gradient-text">Optional Extras</h4>

        <div class="row g-3">

            <!-- Baby / Child Seat -->
            <div class="col-md-3 text-center">
                <div class="p-3 border rounded-4">
                    <i class="bi bi-person fs-1 text-primary"></i>
                    <div class="fw-bold mt-2">Baby / Child Seat</div>
                    <!-- <div class="text-muted small">€5/day</div> -->
                </div>
            </div>

            <!-- Booster -->
            <div class="col-md-3 text-center">
                <div class="p-3 border rounded-4">
                    <i class="bi bi-person fs-1 text-primary"></i>
                    <div class="fw-bold mt-2">Booster Seat</div>
                    <!-- <div class="text-muted small">€5/day</div> -->
                </div>
            </div>

            <!-- WiFi -->
            <div class="col-md-3 text-center">
                <div class="p-3 border rounded-4">
                    <i class="bi bi-wifi fs-1 text-primary"></i>
                    <div class="fw-bold mt-2">WIFI Hotspot</div>
                    <!-- <div class="text-muted small">€10/day</div> -->
                </div>
            </div>

            <!-- Extra Insurance -->
            <div class="col-md-3 text-center">
                <div class="p-3 border rounded-4">
                    <i class="bi bi-shield-check fs-1 text-primary"></i>
                    <div class="fw-bold mt-2">Extra Insurance</div>
                    <!-- <div class="text-muted small">€12/day</div> -->
                </div>
            </div>

        </div>
    </div>

    <!-- ------ FAQ ------ -->
<div class="container py-5">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="card p-4 shadow-1 rounded-4 mt-4">

    <h4 class="fw-bold mb-4 gradient-text">Frequently Asked Questions</h4>

    <div class="addon addon-accordion">
        <div class="addon-content">
            <div class="panel-group">

                <!-- FAQ 1 -->
                <div class="panel panel-info" data-faq-item>
                    <div class="panel-heading active"
                        data-bs-toggle="collapse"
                        href="#car-faq-1"
                        role="button"
                        aria-expanded="true"
                        aria-controls="car-faq-1">

                        <span class="panel-title">Is this car suitable for long trips?</span>
                        <span class="toggle-direction"><i class="bi bi-chevron-right"></i></span>
                    </div>

                    <div class="panel-collapse collapse show" id="car-faq-1">
                        <div class="panel-body" data-faq-body>
                            <div class="addon-wrapper">
                                <div class="clearfix">
                                    <div class="addon addon-text-block">
                                        <div class="addon-content">
                                            Yes, this model is fuel-efficient, comfortable and ideal for exploring long distances in Crete.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="panel panel-info" data-faq-item>
                    <div class="panel-heading"
                        data-bs-toggle="collapse"
                        href="#car-faq-2"
                        role="button"
                        aria-expanded="false"
                        aria-controls="car-faq-2">

                        <span class="panel-title">How much luggage does it fit?</span>
                        <span class="toggle-direction"><i class="bi bi-chevron-right"></i></span>
                    </div>

                    <div class="panel-collapse collapse" id="car-faq-2">
                        <div class="panel-body" data-faq-body>
                            <div class="addon-wrapper">
                                <div class="clearfix">
                                    <div class="addon addon-text-block">
                                        <div class="addon-content">
                                            Most models fit 1 large and 1 small suitcase. Luggage capacity may vary slightly.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="panel panel-info" data-faq-item>
                    <div class="panel-heading"
                        data-bs-toggle="collapse"
                        href="#car-faq-3"
                        role="button"
                        aria-expanded="false"
                        aria-controls="car-faq-3">

                        <span class="panel-title">Is insurance included?</span>
                        <span class="toggle-direction"><i class="bi bi-chevron-right"></i></span>
                    </div>

                    <div class="panel-collapse collapse" id="car-faq-3">
                        <div class="panel-body" data-faq-body>
                            <div class="addon-wrapper">
                                <div class="clearfix">
                                    <div class="addon addon-text-block">
                                        <div class="addon-content">
                                            Basic insurance is always included. Additional full protection options are available during booking.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="panel panel-info" data-faq-item>
                    <div class="panel-heading"
                        data-bs-toggle="collapse"
                        href="#car-faq-4"
                        role="button"
                        aria-expanded="false"
                        aria-controls="car-faq-4">

                        <span class="panel-title">Is airport delivery available?</span>
                        <span class="toggle-direction"><i class="bi bi-chevron-right"></i></span>
                    </div>

                    <div class="panel-collapse collapse" id="car-faq-4">
                        <div class="panel-body" data-faq-body>
                            <div class="addon-wrapper">
                                <div class="clearfix">
                                    <div class="addon addon-text-block">
                                        <div class="addon-content">
                                            Yes, you can pick up or drop off your rental car directly at the airport for maximum convenience.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- END panel-group -->
        </div>
    </div>

</div>
    </div>
            </div>

<!-- --- FAQ LOOK & FEEL (CSS) --->
<style>

    /* Targeting the panels within the existing wrapper */
    .addon-accordion .panel-group{ display:grid; gap:12px; }
    .addon-accordion .panel{
    border:0; margin:0; border-radius:.65rem; box-shadow:0 6px 18px rgba(0,0,0,.08);
    overflow:hidden; background:transparent;
    }

    /* Header bar */
    .addon-accordion .panel-heading{
    background-image: linear-gradient(135deg, #0081bc, #002f7f, #002f7f, #0081bc);
    background-size: 300% 100% !Important;
    color:#fff; padding:.95rem 1.1rem; border:0; cursor:pointer;
    display:flex; align-items:center; justify-content:space-between;
    }
    .addon-accordion .panel-heading.active,
    .addon-accordion .panel-heading[aria-expanded="true"]{ background:#228ef3; color:#fff; }

    /* Title & arrow */
    .addon-accordion .panel-heading .panel-title{ font-weight:700; font-size:1.05rem; margin:0; }
    .addon-accordion .panel-heading .toggle-direction{ margin-left:.75rem; display:inline-flex; transition:transform .25s ease; }
    .addon-accordion .panel-heading.active .toggle-direction,
    .addon-accordion .panel-heading[aria-expanded="true"] .toggle-direction{ transform:rotate(180deg); }

    /* Summary */
    .addon-accordion .panel-collapse{ background:#f8f9fa; }
    .addon-accordion .panel-body {
        padding: 1rem 1.1rem;
        border-left: 4px solid #228ef3;
        color: #213547;
        border-bottom-right-radius: .65rem;
        border-bottom-left-radius: .65rem;
    }

    /* Hover/focus */
    .addon-accordion .panel-heading:hover{ filter:brightness(1.05); }
    .addon-accordion .panel-heading:focus{ outline:0; box-shadow:0 0 0 3px rgba(34,142,243,.25); }


        /* HERO */
   .header-hero{
        background-image: linear-gradient(135deg, #0081bc, #002f7f, #002f7f, #0081bc);
        color:#fff;
        text-align:center;
    }
   .header-hero-inner{
        max-width:780px;
        margin-left:auto;
        margin-right:auto;
    }
   .header-hero-title{
        font-weight:700;
    }
   .header-hero-desc{
        color:rgba(255,255,255,.7);
    }
   .header-chip{
        display:flex;
        align-items:center;
        gap:12px;
        background:rgba(255,255,255,.15);
        backdrop-filter:blur(6px);
        -webkit-backdrop-filter:blur(6px);
        border:1px solid rgba(255,255,255,.2);
        padding:12px 20px;
        border-radius:14px;
        min-width:260px;
        color:#fff;
        text-decoration:none;
        box-shadow:0 2px 6px rgba(0,0,0,.15);
        transition:all .25s ease-in-out;
    }
   .header-chip:hover{
        background:rgba(255,255,255,.25);
        transform:translateY(-1px);
    }
   .header-chip-icon{
        background:rgba(255,255,255,.15);
        border-radius:12px;
        width:40px;
        height:40px;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#fff;
        font-size:1rem;
    }
    section#toptitle {
    padding: 0px;
  }
  /* ===== Upwork-like FAQ Search ===== */
  .faq-search{
    position: relative;
    max-width: 780px;
    margin: 0 auto;
  }
  .faq-search__input{
    border-radius: 9999px;
    padding: 14px 88px 14px 48px; /* right for clear+button, left for icon */
    border: 1px solid rgba(0,0,0,.15);
    box-shadow: 0 2px 8px rgba(0,0,0,.10);
  }
  .faq-search__input:focus{
    border-color: rgba(34,142,243,.6);
    box-shadow: 0 0 0 4px rgba(34,142,243,.18);
    outline: 0;
  }

  /* left icon inside the input */
  .faq-search__icon-start{
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1rem;
    color: #6c757d;
    pointer-events: none;
  }

  /* Clear “x” */
  .faq-search__clear{
    position: absolute;
    right: 66px;
    top: 50%;
    transform: translateY(-50%);
    border: 0;
    background: transparent;
    color: #6c757d;
    padding: 6px;
    line-height: 1;
    display: none; /* show only when there is text */
  }
  .faq-search__clear:hover{ color: #495057; }


  .faq-search__submit{
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,.6);
    background: #0f2146;
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,.15);
  }
  .faq-search__submit:hover{ filter: brightness(1.05); }
  .faq-search__submit:active{ transform: translateY(-50%) scale(.98); }

  /* when there is a value in the input, show the clear */
  .faq-search.has-value .faq-search__clear{ display: inline-flex; }

  /* Small screens: input full width, same look */
  @media (max-width: 576px){
    .faq-search__input{ padding: 12px 84px 12px 44px; }
    .faq-search__submit{ width: 40px; height: 40px; }
  }

  /* disable the default clear icon of browsers */
  .faq-search__input::-webkit-search-cancel-button {
    -webkit-appearance: none;
    appearance: none;
    display: none;
  }
  .faq-search__input::-ms-clear {
    display: none;
    width: 0;
    height: 0;
  }
  .faq-search__input::-moz-search-clear {
    display: none;
  }
  .faq-search__clear i {
    font-size: 0.9rem;
    line-height: 1;
  }


</style>
</div>
