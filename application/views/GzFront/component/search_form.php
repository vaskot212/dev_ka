<?php
$isLocationPage = !empty($tpl['search_context']['is_location_page']);

$sel_pick_loc = 0;
$sel_ret_loc  = 0;

$active_region_id = !empty($_SESSION['front_remember']['region_id'])
  ? (int)$_SESSION['front_remember']['region_id']
  : 0;

// ✅ Modal search on car list: allow ALL regions (no region lock)
$isModalAllRegions = !empty($GZ_MODAL_SEARCH_ALL_REGIONS);
if ($isModalAllRegions) {
  $active_region_id = 0;
}

if ($isLocationPage) {
  if (!empty($tpl['search_context']['region_id'])) {
    $active_region_id = (int)$tpl['search_context']['region_id'];
  }
  if (!empty($tpl['search_context']['location_id'])) {
    $sel_pick_loc = (int)$tpl['search_context']['location_id'];
    $sel_ret_loc  = (int)$tpl['search_context']['location_id'];
  }
}

// ✅ Age default: 25–74
$def_age = !empty($_SESSION['front_remember']['age'])
  ? (int)$_SESSION['front_remember']['age']
  : 25;

// ================================
// DATE/TIME HELPERS (fix time mismatch issues)
// ================================

// pickup/return dates (fallbacks)
if (!isset($def_pickup) || empty($def_pickup)) {
  $def_pickup = !empty($_SESSION['front_remember']['pickup'])
    ? $_SESSION['front_remember']['pickup']
    : date('d/m/Y');
}

if (!isset($def_return) || empty($def_return)) {
  $def_return = !empty($_SESSION['front_remember']['return'])
    ? $_SESSION['front_remember']['return']
    : date('d/m/Y', strtotime('+1 day'));
}

// time range 00:00 - 23:30 (step 30min)
if (!isset($start) || !is_numeric($start)) $start = strtotime('12:00 AM');
if (!isset($end)   || !is_numeric($end))   $end   = strtotime('11:30 PM');

// default times
$def_ptime = !empty($_SESSION['front_remember']['pickup_time'])
  ? $_SESSION['front_remember']['pickup_time']
  : '10:00';

$def_rtime = !empty($_SESSION['front_remember']['return_time'])
  ? $_SESSION['front_remember']['return_time']
  : '10:00';

// normalize to H:i (IMPORTANT: leading zero)
$def_ptime = date('H:i', strtotime($def_ptime));
$def_rtime = date('H:i', strtotime($def_rtime));

if (!function_exists('gz_time_opt')) {
  function gz_time_opt($ts) {
    return date('H:i', $ts);
  }
}
?>

<div id="gz-search-card"
     class="w-full bg-white rounded-[32px] shadow-[0_32px_64px_-15px_rgba(0,0,0,0.2)] p-6 border border-white/20">

  <form id="gz-offer-request-form"
        method="post"
        novalidate
        action="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL; ?>select-car.html">

    <input type="hidden" name="region_id" id="region_id" value="<?php echo ($isLocationPage && $active_region_id) ? (int)$active_region_id : ''; ?>">
    <input type="hidden" name="return_to_pickup_location" id="return_to_pickup_location" value="1">

    <div id="step-1" class="flex flex-col lg:flex-row items-end gap-4 w-full">

      <div id="location-container" class="w-full lg:w-[40%] transition-all duration-300">
        <div class="grid grid-cols-1 gap-4" id="location-grid">

          <div id="pickup-wrapper" class="space-y-2">
            <label class="block text-sm font-bold text-[#142A41]"><?php echo __('pickup_location'); ?></label>

            <div class="relative" id="pickup-type-search">
              <span id="pickup_icon_slot" class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/map-pin.svg" class="w-5 h-5" alt="">
              </span>

              <input
  type="text"
  id="pickup_location_search"
  name="pickup_location_search"
  autocomplete="off"
  class="w-full bg-[#F8FAFC] border border-gray-100 rounded-xl pl-11 pr-4 py-3 text-sm font-bold text-[#142A41] focus:ring-2 focus:ring-[#007AFF]/20 outline-none transition-all"
  placeholder="<?php echo __('type_location'); ?>"
>

