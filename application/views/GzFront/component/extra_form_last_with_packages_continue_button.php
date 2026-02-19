<?php
$pickupTs = Util::dateToTimestamp($tpl['option_arr_values']['date_format'], $_POST['pickup']);
$returnTs = Util::dateToTimestamp($tpl['option_arr_values']['date_format'], $_POST['return']);
$days = (int) $tpl['days'];

/**
 * 1. Dynamic selection of Basic / Premium package
 *
 * The controller GzFront::extra() provides $tpl['packages']:
 * - only the packages that apply for:
 *   - this region
 *   - this car
 *   - this date range
 * - and already sorted (usort) from "low coverage" to "high coverage"
 *
 * So:
 * - the first element => Basic (or low tier)
 * - the last element => Premium / Full (or high tier)
 * and this works in the future with different date ranges, without hardcoded IDs.
 */

$basicPkg   = null;
$premiumPkg = null;

if (!empty($tpl['packages'])) {
  $basicPkg = $tpl['packages'][0];
  $premiumPkg = $tpl['packages'][count($tpl['packages']) - 1];
}

if ($premiumPkg === null) {
  $premiumPkg = $basicPkg;
}

/**
 * 2. Premium (full) is the default in the UI
 */
$selectedPackageId = !empty($premiumPkg['id']) ? (int)$premiumPkg['id'] : '';

/**
 * 3. Helper functions
 */

// extras calc helpers
function extra_max_qty($v){ return ($v['extra_type']==='percount' || $v['extra_type']==='perdaycount') ? 3 : 1; }
function extra_is_per_day($v){ return ($v['extra_type']==='perday' || $v['extra_type']==='perdaycount'); }
function extra_has_qty($v){ return ($v['extra_type']==='percount' || $v['extra_type']==='perdaycount'); }
function extra_price_label($v, $currency, $days){
  if($v['extra_calculate']==='price'){
    $per = extra_is_per_day($v) ? '/'.__('day') : '';
    $unit = extra_has_qty($v) ? ' / '.__('unit') : '';
    return Util::currenctFormat($currency, $v['extra_price'])." {$per}{$unit}";
  }
  return $v['extra_price'].'%';
}

// insurance: display YES/NO icon
function pkgIcon($yesNo) {
  $val = is_string($yesNo) ? strtoupper(trim($yesNo)) : $yesNo;
  $isYes = ($val === 'YES' || $val === 'Y' || $val === 1 || $val === '1');
  if ($isYes) {
    return '<img src="https://develop.smart-carrental.com/application/web/img/new/icons/check.svg" alt="yes">';
  } else {
    return '<img src="https://develop.smart-carrental.com/application/web/img/new/icons/x.svg" alt="no">';
  }
}

// Waiver Excess: liability για Basic
function waiverText($pkg, $currency, $fallbackText = '') {
  if (!empty($pkg['waiver_excess'])) {
    $amt = Util::currenctFormat($currency, $pkg['waiver_excess']);
    return "but you're still liable up to <strong>{$amt}</strong> in case of damage or theft.";
  }
  return $fallbackText !== '' ? $fallbackText : "but you're still liable in case of damage or theft.";
}

// Premium price per day
function premiumPerDayText($pkg, $currency) {
  if (!empty($pkg['per_day'])) {
    return Util::currenctFormat($currency, $pkg['per_day']) . ' / ' . __('day');
  }
  return '—';
}

