<?php
$country_arr = __('country_arr');
?>
<div id="gz-right-booking-item-car">
    <div id="gz-booking-item-car">
        <div class="searchform row">
            <form id="gz-offer-request-form" class="" onsubmit="" method="post" action="<?php
            echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL . '' . $tpl['select_language']['short_lang'] . '/' : INSTALL_URL;
            ;
            ?>reservation.html" name="offer_request">
                <div class="data-time-div col-sm-12 col-md-12 p-0">
                    <div class="item-span col-sm-12 col-md-12">
                        <div class="row">
                            <span class="col-lg-6">
                                <div class="form-group">
                                    <label for="pickup-date-id" class="p-0 m-0">
                                        <strong><?php echo __('pickup'); ?></strong>
                                    </label>
                                    <div class="input-group input-group-merge">
                                        <div class="input-group-text">
                                            <i class="bi bi-calendar-event-fill"></i>
                                        </div>
                                        <input readonly='true' name="pickup" required="required" class="form-control input-sm datepicker" type="text" id="pickup-date-id" value="<?php echo (!empty($_SESSION['front_remember']['pickup'])) ? $_SESSION['front_remember']['pickup'] : date($tpl['option_arr_values']['date_format'], (time() + 86400)); ?>" date-format="<?php echo $tpl['js_format']; ?>" first-day="<?php echo $tpl['option_arr_values']['week_first_day']; ?>" data-rule-required='true' style="cursor: pointer; background-color: #fff;"/>
                                    </div>
                                </div>
                            </span>
                            <span class="col-lg-6">
                                <div class="form-group">
                                    <label for="pickup-time" class="p-0 m-0">
                                        <strong><?php echo __('pickup_time'); ?></strong>
                                    </label>
                                    <div class="input-group input-group-merge">
                                        <?php
                                        $start = strtotime('12:00 AM');
                                        $end = strtotime('11:59 PM');
                                        ?>
                                        <div class="input-group-text">
                                            <i class="bi bi-clock"></i>
                                        </div>
                                        <select name="pickup_time" required="required" id="pickup-time" type="text" placeholder="<?php echo __('pickup_time'); ?>" class="form-control input-sm" data-rule-required='true' style="cursor: pointer; background-color: #fff;">
                                            <?php for ($i = $start; $i <= $end; $i += 1800) { ?>  
                                                <option <?php echo (date('G:i', $i) == '10:00') ? "selected='selected'" : ""; ?> value='<?php echo date('G:i', $i); ?>'><?php echo date('G:i', $i); ?></option>;
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </span>
                            <span class="col-lg-6">
                                <div class="form-group">
                                    <label for="return-date-id" class="p-0 m-0">
                                        <strong><?php echo __('return'); ?></strong>
                                    </label>
                                    <div class="input-group input-group-merge">
                                        <div class="input-group-text">
                                            <i class="bi bi-calendar-event-fill"></i>
                                        </div>
                                        <input readonly='true' name="return" required="required" class="form-control input-sm datepicker" type="text" id="return-date-id" value="<?php echo (!empty($_SESSION['front_remember']['return'])) ? $_SESSION['front_remember']['return'] : date($tpl['option_arr_values']['date_format'], (time() + 8 * 86400)); ?>" date-format="<?php echo $tpl['js_format']; ?>" first-day="<?php echo $tpl['option_arr_values']['week_first_day']; ?>" data-rule-required='true' style="cursor: pointer; background-color: #fff;"/>
                                    </div>
                                </div>
                            </span>
                            <span class="col-lg-6">
                                <div class="form-group">
                                    <label for="return-time" class="p-0 m-0">
                                        <strong><?php echo __('return_time'); ?></strong>
                                    </label>
                                    <div class="input-group input-group-merge">
                                        <div class="input-group-text">
                                            <i class="bi bi-clock"></i>
                                        </div>
                                        <select required="required" id="return-time" placeholder="<?php echo __('return_time'); ?>" name="return_time" class="form-control input-sm" data-rule-required='true' style="cursor: pointer; background-color: #fff;">
                                            <?php for ($i = $start; $i <= $end; $i += 1800) { ?>  
                                                <option <?php echo (date('G:i', $i) == '10:00') ? "selected='selected'" : ""; ?> value='<?php echo date('G:i', $i); ?>'><?php echo date('G:i', $i); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </span>
                        </div> 
                    </div>
                    <div class="item-span col-lg-6">
                        <div class="form-group">
                            <div class="form-group">
                                <label for="region_id" class="p-0 m-0">
                                    <strong><?php echo __('region'); ?></strong>
                                </label>
                                <select title="<?php echo __('required_field'); ?>" required="required" name="region_id" id="region_id" class="form-select input-sm">
                                    <option value="">--</option>
                                    <?php
                                    foreach ($tpl['regions'] as $key => $value) {
                                        ?>
                                        <option <?php echo ($tpl['arr']['region_id'] == $value['id']) ? 'selected=selected' : ''; ?> value="<?php echo $value['id']; ?>" >
                                            <?php echo $value['i18n'][$this->controller->tpl['select_language']['id']]['title']; ?>
                                        </option> 
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="item-span col-lg-6">
                        <div class="form-group">
                            <label for="rental_age" class="p-0 m-0">
                                <strong><?php echo __('drivers_age'); ?></strong>
                            </label>
                            <select  title="<?php echo __('required_field'); ?>" required="required" name="age" id="rental_age" class="form-select input-sm check-availability" placeholder="<?php echo __('drivers_age'); ?>" data-rule-required='true'>
                                <option value=""><?php echo __('drivers_age'); ?></option>
                                <?php for ($i = 21; $i < 26; $i++) {
                                    ?>
                                    <option <?php echo (((!empty($_SESSION['front_remember']['age'])) && $_SESSION['front_remember']['age'] == $i)) ? "selected='selected'" : ""; ?> value="<?php echo $i ?>">
                                        <?php echo ($i < 10) ? '0' . $i : $i; ?>
                                    </option>
                                    <?php
                                }
                                ?>
                                <option value="30+">26+</option>
                            </select>
                        </div>
                    </div>
                    <div class="item-span col-lg-6">
                        <div class="form-group">
                            <label for="pickup_location" class="p-0 m-0">
                                <strong><?php echo __('pickup_location'); ?></strong>
                            </label>
                            <div id="gz-js-pickup-location-pu" class="ddlist-wrapper sx-res-ddlist-wrapper sx-res-pu-location" style="position: relative;">
                                <select title="<?php echo __('required_field'); ?>" data-rule-required="true" required="required"  id="pickup_location" class="form-select input-sm check-availability" name="pickup_location"    >
                                    <option value=""><?php echo __('select_location'); ?></option>
                                    <?php
                                    $i = 1;
                                    foreach ($tpl['location'] as $key => $value) {
                                        ?>
                                        <option <?php echo ((!empty($tpl['pickup_location_id']) && $tpl['pickup_location_id'] == $value['id'])) ? "selected='selected'" : ''; ?> value="<?php echo $value['id']; ?>" data-key="<?php echo $i; ?>">
                                            <?php echo $value['i18n'][$tpl['select_language']['id']]['location']; ?>
                                        </option>
                                        <?php
                                        $i++;
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <label id="minimum-days-message-id" class="error mt-2" style="display: none;">
                            </label>
                        </div>
                    </div>
                    <div id="return-location-div-id" class="item-span col-lg-6">
                        <div class="form-group">
                            <label for="return_location" class="p-0 m-0">
                                <strong><?php echo __('return_location'); ?></strong>
                            </label>
                            <div id="gz-js-return-location-pu" class="ddlist-wrapper sx-res-ddlist-wrapper sx-res-pu-location" style="position: relative; ">
                               <select title="<?php echo __('required_field'); ?>" type="text" id="return_location" class="form-select input-sm" name="return_location"  data-rule-required='true' placeholder="<?php echo __('pickup_location'); ?>" >
                                    <option value=""><?php echo __('select_location'); ?></option>
                                    <?php
                                    $i = 1;
                                    foreach ($tpl['location'] as $key => $value) {
                                        ?>
                                        <option <?php echo ((!empty($tpl['pickup_location_id']) && $tpl['pickup_location_id'] == $value['id'])) ? "selected='selected'" : ''; ?> value="<?php echo $value['id']; ?>" data-key="<?php echo $i; ?>">
                                            <?php echo $value['i18n'][$tpl['select_language']['id']]['location']; ?>
                                        </option>
                                        <?php
                                        $i++;
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="item-span col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <label class="return_to_pickup_location"> <!-- for="return-location-div-id" -->
                                <input type="checkbox" checked="checked" id="return_to_pickup_location" name="return_to_pickup_location" value="1" />
                                <strong><?php echo __('return_to_pickup_location'); ?></strong>
                            </label>
                        </div>
                    </div>
                    <div class="item-span col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                        <button id="subimt-search-btn-id" data-style="expand-left" class="btn btn-submit btn-primary btn-lg" style="z-index: 1;" autocomplete="off" value="<?php echo __('continue'); ?>" name="continue" type="submit">
                            <i class="bi bi-search"></i>
                            <?php echo __('search_for_rent_a_car'); ?>
                        </button>
                    </div>
                </div>
                <input type="hidden" name="pickup_id" value="<?php echo (!empty($_SESSION['front_remember']['pickup_id'])) ? $_SESSION['front_remember']['pickup_id'] : '' ?>" id="pickup_id"/>
                <input type="hidden" name="return_id" value="<?php echo (!empty($_SESSION['front_remember']['return_id'])) ? $_SESSION['front_remember']['return_id'] : '' ?>" id="return_id"/>
                <input type="hidden" name="subimt_search" value="1" id="subimt_search"/>
            </form>
        </div>
    </div>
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