<p id="pickup_error_msg"
   class="hidden pointer-events-none select-none absolute left-0 -bottom-6 text-xs font-semibold text-red-600 whitespace-nowrap flex items-center gap-1">
  <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.721-1.36 3.486 0l6.518 11.59c.75 1.334-.214 2.99-1.742 2.99H3.48c-1.528 0-2.492-1.656-1.742-2.99l6.518-11.59zM10 7a.75.75 0 00-.75.75v3.5a.75.75 0 001.5 0v-3.5A.75.75 0 0010 7zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
  </svg>
  <span></span>
</p>



<div id="pickup_suggestions" class="absolute z-[99999] w-full max-h-[260px] overflow-auto bg-white rounded-xl shadow-lg mt-1 hidden"></div>


              <?php
              $__locList = (!empty($GZ_MODAL_SEARCH_ALL_REGIONS) && !empty($tpl['location_all']))
                ? $tpl['location_all']
                : ($tpl['location'] ?? []);
              ?>

              <select id="pickup_location" name="pickup_location" class="hidden">
                <option value=""></option>
                <?php foreach ($__locList as $loc): ?>
                  <option
                    value="<?php echo (int)$loc['id']; ?>"
                    data-region="<?php echo (int)$loc['region_id']; ?>"
                    data-type="<?php echo htmlspecialchars($loc['location_type'] ?? '', ENT_QUOTES); ?>"
                    data-code="<?php echo htmlspecialchars($loc['code'] ?? '', ENT_QUOTES); ?>"
                    <?php echo ((int)$sel_pick_loc === (int)$loc['id']) ? 'selected' : ''; ?>
                  >
                    <?php echo htmlspecialchars($loc['name'], ENT_QUOTES); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div id="dropoff-location-wrapper" class="hidden space-y-2">
            <label class="block text-sm font-bold text-[#142A41]">
              <?php echo __('return_location'); ?>
            </label>

            <div id="dropoff-type-search" class="relative z-[999999]">
              <span class="absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/map-pin.svg" class="w-5 h-5" alt="">
              </span>

              <button
                type="button"
                id="return_location_trigger"
                class="w-full bg-[#F8FAFC] border border-gray-100 rounded-xl pl-11 pr-4 py-3 text-sm font-bold text-[#142A41] text-left flex items-center justify-between focus:ring-2 focus:ring-[#007AFF]/20 outline-none transition-all cursor-pointer"
              >
                <span
                  id="return_location_label"
                  data-default="<?php echo __('select_return_location'); ?>"
                  class="truncate text-slate-500 font-semibold"
                >
                  <?php echo __("select_return_location"); ?>
                </span>

                <svg class="shrink-0 ml-3" width="18" height="18" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                  <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd"></path>
                </svg>
              </button>

              <div id="return_suggestions" class="absolute left-0 right-0 top-full mt-2 hidden z-[999999]"></div>
            </div>

            <div id="gz-js-return-location-pu"></div>

            <!-- stable space for return error -->
            <div class="min-h-[18px]">
  <p id="return_error_msg"
     class="hidden inline-flex items-center rounded-lg bg-red-50 px-2 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-red-200 leading-[18px]">
  </p>
