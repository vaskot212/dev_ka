<?php
require "component/header.php";

// ---------------------------------------------------------
// Detect if we are on the general page (listing of all locations)
// ---------------------------------------------------------

// Adjust here: find a criterion that distinguishes the general page.
// Example 1: check the page's slug.
$isListingPage = false;
if (!empty($tpl["arr"]["slug"])) {
    // If the slug is crete-car-rental-locations (or whatever it is actually called)
    if ($tpl["arr"]["slug"] === "crete-car-rental-locations") {
        $isListingPage = true;
    }
}

// If you don't have a stable/available slug, alternatively you can use the heading / location label.
// e.g. if for the general page the breadcrumb name is not "Chania", "Heraklion Airport", etc. but something generic.
// Then you could do:
// $pageLocationLabel = trim($tpl['arr']['i18n'][$this->controller->tpl['select_language']['id']]['location'] ?? '');
// if ($pageLocationLabel === '' || $pageLocationLabel === 'Crete Car Rental Locations') {
//     $isListingPage = true;
// }
?>

<!-- hero & search -->
<section class="bg-gradient-to-br from-[#142A41] to-[#0F7682] pt-32 pb-32 px-6 text-center text-white relative">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-4xl md:text-5xl font-semibold mb-4">Heraklion Airport</h1>
        <p class="text-teal-50/80 mb-12">All Crete Destinations</p>

        <div class="relative z-20 -mb-58 md:-mb-54">
            <div class="w-full bg-white text-left rounded-[32px] shadow-[0_32px_64px_-15px_rgba(0,0,0,0.2)] p-6 border border-white/20">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 items-end gap-4 md:gap-6">

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-[#142A41]">Pick-up Location</label>
                        <div class="relative flex items-center bg-[#F8FAFC] border border-gray-100 rounded-xl px-3 py-2.5 h-[52px]">
                            <span class="text-[#007AFF] shrink-0 mr-2">
                                <img src="assets/icons/map-pin.svg" class="w-5 h-5">
                            </span>
                            <input type="text" placeholder="City or airport"
                                class="w-full bg-transparent outline-none text-sm font-medium text-[#142A41] placeholder:text-gray-400">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-[#142A41]">Pick-up Date & Time</label>
                        <div class="flex items-center bg-[#F8FAFC] border border-gray-100 rounded-xl px-3 py-2.5 gap-2 h-[52px]">
                            <div class="flex items-center gap-2 flex-1">
                                <img src="assets/icons/calendar.svg" class="w-5 h-5 shrink-0">
                                <input type="text" value="24/11/2025" class="bg-transparent w-full outline-none text-sm font-medium text-[#142A41]">
                            </div>
                            <div class="w-[1px] h-6 bg-gray-200"></div>
                            <div class="flex items-center gap-2 flex-1">
                                <img src="assets/icons/clock.svg" class="w-5 h-5 shrink-0">
                                <select class="bg-transparent w-full outline-none text-sm font-medium text-[#142A41] appearance-none cursor-pointer">
                                    <option>02:00 PM</option>
                                </select>
                                <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-[#142A41]">Drop-off Date & Time</label>
                        <div class="flex items-center bg-[#F8FAFC] border border-gray-100 rounded-xl px-3 py-2.5 gap-2 h-[52px]">
                            <div class="flex items-center gap-2 flex-1">
                                <img src="assets/icons/calendar.svg" class="w-5 h-5 shrink-0">
                                <input type="text" value="24/11/2025" class="bg-transparent w-full outline-none text-sm font-medium text-[#142A41]">
                            </div>
                            <div class="w-[1px] h-6 bg-gray-200"></div>
                            <div class="flex items-center gap-2 flex-1">
                                <img src="assets/icons/clock.svg" class="w-5 h-5 shrink-0">
                                <select class="bg-transparent w-full outline-none text-sm font-medium text-[#142A41] appearance-none cursor-pointer">
                                    <option>02:00 PM</option>
                                </select>
                                <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="w-full">
                        <button class="w-full bg-gradient-to-r from-[#007AFF] to-[#4CD964] text-white font-semibold rounded-xl shadow-lg shadow-blue-200 hover:scale-[1.02] transition-transform h-[52px] flex items-center justify-center">
                            Reservation
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap justify-between items-center gap-4 border-t border-gray-50 mt-2 pt-2">
                    <div class="flex items-center gap-4">
                        <div class="flex bg-[#F1F5F9] p-1 rounded-xl">
                            <button type="button" class="px-3.5 py-1 rounded-lg text-sm font-normal bg-[#148A96] text-white shadow-sm transition-all">Yes</button>
                            <button type="button" class="px-3.5 py-1 rounded-lg text-sm font-normal text-[#142A41] hover:bg-gray-200 transition-all">No</button>
                        </div>
                        <span class="text-[#142A41] text-sm font-semibold">Different drop-off location?</span>
                    </div>

                    <a href="#" class="flex items-center gap-2 text-[#007AFF] font-semibold text-sm hover:underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Manage Booking
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- //search -->

<section class="pt-48 pb-20 bg-white px-6 overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col lg:flex-row gap-12 lg:gap-20 items-center">

            <div class="w-full lg:w-1/2 space-y-6">
                <h2 class="text-4xl md:text-5xl font-semibold text-[#142A41] leading-tight">
                    Compare Cheap Car Hire From <span class="bg-gradient-to-r from-[#007AFF] via-[#108594] to-[#4CD964] bg-clip-text text-transparent">Heraklion Airport</span>
                </h2>

                <div class="space-y-4 text-gray-500 leading-relaxed text-lg">
                    <p>
                        Heraklion International Airport "Nikos Kazantzakis" (HER) is the main gateway to Crete and one of the busiest airports in Greece. Located just 5km from the city center, it's the perfect starting point for exploring the island's ancient sites, beautiful beaches, and mountain villages.
                    </p>
                    <p>
                        With Saferento, you can pick up your rental car directly at the airport terminal and start your Cretan adventure immediately. All our rentals include full insurance coverage, unlimited mileage, and 24/7 roadside assistance.
                    </p>
                </div>
            </div>

            <div class="w-full lg:w-1/2 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="p-8 bg-white border border-gray-50 rounded-[32px] shadow-[0_10px_30px_rgba(0,0,0,0.05)] hover:shadow-[0_15px_40px_rgba(0,0,0,0.1)] transition-shadow hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-cyan-50 rounded-xl flex items-center justify-center text-[#0F8B99] mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h4 class="font-semibold text-[#142A41] text-lg mb-2">Full Insurance Included</h4>
                    <p class="text-sm text-gray-400 font-medium">Zero excess, zero worries</p>
                </div>

                <div class="p-8 bg-white border border-gray-50 rounded-[32px] shadow-[0_10px_30px_rgba(0,0,0,0.05)] hover:shadow-[0_15px_40px_rgba(0,0,0,0.1)] transition-shadow hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-500 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="font-semibold text-[#142A41] text-lg mb-2">24/7 Support</h4>
                    <p class="text-sm text-gray-400 font-medium">Always here when you need us</p>
                </div>

                <div class="p-8 bg-white border border-gray-50 rounded-[32px] shadow-[0_10px_30px_rgba(0,0,0,0.05)] hover:shadow-[0_15px_40px_rgba(0,0,0,0.1)] transition-shadow hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-500 mb-6 text-xl font-semibold">$</div>
                    <h4 class="font-semibold text-[#142A41] text-lg mb-2">No Hidden Fees</h4>
                    <p class="text-sm text-gray-400 font-medium">Transparent pricing always</p>
                </div>

                <div class="p-8 bg-white border border-gray-50 rounded-[32px] shadow-[0_10px_30px_rgba(0,0,0,0.05)] hover:shadow-[0_15px_40px_rgba(0,0,0,0.1)] transition-shadow hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center text-gray-400 mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M5 3a2 2 0 00-2 2v1c0 8.284 6.716 15 15 15h1a2 2 0 002-2v-3.28a1 1 0 00-.684-.948l-4.493-1.498a1 1 0 00-1.21.502l-1.13 2.257a11.042 11.042 0 01-5.516-5.517l2.257-1.128a1 1 0 00.502-1.21L9.228 3.683A1 1 0 008.279 3H5z"></path></svg>
                    </div>
                    <h4 class="font-semibold text-[#142A41] text-lg mb-2">Free Cancellation</h4>
                    <p class="text-sm text-gray-400 font-medium">Plans change, we understand</p>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- timeline -->
 <section class="py-24 bg-[#F8FAFC]overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        <h2 class="text-3xl md:text-5xl font-semibold text-[#142A41] text-center mb-20 md:mb-32">
            How <span class="bg-gradient-to-r from-[#007AFF] via-[#108594] to-[#4CD964] bg-clip-text text-transparent">SafeRento</span> Works In <br class="hidden md:block"> Heraklion Airport
        </h2>

        <div class="relative">
            <div class="absolute left-8 md:left-1/2 top-0 bottom-0 w-px bg-gray-200 -translate-x-1/2"></div>

            <div class="space-y-16 md:space-y-24">

                <div class="relative flex items-center md:justify-start group">
                    <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-12 h-12 md:w-16 md:h-16 rounded-full bg-white shadow-lg border-4 border-white flex items-center justify-center z-10 transition-transform group-hover:scale-110">
                        <div class="w-full h-full rounded-full bg-[#007AFF] flex items-center justify-center text-white p-2">
                            <img src="assets/icons/location/airport.svg" class="w-6 h-6 md:w-8 md:h-8" alt="Arrival">
                        </div>
                    </div>

                    <div class="ml-20 md:ml-0 w-full md:w-[45%] bg-[#148A96] p-6 md:p-10 rounded-[24px] md:rounded-[32px] shadow-xl text-white flex flex-col">
                        <span class="block text-xs md:text-sm font-black uppercase tracking-[0.2em] text-[#4ADE80] mb-4 md:text-right">
                            Step 1
                        </span>

                        <h4 class="text-xl md:text-2xl font-semibold mb-2 md:text-right leading-tight">
                            Arrival-based booking
                        </h4>
                        <p class="text-sm md:text-base opacity-90 leading-relaxed md:text-right">
                            You arrive knowing everything is already arranged
                        </p>
                    </div>
                </div>

                <div class="relative flex items-center md:justify-end group">
                    <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-12 h-12 md:w-16 md:h-16 rounded-full bg-white shadow-lg border-4 border-white flex items-center justify-center z-10 transition-transform group-hover:scale-110">
                        <div class="w-full h-full rounded-full bg-[#142A41] flex items-center justify-center text-white p-2">
                            <img src="assets/icons/location/payment.svg" class="w-6 h-6 md:w-8 md:h-8" alt="Payment">
                        </div>
                    </div>

                  <div class="ml-20 md:ml-0 w-full md:w-[45%] bg-[#148A96] p-6 md:p-10 rounded-[24px] md:rounded-[32px] shadow-xl text-white flex flex-col">
                      <span class="block text-xs md:text-sm font-black uppercase tracking-[0.2em] text-[#4ADE80] mb-4 md:text-left">
                          Step 2
                      </span>

                      <div class="md:text-left">
                          <h4 class="text-xl md:text-2xl font-semibold mb-2 leading-tight">
                              Payment completed online
                          </h4>
                          <p class="text-sm md:text-base opacity-90 leading-relaxed text-blue-50/80">
                              No payments, deposits or decisions on arrival
                          </p>
                      </div>
                  </div>
                </div>

              <div class="relative flex items-center md:justify-start group">
                  <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-12 h-12 md:w-16 md:h-16 rounded-full bg-white shadow-lg border-4 border-white flex items-center justify-center z-10 transition-transform group-hover:scale-110">
                      <div class="w-full h-full rounded-full bg-[#142A41] flex items-center justify-center text-white p-2">
                          <img src="assets/icons/location/shield.svg" class="w-6 h-6 md:w-8 md:h-8" alt="Shield">
                      </div>
                  </div>

                  <div class="ml-20 md:ml-0 w-full md:w-[45%] bg-[#148A96] p-6 md:p-10 rounded-[24px] md:rounded-[32px] shadow-xl text-white flex flex-col">
                      <span class="block text-xs md:text-sm font-black uppercase tracking-[0.2em] text-[#4ADE80] mb-4 md:text-right">
                          Step 3
                      </span>
                      <div class="md:text-right">
                          <h4 class="text-xl md:text-2xl font-semibold mb-2 leading-tight">Zero exposure driving</h4>
                          <p class="text-sm md:text-base opacity-90 leading-relaxed text-blue-50/80">No deposit. No excess. No financial risk</p>
                      </div>
                  </div>
              </div>

              <div class="relative flex items-center md:justify-end group">
                  <div class="absolute left-8 md:left-1/2 -translate-x-1/2 w-12 h-12 md:w-16 md:h-16 rounded-full bg-white shadow-lg border-4 border-white flex items-center justify-center z-10 transition-transform group-hover:scale-110">
                      <div class="w-full h-full rounded-full bg-[#142A41] flex items-center justify-center text-white p-2">
                          <img src="assets/icons/location/car.svg" class="w-6 h-6 md:w-8 md:h-8" alt="Car">
                      </div>
                  </div>

                  <div class="ml-20 md:ml-0 w-full md:w-[45%] bg-[#148A96] p-6 md:p-10 rounded-[24px] md:rounded-[32px] shadow-xl text-white flex flex-col">
                      <span class="block text-xs md:text-sm font-black uppercase tracking-[0.2em] text-[#4ADE80] mb-4 md:text-left">
                          Step 4
                      </span>
                      <div class="md:text-left">
                          <h4 class="text-xl md:text-2xl font-semibold mb-2 leading-tight">Drive & return without friction</h4>
                          <p class="text-sm md:text-base opacity-90 leading-relaxed text-blue-50/80">No pressure, no last-minute checks, no stress</p>
                      </div>
                  </div>
              </div>

            </div>
        </div>
    </div>
</section>
 <!-- // timeline -->

<!-- car offers -->
 <section class="py-24 bg-white px-6">
    <div class="max-w-7xl mx-auto">

        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div class="space-y-2">
                <h2 class="text-4xl md:text-5xl font-semibold text-[#142A41]">
                    Car <span class="bg-gradient-to-r from-[#007AFF] via-[#108594] to-[#4CD964] bg-clip-text text-transparent">Rental Offers</span> At Heraklion Airport
                </h2>
                <p class="text-gray-400 font-medium">
                    Choose from our selection of vehicles available for pickup at HER airport.
                </p>
            </div>
          <div class="hidden md:flex gap-2 items-end justify-end">
          <button class="car-prev flex items-center justify-center transition-all hover:bg-gray-300 disabled:opacity-20"
                  style="width: 38px; height: 38px; border-radius: 38px; background: rgba(210, 210, 215, 0.64);">
            <svg width="11" height="14" viewBox="0 0 11 14" fill="none" class="text-[#142A41]">
              <path d="M9 2L3 7L9 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
          <button class="car-next flex items-center justify-center transition-all hover:bg-gray-300 disabled:opacity-20"
                  style="width: 38px; height: 38px; border-radius: 38px; background: rgba(210, 210, 215, 0.64);">
            <svg width="11" height="14" viewBox="0 0 11 14" fill="none" class="text-[#142A41]">
              <path d="M2 2L8 7L2 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
        </div>

        <div class="swiper cars-swiper overflow-visible pb-12">

            <div class="swiper-wrapper pb-6">

                <div class="swiper-slide">
                    <div class="bg-white flex flex-col hover:-translate-y-2 overflow-hidden transition-all duration-300 h-full"
                         style="border-radius: 16px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
                        <div class="bg-[#F8FAFC] flex items-center justify-center min-h-[200px] p-6">
                            <img src="assets/images/cars/aygo.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
                        </div>
                        <div class="px-6 pb-6 pt-4">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-[20px] font-semibold text-[#142A41]">Economy</h3>
                                    <p class="text-[#637381] text-sm">4 door</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[#637381] text-xs">From</p>
                                    <p class="text-[24px] font-semibold text-[#142A41]">25 €</p>
                                    <p class="text-[#637381] text-[10px]">per day</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 pt-5 border-t border-gray-100">
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/persons.svg" alt="persons" class="w-4 h-4"> 4
                                </div>
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/luggage.svg" alt="luggage" class="w-4 h-4"> 2
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white flex flex-col hover:-translate-y-2 overflow-hidden transition-all duration-300 h-full"
                         style="border-radius: 16px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
                        <div class="bg-[#F8FAFC] flex items-center justify-center min-h-[200px] p-6">
                            <img src="assets/images/cars/peugeot.png" alt="Economy Car" class="max-w-full h-auto object-contain">
                        </div>
                        <div class="px-6 pb-6 pt-4">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-[20px] font-semibold text-[#142A41]">Economy</h3>
                                    <p class="text-[#637381] text-sm">4 door</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[#637381] text-xs">From</p>
                                    <p class="text-[24px] font-semibold text-[#142A41]">25 €</p>
                                    <p class="text-[#637381] text-[10px]">per day</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 pt-5 border-t border-gray-100">
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/persons.svg" alt="persons" class="w-4 h-4"> 4
                                </div>
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/luggage.svg" alt="luggage" class="w-4 h-4"> 2
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white flex flex-col hover:-translate-y-2 overflow-hidden transition-all duration-300 h-full"
                         style="border-radius: 16px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
                        <div class="bg-[#F8FAFC] flex items-center justify-center min-h-[200px] p-6">
                            <img src="assets/images/cars/aygox.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
                        </div>
                        <div class="px-6 pb-6 pt-4">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-[20px] font-semibold text-[#142A41]">Economy</h3>
                                    <p class="text-[#637381] text-sm">4 door</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[#637381] text-xs">From</p>
                                    <p class="text-[24px] font-semibold text-[#142A41]">25 €</p>
                                    <p class="text-[#637381] text-[10px]">per day</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 pt-5 border-t border-gray-100">
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/persons.svg" alt="persons" class="w-4 h-4"> 4
                                </div>
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/luggage.svg" alt="luggage" class="w-4 h-4"> 2
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white flex flex-col hover:-translate-y-2 overflow-hidden transition-all duration-300 h-full"
                         style="border-radius: 16px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
                        <div class="bg-[#F8FAFC] flex items-center justify-center min-h-[200px] p-6">
                            <img src="assets/images/cars/hyundai i10.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
                        </div>
                        <div class="px-6 pb-6 pt-4">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-[20px] font-semibold text-[#142A41]">Economy</h3>
                                    <p class="text-[#637381] text-sm">4 door</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[#637381] text-xs">From</p>
                                    <p class="text-[24px] font-semibold text-[#142A41]">25 €</p>
                                    <p class="text-[#637381] text-[10px]">per day</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 pt-5 border-t border-gray-100">
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/persons.svg" alt="persons" class="w-4 h-4"> 4
                                </div>
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/luggage.svg" alt="luggage" class="w-4 h-4"> 2
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white flex flex-col hover:-translate-y-2 overflow-hidden transition-all duration-300 h-full"
                         style="border-radius: 16px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
                        <div class="bg-[#F8FAFC] flex items-center justify-center min-h-[200px] p-6">
                            <img src="assets/images/cars/panda.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
                        </div>
                        <div class="px-6 pb-6 pt-4">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-[20px] font-semibold text-[#142A41]">Economy</h3>
                                    <p class="text-[#637381] text-sm">4 door</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[#637381] text-xs">From</p>
                                    <p class="text-[24px] font-semibold text-[#142A41]">25 €</p>
                                    <p class="text-[#637381] text-[10px]">per day</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 pt-5 border-t border-gray-100">
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/persons.svg" alt="persons" class="w-4 h-4"> 4
                                </div>
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/luggage.svg" alt="luggage" class="w-4 h-4"> 2
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white flex flex-col hover:-translate-y-2 overflow-hidden transition-all duration-300 h-full"
                         style="border-radius: 16px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
                        <div class="bg-[#F8FAFC] flex items-center justify-center min-h-[200px] p-6">
                            <img src="assets/images/cars/volkswagen.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
                        </div>
                        <div class="px-6 pb-6 pt-4">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-[20px] font-semibold text-[#142A41]">Economy</h3>
                                    <p class="text-[#637381] text-sm">4 door</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[#637381] text-xs">From</p>
                                    <p class="text-[24px] font-semibold text-[#142A41]">25 €</p>
                                    <p class="text-[#637381] text-[10px]">per day</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 pt-5 border-t border-gray-100">
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/persons.svg" alt="persons" class="w-4 h-4"> 4
                                </div>
                                <div class="bg-[#F1F5F9] flex gap-2 items-center px-4 py-2 rounded-xl text-[#142A41] font-semibold text-xs">
                                    <img src="assets/icons/luggage.svg" alt="luggage" class="w-4 h-4"> 2
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- //car offers -->

<!-- what to expect -->
 <section class="py-24 bg-[#F8FAFC] px-6">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl md:text-5xl font-semibold text-[#142A41] text-center mb-16">
            Your First Drive: <span class="bg-gradient-to-r from-[#007AFF] via-[#108594] to-[#4CD964] bg-clip-text text-transparent">What To Expect</span>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <div class="bg-white p-8 md:p-12 rounded-[32px] shadow-sm border border-gray-100 flex flex-col h-full">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-12 h-12 bg-[#E8F5E9] rounded-full flex items-center justify-center text-[#4CAF50]">
                        <img src="assets/icons/location/what-helps.svg">
                    </div>
                    <h3 class="text-2xl font-semibold text-[#142A41]">What helps</h3>
                </div>

                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/check.svg">
                        <span class="text-[#637381] leading-relaxed">Roads around Heraklion are well-maintained</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/check.svg">
                        <span class="text-[#637381] leading-relaxed">GPS works reliably throughout the island</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/check.svg">
                        <span class="text-[#637381] leading-relaxed">Fuel stations are widely available</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/check.svg">
                        <span class="text-[#637381] leading-relaxed">Beach parking is usually free or low-cost</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/check.svg">
                        <span class="text-[#637381] leading-relaxed">Mountain roads offer stunning views</span>
                    </li>
                </ul>
            </div>

            <div class="bg-white p-8 md:p-12 rounded-[32px] shadow-sm border border-gray-100 flex flex-col h-full">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-12 h-12 bg-[#FFF3E0] rounded-full flex items-center justify-center text-[#FF9800]">
                        <img src="assets/icons/location/careful.svg">
                    </div>
                    <h3 class="text-2xl font-semibold text-[#142A41]">Be careful with</h3>
                </div>

                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/warning.svg">
                        <span class="text-[#637381] leading-relaxed">Narrow streets in old towns and villages</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/warning.svg">
                        <span class="text-[#637381] leading-relaxed">Occasional livestock on rural roads</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/warning.svg">
                        <span class="text-[#637381] leading-relaxed">Limited parking in Heraklion city center</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/warning.svg">
                        <span class="text-[#637381] leading-relaxed">Mountain roads can have sharp turns</span>
                    </li>
                    <li class="flex items-start gap-4">
                        <img src="assets/icons/location/warning.svg">
                        <span class="text-[#637381] leading-relaxed">Some beaches have unpaved access roads</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>
<!-- //what to expect -->


<!-- FAQs -->
 <section class="py-24 bg-white px-6">
    <div class="max-w-7xl mx-auto">
        <div class="mb-12">
            <span class="text-[#148A96] font-semibold uppercase tracking-widest text-sm block mb-2">FAQ</span>
            <h2 class="text-3xl md:text-5xl font-semibold text-[#142A41]">
                Frequently Asked <span class="bg-gradient-to-r from-[#007AFF] via-[#108594] to-[#4CD964] bg-clip-text text-transparent">Questions</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">

            <div class="space-y-4">
                <div class="faq-item group flex flex-col p-4 bg-[#F8F9FA] rounded-[20px] cursor-pointer transition-all hover:bg-[#F1F3F5]" onclick="toggleFaq(this)">
                    <div class="flex items-center justify-between w-full">
                        <span class="text-[#142A41] font-semibold text-base md:text-lg pr-4 leading-snug">What brands and models do you deliver?</span>
                        <div class="faq-icon flex-shrink-0 w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-[#148A96] transition-transform duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <div class="pt-4 text-[#637381] leading-relaxed">
                            We offer a wide range of vehicles including economy, SUVs, and luxury models from top brands like Hyundai, Fiat, and Mercedes-Benz.
                        </div>
                    </div>
                </div>

                <div class="faq-item group flex flex-col p-4 bg-[#F8F9FA] rounded-[20px] cursor-pointer transition-all hover:bg-[#F1F3F5]" onclick="toggleFaq(this)">
                    <div class="flex items-center justify-between w-full">
                        <span class="text-[#142A41] font-semibold text-base md:text-lg pr-4 leading-snug">Can I trade in my current vehicle?</span>
                        <div class="faq-icon flex-shrink-0 w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-[#148A96] transition-transform duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <div class="pt-4 text-[#637381] leading-relaxed text-sm">
                            Yes, we offer competitive trade-in values for your current car.
                        </div>
                    </div>
                </div>

                </div>

            <div class="space-y-4">
                <div class="faq-item group flex flex-col p-4 bg-[#F8F9FA] rounded-[20px] cursor-pointer transition-all hover:bg-[#F1F3F5]" onclick="toggleFaq(this)">
                    <div class="flex items-center justify-between w-full">
                        <span class="text-[#142A41] font-semibold text-base md:text-lg pr-4 leading-snug">What's included in the white-glove delivery?</span>
                        <div class="faq-icon flex-shrink-0 w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-[#148A96] transition-transform duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <div class="pt-4 text-[#637381] leading-relaxed text-sm">
                            Our white-glove service includes full car orientation, paperwork handling, and delivery to your exact location.
                        </div>
                    </div>
                </div>

                <div class="faq-item group flex flex-col p-4 bg-[#F8F9FA] rounded-[20px] cursor-pointer transition-all hover:bg-[#F1F3F5]" onclick="toggleFaq(this)">
                    <div class="flex items-center justify-between w-full">
                        <span class="text-[#142A41] font-semibold text-base md:text-lg pr-4 leading-snug">What documents do I need at pickup?</span>
                        <div class="faq-icon flex-shrink-0 w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-[#148A96] transition-transform duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                        <div class="pt-4 text-[#637381] leading-relaxed text-sm">
                            You'll need a valid driver's license, ID/Passport, and the payment method used for the booking.
                        </div>
                    </div>
                </div>

                </div>

        </div>
    </div>
</section>
<!-- //FAQs -->

<!-- driving distances -->
 <section class="py-24 bg-[#F8FAFC] px-6">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl md:text-5xl font-semibold text-[#142A41] text-center mb-16">
            Driving <span class="bg-gradient-to-r from-[#007AFF] via-[#108594] to-[#4CD964] bg-clip-text text-transparent">Distances</span> From Heraklion Airport
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="bg-white p-8 rounded-[32px] shadow-sm border border-gray-100 flex flex-col h-full">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-[#E8F5E9] rounded-full flex items-center justify-center text-[#4CAF50]">
                        <img src="assets/icons/location/near.svg">
                    </div>
                    <h3 class="font-semibold text-[#142A41] text-lg">Near (up to 15 min)</h3>
                </div>

                <ul class="space-y-3">
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Heraklion City</span>
                        <span class="font-semibold text-[#142A41]">10 min</span>
                    </li>
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Local beaches</span>
                        <span class="font-semibold text-[#142A41]">15 min</span>
                    </li>
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Ammoudara Beach</span>
                        <span class="font-semibold text-[#142A41]">12 min</span>
                    </li>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-[32px] shadow-sm border border-gray-100 flex flex-col h-full">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-[#E0F2F1] rounded-full flex items-center justify-center text-[#009688]">
                        <img src="assets/icons/location/mid.svg">
                    </div>
                    <h3 class="font-semibold text-[#142A41] text-lg">Mid-range (20-45 min)</h3>
                </div>

                <ul class="space-y-3">
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Knossos Palace</span>
                        <span class="font-semibold text-[#142A41]">20 min</span>
                    </li>
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Hersonissos</span>
                        <span class="font-semibold text-[#142A41]">30 min</span>
                    </li>
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Malia</span>
                        <span class="font-semibold text-[#142A41]">35 min</span>
                    </li>
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Agios Nikolaos</span>
                        <span class="font-semibold text-[#142A41]">45 min</span>
                    </li>
                </ul>
            </div>

            <div class="bg-white p-8 rounded-[32px] shadow-sm border border-gray-100 flex flex-col h-full">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 bg-[#FFF3E0] rounded-full flex items-center justify-center text-[#FF9800]">
                        <img src="assets/icons/location/farther.svg">
                    </div>
                    <h3 class="font-semibold text-[#142A41] text-lg">Farther (60+ min)</h3>
                </div>

                <ul class="space-y-3">
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Rethymno</span>
                        <span class="font-semibold text-[#142A41]">1h 15min</span>
                    </li>
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Chania</span>
                        <span class="font-semibold text-[#142A41]">2h</span>
                    </li>
                    <li class="flex justify-between items-center text-[#637381]">
                        <span class="flex items-center gap-2"><img src="assets/icons/location/mappin.svg"> Elafonisi Beach</span>
                        <span class="font-semibold text-[#142A41]">3h</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>
<!-- //driving distances -->

<!-- top destinations section start -->
<section class="py-16 lg:py-24 bg-[#ffffff]">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="flex justify-between items-end mb-12">
      <div>
        <h2 class="text-3xl lg:text-[40px] font-semibold text-[#142A41] tracking-tight mb-4">
          Top Car Rental <span class="bg-gradient-to-r from-[#007AFF] to-[#4CD964] bg-clip-text text-transparent">Destinations</span>
        </h2>
        <p class="text-[#637381] text-lg max-w-xl">
          Pick up and drop off at over 200 convenient locations in major Car Rental Destinations.
        </p>
      </div>

      <div class="hidden md:flex gap-2 mb-2">
        <button class="dest-prev flex items-center justify-center transition-all hover:bg-gray-300 disabled:opacity-20"
                style="width: 38px; height: 38px; border-radius: 38px; background: rgba(210, 210, 215, 0.64);">
          <svg width="11" height="14" viewBox="0 0 11 14" fill="none" class="text-[#142A41]">
            <path d="M9 2L3 7L9 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
        <button class="dest-next flex items-center justify-center transition-all hover:bg-gray-300 disabled:opacity-20"
                style="width: 38px; height: 38px; border-radius: 38px; background: rgba(210, 210, 215, 0.64);">
          <svg width="11" height="14" viewBox="0 0 11 14" fill="none" class="text-[#142A41]">
            <path d="M2 2L8 7L2 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
      </div>
    </div>

    <div class="swiper destination-swiper overflow-visible pb-12">
      <div class="swiper-wrapper">

        <div class="swiper-slide">
          <div class="group relative w-full h-[375px] overflow-hidden bg-gray-200" style="border-radius: 10px;">
            <img src="assets/images/destinations/heraklion-airport.jpg" alt="Heraklion Airport" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-semibold leading-tight mb-2">Heraklion Airport</h3>
              <a href="#" class="flex items-center gap-2 text-white/90 text-[16px] font-medium group/link">
                <span>More Info</span>
                <svg class="w-5 h-5 transition-transform duration-300 group-hover/link:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                  <path d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
              </a>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="group relative w-full h-[375px] overflow-hidden bg-gray-200" style="border-radius: 10px;">
            <img src="assets/images/destinations/chania-airport.jpg" alt="Chania Airport" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-semibold leading-tight mb-2">Chania Airport</h3>
              <a href="#" class="flex items-center gap-2 text-white/90 text-[16px] font-medium group/link">
                <span>More Info</span>
                <svg class="w-5 h-5 transition-transform duration-300 group-hover/link:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                  <path d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
              </a>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="group relative w-full h-[375px] overflow-hidden bg-gray-200" style="border-radius: 10px;">
            <img src="assets/images/destinations/rethymno-city.jpg" alt="Rethymno" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-semibold leading-tight mb-2">Rethymno</h3>
              <a href="#" class="flex items-center gap-2 text-white/90 text-[16px] font-medium group/link">
                <span>More Info</span>
                <svg class="w-5 h-5 transition-transform duration-300 group-hover/link:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                  <path d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
              </a>
            </div>
          </div>
        </div>

        <div class="swiper-slide">
          <div class="group relative w-full h-[375px] overflow-hidden bg-gray-200" style="border-radius: 10px;">
            <img src="assets/images/destinations/rhodes.jpg" alt="Rhodes" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-semibold leading-tight mb-2">Rhodes</h3>
              <a href="#" class="flex items-center gap-2 text-white/90 text-[16px] font-medium group/link">
                <span>More Info</span>
                <svg class="w-5 h-5 transition-transform duration-300 group-hover/link:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                  <path d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
              </a>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="group relative w-full h-[375px] overflow-hidden bg-gray-200" style="border-radius: 10px;">
            <img src="assets/images/destinations/rhodes.jpg" alt="Rhodes" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-semibold leading-tight mb-2">Rhodes</h3>
              <a href="#" class="flex items-center gap-2 text-white/90 text-[16px] font-medium group/link">
                <span>More Info</span>
                <svg class="w-5 h-5 transition-transform duration-300 group-hover/link:translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                  <path d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>
<!-- top destinations section start -->


<script>
  // swipper
document.addEventListener('DOMContentLoaded', function () {
    const carsSwiper = new Swiper(".cars-swiper", {
        slidesPerView: 1.2,
        spaceBetween: 20,
        centeredSlides: false,
        grabCursor: true,
        // Important: watchOverflow disables arrows when don't needed
        watchOverflow: true,
        navigation: {
            nextEl: ".car-next",
            prevEl: ".car-prev",
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 24
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 24
            }
        },
    });
});
// destination slider
  document.addEventListener('DOMContentLoaded', function () {
    const destinationSwiper = new Swiper(".destination-swiper", {
      slidesPerView: 1.2,      // Shows a bit of the next slide so users know it's scrollable
      spaceBetween: 20,
      centeredSlides: false,
      navigation: {
        nextEl: ".dest-next",
        prevEl: ".dest-prev",
      },
      breakpoints: {
        640: { slidesPerView: 2, spaceBetween: 24 },
        1024: { slidesPerView: 4, spaceBetween: 24 } // 4 cards in desktop
      },
    });
  });
</script>
<script>
  function toggleFaq(element) {
    const answer = element.querySelector('.faq-answer');
    const icon = element.querySelector('.faq-icon');

    if (answer.style.maxHeight && answer.style.maxHeight !== '0px') {
        answer.style.maxHeight = '0px';
        icon.style.transform = 'rotate(0deg)';
    } else {
        answer.style.maxHeight = answer.scrollHeight + 'px';
        icon.style.transform = 'rotate(180deg)';
    }
}
</script>
