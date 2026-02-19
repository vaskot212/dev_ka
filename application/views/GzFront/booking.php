<?php
require 'component/header.php';

error_log('--- booking START ---');
error_log('REQ method=' . ($_SERVER['REQUEST_METHOD'] ?? 'NULL'));
error_log('POST keys=' . (isset($_POST) ? implode(',', array_keys($_POST)) : 'NO_POST'));
error_log('POST car_id=' . ($_POST['car_id'] ?? 'NULL'));
error_log('POST pickup=' . ($_POST['pickup'] ?? 'NULL') . ' pickup_time=' . ($_POST['pickup_time'] ?? 'NULL'));
error_log('POST return=' . ($_POST['return'] ?? 'NULL') . ' return_time=' . ($_POST['return_time'] ?? 'NULL'));
error_log('POST age=' . ($_POST['age'] ?? 'NULL'));

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || empty($_POST['car_id'])) {
  Util::redirect(INSTALL_URL . 'reservation.html');
  exit;
}

$carId = (int)$_POST['car_id'];

/**
 * NOTE:
 * - ΕΔΩ ΔΕΝ ΧΡΗΣΙΜΟΠΟΙΟΥΜΕ booking_tailwind_ui.php ούτε orchestrator.
 * - Το extras UI + inputs θα έρθει από component/extra_form.php (όπως το έχεις τώρα).
 * - Το form είναι ΕΝΑ (source of truth).
 */
?>

<!-- ✅ ONE FORM (extras + customer details + hidden booking state) -->
<form
  id="gz-rental-booking-form-id"
  method="post"
  action="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL.$tpl['select_language']['short_lang'].'/' : INSTALL_URL; ?>booking.html"
  novalidate
