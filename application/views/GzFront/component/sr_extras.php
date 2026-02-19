<?php
/**
 * SafeRento – Extras selection
 * Shows ONLY extras by car (no coverage / no packages)
 */

$extras = $tpl['extras'] ?? array();
$langId = (int)($tpl['select_language']['id'] ?? 3);
?>

<div class="card mt-3">
  <div class="card-body">

    <h3 class="h5 mb-3"><?php echo __('choose_extras'); ?></h3>

    <?php if (empty($extras)) { ?>

      <div class="text-muted">
        <?php echo __('no_extras_available') ?: 'No extras available for this car.'; ?>
      </div>

    <?php } else { ?>

      <?php foreach ($extras as $ex) {

        // -------- Extra ID --------
        $extraId = $ex['id'] ?? ($ex['extra_id'] ?? 0);

        // -------- Title --------
        if (!empty($ex['i18n'][$langId]['name'])) {
          $title = $ex['i18n'][$langId]['name'];
        } elseif (!empty($ex['i18n'][$langId]['title'])) {
          $title = $ex['i18n'][$langId]['title'];
        } elseif (!empty($ex['name'])) {
          $title = $ex['name'];
        } else {
          $title = __('extra') ?: 'Extra';
        }

        // -------- Description --------
        $description = '';
        if (!empty($ex['i18n'][$langId]['description'])) {
          $description = $ex['i18n'][$langId]['description'];
        } elseif (!empty($ex['description'])) {
          $description = $ex['description'];
        }

        // -------- Price --------
        $priceRaw = null;
        if (isset($ex['price'])) {
          $priceRaw = (float)$ex['price'];
        } elseif (isset($ex['unit_price'])) {
          $priceRaw = (float)$ex['unit_price'];
        } elseif (isset($ex['per_day'])) {
          $priceRaw = (float)$ex['per_day'];
        }

        $priceLabel = '';
        if (!empty($ex['formated_price'])) {
          $priceLabel = $ex['formated_price'];
        } elseif ($priceRaw !== null) {
          $priceLabel = number_format($priceRaw, 2) . ' ' . ($tpl['option_arr_values']['currency'] ?? '');
        }

        // -------- Unit / Pricing type --------
        $unitLabel = '';
        if (!empty($ex['price_type'])) {
          $unitLabel = $ex['price_type']; // π.χ. per day / per booking
        } elseif (!empty($ex['unit'])) {
          $unitLabel = $ex['unit'];
        }

      ?>

      <div class="d-flex justify-content-between align-items-start border rounded p-3 mb-2">

        <div class="pe-3">
          <div class="fw-bold"><?php echo htmlspecialchars($title); ?></div>

          <?php if ($description !== '') { ?>
            <div class="text-muted small"><?php echo htmlspecialchars($description); ?></div>
          <?php } ?>

          <?php if ($priceLabel !== '') { ?>
            <div class="small mt-1">
              <strong><?php echo htmlspecialchars($priceLabel); ?></strong>
              <?php if ($unitLabel !== '') { ?>
                <span class="text-muted"><?php echo htmlspecialchars($unitLabel); ?></span>
              <?php } ?>
            </div>
          <?php } ?>
        </div>

        <div class="text-end" style="min-width:110px;">
          <label class="form-label small mb-1">Qty</label>


          <input
            type="number"
            min="0"
            value="0"
            class="form-control form-control-sm sr-extra-qty"
            name="sr_extras_qty[<?php echo (int)$extraId; ?>]"
            data-extra-id="<?php echo (int)$extraId; ?>"
          >

          <input type="hidden" name="sr_extras_id[]" value="<?php echo (int)$extraId; ?>">
        </div>

      </div>

      <?php } ?>

    <?php } ?>

  </div>
</div>

