<?php
$transmission = __('trans_array');
$pickup = Util::dateToTimestamp($tpl['option_arr_values']['date_format'], $_POST['pickup']);
$return = Util::dateToTimestamp($tpl['option_arr_values']['date_format'], $_POST['return']);
$month_arr = __('month_arr');
?>

<section id="results" class="about-section-gradient pt-8 pb-10 md:pt-12 md:pb-16 text-white relative">
    <div class="max-w-[1280px] mx-auto px-4 md:px-6">
        <div class="mb-6 md:mb-8">
            <a href="index.html" class="inline-flex items-center gap-2 text-sm text-white/80 hover:text-white transition-all group">
                <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/arrow-left-white.svg" class="w-3 h-3 group-hover:-translate-x-1 transition-transform">
                Back to Cars
            </a>
        </div>

        <h1 class="text-2xl md:text-[32px] font-bold mb-8 md:mb-10 tracking-tight">Complete Your Booking</h1>

        <div class="flex items-center justify-between md:justify-start gap-2 md:gap-12 relative">

            <div class="flex items-center gap-2 md:gap-4 shrink-0">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#00E5FF] flex items-center justify-center text-[#142A41] font-bold shrink-0 shadow-[0_0_15px_rgba(0,229,255,0.4)]">
                    1
                </div>
                <span class="text-xs md:text-base font-bold text-white">Select Car</span>
                <div class="hidden md:block w-12 lg:w-20 h-[1px] bg-white/20 ml-4"></div>
            </div>

            <div class="flex-1 h-[1px] bg-white/20 md:hidden opacity-40"></div>

            <div class="flex items-center gap-2 md:gap-4 shrink-0 opacity-50">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white font-bold shrink-0">
                    2
                </div>
                <span class="text-xs md:text-base font-medium text-white hidden sm:block">Extras <span class="hidden lg:inline">& Details</span></span>
                <div class="hidden md:block w-12 lg:w-20 h-[1px] bg-white/20 ml-4"></div>
            </div>

            <div class="flex-1 h-[1px] bg-white/20 md:hidden opacity-40"></div>

            <div class="flex items-center gap-2 md:gap-4 shrink-0 opacity-50">
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white font-bold shrink-0">
                    3
                </div>
                <span class="text-xs md:text-base font-medium text-white hidden sm:block">Confirmation</span>
            </div>

        </div>
    </div>
</section>

<main class="bg-[#F8FAFC] py-12">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="grid grid-cols-12 lg:gap-8 items-start">

       <!-- left sidebar -->
        <aside class="col-span-12 lg:col-span-3 space-y-6">
            <?php
              $selTrans  = isset($_POST['filter_transmission']) ? (string)$_POST['filter_transmission'] : '';
              $selFuel   = isset($_POST['filter_fuel']) ? (string)$_POST['filter_fuel'] : '';
              $sortBy    = isset($_POST['sort_by']) ? (string)$_POST['sort_by'] : 'asc';
              $filter_arr   = array_reverse(__('filter_arr'));
              $selFilterArr = isset($_POST['filter_arr']) ? (array) $_POST['filter_arr'] : [];
              ?>
              <!-- search summary -->
            <div class="bg-white rounded-[24px] p-6 shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-[18px] font-bold text-[#142A41]">Search Summary</h3>
                    <button onclick="toggleSearchModal()"
  class="cursor-pointer text-[#007CFF] text-[14px] font-semibold flex items-center gap-1.5 hover:underline">
  <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/edit.svg" class="w-5 h-5" alt="">
  Edit