>

  <!-- ====== TOP PROGRESS / HEADER (Tailwind) ====== -->
  <section class="about-section-gradient pt-8 pb-10 md:pt-12 md:pb-16 text-white relative">
    <div class="max-w-[1280px] mx-auto px-4 md:px-6">
      <div class="mb-6 md:mb-8">
        <a href="select-car.html"
           class="inline-flex items-center gap-2 text-sm text-white/80 hover:text-white transition-all group">
          <img src="<?= INSTALL_URL ?>application/web/assets/icons/arrow-left-white.svg"
               class="w-3 h-3 group-hover:-translate-x-1 transition-transform" alt="">
          Back to Cars
        </a>
      </div>

      <h1 class="text-2xl md:text-[32px] font-bold mb-8 md:mb-10 tracking-tight">Complete Your Booking</h1>

      <div class="flex items-center justify-between md:justify-start gap-2 md:gap-12 relative">

        <div class="flex items-center gap-2 md:gap-4 shrink-0">
          <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-green-500 border border-white/20 flex items-center justify-center text-white shrink-0 shadow-lg shadow-green-900/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 md:w-5 md:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
            </svg>
          </div>
          <span class="text-xs md:text-base font-medium text-white hidden sm:block">Select Car</span>
          <div class="hidden md:block w-12 lg:w-20 h-[1px] bg-white/20 ml-4"></div>
        </div>

        <div class="flex-1 h-[1px] bg-white/20 md:hidden"></div>

        <div class="flex items-center gap-2 md:gap-4 shrink-0">
          <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-[#00E5FF] flex items-center justify-center text-[#142A41] font-bold shrink-0 shadow-[0_0_15px_rgba(0,229,255,0.4)]">
            2
          </div>
          <span class="text-xs md:text-base font-bold text-white">Extras <span class="hidden xs:inline">& Details</span></span>
          <div class="hidden md:block w-12 lg:w-20 h-[1px] bg-white/20 ml-4"></div>
        </div>

        <div class="flex-1 h-[1px] bg-white/20 md:hidden"></div>

        <div class="flex items-center gap-2 md:gap-4 shrink-0 opacity-50">
          <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white font-bold shrink-0">
            3
          </div>
          <span class="text-xs md:text-base font-medium text-white hidden sm:block">Confirmation</span>
        </div>

      </div>
    </div>
  </section>

  <!-- ====== PAGE GRID ====== -->
  <main class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

      <!-- LEFT MAIN -->
      <div class="col-span-1 lg:col-span-8 space-y-8">

        <!-- ✅ EXTRAS (Controller-driven, real inputs) -->
        <?php require 'component/extra_form.php'; ?>

<!-- CUSTOMER DETAILS -->
<section class="bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
  <div class="p-6 sm:p-8 border-b border-gray-50">
    <h2 class="text-xl sm:text-2xl font-bold text-[#142A41]">Customer Details</h2>
    <p class="text-gray-400 text-sm mt-1">Please provide your information</p>
  </div>

  <div class="p-6 sm:p-8 space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

      <!-- First Name -->
      <div class="space-y-2">
        <label class="text-sm font-bold text-[#142A41] ml-1">First Name *</label>
        <div class="relative group">
          <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/name.svg"
                 class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity" alt="">
          </div>

          <input
            id="sr_first_name"
            type="text"
            name="first_name"
            placeholder="John"
            required
            class="sr-required w-full h-14 pl-12 pr-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all">

          <p id="sr_err_first_name" class="sr-error mt-2 text-xs font-semibold text-red-600 hidden">
            First name is required.
          </p>
        </div>
      </div>

      <!-- Last Name -->
      <div class="space-y-2">
        <label class="text-sm font-bold text-[#142A41] ml-1">Last Name *</label>
        <div class="relative group">
          <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/name.svg"
                 class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity" alt="">
          </div>

          <input
            id="sr_second_name"
            type="text"
            name="second_name"
            placeholder="Doe"
            required
            class="sr-required w-full h-14 pl-12 pr-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all">

          <p id="sr_err_second_name" class="sr-error mt-2 text-xs font-semibold text-red-600 hidden">
            Last name is required.
          </p>
        </div>
      </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

      <!-- Email -->
      <div class="space-y-2">
        <label class="text-sm font-bold text-[#142A41] ml-1">Email Address *</label>
        <div class="relative group">
          <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/email.svg"
                 class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity" alt="">
          </div>

          <input
            id="sr_email"
            type="email"
            name="email"
            placeholder="john@example.com"
            required
            class="sr-required w-full h-14 pl-12 pr-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all">

          <p id="sr_err_email" class="sr-error mt-2 text-xs font-semibold text-red-600 hidden">
            Email address is required.
          </p>
          <p id="sr_err_email_format" class="sr-error mt-2 text-xs font-semibold text-red-600 hidden">
            Please enter a valid email address.
          </p>
        </div>
      </div>

      <!-- Phone -->
      <div class="space-y-2">
        <label class="text-sm font-bold text-[#142A41] ml-1">Phone Number *</label>
        <div class="relative group">
          <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/phone.svg"
                 class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity" alt="">
          </div>

          <input
            id="sr_phone"
            type="tel"
            name="phone"
            placeholder="+30 69xxxxxxxx"
            required
            class="sr-required w-full h-14 pl-12 pr-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all">

          <p id="sr_err_phone" class="sr-error mt-2 text-xs font-semibold text-red-600 hidden">
            Phone number is required.
          </p>
        </div>
      </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

      <!-- Flight Number (optional) -->
      <div class="space-y-2">
        <label class="text-sm font-bold text-[#142A41] ml-1">Flight Number <span class="text-gray-400 font-normal">(Optional)</span></label>
        <div class="relative group">
          <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/flight.svg"
                 class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity" alt="">
          </div>
          <input type="text"
                 name="flight_number"
                 placeholder="e.g., AB1234"
                 class="w-full h-14 pl-12 pr-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all">
        </div>
      </div>

      <div class="hidden md:block"></div>
    </div>

    <div class="space-y-2">
      <label class="text-sm font-bold text-[#142A41] ml-1">Additional Comments <span class="text-gray-400 font-normal">(Optional)</span></label>
      <div class="relative group">
        <div class="absolute left-4 top-5 w-5 h-5 flex items-center justify-center">
          <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/additional-comments.svg"
               class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity" alt="">
        </div>
        <textarea
          name="additional"
          placeholder="Any special requests or notes..."
          rows="4"
          class="w-full pl-12 pr-4 py-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all resize-none"></textarea>
      </div>
    </div>

  </div>
</section>


		<!-- ✅ BOOKING SUMMARY (MOBILE ONLY) -->
<section class="block lg:hidden bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
  <div class="bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">

          <div class="p-6 border-b border-gray-50">
            <h2 class="text-xl font-bold text-[#142A41]">Booking Summary</h2>
          </div>

          <div class="p-6 border-b border-gray-50">
            <div class="flex items-center gap-4">
              <div class="w-32 h-20 flex items-center justify-center">
                <?php
                $imgTag = '';
                if (!empty($tpl['images'][0]['medium'])) {
                  $file = UPLOAD_PATH.'cars/medium/'.$tpl['images'][0]['medium'];
                  if (file_exists($file)) {
                    $src = INSTALL_URL.UPLOAD_PATH.'cars/medium/'.$tpl['images'][0]['medium'];
                    $imgTag = '<img src="'.$src.'" alt="" class="max-w-full max-h-full object-contain">';
                  }
                }
                echo $imgTag;
                ?>
              </div>

              <div>
                <span class="text-[10px] font-bold text-[#00E5FF] uppercase tracking-wider lg:block">
                  <?php echo __('group'); ?> <?php echo $tpl['type']['i18n'][$tpl['select_language']['id']]['type']; ?>
                </span>
                <h3 class="text-lg font-bold text-[#142A41] leading-tight">
                  <?php
                    echo $tpl['car']['i18n'][$tpl['select_language']['id']]['make'].' '.
                         $tpl['car']['i18n'][$tpl['select_language']['id']]['model'];
                  ?>
                </h3>
              </div>
            </div>
          </div>

          <div class="p-6 space-y-6">
            <div class="flex gap-3">
              <div class="w-10 h-10 rounded-full bg-[#F1FCFE] flex items-center justify-center shrink-0">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/map-pin.svg" class="w-5 h-5" alt="">
              </div>
              <div>
                <p class="text-[11px] uppercase font-bold text-gray-400 mb-0.5 tracking-tight"><?php echo __('pick_up'); ?></p>
                <p class="text-sm font-bold text-[#142A41]">
                  <?php echo $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location']; ?>
                </p>
                <div class="flex gap-3 mt-1 text-gray-500 text-[12px]">
                  <span class="flex items-center gap-1">
                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-3 h-3" alt="">
                    <?php echo $_POST['pickup']; ?>
                  </span>
                  <span class="flex items-center gap-1">
                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-3 h-3" alt="">
                    <?php echo $_POST['pickup_time']; ?>
                  </span>
                </div>
              </div>
            </div>

            <div class="flex gap-3">
              <div class="w-10 h-10 rounded-full bg-[#F8F9FA] flex items-center justify-center shrink-0">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/map-pin-gray.svg" class="w-5 h-5" alt="">
              </div>
              <div>
                <p class="text-[11px] uppercase font-bold text-gray-400 mb-0.5 tracking-tight"><?php echo __('drop_off'); ?></p>
                <p class="text-sm font-bold text-[#142A41]">
                  <?php echo $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location']; ?>
                </p>
                <div class="flex gap-3 mt-1 text-gray-500 text-[12px]">
                  <span class="flex items-center gap-1">
                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-3 h-3" alt="">
                    <?php echo $_POST['return']; ?>
                  </span>
                  <span class="flex items-center gap-1">
                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-3 h-3" alt="">
                    <?php echo $_POST['return_time']; ?>
                  </span>
                </div>
              </div>
            </div>

            <div class="bg-[#F8FAFC] rounded-xl py-3 text-center">
              <span class="text-sm font-bold text-[#142A41]">
                <?php echo __('rental_duration'); ?> <?php echo $tpl['days'].' '.(((int)$tpl['days']>1)?__('days'):__('day')); ?>
              </span>
            </div>
			
			<!-- ✅ Selected Extras (will be filled by JS) -->
<div id="selected-extras-box-m" class="border-t border-gray-100 pt-4">
  <h4 class="text-sm font-bold text-[#142A41] mb-2">Selected Extras</h4>

  <div id="selected-extras-list-m" class="space-y-2">
    <!-- JS will render items here -->
  </div>

  <!-- Empty state -->
  <div id="selected-extras-empty-m" class="text-[12px] text-gray-400">
    No extras selected
  </div>
</div>
<!-- ✅ Prices -->
<div class="border-t border-gray-100 pt-4 space-y-2">
  
  <div class="flex justify-between text-sm text-gray-500">
    <span>Extras</span>
    <span id="extra_price-m">€0.00</span>
  </div>
  
  <!-- ✅ Promo (only if valid) -->
<div id="sr-summary-promo-row-m" class="border-t border-gray-100 pt-3 hidden">
  <div class="flex items-center justify-between text-sm">
    <span class="text-gray-600 font-medium">Promo code</span>
    <span id="sr-summary-promo-code-m" class="font-bold text-gray-800"></span>
  </div>
</div>


  <div class="flex justify-between items-center pt-3 border-t border-gray-100">
    <span class="text-lg font-bold text-[#142A41]">Total</span>
    <span id="total-m" class="text-2xl font-black text-[#148A96]">
  <?php echo $tpl['prices']['formated_total']; ?>
</span>

  </div>
</div>

          </div>
          <div class="p-6 pt-0 space-y-4">
         
            <!-- ✅ SUBMIT -->
            
            <p class="text-[12px] text-center text-gray-400 px-4 mt-4">
              By completing this booking you agree to our <br>
              <a href="javascript:void(0)" onclick="toggleModal('terms-modal')"
                 class="text-[#007AFF] underline hover:text-blue-700 transition-colors">
                Terms & Conditions
              </a>
            </p>
          </div>

        </div>
</section>



<!-- PAYMENT -->
<section class="bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-gray-100">

  <!-- ✅ Source of truth: payment method -->
  <input type="radio" name="payment_method" value="online" checked hidden>
  <input type="radio" name="payment_method" value="pay_on_pickup" hidden>

  <!-- ✅ Source of truth (used later by backend) - only meaningful when payment_method=online -->
  <input type="radio" name="payment_plan" value="deposit" checked hidden>
  <input type="radio" name="payment_plan" value="full" hidden>

  <div class="p-8 border-b border-gray-100">
    <h2 class="text-xl font-bold text-gray-900">Payment Method</h2>
    <p id="payment-subtitle" class="text-gray-500 mt-1">Secure payment via Viva (you’ll be redirected)</p>
  </div>

  <div class="space-y-4 p-6 sm:p-8">

    <!-- OPTION 1: 10% DEPOSIT (ONLINE) -->
    <div id="method-deposit"
         data-method="online"
         data-plan="deposit"
         class="payment-plan-card cursor-pointer rounded-2xl border-2 p-4 md:p-5 transition-all border-cyan-500 bg-cyan-50/30">
      <div class="flex flex-col sm:flex-row items-start gap-4">

        <div class="flex items-center sm:items-start gap-4 w-full sm:w-auto">
          <div class="plan-icon p-3 rounded-xl bg-cyan-500 text-white shrink-0">
            <!-- wallet -->
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>
            </svg>
          </div>

          <div class="sm:hidden flex-1">
            <div class="flex justify-between items-center">
              <div class="flex items-center gap-2">
                <h3 class="font-bold text-gray-900">Reserve with 10% Deposit</h3>
                <span class="bg-blue-100 text-blue-700 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wider">Flexible</span>
              </div>
              <div class="plan-check w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="flex-1 w-full">
          <div class="hidden sm:flex justify-between items-center mb-1">
            <div class="flex items-center gap-2">
              <h3 class="font-bold text-gray-900 text-lg">Reserve with 10% Deposit</h3>
              <span class="bg-blue-100 text-blue-700 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wider">Flexible</span>
            </div>
            <div class="plan-check w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
          </div>

          <p class="text-gray-500 text-sm mb-4 sm:mb-2">
            Pay 10% now to secure your booking. The remaining balance is paid at pickup.
          </p>

          <div class="plan-breakdown mt-3 rounded-xl border border-cyan-100 bg-white/70 p-4" data-plan="deposit">
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600 font-medium">You pay</span>
              <span id="pay_today_deposit" class="font-black text-[#142A41]">—</span>
            </div>

            <div class="flex items-center justify-between text-sm mt-2 pt-2 border-t border-cyan-100/60">
              <span class="text-gray-600 font-medium">Remaining at pickup</span>
              <span id="pay_later_deposit" class="font-bold text-gray-800">—</span>
            </div>

            <p class="text-[12px] text-gray-500 mt-3 leading-relaxed">
              You’ll be redirected to Viva to pay the deposit securely.
            </p>
          </div>
        </div>

      </div>
    </div>

    <!-- OPTION 2: FULL PAYMENT (-5%) (ONLINE) -->
    <div id="method-full"
         data-method="online"
         data-plan="full"
         class="payment-plan-card cursor-pointer rounded-2xl border-2 p-4 md:p-5 transition-all overflow-hidden border-gray-100 hover:border-gray-200">
      <div class="flex flex-col sm:flex-row items-start gap-4">

        <div class="flex items-center sm:items-start gap-4 w-full sm:w-auto">
          <div class="plan-icon p-3 rounded-xl bg-gray-100 text-gray-500 shrink-0">
            <!-- card -->
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>
            </svg>
          </div>

          <div class="sm:hidden flex-1">
            <div class="flex justify-between items-center">
              <div class="flex flex-wrap items-center gap-2">
                <h3 class="font-bold text-gray-900">Pay in Full</h3>
                <span class="bg-green-100 text-green-700 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wider">Save 5%</span>
              </div>
              <div class="plan-check hidden w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="flex-1 w-full">
          <div class="hidden sm:flex justify-between items-center mb-1">
            <div class="flex items-center gap-2">
              <h3 class="font-bold text-gray-900 text-lg">Pay in Full</h3>
              <span class="bg-green-100 text-green-700 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wider">Save 5%</span>
            </div>
            <div class="plan-check hidden w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
          </div>

          <p class="text-gray-500 text-sm mb-4 sm:mb-2">
            Pay the full amount now and get a 5% discount.
          </p>

          <div class="plan-breakdown mt-3 rounded-xl border border-gray-100 bg-white/70 p-4 hidden" data-plan="full">
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600 font-medium">You pay</span>
              <span id="pay_today_full" class="font-black text-[#142A41]">—</span>
            </div>

            <div class="flex items-center justify-between text-sm mt-2 pt-2 border-t border-gray-100">
              <span class="text-gray-600 font-medium">You save 5%</span>
              <span id="save_full" class="font-bold text-gray-800">—</span>
            </div>

            <p class="text-[12px] text-gray-500 mt-3 leading-relaxed">
              You’ll be redirected to Viva to complete payment securely.
            </p>
          </div>
        </div>

      </div>
    </div>

    <!-- OPTION 3: PAY ON PICKUP -->
    <div id="method-pickup"
         data-method="pay_on_pickup"
         class="payment-plan-card cursor-pointer rounded-2xl border-2 p-4 md:p-5 transition-all overflow-hidden border-gray-100 hover:border-gray-200">
      <div class="flex flex-col sm:flex-row items-start gap-4">

        <div class="flex items-center sm:items-start gap-4 w-full sm:w-auto">
          <div class="plan-icon p-3 rounded-xl bg-gray-100 text-gray-500 shrink-0">
            <!-- cash / hand -->
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 7h5l2 2h11a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H10a2 2 0 0 1-2-2v-3"/>
              <path d="M7 7V5a2 2 0 0 1 2-2h3"/>
              <path d="M3 10h7"/>
            </svg>
          </div>

          <div class="sm:hidden flex-1">
            <div class="flex justify-between items-center">
              <div class="flex flex-wrap items-center gap-2">
                <h3 class="font-bold text-gray-900">Pay on Pickup</h3>
                <span class="bg-gray-100 text-gray-700 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wider">Request</span>
              </div>
              <div class="plan-check hidden w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <div class="flex-1 w-full">
          <div class="hidden sm:flex justify-between items-center mb-1">
            <div class="flex items-center gap-2">
              <h3 class="font-bold text-gray-900 text-lg">Pay on Pickup</h3>
              <span class="bg-gray-100 text-gray-700 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wider">Request</span>
            </div>
            <div class="plan-check hidden w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
              </svg>
            </div>
          </div>

          <p class="text-gray-500 text-sm mb-4 sm:mb-2">
            Submit your booking request now. We’ll email you the pickup details shortly.
          </p>

          <div class="mt-3 rounded-xl border border-gray-100 bg-white/70 p-4">
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600 font-medium">Payment</span>
              <span class="font-black text-[#142A41]">At pickup</span>
            </div>
            <p class="text-[12px] text-gray-500 mt-3 leading-relaxed">
              Your request will be marked as pending until we confirm the pickup details.
            </p>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>


<!-- PROMO CODE (Saferento UI) -->
<div class="mt-6 border border-gray-100 rounded-2xl p-4 bg-white">
  <div class="flex items-center justify-between gap-3 mb-2">
    <div>
      <div class="text-sm font-semibold text-[#142A41]">Promo code</div>
      <div class="text-xs text-gray-500">Apply a code to get a discount on rental (if eligible).</div>
    </div>
  </div>

  <div class="flex items-center gap-2">
    <input
      id="sr_promo_input"
      type="text"
      inputmode="text"
      autocomplete="off"
      placeholder="Enter promo code"
      class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm outline-none focus:border-cyan-500"
    />

  <button
  type="button"
  id="sr_promo_apply"
  class="shrink-0 rounded-xl bg-gradient-to-r from-[#007CFF] to-[#4ADE80] px-4 py-2 text-sm font-semibold text-white shadow-md hover:opacity-90 transition-all"
>
  Apply
</button>



    <button
      type="button"
      id="sr_promo_clear"
      class="shrink-0 rounded-xl border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50"
      title="Clear"
    >
      Clear
    </button>
  </div>

  <div id="sr_promo_msg" class="mt-2 text-xs text-gray-500 hidden"></div>
</div>
<!-- /PROMO CODE -->


	<!-- ✅ PROCEED TO SECURE PAYMENT (Viva redirect) -->
<section class="bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
  <div class="p-6 sm:p-8">
  <div id="sr_form_error_global" class="hidden mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3">
  <p class="text-sm font-semibold text-red-700">
    Please complete the required fields.
  </p>
</div>

    <button id="sr_pay_btn" type="submit"
            class="block w-full text-center bg-gradient-to-r from-[#007CFF] to-[#4ADE80] text-white font-bold py-4 rounded-xl hover:opacity-90 transition-all shadow-md">
      Proceed to Secure Payment
    </button>

    <p class="text-[12px] text-center text-gray-400 px-4 mt-4">
      You’ll be redirected to Viva to complete the payment securely.
    </p>
  </div>
</section>



      </div>

      <!-- RIGHT SUMMARY (Tailwind) -->
      <aside class="hidden lg:block col-span-1 lg:col-span-4">
        <div class="sticky top-16 bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">

          <div class="p-6 border-b border-gray-50">
            <h2 class="text-xl font-bold text-[#142A41]">Booking Summary</h2>
          </div>

          <div class="p-6 border-b border-gray-50">
            <div class="flex items-center gap-4">
              <div class="w-32 h-20 flex items-center justify-center">
                <?php
                $imgTag = '';
                if (!empty($tpl['images'][0]['medium'])) {
                  $file = UPLOAD_PATH.'cars/medium/'.$tpl['images'][0]['medium'];
                  if (file_exists($file)) {
                    $src = INSTALL_URL.UPLOAD_PATH.'cars/medium/'.$tpl['images'][0]['medium'];
                    $imgTag = '<img src="'.$src.'" alt="" class="max-w-full max-h-full object-contain">';
                  }
                }
                echo $imgTag;
                ?>
              </div>

              <div>
                <span class="text-[10px] font-bold text-[#00E5FF] uppercase tracking-wider lg:block">
                  <?php echo __('group'); ?> <?php echo $tpl['type']['i18n'][$tpl['select_language']['id']]['type']; ?>
                </span>
                <h3 class="text-lg font-bold text-[#142A41] leading-tight">
                  <?php
                    echo $tpl['car']['i18n'][$tpl['select_language']['id']]['make'].' '.
                         $tpl['car']['i18n'][$tpl['select_language']['id']]['model'];
                  ?>
                </h3>
              </div>
            </div>
          </div>

          <div class="p-6 space-y-6">
            <div class="flex gap-3">
              <div class="w-10 h-10 rounded-full bg-[#F1FCFE] flex items-center justify-center shrink-0">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/map-pin.svg" class="w-5 h-5" alt="">
              </div>
              <div>
                <p class="text-[11px] uppercase font-bold text-gray-400 mb-0.5 tracking-tight"><?php echo __('pick_up'); ?></p>
                <p class="text-sm font-bold text-[#142A41]">
                  <?php echo $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location']; ?>
                </p>
                <div class="flex gap-3 mt-1 text-gray-500 text-[12px]">
                  <span class="flex items-center gap-1">
                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-3 h-3" alt="">
                    <?php echo $_POST['pickup']; ?>
                  </span>
                  <span class="flex items-center gap-1">
                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-3 h-3" alt="">
                    <?php echo $_POST['pickup_time']; ?>
                  </span>
                </div>
              </div>
            </div>

            <div class="flex gap-3">
              <div class="w-10 h-10 rounded-full bg-[#F8F9FA] flex items-center justify-center shrink-0">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/map-pin-gray.svg" class="w-5 h-5" alt="">
              </div>
              <div>
                <p class="text-[11px] uppercase font-bold text-gray-400 mb-0.5 tracking-tight"><?php echo __('drop_off'); ?></p>
                <p class="text-sm font-bold text-[#142A41]">
                  <?php echo $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location']; ?>
                </p>
                <div class="flex gap-3 mt-1 text-gray-500 text-[12px]">
                  <span class="flex items-center gap-1">
                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-3 h-3" alt="">
                    <?php echo $_POST['return']; ?>
                  </span>
                  <span class="flex items-center gap-1">
                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-3 h-3" alt="">
                    <?php echo $_POST['return_time']; ?>
                  </span>
                </div>
              </div>
            </div>

            <div class="bg-[#F8FAFC] rounded-xl py-3 text-center">
              <span class="text-sm font-bold text-[#142A41]">
                <?php echo __('rental_duration'); ?> <?php echo $tpl['days'].' '.(((int)$tpl['days']>1)?__('days'):__('day')); ?>
              </span>
            </div>
			
			<!-- ✅ Selected Extras (will be filled by JS) -->
<div id="selected-extras-box" class="border-t border-gray-100 pt-4">
  <h4 class="text-sm font-bold text-[#142A41] mb-2">Selected Extras</h4>

  <div id="selected-extras-list" class="space-y-2">
    <!-- JS will render items here -->
  </div>

  <!-- Empty state -->
  <div id="selected-extras-empty" class="text-[12px] text-gray-400">
    No extras selected
  </div>
</div>
<!-- ✅ Prices -->
<div class="border-t border-gray-100 pt-4 space-y-2">
  
  <div class="flex justify-between text-sm text-gray-500">
    <span>Extras</span>
    <span id="extra_price">€0.00</span>
  </div>
  
  <!-- ✅ Promo (only if valid) -->
<div id="sr-summary-promo-row" class="border-t border-gray-100 pt-3 hidden">
  <div class="flex items-center justify-between text-sm">
    <span class="text-gray-600 font-medium">Promo code</span>
    <span id="sr-summary-promo-code" class="font-bold text-gray-800"></span>
  </div>
</div>


  <div class="flex justify-between items-center pt-3 border-t border-gray-100">
    <span class="text-lg font-bold text-[#142A41]">Total</span>
    <span id="total" class="text-2xl font-black text-[#148A96]">
  <?php echo $tpl['prices']['formated_total']; ?>
</span>

  </div>
</div>

          </div>
          <div class="p-6 pt-0 space-y-4">
         
            <!-- ✅ SUBMIT -->
            
            <p class="text-[12px] text-center text-gray-400 px-4 mt-4">
              By completing this booking you agree to our <br>
              <a href="javascript:void(0)" onclick="toggleModal('terms-modal')"
                 class="text-[#007AFF] underline hover:text-blue-700 transition-colors">
                Terms & Conditions
              </a>
            </p>
          </div>

        </div>
      </aside>

    </div>
  </main>

  <!-- ✅ BACKEND BOOKING STATE (hidden inputs) -->
  <input type="hidden" name="create_booking" value="1">
  <input type="hidden" name="region_id" value="<?php echo htmlspecialchars($_POST['region_id'] ?? '', ENT_QUOTES); ?>">
  <input type="hidden" name="car_id" value="<?php echo (int)($_POST['car_id'] ?? 0); ?>">
  <input type="hidden" name="pickup_location" value="<?php echo htmlspecialchars($_POST['pickup_location'] ?? '', ENT_QUOTES); ?>">
  <input type="hidden" name="return_to_pickup_location" value="<?php echo htmlspecialchars($_POST['return_to_pickup_location'] ?? '1', ENT_QUOTES); ?>">
  <input type="hidden" name="return_location" value="<?php echo htmlspecialchars($_POST['return_location'] ?? '', ENT_QUOTES); ?>">
  <input type="hidden" name="pickup" value="<?php echo htmlspecialchars($_POST['pickup'] ?? '', ENT_QUOTES); ?>">
  <input type="hidden" name="pickup_time" value="<?php echo htmlspecialchars($_POST['pickup_time'] ?? '', ENT_QUOTES); ?>">
  <input type="hidden" name="return" value="<?php echo htmlspecialchars($_POST['return'] ?? '', ENT_QUOTES); ?>">
  <input type="hidden" name="return_time" value="<?php echo htmlspecialchars($_POST['return_time'] ?? '', ENT_QUOTES); ?>">
  <input type="hidden" name="promo_code" id="sr_promo_code" value="<?php echo htmlspecialchars($_POST['promo_code'] ?? '', ENT_QUOTES); ?>">
  <input type="hidden" name="pickup_id" value="<?php echo htmlspecialchars($_POST['pickup_id'] ?? '', ENT_QUOTES); ?>" id="pickup_id">
  <input type="hidden" name="return_id" value="<?php echo htmlspecialchars($_POST['return_id'] ?? '', ENT_QUOTES); ?>" id="return_id">
  <input type="hidden" name="time" value="<?php echo time(); ?>">

</form>

<!-- ====== TERMS MODAL (Tailwind) ====== -->
<div id="terms-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
  <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="toggleModal('terms-modal')"></div>

  <div class="relative bg-white rounded-[32px] shadow-2xl w-full max-w-2xl max-h-[80vh] overflow-hidden flex flex-col animate-in fade-in zoom-in duration-300">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-white sticky top-0">
      <h3 class="text-xl font-bold text-slate-900">Terms & Conditions</h3>
      <button onclick="toggleModal('terms-modal')" class="p-2 hover:bg-gray-100 rounded-full transition-colors" type="button">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
      </button>
    </div>

    <div class="p-8 overflow-y-auto text-slate-600 space-y-6 leading-relaxed">
      <section>
        <h4 class="font-bold text-slate-900 mb-2">1. Driver Requirements</h4>
        <p>All drivers must be at least 21 years old and hold a valid driver's license for at least 12 months.</p>
      </section>
      <section>
        <h4 class="font-bold text-slate-900 mb-2">2. Insurance Policy</h4>
        <p>Our standard rates include Collision Damage Waiver (CDW) with an excess amount.</p>
      </section>
      <section>
        <h4 class="font-bold text-slate-900 mb-2">3. Fuel Policy</h4>
        <p>Full-to-Full: The vehicle will be delivered with a full tank and should be returned full.</p>
      </section>
      <section>
        <h4 class="font-bold text-slate-900 mb-2">4. Cancellation</h4>
        <p>Free cancellation is available up to 48 hours before the rental starts.</p>
      </section>
    </div>

    <div class="p-6 border-t border-gray-100 bg-gray-50 flex justify-end">
      <button onclick="toggleModal('terms-modal')" class="px-8 py-3 bg-cyan-500 text-white font-bold rounded-2xl hover:bg-cyan-600 transition-all shadow-lg shadow-cyan-200" type="button">
        Understood
      </button>
    </div>
  </div>
</div>

<script>
  function toggleModal(modalId) {
    const modal = document.getElementById(modalId);
    if (!modal) return;

    if (modal.classList.contains('hidden')) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      document.body.style.overflow = 'hidden';
    } else {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      document.body.style.overflow = 'auto';
    }
  }

  // UI only: select payment option + toggle styles (no pricing logic here)
  // mode:
  //   - 'deposit' | 'full' => payment_method=online + payment_plan=deposit/full
  //   - 'pay_on_pickup'    => payment_method=pay_on_pickup (forces plan=deposit for base totals)
  function selectPaymentPlan(mode) {
    const isPickup = (mode === 'pay_on_pickup');

    // 1) payment_method (online / pay_on_pickup)
    document.querySelectorAll('input[name="payment_method"]').forEach(r => {
      r.checked = (r.value === (isPickup ? 'pay_on_pickup' : 'online'));
    });

    // 2) payment_plan
    if (!isPickup) {
      // online plans (deposit/full)
      document.querySelectorAll('input[name="payment_plan"]').forEach(r => {
        r.checked = (r.value === mode);
      });
    } else {
      // ✅ pickup must use BASE totals => force plan=deposit (removes -5% full discount)
      document.querySelectorAll('input[name="payment_plan"]').forEach(r => {
        r.checked = (r.value === 'deposit');
      });
    }

    // 3) reset cards UI
    document.querySelectorAll('.payment-plan-card').forEach(card => {
      card.classList.remove('border-cyan-500', 'bg-cyan-50/30');
      card.classList.add('border-gray-100');

      card.querySelectorAll('.plan-check').forEach(icon => icon.classList.add('hidden'));

      const icon = card.querySelector('.plan-icon');
      if (icon) {
        icon.classList.remove('bg-cyan-500', 'text-white');
        icon.classList.add('bg-gray-100', 'text-gray-500');
      }
    });

    // 4) activate selected card
    const activeId = isPickup ? 'method-pickup' : ('method-' + mode);
    const active = document.getElementById(activeId);
    if (active) {
      active.classList.add('border-cyan-500', 'bg-cyan-50/30');
      active.classList.remove('border-gray-100');

      active.querySelectorAll('.plan-check').forEach(icon => icon.classList.remove('hidden'));

      const icon = active.querySelector('.plan-icon');
      if (icon) {
        icon.classList.remove('bg-gray-100', 'text-gray-500');
        icon.classList.add('bg-cyan-500', 'text-white');
      }
    }

    // (optional) keep your old full-info toggle if it exists
    const fullInfo = document.getElementById('full-info');
    if (fullInfo) fullInfo.classList.toggle('hidden', mode !== 'full');

    // 5) Show breakdown only for selected ONLINE plan, hide for pickup
    document.querySelectorAll('.plan-breakdown').forEach(el => {
      const p = el.getAttribute('data-plan');
      if (isPickup) {
        el.classList.add('hidden');
      } else {
        el.classList.toggle('hidden', p !== mode);
      }
    });

    // 6) ✅ Notify totals script to recalc
    // - online: recalc for selected plan
    // - pickup: recalc using BASE plan (deposit)
    try {
      const planForTotals = isPickup ? 'deposit' : mode;
      document.dispatchEvent(new CustomEvent('sr:payment-plan-changed', { detail: { plan: planForTotals } }));
    } catch (e) {}
  }

  // Bind clicks + init premium validation AFTER DOM ready
  document.addEventListener('DOMContentLoaded', function () {
    const depositCard = document.getElementById('method-deposit');
    const fullCard    = document.getElementById('method-full');
    const pickupCard  = document.getElementById('method-pickup');

    if (depositCard) depositCard.addEventListener('click', function () {
      selectPaymentPlan('deposit');
    });

    if (fullCard) fullCard.addEventListener('click', function () {
      selectPaymentPlan('full');
    });

    if (pickupCard) pickupCard.addEventListener('click', function () {
      selectPaymentPlan('pay_on_pickup');
    });

    // =========================
    // Premium form validation
    // =========================
    (function () {
      const form = document.getElementById('gz-rental-booking-form-id');
      if (!form) return;

      const globalError = document.getElementById('sr_form_error_global');

      const fields = [
        { id: 'sr_first_name', errRequired: 'sr_err_first_name' },
        { id: 'sr_second_name', errRequired: 'sr_err_second_name' },
        { id: 'sr_email', errRequired: 'sr_err_email', errFormat: 'sr_err_email_format', isEmail: true },
        { id: 'sr_phone', errRequired: 'sr_err_phone' }
      ];

      function show(el) { if (el) el.classList.remove('hidden'); }
      function hide(el) { if (el) el.classList.add('hidden'); }

      function setInvalid(inputEl, isInvalid) {
        if (!inputEl) return;
        if (isInvalid) {
          inputEl.classList.add('border-red-300', 'ring-4', 'ring-red-50/50');
          inputEl.classList.remove('border-gray-100');
          inputEl.setAttribute('aria-invalid', 'true');
        } else {
          inputEl.classList.remove('border-red-300', 'ring-4', 'ring-red-50/50');
          inputEl.classList.add('border-gray-100');
          inputEl.removeAttribute('aria-invalid');
        }
      }

      function validateOne(f) {
        const input = document.getElementById(f.id);
        if (!input) return { ok: true };

        const errReq = document.getElementById(f.errRequired);
        const errFmt = f.errFormat ? document.getElementById(f.errFormat) : null;

        hide(errReq);
        hide(errFmt);

        const value = (input.value || '').trim();

        if (value === '') {
          setInvalid(input, true);
          show(errReq);
          return { ok: false, el: input };
        }

        if (f.isEmail) {
          if (input.validity && input.validity.typeMismatch) {
            setInvalid(input, true);
            show(errFmt);
            return { ok: false, el: input };
          }
        }

        setInvalid(input, false);
        return { ok: true };
      }

      function validateAllAndFocus() {
        let firstBad = null;
        let allOk = true;

        for (const f of fields) {
          const r = validateOne(f);
          if (!r.ok) {
            allOk = false;
            if (!firstBad && r.el) firstBad = r.el;
          }
        }

        if (!allOk) {
          show(globalError);
          if (firstBad) {
            firstBad.focus({ preventScroll: true });
            firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }
          return false;
        }

        hide(globalError);
        return true;
      }

      // Expose validator to other scripts (e.g. Viva redirect handler)
      window.srValidateBookingForm = validateAllAndFocus;

      // Block submit ONLY when invalid (no manual submit => no double-submit risk)
      form.addEventListener('submit', function (e) {
        const ok = validateAllAndFocus();
        if (!ok) e.preventDefault();
      });

      // After first failed submit, keep UX responsive
      fields.forEach(f => {
        const input = document.getElementById(f.id);
        if (!input) return;

        input.addEventListener('input', function () {
          if (globalError && globalError.classList.contains('hidden')) return;

          validateOne(f);

          let allOkNow = true;
          for (const ff of fields) {
            const rr = validateOne(ff);
            if (!rr.ok) { allOkNow = false; break; }
          }
          if (allOkNow) hide(globalError);
        });

        input.addEventListener('blur', function () {
          if (globalError && globalError.classList.contains('hidden')) return;
          validateOne(f);
        });
      });
    })();
  });
