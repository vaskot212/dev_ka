<?php 
	
require 'component/header.php';

?>


<div class="min-h-screen flex flex-col lg:flex-row bg-[#F9FAFB]">
    <div class="lg:w-1/2 bg-gradient-to-br from-[#142A41] to-[#0F7682] flex items-center justify-center p-12 relative overflow-hidden text-white">
        <div class="relative z-10 text-center">
            <img src="<?php echo INSTALL_URL; ?>application/web/assets/images/logo-white.svg" alt="Saferento" class="h-20 mx-auto mb-6">
            <h2 class="text-2xl font-light opacity-80 italic">Your journey, our priority.</h2>
        </div>
    </div>

    <div class="lg:w-1/2 bg-white flex items-center justify-center p-8 lg:p-24">
        <div class="w-full max-w-md">
            <h1 class="text-3xl font-bold text-[#142A41] mb-2 text-center">Manage Booking</h1>
            <p class="text-gray-400 text-center mb-10">Welcome, Please Enter your Details to Log In.</p>

            <form id="manageBookingForm" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold text-[#142A41] mb-2">Email Address</label>
                    <input type="email" name="email" placeholder="e.g. m32220@gmail.com" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#0F8B99] focus:ring-1 focus:ring-[#0F8B99] outline-none transition-all" required>
                </div>

                <div class="relative">
                    <label class="block text-sm font-bold text-[#142A41] mb-2">Your Voucher (Booking Ref)</label>
                    <input type="text" name="booking_ref" placeholder="e.g. MZ-XXXXXXX" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#0F8B99] outline-none" required>
                </div>

                <div id="loginError" class="text-red-500 text-sm font-bold text-center hidden"></div>

                <button type="submit" class="w-full py-4 bg-gradient-to-r from-[#007AFF] to-[#4CD964] text-white font-bold rounded-xl shadow-lg hover:opacity-90 transition-opacity">
                    Log In
                </button>

                <div class="relative py-4">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#manageBookingForm').on('submit', function(e) {
        e.preventDefault();
        const $error = $('#loginError');
        const $btn = $(this).find('button');
        
        $error.addClass('hidden');
        $btn.css('opacity', '0.7').attr('disabled', true);
        
        $.ajax({
            type: 'POST',
            url: '<?php echo $nav_base_url; ?>auth_booking', //
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 1) {
                    window.location.href = response.redirect;
                } else {
                    $error.text(response.message).removeClass('hidden');
                    $btn.css('opacity', '1').attr('disabled', false);
                }
            },
            error: function() {
                $error.text('An error occurred. Please try again.').removeClass('hidden');
                $btn.css('opacity', '1').attr('disabled', false);
            }
        });
    });
});
</script>