</div>

          </div>

        </div>
      </div>

      <div class="w-full lg:w-[20%] space-y-2">
        <label class="block text-sm font-bold text-[#142A41] truncate"><?php echo __('pickup'); ?></label>
        <div class="flex items-center bg-[#F8FAFC] border border-gray-100 rounded-xl px-2 py-3 gap-1">
          <div class="flex items-center gap-1.5 flex-1 min-w-0">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-4 h-4 flex-shrink-0 opacity-80">
            <input id="pickup-date" name="pickup" readonly value="<?php echo htmlspecialchars($def_pickup); ?>"
                   class="bg-transparent w-full outline-none text-sm font-bold text-[#142A41] cursor-pointer">
          </div>
          <div class="w-px h-6 bg-gray-200 flex-shrink-0"></div>

          <div class="flex items-center gap-1 w-full lg:w-[110px] flex-1 lg:flex-none relative">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-4 h-4 flex-shrink-0 opacity-80">
            <select id="pickup-time" name="pickup_time" class="bg-transparent w-full outline-none text-sm font-bold text-[#142A41] appearance-none cursor-pointer pr-5">
              <?php for ($i=$start; $i<=$end; $i+=1800): ?>
                <?php $t = gz_time_opt($i); ?>
                <option value="<?php echo $t; ?>" <?php echo ($t === $def_ptime) ? "selected" : ""; ?>>
                  <?php echo $t; ?>
                </option>
              <?php endfor; ?>
            </select>
            <svg class="w-3.5 h-3.5 text-blue-500 absolute right-0 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
          </div>
        </div>
      </div>

      <div class="w-full lg:w-[20%] space-y-2">
        <label class="block text-sm font-bold text-[#142A41] truncate"><?php echo __('return'); ?></label>
        <div class="flex items-center bg-[#F8FAFC] border border-gray-100 rounded-xl px-2 py-3 gap-1">
          <div class="flex items-center gap-1.5 flex-1 min-w-0">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-4 h-4 flex-shrink-0 opacity-80">
            <input id="dropoff-date" name="return" readonly value="<?php echo htmlspecialchars($def_return); ?>"
                   class="bg-transparent w-full outline-none text-sm font-bold text-[#142A41] cursor-pointer">
          </div>
          <div class="w-px h-6 bg-gray-200 flex-shrink-0"></div>

          <div class="flex items-center gap-1 w-full lg:w-[110px] flex-1 lg:flex-none relative">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-4 h-4 flex-shrink-0 opacity-80">
            <select id="return-time" name="return_time" class="bg-transparent w-full outline-none text-sm font-bold text-[#142A41] appearance-none cursor-pointer pr-5">
              <?php for ($i=$start; $i<=$end; $i+=1800): ?>
                <?php $t = gz_time_opt($i); ?>
                <option value="<?php echo $t; ?>" <?php echo ($t === $def_rtime) ? "selected" : ""; ?>>
                  <?php echo $t; ?>
                </option>
              <?php endfor; ?>
            </select>
            <svg class="w-3.5 h-3.5 text-blue-500 absolute right-0 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
          </div>
        </div>
      </div>

      <div class="w-full lg:w-[20%]">
        <button
          type="submit"
          class="w-full bg-gradient-to-r from-[#007AFF] to-[#4CD964] text-white font-bold rounded-xl shadow-lg h-[52px] hover:scale-[1.02] transition-all text-sm uppercase tracking-wide cursor-pointer"
        >
          <?php echo __('search_for_rent_a_car'); ?>
        </button>
      </div>
    </div>

    <div class="flex flex-wrap justify-between items-center gap-4 border-t border-gray-50 pt-3 mt-6">
      <div class="flex items-center gap-4">
        <div class="flex bg-[#F1F5F9] p-1 rounded-xl shadow-inner" id="different-location-toggle">
          <button type="button" id="btn-diff-yes"
                  class="px-4 py-1.5 rounded-lg text-sm font-bold bg-[#148A96] text-white shadow-sm transition-all cursor-pointer">
            <?php echo __('yes'); ?>
          </button>
          <button type="button" id="btn-diff-no"
                  class="px-4 py-1.5 rounded-lg text-sm font-bold text-[#142A41] hover:bg-gray-200 transition-all cursor-pointer">
            <?php echo __('no'); ?>
          </button>
        </div>
        <span class="text-[#142A41] text-sm font-bold"><?php echo __('return_to_pickup_location'); ?></span>
      </div>

      <!-- AGE SELECT -->
      <div class="flex items-center gap-2">
        <span class="text-[#142A41] text-sm font-bold">Age</span>

        <select
          name="age"
          id="age"
          class="h-10 rounded-xl border border-gray-300 bg-white px-3 text-sm font-semibold text-[#142A41] focus:outline-none cursor-pointer"
        >
          <option value="21" <?php echo ((int)$def_age === 21 ? 'selected' : ''); ?>>21–24</option>
          <option value="25" <?php echo ((int)$def_age === 25 ? 'selected' : ''); ?>>25–74</option>
          <option value="75" <?php echo ((int)$def_age === 75 ? 'selected' : ''); ?>>75–85</option>
        </select>
      </div>
    </div>

    <input type="hidden" name="pickup_id" id="pickup_id" value="<?php echo $isLocationPage ? (int)$sel_pick_loc : ''; ?>">
    <input type="hidden" name="return_id" id="return_id" value="<?php echo $isLocationPage ? (int)$sel_ret_loc : ''; ?>">
    <input type="hidden" name="subimt_search" value="1">
  </form>