</button>

                </div>

                <div class="flex gap-2 mb-6 relative">
                    <div class="absolute left-5 top-10 bottom-0 w-[1px] bg-gray-100 h-10"></div>
                    <div class="w-10 h-10 rounded-full bg-[#F1FCFE] flex items-center justify-center shrink-0">
                        <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/map-pin.svg" class="w-5 h-5" alt="Pickup">
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-gray-400 font-bold mb-1">Pick-up</p>
                        <p class="text-[15px] font-bold text-[#142A41] mb-1"><?php echo $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location']; ?></p>
                        <div class="flex items-center gap-2 text-gray-500 text-[13px]">
                            <span class="flex items-center gap-1.5"><img src="<?php echo INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-3.5 h-3.5"> <?php echo $_POST['pickup']; ?></span>
                            <span class="flex items-center gap-1.5"><img src="<?php echo INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-3.5 h-3.5"> <?php echo $_POST['pickup_time']; ?></span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-2 mb-8">
                    <div class="w-10 h-10 rounded-full bg-[#F8F9FA] flex items-center justify-center shrink-0">
                        <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/map-pin-gray.svg" class="w-5 h-5" alt="Drop-off">
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-gray-400 font-bold mb-1">Drop-off</p>
                        <p class="text-[15px] font-bold text-[#142A41] mb-1"><?php echo $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location']; ?></p>
                        <div class="flex items-center gap-2 text-gray-500 text-[13px]">
                            <span class="flex items-center gap-1.5"><img src="<?php echo INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-3.5 h-3.5"> <?php echo $_POST['return']; ?></span>
                            <span class="flex items-center gap-1.5"><img src="<?php echo INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-3.5 h-3.5"> <?php echo $_POST['return_time']; ?></span>
                        </div>
                    </div>
                </div>

                    <div class="pt-6 border-t border-gray-100">
                        <p class="text-[16px] text-gray-400">
                            <?php
                        $pickupDateTime = new DateTime($_POST['pickup'] . ' ' . $_POST['pickup_time']);
                        $returnDateTime = new DateTime($_POST['return'] . ' ' . $_POST['return_time']);
                        $interval = $pickupDateTime->diff($returnDateTime);
                        // total days
                        $days = $interval->days;
                        // Charge a partial day as full
                        if ($interval->h > 0 || $interval->i > 0) {
                            $days++;
                        }
                        ?>
                            Duration:
                            <span class="font-bold text-[#142A41] ml-1">
                                <?php echo $days; ?> days
                            </span>
                        </p>
                    </div>
            </div>
            <!-- //search summary -->
            <div id="filter-modal" class="fixed inset-0 z-50 translate-y-full transition-transform duration-300 ease-in-out bg-white lg:relative lg:inset-auto lg:z-0 lg:translate-y-0 lg:bg-transparent lg:block overflow-y-auto lg:overflow-visible">

                <form name="filter-search-frm" id="filter-search-frm-id" method="post">

                    <input type="hidden" name="region_id" value="<?php echo $_POST['region_id'] ?? ''; ?>"/>
                    <input type="hidden" name="pickup_location" value="<?php echo $_POST['pickup_location'] ?? ''; ?>"/>
                    <input type="hidden" name="return_to_pickup_location" value="<?php echo $_POST['return_to_pickup_location'] ?? ''; ?>"/>
                    <input type="hidden" name="return_location" value="<?php echo $_POST['return_location'] ?? ''; ?>"/>
                    <input type="hidden" name="pickup" value="<?php echo $_POST['pickup'] ?? ''; ?>"/>
                    <input type="hidden" name="pickup_time" value="<?php echo $_POST['pickup_time'] ?? ''; ?>"/>
                    <input type="hidden" name="return" value="<?php echo $_POST['return'] ?? ''; ?>"/>
                    <input type="hidden" name="return_time" value="<?php echo $_POST['return_time'] ?? ''; ?>"/>
                    <input type="hidden" name="promo_code" value="<?php echo $_POST['promo_code'] ?? ''; ?>"/>
                    <input type="hidden" name="pickup_id" value="<?php echo $_POST['pickup_id'] ?? ''; ?>"/>
                    <input type="hidden" name="return_id" value="<?php echo $_POST['return_id'] ?? ''; ?>"/>
                    <input type="hidden" name="age" value="<?php echo $_POST['age'] ?? ''; ?>"/>

                    <div class="lg:hidden flex justify-between items-center p-6 bg-white border-b sticky top-0 z-10">
                        <h3 class="font-bold text-[#142A41]"><?php echo __('filter_by'); ?></h3>
                        <button type="button" onclick="toggleFilters()" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 text-gray-600">
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"></path></svg>
                        </button>
                    </div>

                    <div class="p-6 lg:p-0">
                        <div class="bg-white lg:rounded-[24px] lg:p-6 lg:shadow-sm lg:border lg:border-gray-100">
                            <h3 class="hidden lg:block font-bold text-[#142A41] mb-6"><?php echo __('filter_by'); ?></h3>

                            <div class="mb-8">
                                <h4 class="text-sm font-bold text-[#142A41] mb-4"><?php echo __('filter_by'); ?></h4>
                                <div class="space-y-3">
                                    <?php foreach ($filter_arr as $k => $v): ?>
                                        <?php $checked = in_array((string)$k, array_map('strval', $selFilterArr), true); ?>
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="filter_arr[]" id="filter_arr_<?php echo $k; ?>"
                                                value="<?php echo (string)$k; ?>" <?php echo $checked ? 'checked' : ''; ?>
                                                class="checkbox-filter w-5 h-5 border-2 border-gray-200 rounded text-[#0F8B99] focus:ring-[#0F8B99]">
                                            <span class="text-sm text-gray-600 group-hover:text-[#142A41]"><?php echo $v; ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mb-8 border-t border-gray-100 pt-6">
                                <h4 class="text-sm font-bold text-[#142A41] mb-4"><?php echo __('transmission'); ?></h4>
                                <div class="space-y-3">
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" name="filter_transmission" id="trans_all" value=""
                                            <?php echo ($selTrans==='')?'checked':''; ?>
                                            class="checkbox-filter w-5 h-5 border-2 border-gray-200 rounded text-[#0F8B99] focus:ring-[#0F8B99]">
                                        <span class="text-sm text-gray-600 group-hover:text-[#142A41]"><?php echo __('view_all'); ?></span>
                                    </label>
                                    <?php foreach ($transmission as $k => $v): ?>
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="filter_transmission" id="trans_<?php echo htmlspecialchars($k,ENT_QUOTES); ?>"
                                                value="<?php echo htmlspecialchars($k,ENT_QUOTES); ?>"
                                                <?php echo ($selTrans!=='' && (string)$selTrans===(string)$k)?'checked':''; ?>
                                                class="checkbox-filter w-5 h-5 border-2 border-gray-200 rounded text-[#0F8B99] focus:ring-[#0F8B99]">
                                            <span class="text-sm text-gray-600 group-hover:text-[#142A41]"><?php echo $v; ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mb-8 border-t border-gray-100 pt-6">
                                <h4 class="text-sm font-bold text-[#142A41] mb-4"><?php echo __('fuel'); ?></h4>
                                <div class="space-y-3">
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="checkbox" name="filter_fuel" id="fuel_all" value=""
                                            <?php echo ($selFuel==='')?'checked':''; ?>
                                            class="checkbox-filter w-5 h-5 border-2 border-gray-200 rounded text-[#0F8B99] focus:ring-[#0F8B99]">
                                        <span class="text-sm text-gray-600 group-hover:text-[#142A41]"><?php echo __('view_all'); ?></span>
                                    </label>
                                    <?php foreach ($fuel as $k => $v): ?>
                                        <label class="flex items-center gap-3 cursor-pointer group">
                                            <input type="checkbox" name="filter_fuel" id="fuel_<?php echo htmlspecialchars($k,ENT_QUOTES); ?>"
                                                value="<?php echo htmlspecialchars($k,ENT_QUOTES); ?>"
                                                <?php echo ($selFuel!=='' && (string)$selFuel===(string)$k)?'checked':''; ?>
                                                class="checkbox-filter w-5 h-5 border-2 border-gray-200 rounded text-[#0F8B99] focus:ring-[#0F8B99]">
                                            <span class="text-sm text-gray-600 group-hover:text-[#142A41]"><?php echo $v; ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mb-8 border-t border-gray-100 pt-6">
                                <h4 class="text-sm font-bold text-[#142A41] mb-4"><?php echo __('sort_by'); ?></h4>
                                <select name="sort_by" id="sort_id" class="w-full border-gray-200 rounded-xl text-sm focus:ring-[#0F8B99] focus:border-[#0F8B99]">
                                    <option value="desc" <?php echo ($sortBy==='desc') ? 'selected' : ''; ?>><?php echo __('sort_by_1'); ?></option>
                                    <option value="asc" <?php echo ($sortBy==='asc') ? 'selected' : ''; ?>><?php echo __('sort_by_2'); ?></option>
                                </select>
                            </div>

                            <button type="submit" class="w-full bg-gradient-to-r from-[#0F8B99] to-[#4ADE80] text-white font-bold py-3.5 rounded-xl hover:shadow-lg transition-all shadow-md">
                                Apply Filters
                            </button>

                            <button type="reset" onclick="window.location.href=window.location.pathname" class="w-full text-gray-400 text-xs mt-4 hover:text-gray-600 transition-colors uppercase font-bold tracking-widest">
                                Reset Filters
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </aside>
        <!-- // left sidebar -->

      <section class="col-span-12 lg:col-span-9">
        <div class="flex justify-between items-center mb-6">
          <?php
                    $vehiclesCount = 0;

                    if (!empty($tpl['cars'])) {
                        $vehiclesCount = count($tpl['cars']);
                    } elseif (!empty($_SESSION['cars_snapshot'])) {
                        $vehiclesCount = count($_SESSION['cars_snapshot']);
                    }
                    ?>

                    <p class="text-gray-500">
                        Showing
                        <span class="font-bold text-[#142A41]">
                            <?php echo $vehiclesCount; ?> vehicles
                        </span>
                    </p>
          <div class="flex items-center gap-2 text-sm">
            <span class="text-gray-400">Sort by:</span>
            <select class="bg-transparent font-bold text-[#142A41] outline-none">
              <option>Price: Low to High</option>
            </select>
          </div>
        </div>
        <script>
            fetch('ajax_filter.php', {
    method: 'POST',
    body: new FormData(document.getElementById('filter-search-frm-id'))
})
.then(res => res.json())
.then(data => {
    // update cars list
    document.getElementById('cars-list-id').innerHTML = data.html;

    // update vehicles counter
    document.getElementById('vehicles-count').textContent =
        data.count + (data.count === 1 ? ' vehicle' : ' vehicles');
});

        </script>
        <div class="space-y-4" id="cars-list-id" data-count="<?php echo count($tpl['cars']); ?>">

                            <?php
                            // Preserve cars across non-search POST (Firefox F5 / form repost)
                                if (!empty($tpl['cars'])) {
                                  $_SESSION['cars_snapshot'] = $tpl['cars'];
                                }
                                if (empty($tpl['cars']) && !empty($_SESSION['cars_snapshot'])) {
                                  $tpl['cars'] = $_SESSION['cars_snapshot'];
                                }
                            require_once 'component/car_list.php';
                            ?>

        </div>


      </section>
    </div>

  </div>
