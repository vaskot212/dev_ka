<?php
// payment_return.php (read-only verification page)
// expects ?attempt_ref=XXXX

$attemptRef = isset($_GET['attempt_ref']) ? trim((string)$_GET['attempt_ref']) : '';
if ($attemptRef === '') {
    echo '<div style="padding:20px;font-family:Arial">Missing attempt_ref</div>';
    return;
}

$statusUrl = INSTALL_URL . '?controller=GzFront&action=paymentStatus&attempt_ref=' . urlencode($attemptRef);

// Αυτές οι σελίδες θα τις φτιάξουμε στο επόμενο βήμα (actions + views)
$successUrl = INSTALL_URL . '?controller=GzFront&action=paymentSuccess&attempt_ref=' . urlencode($attemptRef);
$failedUrl  = INSTALL_URL . '?controller=GzFront&action=paymentFailed&attempt_ref=' . urlencode($attemptRef);
?>
<div style="max-width:640px;margin:40px auto;font-family:Arial;padding:0 16px;">
    <h2 style="margin:0 0 10px 0;">Επεξεργασία πληρωμής...</h2>
    <p style="margin:0 0 18px 0;line-height:1.5;">
        Περιμένουμε επιβεβαίωση από τη Viva. Μην κλείσετε τη σελίδα.
    </p>

    <div id="sr-box" style="border:1px solid #ddd;border-radius:10px;padding:14px;">
        <div><strong>Attempt:</strong> <?php echo htmlspecialchars($attemptRef, ENT_QUOTES, 'UTF-8'); ?></div>
        <div style="margin-top:8px;"><strong>Status:</strong> <span id="sr-status">pending</span></div>
        <div style="margin-top:8px;" id="sr-hint"></div>
    </div>

    <div style="margin-top:16px;">
        <button id="sr-retry" type="button" style="display:none;padding:10px 14px;border-radius:8px;border:1px solid #333;background:#fff;cursor:pointer;">
            Έλεγχος ξανά
        </button>
    </div>
</div>

<script>
(function(){
    var statusUrl  = <?php echo json_encode($statusUrl); ?>;
    var successUrl = <?php echo json_encode($successUrl); ?>;
    var failedUrl  = <?php echo json_encode($failedUrl); ?>;

    var statusEl = document.getElementById('sr-status');
    var hintEl   = document.getElementById('sr-hint');
    var retryBtn = document.getElementById('sr-retry');

    var startTs = Date.now();
    var maxMs = 90000; // 90 sec max
    var tickMs = 2500; // polling interval

    function setHint(msg) {
        hintEl.textContent = msg || '';
    }

    function showRetry() {
        retryBtn.style.display = 'inline-block';
    }

    async function pollOnce() {
        try {
            var res = await fetch(statusUrl, { credentials: 'same-origin' });
            var data = await res.json();

            if (!data || !data.ok) {
                statusEl.textContent = 'error';
                setHint('Δεν βρέθηκε attempt ή υπήρξε σφάλμα.');
                showRetry();
                return;
            }

            var st = (data.status || 'pending').toLowerCase();
            statusEl.textContent = st;

            if (st === 'paid' && Number(data.booking_id || 0) > 0) {
                window.location.href = successUrl;
                return;
            }

            if (st === 'failed') {
                window.location.href = failedUrl;
                return;
            }

            // pending (or paid but booking not yet written)
            var elapsed = Date.now() - startTs;
            if (elapsed > maxMs) {
                setHint('Η πληρωμή είναι ακόμη σε επεξεργασία. Πατήστε "Έλεγχος ξανά" σε λίγο.');
                showRetry();
                return;
            }

            setHint('Αναμονή επιβεβαίωσης...');
            setTimeout(pollOnce, tickMs);

        } catch (e) {
            statusEl.textContent = 'error';
            setHint('Network error. Πατήστε "Έλεγχος ξανά".');
            showRetry();
        }
    }

    retryBtn.addEventListener('click', function(){
        retryBtn.style.display = 'none';
        startTs = Date.now();
        pollOnce();
    });

    pollOnce();
})();
</script>
