<?php
$duration_arr = __('duration_arr');
$extra_type = __('extra_type');
$transmission_array = __('transmission_array');
?>
<form name="gz-rental-booking-form" id="gz-rental-booking-form-id" class="gz-frm-class">
    <input type="hidden" name="car_id" value="<?php echo $_POST['car_id']; ?>" />
    <input type="hidden" name="pickup_location" value="<?php echo $_POST['pickup_location']; ?>"/>
    <input type="hidden" name="return_to_pickup_location" value="<?php echo $_POST['return_to_pickup_location']; ?>"/>
    <input type="hidden" name="return_location" value="<?php echo $_POST['return_location']; ?>"/>
    <input type="hidden" name="pickup" value="<?php echo $_POST['pickup']; ?>"/>
    <input type="hidden" name="pickup_time" value="<?php echo $_POST['pickup_time']; ?>"/>
    <input type="hidden" name="return" value="<?php echo $_POST['return']; ?>"/>
    <input type="hidden" name="return_time" value="<?php echo $_POST['return_time']; ?>"/>
    <input type="hidden" name="promo_code" value="<?php echo $_POST['promo_code']; ?>"/>
    <input type="hidden" name="age" value="<?php echo $_POST['age']; ?>"/>
    <input type="hidden" name="pickup_id" value="<?php echo (!empty($_POST['pickup_id'])) ? $_POST['pickup_id'] : '' ?>" id="pickup_id"/>
    <input type="hidden" name="return_id" value="<?php echo (!empty($_POST['return_id'])) ? $_POST['return_id'] : '' ?>" id="return_id"/>
    <?php
    /* foreach ($_POST['carResult'] as $k => $v) {
      ?>
      <input type="hidden" name="carResult[<?php echo $k; ?>]" value="<?php echo $v; ?>"/>
      <?php
      } */
    ?>
    <div class="col-sm-9 nopadding">
        <div class="column-sm-12" style="padding-top:20px; padding-bottom:20px;">
            <a href="<?php echo $tpl['option_arr_values']['car_search_url']; ?>"> <?php echo __('back_search_results'); ?></a>
            <h2 class="display-1 searchres"><?php echo __('about_car_rental'); ?></h2>
            <span><?php echo date('d M Y H:i', $tpl['pickup_date_time']); ?> to <?php echo date('d M Y H:i', $tpl['return_date_time']); ?></span>
        </div>
    </div>
    <div class="container row">
        <div class="col-xs-12 col-sm-12 col-md-9 col-lg-9 border-1 pad-60">
            <div class="col-xs-12 col-sm-4 col-md-4 col-lg-3">
                <?php
                if (!empty($tpl['images'][0]['medium'])) {
                    $file = UPLOAD_PATH . 'cars/medium/' . $tpl['images'][0]['medium'];
                }
                if (!empty($tpl['images'][0]['medium']) && file_exists($file)) {
                    ?>
                    <img width="200" src="<?php echo INSTALL_FOLDER . UPLOAD_PATH ?>cars/medium/<?php echo $tpl['images'][0]['medium']; ?>">
                <?php } else {
                    ?> <img width="200" src="<?php echo INSTALL_FOLDER ?>application/web/img/no-image.png">    
                    <?php
                }
                ?>
            </div>
            <div class="col-xs-12 col-sm-8 col-md-8 col-lg-9 pullright">
                <div class="col-xs-12 col-sm-12 pad-bottom">
                    <h3 class="carname nopadding">
                        <?php echo $tpl['car']['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $tpl['car']['i18n'][$tpl['select_language']['id']]['model']; ?> 
                    </h3>
                </div>
                <div class="col-xs-12 col-sm-8">
                    <ul class="list-inline feature-list-icons">
                        <li class="col-xs-2 col-sm-2 nopadding">
                            <span class="attribute"></span> 
                            <span title="<?php echo __('baggage'); ?>" class="icon-suitcase"></span>
                            <span class="attribute-list"><?php echo $tpl['car']['bags']; ?></span>
                        </li>
                        <li class="col-xs-2 col-sm-2 nopadding">
                            <span class="attribute"></span> 
                            <span title="<?php echo __('doors'); ?>" class="icon-doors"></span>
                            <span class="attribute-list"><?php echo $tpl['car']['doors']; ?></span>
                        </li>
                        <li class="col-xs-2 col-sm-2 nopadding">
                            <span class="attribute"></span> 
                            <span title="<?php echo __('persons'); ?>" class="icon-persons"></span>
                            <span class="attribute-list"><?php echo $tpl['car']['passengers']; ?></span>
                        </li>
                        <?php if ($tpl['car']['air_conditioning'] == 'T') { ?>
                            <li class="col-xs-2 col-sm-2 nopadding">
                                <span class="attribute"></span> 
                                <span title="Air Condition" class="icon-air-condition"></span>
                                <span class="attribute-list">A/C</span>
                            </li>
                        <?php } ?>
                        <li class="col-xs-2 col-sm-2 nopadding">
                            <span class="attribute"></span> 
                            <span title="Fuel" class="icon-fuel"></span>
                            <span class="attribute-list"><?php echo $tpl['car']['fuel']; ?></span>
                        </li>
                        <li class="col-xs-2 col-sm-2 nopadding">
                            <span class="attribute"></span> 
                            <span title="Gearbox" class="icon-gearbox"></span>
                            <span class="attribute-list">
                                <?php
                                $transmission = __('transmission_array');
                                echo $transmission[$tpl['car']['transmission']];
                                ?>
                            </span>
                        </li>
                    </ul>
                </div>
                <div class="col-xs-12 col-sm-4">
                    <div class="europrice">
                        <div class="price" style="line-height: 44px;">
                            <?php echo $tpl['prices']['formated_car_price']; ?>
                        </div>
                        <div class="col-sm-12 nopadding"><?php
                            if ($tpl['days'] > 0 && $tpl['days'] == 1) {
                                if ($tpl['days'] > 0) {
                                    echo $tpl['days'] . ' ' . __('day');
                                }
                                if ($tpl['hours'] > 0) {
                                    echo ' ' . $tpl['hours'] . ' ' . __('hours');
                                }
                            } else {
                                if ($tpl['days'] > 0) {
                                    echo $tpl['days'] . ' ' . __('days');
                                }
                                if ($tpl['hours'] > 0) {
                                    echo ' ' . $tpl['hours'] . ' ' . __('hours');
                                }
                            }
                            ?></div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-12 pad-top">
                    <button type="button" class="btn btn-default" data-toggle="modal" data-target="#myModal">
                        <?php echo __('rental_terms'); ?>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3 pullright">
            <div class="row bgcar mright">
                <h4 class="col-sm-12 pt-1"><p class="display-4"><?php echo __('booking_search_details'); ?>:</p></h4>
                <div class="col-xs-2 col-sm-1 col-md-2">
                    <i class="fa fa-map-marker fa-2" aria-hidden="true"></i> 
                </div>
                <div class="col-xs-10 col-sm-11 col-md-10 pt-1">
                    <p class="nopadding"> <?php echo __('pick_up'); ?></p>
                    <p class="font-weight-medium nopadding"><?php echo $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location']; ?><br> <?php echo date('d M Y H:i', $tpl['pickup_date_time']); ?></p>
                </div>
                <div class="col-xs-2 col-sm-1 col-md-2">
                    <i class="fa fa-map-marker fa-3" aria-hidden="true"></i> 
                </div>
                <div class="col-xs-10 col-sm-11 col-md-10 pt-1">
                    <p class="nopadding"><?php echo __('drop_off'); ?></p>
                    <p class="font-weight-medium nopadding"><?php echo $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location']; ?><br> <?php echo date('d M Y H:i', $tpl['return_date_time']); ?></p>
                </div>
                <div class="column-sm-12"> 
                    <a type="button" href="<?php echo $tpl['option_arr_values']['car_search_url']; ?>" class="btn btn-primary pull-right btn-grey"><?php echo __('_edit'); ?></a>                         
                </div>
            </div>
        </div>
    </div>
    <div class="container row top-pad">
        <div class="col-sm-9">
            <h2 class="display-1 searchres">1. <?php echo __('extras_equipment'); ?></h2>
        </div>
        <div class="col-sm-12 col-md-9 border-1">
            <?php
            $count = 0;

            for ($i = 0; $i < count($tpl['extras']); $i++) {
                $value = $tpl['extras'][$i];
                $count++;
                ?>
                <div class="row pad-top pad-bottom-10">
                    <div class="col-sm-6 col-md-6">
                        <strong for="gz-res-config">
                            <?php echo $value['i18n'][$tpl['select_language']['id']]['extra']; ?>
                        </strong>
                        <br />
                        <?php echo $value['i18n'][$tpl['select_language']['id']]['description']; ?>
                    </div>
                    <div class="col-xs-2 col-sm-1" style="pading: 0;">
                        <?php
                        if ($value['extra_type'] == 'percount' || $value['extra_type'] == 'perdaycount') {
                            ?>
                            <select name="extra_value[<?php echo $value['id']; ?>]" style="width: 100%;">
                                <?php
                                for ($j = 1; $j <= 3; $j++) {
                                    ?>
                                    <option <?php echo (!empty($_POST['extra_value'][$value['id']]) && $_POST['extra_value'][$value['id']] == $j) ? "selected='selected'" : ""; ?> value="<?php echo $j; ?>"><?php echo $j; ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="col-xs-4 col-sm-2"><?php echo $extra_type[$value['extra_type']]; ?></div>
                    <?php
                    if ($value['extra_calculate'] == 'price') {
                        ?>
                        <div class="col-xs-4 col-sm-1 nopadding"><?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $value['extra_price']); ?></div>
                        <?php
                    } else {
                        ?>
                        <div class="col-xs-4 col-sm-1 nopadding"><?php echo $value['extra_price'] . '%'; ?></div>
                        <?php
                    }
                    ?>
                    <div class="col-xs-2 col-sm-1 nopadding">
                        <input class="sx-gc-ck extra" type="checkbox" <?php echo (!empty($_POST['extra_id'][$value['id']])) ? "checked='checked'" : ""; ?> value="<?php echo $value['id']; ?>" name="extra_id[<?php echo $value['id']; ?>]">
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-3 pull-right">
            <h3 class="searchres1 pad-bottom-10"><?php echo __('summary_of_charges'); ?></h3>
            <div class="row">
                <div class="col-xs-8 col-sm-8"><?php echo __('price'); ?>:</div>
                <div class="col-xs-4 col-sm-4" id="car_price"><?php echo $tpl['prices']['formated_car_price']; ?></div>
                <div class="col-xs-8 col-sm-8"><?php echo __('extra_price'); ?>:</div>
                <div class="col-xs-4 col-sm-4" id="extra_price"><?php echo $tpl['prices']['formated_extra_price']; ?></div>
                <div class="col-xs-8 col-sm-8"><?php echo __('discount'); ?>:</div>
                <div class="col-xs-4 col-sm-4" id="discount"><?php echo $tpl['prices']['formated_discount']; ?></div>
                <?php
                if ($_POST['age'] <= $tpl['option_arr_values']['age_for_tax'] && !empty($tpl['option_arr_values']['age_tax'])) {
                    $client_age_tax = __('client_age_tax');
                    ?>
                    <div class="col-xs-8 col-sm-8"><?php echo str_replace('{X}', $tpl['option_arr_values']['age_for_tax'], $client_age_tax); ?>:</div>
                    <div class="col-xs-4 col-sm-4" id="age_tax"><?php echo $tpl['prices']['formated_age_tax']; ?></div>
                    <?php
                }
                ?>
                <div class="col-xs-8 col-sm-8"><?php echo __('tax'); ?>:</div>
                <div class="col-xs-4 col-sm-4" id="tax"><?php echo $tpl['prices']['formated_tax']; ?></div>
                <div class="col-xs-8 col-sm-8"><?php echo __('deposit_price'); ?>:</div>
                <div class="col-xs-4 col-sm-4" id="deposit"><?php echo $tpl['prices']['formated_deposit']; ?></div>
                <div class="col-xs-12 col-sm-12 border-top-bottom">
                    <div class="col-xs-8 col-sm-8"><?php echo __('total_price'); ?>:</div>
                    <div class="col-xs-4 col-sm-4" id="total"><?php echo $tpl['prices']['formated_total']; ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="container row top-pad">
        <div class="col-sm-9">
            <h2 class="display-1 searchres">2. <?php echo __('personal_details'); ?></h2>
        </div>
        <div class="col-sm-9 border-1">
            <?php
            require_once 'booking_form.php';
            ?>
        </div>
        <div class="col-sm-3 pull-right">
            <h3 class="searchres1 pad-bottom-10"><?php echo __('included_your_rate'); ?></h3>
            <ul class="featureList"> 
                <li class="tick"><?php echo __('free_additional_driver'); ?></li>
                <li class="tick"><?php echo __('unlimited_kilometres'); ?></li>
                <li class="tick"><?php echo __('theft_insurance'); ?></li>
                <li class="tick"><?php echo __('fire_insurance'); ?></li>
                <li class="tick"><?php echo __('parties_liability'); ?></li>                         
                <li class="tick"><?php echo __('personal_insurance'); ?></li>
                <li class="tick"><?php echo __('cdw_insurance'); ?></li>                         
                <li class="tick"><?php echo __('road_assistance'); ?></li>                         
                <li class="tick"><?php echo __('phone_assistance'); ?></li>
                <li class="tick"><?php echo __('collection_airport'); ?></li>
                <li class="tick"><?php echo __('parking_airport'); ?></li>
                <li class="tick"><?php echo __('map_are'); ?></li>                         
                <li class="tick"><?php echo __('washing_offices'); ?></li>
                <li class="tick"><?php echo __('change_breakdown'); ?></li>
            </ul>
        </div>
    </div>
</form>