// safe HTML for extras
function render_safe_html($s){
  $decoded = html_entity_decode((string)$s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
  return strip_tags($decoded, '<b><strong><i><em><u><br><span>');
}

/**
 * 4. featureMap
 *
 * This map states:
 * - which field (database column) to read from the package (YES/NO)
 * - which label to show in the first column of the table
 *
 * WARNING:
 * Use the actual keys that your package contains.
 */

/*
list of existing fields in packages table:

is_tp								    	Theft/Fire Protection Reduced liability
is_pai							    	PAI Passenger coverage in the event of an accident:
is_cdw								    CDW (Collision Damage Waiver) Reduced liability:
is_scdw							      Wheels, underside and glass insurance (WUG) :
is_assistance					    Advanced Roadside assistance:
is_unlimited_kilometers	  Unlimited Kilometers:
is_free_cancellation			Free Cancellation:
is_credit_card_required	  No Credit card in driver's name required:
*/

$featureMap = [
  [
    'field' => 'is_tp',
    'label' => 'Damage & theft excess',
    'full'  => 'Theft/Fire Protection Reduced liability',
  ],
  [
    'field' => 'is_credit_card_required',
    'label' => 'No credit card required',
    'full'  => "No Credit card in driver's name required",
  ],
  [
    'field' => 'is_cdw',
    'label' => 'Bodywork repairs',
    'full'  => 'CDW (Collision Damage Waiver) Reduced liability',
  ],
  [
    'field' => 'is_scdw',
    'label' => 'Wheels, glass & underside',
    'full'  => 'Wheels, underside and glass insurance (WUG)',
  ],
  [
    'field' => 'is_assistance',
    'label' => 'Roadside / towing',
    'full'  => 'Advanced Roadside assistance',
  ],
  [
    'field' => 'is_unlimited_kilometers',
    'label' => 'Unlimited km',
    'full'  => 'Unlimited Kilometers',
  ],
  [
    'field' => 'is_free_cancellation',
    'label' => 'Free cancellation',
    'full'  => 'Free Cancellation',
  ],
  [
    'field' => 'is_pai',
    'label' => 'Passenger accident cover',
    'full'  => 'PAI Passenger coverage in the event of an accident',
  ],
];



/**
 * 5. Create comparison table rows dynamically
 */
$comparisonRows = [];
foreach ($featureMap as $feat) {
  $f = $feat['field'];
  $comparisonRows[] = [
    'label'         => $feat['label'],
    'full'          => $feat['full'] ?? $feat['label'],
    'premium_field' => $premiumPkg[$f] ?? null,
    'basic_field'   => $basicPkg[$f]   ?? null,
  ];
}

?>

<div class="container p-0" id="results">
  <div class="row">

    <!-- Left column (summary) -->
    <div class="col-lg-4 col-md-12 col-xl-3">
      <div class="item_filter_group-all">

        <div class="border-0 card-noshadow de-box justify-content-around mt-3 row sticky-md-top" style="top:20px;z-index:10;">
          <!-- Pick-up -->
          <div class="col-lg-12 col-md-6 mb-3">
            <div class="text-muted"><strong><?php echo __('pick_up'); ?></strong></div>
            <span class="fw-medium pickup_info">
              <?php echo $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location']; ?>
            </span>
            <div class="d-flex gap-4 text-muted" style="padding-left:35px;">
              <span><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo $_POST['pickup']; ?>,</span>
              <span><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo $_POST['pickup_time']; ?></span>
            </div>
          </div>

          <!-- Drop-off -->
          <div class="col-lg-12 col-md-6 mb-3">
            <div class="text-muted"><strong><?php echo __('drop_off'); ?></strong></div>
            <span class="fw-medium dropoff_info">
              <?php echo $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location']; ?>
            </span>
            <div class="d-flex gap-4 text-muted" style="padding-left:35px;">
              <span><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo $_POST['return']; ?>,</span>
              <span><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo $_POST['return_time']; ?></span>
            </div>
          </div>

          <!-- Car thumbnail -->
          <div class="col-10 col-lg-12 col-md-6 col-sm-8 mb-3">
            <?php
              $imgTag = '';
              if (!empty($tpl['images'][0]['medium'])) {
                $file = UPLOAD_PATH.'cars/medium/'.$tpl['images'][0]['medium'];
                if (file_exists($file)) {
                  $src = INSTALL_URL.UPLOAD_PATH.'cars/medium/'.$tpl['images'][0]['medium'];
                  $imgTag = '<img src="'.$src.'" alt="" class="rounded" style="width:100%">';
                }
              }
              echo $imgTag;
            ?>
            <div style="line-height:140%">
              <div class="fw-bold">
                <?php
                  echo $tpl['car']['i18n'][$tpl['select_language']['id']]['make'].' '.
                       $tpl['car']['i18n'][$tpl['select_language']['id']]['model'];
                ?>
              </div>
              <div class="text-muted">
                <?php echo __('group'); ?> <?php echo $tpl['type']['i18n'][$tpl['select_language']['id']]['type']; ?>
              </div>
            </div>
          </div>

          <!-- Prices summary -->
          <div class="border-top pt-3 mt-3">
            <div class="d-flex justify-content-between">
              <span><?php echo __('rental_duration'); ?></span>
              <span><?php echo $days.' '.($days>1?__('days'):__('day')); ?></span>
            </div>

            <div class="mt-3">

              <div class="d-flex justify-content-between">
                <strong><?php echo __('price'); ?></strong>
                <span id="car_price"><?php echo $tpl['prices']['formated_car_price']; ?></span>
              </div>

              <div class="d-flex justify-content-between border-top">
                <strong><?php echo __('extra_price'); ?></strong>
                <span id="extra_price"><?php echo $tpl['prices']['formated_extra_price']; ?></span>
              </div>

              <div class="d-flex justify-content-between border-top">
                <strong><?php echo __('package_price'); ?></strong>
                <span id="package_price"><?php echo $tpl['prices']['formated_package_price']; ?></span>
              </div>

              <div class="d-flex justify-content-between border-top">
                <strong class="text-danger"><?php echo __('total_price'); ?></strong>
                <span id="total"><?php echo $tpl['prices']['formated_total']; ?></span>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Right column (insurance + extras) -->
    <div class="col-lg-8 col-md-12 col-xl-9 mb-5 mt-3">

      <!-- INSURANCE / COVERAGE -->
      <section class="extras-section py-0">
        <div class="containerr">
          <section class="premium-insurance-box bg-white card p-0">
            <div class="containerr">
              <div class="rounded-2 shadow-sm overflow-hidden">

                <!-- Section header -->
                <div class="coverage p-4 rounded-2 complete-booking">
                  <div class="coverage d-flex align-items-center gap-2">
                    <div class="text-brand d-flex align-items-center gap-2">
                      <h3 class="mb-0">
                        <?php echo __('insurance_package'); ?>
                      </h3>
                    </div>
                  </div>
                </div>

                <!-- Body -->
                <div class="p-4">
                  <div class="insurance-toggle-wrapper">

                    <!-- === Insurance Options === -->
                    <div class="insurance-plan-options d-flex flex-wrap gap-3">

                      <!-- PREMIUM / FULL (προεπιλογή) -->
                      <?php if ($premiumPkg) { ?>
                      <label
                        class="insurance-option default active position-relative"
                        id="premiumCard"
                        data-package-id="<?php echo (int)$premiumPkg['id']; ?>"
                        style="border:1px solid #198754;background-color:rgba(25,135,84,0.08);border-radius:6px;padding:16px;flex:1;min-width:260px;cursor:pointer;"
                      >
                        <!-- <span class="position-absolute"
                              style="top:-12px;left:50%;transform:translateX(-50%);
                                     background:#000;color:#fff;font-size:.75rem;line-height:1;
                                     border-radius:4px;padding:6px 8px;white-space:nowrap;
                                     box-shadow:0 4px 12px rgba(0,0,0,.3);">
                          Included in your booking
                        </span> -->

                        <input type="radio" name="insurancePlan" value="premium" checked style="display:none;">

                        <h4 class="m-0 p-0 text-success" style="color:#198754 !important;">
                          <?php
                            echo htmlspecialchars(
                              $premiumPkg['i18n'][$tpl['select_language']['id']]['title']
                              ?? $premiumPkg['title']
                              ?? 'Full Protection'
                            );
                          ?>
                        </h4>
                        <p class="lh-1 m-0 p-0 text-wrap">
                          No deposit, no risk,
                          <strong>you're fully covered</strong>
                        </p>
                      </label>
                      <?php } ?>

                      <!-- BASIC -->
                      <?php if ($basicPkg) { ?>
                      <label
                        class="insurance-option"
                        id="basicCard"
                        style="border:1px solid #ccc;background-color:#fff;border-radius:6px;padding:16px;flex:1;min-width:260px;cursor:pointer;"
                      >
                        <input type="radio" name="insurancePlan" value="basic" style="display:none;">
                        <h4 class="m-0 p-0 text-warning">
                          <?php
                            echo htmlspecialchars(
                              $basicPkg['i18n'][$tpl['select_language']['id']]['title']
                              ?? $basicPkg['title']
                              ?? 'Basic Insurance'
                            );
                          ?>
                        </h4>
                        <p class="lh-1 m-0 p-0 text-wrap">
                          <strong>Standard protection</strong> with excess &amp; deposit
                        </p>
                      </label>
                      <?php } ?>

                    </div><!-- /insurance-plan-options -->


                    <!-- === Comparison table === -->
                    <div class="table-responsive mt-4">
                      <table class="table align-middle position-relative" id="comparisonTable">
                        <thead class="table-light">
                          <tr>
                            <th style="background-color:transparent;"></th>

                            <!-- PREMIUM col header -->
                            <th id="thPremium"
                                class="fw-bold text-center"
                                style="background-color:rgba(25,135,84,0.08);">
                              <?php
                                echo "With " .
                                  htmlspecialchars(
                                    $premiumPkg['i18n'][$tpl['select_language']['id']]['title']
                                    ?? $premiumPkg['title']
                                    ?? 'Full Protection'
                                  );
                              ?>
                            </th>

                            <!-- BASIC col header -->
                            <th id="thBasic"
                                class="fw-bold text-center"
                                style="background-color:#fff3cd;">
                              <?php
                                echo "With " .
                                  htmlspecialchars(
                                    $basicPkg['i18n'][$tpl['select_language']['id']]['title']
                                    ?? $basicPkg['title']
                                    ?? 'Basic Insurance'
                                  );
                              ?>
                            </th>
                          </tr>
                        </thead>

                        <tbody class="fs-6 position-relative">
                          <?php foreach ($comparisonRows as $row): ?>
                            <tr>
                              <td>
                                <strong title="<?php echo htmlspecialchars($row['full'] ?? $row['label']); ?>">
                                  <?php echo $row['label']; ?>
                                </strong>
                              </td>
                              <!-- PREMIUM value -->
                              <td class="text-center comparison-col premium-col"
                                  style="background-color:rgba(25,135,84,0.08);">
                                <?php echo pkgIcon($row['premium_field']); ?>
                              </td>

                              <!-- BASIC value -->
                              <?php
                                $bVal = $row['basic_field'];
                                $isYes = is_string($bVal)
                                  ? strtoupper(trim($bVal)) === 'YES'
                                  : !!$bVal;
                              ?>
                              <td class="text-center comparison-col basic-col"
                                  style="background-color:#fff3cd;">
                                <span class="<?php echo $isYes ? 'text-success' : 'text-muted'; ?>">
                                  <?php echo pkgIcon($bVal); ?>
                                </span>
                              </td>
                            </tr>
                          <?php endforeach; ?>

                          <!-- Total row -->
                          <tr>
                            <td><strong>Total</strong></td>

                            <!-- Premium: show price per day -->
                            <td class="text-center text-success premium-col"
                                style="background-color:rgba(25,135,84,0.08);">
                              <strong>
                                <?php
                                  echo premiumPerDayText(
                                    $premiumPkg,
                                    $tpl['option_arr_values']['currency']
                                  );
                                ?>
                              </strong>
                            </td>

                            <!-- Basic: Included -->
                            <td class="text-center basic-col"
                                style="background-color:#fff3cd;">
                              <strong>Included</strong>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div><!-- /table-responsive -->


                    <!-- === Messages below the table === -->
                    <div id="basicMessage"
                         class="insurance-message warning relative"
                         style="display:none;
                                border:1px solid #ffc107;
                                background:#fff3cd;
                                border-radius:6px;
                                padding:16px;
                                margin-top:16px;">
                      <h4 class="m-0 p-0 text-warning" style="color:#856404 !important;">
                        Reminder:
                        <?php
                          echo htmlspecialchars(
                            $basicPkg['i18n'][$tpl['select_language']['id']]['title']
                            ?? $basicPkg['title']
                            ?? 'Basic Insurance'
                          );
                        ?>
                        is included
                      </h4>
                      <p class="m-0 p-0" style="color:#444;">
                        <?php
                          echo waiverText(
                            $basicPkg,
                            $tpl['option_arr_values']['currency'],
                            "but you're still liable in case of damage or theft."
                          );
                        ?>
                      </p>
                    </div>

                    <div id="premiumMessage"
                         class="insurance-message success relative"
                         style="border:1px solid #198754;
                                background:rgba(25,135,84,0.08);
                                border-radius:6px;
                                padding:16px;
                                margin-top:16px;">
                      <h4 class="m-0 text-success" style="color:#198754 !important;">
                        You’re fully covered
                      </h4>
                      <p class="m-0 p-0" style="color:#198754;">
                        No deposit, no excess and no stress. Most of our customers choose this option.
                      </p>
                    </div>

                  </div> <!-- /insurance-toggle-wrapper -->
                </div> <!-- /p-4 -->
              </div>
            </div>
          </section>
        </div>
      </section>

      <!-- EXTRAS + FORM -->
      <form action="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL.$tpl['select_language']['short_lang'].'/' : INSTALL_URL; ?>booking.html"
            method="post"
            id="gz-rental-booking-form-id"
            class="mt-3">

        <div class="mt-3 rounded-2 shadow-sm overflow-hidden bg-white card p-0">
          <div class="complete-booking p-4 rounded-2 coverage">
            <div class="complete-booking d-flex align-items-center gap-2">
              <div class="text-brand">
                <h3 class="mb-0"><?php echo __('choose_extras'); ?></h3>
              </div>
            </div>
          </div>

          <div class="row g-3 text-brand p-4">
            <?php foreach ($tpl['extras'] as $ex):
              $id    = (int)$ex['id'];
              $price = (float)$ex['extra_price'];
              $hasQty = ($ex['extra_type']==='percount' || $ex['extra_type']==='perdaycount');
              $isPerDay = ($ex['extra_type']==='perday' || $ex['extra_type']==='perdaycount');
              $max = $hasQty ? 3 : 1;
              $daysForCalc = $isPerDay ? (int)$tpl['days'] : 1;
              $title = $ex['i18n'][$tpl['select_language']['id']]['extra'];
              $desc  = ($ex['extra_calculate']==='price'
                        ? Util::currenctFormat($tpl['option_arr_values']['currency'], $ex['extra_price']).($isPerDay?'/'.__('day'):'').($hasQty?' / '.__('unit'):'')
                        : $ex['extra_price'].'%');
              $imgOk = is_file(INSTALL_PATH . UPLOAD_PATH . 'extra/thumb/' . $ex['image']);
            ?>
              <div class="col-md-12">
                <div class="extra-box h-100"
                     data-id="<?php echo $id; ?>"
                     data-name="<?php echo render_safe_html($title); ?>"
                     data-desc="<?php echo render_safe_html($desc); ?>"
                     data-price="<?php echo $price; ?>"
                     data-days="<?php echo $daysForCalc; ?>"
                     <?php if($hasQty): ?> data-max="<?php echo $max; ?>"<?php endif; ?>
                     <?php if(!$hasQty): ?> data-quantity="fixed"<?php endif; ?>
                     style="border:1px solid #ddd;border-radius:6px;padding:16px;">

                  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center h-100">
                    <div class="extra-info">
                      <div class="d-flex align-items-center gap-3">
                        <?php if($imgOk){ ?>
                          <img src="<?php echo INSTALL_URL.UPLOAD_PATH.'extra/thumb/'.$ex['image']; ?>" alt="" width="40" height="40">
                        <?php } ?>
                        <div>
                          <h6 class="mb-0 fw-bold text-uppercase text-wrap"><?php echo render_safe_html($title); ?></h6>
                          <p class="mb-0"><?php echo render_safe_html($desc); ?></p>
                        </div>
                      </div>
                    </div>

                    <div class="align-items-sm-center d-flex extra-controls flex-column flex-sm-row gap-3 mt-3 mt-md-0">
                      <div class="align-items-center border border-3 d-flex justify-content-around px-2 quantity-control rounded <?php echo $hasQty?'':'d-none'; ?>">
                        <button type="button" class="btn btn-sm btn-link p-0 px-2 decrease-btn">−</button>
                        <span class="px-2 quantity">0</span>
                        <button type="button" class="btn btn-sm btn-link p-0 px-2 increase-btn">+</button>
                      </div>
                      <div class="extra-total text-nowrap">Total: <strong>€0.00</strong></div>
                      <button type="button" class="btn btn-outline-success btn-sm toggle-btn">SELECT</button>
                    </div>
                  </div>

                    <!-- hidden inputs for submission -->
                  <input id="extra-id-<?php echo $id; ?>" type="checkbox"
                         name="extra_id[<?php echo $id; ?>]"
                         value="<?php echo $id; ?>"
                         style="display:none;">

                  <?php if($hasQty){ ?>
                  <select name="extra_value[<?php echo $id; ?>]" class="d-none" data-qty-for="<?php echo $id; ?>">
                    <?php for($i=0;$i<=$max;$i++): ?>
                      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                  </select>
                  <?php } ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div><!-- /row -->
        </div><!-- /card -->

        <div class="col-4 col-12 col-md-4 offset-md-8">
          <button id="btn-extra-frm-id" value="Continue" type="submit"
                  class="btn btn-fullwidth btn-effect p-3 ripple-surface mt-3 mb-4">
            Continue
          </button>
        </div>

        <!-- hidden inputs -->
        <input type="hidden" name="create_booking" value="1" />
        <input type="hidden" name="region_id" value="<?php echo $_POST['region_id']; ?>" />
        <input type="hidden" name="car_id" value="<?php echo $_POST['car_id']; ?>" />
        <input type="hidden" name="package_id" id="package_id" value="<?php echo $selectedPackageId; ?>" />
        <input type="hidden" name="pickup_location" value="<?php echo $_POST['pickup_location']; ?>"/>
        <input type="hidden" name="return_to_pickup_location" value="<?php echo $_POST['return_to_pickup_location']; ?>"/>
        <input type="hidden" name="return_location" value="<?php echo $_POST['return_location']; ?>"/>
        <input type="hidden" name="pickup" value="<?php echo $_POST['pickup']; ?>"/>
        <input type="hidden" name="pickup_time" value="<?php echo $_POST['pickup_time']; ?>"/>
        <input type="hidden" name="return" value="<?php echo $_POST['return']; ?>"/>
        <input type="hidden" name="return_time" value="<?php echo $_POST['return_time']; ?>"/>
        <input type="hidden" name="promo_code" value="<?php echo $_POST['promo_code']; ?>"/>
        <input type="hidden" name="age" value="<?php echo $_POST['age']; ?>"/>
        <input type="hidden" name="pickup_id" value="<?php echo (!empty($_POST['pickup_id'])) ? $_POST['pickup_id'] : '' ?>" id="pickup_id"/>
        <input type="hidden" name="return_id" value="<?php echo (!empty($_POST['return_id'])) ? $_POST['return_id'] : '' ?>" id="return_id"/>
        <input type="hidden" name="time" value="<?php echo time(); ?>"/>
      </form>
    </div><!-- /col-lg-9 -->
  </div><!-- /row -->
</div><!-- /container -->


<!-- ============ JS ============ -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
      // ---- Insurance / Package Selection ----
      const radios         = document.querySelectorAll('input[name="insurancePlan"]');
      const basicCard      = document.getElementById('basicCard');
      const premiumCard    = document.getElementById('premiumCard');
      const basicMessage   = document.getElementById('basicMessage');
      const premiumMessage = document.getElementById('premiumMessage');
      const packageIdInp   = document.getElementById('package_id');

      // Recolor column in the comparison table
      function highlightColumn(which){
        // Clear inline background styles
        document.querySelectorAll("#comparisonTable thead th, #comparisonTable tbody td").forEach(td => {
          td.style.backgroundColor = "";
          td.style.borderColor = "";
        });

        // premium = 2η στήλη, basic = 3η στήλη
        const colIndex = (which === 'premium') ? 2 : 3;

        // Highlight the selected column with inline fallback
        document.querySelectorAll(
          "#comparisonTable thead tr th:nth-child("+colIndex+"), " +
          "#comparisonTable tbody tr td:nth-child("+colIndex+")"
        ).forEach(td => {
          if (which === 'premium') {
            td.style.backgroundColor = "rgba(25,135,84,0.08)"; // green
            td.style.borderColor = "#198754";
          } else {
            td.style.backgroundColor = "#fff3cd";             // yellowish
            td.style.borderColor = "#ffc107";
          }
        });
      }

      // AJAX recalculation when insurance or extras change
      function recalcViaAjax(){
        try{
          if (typeof gz$ === 'undefined') return;
          var $frm = gz$('#gz-rental-booking-form-id');
          if(!$frm.length) return;
          gz$.ajax({
            type: "POST",
            dataType: 'json',
            data: $frm.serialize(),
            url: (gz$("#server-id").text() || "") + "index.php?controller=GzFront&action=calculatePrice&local=",
            success: function (json) {
              if (gz$("#car_price").length) gz$("#car_price").html(json.formated_car_price);
              if (gz$("#extra_price").length) gz$("#extra_price").html(json.formated_extra_price);
              if (gz$("#package_price").length) gz$("#package_price").html(json.formated_package_price);
              if (gz$("#total").length) gz$("#total").html(json.formated_total);
              if (gz$("#total-price-heading").length) gz$("#total-price-heading").html(json.formated_total);
            }
          });
        }catch(e){}
      }

      // Switch UI between basic/full
      function updateInsuranceUI(value) {
        // clear previous state
        if (basicCard) {
          basicCard.classList.remove("active","show-label");
          basicCard.style.backgroundColor = "#fff";
          basicCard.style.borderColor = "#ccc";
        }
        if (premiumCard) {
          premiumCard.classList.remove("active","show-label");
          premiumCard.style.backgroundColor = "#fff";
          premiumCard.style.borderColor = "#ccc";
        }
        if (basicMessage)   basicMessage.style.display   = "none";
        if (premiumMessage) premiumMessage.style.display = "none";

        if (value === "basic") {
          // Basic selected → package_id = "" (so premium is not charged)
          if (packageIdInp) {
            packageIdInp.value = "";
          }
          if (basicCard) {
            basicCard.classList.add("active","show-label");
            basicCard.style.backgroundColor = "#fff3cd";   // κιτρινωπό
            basicCard.style.borderColor = "#ffc107";
          }
          if (basicMessage) {
            basicMessage.style.display = "block";
          }
        } else {
          // Premium (full) selected
          if (packageIdInp) {
            packageIdInp.value = (premiumCard?.dataset.packageId || "");
          }
          if (premiumCard) {
            premiumCard.classList.add("active","show-label");
            premiumCard.style.backgroundColor = "rgba(25,135,84,0.08)"; // green
            premiumCard.style.borderColor = "#198754";
          }
          if (premiumMessage) {
            premiumMessage.style.display = "block";
          }
        }

        highlightColumn(value);
        recalcViaAjax();
      }

      // Bind radio change
      radios.forEach(r => {
        r.addEventListener('change', () => updateInsuranceUI(r.value));
      });

      // Init default (premium)
      const checked = document.querySelector('input[name="insurancePlan"]:checked');
      if (checked) {
        updateInsuranceUI(checked.value);
      } else {
        updateInsuranceUI('premium');
      }

      // ---- Extras Logic ----
      document.querySelectorAll(".extra-box").forEach(box => {
        const isFixed  = box.dataset.quantity === 'fixed';
        const id       = box.dataset.id;
        const qtySpan  = box.querySelector(".quantity");
        const totalLbl = box.querySelector(".extra-total strong");
        const btnPlus  = box.querySelector(".increase-btn");
        const btnMinus = box.querySelector(".decrease-btn");
        const btnTgl   = box.querySelector(".toggle-btn");
        const price    = parseFloat(box.dataset.price || "0");
        const days     = parseInt(box.dataset.days || "1", 10);
        const max      = parseInt(box.dataset.max || "1", 10);

        const hidChk   = document.getElementById("extra-id-"+id);
        const selQty   = document.querySelector('select[name="extra_value['+id+']"]');

        function displayQty(){ return parseInt(qtySpan?.innerText || "0", 10); }
        function setDisplayQty(v){ if(qtySpan) qtySpan.innerText = String(v); }

        function ensureCheckedState(shouldBeChecked){
          if (!hidChk) return;
          const now = !!hidChk.checked;
          if (now !== shouldBeChecked) {
            // click() to trigger legacy code events
            hidChk.click();
          }
        }

        function setQtyValue(q){
          if (selQty) {
            selQty.value = String(q);
            selQty.dispatchEvent(new Event('change', {bubbles:true}));
          }
        }

        function updateTotalLabel(q){
          const total = (q * price * days).toFixed(2);
          if (totalLbl) totalLbl.textContent = "€" + total;
          if (btnTgl) btnTgl.textContent = q > 0 ? "SELECTED" : "SELECT";
          box.classList.toggle("selected", q > 0);
        }

        // +
        btnPlus?.addEventListener("click", () => {
          if (isFixed) return;
          let v = displayQty();
          if (v < max) {
            v++;
            setDisplayQty(v);
            ensureCheckedState(v > 0);
            setQtyValue(v);
            updateTotalLabel(v);
          }
        });

        // -
        btnMinus?.addEventListener("click", () => {
          if (isFixed) return;
          let v = displayQty();
          if (v > 0) {
            v--;
            setDisplayQty(v);
            ensureCheckedState(v > 0);
            setQtyValue(v);
            updateTotalLabel(v);
          }
        });

        // SELECT / SELECTED
        btnTgl?.addEventListener("click", () => {
          if (isFixed) {
            const willSelect = !box.classList.contains("selected");
            ensureCheckedState(willSelect);
            updateTotalLabel(willSelect ? 1 : 0);
          } else {
            let v = displayQty();
            if (v > 0) {
              // deselect
              setDisplayQty(0);
              setQtyValue(0);
              ensureCheckedState(false);
              updateTotalLabel(0);
            } else {
              // select με qty=1
              setDisplayQty(1);
              ensureCheckedState(true);
              setQtyValue(1);
              updateTotalLabel(1);
            }
          }
        });

        // init
        updateTotalLabel(0);
      });
    });
</script>