</div>

<script>
/**
 * Same return toggle + custom validation for pickup/return.
 * root = document (main form) OR modal element (modal form)
 */
window.gzInitSameReturnToggle = function (root) {
  root = root || document;

  // prevent double binding per root
  if (root.dataset && root.dataset.gzReturnBound === '1') return;
  if (root.dataset) root.dataset.gzReturnBound = '1';

  const btnYes = root.querySelector('#btn-diff-yes');
  const btnNo  = root.querySelector('#btn-diff-no');

  const dropoffWrapper = root.querySelector('#dropoff-location-wrapper');
  const returnSocket   = root.querySelector('#gz-js-return-location-pu');

  const pickupIdInput  = root.querySelector('#pickup_id');
  const returnIdInput  = root.querySelector('#return_id');
  const sameHidden     = root.querySelector('#return_to_pickup_location');

  // Visible UI fields (for styling + focus)
  const pickupText     = root.querySelector('#pickup_location_search');
  const returnTrigger  = root.querySelector('#return_location_trigger');

  // Error placeholders
  const pickupErr      = root.querySelector('#pickup_error_msg');
  const returnErr      = root.querySelector('#return_error_msg');

  // Form
  const form = root.querySelector('#gz-offer-request-form');

  if (!btnYes || !btnNo || !dropoffWrapper || !returnSocket || !sameHidden) return;

  // ---- messages (NO __('required') because it prints "not set!") ----
  const MSG_PICKUP = "<?php echo addslashes(__('msg_sel_loc')); ?>";
  const MSG_RETURN = "<?php echo addslashes(__('msg_sel_rloc')); ?>";

  function openReturnDropdown() {
    if (returnTrigger) returnTrigger.click();
  }

  function clearReturnState() {
    returnSocket.innerHTML = '';
    window.__GZ_RETURN_ROWS__ = [];
    if (returnIdInput) returnIdInput.value = '';
  }

  // --------- UI error helpers ----------
  function showPickupError(msg) {
  if (pickupErr) {
    const s = pickupErr.querySelector('span');
if (s) s.textContent = msg || MSG_PICKUP;
else pickupErr.textContent = msg || MSG_PICKUP;

    // ✅ force visible (σε περίπτωση που κάτι ξαναβάζει hidden)
    pickupErr.classList.remove('hidden');
    pickupErr.style.display = 'block';
    pickupErr.style.visibility = 'visible';
    pickupErr.style.opacity = '1';
  }
  if (pickupText) {
    pickupText.classList.add('border-red-400', 'bg-red-50/30');
pickupText.classList.remove('ring-2', 'ring-red-200');

  }
}


  function clearPickupError() {
  if (pickupErr) {
    pickupErr.textContent = '';
    pickupErr.classList.add('hidden');
    pickupErr.style.display = '';
    pickupErr.style.visibility = '';
    pickupErr.style.opacity = '';
  }
  if (pickupText) {
    pickupText.classList.remove('border-red-400', 'ring-2', 'ring-red-200');
  }
}


  function showReturnError(msg) {
    if (returnErr) {
      returnErr.textContent = msg || MSG_RETURN;
      returnErr.classList.remove('hidden');
    }
    if (returnTrigger) {
      returnTrigger.classList.add('border-red-400', 'ring-2', 'ring-red-200');
    }
  }

  function clearReturnError() {
    if (returnErr) {
      returnErr.textContent = '';
      returnErr.classList.add('hidden');
    }
    if (returnTrigger) {
      returnTrigger.classList.remove('border-red-400', 'ring-2', 'ring-red-200');
    }
  }

  // Clear errors when ids change (source of truth)
  if (pickupIdInput) {
    pickupIdInput.addEventListener('change', function () {
      if ((pickupIdInput.value || '').trim()) clearPickupError();
    });
  }
  if (returnIdInput) {
    returnIdInput.addEventListener('change', function () {
      if ((returnIdInput.value || '').trim()) clearReturnError();
    });
  }

  // Also clear when user types/clicks (optional)
if (pickupText) {
  pickupText.addEventListener('input', clearPickupError);
  // ❌ ΜΗΝ καθαρίζεις στο focus, γιατί στο submit κάνουμε focus() και το σβήνει αμέσως.
}
if (returnTrigger) {
  returnTrigger.addEventListener('click', clearReturnError);
}


  // --------- toggle handlers ----------
  // YES → same return
  btnYes.addEventListener('click', function () {
    btnYes.classList.add('bg-[#148A96]', 'text-white');
    btnNo.classList.remove('bg-[#148A96]', 'text-white');

    dropoffWrapper.classList.add('hidden');
    sameHidden.value = '1';

    // return_id = pickup_id
    if (pickupIdInput && returnIdInput) {
      returnIdInput.value = pickupIdInput.value || '';
      returnIdInput.dispatchEvent(new Event('change', { bubbles: true }));
    }

    clearReturnState();
    clearReturnError();
  });

  // NO → different return
  btnNo.addEventListener('click', function () {
    btnNo.classList.add('bg-[#148A96]', 'text-white');
    btnYes.classList.remove('bg-[#148A96]', 'text-white');

    dropoffWrapper.classList.remove('hidden');
    sameHidden.value = '0';

    const pickupId = pickupIdInput ? (pickupIdInput.value || '') : '';
    if (!pickupId) {
      clearReturnState();
      return;
    }

    const local = (document.getElementById('server-id')?.getAttribute('data-local') || '').trim();

    fetch('<?php echo INSTALL_URL; ?>load.php?controller=GzFront&action=getReturnLocationsJson', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'pickup_location=' + encodeURIComponent(pickupId) + (local ? ('&local=' + encodeURIComponent(local)) : '')
    })
    .then(function (r) {
      if (!r.ok) throw new Error('HTTP ' + r.status);
      return r.json();
    })
    .then(function (rows) {
      if (!Array.isArray(rows)) rows = [];

      window.__GZ_RETURN_ROWS__ = rows.map(function (x) {
        return {
          id: String(x.id || '').trim(),
          name: String(x.name || '').trim(),
          region_name: String(x.region_name || '').trim(),
          location_type: String(x.location_type || '').trim(),
          region_id: (x.region_id !== undefined && x.region_id !== null) ? String(x.region_id) : ''
        };
      }).filter(function (x) {
        return x.id && x.id !== '0' && x.name;
      });

      returnSocket.innerHTML = '';

      if (typeof window.gzInitReturnDropdownClickOnly === 'function') {
        window.gzInitReturnDropdownClickOnly();
        openReturnDropdown();
      }
    })
    .catch(function () {
      window.__GZ_RETURN_ROWS__ = [];
      returnSocket.innerHTML = '';
    });
  });

  // --------- custom validation on submit ----------
  if (form) {
    form.addEventListener('submit', function (e) {
	  clearPickupError();
      

      // Source of truth: pickup_id (NOT the visible text)
      const pickupId = pickupIdInput ? String(pickupIdInput.value || '').trim() : '';
	const pickupTxt = pickupText ? String(pickupText.value || '').trim() : '';

if (!pickupId || !pickupTxt) {
  e.preventDefault();
  e.stopPropagation();
  showPickupError(MSG_PICKUP);
  if (pickupText) pickupText.focus();
  return false;
}


      const same = (sameHidden ? String(sameHidden.value || '').trim() : '1');
      if (same === '0') {
        const retId = returnIdInput ? String(returnIdInput.value || '').trim() : '';
        if (!retId) {
          e.preventDefault();
          e.stopPropagation();
          showReturnError(MSG_RETURN);
          if (returnTrigger) returnTrigger.focus();
          return false;
        }
      }

      return true;
    });
  }
};

// bind on page load (main form)
document.addEventListener('DOMContentLoaded', function () {
  window.gzInitSameReturnToggle(document);
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const pickupText = document.getElementById('pickup_location_search');
  const pickupId   = document.getElementById('pickup_id');

  if (!pickupText || !pickupId) return;

  pickupText.addEventListener('input', function () {
    // Αν ο χρήστης πληκτρολογεί, ακύρωσε προηγούμενη επιλογή
    if (pickupId.value) {
      pickupId.value = '';
      pickupId.dispatchEvent(new Event('change', { bubbles: true }));
    }
  });
});
</script>

