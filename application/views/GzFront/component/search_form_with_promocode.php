<?php
$country_arr = __('country_arr');
?>
<div class="searchform col-lg-10">
    <form id="gz-offer-request-form" class="" onsubmit="" method="post" action="<?php echo $tpl['option_arr_values']['car_listing_url']; ?>" name="offer_request">
        <div class="data-time-div col-sm-12 col-md-12">
            <div class="item-span col-sm-12 col-md-12">
                <label class="p-0 m-0">
                    <strong><?php echo __('pickup_location'); ?></strong>
                </label>
                <div id="gz-js-pickup-location-pu" class="ddlist-wrapper sx-res-ddlist-wrapper sx-res-pu-location" style="position: relative;">
                    <div class="has-feedback">
                        <select  data-rule-required="true" required="required"  id="pickup_location" class="form-control check-availability" name="pickup_location"    >
                            <option value=""><?php echo __('select_location'); ?></option>
                            <?php
                            $i = 1;
                            foreach ($tpl['location'] as $key => $value) {
                                ?>
                                <option <?php echo ((!empty($_SESSION['front_remember']['pickup_location']) && $_SESSION['front_remember']['pickup_location'] == $value['id']) || (empty($_SESSION['front_remember']['pickup_location']) && $value['id'] == '1')) ? "selected='selected'" : ''; ?> value="<?php echo $value['id']; ?>" data-key="<?php echo $i; ?>">
                                    <?php echo $value['i18n'][$tpl['select_language']['id']]['location']; ?>
                                </option>
                                <?php
                                $i++;
                            }
                            ?>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="#202f4d" class="iconmark" width="24" height="24" viewBox="0 0 24 24"><path d="M12 0c-4.198 0-8 3.403-8 7.602 0 6.243 6.377 6.903 8 16.398 1.623-9.495 8-10.155 8-16.398 0-4.199-3.801-7.602-8-7.602zm0 11c-1.657 0-3-1.343-3-3s1.342-3 3-3 3 1.343 3 3-1.343 3-3 3z"></path></svg>
                    </div>
                </div>
            </div>
            <div class="item-span col-md-12 col-sm-12">
                <label class="return_to_pickup_location">
                    <input type="checkbox" checked="checked" id="return_to_pickup_location" name="return_to_pickup_location" value="1" />
                    <strong><?php echo __('return_to_pickup_location'); ?></strong>
                </label>
            </div>
            <div id="return-location-div-id" class="item-span col-sm-12 col-md-12" style="display: none;">
                <label class="p-0 m-0">
                    <strong><?php echo __('return_location'); ?></strong>
                </label>
                <div id="gz-js-return-location-pu" class="ddlist-wrapper sx-res-ddlist-wrapper sx-res-pu-location" style="position: relative; ">
                    <div class="has-feedback">
                        <select type="text" id="return_location" class="form-control" name="return_location"  data-rule-required='true' placeholder="<?php echo __('pickup_location'); ?>" >
                            <option value=""><?php echo __('select_location'); ?></option>
                            <?php
                            $i = 1;
                            foreach ($tpl['location'] as $key => $value) {
                                ?>
                                <option <?php echo ((!empty($_SESSION['front_remember']['return_location']) && $_SESSION['front_remember']['return_location'] == $value['id']) || (empty($_SESSION['front_remember']['pickup_location']) && $value['id'] == '1')) ? "selected='selected'" : ''; ?> value="<?php echo $value['id']; ?>" data-key="<?php echo $i; ?>">
                                    <?php echo $value['i18n'][$tpl['select_language']['id']]['location']; ?>
                                </option>
                                <?php
                                $i++;
                            }
                            ?>
                        </select>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="#202f4d" class="iconmark" width="24" height="24" viewBox="0 0 24 24"><path d="M12 0c-4.198 0-8 3.403-8 7.602 0 6.243 6.377 6.903 8 16.398 1.623-9.495 8-10.155 8-16.398 0-4.199-3.801-7.602-8-7.602zm0 11c-1.657 0-3-1.343-3-3s1.342-3 3-3 3 1.343 3 3-1.343 3-3 3z"></path></svg>
                    </div>
                </div>
            </div>
            <div class="item-span col-sm-12 col-md-12 padding-0">
                <span class="col-md-6 col-lg-3">
                    <label class="p-0 m-0">
                        <strong><?php echo __('pickup'); ?></strong>
                    </label>
                    <div class="has-feedback">
                        <span class="fa fa-calendar form-control-feedback" aria-hidden="true"></span>
                        <input readonly='true' name="pickup" required="required" class="form-control input-sm" type="text" id="pickup-date-id" value="<?php echo (!empty($_SESSION['front_remember']['pickup'])) ? $_SESSION['front_remember']['pickup'] : date($tpl['option_arr_values']['date_format'], (time() + 86400)); ?>" date-format="<?php echo $tpl['js_format']; ?>" first-day="<?php echo $tpl['option_arr_values']['week_first_day']; ?>" data-rule-required='true' style="cursor: pointer; background-color: #fff;"/>
                    </div>
                </span>
                <span class="col-md-6 col-lg-3">
                    <label class="p-0 m-0">
                        <strong><?php echo __('pickup_time'); ?></strong>
                    </label>
                    <div class="has-feedback">
                        <span class="fa fa-clock-o form-control-feedback" aria-hidden="true"></span>
                        <?php
                        $start = strtotime('12:00 AM');
                        $end = strtotime('11:59 PM');
                        ?>
                        <select name="pickup_time" required="required" id="pickup-time" type="text" placeholder="<?php echo __('pickup_time'); ?>" class="form-control input-sm" data-rule-required='true' style="cursor: pointer; background-color: #fff;">
                            <?php for ($i = $start; $i <= $end; $i+=1800) { ?>  
                                <option <?php echo (date('G:i', $i) == '10:00') ? "selected='selected'" : ""; ?> value='<?php echo date('G:i', $i); ?>'><?php echo date('G:i', $i); ?></option>;
                            <?php } ?>
                        </select>
                    </div>
                </span>
                <span class="col-md-6 col-lg-3">
                    <label class="p-0 m-0">
                        <strong><?php echo __('return'); ?></strong>
                    </label>
                    <div class="has-feedback">
                        <span class="fa fa-calendar form-control-feedback" aria-hidden="true"></span>
                        <input readonly='true' name="return" required="required" class="form-control input-sm" type="text" id="return-date-id" value="<?php echo (!empty($_SESSION['front_remember']['return'])) ? $_SESSION['front_remember']['return'] : date($tpl['option_arr_values']['date_format'], (time() + 2 * 86400)); ?>" date-format="<?php echo $tpl['js_format']; ?>" first-day="<?php echo $tpl['option_arr_values']['week_first_day']; ?>" data-rule-required='true' style="cursor: pointer; background-color: #fff;"/>
                    </div>
                </span>
                <span class="col-md-6 col-lg-3">
                    <label class="p-0 m-0">
                        <strong><?php echo __('return_time'); ?></strong>
                    </label>
                    <div class="has-feedback">
                        <span class="fa fa-clock-o form-control-feedback" aria-hidden="true"></span>
                        <select required="required" id="return-time" placeholder="<?php echo __('return_time'); ?>" name="return_time" class="form-control input-sm" data-rule-required='true' style="cursor: pointer; background-color: #fff;">
                            <?php for ($i = $start; $i <= $end; $i+=1800) { ?>  
                                <option <?php echo (date('G:i', $i) == '10:00') ? "selected='selected'" : ""; ?> value='<?php echo date('G:i', $i); ?>'><?php echo date('G:i', $i); ?></option>;
                            <?php } ?>
                        </select>
                    </div>
                </span>
            </div>
            <div class="item-span col-sm-12 padding-0">
                <div class="item-span col-md-6 col-lg-3">
                    <label class="p-0 m-0">
                        <strong><?php echo __('promo_code'); ?></strong>
                    </label>
                    <div class="has-feedback">
                        <span class="fa fa-certificate form-control-feedback" aria-hidden="true"></span>
                        <input  placeholder="<?php echo __('promo_code'); ?>" name="promo_code" class="form-control input-sm" type="text" id="promo_code" value="<?php echo (!empty($_SESSION['front_remember']['promo_code'])) ? $_SESSION['front_remember']['promo_code'] : 'SPECIAL15'; ?>"/>
                    </div>
                </div>
                <div class="item-span col-md-6 col-lg-3">
                    <label class="p-0 m-0">
                        <strong><?php echo __('drivers_age'); ?></strong>
                    </label>
                    <div class="has-feedback">
                        <select required="required" name="age" id="rental_age" class="form-control check-availability" placeholder="<?php echo __('drivers_age'); ?>" data-rule-required='true'>
                            <option value=""><?php echo __('drivers_age'); ?></option>
                            <?php for ($i = 21; $i < 30; $i++) {
                                ?>
                                <option <?php echo (((!empty($_SESSION['front_remember']['age'])) && $_SESSION['front_remember']['age'] == $i) || ((empty($_SESSION['front_remember']['age'])) && $i == 26)) ? "selected='selected'" : ""; ?> value="<?php echo $i ?>">
                                    <?php echo ($i < 10) ? '0' . $i : $i; ?>
                                </option>
                                <?php
                            }
                            ?>
                            <option value="30+">30+</option>
                        </select>
                    </div>
                </div>
                <div class="item-span col-md-6 col-sm-6">
                    <label class="p-0 m-0">
                        &nbsp;
                    </label>
                    <button data-style="expand-left" class="btn btn-submit btn-theme btn-block ladda-button" style="z-index: 1;" autocomplete="off" value="<?php echo __('continue'); ?>" name="continue" type="submit">
                        <span class="ladda-label"><?php echo __('search_for_rent_a_car'); ?></span>
                        <span class="ladda-spinner"></span>
                    </button>
                </div>
            </div>
        </div>
        <input type="hidden" name="pickup_id" value="<?php echo (!empty($_SESSION['front_remember']['pickup_id'])) ? $_SESSION['front_remember']['pickup_id'] : '' ?>" id="pickup_id"/>
        <input type="hidden" name="return_id" value="<?php echo (!empty($_SESSION['front_remember']['return_id'])) ? $_SESSION['front_remember']['return_id'] : '' ?>" id="return_id"/>
        <input type="hidden" name="subimt_search" value="1" id="subimt_search"/>
    </form>
</div>