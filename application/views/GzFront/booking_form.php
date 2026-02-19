<!-- booking form php views -->

<?php
$transmission = __('trans_array');
$pickup = Util::dateToTimestamp($tpl['option_arr_values']['date_format'], $_POST['pickup']);
$return = Util::dateToTimestamp($tpl['option_arr_values']['date_format'], $_POST['return']);
$month_arr = __('month_arr');
?>
<div id="results" class="container p-md-0">
    <div class="row">
         <!-- <div class="d-none d-xxl-block">
            <div class="panel-heading clearfix">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="container-fluid">
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                <li class="nav-item">
                                    <a href="javascript:void(0);" rel="1" class="nav-link passed"><?php echo __('step_1'); ?></a>
                                </li>
                                <li class="nav-item">
                                    <a href="javascript:void(0);" rel="2" class="nav-link passed"><?php echo __('step_2'); ?></a>
                                </li>
                                <li class="nav-item">
                                    <a href="javascript:void(0);" rel="3" class="nav-link passed" data-type_id="0" data-car_id="0" style="cursor: default;"><?php echo __('step_3'); ?></a>
                                </li>
                                <li class="nav-item">
                                    <a href="javascript:void(0);" rel="4" class="nav-link active" style="cursor: default;"><?php echo __('step_4'); ?></a>
                                </li>
                                <li class="nav-item">
                                    <a href="javascript:void(0);" rel="5" class="nav-link disabled" style="cursor: default;"><?php echo __('step_5'); ?></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div> -->

<!-- Left column: Summary (styled like Insurance & Extras sidebar) -->
<div class="col-md-3">
  <div class="item_filter_group-all">
    <div class="de-box card-noshadow border-0 sticky-md-top mt-3" style="top:20px;z-index:10;">

      <!-- Pickup -->
      <div class="mb-3">
        <div class="text-muted"><strong><?php echo __('pick_up'); ?></strong></div>
        <span class="fw-medium pickup_info">
          <?php echo $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location']; ?>
        </span>
        <div class="d-flex gap-4 text-muted" style="padding-left:35px;">
          <span><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo $_POST['pickup']; ?>,</span>
          <span><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo $_POST['pickup_time']; ?></span>
      </div>
      </div>

      <!-- Dropoff -->
      <div class="mb-3">
        <div class="text-muted"><strong><?php echo __('drop_off'); ?></strong></div>
        <span class="fw-medium dropoff_info">
          <?php echo $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location']; ?>
        </span>
        <div class="d-flex gap-4 text-muted" style="padding-left:35px;">
          <span><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo $_POST['return']; ?>,</span>
          <span><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo $_POST['return_time']; ?></span>
        </div>
      </div>

      <!-- Car Thumbnail + Info -->
      <div class="mb-3">
        <?php
          $imgTag = '';
          if (!empty($tpl['images'][0]['medium'])) {
            $file = UPLOAD_PATH.'cars/medium/'.$tpl['images'][0]['medium'];
            if (file_exists($file)) {
              $src = INSTALL_URL.UPLOAD_PATH.'cars/medium/'.$tpl['images'][0]['medium'];
              $imgTag = '<img src="'.$src.'" alt="" class="me-1 rounded" style="width:100%;">';
            }
          }
          echo $imgTag;
        ?>
        <div style="line-height:140%">
          <div class="fw-bold">
            <?php echo $tpl['car']['i18n'][$tpl['select_language']['id']]['make'].' '.$tpl['car']['i18n'][$tpl['select_language']['id']]['model']; ?>
          </div>
          <div class="text-muted">
            <?php echo __('group'); ?> <?php echo $tpl['type']['i18n'][$tpl['select_language']['id']]['type']; ?>
          </div>
        </div>
      </div>

      <!-- Duration -->
      <div class="border-top pt-3 mt-3">
        <div class="d-flex justify-content-between">
          <span><?php echo __('rental_duration'); ?></span>
          <span>
            <?php
              $days = (int)$tpl['days'];
              echo $days.' '.($days>1?__('days'):__('day'));
            ?>
          </span>
        </div>

        <!-- booking_form.php,Price rows (same IDs as old template + extra lines preserved) -->
