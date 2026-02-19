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
        <?php echo __("offers_heading_a").' '; ?> <span class="bg-gradient-to-r from-[#007AFF] to-[#4CD964] bg-clip-text text-transparent"><?php echo __("offers_heading_b"); ?></span>
      </h2>
      <p class="text-[#637381] mt-2 text-sm italic">
        <?php echo __("offers_period"); ?>
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
      <?php
        $popularCars = $tpl['popular_cars'] ?? array();
        if (!is_array($popularCars)) $popularCars = array();
      ?>

      <?php if (!empty($popularCars)): ?>
        <?php foreach ($popularCars as $car): ?>

          <?php
            $locationName = (string)($car['location_name'] ?? '');
            $typeLabel    = (string)($car['type_label'] ?? '');
            $imageUrl     = (string)($car['image'] ?? '');
            $passengers   = (int)($car['passengers'] ?? 0);
            $bagsSmall    = (int)($car['bags_small'] ?? 0);
            $bagsLarge    = (int)($car['bags_large'] ?? 0);
            $days         = (int)($car['days'] ?? 7);
            $total7d      = (int)($car['total_7d'] ?? 0);
            $priceDay     = (int)($car['price_day'] ?? 0);

            if ($imageUrl === '') {
              $imageUrl = INSTALL_URL . 'application/web/img/no-image.png';
            }

            // fallback texts
            if ($typeLabel === '') $typeLabel = 'Car group';
            if ($locationName === '') $locationName = 'Pickup location';
          ?>
		  
		 <!-- <pre>
loc=<?php echo (int)$car['location_id']; ?>
type=<?php echo (int)$car['type_id']; ?>
total_7d=<?php echo (int)$car['total_7d']; ?>
price_day=<?php echo (int)$car['price_day']; ?>
</pre>-->


          <div class="bg-white flex flex-col hover:-translate-y-1 overflow-hidden transition-transform relative"
               style="border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

            <div class="absolute top-3 left-3 z-10">
              <span class="text-[10px] font-medium text-[#637381] opacity-70 uppercase tracking-widest">
                <?php echo htmlspecialchars($locationName, ENT_QUOTES, 'UTF-8'); ?>
              </span>
            </div>

            <div class="bg-[#F1F5F9] flex items-center justify-center min-h-[200px] p-6">
              <img src="<?php echo htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>"
                   alt="<?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?>"
                   class="max-w-full h-[180px] object-contain">
            </div>

            <div class="px-6 pb-6 pt-4">
              <div class="flex justify-between items-start gap-4 mb-4">
                <div class="min-w-0">
                  <h3 class="text-[16px] font-bold text-[#142A41] leading-snug">
                    <?php echo htmlspecialchars($typeLabel, ENT_QUOTES, 'UTF-8'); ?>
                  </h3>

                  <p class="text-[#637381] text-xs">
					<?php echo (int)$car['doors']; ?> door
				</p>
                </div>

                <div class="text-right shrink-0">
                  <p class="text-[#637381] text-xs">From</p>
                  <p class="text-[22px] font-bold text-[#142A41] leading-none"><?php echo (int)$priceDay; ?>€</p>
                  <p class="text-[#637381] text-[10px] mt-1">per day</p>
                </div>
              </div>

              <div class="flex items-center gap-2 pt-4 border-t border-gray-100">
                <div class="bg-[#F1F5F9] flex gap-1 items-center px-3 py-2 rounded-[12px] text-[#637381] text-xs">
                  <img src="<?= INSTALL_URL ?>application/web/assets/icons/persons.svg" alt="passengers" class="w-4 h-4">
                  <span><?php echo (int)$passengers; ?></span>
                </div>

                <div class="bg-[#F1F5F9] flex gap-1 items-center px-3 py-2 rounded-[12px] text-[#637381] text-xs">
                  <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="bags" class="w-4 h-4">
                  <span><?php echo (int)$bagsSmall; ?></span>
                </div>

                <div class="bg-[#F1F5F9] flex gap-1 items-center px-3 py-2 rounded-[12px] text-[#637381] text-xs">
                  <img src="<?= INSTALL_URL ?>application/web/assets/icons/luggage.svg" alt="bags" class="w-4 h-4">
                  <span><?php echo (int)$bagsLarge; ?></span>
                </div>
              </div>
            </div>
          </div>

        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- popular cars section end -->



