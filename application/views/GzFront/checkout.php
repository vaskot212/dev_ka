<?php 
	
require 'component/header.php';	
	
	
if (!empty($tpl['booking_details'])):

$booking = $tpl['booking_details'];
$paymentMethod = $booking['payment_method'] ?? '';
$paymentPlan   = $booking['payment_plan'] ?? '';
$total         = (float)($booking['total'] ?? 0);
$deposit       = (float)($booking['deposit'] ?? 0);
$remaining     = max(0, $total - $deposit);

$isOnline = ($paymentMethod === 'viva');
$isDeposit = ($isOnline && $paymentPlan === 'deposit');
$isFull = ($isOnline && $paymentPlan === 'full');

?>
<main class="max-w-4xl mx-auto px-4 py-12">

    <!-- HERO -->
    <div class="text-center mb-12">

        <div class="relative inline-block mb-6">
            <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center border-2 border-dashed border-green-200">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-white w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
        </div>

        <?php if ($isOnline): ?>
            <h1 class="text-3xl font-extrabold text-slate-900 mb-3">Booking Confirmed</h1>
            <p class="text-slate-500 max-w-md mx-auto leading-relaxed">
                Your payment has been successfully received and your reservation is secured.
            </p>
        <?php else: ?>
            <h1 class="text-3xl font-extrabold text-slate-900 mb-3">Reservation Request Received</h1>
            <p class="text-slate-500 max-w-md mx-auto leading-relaxed">
                Your booking is pending confirmation from our reservations team.
            </p>
        <?php endif; ?>

    </div>


    <!-- CARD -->
    <div class="bg-white rounded-[32px] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden">

        <!-- HEADER -->
        <div class="p-8 border-b border-gray-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-900">Confirmation Details</h2>
            <span class="bg-gray-100 text-slate-600 px-4 py-2 rounded-full text-sm font-mono font-bold tracking-wider">
                <?php echo htmlspecialchars($booking['booking_ref']); ?>
            </span>
        </div>

        <div class="p-8">

            <!-- CAR -->
            <div class="flex flex-col md:flex-row items-center gap-8 mb-8 pb-8 border-b border-gray-50">
                <div>
                    <h3 class="text-2xl font-black text-slate-900">
                        <?php echo htmlspecialchars($tpl['car']['i18n'][$tpl['select_language']['id']]['make'] . ' ' .
                                                     $tpl['car']['i18n'][$tpl['select_language']['id']]['model']); ?>
                    </h3>
                </div>
            </div>


            <!-- FINANCIAL SUMMARY -->
            <div class="border-t border-gray-100 pt-8 mt-8">

                <?php if ($isOnline): ?>
                    <h4 class="text-lg font-bold text-slate-900 mb-6">Payment Summary</h4>
                <?php else: ?>
                    <h4 class="text-lg font-bold text-slate-900 mb-6">Reservation Summary</h4>
                <?php endif; ?>

                <div class="space-y-4">

                    <?php if ($isOnline): ?>

                        <!-- Amount Paid -->
                        <div class="flex justify-between items-center">
                            <span class="text-sm uppercase tracking-wide text-slate-500 font-semibold">
                                Amount Paid Now
                            </span>
                            <span class="text-lg font-bold text-slate-900">
                                €<?php echo number_format($isFull ? $total : $deposit, 2); ?>
                            </span>
                        </div>

                        <div class="border-t border-gray-100"></div>

                        <!-- Total -->
                        <div class="flex justify-between items-center">
                            <span class="text-sm uppercase tracking-wide text-slate-500 font-semibold">
                                Total Reservation Cost
                            </span>
                            <span class="text-lg font-bold text-slate-900">
                                €<?php echo number_format($total, 2); ?>
                            </span>
                        </div>

                        <?php if ($isDeposit): ?>
                            <div class="border-t border-gray-100"></div>

                            <!-- Remaining -->
                            <div class="flex justify-between items-center">
                                <span class="text-sm uppercase tracking-wide text-slate-500 font-semibold">
                                    Remaining Balance at Pick-up
                                </span>
                                <span class="text-lg font-bold text-slate-900">
                                    €<?php echo number_format($remaining, 2); ?>
                                </span>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>

                        <!-- Total -->
                        <div class="flex justify-between items-center">
                            <span class="text-sm uppercase tracking-wide text-slate-500 font-semibold">
                                Total Reservation Cost
                            </span>
                            <span class="text-lg font-bold text-slate-900">
                                €<?php echo number_format($total, 2); ?>
                            </span>
                        </div>

                        <div class="border-t border-gray-100"></div>

                        <!-- Due -->
                        <div class="flex justify-between items-center">
                            <span class="text-sm uppercase tracking-wide text-slate-500 font-semibold">
                                Amount Due at Pick-up
                            </span>
                            <span class="text-lg font-bold text-slate-900">
                                €<?php echo number_format($total, 2); ?>
                            </span>
                        </div>

                    <?php endif; ?>

                </div>
            </div>


            <!-- NEXT STEPS -->
            <div class="bg-cyan-50/50 border border-cyan-100 rounded-2xl p-6 mt-10">

                <h4 class="font-bold text-slate-900 mb-4">What happens next?</h4>

                <ul class="space-y-3 text-sm text-slate-600">

                    <?php if ($isOnline): ?>

                        <li>Our team is preparing your rental details.</li>
                        <li>You will receive a follow-up email shortly with pick-up instructions and provider contact details.</li>

                        <?php if ($isDeposit): ?>
                            <li>The remaining balance will be paid at pick-up.</li>
                        <?php endif; ?>

                    <?php else: ?>

                        <li>Our reservations team will review your request.</li>
                        <li>You will receive a confirmation email with full pick-up instructions.</li>
                        <li>No payment has been charged.</li>

                    <?php endif; ?>

                </ul>
            </div>

        </div>
    </div>