</script>





<!-- EXISTING JS BOOTSTRAP (legacy) -->
<script type="text/javascript">
  var GzCarRentalScriptObj;
  (function () {
    "use strict";
    var isSafari = /Safari/.test(navigator.userAgent) && /Apple Computer/.test(navigator.vendor),
      loadCssHack = function (url, callback) {
        var link = document.createElement("link");
        link.type = "text/css";
        link.rel = "stylesheet";
        link.href = url;
        document.getElementsByTagName("head")[0].appendChild(link);
        var img = document.createElement("img");
        img.onerror = function () {
          if (callback && typeof callback === "function") callback();
        };
        img.src = url;
      },
      loadRemote = function (url, type, callback) {
        if (type === "css" && isSafari) { loadCssHack(url, callback); return; }
        var _element, _type, _attr, scr, s, element;
        switch (type) {
          case "css": _element = "link"; _type = "text/css"; _attr = "href"; break;
          case "js":  _element = "script"; _type = "text/javascript"; _attr = "src"; break;
        }
        scr = document.getElementsByTagName(_element);
        s = scr[scr.length - 1];
        element = document.createElement(_element);
        element.type = _type;
        if (type == "css") element.rel = "stylesheet";
        if (element.readyState) {
          element.onreadystatechange = function () {
            if (element.readyState == "loaded" || element.readyState == "complete") {
              element.onreadystatechange = null;
              if (callback && typeof callback === "function") callback();
            }
          };
        } else {
          element.onload = function () {
            if (callback && typeof callback === "function") callback();
          };
        }
        element[_attr] = url;
        s.parentNode.insertBefore(element, s.nextSibling);
      };

    var options = {
      server: "<?php echo INSTALL_URL; ?>",
      folder: "<?php echo INSTALL_FOLDER; ?>",
      month: "<?php echo date('n'); ?>",
      year: "<?php echo date('Y'); ?>",
      local: <?php echo (int)($tpl['select_language']['id'] ?? 1); ?>,
      previous: '<?php echo __('previous'); ?>',
      next: '<?php echo __('next'); ?>',
      items_per_page: "<?php echo $tpl['option_arr_values']['items_per_page']; ?>",
      hide: 0,
      vertification_code_not_correct: "<?php echo __('vertification_code_not_correct'); ?>",
      show_captcha: "<?php echo $tpl['option_arr_values']['show_captcha']; ?>",
      is_subimt_car: 1,
      format: '<?php echo $tpl['option_arr_values']['time_format']; ?>',
      labelPrev: '<?php echo __('page_prev'); ?>',
      labelNext: '<?php echo __('page_next'); ?>',
      labelRemove: '<?php echo __('remove'); ?>',
      labelAdd: '<?php echo __('add'); ?>',
      sitekey: '<?php echo $tpl['option_arr_values']['sitekey']; ?>'
    };
    GzCarRentalScriptObj = new GzCarRentalScript(options);
  })();
