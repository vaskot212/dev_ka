<?php
// helpers
function extra_max_qty($v){ return ($v['extra_type']==='percount' || $v['extra_type']==='perdaycount') ? 3 : 1; }
function extra_is_per_day($v){ return ($v['extra_type']==='perday' || $v['extra_type']==='perdaycount'); }
function extra_has_qty($v){ return ($v['extra_type']==='percount' || $v['extra_type']==='perdaycount'); }

function extra_price_label($v, $currency){
  if($v['extra_calculate']==='price'){
    $per = extra_is_per_day($v) ? '/'.__('day') : '';
    $unit = extra_has_qty($v) ? ' / '.__('unit') : '';
    return Util::currenctFormat($currency, $v['extra_price'])." {$per}{$unit}";
  }
  return $v['extra_price'].'%';
}

// safe HTML for extras
function render_safe_html($s){
  $decoded = html_entity_decode((string)$s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
  return strip_tags($decoded, '<b><strong><i><em><u><br><span>');
}

$days     = (int)($tpl['days'] ?? 1);
$currency = $tpl['option_arr_values']['currency'] ?? 'EUR';
?>

<!-- ✅ TAILWIND OPTIONAL EXTRAS (Controller-driven) -->
<section class="bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
  <div class="p-6 sm:p-8 border-b border-gray-50">
    <h2 class="text-xl sm:text-2xl font-bold text-[#142A41]"><?php echo __('choose_extras'); ?></h2>
    <p class="text-gray-400 text-sm mt-1"><?php echo __('Enhance your rental experience'); ?></p>
  </div>

  <div class="divide-y divide-gray-50">

    <?php foreach (($tpl['extras'] ?? []) as $ex):
      $id      = (int)$ex['id'];
      $hasQty  = extra_has_qty($ex);
      $max     = extra_max_qty($ex);
      $title   = $ex['i18n'][$tpl['select_language']['id']]['extra'] ?? '';
      $priceUi = extra_price_label($ex, $currency);

      $imgOk = !empty($ex['image']) && is_file(INSTALL_PATH . UPLOAD_PATH . 'extra/thumb/' . $ex['image']);
      $img   = $imgOk ? (INSTALL_URL.UPLOAD_PATH.'extra/thumb/'.$ex['image']) : '';
    ?>

    <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-gray-50/50 transition-colors gap-4 extra-row"
         data-extra-id="<?php echo $id; ?>"
         data-has-qty="<?php echo $hasQty ? '1' : '0'; ?>"
         data-max="<?php echo $max; ?>"
         data-days="<?php echo extra_is_per_day($ex) ? $days : 1; ?>"
         data-price="<?php echo (float)$ex['extra_price']; ?>">

      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-[#F8FAFC] flex items-center justify-center shrink-0 overflow-hidden">
          <?php if($imgOk): ?>
            <img src="<?php echo $img; ?>" class="w-7 h-7 object-contain" alt="">
          <?php else: ?>
            <div class="w-7 h-7 rounded-md bg-gray-200"></div>
          <?php endif; ?>
        </div>

        <div>
          <h3 class="font-bold text-[#142A41] text-sm sm:text-base">
            <?php echo render_safe_html($title); ?>
          </h3>
          <p class="text-xs text-gray-400">
            <?php echo render_safe_html($priceUi); ?>
          </p>
        </div>
      </div>

      <div class="flex items-center justify-between sm:justify-end gap-4 sm:gap-6 pt-2 sm:pt-0 w-full sm:w-auto">

        <?php if($hasQty): ?>
          <!-- qty controller -->
          <div class="flex items-center bg-[#F8FAFC] border border-gray-100 rounded-full px-2 py-1 gap-4">
            <button type="button"
                    class="w-8 h-8 flex items-center justify-center text-[#142A41] opacity-60 hover:opacity-100 transition-opacity extra-minus">
              −
            </button>

            <span class="text-sm font-bold text-[#142A41] extra-qty">0</span>

            <button type="button"
                    class="w-8 h-8 flex items-center justify-center text-[#142A41] opacity-60 hover:opacity-100 transition-opacity extra-plus">
              +
            </button>
          </div>
        <?php endif; ?>

        <!-- toggle -->
        <label class="relative inline-flex items-center cursor-pointer select-none">
          <!-- ✅ IMPORTANT: αυτό είναι το REAL backend input -->
          <input
            id="extra-id-<?php echo $id; ?>"
            type="checkbox"
            name="extra_id[<?php echo $id; ?>]"
            value="<?php echo $id; ?>"
            class="sr-only peer extra-check"
          >
          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer
                      peer-checked:after:translate-x-full peer-checked:bg-[#007AFF]
                      after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                      after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all">
          </div>
        </label>

        <?php if($hasQty): ?>
          <!-- ✅ backend qty value -->
          <select name="extra_value[<?php echo $id; ?>]" class="hidden extra-value">
            <?php for($i=0;$i<=$max;$i++): ?>
              <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
            <?php endfor; ?>
          </select>
        <?php endif; ?>

      </div>
    </div>

    <?php endforeach; ?>

  </div>
</section>

<script>
/**
 * ✅ Minimal extras logic (NO orchestrator)
 * - qty extras: +/- αλλάζει qty + checkbox + extra_value[]
 * - fixed extras: toggle checkbox ON/OFF (qty implicit = 1 στο backend ΔΕΝ χρειάζεται)
 *
 * ΣΗΜΑΝΤΙΚΟ:
 * - Δεν κάνουμε ajax, δεν πειράζουμε totals εδώ.
 * - ΜΟΝΟ κρατάμε σωστά τα inputs.
 */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.extra-row').forEach(function(row){
    const hasQty = row.dataset.hasQty === '1';

    const chk  = row.querySelector('.extra-check');
    const qtyEl = row.querySelector('.extra-qty');
    const sel  = row.querySelector('.extra-value');
    const btnPlus  = row.querySelector('.extra-plus');
    const btnMinus = row.querySelector('.extra-minus');

    function setQty(v){
      v = Math.max(0, v);
      if (qtyEl) qtyEl.textContent = String(v);
      if (sel) sel.value = String(v);

      // auto-check όταν qty>0
      if (chk) chk.checked = (v > 0);
    }

    // init
    if (hasQty) setQty(0);

    // qty +/-
    if (btnPlus) {
      btnPlus.addEventListener('click', function(){
        const max = parseInt(row.dataset.max || '1', 10);
        const cur = parseInt(qtyEl ? qtyEl.textContent : '0', 10) || 0;
        if (cur < max) setQty(cur + 1);
      });
    }

    if (btnMinus) {
      btnMinus.addEventListener('click', function(){
        const cur = parseInt(qtyEl ? qtyEl.textContent : '0', 10) || 0;
        if (cur > 0) setQty(cur - 1);
      });
    }

    // fixed toggle: αν το ξε-τσεκάρει ο χρήστης, OK.
    // qty extras: αν κάνει manual toggle OFF, μηδενίζουμε qty
    if (chk && hasQty) {
      chk.addEventListener('change', function(){
        if (!chk.checked) setQty(0);
        else {
          const cur = parseInt(qtyEl ? qtyEl.textContent : '0', 10) || 0;
          if (cur === 0) setQty(1);
        }
      });
    }
  });
});
</script>
