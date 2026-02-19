    <?php
require 'component/header.php';
?>

    <div id="wrapper" style="background-color: #ffffff;">
        <!-- page preloader begin -->
        <!-- <div id="de-preloader"></div> -->
        <!-- page preloader close -->

         <div id="top"></div>
         <!-- hero -->
         <style>
/* Custom CSS */
body {
    background-color: #f8f7fc;
}
.hero-section {
  height: 475px;
  background-image: url('application/web/img/new/hero/sea-water.jpg');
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
background-image: radial-gradient(circle farthest-corner at 10% 20%, rgb(2 37 78 / 80%) 0%, rgb(4 56 126 / 80%) 19.7%, rgb(85 245 221 / 80%) 100.2%);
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
    padding-bottom: 40px;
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
         </style>

<!-- Hero -->
<section class="hero-section d-flex align-items-center text-white">
  <div class="container z1 text-left">
    <div class="row">
        <div class="col-12 text-center">
            <h1 class="fw-bold m-0">Car Rental Locations in Crete</h1>
             <p class="lead">Explore Crete with ease choose from multiple rental points across the island.</p>

        </div>
    </div>
  </div>
</section>
 <!-- hero -->

<!-- search -->
                <div class="container search-container">
                     <div class="row align-items-center pb-5" >
                                <div class="search p-4 rounded-3 shadow bgcustom">
                                  <?php require 'component/search_form.php'; ?>
                                </div>
                      </div>
                </div>
              </div>
<!-- locations carousel -->
<section class="popular-locations bg-light pt-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>

        <h2 class="fw-bold">Our Car Rental Stations in Crete</h2>
        <p class="mb-1">BChoose the station nearest to you and start your island adventure with ease.</p>
      </div>
    </div>

<div class="owl-carousel" id="locations-carousel">
  <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/heraklion.jpg');">
    <div class="location-name"><h4 class="text-white p-0 m-0">Heraklion City</h4>
          <p>25th August Street 101, 71202 Heraklion</p></div></div></div></div>
  <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/heraklion-airport.jpg');">
    <div class="location-name"><h4 class="text-white p-0 m-0">Heraklion Airport</h4>
          <p>Heraklion Airport, 71601 Heraklion</p></div></div></div></div>
  <!-- <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/heraklion-port.jpg');"><div class="location-name">Heraklion Port</div></div></div></div> -->
  <!-- <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/chania.jpg');"><div class="location-name">Chania</div></div></div></div> -->
  <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/chania-airport.jpg');"><div class="location-name"><h4 class="text-white p-0 m-0">Chania Airport</h4>
          <p>Chania International Airport, 73100 Chania</p></div></div></div></div>
  <!-- <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/chania-port.jpg');"><div class="location-name">Chania Port Soudas</div></div></div></div> -->
  <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/rethymnon.jpg');"><div class="location-name"><h4 class="text-white p-0 m-0">Rethymnon</h4>
          <p>Rethymnon, 74100 Rethymnon</p></div></div></div></div>
  <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/plakias.jpg');"><div class="location-name"><h4 class="text-white p-0 m-0">Plakias</h4>
          <p>Plakias, 74060 Rethymnon</p></div></div></div></div>
  <!-- <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/agios-nikolaos.jpg');"><div class="location-name">Agios Nikolaos</div></div></div></div> -->
  <!-- <div class="item"><div class="aspect-ratio-box"><div class="location-card rounded shadow-sm" style="background-image: url('application/web/img/new/location/agios-nikolaos-port.jpg');"><div class="location-name">Agios Nikolaos Port</div></div></div></div> -->
</div>
  </div>
  <!-- <div class="container">
      <div class="row">
        <div class="col-12 text-center">
          <a href="locations.html" class="btn btn-effect float-end">View All Locations</a>
        </div>
      </div>
  </div> -->
</section>
  <!-- locations carousel end -->
<style>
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

/* //arrows and dots */
</style>

<!-- location-card styles -->
<style>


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
  </style>
  <!-- //location-card styles -->

<?php
// ===========================================================
// 1. IDs ανά Region
// ===========================================================
$regionIds = [
    'Chania'    => [7, 8, 9, 34, 35],
    'Rethymnon' => [10, 11, 12, 13, 14, 15, 16, 41, 43],
    'Heraklion' => [2, 3, 4, 5, 6, 20, 21, 22, 24, 25, 42],
    'Lasithi'   => [29, 26, 27, 30, 23],
];

// ===========================================================
// 2. Χάρτης id → Region (για γρήγορο lookup)
// ===========================================================
$idToRegion = [];
foreach ($regionIds as $regionName => $ids) {
    foreach ($ids as $id) {
        $idToRegion[(int)$id] = $regionName;
    }
}

// ===========================================================
// 3. Initialize buckets
// ===========================================================
$regions = [
    'Chania'    => [],
    'Rethymnon' => [],
    'Heraklion' => [],
    'Lasithi'   => [],
];

// ===========================================================
// 4. Dynamic grouping by region
// ===========================================================
foreach ($tpl['location'] as $value) {

    // ΜΗΝ φιλτράρεις με show_to_menu εδώ
    // if ($value['show_to_menu'] != 1) continue;

    $id = (int)$value['id'];
    if (!isset($idToRegion[$id])) continue;

    $region = $idToRegion[$id];

    $slug = Util::friendlyURL(
        $value['slug_url_' . $this->controller->tpl['select_language']['id']]
    );

    $url = !empty($this->controller->tpl['select_language']['short_lang'])
        ? INSTALL_URL . $this->controller->tpl['select_language']['short_lang'] . '/' . $slug . '.html'
        : INSTALL_URL . $slug . '.html';

    $title = $value['i18n'][$this->controller->tpl['select_language']['id']]['location'];

    switch ($value['location_type']) {
        case 'airport':
            $icon = '<i class="fa fa-plane text-primary"></i>';
            break;
        case 'port':
            $icon = '<i class="fa fa-ship text-info"></i>';
            break;
        case 'hotel':
            $icon = '<i class="fa fa-hotel text-warning"></i>';
            break;
        default:
            $icon = '<i class="fa fa-map-marker text-success"></i>';
            break;
    }

    $regions[$region][] = [
        'title' => $title,
        'url'   => $url,
        'icon'  => $icon,
        'type'  => $value['location_type'],
    ];
}
?>




<!-- Destinations Section -->
<div id="destinations" class="container py-5">

    <div>
        <h2 class="fw-bold text-center">Find the Perfect Pickup Spot</h2>
        <p class="text-center">Serving locals and visitors across the Crete island with reliable rentals in every region.</p>
    </div>

    <!-- ========================= -->
    <!-- CHANIA REGION -->
    <!-- ========================= -->
    <h4 class="fw-bold mt-5 mb-3">Chania Region</h4>
    <div class="row g-3">
        <?php foreach ($regions['Chania'] as $item): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="<?= $item['url'] ?>" class="destination-card">
                <div class="destination-info">
                    <?= $item['icon'] ?>
                    <div>
                        <p class="destination-title mb-1"><?= $item['title'] ?></p>
                        <p class="destination-subtitle mb-0">Chania Region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
        <?php endforeach; ?>
    </div>


    <!-- ========================= -->
    <!-- RETHYMNON REGION -->
    <!-- ========================= -->
    <h4 class="fw-bold mt-5 mb-3">Rethymnon Region</h4>
    <div class="row g-3">
        <?php foreach ($regions['Rethymnon'] as $item): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="<?= $item['url'] ?>" class="destination-card">
                <div class="destination-info">
                    <?= $item['icon'] ?>
                    <div>
                        <p class="destination-title mb-1"><?= $item['title'] ?></p>
                        <p class="destination-subtitle mb-0">Rethymnon Region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
        <?php endforeach; ?>
    </div>


    <!-- ========================= -->
    <!-- HERAKLION REGION -->
    <!-- ========================= -->
    <h4 class="fw-bold mt-5 mb-3">Heraklion Region</h4>
    <div class="row g-3">
        <?php foreach ($regions['Heraklion'] as $item): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="<?= $item['url'] ?>" class="destination-card">
                <div class="destination-info">
                    <?= $item['icon'] ?>
                    <div>
                        <p class="destination-title mb-1"><?= $item['title'] ?></p>
                        <p class="destination-subtitle mb-0">Heraklion Region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
        <?php endforeach; ?>
    </div>


    <!-- ========================= -->
    <!-- LASITHI REGION -->
    <!-- ========================= -->
    <h4 class="fw-bold mt-5 mb-3">Lasithi Region</h4>
    <div class="row g-3">
        <?php foreach ($regions['Lasithi'] as $item): ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="<?= $item['url'] ?>" class="destination-card">
                <div class="destination-info">
                    <?= $item['icon'] ?>
                    <div>
                        <p class="destination-title mb-1"><?= $item['title'] ?></p>
                        <p class="destination-subtitle mb-0">Lasithi Region</p>
                    </div>
                </div>
                <span class="destination-arrow">&rsaquo;</span>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

</div>
<!-- // Destinations Section -->



<!-- Destination Card Styles -->
<style>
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
<!-- // Destination Card Styles -->


<style>
    .support-wrapper {
    justify-content: center;
    align-items: center;
    min-height: 150px;
    background-color: lightgray;
    border-radius: 24px;
}

</style>



<!-- faqs -->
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
                            <h2>Your Questions Answered</h2>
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
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row mt-5">
         <div class="col-12 text-center">
          <a href="locations.html" class="btn btn-effect float-end">View All faqs</a>
        </div>
</div>
                </div>

            </section>
<!-- faqs end -->

<!-- testimonials -->
<section>
    <div class="container">
        <h2>Rated & Reviewed by Real Customers</h2>
        <p>Your satisfaction is our top priority but don’t just take our word for it.</p>
        <script defer async src='https://cdn.trustindex.io/loader.js?7777fc949b42500ca526600d0d0'></script>
    </div>
</section>
<!-- // testimonials -->

<!-- car offers -->
<section id="section-cars" class="bg-light">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12  text-left">
                            <h2>Cheap car hire deals</h2>
                            <p>Driving your dreams to reality with an exquisite fleet of versatile vehicles for unforgettable journeys.</p>
                            <div class="spacer-20"></div>
                        </div>

                        <div class="clearfix"></div>

                        <div id="items-carousel" class="owl-carousel wow fadeIn">

                            <div class="col-lg-12">
                                <div class="de-item mb30">
                                    <div class="d-img">
                                        <img src="application/web/img/new/jeep-renegade.png" class="img-fluid" alt="">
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

                                        <style>
                                            .de-item {
                                            border-radius: 24px;
                                            -webkit-border-radius: 24px;
                                            }
                                            .de-item .d-img img {
                                                box-shadow: none;
                                                max-width: 250px;
                                            }
                                            .owl-prev, .d-nav-left {
                                                left: -50px;
                                            }
                                            .owl-next, .d-nav-right {
                                               right: -50px;
                                            }
                                            .owl-prev, .owl-next, .d-nav-left, .d-nav-right {
                                                top: 40%;
                                             }
                                            .owl-stage .col-lg-12:after {
                                                content: "";
                                                position: absolute;
                                                width: 100%;
                                                height: 25%;
                                                z-index: -3;
                                                background-image: url('images/car-bg.svg');
                                                background-repeat: no-repeat;
                                                transform: rotate(0deg);
                                                top: 100px;
                                                overflow: hidden;
                                                background-position: unset;
                                            }
                                            .car-icons__item {
                                            font-size: 0.85rem;
                                            color: #333;
                                            }

                                            .car-icons__icon {
                                                width: 20px;
                                                height: 20px;
                                                background-size: contain!important;
                                                background-repeat: no-repeat!important;
                                                background-position: center!important;
                                                flex-shrink: 0;
                                            }
                                            span.car-icons__label {
                                                font-weight: 700;
                                                color: black;
                                            }
                                            /* Icons */
                                            .icon-seats .car-icons__icon {
                                            background-image: url('icons/passengers.svg');
                                            }

                                            .icon-luggage-large .car-icons__icon {
                                            background-image: url('icons/large-luggage.svg');
                                            }

                                            .icon-luggage-small .car-icons__icon {
                                            background-image: url('icons/small-luggage.svg');
                                            }

                                            .icon-ac .car-icons__icon {
                                            background-image: url('icons/aircondition.svg');
                                            }

                                            .icon-transmission .car-icons__icon {
                                            background-image: url('icons/transmission.svg');
                                            }
                                        </style>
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
                                        <img src="application/web/img/new/kia-stonic.png" class="img-fluid" alt="">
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
                                        <img src="application/web/img/new/toyota-aygo-2022.webp" class="img-fluid" alt="">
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
                                        <img src="application/web/img/new/peugeot-108.png" class="img-fluid" alt="">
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
                                        <img src="application/web/img/new/volkswagen-up.png" class="img-fluid" alt="">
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
                                        <img src="application/web/img/new/fiat-500-hybrid.png" class="img-fluid" alt="">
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

      <section class="py-5 bg-primary text-white text-center">
        <div class="container">
          <h2 class="mb-3 fw-bold">Ready to hit the road?</h2>
          <p class="mb-4 fs-5">Find the perfect rental car for your trip to Crete <br>fast, easy, and stress-free.</p>
          <a href="#" class="btn btn-light btn-lg fw-semibold">
            Start Your Search
          </a>
        </div>
      </section>

        </div>
        <!-- content close -->
        <a href="#" id="back-to-top"></a>



        <!-- footer begin -->
      <style>
              footer {
          background: #ffffff;
          color: #000641;
          padding: 60px 0;
            }
            footer h4, footer h4, footer h5, footer h6 {
                color: #363636;
            }

            .footer-custom h3{
                color: #0f2146;
            }
            .form-select {
                background-repeat: no-repeat!important;
                background-size: 16px 12px !important;
            }


            .footer-custom {
              position: relative;
              overflow: hidden;
              padding: 80px 0px;
            }

            .footer-bg {
              position: absolute;
              inset: 0;
              background-image: url('images/footer-bg-transparent-ww.png');
              background-repeat: no-repeat!important;
              background-position: center bottom;
              background-size: cover!important;
              opacity: 0.7;
              z-index: 0;
              pointer-events: none;
            }

            .footer-custom .container {
              position: relative;
              z-index: 1;
            }
            .footer-custom a {
            color: #d3d3d3;
            }
            .footer-custom a:hover {
            color: #ffffff;
            }
            footer a {
                font-weight: 200;
            }
            footer ul li {
                padding: 8px 0px;
                line-height: 180%;
            }
            .footer-content {
                max-width: 1170px;
                padding: 40px 0px;
            }
            .social-icons i {
                color: #fff!important;
            }
            .social-icons i:hover {
                background: #5c6578;
            }
            .svg-icon.monza{
                max-width: 100px;
                text-align: center;
                opacity: .8;
                vertical-align: middle;
            }
            .svg-icon.monza img, .svg-icon.monza svg {
                max-width: 75px;
                max-height: 50px;
                margin-left: 5px;
                margin-right: 0px;
            }
      </style>