<!-- top destinations section start -->
<section class="py-16 lg:py-24 bg-[#F8FAFB]">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="text-center mb-16">
      <h2 class="text-3xl lg:text-[48px] font-bold text-[#142A41] mb-4 tracking-tight">
        <?php echo __("top_dest_heading_a").' '; ?> <span class="bg-gradient-to-r from-[#007AFF] to-[#4CD964] bg-clip-text text-transparent"><?php echo __("top_dest_heading_b"); ?></span>
      </h2>
      <p class="text-[#637381] text-lg max-w-2xl mx-auto">
        Pick up and drop off at over 200 convenient locations in major Car Rental Destinations.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

      <?php
      // language context (admin default είναι 3, αλλά εδώ το παίρνουμε δυναμικά)
      $langId    = (int)($this->controller->tpl['select_language']['id'] ?? ($tpl['default_language']['id'] ?? 3));
      $shortLang = $this->controller->tpl['select_language']['short_lang'] ?? ($tpl['default_language']['short_lang'] ?? '');
      $topRows   = $tpl['top_destinations'] ?? []; // γεμίζει από controller (μόνο airports, order by sort_by)
      ?>

      <?php foreach ($topRows as $loc): ?>
        <?php
          $slugField = 'slug_url_' . $langId;
          $slugRaw   = $loc[$slugField] ?? '';
          $slug      = Util::friendlyURL($slugRaw);

          // ίδιο pattern με locations page: /{lang}/{slug}.html ή /{slug}.html
          $url = !empty($shortLang)
              ? INSTALL_URL . $shortLang . '/' . $slug . '.html'
              : INSTALL_URL . $slug . '.html';

          $title = $loc['i18n'][$langId]['location'] ?? ($loc['location'] ?? '');
        ?>

        <a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"
           class="group flex items-center justify-between bg-white transition-transform hover:-translate-y-1"
           style="padding: 20px 24px; border-radius: 8px; box-shadow: 0 0 2px 0 rgba(145, 158, 171, 0.20), 0 12px 24px -4px rgba(145, 158, 171, 0.12);">

          <div class="flex items-center gap-4">
            <div class="w-10 h-10 bg-[#E3F2FF] rounded-full flex items-center justify-center text-[#007AFF] group-hover:bg-[#007AFF] group-hover:text-white transition-colors duration-300">
              <!-- icon from load.js (airport) - keeps currentColor -->
              <svg width="20" height="20" viewBox="0 0 490 490" fill="currentColor" aria-hidden="true">
                <path d="M405.709,91.159c-27.928,7.882-84.922,32.9-138.313,55.853L157.153,51.899c-2.061-1.777-4.874-2.405-7.494-1.672
                  l-43.865,12.268c-2.407,0.673-4.371,2.418-5.322,4.729c-0.953,2.312-0.787,4.932,0.449,7.106l66.225,116.528
                  c-38.508,17.076-73.339,32.747-97.836,43.826l-29.869-38.497c-0.944-1.216-2.532-1.741-4.015-1.327L2.77,203.996
                  c-1.076,0.3-1.964,1.06-2.428,2.076c-0.464,1.016-0.456,2.185,0.021,3.195l56.828,120.171c0.79,1.669,2.669,2.527,4.448,2.03
                  c0,0,283.285-79.235,377.712-105.646c36.806-10.294,58.373-48.611,48.079-85.416
                  C477.293,104.157,439.846,81.525,405.709,91.159z"/>
                <path d="M370.603,440.074H119.397c-8.971,0-16.244-7.272-16.244-16.244c0-8.971,7.273-16.244,16.244-16.244h251.206
                  c8.972,0,16.244,7.273,16.244,16.244C386.847,432.802,379.575,440.074,370.603,440.074z"/>
              </svg>
            </div>

            <span class="text-[16px] font-bold text-[#142A41] group-hover:text-[#007AFF] transition-colors">
              <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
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
<!-- top destinations section end -->



<!-- about saferento -->
 <section class="about-section-gradient py-16 lg:py-24 bg-[#108594] text-white relative overflow-hidden">
  <div class="max-w-[1280px] mx-auto px-6">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 mb-20">

      <div>
        <span class="text-xs font-bold uppercase tracking-[2px] opacity-60 mb-4 block"><?php echo __("about_us"); ?></span>
        <h2 class="text-3xl lg:text-[48px] font-bold mb-8 leading-tight">
          <?php echo __("about_saferento"); ?>
        </h2>
        <div class="space-y-6 text-white/80 leading-relaxed text-lg">
          <p>
            <?php echo __("about_saferento_texta"); ?>
          </p>
          <p>
            <?php echo __("about_saferento_textb"); ?>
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
    <div class="text-xs uppercase tracking-wider opacity-60"><?php echo __("satisfied_clients"); ?></div>
  </div>

  <div class="relative text-center px-4">
    <div class="absolute left-0 top-0 bottom-0 w-[1px] stats-divider-gradient"></div>
    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
      <img src="<?= INSTALL_URL ?>application/web/assets/icons/years-of-excellence.svg" alt="Years of Excellence">
    </div>
    <div class="text-[40px] font-bold">10+</div>
    <div class="text-xs uppercase tracking-wider opacity-60"><?php echo __("years_on_road"); ?></div>
  </div>

  <div class="relative text-center px-4">
    <div class="absolute left-0 top-0 bottom-0 w-[1px] stats-divider-gradient"></div>
    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
      <img src="<?= INSTALL_URL ?>application/web/assets/icons/countries-served.svg" alt="Countries Served">
    </div>
    <div class="text-[40px] font-bold">100+</div>
    <div class="text-xs uppercase tracking-wider opacity-60"><?php echo __("destinations_served"); ?></div>
  </div>

  <div class="relative text-center px-4">
    <div class="absolute left-0 top-0 bottom-0 w-[1px] stats-divider-gradient"></div>
    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
      <img src="<?= INSTALL_URL ?>application/web/assets/icons/average-delivery.svg" alt="Average Delivery">
    </div>
    <div class="text-[40px] font-bold">24h</div>
    <div class="text-xs uppercase tracking-wider opacity-60"><?php echo __("reliable_service"); ?></div>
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
          <h3 class="text-2xl font-bold mb-1"><?php echo __("join_our_newsletter"); ?></h3>
          <p class="text-white/60"><?php echo __("newsletter_subtitle"); ?></p>
        </div>
      </div>

      <div class="w-full lg:w-auto flex-1 max-w-md relative">
        <input type="email" placeholder="<?php echo __("enter_your_email"); ?>"
               class="w-full px-6 py-4 rounded-full bg-white text-[#142A41] focus:outline-none">
        <button class="absolute right-2 top-2 bottom-2 px-6 rounded-full bg-gradient-to-r from-[#007AFF] to-[#4CD964] font-bold text-sm hover:opacity-90 transition-all">
          <?php echo __("subscribe_button"); ?>
        </button>
      </div>
    </div>

  </div>
</section>
<!-- // about saferento -->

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

