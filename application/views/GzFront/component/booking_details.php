<?php
$duration_arr = __('duration_arr');
$extra_type = __('extra_type');
$transmission_array = __('transmission_array');
?>
<form name="ABCBookingForm" id="gz-rental-booking-form-id" action="<?php $tpl['option_arr_values']['car_booking_url']; ?>" method="post"> 
    <div class="d-flex flex-row flex-wrap my-flex-container">                     
        <div class="container ml-0 mr-0 mt-5 p-0"> 
            <div class="row border-bottom-1 mt-2 pt-3 justify-content-end">
                <div class="col-12 pl-0 col-md-9 col-lg-10"> 
                    <h2 class="searchres"><?php echo __('about_car_rental'); ?></h2>
                </div>
                <div class="col-12 navbar btn-toolbar col-md-3 col-lg-2">
                    <a href="<?php echo $tpl['option_arr_values']['car_search_url']; ?>" class="btn btn-sm ml-auto btn-success rounded"> <?php echo __('back_search_results'); ?></a>
                </div>
            </div>
            <div class="row mt-2 mb-2">
                <div class="col-sm-5 col-md-6 text-left pl-0 col-lg-3">
                    <?php
                    if (!empty($tpl['images'][0]['medium'])) {
                        $file = UPLOAD_PATH . 'cars/medium/' . $tpl['images'][0]['medium'];
                    }
                    if (!empty($tpl['images'][0]['medium']) && file_exists($file)) {
                        ?>
                        <img width="200" src="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/medium/<?php echo $tpl['images'][0]['medium']; ?>">
                        <?php } else {
                            ?> <img width="200" src="<?php echo INSTALL_URL ?>application/web/img/no-image.png">    
                                <?php
                            }
                            ?>
                            </div>
                            <div class="text-left pt-4 car-description p-0 col-sm-6 col-lg-3">
                                <p class="h5 p-0 m-0 text-dark"><?php echo $tpl['car']['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $tpl['car']['i18n'][$tpl['select_language']['id']]['model']; ?></p>
                                <p class="h6 p-0 m-0 "><?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?></p>
                                <div class="pt-1 mt-1"> 
                                    <h5 class="pl-0 text-muted d-inline"><?php echo $tpl['prices']['formated_total']; ?></h5>
                                    <h5 class="pl-1 text-muted d-inline"><?php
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
                                        ?></span></h5>
                                </div>
                            </div>                             
                            <div class="pt-4 col-sm-6 col-md-6 col-lg-3">
                                <div class="row align-middle">
                                    <div class="col-2 px-2"> 
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"><path d="M12 2c3.196 0 6 2.618 6 5.602 0 2.238-1.058 3.488-2.659 5.381-1.078 1.274-2.303 2.722-3.341 4.697-1.038-1.976-2.263-3.423-3.341-4.697-1.601-1.893-2.659-3.143-2.659-5.381 0-2.984 2.804-5.602 6-5.602zm0-2c-4.198 0-8 3.403-8 7.602 0 6.243 6.377 6.903 8 16.398 1.623-9.495 8-10.155 8-16.398 0-4.199-3.801-7.602-8-7.602zm0 11c-1.657 0-3-1.343-3-3s1.343-3 3-3 3 1.343 3 3-1.343 3-3 3z"/></svg> 
                                    </div>                                     
                                    <div class="col-10 px-2 locationpick"> 
                                        <p class="h5 align-top text-info"><?php echo __('pick_up'); ?></p> 
                                        <p class="col-sm-12 p-0"><?php echo $tpl['pickup_location']['i18n'][$tpl['select_language']['id']]['location']; ?><br> <?php echo date('d M Y H:i', $tpl['pickup_date_time']); ?></p> 
                                    </div>                                     
                                </div>                                 
                            </div>                             
                            <div class="pt-4 col-sm-6 col-md-6 col-lg-3">
                                <div class="row align-middle">
                                    <div class="col-2 px-2"> 
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"><path d="M12 2c3.196 0 6 2.618 6 5.602 0 2.238-1.058 3.488-2.659 5.381-1.078 1.274-2.303 2.722-3.341 4.697-1.038-1.976-2.263-3.423-3.341-4.697-1.601-1.893-2.659-3.143-2.659-5.381 0-2.984 2.804-5.602 6-5.602zm0-2c-4.198 0-8 3.403-8 7.602 0 6.243 6.377 6.903 8 16.398 1.623-9.495 8-10.155 8-16.398 0-4.199-3.801-7.602-8-7.602zm0 11c-1.657 0-3-1.343-3-3s1.343-3 3-3 3 1.343 3 3-1.343 3-3 3z"/></svg> 
                                    </div>                                     
                                    <div class="col-10 px-2 locationpick"> 
                                        <p class="h5 align-top text-info"><?php echo __('drop_off'); ?></p> 
                                        <p class="col-sm-12 p-0"><?php echo $tpl['return_location']['i18n'][$tpl['select_language']['id']]['location']; ?><br> <?php echo date('d M Y H:i', $tpl['return_date_time']); ?></p> 
                                    </div>
                                </div>                                 
                            </div>
                            </div>
                            <div class="row p-0">
                                <div class="col navbar btn-toolbar">
                                    <a type="button" href="<?php echo $tpl['option_arr_values']['car_search_url']; ?>" class="btn ml-auto btn-sm btn-success rounded"><?php echo __('_edit'); ?></a> 
                                </div>


                            </div>

                            <!-- extras & additionals-->                   
                            <div class="col-12 col-sm-12 col-md-8 p-0 border-1 rounded form-check additionals">
                                <div class="col-sm-12 mb-3 p-0"> 
                                    <h2 class="searchres p-2 bg-success-book text-light rounded"><?php echo __('extras_equipment'); ?></h2> 
                                </div>
                                <?php
                                foreach ($tpl['extras'] as $key => $value) {
                                    ?>                    
                                    <div class="row p-0">
                                        <div class="col-12 col-sm-12 col-lg-6 justify-content-center align-self-center"> 
                                            <strong for="gz-res-config"><?php echo $value['i18n'][$tpl['select_language']['id']]['extra']; ?></strong>
                                            <p><?php echo $value['i18n'][$tpl['select_language']['id']]['description']; ?></p>
                                        </div>                             
                                        <div class="col-2 col-sm-2 col-lg-1 justify-content-center align-self-center"> 
                                            <?php
                                            if ($value['extra_type'] == 'percount') {
                                                ?>

                                                X <?php echo $_POST['extra_value'][$value['id']]; ?>

                                                <?php
                                            }
                                            ?>
                                        </div>                             
                                        <div class="col-4 col-sm-4 col-lg-2 justify-content-center text-right align-self-center"><?php echo $extra_type[$value['extra_type']]; ?></div>                             
                                        <div class="col-4 col-sm-4 col-lg-2 justify-content-center align-self-center"><?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], @$tpl['extra_prices'][$value['id']]); ?></div>                             

                                    </div>
                                    <?php
                                }
                                ?>
                            </div>  

                            <!-- //extras & additionals--> 

                            <div class="col-12 col-sm-12 col-md-4 col-lg-4 mt-0">
                                <div class="col-sm-12 pt-3 pl-0 mb-4">
                                    <p class="col-sm-12 text-left h4  text-primary"><?php echo __('summary_of_charges'); ?></p> 
                                </div>
                                <div class="row text-left bg-summary rounded pt-3"> 
                                    <div class="col-8 col-sm-6"><?php echo __('price'); ?>:</div>                             
                                    <div class="col-4 col-sm-6" id="car_price"><?php echo $tpl['prices']['formated_car_price']; ?></div>                             
                                    <div class="col-8 col-sm-6"><?php echo __('extra_price'); ?>:</div>                             
                                    <div class="col-4 col-sm-6 id="extra_price""><?php echo $tpl['prices']['formated_extra_price']; ?></div>                             
                                    <div class="col-8 col-sm-6" ><?php echo __('discount'); ?>:</div>                             
                                    <div class="col-4 col-sm-6"><?php echo $tpl['prices']['formated_discount']; ?></div>                             
                                    <div class="col-8 col-sm-6" id="discount"><?php echo $tpl['prices']['formated_discount']; ?></div> 
                                    <?php
                                    if ($_POST['age'] <= $tpl['option_arr_values']['age_for_tax'] && !empty($tpl['option_arr_values']['age_tax'])) {
                                        $client_age_tax = __('client_age_tax');
                                        ?>                            
                                        <div class="col-4 col-sm-6"><?php echo str_replace('{X}', $tpl['option_arr_values']['age_for_tax'], $client_age_tax); ?>:</div>
                                        <div class="col-4 col-sm-6" id="age_tax"><?php echo $tpl['prices']['formated_age_tax']; ?>
                                            <?php
                                        }
                                        ?>

                                        <div class="col-8 col-sm-6"><?php echo __('tax'); ?>:</div> 
                                        <div class="col-4 col-sm-6" id="tax"><?php echo $tpl['prices']['formated_tax']; ?></div>                             
                                        <div class="col-8 col-sm-6"><?php echo __('deposit_price'); ?>:</div> 
                                        <div class="col-4 col-sm-6" id="deposit"><?php echo $tpl['prices']['formated_deposit']; ?></div>                           
                                        <div class="col-12 border-top-bottom mg-2"> 
                                            <hr />
                                            <div class="col-12 text-left pl-1">
                                                <?php echo __('total_price'); ?>:
                                            </div>                                 
                                            <div class="price row" id="total"> 
                                                <?php echo $tpl['prices']['formated_total']; ?>
                                            </div>                                 
                                        </div>
                                    </div>                         
                                    <div class="col-sm-12 pl-0 pr-0"> 
                                    </div>                         
                                    <div class="col-sm-12 p-0 mt-4 border-1 rounded"> 
                                        <div class="col-sm-12 bg-success-book text-light rounded">
                                            <p class="text-left h4 p-2">Extras</p>
                                        </div>
                                        <ul class="featureList"> 
                                            <li class="tick">Bady Seat</li>                                 
                                            <li class="tick">Child</li>                                 
                                            <li class="tick">GPS</li>
                                        </ul>                             
                                    </div>                         
                                </div>                     
                                <div class="col-sm-12 col-md-8 p-0 pb-3 mt-4 mb-3 rounded">
                                    <div class="col-sm-12 p-2 rounded"> 
                                        <h2 class="p-2 pb-3 text-primary"><?php echo __('personal_details'); ?></h2> 
                                    </div> 

                                    <!--Personal Details-->
                                    <div class="col-sm-12">
                                        <?php if ($tpl['option_arr_values']['title'] != 1 || $tpl['option_arr_values']['male'] != 1 || $tpl['option_arr_values']['first_name'] != 1 || $tpl['option_arr_values']['second_name'] != 1 || $tpl['option_arr_values']['phone'] != 1 || $tpl['option_arr_values']['email'] != 1) { ?>

                                            <!-- Form -->  
                                            <?php if ($tpl['option_arr_values']['title'] != 1) { ?> 
                                                <!---------------------------------------------------->
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="title"><?php echo __('booking_title'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong><?php
                                                            $title_arr = __('title_arr');
                                                            echo $title_arr[$_POST['title']];
                                                            ?></strong></p>
                                                </div>                             
                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['male'] != 1) { ?>
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="male"><?php echo __('male'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong><?php
                                                            $male_arr = __('male_arr');
                                                            echo $male_arr[$_POST['male']];
                                                            ?></strong></p>
                                                </div>     
                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['first_name'] != 1) { ?>
                                                <div class="form-group control-group"></div>
                                                <div class="col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="first_name"><?php echo __('first_name'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong><?php echo $_POST['first_name']; ?></strong></p>
                                                    <div class="control-group"></div>
                                                </div>       
                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['second_name'] != 1) { ?>
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="second_name"><?php echo __('second_name'); ?>:</label>                                
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['second_name']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>    
                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['phone'] != 1) { ?>         
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="phone"><?php echo __('phone'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['phone']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  
                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['email'] != 1) { ?>
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="email"><?php echo $_POST['email']; ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['email']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  
                                            <?php } ?>

                                        <?php } ?>
                                        <?php if ($tpl['option_arr_values']['company'] != 1 || $tpl['option_arr_values']['address_1'] != 1 || $tpl['option_arr_values']['address_2'] != 1 || $tpl['option_arr_values']['state'] != 1 || $tpl['option_arr_values']['city'] != 1 || $tpl['option_arr_values']['zip'] != 1 || $tpl['option_arr_values']['country'] != 1) { ?>

                                            <?php if ($tpl['option_arr_values']['company'] != 1) { ?>           
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="company"><?php echo __('company'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['company']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  
                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['address_1'] != 1) { ?>             
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="address_1"><?php echo __('address_1'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['address_1']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  

                                            <?php } ?>

                                            <?php if ($tpl['option_arr_values']['address_2'] != 1) { ?>               
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="address_2"><?php echo __('address_2'); ?>:</label>                                
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['address_2']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  
                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['city'] != 1) { ?>
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="city"><?php echo __('city'); ?>:</label>                                
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['city']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  
                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['state'] != 1) { ?>
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="state"><?php echo __('state'); ?>:</label>l>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php
                                                            echo $_POST['state'];
                                                            ;
                                                            ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  
                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['zip'] != 1) { ?>               
                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="zip"><?php echo __('zip'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['zip']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  

                                            <?php } ?>


                                            <?php if ($tpl['option_arr_values']['country'] != 1) { ?>


                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="country"><?php echo __('country'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['country']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  
                                            <?php } ?>

                                        <?php } ?>
                                        <?php if ($tpl['option_arr_values']['enable_payment'] == 1) { ?>
                                            <div class="form-group col-sm-12 d-flex p-1"> 
                                                <label class="control-label" for="payment_method"><?php echo __('payment_method'); ?>:</label>                                
                                                <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                        <?php
                                                        $payment_method_arr = __('payment_method_arr');
                                                        echo $payment_method_arr[$_POST['payment_method']];
                                                        ?></strong></p><div class="control-group"></div>
                                            </div>  

                                            <?php
                                            if ($_POST['payment_method'] == 'credit_card') {
                                                ?>

                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="cc_type"><?php echo __('label_cc_type'); ?>:</label>                               
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php
                                                            $cc_type = __('cc_type');
                                                            echo $cc_type[$_POST['cc_type']];
                                                            ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  

                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="cc_num"><?php echo __('cc_num'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['cc_num']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>  

                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for="cc_code"><?php echo __('cc_code'); ?>:</label>                                
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php echo $_POST['cc_code']; ?>
                                                        </strong></p><div class="control-group"></div>
                                                </div>

                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label left" for="cc_exp_year"><?php echo __('cc_exp_date'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0"><strong>
                                                            <?php
                                                            $month_arr = __('month_arr');
                                                            echo $month_arr[$_POST['cc_exp_month']];
                                                            ?>
                                                        </strong></p>
                                                    <p class="mini col-sm-6 text-success p-0 m-0"><?php echo $_POST['cc_exp_year']; ?></p>
                                                    <div class="control-group"></div>
                                                </div>  

                                                <?php
                                            } elseif ($_POST['payment_method'] == 'bank_acount') {
                                                ?>

                                                <div class="form-group col-sm-12 d-flex p-1"> 
                                                    <label class="control-label" for=""><?php echo __('bank_info'); ?>:</label>                                 
                                                    <p class="col-sm-6 text-success p-0 m-0">
                                                        <strong>
                                                            <?php echo $tpl['option_arr_values']['bank_account_info']; ?>
                                                        </strong>
                                                    </p><div class="control-group"></div>
                                                </div>   

                                                <?php
                                            }
                                        }
                                        ?>
                                        <?php if ($tpl['option_arr_values']['additional'] != 1) { ?>
                                            <div class="form-group col-sm-12 d-flex p-1"> 
                                                <label class="control-label" for="additional"><?php echo __('additional'); ?>:</label>                                 
                                                <p class="col-sm-6 text-success p-0 m-0">
                                                    <strong>
                                                        <?php echo $_POST['additional']; ?>
                                                    </strong>
                                                </p><div class="control-group"></div>
                                            </div>  
                                        <?php } ?>
                                        <div class="col-sm-12 d-flex pt-2 mt-4 justify-content-between">
                                            <?php
                                            foreach ($_POST as $name => $value) {
                                                if (is_array($value)) {
                                                    foreach ($value as $k => $v) {
                                                        ?>
                                                        <input type="hidden" name="<?php echo $name; ?>[<?php echo $k; ?>]" value="<?php echo $v ?>" />
                                                        <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <input type="hidden" name="<?php echo $name; ?>" value="<?php echo $value ?>" />
                                                    <?php
                                                }
                                            }
                                            ?>                
                                            <input type="hidden" name="create_booking" value="1" /> 
                                            <div>
                                                <input type="submit" data-style="expand-left" class="btn btn-outline-success sharp btn-sm ladda-button" autocomplete="off" value="<?php echo __('back'); ?>" name="back" tabindex="9" /></div>
                                            <div>
                                                <a href="javascript:" data-style="expand-left" class="btn btn-success sharp btn-lg ladda-button" id="checkout_frm_btn_id" autocomplete="off" value="<?php echo __('checkout'); ?>" name="submit" tabindex="9" type="submit">
                                                    <span class="ladda-label">&nbsp;&nbsp;&nbsp;<?php echo __('checkout'); ?></span>
                                                    <span class="ladda-spinner"></span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>                     
                                <div class="col-12 col-lg-4 col-sm-12 col-md-4">
                                    <p class="col-sm-12 text-left h4 pt-3 text-primary"><?php echo __('included_your_rate'); ?></p> 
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
                            </div>
                            </div>
                            </form>         