</script>


<!-- Selected extras summaries (desktop + mobile) -->
<script>
document.addEventListener('DOMContentLoaded', function () {

  function bindSelectedExtrasFor(suffix) {
    const box   = document.getElementById('selected-extras-box' + suffix);
    const list  = document.getElementById('selected-extras-list' + suffix);
    const empty = document.getElementById('selected-extras-empty' + suffix);

    if (!box || !list || !empty) return;

    function renderSelectedExtras() {
      list.innerHTML = '';

      const rows = document.querySelectorAll('.extra-row');
      let count = 0;

      rows.forEach(row => {
        const chk = row.querySelector('.extra-check');
        if (!chk || !chk.checked) return;

        const titleEl = row.querySelector('h3');
        const title = titleEl ? titleEl.textContent.trim() : ('Extra #' + chk.value);

        let qty = 1;
        const qtyEl = row.querySelector('.extra-qty');
        if (qtyEl) {
          const v = parseInt(qtyEl.textContent.trim(), 10);
          qty = isNaN(v) ? 1 : v;
          if (qty <= 0) return;
        }

        const li = document.createElement('div');
        li.className = "flex items-center justify-between text-sm py-1";
        li.innerHTML = `
          <span class="font-medium text-[#142A41]">${title}</span>
          <span class="text-gray-400">${qty > 1 ? ('× ' + qty) : ''}</span>
        `;

        list.appendChild(li);
        count++;
      });

      if (count === 0) {
        empty.classList.remove('hidden');
        list.classList.add('hidden');
      } else {
        empty.classList.add('hidden');
        list.classList.remove('hidden');
      }
    }

    document.querySelectorAll('.extra-row').forEach(row => {
      row.addEventListener('change', renderSelectedExtras);

      row.querySelectorAll('.extra-plus, .extra-minus').forEach(btn => {
        btn.addEventListener('click', function () {
          setTimeout(renderSelectedExtras, 0);
        });
      });
    });

    renderSelectedExtras();
  }

  bindSelectedExtrasFor('');
  bindSelectedExtrasFor('-m');
});
</script>


