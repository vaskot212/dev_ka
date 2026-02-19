<?php
$rand_code = "";
$length = 0;
for ($i = 0; $i < 6; $i++) {
    $rand_code .= chr(rand(65, 90));
}
$_SESSION[$this->controller->default_product][$this->controller->default_captcha] = $rand_code;
?>
<div class="col-sm-12">
    <legend><?php echo __('personal_details') ?></legend>
</div>
<?php if ($tpl['option_arr_values']['title'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="title"><?php echo __('booking_title'); ?>:</label>
        <select title="<?php echo __('booking_title'); ?>" name="title" id="type_id" class="form-control" <?php echo ($tpl['option_arr_values']['title'] == 3) ? " data-rule-required='true'" : ""; ?>>
            <option value="">---</option>
            <?php
            $title_arr = __('title_arr');
            foreach ($title_arr as $k => $v) {
                ?>
                <option <?php echo (!empty($_POST['title']) && $_POST['title'] == $k) ? "selected='selected'" : ""; ?> value="<?php echo $k; ?>" ><?php echo $v; ?></option>
                <?php
            }
            ?>
        </select>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['male'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="male"><?php echo __('male'); ?>:</label>
        <select title="<?php echo __('male'); ?>" name="male" id="male" class="form-control"  <?php echo ($tpl['option_arr_values']['male'] == 3) ? " data-rule-required='true'" : ""; ?>>
            <option value="">---</option>
            <?php
            $male_arr = __('male_arr');
            foreach ($male_arr as $k => $v) {
                ?>
                <option <?php echo (!empty($_POST['male']) && $_POST['male'] == $k) ? "selected='selected'" : ""; ?> value="<?php echo $k; ?>" ><?php echo $v; ?></option>
                <?php
            }
            ?>
        </select>
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['first_name'] != 1) { ?>
    <div class="control-group"></div>
    <div class="form-group col-sm-6">
        <label class="control-label" for="first_name"><?php echo __('first_name'); ?>:</label>
        <input id="first_name" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['first_name'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="first_name" size="25" value="<?php echo @$_POST['first_name']; ?>" title="<?php echo __('first_name'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['second_name'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="second_name"><?php echo __('second_name'); ?>:</label>
        <input id="second_name" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['second_name'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="second_name" size="25" value="<?php echo @$_POST['second_name']; ?>" title="<?php echo __('second_name'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['phone'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="phone"><?php echo __('phone'); ?>:</label>
        <input id="phone" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['phone'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="phone" size="25" value="<?php echo @$_POST['phone']; ?>" title="<?php echo __('phone'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['company'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="company"><?php echo __('company'); ?>:</label>
        <input id="company" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['company'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="company" size="25" value="<?php echo @$_POST['company']; ?>" title="<?php echo __('company'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['address_1'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="address_1"><?php echo __('address_1'); ?>:</label>
        <input id="address_1" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['address_1'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="address_1" size="25" value="<?php echo @$_POST['address_1']; ?>" title="<?php echo __('address_1'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['address_2'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="address_2"><?php echo __('address_2'); ?>:</label>
        <input id="address_2" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['address_2'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="address_2" size="25" value="<?php echo @$_POST['address_2']; ?>" title="<?php echo __('address_2'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['city'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="city"><?php echo __('city'); ?>:</label>
        <input id="city" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['city'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="city" size="25" value="<?php echo @$_POST['city']; ?>" title="<?php echo __('city'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
    
<?php if ($tpl['option_arr_values']['state'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="state"><?php echo __('state'); ?>:</label>
        <input id="state" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['state'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="state" size="25" value="<?php echo @$_POST['state']; ?>" title="<?php echo __('state'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['zip'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="zip"><?php echo __('zip'); ?>:</label>
        <input id="zip" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['zip'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="zip" size="25" value="<?php echo @$_POST['zip']; ?>" title="<?php echo __('zip'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['country'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="country"><?php echo __('country'); ?>:</label>
        <input id="country" class="form-control input-sm" <?php echo ($tpl['option_arr_values']['country'] == 3) ? "data-rule-required='true'" : ""; ?> type="text" name="country" size="25" value="<?php echo @$_POST['country']; ?>" title="<?php echo __('country'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['email'] != 1) { ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="email"><?php echo __('email'); ?>:</label>
        <input id="email" class="form-control input-sm"  <?php echo ($tpl['option_arr_values']['email'] == 3) ? "data-rule-required='true'" : ""; ?> type="email" name="email" size="25" value="<?php echo @$_POST['email']; ?>" title="<?php echo __('email'); ?>" placeholder="">
        <div class="control-group"></div>
    </div>
<?php } ?>
<div class="col-sm-12 top-pad">
    <legend><?php echo __('hotel_flight_info'); ?></legend>
</div>
<?php
if (!empty($tpl['pickup_location']['location_type']) && ($tpl['pickup_location']['location_type'] == 'office' || $tpl['pickup_location']['location_type'] == 'meet_and_deliver' || $tpl['pickup_location']['location_type'] == 'other')) {
    ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="meeting_place_name"><?php echo __('meeting_place_name'); ?>:</label>
        <input id="meeting_place_name" class="form-control input-sm" data-rule-required='true' type="text" name="meeting_place_name" size="25" value="" title="<?php echo __('meeting_place_name'); ?>" placeholder="<?php echo __('meeting_place_name'); ?>">
        <div class="control-group"></div>
    </div>
    <?php
} elseif (!empty($tpl['pickup_location']['location_type']) && $tpl['pickup_location']['location_type'] == 'hotel') {
    ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="hotel_name"><?php echo __('hotel_name'); ?>:</label>
        <input id="hotel_name" class="form-control input-sm" data-rule-required='true' type="text" name="hotel_name" size="25" value="" title="<?php echo __('hotel_name'); ?>" placeholder="<?php echo __('hotel_name'); ?>">
        <div class="control-group"></div>
    </div>
    <?php
} elseif (!empty($tpl['pickup_location']['location_type']) && $tpl['pickup_location']['location_type'] == 'port') {
    ?><div class="form-group col-sm-6">
        <label class="control-label" for="vessel_name"><?php echo __('vessel_name'); ?>:</label>
        <input id="vessel_name" class="form-control input-sm" data-rule-required='true' type="text" name="vessel_name" size="25" value="" title="<?php echo __('vessel_name'); ?>" placeholder="<?php echo __('vessel_name'); ?>">
        <div class="control-group"></div> 
    </div>
    <?php
} elseif (!empty($tpl['pickup_location']['location_type']) && $tpl['pickup_location']['location_type'] == 'airport') {
    ?><div class="form-group col-sm-6">
        <label class="control-label" for="flight_number"><?php echo __('flight_number'); ?>:</label>
        <input id="flight_number" class="form-control input-sm" data-rule-required='true' type="text" name="flight_number" size="25" value="" title="<?php echo __('flight_number'); ?>" placeholder="<?php echo __('flight_number'); ?>">
        <div class="control-group"></div>
    </div>
    <?php
}
?>
<?php
if ($tpl['option_arr_values']['enable_payment'] == 1) {
    ?>
    <div class="form-group col-sm-6">
        <label class="control-label" for="payment_method"><?php echo __('payment_method'); ?>:</label>
        <select title="<?php echo __('payment_method'); ?>" name="payment_method" id="payment_method" class="form-control" data-rule-required='true'>
            <option value="">---</option>
            <?php
            $payment_method_arr = __('payment_method_arr');
            foreach ($payment_method_arr as $k => $v) {
                if (($k == 'paypal' && $tpl['option_arr_values']['paypal_allow'] == '1') || ($k == 'authorize' && $tpl['option_arr_values']['authorize_allow'] == '1') || ($k == '2checkout' && $tpl['option_arr_values']['2checkout_allow'] == '1') || ($k == 'pay_arrival' && $tpl['option_arr_values']['pay_arrival_allow'] == '1') || ($k == 'credit_card' && $tpl['option_arr_values']['credit_card_allow'] == '1') || ($k == 'bank_acount' && $tpl['option_arr_values']['bank_acount_allow'] == '1')) {
                    ?>
                    <option value="<?php echo $k; ?>" ><?php echo $v; ?></option>
                    <?php
                }
            }
            ?>
        </select>
    </div>
    <div id="credit_card_details" style="display: none;">
        <div class="form-group col-sm-6">
            <label class="control-label" for="cc_type"><?php echo __('label_cc_type'); ?>:</label>
            <select title="<?php echo __('label_cc_type'); ?>" data-rule-required='true' name="cc_type" id="cc_type" class="form-control" >
                <option value="">---</option>
                <?php
                $cc_type = __('cc_type');
                foreach ($cc_type as $k => $v) {
                    ?>
                    <option value="<?php echo $k; ?>" ><?php echo $v; ?></option>
                    <?php
                }
                ?>
            </select>
            <div class="control-group"></div>
        </div>
        <div class="form-group col-sm-6">
            <label class="control-label" for="cc_num"><?php echo __('cc_num'); ?>:</label>
            <input data-rule-required='true' id="cc_num" class="form-control input-sm" type="text" name="cc_num" size="25" value="" title="<?php echo __('cc_num'); ?>" placeholder="<?php echo __('cc_num'); ?>">
            <div class="control-group"></div>
        </div>
        <div class="form-group col-sm-6">
            <label class="control-label" for="cc_code"><?php echo __('cc_code'); ?>:</label>
            <input data-rule-required='true' id="cc_code" class="form-control input-sm" type="text" name="cc_code" size="25" value="" title="<?php echo __('cc_code'); ?>" placeholder="<?php echo __('cc_code'); ?>">
            <div class="control-group"></div>
        </div>
        <div class="form-group col-sm-6">
            <label class="control-label" for="cc_exp_month"><?php echo __('cc_exp_date'); ?>:</label>
            <div class="input-group">
                <select title="<?php echo __('cc_exp_date'); ?>" data-rule-required='true' name="cc_exp_month" id="cc_exp_month" class="form-control medium left margin-right-5" >
                    <option value="">---</option>
                    <?php
                    $month_arr = __('month_arr');
                    foreach ($month_arr as $k => $v) {
                        ?>
                        <option value="<?php echo $k; ?>" ><?php echo $v; ?></option>
                        <?php
                    }
                    ?>
                </select>
                <select title="<?php echo __('cc_exp_date'); ?>" data-rule-required='true' name="cc_exp_year" id="cc_exp_year" class="form-control mini left margin-left-10" >
                    <option value="">---</option>
                    <?php
                    for ($v = date('Y'); $v <= date('Y') + 10; $v++) {
                        ?>
                        <option value="<?php echo $v; ?>" ><?php echo $v; ?></option>
                        <?php
                    }
                    ?>
                </select>
            </div>
            <div class="control-group"></div>
        </div>
    </div>
    <div id="bank_acount_details" style="display: none;">
        <div class="form-group col-sm-12">
            <label class="control-label" for=""><?php echo __('bank_info'); ?>:</label>
            <span><?php echo $tpl['option_arr_values']['bank_account_info']; ?></span>
        </div>
    </div>
<?php } ?>
<?php if ($tpl['option_arr_values']['additional'] != 1) { ?>
    <div class="form-group col-sm-12">
        <label class="control-label" for="additional"><?php echo __('additional'); ?>:</label>
        <textarea <?php echo ($tpl['option_arr_values']['additional'] == 3) ? "data-rule-required='true'" : ""; ?> name="additional" class="form-control" title="<?php echo __('additional'); ?>"><?php echo @$_POST['additional']; ?></textarea>
    </div>
    <?php
}
?>
<div id="error-container" class="col-sm-12 col-md-12 row">
    <?php /*
      if (!empty($_SESSION['err']['captcha'])) {
      ?>
      <label id="captcha-id-error" class="error" for="captcha-id"><?php echo __('vertification_code_not_correct'); ?></label>
      <?php
      unset($_SESSION['err']['captcha']);
      } */
    ?>
</div>
<label id="recaptcha-id-error" class="error" style="display: none;" ><?php echo __('vertification_code_not_correct'); ?></label>
<div class="col-md-12">
    <div class="col-sm-6 pad-top">
        <?php
        if ($tpl['option_arr_values']['show_captcha'] != 1) {
            ?>
            <div id="capcha"></div>
            <br>
        <?php } ?>
    </div>
    <div class="col-sm-6 pad-top">
        <a data-style="expand-left" href="javascript:" class="btn btn-success btn-theme sharp btn-lg pull-right ladda-button" id="details_frm_btn_id" autocomplete="off" value="<?php echo __('booking'); ?>" name="submit" tabindex="9" type="submit">
            <span class="ladda-label"><?php echo __('continue'); ?></span>
            <span class="ladda-spinner"></span>
        </a>
    </div>
</div>
<?php /*
  if ($tpl['option_arr_values']['show_terms'] != 1) {
  ?>
  <div class="form-group height-50 text-center col-sm-6">
  <input id="terms" name="terms" data-rule-required='true' type="checkbox" value="1" title="<?php echo __('terms_and_conditional'); ?>" />
  <?php echo __('accept_with'); ?>&nbsp;<a href="javascript: void;" id="terms_link" ><?php echo __('terms_and_conditional'); ?></a>
  <div id="dialogTerms" title="<?php echo htmlspecialchars(__('dialogTermsTitle')); ?>" style="display:none">
  <p><?php echo $tpl['option_arr_values']['terms']; ?></p>
  </div>
  </div>
  <?php
  } */
?>
<?php ?>
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><?php echo __('terms_and_conditional'); ?></h4>
            </div>
            <div class="modal-body">
                <p><?php echo $tpl['option_arr_values']['terms']; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>
<?php
?>