</main>

<?php elseif (!empty($tpl['attempt_pending']) && !empty($tpl['attempt_ref'])): ?>

<?php
$attemptRef = (string)$tpl['attempt_ref'];
?>

<div class="max-w-3xl mx-auto py-16 text-center">
    <h2 class="text-2xl font-bold text-slate-900 mb-4">Processing payment</h2>
    <p class="text-slate-500 mb-8">Please wait while we confirm your payment and secure your reservation.</p>

    <div id="srPayMsg" class="text-sm text-slate-600"></div>

    <a href="/" class="mt-10 inline-block px-6 py-3 bg-blue-600 text-white rounded-xl">
        Return to Home
    </a>
</div>

<div id="srPayMsg" class="text-sm text-slate-600"></div>

<script>
(function(){
  var attemptRef = <?php echo json_encode($attemptRef); ?>;
  var orderCode  = <?php echo json_encode((string)($tpl['attempt_order_code'] ?? '')); ?>;

  var tries = 0;
  var maxTries = 30;

  // Small inline loader (spinner)
  var LOADER_HTML =
    '<div class="mt-4 flex items-center justify-center gap-2 text-slate-600">' +
      '<svg class="h-5 w-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">' +
        '<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>' +
        '<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v2a6 6 0 00-6 6H4z"></path>' +
      '</svg>' +
      '<span>Still processing. Please wait…</span>' +
    '</div>';

  // Timeout message with "clock" icon
  var TIMEOUT_HTML =
    '<div class="mt-4 flex items-center justify-center gap-2 text-slate-600">' +
      '<svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">' +
        '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />' +
        '<circle cx="12" cy="12" r="9" />' +
      '</svg>' +
      '<span>Still processing. Please refresh in a moment.</span>' +
    '</div>';

  function setMsg(html){
    var el = document.getElementById("srPayMsg");
    if (el) el.innerHTML = html;
  }

  function poll(){
    tries++;

    // show loader from the start (and keep it while polling)
    if (tries === 1) setMsg(LOADER_HTML);

    fetch("<?php echo INSTALL_URL; ?>?controller=GzFront&action=paymentStatus&attempt_ref="
      + encodeURIComponent(attemptRef)
      + "&_ts=" + Date.now(), {
        method: "GET",
        headers: { "Accept": "application/json" },
        cache: "no-store"
      }
    )
    .then(function(r){ return r.json(); })
    .then(function(data){
      if (data && data.ok) {

        // ✅ PAID: redirect using orderCode, NOT bid
        if (data.status === "paid") {
          if (orderCode) {
            window.location.href = "<?php echo INSTALL_URL; ?>?controller=GzFront&action=checkout&s=" + encodeURIComponent(orderCode);
          } else {
            // fallback: if somehow orderCode missing, just refresh current page
            window.location.reload();
          }
          return;
        }

        if (data.status === "failed") {
          window.location.href = "<?php echo INSTALL_URL; ?>?controller=GzFront&action=checkout&status=failed";
          return;
        }
      }

      if (tries < maxTries) {
        setTimeout(poll, 2000);
      } else {
        setMsg(TIMEOUT_HTML);
      }
    })
    .catch(function(){
      if (tries < maxTries) {
        setTimeout(poll, 2000);
      } else {
        setMsg(TIMEOUT_HTML);
      }
    });
  }

  poll();
})();
</script>


<?php elseif (!empty($tpl['attempt_failed'])): ?>

<div class="max-w-3xl mx-auto py-16 text-center">
    <h2 class="text-2xl font-bold text-red-600 mb-4">Payment failed</h2>
    <p class="text-slate-500 mb-8">Your payment was not completed. Please try again.</p>
    <a href="/" class="px-6 py-3 bg-blue-600 text-white rounded-xl">
        Return to Home
    </a>
</div>

<?php else: ?>

<div class="max-w-3xl mx-auto py-16 text-center">
    <h2 class="text-2xl font-bold text-red-600 mb-4">Unable to retrieve booking details</h2>
    <a href="/" class="px-6 py-3 bg-blue-600 text-white rounded-xl">
        Return to Home
    </a>
</div>

<?php endif; ?>