<!-- AJAX totals (2B included) -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const $ = window.gz$ || window.jQuery;
  if (!$) return;

  const form = document.getElementById('gz-rental-booking-form-id');
  if (!form) return;

  let t = null;
  let pendingXhr = null;

  function recalcTotals() {
    try {
      const urlBase = (document.getElementById('server-id')?.textContent || '').trim();
      const url = urlBase + 'index.php?controller=GzFront&action=calculatePrice&local=';

      if (pendingXhr && pendingXhr.readyState !== 4) {
        try { pendingXhr.abort(); } catch(e){}
      }

      pendingXhr = $.ajax({
        type: 'POST',
        dataType: 'json',
        url: url,
        data: $(form).serialize(),
        success: function (json) {
          if (json && typeof json === 'object') {

            // desktop
            const extraPriceD = document.getElementById('extra_price');
            const totalD      = document.getElementById('total');

            if (extraPriceD && json.formated_extra_price) extraPriceD.textContent = json.formated_extra_price;
            if (totalD && json.formated_total)            totalD.textContent      = json.formated_total;

            // mobile
            const extraPriceM = document.getElementById('extra_price-m');
            const totalM      = document.getElementById('total-m');

            if (extraPriceM && json.formated_extra_price) extraPriceM.textContent = json.formated_extra_price;
            if (totalM && json.formated_total)            totalM.textContent      = json.formated_total;

            // ✅ store last json (helps initial paint for payment amounts if needed)
            window.SR_LAST_TOTALS = json;
			
			// --- Promo message (clear "Checking..." and show valid/invalid) ---
(function () {
  const promoHidden = document.getElementById('sr_promo_code');
  const promoInput  = document.getElementById('sr_promo_input');
  const promoMsg    = document.getElementById('sr_promo_msg');

  if (!promoMsg) return;

  const code = (promoHidden?.value || promoInput?.value || '').trim();

  // No code -> hide message
  if (!code) {
    promoMsg.textContent = '';
    promoMsg.classList.add('hidden');
    return;
  }

  // We have code -> show based on server flag
  if (!promoMsg.classList.contains('hidden')) {
    // keep visible
  } else {
    promoMsg.classList.remove('hidden');
  }

  if (json && json.promo_valid == 1) {
    promoMsg.textContent = 'Promo applied.';
  } else {
    promoMsg.textContent = 'Invalid promo code.';
  }
})();


            // ✅ notify other UI pieces (payment amounts)
            document.dispatchEvent(new CustomEvent('sr:totals-updated', { detail: json }));
          }
        }
      });

    } catch (e) {}
  }

  function recalcTotalsDebounced() {
    clearTimeout(t);
    t = setTimeout(recalcTotals, 150);
  }

  // extras checkbox
  document.querySelectorAll('.extra-check').forEach(function (chk) {
    chk.addEventListener('change', recalcTotalsDebounced);
  });

  // extras qty (+/-)
  document.querySelectorAll('.extra-plus, .extra-minus').forEach(function (btn) {
    btn.addEventListener('click', recalcTotalsDebounced);
  });

  // ✅ 2B: when payment plan changes -> recalc
  document.addEventListener('sr:payment-plan-changed', recalcTotalsDebounced);
  
  document.addEventListener('sr:promo-changed', recalcTotalsDebounced);

  // ✅ 2B: initial recalc on load
  recalcTotalsDebounced();
});
</script>


