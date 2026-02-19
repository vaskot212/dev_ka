<?php
require 'component/header.php';
?>
<!-- hero section -->
<section class="relative w-full h-[calc(100vh-80px)] min-h-[700px] flex items-center justify-center overflow-visible z-50">

  <div class="absolute inset-0 z-0">
    <img src="<?= INSTALL_URL ?>application/web/assets/images/hero-car.webp" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-b from-white/70 via-white/40 to-transparent z-0"></div>
  </div>

  <div class="relative z-10 w-full max-w-[1280px] mx-auto flex flex-col items-center gap-12">

<div class="text-center px-4 w-full">
  <h1 class="text-4xl md:text-6xl lg:text-[72px] font-semibold tracking-tight text-[#142A41] leading-tight">
    <?php echo __("homepage_h1"); ?>
    <span class="bg-gradient-to-r from-[#007AFF] via-[#108594] to-[#4CD964] bg-clip-text text-transparent inline-block">
      the safe way
    </span>
  </h1>

  <p class="text-base md:text-xl lg:text-[22px] text-[#142A41] font-normal max-w-[850px] mx-auto leading-relaxed opacity-90 leading-0.5 leading-tight">
    <?php echo __("hero_subtitle"); ?>
  </p>
</div>

<!-- search -->
<?php require 'component/search_form.php';

?>
<!-- //search -->
  </div>
</section>
        <!-- content begin -->
        <div class="no-bottom no-top" id="content">	
            <div id="top"></div>
<!-- Why Choose  -->
<section class="py-16 lg:py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="text-center mb-16">
      <h2 class="text-3xl lg:text-[48px] font-bold text-[#142A41] mb-4 tracking-tight">
        <?php echo __("why_choose_saferento").''; ?> <span class="bg-gradient-to-r from-[#007AFF] via-[#108594] to-[#4CD964] bg-clip-text text-transparent">Saferento</span>?
      </h2>
      <p class="text-[#637381] text-lg max-w-2xl mx-auto">
        <?php echo __("why_choose_subtitle"); ?>
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

      <div class="flex flex-col items-start self-stretch bg-white transition-transform hover:-translate-y-1"
           style="padding: 24.6px 24.6px 24.6px 24.6px; gap: 41px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-12 h-12 bg-[#F4F6F8] rounded-lg flex items-center justify-center text-[#108594]">
        <img src="<?= INSTALL_URL ?>application/web/assets/icons/shield-check.svg" class="w-6 h-6">
        </div>
        <div>
          <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("why_choose_title_1"); ?></h3>
          <p class="text-[#637381] leading-relaxed text-[15px]"><?php echo __("why_choose_text_1"); ?></p>
        </div>
      </div>

      <div class="flex flex-col items-start self-stretch bg-white transition-transform hover:-translate-y-1"
           style="padding: 24.6px 24.6px 24.6px 24.6px; gap: 41px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-12 h-12 bg-[#F4F6F8] rounded-lg flex items-center justify-center text-[#108594]">
          <img src="<?= INSTALL_URL ?>application/web/assets/icons/full-trans.svg" class="w-6 h-6">
        </div>
        <div>
          <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("why_choose_title_2"); ?></h3>
          <p class="text-[#637381] leading-relaxed text-[15px]"><?php echo __("why_choose_text_2"); ?></p>
        </div>
      </div>

      <div class="flex flex-col items-start self-stretch bg-white transition-transform hover:-translate-y-1"
           style="padding: 24.6px 24.6px 24.6px 24.6px; gap: 41px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-12 h-12 bg-[#F4F6F8] rounded-lg flex items-center justify-center text-[#108594]">
         <img src="<?= INSTALL_URL ?>application/web/assets/icons/fair-price.svg" class="w-6 h-6">
        </div>
        <div>
          <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("why_choose_title_3"); ?></h3>
          <p class="text-[#637381] leading-relaxed text-[15px]"><?php echo __("why_choose_text_3"); ?></p>
        </div>
      </div>

      <div class="flex flex-col items-start self-stretch bg-white transition-transform hover:-translate-y-1"
           style="padding: 24.6px 24.6px 24.6px 24.6px; gap: 41px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-12 h-12 bg-[#F4F6F8] rounded-lg flex items-center justify-center text-[#108594]">
          <img src="<?= INSTALL_URL ?>application/web/assets/icons/flexible-bookings.svg" class="w-6 h-6">
        </div>
        <div>
          <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("why_choose_title_4"); ?></h3>
          <p class="text-[#637381] leading-relaxed text-[15px]"><?php echo __("why_choose_text_4"); ?></p>
        </div>
      </div>

      <div class="flex flex-col items-start self-stretch bg-white transition-transform hover:-translate-y-1"
           style="padding: 24.6px 24.6px 24.6px 24.6px; gap: 41px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-12 h-12 bg-[#F4F6F8] rounded-lg flex items-center justify-center text-[#108594]">
          <img src="<?= INSTALL_URL ?>application/web/assets/icons/quality-vehicles.svg" class="w-6 h-6">
        </div>
        <div>
          <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("why_choose_title_5"); ?></h3>
          <p class="text-[#637381] leading-relaxed text-[15px]"><?php echo __("why_choose_text_5"); ?></p></p>
        </div>
      </div>

      <div class="flex flex-col items-start self-stretch bg-white transition-transform hover:-translate-y-1"
           style="padding: 24.6px 24.6px 24.6px 24.6px; gap: 41px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-12 h-12 bg-[#F4F6F8] rounded-lg flex items-center justify-center text-[#108594]">
          <img src="<?= INSTALL_URL ?>application/web/assets/icons/247-support.svg" class="w-6 h-6">
        </div>
        <div>
          <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("why_choose_title_6"); ?></h3>
          <p class="text-[#637381] leading-relaxed text-[15px]"><?php echo __("why_choose_text_6"); ?></p></p>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- // why choose -->