</main>

<!-- modal search -->

<?php
  $GZ_MODAL_SEARCH_ALL_REGIONS = true;
  $GZ_MODAL_SEARCH = true; // ✅ NEW: για να ξέρει το JS/HTML ότι είναι modal instance
?>

<div id="search-modal" class="fixed inset-0 z-[60] hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-[#142A41]/40 backdrop-blur-md" onclick="toggleSearchModal()"></div>

    <div class="relative bg-white w-full max-w-6xl rounded-[32px] shadow-2xl overflow-visible animate-in fade-in zoom-in duration-300">

        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-white">
            <h3 class="text-xl font-bold text-[#142A41]">Modify Search</h3>
                        <button onclick="toggleSearchModal()" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-50 text-gray-400 hover:bg-gray-100 transition-colors">
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"></path></svg>
            </button>
        </div>

<?php require 'component/search_form.php'; ?>
    </div>
</div>
<!-- // modal search -->

<div class="lg:hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-40 w-[90%]">
    <button onclick="toggleFilters()" class="w-full bg-[#142A41] text-white font-bold py-4 rounded-2xl shadow-2xl flex items-center justify-center gap-3 active:scale-95 transition-transform">
        <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/ux/filters.svg" class="w-5 h-5" alt="Filters">
        Show Filters
    </button>