<!-- Payment UI amounts (2C) - JSON only (NO parseMoney/DOM math) -->
<script>
document.addEventListener('DOMContentLoaded', function () {

  function updatePaymentAmountsFromJson(json) {
    if (!json || typeof json !== 'object') return;

    // Deposit card
    const elPayTodayDeposit = document.getElementById('pay_today_deposit');
    const elPayLaterDeposit = document.getElementById('pay_later_deposit');

    if (elPayTodayDeposit && json.formated_deposit_pay_today) {
      elPayTodayDeposit.textContent = json.formated_deposit_pay_today;
    }
    if (elPayLaterDeposit && json.formated_deposit_pay_later) {
      elPayLaterDeposit.textContent = json.formated_deposit_pay_later;
    }

    // Full card
    const elPayTodayFull = document.getElementById('pay_today_full');
    const elSaveFull     = document.getElementById('save_full');

    if (elPayTodayFull && json.formated_full_pay_today) {
      elPayTodayFull.textContent = json.formated_full_pay_today;
    }
    if (elSaveFull && json.formated_full_discount) {
      elSaveFull.textContent = json.formated_full_discount;
    }
  }

  function updatePromoSummaryFromJson(json) {
    const code = (document.getElementById('sr_promo_code')?.value || '').trim();

    const rowD = document.getElementById('sr-summary-promo-row');
    const txtD = document.getElementById('sr-summary-promo-code');

    const rowM = document.getElementById('sr-summary-promo-row-m');
    const txtM = document.getElementById('sr-summary-promo-code-m');

    const isValid = !!(json && (json.promo_valid == 1) && code);

    if (rowD) rowD.classList.toggle('hidden', !isValid);
    if (txtD) txtD.textContent = isValid ? code : '';

    if (rowM) rowM.classList.toggle('hidden', !isValid);
    if (txtM) txtM.textContent = isValid ? code : '';
  }

  function applyTotals(json) {
    updatePaymentAmountsFromJson(json);
    updatePromoSummaryFromJson(json);
  }

  // updates whenever totals are recalculated via AJAX
  document.addEventListener('sr:totals-updated', function (e) {
    applyTotals(e.detail);
  });

  // if totals already exist (e.g. fast ajax response / cached)
  if (window.SR_LAST_TOTALS) {
    applyTotals(window.SR_LAST_TOTALS);
  }

});
</script>


