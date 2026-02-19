<?php
if (!empty($tpl['items'])) {
    ?>
    <ul id="gzItemContainer">
        <?php
        foreach ($tpl['items'] as $k => $item) {
            if (($item['count'] - @$tpl['booked'][$item['id']]) > 0) {
                ?>
                <li>
                    <div class="gz-item col-lg-12 col-md-12 col-sm-12 col-xs-12" id="item-<?php echo $item['id']; ?>">
                        <div class="col-sm-6 col-md-6">
                            <h3>
                                <?php echo @$item['i18n'][$tpl['select_language']['id']]['title']; ?>
                            </h3>
                            <?php echo @$item['i18n'][$tpl['select_language']['id']]['description']; ?>
                        </div>
                        <div class="col-sm-6 col-md-6"> 
                            <?php if (!empty($item['gallery'][0]['medium']) && is_file(INSTALL_PATH . UPLOAD_PATH . 'items/medium/' . $item['gallery'][0]['medium'])) { ?>
                                <a class="gz-gallery" rel="gz-gallery-<?php echo $item['id']; ?>" href="<?php echo INSTALL_URL . UPLOAD_PATH . "items/preview/" . $item['gallery'][0]['preview']; ?>">  
                                    <img title="<?php echo @$item['i18n'][$tpl['select_language']['id']]['title']; ?>" alt="<?php echo @$item['i18n'][$tpl['select_language']['id']]['medium']; ?>" class="gz-img-responsive" src="<?php echo INSTALL_URL . UPLOAD_PATH . 'items/medium/' . $item['gallery'][0]['medium']; ?>" />
                                </a>  
                                <?php
                            }
                            for ($i = 1; $i < count($item['gallery']); $i++) {
                                ?>
                                <a class="hidden-class gz-gallery" rel="gz-gallery-<?php echo $item['id']; ?>" class="hidden-class " rel="gz-gallery-<?php echo $item['id']; ?>" href="<?php echo INSTALL_URL . UPLOAD_PATH . "items/preview/" . $item['gallery'][$i]['preview']; ?>">
                                    <?php if (!empty($item['gallery'][$i]['thumb']) && is_file(INSTALL_PATH . UPLOAD_PATH . "items/thumb/" . $item['gallery'][$i]['thumb'])) { ?>
                                        <img class="gz-hotel-booking-photo" alt="" src="<?php echo INSTALL_URL . UPLOAD_PATH . "items/thumb/" . $item['gallery'][$i]['thumb']; ?>">
                                        <?php
                                    }
                                    ?>
                                </a>
                                <?php
                            }
                            ?>
                        </div>
                        <div class="col-sm-12 col-md-12">
                            <div class="prices-div">
                                <?php
                                if (!empty($tpl['price_arr'][$item['id']])) {
                                    $prices = $tpl['price_arr'][$item['id']];
                                    if ($prices['is_hour'] == 1) {
                                        ?>
                                        <p class="item-span">
                                            <span class="span2">
                                                <?php echo __('hprice'); ?>
                                            </span>
                                            <label>
                                                <span class="item_price">
                                                    <?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $prices['hprice']); ?>
                                                </span>
                                            </label>
                                        </p>
                                        <?php
                                    }
                                    if ($prices['is_day'] == 1) {
                                        ?>
                                        <p class="item-span">
                                            <span class="span2">
                                                <?php echo __('dprice'); ?>
                                            </span>
                                            <label>
                                                <span class="item_price">
                                                    <?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $prices['dprice']); ?>
                                                </span>
                                            </label>
                                        </p>
                                        <?php
                                    }
                                    if ($prices['is_week'] == 1) {
                                        ?>
                                        <p class="item-span">
                                            <span class="span2">
                                                <?php echo __('wprice'); ?>
                                            </span>
                                            <label>
                                                <span class="item_price">
                                                    <?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $prices['wprice']); ?>
                                                </span>
                                            </label>
                                        </p>
                                        <?php
                                    }
                                } else {
                                    if ($item['is_hour'] == 1) {
                                        ?>
                                        <p class="item-span">
                                            <span class="span2">
                                                <?php echo __('hprice'); ?>
                                            </span>
                                            <label>
                                                <span class="item_price">
                                                    <?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $item['hprice']); ?>
                                                </span>
                                            </label>
                                        </p>
                                        <?php
                                    }
                                    if ($item['is_day'] == 1) {
                                        ?>
                                        <p class="item-span">
                                            <span class="span2">
                                                <?php echo __('dprice'); ?>
                                            </span>
                                            <label>
                                                <span class="item_price">
                                                    <?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $item['dprice']); ?>
                                                </span>
                                            </label>
                                        </p>
                                        <?php
                                    }
                                    if ($item['is_week'] == 1) {
                                        ?>
                                        <p class="item-span">
                                            <span class="span2">
                                                <?php echo __('wprice'); ?>
                                            </span>
                                            <label>
                                                <span class="item_price">
                                                    <?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $item['wprice']); ?>
                                                </span>
                                            </label>
                                        </p>
                                        <?php
                                    }
                                }
                                ?>
                                <?php if (@$tpl['block'][$item['id']] != '1') { ?>
                                    <p class="item-span">
                                        <span class="span2">
                                            <strong>
                                                <?php echo __('number_of_items'); ?>
                                            </strong>
                                        </span>
                                        <select id='count-<?php echo $item['id']; ?>' rev='<?php echo $item['id']; ?>' name="count[<?php echo $item['id']; ?>]" class="select-price input-sm mini">
                                            <?php for ($i = 0; $i <= ($item['count'] - @$tpl['booked'][$item['id']]); $i++) {
                                                ?>
                                                <option <?php echo (@$_POST['count'][$item['id']] == $i) ? "selected='selected'" : ""; ?> value="<?php echo $i ?>">
                                                    <?php echo $i; ?>
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <label>
                                            <span id="item-price-<?php echo $item['id']; ?>" class="item_price">
                                                <?php echo __('total'); ?>: <?php echo Util::currenctFormat($tpl['option_arr_values']['currency'], $tpl['prices'][$item['id']]); ?>
                                            </span>
                                        </label>
                                    </p>
                                <?php } ?>
                            </div>
                        </div>
                        <span id="err-message-<?php echo $item['id']; ?>" class="error">
                        </span>
                    </div>
                </li>
                <?php
            }
        }
        ?>
    </ul>
    <div id="gz-pagination-id">
        <div class="gzHolder"></div>
    </div>
    <?php
} else {
    ?>
    <div class="gz-item col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <br />
        <?php //echo __('not_found_item'); ?>
    </div>
    <?php
}    