</div>
<script>
	const GZ_CHANGE_PICKUP_LABEL = <?php echo json_encode(
		__('change_pickup_location'),
  JSON_UNESCAPED_UNICODE
); ?>;
	
function toggleSearchModal() {
  const modal = document.getElementById('search-modal');
  if (!modal) return;

  const isOpening = modal.classList.contains('hidden');
  modal.classList.toggle('hidden');

  // ✅ Lock / unlock scroll (safe restore)
  if (isOpening) {
    modal.dataset.prevBodyOverflow = document.body.style.overflow || '';
    document.body.style.overflow = 'hidden';
  } else {
    document.body.style.overflow = modal.dataset.prevBodyOverflow || '';
  }

  // ✅ Calendar overlay scope
  if (typeof window.gzCalendarSetScope === 'function') {
    window.gzCalendarSetScope(isOpening ? modal : document);
  }

  // ✅ ΜΟΝΟ ΣΤΟ ΑΝΟΙΓΜΑ
  if (isOpening) {

    if (!modal.dataset.sameToggleInit) {
  modal.dataset.sameToggleInit = '1';
  if (typeof window.gzInitSameReturnToggle === 'function') {
    window.gzInitSameReturnToggle(modal);
  }
}


    console.log('modal open', {
      btnNo: !!modal.querySelector('#btn-diff-no'),
      hasFn: (typeof window.gzInitSameReturnToggle === 'function')
    });

    // 2) init pickup autocomplete inside modal (only once)
    if (!modal.dataset.pickupInit) {
      modal.dataset.pickupInit = '1';
      if (typeof window.gzInitPickupTypeSearch === 'function') {
        window.gzInitPickupTypeSearch();
      }
    }

    // 3) Prefill pickup from current search (POST)
    const currentPickupId   = "<?php echo (int)($_POST['pickup_location'] ?? 0); ?>";
    const currentPickupText = <?php
      echo json_encode(
        $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location'] ?? '',
        JSON_UNESCAPED_UNICODE
      );
    ?>;

    const pickupSelect   = modal.querySelector('#pickup_location');
    const pickupInput    = modal.querySelector('#pickup_location_search');
    const pickupIdHidden = modal.querySelector('#pickup_id');

    if (pickupSelect && pickupInput && currentPickupId && currentPickupId !== "0") {
      pickupSelect.value = currentPickupId;
      pickupInput.value  = (currentPickupText || '').trim();
      if (pickupIdHidden) pickupIdHidden.value = currentPickupId;
    }

    // 4) MODAL-ONLY UX: placeholder + clear on click/focus (once)
    if (pickupInput && pickupSelect) {
      pickupInput.setAttribute('placeholder', GZ_CHANGE_PICKUP_LABEL);

      if (pickupInput.dataset.modalClearBound !== '1') {
        pickupInput.dataset.modalClearBound = '1';

        const clearPickupNow = function () {
          pickupInput.value = '';
          pickupSelect.value = '';
          if (pickupIdHidden) pickupIdHidden.value = '';
        };

        pickupInput.addEventListener('mousedown', clearPickupNow);
        pickupInput.addEventListener('focus', clearPickupNow);
      }
    }
  }
}


function toggleFilters() {
  const modal = document.getElementById('filter-modal');
  if (!modal) return;

  modal.classList.toggle('translate-y-full');

  document.body.style.overflow =
    (!modal.classList.contains('translate-y-full')) ? 'hidden' : 'auto';
}
</script>


