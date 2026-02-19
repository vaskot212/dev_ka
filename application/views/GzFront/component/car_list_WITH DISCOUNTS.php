
<?php
$count = count($tpl['cars']);
if ($count > 0) {

    foreach ($tpl['cars'] as $key => $value) {
        $costperday = $value['prices'] / $tpl['days'];
        $costperday = number_format($costperday, 2, ".", "");

        if (!empty($value['discount_percent'])) {
            $dcostperday = ($value['prices'] + $value['discount']) / $tpl['days'];
            $dcostperday = number_format($dcostperday, 2, ".", "");
        }
        ?>
        <div class="card mg-2 p-0">
            <form id="item-frm-id-<?php echo $value['id']; ?>" name="item-frm-<?php echo $value['id']; ?>" method="post" action="<?php echo $tpl['option_arr_values']['car_booking_url']; ?>">
                <div class="row bgcar p-1">
                    <div class="col-sm-8 col-md-5 titlecar p-0 pl-1">
                        <h3 class="display-2 carname p-0 m-0"><?php echo $value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']; ?></h3>
                        <span class="nopadding groupname"><?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?></span>
                    </div>
                    <?php if (!empty($value['discount_percent'])) { ?>
                        <div class="col-sm-3 col-md-3 titlecar align-self-center">
                            <span class="d-block price-before p-0">€<?php echo $dcostperday; ?> / DAY</span>
                            <span class="d-block price-after p-0">€<?php echo $costperday; ?> / DAY</span>
                        </div>
                    <?php } else {
                        ?>
                        <div class="col-sm-3 col-md-3 titlecar align-self-center">
                           &nbsp;
                        </div>
                        <?php }
                    ?>
                    <div class="col-sm-4 col-md-4 bg-border-info align-self-center p-0">
                        <div class="row">
                            <div class="col-5 col-sm-3 col-md-5 col-lg-4 p-0 price order-7 order-md-7 align-self-center">
                                <div class="price">
                                    <?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $value['prices']); ?>
                                </div>
                            </div>
                            <div class="col-7 col-sm-9 col-md-7 col-lg-8 p-0 price-label m-0 order-5 order-md-7">
                                <div class="col-sm-12 p-0 lowest-price" style="text-transform: uppercase;"><?php echo __('our_lowest_price'); ?><br><?php echo __('for'); ?> <?php echo $tpl['days']; ?> <?php echo ($tpl['days'] > 1) ? __('days') : __('day'); ?></div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row bgcar">
                    <div class="col-sm-5 col-md-5 p-0">
                        <div class="image-car">
                            <?php if (!empty($value['discount_percent'])) { ?>
                                <div class="img-discount">-<?php echo $value['discount_percent']; ?>%</div>
                            <?php } ?>
                            <div class="booking-item-car-img">
                                <?php
                                if (!empty($value['cargallery'][0]['medium'])) {
                                    $file = UPLOAD_PATH . 'cars/medium/' . $value['cargallery'][0]['medium'];
                                }
                                if (!empty($value['cargallery'][0]['medium']) && file_exists($file)) {
                                    ?>
                                    <a href="<?php echo INSTALL_FOLDER . UPLOAD_PATH ?>cars/medium/<?php echo $value['cargallery'][0]['medium']; ?>" class="gz-gallery" rel="group<?php echo $value['cargallery'][0]['car_id']; ?>" > <img class="img-thumbnail" src="<?php echo INSTALL_FOLDER . UPLOAD_PATH ?>cars/medium/<?php echo $value['cargallery'][0]['medium']; ?>"></a>
                                    <?php
                                    foreach ($tpl['cars'][$key]['cargallery'] as $keys => $valueimg) {
                                        if ($keys > 0) {
                                            ?>    <a style="display: none;" href="<?php echo INSTALL_FOLDER . UPLOAD_PATH ?>cars/original/<?php echo $valueimg['medium']; ?>" class="gz-gallery" rel="group<?php echo $valueimg['car_id']; ?>" > <img class="img-thumbnail" src="<?php echo INSTALL_FOLDER . UPLOAD_PATH ?>cars/medium/<?php echo $valueimg['medium']; ?>"></a><?php
                                            }
                                        }
                                        ?>
                                    <?php } else {
                                        ?> <img class="img-thumbnail" src="<?php echo INSTALL_FOLDER ?>application/web/img/no-image.png">    <?php
                                    }
                                    ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-7 col-md-7 feature p-0">
                        <h4 class="p-0 m-0 pl-4"><?php echo __('included_for_free'); ?></h4>
                        <div class="col-sm-7 col-md-6 p-0">
                            <ul class="featureList"> 
                                <li class="tick d-none d-sm-block"><?php echo __('fire_insurance'); ?></li>                                     
                                <li class="tick d-none d-sm-block"><?php echo __('parties_liability'); ?></li>                                     
                                <li class="tick d-none d-sm-block"><?php echo __('personal_insurance'); ?></li>                                     
                                <li class="tick d-none d-sm-block"><?php echo __('cdw_insurance'); ?></li>
                                <li class="tick"><?php echo __('map_crete'); ?></li>
                            </ul>
                        </div>
                        <div class="col-sm-5 col-md-6 p-0 feature">
                            <ul class="featureList"> 
                                <li class="tick"><?php echo __('no_hidden_costs'); ?></li>                                     
                                <li class="tick"><?php echo __('unlimited_kilometers'); ?></li>                                     
                                <li class="tick d-none d-sm-block"><?php echo __('free_cancelation'); ?></li>                                     
                                <li class="tick"><?php echo __('included_taxes'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row bgcar p-0">
                    <div class="col-sm-6 col-md-6 col-lg-6 pt-0">
                        <ul class="list-inline feature-list-icons">
                            <li class="col-xs-2 col-sm-2 nopadding">
                                <span class="attribute"></span> 
                                <span title="<?php echo __('baggage'); ?>" class="icon-suitcase"></span>
                                <span class="attribute-list"><?php echo $value['bags']; ?></span>
                            </li>
                            <li class="col-xs-2 col-sm-2 nopadding">
                                <span class="attribute"></span> 
                                <span title="<?php echo __('doors'); ?>" class="icon-doors"></span>
                                <span class="attribute-list"><?php echo $value['doors']; ?></span>
                            </li>
                            <li class="col-xs-2 col-sm-2 nopadding">
                                <span class="attribute"></span> 
                                <span title="<?php echo __('persons'); ?>" class="icon-persons"></span>
                                <span class="attribute-list"><?php echo $value['passengers']; ?></span>
                            </li>
                            <?php if ($value['air_conditioning'] == 'T') { ?>
                                <li class="col-xs-2 col-sm-2 nopadding">
                                    <span class="attribute"></span> 
                                    <span title="Air Condition" class="icon-air-condition"></span>
                                    <span class="attribute-list">A/C</span>
                                </li>
                            <?php } ?>
                            <li class="col-xs-2 col-sm-2 nopadding">
                                <span class="attribute"></span> 
                                <span title="Fuel" class="icon-fuel"></span>
                                <span class="attribute-list"><?php echo $value['fuel']; ?></span>
                            </li>
                            <li class="col-xs-2 col-sm-2 nopadding">
                                <span class="attribute"></span> 
                                <span title="Gearbox" class="icon-gearbox"></span>
                                <span class="attribute-list">
                                    <?php
                                    $transmission = __('transmission_array');
                                    echo $transmission[$value['transmission']];
                                    ?>
                                </span>
                            </li>
                        </ul>
                    </div>
                    <div class="col-sm-2 col-md-2 col-lg-2 reviews-star">
                        <?php /*
                          <i class="fa fa-star" style="color:orange;" aria-hidden="true"></i>
                          <i class="fa fa-star" style="color:orange;" aria-hidden="true"></i>
                          <i class="fa fa-star" style="color:orange;" aria-hidden="true"></i>
                          <i class="fa fa-star" style="color:orange;" aria-hidden="true"></i>
                          <i class="fa fa-star" style="color:orange;" aria-hidden="true"></i>
                          <br>
                          Car Rating 4.7 / 5  from 6.502 clients */ ?>
                    </div>
                    <div class="col-sm-4 col-md-4 col-lg-4 p-0 text-center">
                        <span class="icon-more"> <i class="fa fa-info-circle fa-2" aria-hidden="true"><a class="btn btn-link link-info readmore terms_link" href="#"> <?php echo __('read_rental_terms'); ?></a></i></span>
                        <input <?php /* onclick="return gtag_report_conversion('https://www.monzarentacar.com/car-search/');" */ ?> type="submit" rev="<?php echo $value['id']; ?>" class="select_cars_btn btn btn-success btn-block ladda-button" name="continue" value="<?php echo __('select'); ?>" autocomplete="off" data-style="expand-left" placeholder=">>"> 
                    </div>
                </div>
                <input type="hidden" name="car_id" value="<?php echo $value['id']; ?>" />
                <input type="hidden" name="pickup_location" value="<?php echo!empty($_POST['pickup_location']) ? $_POST['pickup_location'] : ''; ?>"/>
                <input type="hidden" name="return_to_pickup_location" value="<?php echo!empty($_POST['return_to_pickup_location']) ? $_POST['return_to_pickup_location'] : ''; ?>"/>
                <input type="hidden" name="return_location" value="<?php echo!empty($_POST['return_location']) ? $_POST['return_location'] : ''; ?>"/>
                <input type="hidden" name="pickup" value="<?php echo!empty($_POST['pickup']) ? $_POST['pickup'] : ''; ?>"/>
                <input type="hidden" name="pickup_time" value="<?php echo!empty($_POST['pickup_time']) ? $_POST['pickup_time'] : ''; ?>"/>
                <input type="hidden" name="return" value="<?php echo!empty($_POST['return']) ? $_POST['return'] : ''; ?>"/>
                <input type="hidden" name="return_time" value="<?php echo!empty($_POST['return_time']) ? $_POST['return_time'] : ''; ?>"/>
                <input type="hidden" name="promo_code" value="<?php echo $_POST['promo_code']; ?>"/>
                <input type="hidden" name="age" value="<?php echo!empty($_POST['age']) ? $_POST['age'] : ''; ?>"/>
                <input type="hidden" name="pickup_id" value="<?php echo (!empty($_POST['pickup_id'])) ? $_POST['pickup_id'] : '' ?>" id="pickup_id"/>
                <input type="hidden" name="return_id" value="<?php echo (!empty($_POST['return_id'])) ? $_POST['return_id'] : '' ?>" id="return_id"/>
            </form>
        </div>
        <?php
    }
} else {
    ?>
    <li class="gz-car-result">
        <div class="gz-booking-item gz-item">
            <h1><?php echo __('cars_not_found'); ?></h1>
        </div>
    </li>
    <?php
}
?>
<div id="gz-pagination-id">
    <div class="gzHolder"></div>
</div>