<?php
// Helper: true αν η τιμή είναι 0 (δουλεύει και με raw και με formatted)
if (!function_exists('gz_is_zero_price')) {
  function gz_is_zero_price($raw = null, $formatted = null) {
    if ($raw !== null && $raw !== '') {
      return abs((float)$raw) < 0.00001;
    }
    // strip currency, spaces, NBSP, κ.λπ., και μετέτρεψε σε float
    $s = preg_replace('/[^\d\.,\-]/u', '', (string)$formatted);
    if ($s === '') return true;
    $s = str_replace([' ', "\u{00A0}"], '', $s); // space & nbsp
    $s = str_replace('.', '', $s);               // χιλιάδες
    $s = str_replace(',', '.', $s);              // δεκαδικό κόμμα -> τελεία
    return abs((float)$s) < 0.00001;
  }
}

// Flags για τις γραμμές που θες να κρύβονται όταν είναι 0
$showExtra    = !gz_is_zero_price($tpl['prices']['extra_price']    ?? null, $tpl['prices']['formated_extra_price']    ?? null);
$showDiscount = !gz_is_zero_price($tpl['prices']['discount']       ?? null, $tpl['prices']['formated_discount']       ?? null);
$showPackage  = !gz_is_zero_price($tpl['prices']['package_price']  ?? null, $tpl['prices']['formated_package_price']  ?? null);
$showTax      = !gz_is_zero_price($tpl['prices']['tax']            ?? null, $tpl['prices']['formated_tax']            ?? null);
$showDeposit  = !gz_is_zero_price($tpl['prices']['deposit']        ?? null, $tpl['prices']['formated_deposit']        ?? null);
?>

<div class="mt-3">

  <div class="d-flex justify-content-between">
    <strong><?php echo __('price'); ?></strong>
    <span id="car_price"><?php echo $tpl['prices']['formated_car_price']; ?></span>
  </div>

  <?php if ($showExtra) { ?>
    <div class="d-flex justify-content-between border-top">
      <strong><?php echo __('extra_price'); ?></strong>
      <span id="extra_price"><?php echo $tpl['prices']['formated_extra_price']; ?></span>
    </div>
  <?php } ?>

  <?php if ($showDiscount) { ?>
    <div class="d-flex justify-content-between border-top">
      <strong><?php echo __('discount'); ?></strong>
      <span id="discount"><?php echo $tpl['prices']['formated_discount']; ?></span>
    </div>
  <?php } ?>

  <?php if ($showPackage) { ?>
    <div class="d-flex justify-content-between border-top">
      <strong><?php echo __('package_price'); ?></strong>
      <span id="package_price"><?php echo $tpl['prices']['formated_package_price']; ?></span>
    </div>
  <?php } ?>

  <?php if ($_POST['age'] <= $tpl['option_arr_values']['age_for_tax'] && !empty($tpl['option_arr_values']['age_tax'])) {
    $client_age_tax = __('client_age_tax'); ?>
    <div class="d-flex justify-content-between border-top">
      <span><?php echo str_replace('{X}', $tpl['option_arr_values']['age_for_tax'], $client_age_tax); ?>:</span>
      <span><?php echo $tpl['prices']['formated_age_tax']; ?></span>
    </div>
  <?php } ?>

  <?php if ($showTax) { ?>
    <div class="d-flex justify-content-between border-top">
      <strong><?php echo __('tax'); ?></strong>
      <span id="tax"><?php echo $tpl['prices']['formated_tax']; ?></span>
    </div>
  <?php } ?>

  <?php if ($showDeposit) { ?>
    <div class="d-flex justify-content-between border-top">
      <strong><?php echo __('deposit_price'); ?></strong>
      <span id="deposit"><?php echo $tpl['prices']['formated_deposit']; ?></span>
    </div>
  <?php } ?>

  <div class="d-flex justify-content-between border-top pt-2">
    <strong class="text-danger"><?php echo __('total_price'); ?></strong>
    <span id="total" class="text-danger"><?php echo $tpl['prices']['formated_total']; ?></span>
  </div>
</div>



      </div>

      <!-- Promo (kept alive for JS; styled minimally to match) -->
      <div class="mt-3">
        <div class="row g-2 align-items-center">
          <div class="col-8">
            <input
              placeholder="<?php echo __('promo_code'); ?>"
              name="promo_code_sidebar"
              class="form-control input-sm"
              type="text"
              id="promo-code-val-id"
              value=""
            />
          </div>
          <div class="col-4 text-end">
            <button id="apply-promo-code-id" class="btn btn-outline-secondary btn-sm text-capitalize">
              <?php echo __('apply'); ?>
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>


        <div class="ccol-xs-12 col-sm-12 col-md-12 col-lg-9 p-0 m-0">
            <?php
            require_once 'component/extra_form.php';
            ?>
        </div>
    </div>
</div>