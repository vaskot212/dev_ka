<?php
$count = count($tpl['cars']);
if ($count > 0) {
    foreach ($tpl['cars'] as $key => $value) {
        // Προετοιμασία δεδομένων
        $langId = $tpl['select_language']['id'];
        $carTitle = $value['i18n'][$langId]['make'] . ' ' . $value['i18n'][$langId]['model'];
        $carType = $value['type']['i18n'][$langId]['type'];

        // Υπολογισμός τιμών
        $totalPrice = $value['prices'];
        $days = (int)$tpl['days'];
        $costPerDay = ($days > 0) ? number_format($totalPrice / $days, 2, ".", "") : number_format($totalPrice, 2, ".", "");
        $currency = $tpl['option_arr_values']['currency'];

        // Εικόνα
        $hasImage = !empty($value['cargallery'][0]['medium']) && file_exists(UPLOAD_PATH . 'cars/medium/' . $value['cargallery'][0]['medium']);
        $mainImg = $hasImage ? INSTALL_URL . UPLOAD_PATH . 'cars/medium/' . $value['cargallery'][0]['medium'] : INSTALL_URL . 'application/web/img/no-image.png';

        // Αποσκευές
        $bigBags = isset($value['large_bags']) ? (int)$value['large_bags'] : (int)$value['bags_large'];
        ?>

        <div class="bg-white rounded-[24px] shadow-sm border border-gray-100 overflow-hidden mb-8">
            <form id="item-frm-id-<?php echo $value['id']; ?>" name="item-frm-<?php echo $value['id']; ?>" method="post" action="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL; ?>booking.html">

                <div class="bg-[#F1FCFE] px-8 py-4 border-b border-[#E0F2F7] flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold text-[#142A41]"><?php echo $carTitle; ?></h3>
                        <p class="text-sm text-gray-400"><?php echo $carType; ?></p>
                    </div>
                    <?php if (!empty($value['special_offer'])): ?>
                        <span class="bg-orange-500 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Limited Offer</span>
                    <?php endif; ?>
                </div>

                <div class="p-6 flex flex-col lg:flex-row gap-6 items-stretch">

                    <div class="w-full lg:w-1/4 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-gray-100 pb-6 lg:pb-0 lg:pr-6">
                        <div class="flex-1 flex items-center justify-center py-4">
                            <img src="<?php echo $mainImg; ?>" alt="<?php echo $carTitle; ?>" class="max-w-full h-auto object-contain max-h-[140px]">
                        </div>

                    <div class="flex gap-2.5">
                        <div class="flex items-center gap-1 bg-[#F1F7F8] px-1 py-1 rounded-lg text-[12px] font-medium text-[#0F8B99]">
                            <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/carlist/persons.svg" class="w-4 h-4" alt="persons">
                            <?php echo (int)$value['passengers']; ?>
                        </div>

                        <div class="flex items-center gap-1 bg-[#F1F7F8] px-1 py-1 rounded-lg text-[12px] font-medium text-[#0F8B99]">
                            <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/carlist/ac.svg" class="w-4 h-4" alt="ac">
                            <?php echo ($value['air_conditioning'] == 'T') ? 'AC' : '-'; ?>
                        </div>

                        <div class="flex items-center gap-1 bg-[#F1F7F8] px-1 py-1 rounded-lg text-[12px] font-medium text-[#0F8B99]">
                            <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/carlist/trans.svg" class="w-4 h-4" alt="transmission">
                            <?php
                                $t = __('transmission_short_array');
                                echo $t[$value['transmission']];
                            ?>
                        </div>

                        <div class="flex items-center gap-1 bg-[#F1F7F8] px-1 py-1 rounded-lg text-[12px] font-medium text-[#0F8B99]">
                            <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/carlist/luggage.svg" class="w-4 h-4" alt="luggage">
                            <?php echo $bigBags; ?>
                        </div>
                    </div>
                    </div>

                    <div class="flex-1 lg:px-4">
                        <h4 class="font-bold text-[#142A41] mb-4 text-[16px]"><?php echo __('Information'); ?></h4>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3 text-[13px] text-gray-600">
                                <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/carlist/check.svg" class="mt-0.5 w-4 h-4">
                                <span><?php echo __('free_cancelation'); ?> & <?php echo __('free_modification'); ?></span>
                            </li>
                            <li class="flex items-start gap-3 text-[13px] text-gray-600">
                                <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/carlist/check.svg" class="mt-0.5 w-4 h-4">
                                <span><?php echo __('included_taxes'); ?> & <?php echo __('cdw_insurance'); ?></span>
                            </li>

                            <?php if (!empty($value['attributes'])):
                                foreach ($value['attributes'] as $attr):
                                    if ((int)$attr['id'] === 8): ?>
                                        <li class="flex items-start gap-3 text-[13px] text-green-600 font-medium">
                                            <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/carlist/guaranteed-car-model.svg" class="mt-0.5 w-4 h-4">
                                            <span><?php echo htmlspecialchars($attr['i18n'][$langId]['title']); ?></span>
                                        </li>
                                    <?php break; endif;
                                endforeach;
                            endif; ?>
                        </ul>

                        <button type="button" class="mt-6 flex items-center gap-2 text-[12px] text-gray-400 hover:text-blue-500 transition-colors" data-bs-toggle="modal" data-bs-target="#<?php echo $modalId; ?>">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                            Important information
                        </button>
                    </div>

                    <div class="w-full lg:w-1/4 flex flex-col justify-between border-t lg:border-t-0 lg:border-l border-gray-100 pt-6 lg:pt-0 lg:pl-6">
                        <div class="text-right">
                            <p class="text-[14px] text-gray-500 mb-1"><?php echo sprintf(__('Price for %d %s'), $days, ($days > 1 ? 'days' : 'day')); ?></p>
                            <div class="flex items-baseline justify-end gap-1">
                                <span class="text-[32px] font-extrabold text-[#142A41] leading-none">
                                    <?php echo number_format($totalPrice, 2); ?>
                                </span>
                                <span class="text-[18px] font-bold text-[#142A41]"><?php echo $currency; ?></span>
                            </div>
                            <p class="text-[13px] text-gray-400 mt-1"><?php echo __('price_per_day'); ?>: <?php echo $costPerDay; ?>€</p>
                        </div>

                        <div class="mt-6 text-center">
                            <button type="submit" name="continue" value="<?php echo __('continue'); ?>" class="block w-full text-center bg-gradient-to-r from-[#007CFF] to-[#4ADE80] text-white font-bold py-4 rounded-xl hover:shadow-lg hover:scale-[1.02] transition-all cursor-pointer border-none uppercase tracking-wide text-sm">
                                <?php echo __('continue'); ?>
                            </button>
                        </div>
                    </div>

                </div>

                <input type="hidden" name="car_id" value="<?php echo $value['id']; ?>" />
                <input type="hidden" name="pickup_location" value="<?php echo !empty($_POST['pickup_location']) ? htmlspecialchars($_POST['pickup_location']) : ''; ?>"/>
                <input type="hidden" name="pickup_id" value="<?php echo (!empty($_POST['pickup_id'])) ? $_POST['pickup_id'] : '' ?>"/>
                <input type="hidden" name="return_id" value="<?php echo (!empty($_POST['return_id'])) ? $_POST['return_id'] : '' ?>"/>
				<input type="hidden" name="region_id" value="<?php echo !empty($_POST['region_id']) ? (int)$_POST['region_id'] : ''; ?>" />
<input type="hidden" name="return_to_pickup_location" value="<?php echo !empty($_POST['return_to_pickup_location']) ? (int)$_POST['return_to_pickup_location'] : 1; ?>" />

<input type="hidden" name="pickup" value="<?php echo !empty($_POST['pickup']) ? htmlspecialchars($_POST['pickup']) : ''; ?>" />
<input type="hidden" name="pickup_time" value="<?php echo !empty($_POST['pickup_time']) ? htmlspecialchars($_POST['pickup_time']) : ''; ?>" />

<input type="hidden" name="return" value="<?php echo !empty($_POST['return']) ? htmlspecialchars($_POST['return']) : ''; ?>" />
<input type="hidden" name="return_time" value="<?php echo !empty($_POST['return_time']) ? htmlspecialchars($_POST['return_time']) : ''; ?>" />

<input type="hidden" name="age" value="<?php echo !empty($_POST['age']) ? htmlspecialchars($_POST['age']) : 30; ?>" />
<input type="hidden" name="promo_code" value="<?php echo !empty($_POST['promo_code']) ? htmlspecialchars($_POST['promo_code']) : ''; ?>" />

<?php
  $rtl = !empty($_POST['return_to_pickup_location']) ? (int)$_POST['return_to_pickup_location'] : 1;
  $retLoc = '';
  if ($rtl === 1) {
    $retLoc = !empty($_POST['pickup_location']) ? (int)$_POST['pickup_location'] : '';
  } else {
    $retLoc = !empty($_POST['return_location']) ? (int)$_POST['return_location'] : '';
  }
?>
<input type="hidden" name="return_location" value="<?php echo $retLoc; ?>" />

                </form>
        </div>
        <?php
    }
} else {
    ?>
    <div class="flex flex-col items-center justify-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
        <img src="<?php echo INSTALL_URL ?>application/web/assets/icons/no-cars-found.svg" alt="no cars" class="w-64 h-auto mb-4 opacity-50">
        <p class="text-gray-500 font-medium"><?php echo __('cars_not_found'); ?></p>
    </div>
    <?php
}
?>