<?php
$country_arr = __('country_arr'); 
?>
<div class="searchform row">
    <form id="gz-offer-request-form" class="" onsubmit="" method="post" action="<?php echo INSTALL_URL; ?>reservation.html" name="offer_request">
        <div class="data-time-div col-sm-12 col-md-12 p-0">
            <div class="item-span col-sm-12 col-md-12">
            <label for="pickup_location" class="p-0 m-0">
                    <strong><?php echo __('pickup_location'); ?></strong>
                </label>
                <div id="gz-js-pickup-location-pu" class="ddlist-wrapper sx-res-ddlist-wrapper sx-res-pu-location" style="position: relative;">
                    <div class="has-feedback">
                          <select data-rule-required="true" required="required"  id="pickup_location" class="form-control input-sm check-availability" name="pickup_location"    >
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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="#202f4d" class="iconmark" width="24" height="24" viewBox="0 0 24 24"><path d="M12 0c-4.198 0-8 3.403-8 7.602 0 6.243 6.377 6.903 8 16.398 1.623-9.495 8-10.155 8-16.398 0-4.199-3.801-7.602-8-7.602zm0 11c-1.657 0-3-1.343-3-3s1.342-3 3-3 3 1.343 3 3-1.343 3-3 3z"/></svg>
                        <!-- <span class="fa fa-map-marker form-control-feedback" aria-hidden="true"></span> -->
                    </div>
                </div>
            </div>
            <div class="item-span col-md-12 col-sm-12">
              <label class="return_to_pickup_location"> <!-- for="return-location-div-id" -->
                    <input type="checkbox" checked="checked" id="return_to_pickup_location" name="return_to_pickup_location" value="1" />
                    <strong><?php echo __('return_to_pickup_location'); ?></strong>
                </label>
            </div>
            <div id="return-location-div-id" class="item-span col-sm-12 col-md-12" style="display: none;">
                <label for="return_location" class="p-0 m-0">
                    <strong><?php echo __('return_location'); ?></strong>
                </label>
                <div id="gz-js-return-location-pu" class="ddlist-wrapper sx-res-ddlist-wrapper sx-res-pu-location" style="position: relative; ">
                    <div class="has-feedback">
                        <select type="text" id="return_location" class="form-control input-sm" name="return_location"  data-rule-required='true' placeholder="<?php echo __('pickup_location'); ?>" >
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
                        <svg xmlns="http://www.w3.org/2000/svg" fill="#202f4d" class="iconmark" width="24" height="24" viewBox="0 0 24 24"><path d="M12 0c-4.198 0-8 3.403-8 7.602 0 6.243 6.377 6.903 8 16.398 1.623-9.495 8-10.155 8-16.398 0-4.199-3.801-7.602-8-7.602zm0 11c-1.657 0-3-1.343-3-3s1.342-3 3-3 3 1.343 3 3-1.343 3-3 3z"/></svg>
                    </div>
                </div>
            </div>
            <div class="item-span col-sm-12 col-md-12 padding-0">
            <div class="row">
                <span class="col-md-6 col-lg-3">
                    <label for="pickup-date-id" class="p-0 m-0">
                        <strong><?php echo __('pickup'); ?></strong>
                    </label>
                    <div class="has-feedback">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="iconmark"><path d="M17 1c0-.552-.447-1-1-1s-1 .448-1 1v2c0 .552.447 1 1 1s1-.448 1-1v-2zm-12 2c0 .552-.447 1-1 1s-1-.448-1-1v-2c0-.552.447-1 1-1s1 .448 1 1v2zm13 5v10h-16v-10h16zm2-6h-2v1c0 1.103-.897 2-2 2s-2-.897-2-2v-1h-8v1c0 1.103-.897 2-2 2s-2-.897-2-2v-1h-2v18h20v-18zm-11.646 14c-1.318 0-2.192-.761-2.168-2.205h1.245c.022.64.28 1.107.907 1.107.415 0 .832-.247.832-.799 0-.7-.485-.751-1.3-.751v-.977c.573.05 1.196-.032 1.196-.608 0-.455-.369-.663-.711-.663-.575 0-.793.422-.782 1.003h-1.256c.052-1.401.902-2.107 2.029-2.107.968 0 1.969.613 1.969 1.64 0 .532-.234.945-.638 1.147.528.203.847.681.847 1.293-.001 1.201-.993 1.92-2.17 1.92zm5.46 0h-1.306v-3.748h-1.413v-1.027c.897.024 1.525-.233 1.657-1.113h1.062v5.888zm10.186-11v19h-22v-2h20v-17h2z" class=""></path></svg>
                        <input readonly='true' name="pickup" required="required" class="form-control input-sm datepicker" type="text" id="pickup-date-id" value="<?php echo (!empty($_SESSION['front_remember']['pickup'])) ? $_SESSION['front_remember']['pickup'] : date($tpl['option_arr_values']['date_format'], (time() + 86400)); ?>" date-format="<?php echo $tpl['js_format']; ?>" first-day="<?php echo $tpl['option_arr_values']['week_first_day']; ?>" data-rule-required='true' style="cursor: pointer; background-color: #fff;"/>
                    </div>
                </span>
                <span class="col-md-6 col-lg-3">
                    <label for="pickup-time" class="p-0 m-0">
                        <strong><?php echo __('pickup_time'); ?></strong>
                    </label>
                    <div class="has-feedback">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="iconmark"><path d="M13 12l-.688-4h-.609l-.703 4c-.596.347-1 .984-1 1.723 0 1.104.896 2 2 2s2-.896 2-2c0-.739-.404-1.376-1-1.723zm-1-8c-5.522 0-10 4.477-10 10s4.478 10 10 10 10-4.477 10-10-4.478-10-10-10zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8zm-2-19.819v-2.181h4v2.181c-1.438-.243-2.592-.238-4 0zm9.179 2.226l1.407-1.407 1.414 1.414-1.321 1.321c-.462-.484-.964-.926-1.5-1.328z"></path></svg>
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
                    <label for="return-date-id" class="p-0 m-0">
                        <strong><?php echo __('return'); ?></strong>
                    </label>
                    <div class="has-feedback">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="iconmark"><path d="M17 1c0-.552-.447-1-1-1s-1 .448-1 1v2c0 .552.447 1 1 1s1-.448 1-1v-2zm-12 2c0 .552-.447 1-1 1s-1-.448-1-1v-2c0-.552.447-1 1-1s1 .448 1 1v2zm13 5v10h-16v-10h16zm2-6h-2v1c0 1.103-.897 2-2 2s-2-.897-2-2v-1h-8v1c0 1.103-.897 2-2 2s-2-.897-2-2v-1h-2v18h20v-18zm-11.646 14c-1.318 0-2.192-.761-2.168-2.205h1.245c.022.64.28 1.107.907 1.107.415 0 .832-.247.832-.799 0-.7-.485-.751-1.3-.751v-.977c.573.05 1.196-.032 1.196-.608 0-.455-.369-.663-.711-.663-.575 0-.793.422-.782 1.003h-1.256c.052-1.401.902-2.107 2.029-2.107.968 0 1.969.613 1.969 1.64 0 .532-.234.945-.638 1.147.528.203.847.681.847 1.293-.001 1.201-.993 1.92-2.17 1.92zm5.46 0h-1.306v-3.748h-1.413v-1.027c.897.024 1.525-.233 1.657-1.113h1.062v5.888zm10.186-11v19h-22v-2h20v-17h2z" class=""></path></svg> 
                        <input readonly='true' name="return" required="required" class="form-control input-sm datepicker" type="text" id="return-date-id" value="<?php echo (!empty($_SESSION['front_remember']['return'])) ? $_SESSION['front_remember']['return'] : date($tpl['option_arr_values']['date_format'], (time() + 8 * 86400)); ?>" date-format="<?php echo $tpl['js_format']; ?>" first-day="<?php echo $tpl['option_arr_values']['week_first_day']; ?>" data-rule-required='true' style="cursor: pointer; background-color: #fff;"/>
                    </div>
                </span>
                <span class="col-md-6 col-lg-3">
                    <label for="return-time" class="p-0 m-0">
                        <strong><?php echo __('return_time'); ?></strong>
                    </label>
                    <div class="has-feedback">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="iconmark"><path d="M13 12l-.688-4h-.609l-.703 4c-.596.347-1 .984-1 1.723 0 1.104.896 2 2 2s2-.896 2-2c0-.739-.404-1.376-1-1.723zm-1-8c-5.522 0-10 4.477-10 10s4.478 10 10 10 10-4.477 10-10-4.478-10-10-10zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8zm-2-19.819v-2.181h4v2.181c-1.438-.243-2.592-.238-4 0zm9.179 2.226l1.407-1.407 1.414 1.414-1.321 1.321c-.462-.484-.964-.926-1.5-1.328z"></path></svg>
                        <select required="required" id="return-time" placeholder="<?php echo __('return_time'); ?>" name="return_time" class="form-control input-sm" data-rule-required='true' style="cursor: pointer; background-color: #fff;">
                            <?php for ($i = $start; $i <= $end; $i+=1800) { ?>  
                                <option <?php echo (date('G:i', $i) == '10:00') ? "selected='selected'" : ""; ?> value='<?php echo date('G:i', $i); ?>'><?php echo date('G:i', $i); ?></option>;
                            <?php } ?>
                        </select>
                    </div>
                </span>
            </div> </div>
            <div class="item-span col-sm-12 padding-0">
                <div class="item-span col-md-6 col-lg-3">
                    <label for="promo_code" class="p-0 m-0">
                        <strong><?php echo __('promo_code'); ?></strong>
                    </label>
                    <div class="has-feedback">
                    <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd" class="iconmark"><path d="M22 22h-20c-1.104 0-2-.896-2-2v-12c0-1.104.896-2 2-2h1.626l.078.283c.194.631.518 1.221.95 1.717h-2.154c-.276 0-.5.224-.5.5v5.5h20v-5.5c0-.276-.224-.5-.5-.5h-2.154c.497-.569.853-1.264 1.029-2h1.625c1.104 0 2 .896 2 2v12c0 1.104-.896 2-2 2zm-20-5v2.5c0 .276.224.5.5.5h19c.276 0 .5-.224.5-.5v-2.5h-20zm8.911-5h-2.911c.584-1.357 1.295-2.832 2-4-.647-.001-1.572.007-2 0-2.101-.035-2.987-1.806-3-3-.016-1.534 1.205-3.007 3-3 1.499.006 2.814.872 4 2.313 1.186-1.441 2.501-2.307 4-2.313 1.796-.007 3.016 1.466 3 3-.013 1.194-.899 2.965-3 3-.428.007-1.353-.001-2 0 .739 1.198 1.491 2.772 2 4h-2.911c-.241-1.238-.7-2.652-1.089-3.384-.388.732-.902 2.393-1.089 3.384zm-2.553-7.998c-1.131 0-1.507 1.918.12 1.998.237.012 2.235 0 2.235 0-1.037-1.44-1.52-1.998-2.355-1.998zm7.271 0c1.131 0 1.507 1.918-.12 1.998-.237.012-2.222 0-2.222 0 1.037-1.44 1.507-1.998 2.342-1.998z"></path></svg>
                       <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="christmas"><path d="M3.375 4.293c-.492-.678.525-1.422 1.015-.747.363.5.957.865 1.622 1.037-.693-1.084-1.104-2.259-1.522-3.601-.31-.999 1.115-1.405 1.427-.405.246.793.483 1.505.782 2.163.354-.496.457-.989.428-1.896-.027-.844 1.231-.871 1.257-.04.041 1.266-.29 2.134-.616 2.634-.228.35-.2.811.071 1.129.764.897 1.71 1.598 1.846 1.707-.566.135-1.085.325-1.6.558-.169-.136-.396-.32-.548-.458-.279-.251-.706-.334-1.079-.362-1.213-.089-2.35-.708-3.083-1.719zm6.912 9.078c-.167-.708-.771-1.17-1.348-1.033-.579.138-.913.823-.746 1.531s.77 1.17 1.348 1.033c.578-.138.912-.823.746-1.531zm4.285-7.098c.565.136 1.085.326 1.6.559.169-.136.396-.32.548-.458.279-.252.705-.335 1.079-.362 1.213-.089 2.35-.708 3.083-1.719.492-.678-.526-1.422-1.017-.747-.362.5-.956.865-1.621 1.037.693-1.085 1.104-2.26 1.521-3.602.311-.999-1.115-1.405-1.426-.405-.247.792-.484 1.505-.782 2.163-.354-.496-.458-.989-.428-1.896.028-.843-1.23-.87-1.257-.039-.041 1.266.291 2.134.617 2.634.228.35.2.811-.071 1.129-.763.897-1.71 1.598-1.846 1.706zm-9.88 3.549c.269.79 1.41 1.17 1.922.862-.351-.575-1.126-.974-1.922-.862zm10.37 2.515c-.578-.137-1.182.325-1.348 1.033s.167 1.393.746 1.531c.578.138 1.182-.325 1.348-1.033s-.168-1.393-.746-1.531zm7.938-4.323c-.396 2.576-2.524 4.355-4.109 4.671-.184 6.153-2.671 11.315-6.891 11.315s-6.707-5.162-6.891-11.315c-1.585-.316-3.713-2.095-4.109-4.671 1.985-.78 4.176-.78 6.016.346 1.053-.74 2.905-1.574 4.984-1.574s3.931.834 4.984 1.574c1.84-1.127 4.031-1.127 6.016-.346zm-1.719.944c-2.234-.417-3.866.652-4.349 1.06-.92-.646-2.514-1.842-4.932-1.842s-4.012 1.196-4.932 1.842c-.483-.408-2.115-1.477-4.349-1.06.535 1.144 1.796 2.513 3.738 2.578.042 1.39.033 5.347 1.783 8.424.84 1.475 2.057 2.65 3.76 2.65s2.92-1.176 3.76-2.65c1.75-3.077 1.741-7.034 1.783-8.424 1.942-.065 3.203-1.434 3.738-2.578zm-3.896 1.726c.512.308 1.654-.073 1.922-.862-.795-.112-1.57.287-1.922.862zm-5.385 9.997c-2.286 0-3.715-2.938-1.354-2.938h2.707c2.362 0 .933 2.938-1.353 2.938zm-.197-2.094h-.837c-.73 0-.288.909.418.909s1.149-.909.419-.909z"></path></svg>-->
                        <input  placeholder="<?php echo __('promo_code'); ?>" name="promo_code" class="form-control input-sm" type="text" id="promo_code" value=""/>
                    </div>
                </div>
                <div class="item-span col-md-6 col-lg-3">
                    <label for="rental_age" class="p-0 m-0">
                        <strong><?php echo __('drivers_age'); ?></strong>
                    </label>
                    <div class="has-feedback">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="iconmark"><path d="M12 2c3.032 0 5.5 2.467 5.5 5.5 0 1.458-.483 3.196-3.248 5.59 4.111 1.961 6.602 5.253 7.482 8.909h-19.486c.955-4.188 4.005-7.399 7.519-8.889-1.601-1.287-3.267-3.323-3.267-5.61 0-3.033 2.468-5.5 5.5-5.5zm0-2c-4.142 0-7.5 3.357-7.5 7.5 0 2.012.797 3.834 2.086 5.182-5.03 3.009-6.586 8.501-6.586 11.318h24c0-2.791-1.657-8.28-6.59-11.314 1.292-1.348 2.09-3.172 2.09-5.186 0-4.143-3.358-7.5-7.5-7.5z"></path></svg>
                        <select required="required" name="age" id="rental_age" class="form-control input-sm check-availability" placeholder="<?php echo __('drivers_age'); ?>" data-rule-required='true'>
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
                <div class="item-span col-sm-12 col-lg-6">
                    <label class="p-0 m-0">
                        &nbsp;
                    </label>
                    <button data-style="expand-left" class="btn btn-submit btn-primary btn-block ladda-button" style="z-index: 1;" autocomplete="off" value="<?php echo __('continue'); ?>" name="continue" type="submit">
                        <span class="ladda-label"><?php echo __('search_for_rent_a_car'); ?> <svg xmlns="http://www.w3.org/2000/svg" fill="#ffffff" width="20" height="20" viewBox="0 0 24 24" style="margin-left: 10px;"><path d="M24 0l-6 22-8.129-7.239 7.802-8.234-10.458 7.227-7.215-1.754 24-12zm-15 16.668v7.332l3.258-4.431-3.258-2.901z"></path></svg></span>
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