<?php
$rand_code = "";
$length = 0;
for ($i = 0; $i < 6; $i++) {
    $rand_code .= chr(rand(65, 90));
}
$_SESSION[$this->controller->default_product][$this->controller->default_captcha] = $rand_code;
?>

<!-- booking form -->
<div class="mt-3 rounded-2 shadow-sm overflow-hidden bg-white card p-0">
  <div class="complete-booking p-4 rounded-2 coverage">
    <div class="complete-booking d-flex align-items-center gap-2">
      <div class="text-brand">
        <h3 class="mb-0">Complete Your Booking</h3>
       </div>
    </div>
  </div>

  <div class="p-4">
    <div class="row">
      <div class="col-md-12">

        <!-- Error header the script expects to toggle -->
        <div id="error-header-id" class="alert alert-danger d-none" role="alert" style="display:none;">
          <!-- The validator will show this when errors exist -->
        </div>

        <!-- START: Fields mapped to backend names/ids -->
        <div class="row">
          <?php if ($tpl['option_arr_values']['first_name'] != 1) { ?>
            <div class="col-md-6 mb10">
              <div class="field-set">
                <input
                  type="text"
                  name="first_name"
                  id="first_name"
                  class="form-control"
                  placeholder="Name"
                  value="<?php echo @$_POST['first_name']; ?>"
                  <?php echo ($tpl['option_arr_values']['first_name'] == 3) ? 'data-rule-required="true"' : ''; ?>>
              </div>
            </div>
          <?php } ?>

          <?php if ($tpl['option_arr_values']['second_name'] != 1) { ?>
            <div class="col-md-6 mb10">
              <div class="field-set">
                <input
                  type="text"
                  name="second_name"
                  id="second_name"
                  class="form-control"
                  placeholder="Surname"
                  value="<?php echo @$_POST['second_name']; ?>"
                  <?php echo ($tpl['option_arr_values']['second_name'] == 3) ? 'data-rule-required="true"' : ''; ?>>
              </div>
            </div>
          <?php } ?>

          <?php if ($tpl['option_arr_values']['email'] != 1) { ?>
            <div class="col-md-6 mb10">
              <div class="field-set">
                <input
                  type="email"
                  name="email"
                  id="email"
                  class="form-control"
                  placeholder="Your Email"
                  value="<?php echo @$_POST['email']; ?>"
                  <?php echo ($tpl['option_arr_values']['email'] == 3) ? 'data-rule-required="true" data-rule-email="true"' : ''; ?>>
              </div>
            </div>
          <?php } ?>

          <?php if (($tpl['option_arr_values']['age'] ?? 2) != 1) { ?>
            <div class="col-md-6 mb10">
              <div class="field-set">
                <!-- Real data for backend/validation -->
                <input type="hidden" name="age" id="age" value="<?php echo (int)@$_POST['age']; ?>">
                <!-- Only visible (disabled) -->
                <input
                  type="text"
                  id="age_display"
                  class="form-control"
                  placeholder="<?php echo htmlspecialchars(__('drivers_age') ?: "Driver's age"); ?>"
                  value="<?php echo __('drivers_age') ?: "Driver's age"; ?>: <?php echo (int)@$_POST['age']; ?>+"
                  disabled
                >
              </div>
            </div>
          <?php } ?>

          <?php if ($tpl['option_arr_values']['phone'] != 1) { ?>
            <div class="col-md-6 mb10">
              <div class="field-set">
                <input
                  type="text"
                  name="phone"
                  id="phone"
                  class="form-control"
                  placeholder="Mobile Phone"
                  value="<?php echo @$_POST['phone']; ?>"
                  <?php echo ($tpl['option_arr_values']['phone'] == 3) ? 'data-rule-required="true"' : ''; ?>>
              </div>
            </div>
          <?php } ?>

          <!-- Flight / Hotel / Vessel / Meeting place — original location-type logic -->
          <div class="col-md-6 mb10">
            <div class="field-set">
              <?php
              if (!empty($tpl['pickup_location']['location_type']) && ($tpl['pickup_location']['location_type'] == 'office' || $tpl['pickup_location']['location_type'] == 'meet_and_deliver' || $tpl['pickup_location']['location_type'] == 'other')) {
                ?>
                  <input
                    type="text"
                    name="meeting_place_name"
                    id="meeting_place_name"
                    class="form-control"
                    placeholder="<?php echo __('meeting_place_name'); ?>"
                    title="<?php echo __('meeting_place_name'); ?>"
                    data-rule-required="true"
                  >
                <?php
              } elseif (!empty($tpl['pickup_location']['location_type']) && $tpl['pickup_location']['location_type'] == 'hotel') {
                ?>
                  <input
                    type="text"
                    name="hotel_name"
                    id="hotel_name"
                    class="form-control"
                    placeholder="<?php echo __('hotel_name'); ?>"
                    title="<?php echo __('hotel_name'); ?>"
                    data-rule-required="true"
                  >
                <?php
              } elseif (!empty($tpl['pickup_location']['location_type']) && $tpl['pickup_location']['location_type'] == 'port') {
                ?>
                  <input
                    type="text"
                    name="vessel_name"
                    id="vessel_name"
                    class="form-control"
                    placeholder="<?php echo __('vessel_name'); ?>"
                    title="<?php echo __('vessel_name'); ?>"
                    data-rule-required="true"
                  >
                <?php
              } elseif (!empty($tpl['pickup_location']['location_type']) && $tpl['pickup_location']['location_type'] == 'airport') {
                ?>
                  <input
                    type="text"
                    name="flight_number"
                    id="flight_number"
                    class="form-control"
                    placeholder="Flight number"
                    title="<?php echo __('flight_number'); ?>"
                    data-rule-required="true"
                    value="<?php echo @$_POST['flight_number']; ?>"
                  >
                <?php
              } else {
                // Fallback (no special location): optional flight number
                ?>
                  <input
                    type="text"
                    name="flight_number"
                    id="flight_number"
                    class="form-control"
                    placeholder="Flight number"
                    value="<?php echo @$_POST['flight_number']; ?>"
                  >
                <?php
              }
              ?>
            </div>
          </div>
        </div>

        <!-- Message (maps to 'additional') -->
        <?php if ($tpl['option_arr_values']['additional'] != 1) { ?>
          <div class="field-set mb20">
            <textarea
              name="additional"
              id="message"
              class="form-control"
              placeholder="Your Message"
              <?php echo ($tpl['option_arr_values']['additional'] == 3) ? 'data-rule-required="true"' : ''; ?>
            ><?php echo @$_POST['additional']; ?></textarea>
          </div>
        <?php } ?>

        <!-- Payment section -->
        <?php if ($tpl['option_arr_values']['enable_payment'] == 1) { ?>
          <div class="panel panel-default border-0 rounded-2 mb-3">
            <div class="panel-heading border-0 p-3">
              <h3 class="panel-title m-0"><?php echo __('payment_details'); ?></h3>
            </div>
            <div class="panel-body border-0 p-3">
              <div class="row">
                <div class="form-group col-md-6 col-sm-12">
                  <label class="control-label" for="payment_method"><?php echo __('payment_method'); ?>:</label>
                  <select
                    title="<?php echo __('payment_method'); ?>"
                    name="payment_method"
                    id="payment_method"
                    class="form-control"
                    data-rule-required="true">
                    <option value="">---</option>
                    <?php
                    $payment_method_arr = __('payment_method_arr');
                    foreach ($payment_method_arr as $k => $v) {
                      if (
                        ($k == 'paypal' && $tpl['option_arr_values']['paypal_allow'] == '1') ||
                        ($k == 'authorize' && $tpl['option_arr_values']['authorize_allow'] == '1') ||
                        ($k == '2checkout' && $tpl['option_arr_values']['2checkout_allow'] == '1') ||
                        ($k == 'pay_arrival' && $tpl['option_arr_values']['pay_arrival_allow'] == '1') ||
                        ($k == 'credit_card' && $tpl['option_arr_values']['credit_card_allow'] == '1') ||
                        ($k == 'bank_acount' && $tpl['option_arr_values']['bank_acount_allow'] == '1')
                      ) {
                        ?>
                        <option value="<?php echo $k; ?>"><?php echo $v; ?></option>
                      <?php
                      }
                    }
                    ?>
                  </select>
                </div>

                <div id="credit_card_details" style="display:none;">
                  <div class="form-group col-md-6 col-sm-12">
                    <label class="control-label" for="cc_type"><?php echo __('label_cc_type'); ?>:</label>
                    <select title="<?php echo __('label_cc_type'); ?>" data-rule-required="true" name="cc_type" id="cc_type" class="form-control">
                      <option value="">---</option>
                      <?php
                      $cc_type = __('cc_type');
                      foreach ($cc_type as $k => $v) { ?>
                        <option value="<?php echo $k; ?>"><?php echo $v; ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <div class="form-group col-md-6 col-sm-12">
                    <label class="control-label" for="cc_num"><?php echo __('cc_num'); ?>:</label>
                    <input data-rule-required="true" id="cc_num" class="form-control input-md" type="text" name="cc_num" placeholder="<?php echo __('cc_num'); ?>">
                  </div>
                  <div class="form-group col-md-6 col-sm-12">
                    <label class="control-label" for="cc_code"><?php echo __('cc_code'); ?>:</label>
                    <input data-rule-required="true" id="cc_code" class="form-control input-md" type="text" name="cc_code" placeholder="<?php echo __('cc_code'); ?>">
                  </div>
                  <div class="form-group col-md-6 col-sm-12">
                    <label class="control-label" for="cc_exp_month"><?php echo __('cc_exp_date'); ?>:</label>
                    <div class="input-group">
                      <select title="<?php echo __('cc_exp_date'); ?>" data-rule-required="true" name="cc_exp_month" id="cc_exp_month" class="form-control">
                        <option value="">---</option>
                        <?php
                        $month_arr = __('month_arr');
                        foreach ($month_arr as $k => $v) { ?>
                          <option value="<?php echo $k; ?>"><?php echo $v; ?></option>
                        <?php } ?>
                      </select>
                      <select title="<?php echo __('cc_exp_date'); ?>" data-rule-required="true" name="cc_exp_year" id="cc_exp_year" class="form-control">
                        <option value="">---</option>
                        <?php for ($v = date('Y'); $v <= date('Y') + 10; $v++) { ?>
                          <option value="<?php echo $v; ?>"><?php echo $v; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div id="bank_acount_details" style="display:none;">
                  <div class="form-group col-md-6 col-sm-12">
                    <label class="control-label"><?php echo __('bank_info'); ?>:</label>
                    <span><?php echo $tpl['option_arr_values']['bank_account_info']; ?></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php } ?>

        <!-- Error container for jQuery Validate (must be simple block, not grid) -->
        <div id="error-container" class="mb-3" aria-live="polite"></div>
        <label id="recaptcha-id-error" class="error" style="display:none;"><?php echo __('vertification_code_not_correct'); ?></label>

        <div class="col-sm-12">
          <div class="row mb-4">
            <div class="col-sm-6 pt-2 justify-content-center align-self-center">
              <?php if ($tpl['option_arr_values']['show_captcha'] != 1) { ?>
                <div id="capcha"></div>
                <br>
              <?php } ?>
            </div>

            <!-- Terms toggle (maps to name="terms") -->
            <div class="toggle-switch mb-3">
              <input type="checkbox" id="termsToggle" name="terms" value="1" class="checkterms" data-rule-required="true" <?php echo !empty($_POST['terms']) ? 'checked' : ''; ?>>
              <label for="termsToggle">
                <?php echo __('read_and_agreed'); ?>
                <a href="#" class="readmore" data-bs-toggle="modal" data-bs-target="#ModalTerms"><?php echo __('rental_terms_conditions'); ?></a>
                <?php echo __('and'); ?>
                <a href="#" data-bs-toggle="modal" data-bs-target="#privacyPolicy"><?php echo htmlspecialchars(__('privacy_policy')); ?></a>.
              </label>
            </div>

            <!-- Submit trigger the JS expects -->
            <div class="col-md-4 text-start mt-3">
              <a
                onclick="try{ if(window.gtag_report_conversion){ gtag_report_conversion('<?php echo INSTALL_URL; ?>reservation.html'); } }catch(e){}"
                data-rule-required="true"
                href="javascript:"
                class="btn btn-fullwidth btn-effect p-3 ripple-surface mt-3 mb-4 ladda-button"
                id="details_frm_btn_id"
                autocomplete="off"
                name="submit"
                tabindex="9">
                <?php echo __('checkout'); ?>
              </a>
            </div>

          </div>
        </div>

        <!-- Success/Error placeholders from new layout (optional, harmless) -->
        <div id="success_message" class="success" style="display:none;">
          Your message has been sent successfully. Refresh this page if you want to send more messages.
        </div>
        <div id="error_message" class="error" style="display:none;">
          Sorry there was an error sending your form.
        </div>
        <!-- END: Fields -->

      </div>
    </div>
  </div>
</div>
<!-- //booking form -->

<!-- terms -->
<div class="modal fade" id="ModalTerms" tabindex="-1" role="dialog" aria-labelledby="termsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header p-1">
        <h5 class="modal-title p-0 pl-2" id="exampleModalLabel"><?php echo htmlspecialchars(__('dialogTermsTitle')); ?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <?php echo $tpl['option_i18n'][$tpl['select_language']['id']]['terms']; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-block btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- //terms -->

<!-- privacy policy-->
<div class="modal fade" id="privacyPolicy" tabindex="-1" role="dialog" aria-labelledby="privacyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header p-1">
        <h5 class="modal-title p-0 pl-2" id="privacyModalLabel"><?php echo htmlspecialchars(__('privacy_policy')); ?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body pl-md-5 pr-3 pr-md-5 pt-0 pt-md-4">
        <?php echo $tpl['option_i18n'][$tpl['select_language']['id']]['privacy_policy']; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-block btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<!-- // privacy policy -->