<!-- how it works section -->
 <section class="py-16 lg:py-24 bg-[#F8FAFB]">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="text-center mb-16">
      <h2 class="text-3xl lg:text-[48px] font-bold text-[#142A41] mb-4 tracking-tight">
        <?php echo __("how_it_works_a").' ';?><span class="bg-gradient-to-r from-[#007AFF] to-[#4CD964] bg-clip-text text-transparent"><?php echo __("how_it_works_b"); ?></span>
      </h2>
      <p class="text-[#637381] text-lg max-w-2xl mx-auto">
        <?php echo __("how_it_works_subtitle"); ?>
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

      <div class="flex flex-col items-center text-center bg-white transition-transform hover:-translate-y-1"
           style="padding: 40px 24px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-[64px] h-[64px] bg-[#E3F2FF] rounded-full flex items-center justify-center text-[#007AFF] mb-6">
            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11.943 20.6468C16.7441 20.6468 20.6361 16.7548 20.6361 11.9538C20.6361 7.15275 16.7441 3.26074 11.943 3.26074C7.142 3.26074 3.25 7.15275 3.25 11.9538C3.25 16.7548 7.142 20.6468 11.943 20.6468Z" stroke="#017AFF" stroke-width="2.17326" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M22.8131 22.82L18.1406 18.1475" stroke="#017AFF" stroke-width="2.17326" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

        </div>
        <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("how_it_works_title1"); ?></h3>
        <p class="text-[#637381] text-sm leading-relaxed"><?php echo __("how_it_works_text1"); ?></p>
      </div>

      <div class="flex flex-col items-center text-center bg-white transition-transform hover:-translate-y-1"
           style="padding: 40px 24px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-[64px] h-[64px] bg-[#E3F2FF] rounded-full flex items-center justify-center text-[#007AFF] mb-6">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("how_it_works_title2"); ?></h3>
        <p class="text-[#637381] text-sm leading-relaxed"><?php echo __("how_it_works_text2"); ?></p>
      </div>

      <div class="flex flex-col items-center text-center bg-white transition-transform hover:-translate-y-1"
           style="padding: 40px 24px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-[64px] h-[64px] bg-[#E3F2FF] rounded-full flex items-center justify-center text-[#007AFF] mb-6">
          <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M23.6935 10.8671C24.1897 13.3026 23.8361 15.8346 22.6914 18.0408C21.5468 20.2471 19.6804 21.9943 17.4035 22.991C15.1266 23.9877 12.5769 24.1738 10.1794 23.5181C7.78195 22.8624 5.68173 21.4046 4.229 19.3879C2.77627 17.3711 2.05883 14.9173 2.19634 12.4356C2.33384 9.95387 3.31797 7.59432 4.98461 5.7504C6.65125 3.90647 8.89966 2.68964 11.3549 2.30283C13.8101 1.91601 16.3237 2.38259 18.4766 3.62476" stroke="#017AFF" stroke-width="2.17326" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9.78125 11.9531L13.0411 15.213L23.9074 4.34668" stroke="#017AFF" stroke-width="2.17326" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

        </div>
        <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("how_it_works_title3"); ?></h3></h3>
        <p class="text-[#637381] text-sm leading-relaxed"><?php echo __("how_it_works_text3"); ?></p>
      </div>

      <div class="flex flex-col items-center text-center bg-white transition-transform hover:-translate-y-1"
           style="padding: 40px 24px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        <div class="w-[64px] h-[64px] bg-[#E3F2FF] rounded-full flex items-center justify-center text-[#007AFF] mb-6">
          <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M20.668 18.4732H22.8413C23.4932 18.4732 23.9279 18.0386 23.9279 17.3866V14.1267C23.9279 13.1487 23.1673 12.2794 22.298 12.0621C20.342 11.5188 17.4081 10.8668 17.4081 10.8668C17.4081 10.8668 15.9955 9.34554 15.0175 8.36757C14.4742 7.93292 13.8222 7.60693 13.0616 7.60693H5.4552C4.80322 7.60693 4.25991 8.04159 3.93392 8.5849L2.41264 11.7361C2.26875 12.1558 2.19531 12.5964 2.19531 13.0401V17.3866C2.19531 18.0386 2.62996 18.4732 3.28194 18.4732H5.4552" stroke="#017AFF" stroke-width="2.17326" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M7.61076 20.6463C8.81102 20.6463 9.78402 19.6733 9.78402 18.4731C9.78402 17.2728 8.81102 16.2998 7.61076 16.2998C6.4105 16.2998 5.4375 17.2728 5.4375 18.4731C5.4375 19.6733 6.4105 20.6463 7.61076 20.6463Z" stroke="#017AFF" stroke-width="2.17326" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M9.78906 18.4731H16.3088" stroke="#017AFF" stroke-width="2.17326" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M18.4779 20.6463C19.6782 20.6463 20.6512 19.6733 20.6512 18.4731C20.6512 17.2728 19.6782 16.2998 18.4779 16.2998C17.2777 16.2998 16.3047 17.2728 16.3047 18.4731C16.3047 19.6733 17.2777 20.6463 18.4779 20.6463Z" stroke="#017AFF" stroke-width="2.17326" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>


        </div>
        <h3 class="text-[20px] font-bold text-[#142A41] mb-2"><?php echo __("how_it_works_title4"); ?></h3>
        <p class="text-[#637381] text-sm leading-relaxed"><?php echo __("how_it_works_text4"); ?></p>
      </div>

    </div>
  </div>
</section>
<!-- end how it works section -->

<!-- popular cars section -->
<section class="py-16 lg:py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="mb-12">
      <h2 class="text-3xl lg:text-[40px] font-bold text-[#142A41] tracking-tight">
        Popular <span class="bg-gradient-to-r from-[#007AFF] to-[#4CD964] bg-clip-text text-transparent">Rental Car</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">

<!-- single car card start -->
       <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform"
           style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

        <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
          <img src="<?= INSTALL_URL ?>application/web/assets/images/cars/aygo.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
        </div>

        <div class="px-6 pb-6 pt-2">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-[18px] font-bold text-[#142A41]">Economy</h3>
              <p class="text-[#637381] text-xs">4 door</p>
            </div>
            <div class="text-right">
              <p class="text-[#637381] text-xs">From</p>
              <p class="text-[22px] font-bold text-[#142A41]">25 €</p>
              <p class="text-[#637381] text-[10px]">per day</p>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="persons">
              4
            </div>
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="luggage">
              2
            </div>
          </div>
        </div>
      </div>
<!-- single car card end -->

<!-- single car card start -->
       <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform"
           style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

        <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
          <img src="<?= INSTALL_URL ?>application/web/assets/images/cars/peugeot.png" alt="Economy Car" class="max-w-full h-auto object-contain">
        </div>

        <div class="px-6 pb-6 pt-2">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-[18px] font-bold text-[#142A41]">Economy</h3>
              <p class="text-[#637381] text-xs">4 door</p>
            </div>
            <div class="text-right">
              <p class="text-[#637381] text-xs">From</p>
              <p class="text-[22px] font-bold text-[#142A41]">25 €</p>
              <p class="text-[#637381] text-[10px]">per day</p>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="persons">
              4
            </div>
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="luggage">
              2
            </div>
          </div>
        </div>
      </div>
<!-- single car card end -->

<!-- single car card start -->
       <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform"
           style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

        <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
          <img src="<?= INSTALL_URL ?>application/web/assets/images/cars/alto.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
        </div>

        <div class="px-6 pb-6 pt-2">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-[18px] font-bold text-[#142A41]">Economy</h3>
              <p class="text-[#637381] text-xs">4 door</p>
            </div>
            <div class="text-right">
              <p class="text-[#637381] text-xs">From</p>
              <p class="text-[22px] font-bold text-[#142A41]">25 €</p>
              <p class="text-[#637381] text-[10px]">per day</p>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="persons">
              4
            </div>
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="luggage">
              2
            </div>
          </div>
        </div>
      </div>
<!-- single car card end -->

<!-- single car card start -->
       <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform"
           style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

        <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
          <img src="<?= INSTALL_URL ?>application/web/assets/images/cars/volkswagen.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
        </div>

        <div class="px-6 pb-6 pt-2">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-[18px] font-bold text-[#142A41]">Economy</h3>
              <p class="text-[#637381] text-xs">4 door</p>
            </div>
            <div class="text-right">
              <p class="text-[#637381] text-xs">From</p>
              <p class="text-[22px] font-bold text-[#142A41]">25 €</p>
              <p class="text-[#637381] text-[10px]">per day</p>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="persons">
              4
            </div>
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="luggage">
              2
            </div>
          </div>
        </div>
      </div>
<!-- single car card end -->

<!-- single car card start -->
       <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform"
           style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

        <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
          <img src="<?= INSTALL_URL ?>application/web/assets/images/cars/aygox.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
        </div>

        <div class="px-6 pb-6 pt-2">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-[18px] font-bold text-[#142A41]">Economy</h3>
              <p class="text-[#637381] text-xs">4 door</p>
            </div>
            <div class="text-right">
              <p class="text-[#637381] text-xs">From</p>
              <p class="text-[22px] font-bold text-[#142A41]">25 €</p>
              <p class="text-[#637381] text-[10px]">per day</p>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="persons">
              4
            </div>
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="luggage">
              2
            </div>
          </div>
        </div>
      </div>
<!-- single car card end -->

<!-- single car card start -->
       <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform"
           style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

        <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
          <img src="<?= INSTALL_URL ?>application/web/assets/images/cars/fiat500.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
        </div>

        <div class="px-6 pb-6 pt-2">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-[18px] font-bold text-[#142A41]">Economy</h3>
              <p class="text-[#637381] text-xs">4 door</p>
            </div>
            <div class="text-right">
              <p class="text-[#637381] text-xs">From</p>
              <p class="text-[22px] font-bold text-[#142A41]">25 €</p>
              <p class="text-[#637381] text-[10px]">per day</p>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="persons">
              4
            </div>
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="luggage">
              2
            </div>
          </div>
        </div>
      </div>
<!-- single car card end -->


<!-- single car card start -->
       <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform"
           style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

        <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
          <img src="<?= INSTALL_URL ?>application/web/assets/images/cars/panda.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
        </div>

        <div class="px-6 pb-6 pt-2">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-[18px] font-bold text-[#142A41]">Economy</h3>
              <p class="text-[#637381] text-xs">4 door</p>
            </div>
            <div class="text-right">
              <p class="text-[#637381] text-xs">From</p>
              <p class="text-[22px] font-bold text-[#142A41]">25 €</p>
              <p class="text-[#637381] text-[10px]">per day</p>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="persons">
              4
            </div>
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="luggage">
              2
            </div>
          </div>
        </div>
      </div>
<!-- single car card end -->


<!-- single car card start -->
       <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform"
           style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

        <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
          <img src="<?= INSTALL_URL ?>application/web/assets/images/cars/hyundaii10.webp" alt="Economy Car" class="max-w-full h-auto object-contain">
        </div>

        <div class="px-6 pb-6 pt-2">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-[18px] font-bold text-[#142A41]">Economy</h3>
              <p class="text-[#637381] text-xs">4 door</p>
            </div>
            <div class="text-right">
              <p class="text-[#637381] text-xs">From</p>
              <p class="text-[22px] font-bold text-[#142A41]">25 €</p>
              <p class="text-[#637381] text-[10px]">per day</p>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="persons">
              4
            </div>
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="luggage">
              2
            </div>
          </div>
        </div>
      </div>
<!-- single car card end -->
      </div>



    <div class="flex justify-center">
      <button class="flex items-center gap-2 px-8 py-4 rounded-full font-bold text-white bg-gradient-to-r from-[#007AFF] to-[#4CD964] shadow-lg hover:opacity-90 transition-all">
        View All Vehicles
        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" stroke-width="2" /></svg>
        </div>
      </button>
    </div>

  </div>
</section>
<!-- popular cars section end -->

<!-- top destinations section start -->
<section class="py-16 lg:py-24 bg-[#F8FAFB]">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="flex justify-between items-end mb-12">
      <div>
        <h2 class="text-3xl lg:text-[40px] font-bold text-[#142A41] tracking-tight mb-4">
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
            <img src="<?= INSTALL_URL ?>application/web/assets/images/destinations/heraklion-airport.jpg" alt="Heraklion Airport" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-bold leading-tight mb-2">Heraklion Airport</h3>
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
            <img src="<?= INSTALL_URL ?>application/web/assets/images/destinations/chania-airport.jpg" alt="Chania Airport" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-bold leading-tight mb-2">Chania Airport</h3>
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
            <img src="<?= INSTALL_URL ?>application/web/assets/images/destinations/rethymno-city.jpg" alt="Rethymno" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-bold leading-tight mb-2">Rethymno</h3>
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
            <img src="<?= INSTALL_URL ?>application/web/assets/images/destinations/rhodes.jpg" alt="Rhodes" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-bold leading-tight mb-2">Rhodes</h3>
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
            <img src="<?= INSTALL_URL ?>application/web/assets/images/destinations/rhodes.jpg" alt="Rhodes" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            <div class="absolute inset-0" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0) 100%);"></div>
            <div class="absolute bottom-0 left-0 p-8 w-full">
              <h3 class="text-white text-[24px] font-bold leading-tight mb-2">Rhodes</h3>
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


<section class="py-16 lg:py-24 bg-[#F8FAFB]">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="text-center mb-16">
      <h2 class="text-3xl lg:text-[48px] font-bold text-[#142A41] mb-4 tracking-tight">
        Top Car Rental <span class="bg-gradient-to-r from-[#007AFF] to-[#4CD964] bg-clip-text text-transparent">Destinations</span>
      </h2>
      <p class="text-[#637381] text-lg max-w-2xl mx-auto">
        Pick up and drop off at over 200 convenient locations in major Car Rental Destinations.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

      <?php 
      // Array με τους προορισμούς για να μην γράφεις 12 φορές το ίδιο HTML
      $top_destinations = [
          ['name' => 'Heraklion Airport', 'url' => '#'],
          ['name' => 'Chania Airport', 'url' => '#'],
          ['name' => 'Rhodes Airport', 'url' => '#'],
          ['name' => 'Rethymno City', 'url' => '#'],
          ['name' => 'Heraklion Port', 'url' => '#'],
          ['name' => 'Chania Port', 'url' => '#'],
          ['name' => 'Hersonissos', 'url' => '#'],
          ['name' => 'Agia Pelagia', 'url' => '#'],
          ['name' => 'Faliraki Rhodes', 'url' => '#'],
          ['name' => 'Lindos Rhodes', 'url' => '#'],
          ['name' => 'Plakias', 'url' => '#'],
          ['name' => 'Bali Crete', 'url' => '#']
      ];

      foreach ($top_destinations as $dest): ?>
      
      <a href="<?php echo $dest['url']; ?>" 
         class="group flex items-center justify-between bg-white transition-transform hover:-translate-y-1"
         style="padding: 20px 24px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">
        
        <div class="flex items-center gap-4">
          <div class="w-10 h-10 bg-[#E3F2FF] rounded-full flex items-center justify-center text-[#007AFF] group-hover:bg-[#007AFF] group-hover:text-white transition-colors duration-300">
             <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
             </svg>
          </div>
          
          <span class="text-[16px] font-bold text-[#142A41] group-hover:text-[#007AFF] transition-colors">
            <?php echo $dest['name']; ?>
          </span>
        </div>

        <svg class="w-4 h-4 text-[#637381] opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
          <path d="M9 5l7 7-7 7" />
        </svg>

      </a>

      <?php endforeach; ?>

    </div>
  </div>
</section>

<!-- about saferento -->
 <section class="about-section-gradient py-16 lg:py-24 bg-[#108594] text-white relative overflow-hidden">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mb-20">

      <div>
        <span class="text-xs font-bold uppercase tracking-[2px] opacity-60 mb-4 block">ABOUT US</span>
        <h2 class="text-3xl lg:text-[48px] font-bold mb-8 leading-tight">
          About Saferento
        </h2>
        <div class="space-y-6 text-white/80 leading-relaxed text-lg">
          <p>
            Saferento is a modern car rental platform created to make every booking simple, transparent, and completely worry-free.
          </p>
          <p>
            Unlike large aggregators that sell their own "extra protection", Saferento guarantees aligned terms on both sides. Our mission is to bring trust and clarity back to car rentals.
          </p>
        </div>
      </div>

<div class="grid grid-cols-2 gap-y-12 relative">

  <div class="relative text-center px-4">
    <div class="absolute left-0 top-0 bottom-0 w-[1px] stats-divider-gradient"></div>
    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
      <img src="<?= INSTALL_URL ?>application/web/assets/icons/satisfied-clients.svg" alt="Satisfied Clients">
    </div>
    <div class="text-[40px] font-bold">2K+</div>
    <div class="text-xs uppercase tracking-wider opacity-60">Satisfied Clients</div>
  </div>

  <div class="relative text-center px-4">
    <div class="absolute left-0 top-0 bottom-0 w-[1px] stats-divider-gradient"></div>
    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
      <img src="<?= INSTALL_URL ?>application/web/assets/icons/years-of-excellence.svg" alt="Years of Excellence">
    </div>
    <div class="text-[40px] font-bold">10+</div>
    <div class="text-xs uppercase tracking-wider opacity-60">Years of Excellence</div>
  </div>

  <div class="relative text-center px-4">
    <div class="absolute left-0 top-0 bottom-0 w-[1px] stats-divider-gradient"></div>
    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
      <img src="<?= INSTALL_URL ?>application/web/assets/icons/countries-served.svg" alt="Countries Served">
    </div>
    <div class="text-[40px] font-bold">15+</div>
    <div class="text-xs uppercase tracking-wider opacity-60">Countries Served</div>
  </div>

  <div class="relative text-center px-4">
    <div class="absolute left-0 top-0 bottom-0 w-[1px] stats-divider-gradient"></div>
    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
      <img src="<?= INSTALL_URL ?>application/web/assets/icons/average-delivery.svg" alt="Average Delivery">
    </div>
    <div class="text-[40px] font-bold">24h</div>
    <div class="text-xs uppercase tracking-wider opacity-60">Average Delivery</div>
  </div>

</div>
    </div>

    <div class="newsletter-box rounded-[24px] p-8 md:p-12 flex flex-col lg:flex-row items-center justify-between gap-8 border border-white/10">
      <div class="flex items-center gap-6">

        <div class="w-[100px] h-[100px] flex items-center justify-center rounded-full bg-white/[0.26] shrink-0">
  <img src="<?= INSTALL_URL ?>application/web/assets/icons/newsletter.svg" alt="Newsletter Icon">
</div>
        <!-- <div class="w-16 h-16 bg-[#4CD964]/20 rounded-2xl flex items-center justify-center">
            <img src="<?= INSTALL_URL ?>application/web/assets/icons/newsletter.svg">
        </div> -->
        <div>
          <h3 class="text-2xl font-bold mb-1">Join Our Newsletter Now!</h3>
          <p class="text-white/60">Be part of the 500K+ community thriving with Saferento!</p>
        </div>
      </div>

      <div class="w-full lg:w-auto flex-1 max-w-md relative">
        <input type="email" placeholder="Enter your email"
               class="w-full px-6 py-4 rounded-full bg-white text-[#142A41] focus:outline-none">
        <button class="absolute right-2 top-2 bottom-2 px-6 rounded-full bg-gradient-to-r from-[#007AFF] to-[#4CD964] font-bold text-sm hover:opacity-90 transition-all">
          Subscribe
        </button>
      </div>
    </div>

  </div>
</section>
<!-- // about saferento -->


<section class="py-16 lg:py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="mb-12">
      <h2 class="text-3xl lg:text-[40px] font-bold text-[#142A41] tracking-tight">
        Popular <span class="bg-gradient-to-r from-[#007AFF] to-[#4CD964] bg-clip-text text-transparent">Rental Car</span>
      </h2>
      <p class="text-[#637381] mt-2 text-sm italic">
        * Estimated rates for 7-day rentals during the June period.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">

      <?php
      $cars = [
          ['cat' => 'Economy', 'price' => '25', 'img' => 'aygo.webp', 'loc' => 'Heraklion Airport'],
          ['cat' => 'Economy', 'price' => '28', 'img' => 'peugeot.png', 'loc' => 'Chania Airport'],
          ['cat' => 'Economy', 'price' => '22', 'img' => 'alto.webp', 'loc' => 'Rhodes Airport'],
          ['cat' => 'Compact', 'price' => '32', 'img' => 'volkswagen.webp', 'loc' => 'Heraklion Airport'],
          ['cat' => 'Crossover', 'price' => '30', 'img' => 'aygox.webp', 'loc' => 'Rethymno City'],
          ['cat' => 'City Car', 'price' => '27', 'img' => 'fiat500.webp', 'loc' => 'Chania Airport'],
          ['cat' => 'Economy', 'price' => '24', 'img' => 'panda.webp', 'loc' => 'Rhodes Airport'],
          ['cat' => 'Economy', 'price' => '25', 'img' => 'hyundaii10.webp', 'loc' => 'Heraklion Port']
      ];

      foreach ($cars as $car):
      ?>
      <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform relative"
           style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

        <div class="absolute top-3 left-3 z-10">
          <span class="text-[10px] font-medium text-[#637381] opacity-50 uppercase tracking-widest">
            <?php echo $car['loc']; ?>
          </span>
        </div>

        <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
          <img src="<?= INSTALL_URL ?>application/web/assets/images/cars/<?php echo $car['img']; ?>" alt="<?php echo $car['cat']; ?> Car" class="max-w-full h-auto object-contain">
        </div>

        <div class="px-6 pb-6 pt-2">
          <div class="flex justify-between items-start mb-4">
            <div>
              <h3 class="text-[18px] font-bold text-[#142A41]"><?php echo $car['cat']; ?></h3>
              <p class="text-[#637381] text-xs">4 door</p>
            </div>
            <div class="text-right">
              <p class="text-[#637381] text-xs">From</p>
              <p class="text-[22px] font-bold text-[#142A41]"><?php echo $car['price']; ?> €</p>
              <p class="text-[#637381] text-[10px]">per day</p>
            </div>
          </div>

          <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="persons">
              4
            </div>
            <div class="bg-[#F1F5F9] flex gap-1 items-center p-2 rounded-[12px] text-[#637381] text-xs">
              <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="luggage">
              2
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

    </div>

    <div class="flex justify-center">
      <button class="flex items-center gap-2 px-8 py-4 rounded-full font-bold text-white bg-gradient-to-r from-[#007AFF] to-[#4CD964] shadow-lg hover:opacity-90 transition-all">
        View All Vehicles
        <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center">
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" stroke-width="2" /></svg>
        </div>
      </button>
    </div>

  </div>
</section>

<!-- faq -->
<section class="py-16 lg:py-24 bg-white">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="mb-12">
      <span class="text-[#108594] text-xs font-bold uppercase tracking-widest mb-4 block">FAQ</span>
      <h2 class="text-[40px] lg:text-[48px] font-bold text-[#142A41]">
        Frequently Asked <span class="bg-gradient-to-r from-[#007AFF] to-[#4CD964] bg-clip-text text-transparent">Questions</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-4">

<!-- FAQ Item Start -->
 <div class="faq-item group flex flex-col p-6 bg-[#F8F9FA] rounded-[16px] cursor-pointer transition-all hover:bg-[#F1F3F5]">
  <div class="flex items-center justify-between w-full">
    <span class="text-[#142A41] font-medium text-lg">What brands and models do you deliver?</span>
    <div class="faq-icon w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-brand-blue transition-transform duration-300">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </div>
  </div>
  <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
    <div class="pt-4 text-[#637381] leading-relaxed">
      We offer a wide range of vehicles including economy, SUVs, and luxury models from top brands like Hyundai, Fiat, and Mercedes-Benz.
    </div>
  </div>
</div>
<!-- // FAQ Item ends -->
<!-- FAQ Item Start -->
 <div class="faq-item group flex flex-col p-6 bg-[#F8F9FA] rounded-[16px] cursor-pointer transition-all hover:bg-[#F1F3F5]">
  <div class="flex items-center justify-between w-full">
    <span class="text-[#142A41] font-medium text-lg">What brands and models do you deliver?</span>
    <div class="faq-icon w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-brand-blue transition-transform duration-300">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </div>
  </div>
  <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
    <div class="pt-4 text-[#637381] leading-relaxed">
      We offer a wide range of vehicles including economy, SUVs, and luxury models from top brands like Hyundai, Fiat, and Mercedes-Benz.
    </div>
  </div>
</div>
<!-- // FAQ Item ends -->
 <!-- FAQ Item Start -->
 <div class="faq-item group flex flex-col p-6 bg-[#F8F9FA] rounded-[16px] cursor-pointer transition-all hover:bg-[#F1F3F5]">
  <div class="flex items-center justify-between w-full">
    <span class="text-[#142A41] font-medium text-lg">What brands and models do you deliver?</span>
    <div class="faq-icon w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-brand-blue transition-transform duration-300">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </div>
  </div>
  <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
    <div class="pt-4 text-[#637381] leading-relaxed">
      We offer a wide range of vehicles including economy, SUVs, and luxury models from top brands like Hyundai, Fiat, and Mercedes-Benz.
    </div>
  </div>
</div>
<!-- // FAQ Item ends -->
 <!-- FAQ Item Start -->
 <div class="faq-item group flex flex-col p-6 bg-[#F8F9FA] rounded-[16px] cursor-pointer transition-all hover:bg-[#F1F3F5]">
  <div class="flex items-center justify-between w-full">
    <span class="text-[#142A41] font-medium text-lg">What brands and models do you deliver?</span>
    <div class="faq-icon w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-brand-blue transition-transform duration-300">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </div>
  </div>
  <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
    <div class="pt-4 text-[#637381] leading-relaxed">
      We offer a wide range of vehicles including economy, SUVs, and luxury models from top brands like Hyundai, Fiat, and Mercedes-Benz.
    </div>
  </div>
</div>
<!-- // FAQ Item ends -->
 <!-- FAQ Item Start -->
 <div class="faq-item group flex flex-col p-6 bg-[#F8F9FA] rounded-[16px] cursor-pointer transition-all hover:bg-[#F1F3F5]">
  <div class="flex items-center justify-between w-full">
    <span class="text-[#142A41] font-medium text-lg">What brands and models do you deliver?</span>
    <div class="faq-icon w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-brand-blue transition-transform duration-300">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </div>
  </div>
  <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
    <div class="pt-4 text-[#637381] leading-relaxed">
      We offer a wide range of vehicles including economy, SUVs, and luxury models from top brands like Hyundai, Fiat, and Mercedes-Benz.
    </div>
  </div>
</div>
<!-- // FAQ Item ends -->
 <!-- FAQ Item Start -->
 <div class="faq-item group flex flex-col p-6 bg-[#F8F9FA] rounded-[16px] cursor-pointer transition-all hover:bg-[#F1F3F5]">
  <div class="flex items-center justify-between w-full">
    <span class="text-[#142A41] font-medium text-lg">What brands and models do you deliver?</span>
    <div class="faq-icon w-10 h-10 bg-[#E0EFFF] rounded-full flex items-center justify-center text-brand-blue transition-transform duration-300">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </div>
  </div>
  <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
    <div class="pt-4 text-[#637381] leading-relaxed">
      We offer a wide range of vehicles including economy, SUVs, and luxury models from top brands like Hyundai, Fiat, and Mercedes-Benz.
    </div>
  </div>
</div>
<!-- // FAQ Item ends -->

      </div>
  </div>
</section>
<!-- //faq -->

<!-- testimonials -->
<section class="py-16 lg:py-24 bg-[#F8FAFB]">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="text-center mb-16">
      <h2 class="text-3xl lg:text-[48px] font-bold text-[#142A41] mb-4">
        What Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#007AFF] to-[#4CD964]">Customers Say</span>
      </h2>
      <p class="text-[#637381] text-lg max-w-2xl mx-auto">
        Don't just take our word for it. Here's what real customers have to say about their Saferento experience.
      </p>
    </div>

    <div class="swiper testimonial-swiper pb-16">
      <div class="swiper-wrapper pb-12">

<!-- swipper slide -->
         <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-[24px] shadow-sm h-full flex flex-col justify-between"
               style="box-shadow: 0 10px 30px rgba(145, 158, 171, 0.1);">
            <div>
              <div class="flex gap-1 mb-6 text-[#108594]">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5">
              </div>
              <p class="text-[#637381] italic leading-relaxed mb-8">
                "Saferento made my business trip so much easier. No hidden fees, clean car, and the pickup process was seamless."
              </p>
            </div>
            <div class="flex items-center gap-4">
              <img src="<?= INSTALL_URL ?>application/web/assets/images/testimonial.png" class="w-12 h-12 rounded-full object-cover">
              <div>
                <h4 class="font-bold text-[#142A41]">Sarah Johnson</h4>
                <p class="text-sm text-[#637381]">Business Consultant</p>
              </div>
            </div>
          </div>
        </div>
 <!-- swipper slide ends -->

 <!-- swipper slide -->
         <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-[24px] shadow-sm h-full flex flex-col justify-between"
               style="box-shadow: 0 10px 30px rgba(145, 158, 171, 0.1);">
            <div>
              <div class="flex gap-1 mb-6 text-[#108594]">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5">
              </div>
              <p class="text-[#637381] italic leading-relaxed mb-8">
                "Saferento made my business trip so much easier. No hidden fees, clean car, and the pickup process was seamless."
              </p>
            </div>
            <div class="flex items-center gap-4">
              <img src="<?= INSTALL_URL ?>application/web/assets/images/testimonial.png" class="w-12 h-12 rounded-full object-cover">
              <div>
                <h4 class="font-bold text-[#142A41]">Sarah Johnson</h4>
                <p class="text-sm text-[#637381]">Business Consultant</p>
              </div>
            </div>
          </div>
        </div>
 <!-- swipper slide ends -->

 <!-- swipper slide -->
         <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-[24px] shadow-sm h-full flex flex-col justify-between"
               style="box-shadow: 0 10px 30px rgba(145, 158, 171, 0.1);">
            <div>
              <div class="flex gap-1 mb-6 text-[#108594]">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5">
              </div>
              <p class="text-[#637381] italic leading-relaxed mb-8">
                "Saferento made my business trip so much easier. No hidden fees, clean car, and the pickup process was seamless."
              </p>
            </div>
            <div class="flex items-center gap-4">
              <img src="<?= INSTALL_URL ?>application/web/assets/images/testimonial.png" class="w-12 h-12 rounded-full object-cover">
              <div>
                <h4 class="font-bold text-[#142A41]">Sarah Johnson</h4>
                <p class="text-sm text-[#637381]">Business Consultant</p>
              </div>
            </div>
          </div>
        </div>
 <!-- swipper slide ends -->

 <!-- swipper slide -->
         <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-[24px] shadow-sm h-full flex flex-col justify-between"
               style="box-shadow: 0 10px 30px rgba(145, 158, 171, 0.1);">
            <div>
              <div class="flex gap-1 mb-6 text-[#108594]">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5">
              </div>
              <p class="text-[#637381] italic leading-relaxed mb-8">
                "Saferento made my business trip so much easier. No hidden fees, clean car, and the pickup process was seamless."
              </p>
            </div>
            <div class="flex items-center gap-4">
              <img src="<?= INSTALL_URL ?>application/web/assets/images/testimonial.png" class="w-12 h-12 rounded-full object-cover">
              <div>
                <h4 class="font-bold text-[#142A41]">Sarah Johnson</h4>
                <p class="text-sm text-[#637381]">Business Consultant</p>
              </div>
            </div>
          </div>
        </div>
 <!-- swipper slide ends -->

 <!-- swipper slide -->
         <div class="swiper-slide h-auto">
          <div class="bg-white p-8 rounded-[24px] shadow-sm h-full flex flex-col justify-between"
               style="box-shadow: 0 10px 30px rgba(145, 158, 171, 0.1);">
            <div>
              <div class="flex gap-1 mb-6 text-[#108594]">
                <img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5"><img src="<?= INSTALL_URL ?>application/web/assets/icons/star.svg" class="w-5 h-5">
              </div>
              <p class="text-[#637381] italic leading-relaxed mb-8">
                "Saferento made my business trip so much easier. No hidden fees, clean car, and the pickup process was seamless."
              </p>
            </div>
            <div class="flex items-center gap-4">
              <img src="<?= INSTALL_URL ?>application/web/assets/images/testimonial.png" class="w-12 h-12 rounded-full object-cover">
              <div>
                <h4 class="font-bold text-[#142A41]">Sarah Johnson</h4>
                <p class="text-sm text-[#637381]">Business Consultant</p>
              </div>
            </div>
          </div>
        </div>
 <!-- swipper slide ends -->
        </div>
      <div class="swiper-pagination testimonial-pagination"></div>
    </div>
  </div>
</section>
<!-- //testimonials -->

        </div>

<script type="text/javascript">
    var GzCarRentalScriptObj;
    (function () {

        "use strict";
        var isSafari = /Safari/.test(navigator.userAgent) && /Apple Computer/.test(navigator.vendor), loadCssHack = function (url, callback) {
            var link = document.createElement("link");
            link.type = "text/css";
            link.rel = "stylesheet";
            link.href = url;
            document.getElementsByTagName("head")[0].appendChild(link);
            var img = document.createElement("img");
            img.onerror = function () {
                if (callback && typeof callback === "function") {
                    callback();
                }
            };
            img.src = url;
        }, loadRemote = function (url, type, callback) {
            if (type === "css" && isSafari) {
                loadCssHack(url, callback);
                return;
            }
            var _element, _type, _attr, scr, s, element;
            switch (type) {
                case "css":
                    _element = "link";
                    _type = "text/css";
                    _attr = "href";
                    break;
                case "js":
                    _element = "script";
                    _type = "text/javascript";
                    _attr = "src";
                    break;
            }
            scr = document.getElementsByTagName(_element);
            s = scr[scr.length - 1];
            element = document.createElement(_element);
            element.type = _type;
            if (type == "css") {
                element.rel = "stylesheet";
            }
            if (element.readyState) {
                element.onreadystatechange = function () {
                    if (element.readyState == "loaded" || element.readyState == "complete") {
                        element.onreadystatechange = null;
                        if (callback && typeof callback === "function") {
                            callback();
                        }
                    }
                };
            } else {
                element.onload = function () {
                    if (callback && typeof callback === "function") {
                        callback();
                    }
                };
            }
            element[_attr] = url;
            s.parentNode.insertBefore(element, s.nextSibling);
        }, loadScript = function (url, callback) {
            loadRemote(url, "js", callback);
        }, loadCss = function (url, callback) {
            loadRemote(url, "css", callback);
        };
        var options = {
            server: "<?php echo INSTALL_URL; ?>",
            folder: "<?php echo INSTALL_FOLDER; ?>",
            month: "<?php echo date('n'); ?>",
            year: "<?php echo date('Y'); ?>",
            local: <?php echo $tpl['select_language']['id']; ?>,
            is_subimt_search: <?php echo (!empty($_REQUEST['subimt_search'])) ? '1' : '0'; ?>,
            previous: '<?php echo __('previous'); ?>',
            next: '<?php echo __('next'); ?>',
            items_per_page: "<?php echo $tpl['option_arr_values']['items_per_page']; ?>",
            hide: 0,
            format: '<?php echo $tpl['option_arr_values']['time_format']; ?>',
            labelPrev: '<?php echo __('page_prev'); ?>',
            labelNext: '<?php echo __('page_next'); ?>',
        };
        GzCarRentalScriptObj = new GzCarRentalScript(options);
    })();
</script>