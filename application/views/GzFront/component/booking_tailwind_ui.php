<section class="about-section-gradient pt-8 pb-10 md:pt-12 md:pb-16 text-white relative">
    <div class="max-w-[1280px] mx-auto px-4 md:px-6">
        <div class="mb-6 md:mb-8">
            <a href="car-list.html"
                class="inline-flex items-center gap-2 text-sm text-white/80 hover:text-white transition-all group">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/arrow-left-white.svg"
                    class="w-3 h-3 group-hover:-translate-x-1 transition-transform">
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

<main class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <div class="col-span-1 lg:col-span-8 space-y-8">

            <!--<section class="bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-gray-50">
                    <h2 class="text-xl sm:text-2xl font-bold text-[#142A41]">Optional Extras</h2>
                    <p class="text-gray-400 text-sm mt-1">Enhance your rental experience</p>
                </div>

                <div class="divide-y divide-gray-50">
                    <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-gray-50/50 transition-colors gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#F8FAFC] flex items-center justify-center shrink-0">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/full-insurance.svg" class="w-6 h-6" alt="Shield">

                            </div>
                            <div>
                                <h3 class="font-bold text-[#142A41] text-sm sm:text-base">Full Insurance</h3>
                                <p class="text-xs text-gray-400">Zero excess coverage for complete peace of mind</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-6 border-b sm:border-none border-[#142A41]/3 pb-2 pt-3 sm:pt-0">
                            <span class="text-sm font-bold text-[#142A41]">€15/day</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-[#007AFF] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                            </label>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-gray-50/50 transition-colors gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#F8FAFC] flex items-center justify-center shrink-0">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/gps-navigation.svg" class="w-6 h-6" alt="GPS">
                            </div>
                            <div>
                                <h3 class="font-bold text-[#142A41] text-sm sm:text-base">GPS Navigation</h3>
                                <p class="text-xs text-gray-400">Portable GPS device with latest maps</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-6 border-b sm:border-none border-[#142A41]/3 pb-2 pt-3 sm:pt-0">
                            <span class="text-sm font-bold text-[#142A41]">€8/day</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-[#007AFF] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                            </label>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-gray-50/50 transition-colors gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#F8FAFC] flex items-center justify-center shrink-0">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/baby-seat.svg" class="w-6 h-6" alt="Baby Seat">
                            </div>
                            <div>
                                <h3 class="font-bold text-[#142A41] text-sm sm:text-base">Baby Seat</h3>
                                <p class="text-xs text-gray-400">Safe and comfortable child seat (0-4 years)</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-4 sm:gap-6 border-b sm:border-none border-[#142A41]/3 pb-2 pt-3 sm:pt-0">
                            <div class="flex items-center bg-[#F8FAFC] border border-gray-100 rounded-full px-2 py-1 gap-4">
                                <button class="w-8 h-8 flex items-center justify-center"><img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/minus.svg" class="opacity-50 hover:opacity-100 transition-opacity"></button>
                                <span class="text-sm font-bold text-[#142A41]">1</span>
                                <button class="w-8 h-8 flex items-center justify-center"><img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/plus.svg" class="opacity-50 hover:opacity-100 transition-opacity"></button>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-bold text-[#142A41]">€10/day</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-[#007AFF] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-gray-50/50 transition-colors gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#F8FAFC] flex items-center justify-center shrink-0">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/additional-driver.svg" class="w-6 h-6" alt="Driver">
                            </div>
                            <div>
                                <h3 class="font-bold text-[#142A41] text-sm sm:text-base">Additional Driver</h3>
                                <p class="text-xs text-gray-400">Add a second driver to your rental</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-4 sm:gap-6 border-b sm:border-none border-[#142A41]/3 pb-2 pt-3 sm:pt-0">
                            <div class="flex items-center bg-[#F8FAFC] border border-gray-100 rounded-full px-2 py-1 gap-4">
                                <button class="w-8 h-8 flex items-center justify-center"><img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/minus.svg" class="opacity-50"></button>
                                <span class="text-sm font-bold text-[#142A41]">1</span>
                                <button class="w-8 h-8 flex items-center justify-center"><img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/plus.svg" class="opacity-50"></button>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-bold text-[#142A41]">€12/day</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-[#007AFF] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-gray-50/50 transition-colors gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#F8FAFC] flex items-center justify-center shrink-0">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/wifi-hotspot.svg" class="w-6 h-6" alt="WiFi">
                            </div>
                            <div>
                                <h3 class="font-bold text-[#142A41] text-sm sm:text-base">WiFi Hotspot</h3>
                                <p class="text-xs text-gray-400">Stay connected with portable WiFi device</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-6 border-b sm:border-none border-[#142A41]/3 pb-2 pt-3 sm:pt-0">
                            <span class="text-sm font-bold text-[#142A41]">€6/day</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer"	>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-[#007AFF] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                            </label>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between hover:bg-gray-50/50 transition-colors gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#F8FAFC] flex items-center justify-center shrink-0">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/booster-seat.svg" class="w-6 h-6" alt="Booster">
                            </div>
                            <div>
                                <h3 class="font-bold text-[#142A41] text-sm sm:text-base">Booster Seat</h3>
                                <p class="text-xs text-gray-400">For children aged 4-12 years</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-4 sm:gap-6 border-b sm:border-none border-[#142A41]/3 pb-2 pt-3 sm:pt-0">
                            <div class="flex items-center bg-[#F8FAFC] border border-gray-100 rounded-full px-2 py-1 gap-4">
                                <button class="w-8 h-8 flex items-center justify-center"><img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/minus.svg" class="opacity-50"></button>
                                <span class="text-sm font-bold text-[#142A41]">1</span>
                                <button class="w-8 h-8 flex items-center justify-center"><img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/plus.svg" class="opacity-50"></button>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-bold text-[#142A41]">€8/day</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-[#007AFF] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>  -->
			
			<?php require __DIR__ . '/extra_form.php'; ?>

				 

            <section class="bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-gray-50">
                    <h2 class="text-xl sm:text-2xl font-bold text-[#142A41]">Customer Details</h2>
                    <p class="text-gray-400 text-sm mt-1">Please provide your information</p>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#142A41] ml-1">Full Name *</label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
                                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/name.svg" class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity">
                                </div>
                                <input type="text" data-booking-field name="customer_name" placeholder="John Doe" class="w-full h-14 pl-12 pr-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#142A41] ml-1">Email Address *</label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
                                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/email.svg" class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity">
                                </div>
                                <input type="email" data-booking-field name="customer_email" placeholder="john@example.com" class="w-full h-14 pl-12 pr-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#142A41] ml-1">Phone Number *</label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
                                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/phone.svg" class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity">
                                </div>
                                <input type="tel" data-booking-field name="customer_phone" placeholder="+1 234 567 890" class="w-full h-14 pl-12 pr-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#142A41] ml-1">Flight Number <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <div class="relative group">
                                <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center">
                                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/flight.svg" class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity">
                                </div>
                                <input type="text" data-booking-field  name="flight_number" placeholder="e.g., AB1234" class="w-full h-14 pl-12 pr-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all">
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#142A41] ml-1">Additional Comments <span class="text-gray-400 font-normal">(Optional)</span></label>
                        <div class="relative group">
                            <div class="absolute left-4 top-5 w-5 h-5 flex items-center justify-center">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/customer/additional-comments.svg" class="w-4 h-4 opacity-40 group-focus-within:opacity-100 transition-opacity">
                            </div>
                            <textarea data-booking-field name="comments" placeholder="Any special requests or notes..." rows="4" class="w-full pl-12 pr-4 py-4 bg-white border border-gray-100 rounded-2xl text-[#142A41] placeholder:text-gray-300 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50 transition-all resize-none"></textarea>
                        </div>
                    </div>
                </div>
            </section>


        <section class="bg-white rounded-[32px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-gray-100">
            <!-- payment state (used by JS orchestrator) -->
            <input type="radio" name="payment_ui" value="arrival" checked hidden>
            <input type="radio" name="payment_ui" value="card" hidden>

            <div class="p-8 border-b border-gray-100">
                <h2 class="text-xl font-bold text-gray-900">Payment Method</h2>
                <p class="text-gray-500 mt-1">Choose how you'd like to pay</p>
            </div>

            <div class="space-y-4 pb-2 px-0.5">
                <div id="method-arrival" onclick="selectMethod('arrival')"
                    class="payment-card cursor-pointer rounded-2xl border-2 p-4 md:p-5 transition-all border-cyan-500 bg-cyan-50/30">

                    <div class="flex flex-col sm:flex-row items-start gap-4">
                        <div class="flex items-center sm:items-start gap-4 w-full sm:w-auto">
                            <div class="method-icon p-3 rounded-xl bg-cyan-500 text-white shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                            </div>

                            <div class="sm:hidden flex-1">
                                <div class="flex justify-between items-center">
                                    <h3 class="font-bold text-gray-900">Pay on Arrival</h3>
                                    <div class="check-icon w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex-1 w-full">
                            <div class="hidden sm:flex justify-between items-center mb-1">
                                <h3 class="font-bold text-gray-900 text-lg">Pay on Arrival</h3>
                                <div class="check-icon w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                </div>
                            </div>

                            <p class="text-gray-500 text-sm mb-4 sm:mb-2">Pay when you pick up your vehicle</p>

                            <div id="arrival-info" class="p-4 bg-white/80 rounded-xl border border-cyan-100 shadow-sm">
                                <p class="text-sm font-bold text-cyan-900 mb-2">No payment required now.</p>
                                <ul class="grid grid-cols-1 gap-2 text-sm text-gray-600">
                                    <li class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 bg-cyan-400 rounded-full"></span>
                                        Credit card required for guarantee
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 bg-cyan-400 rounded-full"></span>
                                        Free cancellation anytime
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="method-card" onclick="selectMethod('card')"
                    class="payment-card cursor-pointer rounded-2xl border-2 p-4 transition-all overflow-hidden border-gray-100 hover:border-gray-200">
                    <div class="flex flex-row items-center gap-4">
                        <div class="method-icon p-3 rounded-xl bg-gray-100 text-gray-500 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-center">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-bold text-gray-900">Credit Card</h3>
                                    <span class="bg-green-100 text-green-700 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wider">5% OFF</span>
                                </div>
                                <div class="check-icon hidden w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                </div>
                            </div>
                            <p class="text-gray-500 text-sm">Secure online payment</p>
                        </div>
                    </div>
                </div>

                <!-- CREDIT CARD DETAILS (hidden by default) -->
    <div id="credit-card-form"
        class="hidden mt-6 rounded-2xl border border-gray-100 bg-white p-6 space-y-6 mx-auto mb-10 w-[80%]">

        <h4 class="text-lg font-bold text-[#142A41]">
            Credit Card Details
        </h4>

        <!-- CC Type -->
        <div class="space-y-2">
            <label class="text-sm font-bold text-[#142A41]">CC Type</label>
            <select data-booking-field
                    name="cc_type"
                    class="w-full h-12 rounded-xl border border-gray-100 bg-white px-4 text-[#142A41] focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50">
                <option value="">---</option>
                <option value="visa">Visa</option>
                <option value="mastercard">MasterCard</option>
                <option value="Maestro">Maestro</option>
                <option value="amex">American Express</option>
            </select>
        </div>

        <!-- CC Number -->
        <div class="space-y-2">
            <label class="text-sm font-bold text-[#142A41]">CC Number</label>
            <div class="relative">
                <input type="text"
                    data-booking-field
                    name="cc_number"
                    placeholder="•••• •••• •••• ••••"
                    inputmode="numeric"
                    class="w-full h-12 rounded-xl border border-gray-100 bg-gray-50 px-4 pr-12 text-[#142A41] placeholder:text-gray-400 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50">
                <span class="absolute right-4 top-1/2 -translate-y-1/2">
                    <img src="<?= INSTALL_URL ?>application/web/assets/icons/booking/card.svg"
                        class="w-12 h-12 opacity-60">
                </span>
            </div>
        </div>

        <!-- CC Code -->
        <div class="space-y-2">
            <label class="text-sm font-bold text-[#142A41]">CC Code</label>
            <input type="text"
                data-booking-field
                name="cc_cvv"
                placeholder="CVV"
                inputmode="numeric"
                class="w-full h-12 rounded-xl border border-gray-100 bg-gray-50 px-4 text-[#142A41] placeholder:text-gray-400 focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50">
        </div>

        <!-- Expiry -->
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="text-sm font-bold text-[#142A41]">Expiry Month</label>
                <select data-booking-field
                        name="cc_exp_month"
                        class="w-full h-12 rounded-xl border border-gray-100 bg-white px-4 text-[#142A41] focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50">
                    <option value="">---</option>
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?php echo sprintf('%02d', $m); ?>">
                            <?php echo sprintf('%02d', $m); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-[#142A41]">Expiry Year</label>
                <select data-booking-field
                        name="cc_exp_year"
                        class="w-full h-12 rounded-xl border border-gray-100 bg-white px-4 text-[#142A41] focus:outline-none focus:border-[#007AFF] focus:ring-4 focus:ring-blue-50/50">
                    <option value="">---</option>
                    <?php
                    $year = (int)date('Y');
                    for ($i = 0; $i <= 10; $i++):
                    ?>
                        <option value="<?php echo $year + $i; ?>">
                            <?php echo $year + $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
    </div>

            </div>
        </section>
        </div>
        <aside class="col-span-1 lg:col-span-4">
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
                                <?php echo __('group'); ?> <?php echo $tpl['type']['i18n'][$tpl['select_language']['id']]['type']; ?></span>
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
                            <img src="<?= INSTALL_URL ?>application/web/assets/icons/map-pin.svg" class="w-5 h-5">
                        </div>
                        <div>
                            <p class="text-[11px] uppercase font-bold text-gray-400 mb-0.5 tracking-tight"><?php echo __('pick_up'); ?></p>
                            <p class="text-sm font-bold text-[#142A41]"><?php echo $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location']; ?></p>
                            <div class="flex gap-3 mt-1 text-gray-500 text-[12px]">
                                <span class="flex items-center gap-1">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-3 h-3">
                                <?php echo $_POST['pickup']; ?>
                                </span>
                                <span class="flex items-center gap-1">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-3 h-3">
                                <?php echo $_POST['pickup_time']; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#F8F9FA] flex items-center justify-center shrink-0">
                            <img src="<?= INSTALL_URL ?>application/web/assets/icons/map-pin-gray.svg" class="w-5 h-5">
                        </div>
                        <div>
                            <p class="text-[11px] uppercase font-bold text-gray-400 mb-0.5 tracking-tight"><?php echo __('drop_off'); ?></p>
                            <p class="text-sm font-bold text-[#142A41]"><?php echo $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location']; ?></p>
                            <div class="flex gap-3 mt-1 text-gray-500 text-[12px]">
                                <span class="flex items-center gap-1">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/calendar.svg" class="w-3 h-3">
                                <?php echo $_POST['return']; ?>
                                </span>
                                <span class="flex items-center gap-1">
                                <img src="<?= INSTALL_URL ?>application/web/assets/icons/clock.svg" class="w-3 h-3">
                                <?php echo $_POST['return_time']; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#F8FAFC] rounded-xl py-3 text-center">
                        <span class="text-sm font-bold text-[#142A41]"><?php echo __('rental_duration'); ?> <?php echo $days.' '.($days>1?__('days'):__('day')); ?></span>
                    </div>
                </div>

                <div class="p-6 pt-0 space-y-4">
                    <div class="flex justify-between items-center text-sm text-gray-400">
                        <span>Base Price (<?php echo $days.' '.($days>1?__('days'):__('day')); ?> × <?php echo $tpl['prices']['formated_car_price']; ?>)</span>
                        <span class="font-bold text-[#142A41]">€125.00</span>
                    </div>

                    <div class="pt-4 border-t border-gray-50 flex justify-between items-end">
                        <span class="text-lg font-bold text-[#142A41]">Total</span>
                        <div class="text-right">
                            <span class="block text-2xl font-black text-[#148A96]"><?php echo $tpl['prices']['formated_total']; ?></span>
                        </div>
                    </div>

                            <!-- <a href="confirmation.html" class="block w-full text-center bg-gradient-to-r from-[#007CFF] to-[#4ADE80] text-white font-bold py-4 rounded-xl hover:opacity-90 transition-all shadow-md"> Complete Booking </a> -->
                    <!-- <button class="w-full h-14 bg-gradient-to-r from-[#007AFF] to-[#4CD964] text-white font-bold rounded-2xl shadow-lg shadow-blue-100 hover:scale-[1.02] transition-all duration-300">
                        Complete Booking
                    </button> -->
                            <button type="button" id="complete-booking-btn" class="block w-full text-center bg-gradient-to-r from-[#007CFF] to-[#4ADE80] text-white font-bold py-4 rounded-xl hover:opacity-90 transition-all shadow-md">
                            Complete Booking
                            </button>
                    <p class="text-[12px] text-center text-gray-400 px-4 mt-4">
                        By completing this booking you agree to our <br>
                        <a href="javascript:void(0)" onclick="toggleModal('terms-modal')" class="text-[#007AFF] underline hover:text-blue-700 transition-colors">
                            Terms & Conditions
                        </a>
                    </p>
                </div>
            </div>
        </aside>
    </div>
</main>



<script>
    function selectMethod(method) {

        // 0. Update backend payment state
        document.querySelectorAll('input[name="payment_ui"]').forEach(radio => {
            radio.checked = (radio.value === method);
        });

        // 1. Reset all cards
        document.querySelectorAll('.payment-card').forEach(card => {
            card.classList.remove('border-cyan-500', 'bg-cyan-50/30');
            card.classList.add('border-gray-100');

            //  FIX: hide ALL check icons (mobile + desktop)
            card.querySelectorAll('.check-icon').forEach(icon => {
                icon.classList.add('hidden');
            });

            card.querySelector('.method-icon').classList.replace('bg-cyan-500', 'bg-gray-100');
            card.querySelector('.method-icon').classList.replace('text-white', 'text-gray-500');
        });

        // 2. Activate selected card
        const activeCard = document.getElementById('method-' + method);
        activeCard.classList.add('border-cyan-500', 'bg-cyan-50/30');
        activeCard.classList.remove('border-gray-100');

        //  FIX: show ALL check icons of active card
        activeCard.querySelectorAll('.check-icon').forEach(icon => {
            icon.classList.remove('hidden');
        });

        activeCard.querySelector('.method-icon').classList.replace('bg-gray-100', 'bg-cyan-500');
        activeCard.querySelector('.method-icon').classList.replace('text-gray-500', 'text-white');

        // 3. Arrival info visibility
        const arrivalInfo = document.getElementById('arrival-info');
        if (arrivalInfo) {
            arrivalInfo.classList.toggle('hidden', method !== 'arrival');
        }

                // 4. Toggle credit card form
            const ccForm = document.getElementById('credit-card-form');
            if (ccForm) {
                ccForm.classList.toggle('hidden', method !== 'card');
            }
    }
</script>

    <!-- modal Terms & Conditions -->
<div id="terms-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="toggleModal('terms-modal')"></div>

    <div class="relative bg-white rounded-[32px] shadow-2xl w-full max-w-2xl max-h-[80vh] overflow-hidden flex flex-col animate-in fade-in zoom-in duration-300">

        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-white sticky top-0">
            <h3 class="text-xl font-bold text-slate-900">Terms & Conditions</h3>
            <button onclick="toggleModal('terms-modal')" class="p-2 hover:bg-gray-100 rounded-full transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <div class="p-8 overflow-y-auto text-slate-600 space-y-6 leading-relaxed">
            <section>
                <h4 class="font-bold text-slate-900 mb-2">1. Driver Requirements</h4>
                <p>All drivers must be at least 21 years old and hold a valid driver's license for at least 12 months. International driving permits are required for non-EU citizens.</p>
            </section>

            <section>
                <h4 class="font-bold text-slate-900 mb-2">2. Insurance Policy</h4>
                <p>Our standard rates include Collision Damage Waiver (CDW) with an excess amount. Full insurance can be purchased at the pickup desk for total peace of mind.</p>
            </section>

            <section>
                <h4 class="font-bold text-slate-900 mb-2">3. Fuel Policy</h4>
                <p>Full-to-Full: The vehicle will be delivered with a full tank and should be returned full. Otherwise, refueling charges will apply.</p>
            </section>

            <section>
                <h4 class="font-bold text-slate-900 mb-2">4. Cancellation</h4>
                <p>Free cancellation is available up to 48 hours before the rental starts. For late cancellations, a one-day rental fee may be charged.</p>
            </section>
        </div>

        <div class="p-6 border-t border-gray-100 bg-gray-50 flex justify-end">
            <button onclick="toggleModal('terms-modal')" class="px-8 py-3 bg-cyan-500 text-white font-bold rounded-2xl hover:bg-cyan-600 transition-all shadow-lg shadow-cyan-200">
                Understood
            </button>
        </div>
    </div>
</div>
    <!-- // modal Terms & Conditions -->

<script>
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden'; // lock scroll page
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto'; // unlock scroll
        }
    }

    // Close modal with the Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const modal = document.getElementById('terms-modal');
            if (!modal.classList.contains('hidden')) toggleModal('terms-modal');
        }
    });
</script>
</script>