<script>
(function () {
  const elInput = document.getElementById('sr_promo_input');
  const elApply = document.getElementById('sr_promo_apply');
  const elClear = document.getElementById('sr_promo_clear');
  const elMsg   = document.getElementById('sr_promo_msg');
  const elHidden = document.getElementById('sr_promo_code');

  if (!elInput || !elApply || !elClear || !elHidden) return;

  // Prefill input from hidden (session/server prefill will eventually land here)
  if (!elInput.value && elHidden.value) elInput.value = elHidden.value;
  // If promo is already present on load (session prefill), trigger one recalc and don't show "checking" forever
if (elHidden.value && elHidden.value.trim() !== '') {
  // keep UI clean
  if (elMsg) { elMsg.textContent = ''; elMsg.classList.add('hidden'); }
  // recalc once so totals reflect promo without clicking Apply
  setTimeout(() => triggerRecalc(), 0);
}


  function setMsg(text, type) {
    if (!elMsg) return;
    elMsg.textContent = text || '';
    elMsg.classList.remove('hidden');

    // optional styling (keeps Tailwind-friendly)
    elMsg.classList.remove('text-green-700','text-red-700','text-slate-600');
    if (type === 'ok') elMsg.classList.add('text-green-700');
    else if (type === 'err') elMsg.classList.add('text-red-700');
    else elMsg.classList.add('text-slate-600');

    if (!text) elMsg.classList.add('hidden');
  }

  function normalize(code) {
    return (code || '').trim();
  }

  function triggerRecalc() {
    // IMPORTANT: your existing calculatePrice listener already listens to this
    document.dispatchEvent(new CustomEvent('sr:promo-changed', {
      detail: { promo_code: elHidden.value || '' }
    }));
  }

  function applyPromo() {
    const code = normalize(elInput.value);
    if (!code) {
      setMsg('Enter a promo code.', 'err');
      return;
    }

    // set source-of-truth hidden (this is what serialize() will send)
    elHidden.value = code;

    triggerRecalc();
  }

  function clearPromo() {
    elInput.value = '';
    elHidden.value = '';
    setMsg('', 'info');
    triggerRecalc();
  }

  elApply.addEventListener('click', applyPromo);
  elClear.addEventListener('click', clearPromo);

  // Enter key applies
  elInput.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      applyPromo();
    }
  });
})();
</script>
<script>
(function () {
  const form = document.getElementById('gz-rental-booking-form-id');
  if (!form) return;

  form.addEventListener('submit', async function (e) {
    // ΜΟΝΟ αν πατήθηκε το Proceed button
    const submitter = e.submitter;
    if (!submitter || submitter.id !== 'sr_pay_btn') return;

    // ✅ Branch: Pay on pickup => αφήνουμε το normal submit να πάει checkout()
    // (δηλ. ΔΕΝ κάνουμε preventDefault, ΔΕΝ πάμε Viva)
    try {
      const pm = (new FormData(form)).get('payment_method');
      if (pm === 'pay_on_pickup') return;
    } catch (_) {}

    // ✅ Validation gate: do NOT go to Viva unless the form is valid
    let ok = true;

    if (typeof window.srValidateBookingForm === 'function') {
      ok = window.srValidateBookingForm(); // premium UI + focus
    } else if (typeof form.checkValidity === 'function') {
      ok = form.checkValidity(); // fallback
    }

    if (!ok) {
      e.preventDefault();
      return;
    }

    e.preventDefault();

    // 1) payload από το form
    const fd = new FormData(form);

    // (optional) avoid double-click / double-submit
    if (submitter) {
      submitter.disabled = true;
      submitter.classList.add('opacity-70', 'cursor-not-allowed');
    }

    // 2) createPaymentAttempt
    let j;
    try {
      const res = await fetch('<?php echo INSTALL_URL; ?>?controller=GzFront&action=createPaymentAttempt', {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
      });

      // HARD JSON guard (in case server returns HTML)
      const ct = (res.headers.get('content-type') || '').toLowerCase();
      if (!ct.includes('application/json')) {
        const txt = await res.text();
        console.error('Non-JSON response:', txt);
        alert('Server error (non-JSON response)');
        return;
      }

      j = await res.json();
    } catch (err) {
      console.error(err);
      alert('Network error');
      return;
    } finally {
      // re-enable only if we are NOT redirecting
      // (if redirect happens, page unloads anyway)
    }

    if (!j || !j.ok || !j.redirect_url) {
      if (submitter) {
        submitter.disabled = false;
        submitter.classList.remove('opacity-70', 'cursor-not-allowed');
      }
      alert((j && j.error) ? j.error : 'Could not initiate Viva checkout');
      return;
    }

    // 3) αποθήκευση POST payload για συνέχεια (αν το χρησιμοποιήσεις στο return/status)
    const pairs = [];
    fd.forEach((v, k) => pairs.push([k, String(v)]));

    sessionStorage.setItem('sr_pay_post_payload', JSON.stringify(pairs));
    sessionStorage.setItem('sr_pay_post_action', '<?php echo INSTALL_URL; ?>?controller=GzFront&action=checkout');

    // 4) Redirect to Viva Smart Checkout
    window.location.href = j.redirect_url;
  });
})();
</script>






