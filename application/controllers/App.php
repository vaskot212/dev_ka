<?php

require_once FRAMEWORK_PATH . 'Controller.class.php';

class App extends Controller {

    var $models = array();

    function __construct() {

        GzObject::loadFiles('Model', array('Languages', 'Local'));
        $LanguagesModel = new LanguagesModel();
        $LocalModel = new LocalModel();

        $this->tpl['languages'] = $LanguagesModel->getAll(null, 'order');

        foreach ($this->tpl['languages'] as $k => $v) {
            $this->tpl['local'][$v['id']] = $LocalModel->getAll(array('language_id' => $v['id']));
        }

        $default_language = $LanguagesModel->getAll(array('isdefault' => 1), 'order');
        $select_language = $this->getLanguage();

        $language = $LanguagesModel->getAll(array('id' => $select_language['id']), 'order');

        if (empty($language)) {

            $this->setLanguage($default_language[0]);
        }

        $this->tpl['default_language'] = $default_language[0];

        GzObject::loadFiles('Model', 'Option');
        $OptionModel = new OptionModel();

        $this->tpl['option_arr_values'] = $OptionModel->getAllPairValues();

        date_default_timezone_set($this->tpl['option_arr_values']['timezone']);
    }

    function isUser() {
        return $this->getRoleId() == 2;
		}

    function calclateBookingPrice($params) {
    GzObject::loadFiles('Model', array(
        'Package', 'PackageFreeExtra', 'DiscountLocation', 'ExtraPrice', 'OneWay',
        'Location', 'ExtraCost', 'Extra', 'CarDiscount', 'Car', 'CarPrice', 'Option', 'DiscountType'
    ));

    $LocationModel = new LocationModel();
    $CarPriceModel = new CarPriceModel();
    $PackageModel = new PackageModel();
    $CarModel = new CarModel();
    $CarDiscountModel = new CarDiscountModel();
    $ExtraModel = new ExtraModel();
    $OptionModel = new OptionModel();
    $option_arr = $OptionModel->getAllPairValues();
    $ExtraCostModel = new ExtraCostModel();
    $ExtraPriceModel = new ExtraPriceModel();
    $OneWayModel = new OneWayModel();
    $DiscountTypeModel = new DiscountTypeModel();
    $DiscountLocationModel = new DiscountLocationModel();
    $PackageFreeExtraModel = new PackageFreeExtraModel();

    $carId = isset($params['car_id']) ? (int)$params['car_id'] : 0;
    $car = $CarModel->get($carId);

    // NEW: initialize extra payment-plan fields (UI + logic)
    $result = array(
        'age_tax' => 0,
        'package_price' => 0,
        'extra_mileage' => 0,
        'price_for_extra_mileage' => 0,
        'price_for_extra_hours' => 0,
        'extra_hours' => 0,
        'car_price' => 0,
        'discount' => 0,
        'extra_price' => 0,
        'total' => 0,
        'tax' => 0,
        'deposit' => 0,

        // Payment plan fields (NEW)
        'payment_plan' => 'deposit',
        'payment_plan_discount' => 0,
        'rental_subtotal' => 0,
        'pay_today' => 0,
        'pay_later' => 0,
        'deposit_pay_today' => 0,
        'deposit_pay_later' => 0,
        'full_pay_today' => 0,
        'full_discount' => 0,

        // formatted legacy
        'formated_car_price' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_extra_price' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_discount' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_total' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_age_tax' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_deposit' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_tax' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_package_price' => Util::currenctFormat($option_arr['currency'], 0),

        // formatted payment-plan (NEW)
        'formated_rental_subtotal' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_pay_today' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_pay_later' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_deposit_pay_today' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_deposit_pay_later' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_full_pay_today' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_full_discount' => Util::currenctFormat($option_arr['currency'], 0),
        'formated_payment_plan_discount' => Util::currenctFormat($option_arr['currency'], 0),
    );

    $pickup_time = explode(':', (string)($params['pickup_time'] ?? '0:0'));
    $return_time = explode(':', (string)($params['return_time'] ?? '0:0'));

    if (empty($pickup_time[0])) $pickup_time[0] = 0;
    if (empty($pickup_time[1])) $pickup_time[1] = 0;
    if (empty($return_time[0])) $return_time[0] = 0;
    if (empty($return_time[1])) $return_time[1] = 0;

    $start_date = mktime(
        (int)$pickup_time[0], (int)$pickup_time[1], 0,
        date('n', (int)($params['start_date'] ?? time())),
        date('j', (int)($params['start_date'] ?? time())),
        date('Y', (int)($params['start_date'] ?? time()))
    );
    $end_date = mktime(
        (int)$return_time[0], (int)$return_time[1], 0,
        date('n', (int)($params['end_date'] ?? time())),
        date('j', (int)($params['end_date'] ?? time())),
        date('Y', (int)($params['end_date'] ?? time()))
    );

    if ($start_date > $end_date) {
        $c = $end_date;
        $end_date = $start_date;
        $start_date = $c;
    }

    $res = Util::getHD($start_date, $end_date, $this->tpl['option_arr_values']);
    $hours = (int)$res['h'];
    $days  = (int)$res['d'];

    $price_arr = array();
    $package_price_arr = array();

    $price = 0;
    $hprice = 0;
    $package_price = 0;
    $package_hprice = 0;

    $typeId = isset($car['type_id']) ? (int)$car['type_id'] : 0;

    $opts = array();
    $opts['car_id = :car_id '] = array(':car_id' => $typeId);
    $opts[':days BETWEEN days_from AND days_to'] = array(':days' => $days);
    $opts["((:from_date BETWEEN from_date AND to_date) OR (:to_date BETWEEN from_date AND to_date) OR (:to_date >= from_date AND :from_date <= to_date))"]
        = array(':from_date' => $start_date, ':to_date' => $end_date);

    $arr = $CarPriceModel->getAll($opts);

    $packageId = isset($params['package_id']) ? (int)$params['package_id'] : 0;
    $package = $PackageModel->get($packageId);

    $opts = array();
    $opts['package_id'] = $packageId;
    $package_extra_free_arr = $PackageFreeExtraModel->getAll($opts);

    $package_extra_free = array();
    foreach ($package_extra_free_arr as $key => $value) {
        $package_extra_free[$value['extra_id']] = $value;
    }

    foreach ($arr as $k => $v) {
        for ($i = mktime(0, 0, 0, date('n', $start_date), date('j', $start_date), date('Y', $start_date));
             $i <= (mktime(0, 0, 0, date('n', $start_date), date('j', $start_date), date('Y', $start_date)) + $days * 86400);
             $i += 86400) {

            if (mktime(0, 0, 0, date('n', $i), date('j', $i), date('Y', $i)) >= $v['from_date']
                && mktime(0, 0, 0, date('n', $i), date('j', $i), date('Y', $i)) <= $v['to_date']) {

                switch (date('N', $i)) {
                    case 1: $price_arr[$i]['dprice'] = $v['monday_dprice'];    $price_arr[$i]['hprice'] = $v['monday_hprice'];    break;
                    case 2: $price_arr[$i]['dprice'] = $v['tuesday_dprice'];   $price_arr[$i]['hprice'] = $v['tuesday_hprice'];   break;
                    case 3: $price_arr[$i]['dprice'] = $v['wednesday_dprice']; $price_arr[$i]['hprice'] = $v['wednesday_hprice']; break;
                    case 4: $price_arr[$i]['dprice'] = $v['thursday_dprice'];  $price_arr[$i]['hprice'] = $v['thursday_hprice'];  break;
                    case 5: $price_arr[$i]['dprice'] = $v['friday_dprice'];    $price_arr[$i]['hprice'] = $v['friday_hprice'];    break;
                    case 6: $price_arr[$i]['dprice'] = $v['saturday_dprice'];  $price_arr[$i]['hprice'] = $v['saturday_hprice'];  break;
                    case 7: $price_arr[$i]['dprice'] = $v['sunday_dprice'];    $price_arr[$i]['hprice'] = $v['sunday_hprice'];    break;
                }
                $price_arr[$i]['id'] = $v['id'];
            }
        }
    }

    for ($i = mktime(0, 0, 0, date('n', $start_date), date('j', $start_date), date('Y', $start_date));
         $i <= (mktime(0, 0, 0, date('n', $start_date), date('j', $start_date), date('Y', $start_date)) + $days * 86400);
         $i += 86400) {

        switch (date('N', $i)) {
            case 1: $package_price_arr[$i]['dprice'] = $package['monday_dprice'];    $package_price_arr[$i]['hprice'] = $package['monday_hprice'];    break;
            case 2: $package_price_arr[$i]['dprice'] = $package['tuesday_dprice'];   $package_price_arr[$i]['hprice'] = $package['tuesday_hprice'];   break;
            case 3: $package_price_arr[$i]['dprice'] = $package['wednesday_dprice']; $package_price_arr[$i]['hprice'] = $package['wednesday_hprice']; break;
            case 4: $package_price_arr[$i]['dprice'] = $package['thursday_dprice'];  $package_price_arr[$i]['hprice'] = $package['thursday_hprice'];  break;
            case 5: $package_price_arr[$i]['dprice'] = $package['friday_dprice'];    $package_price_arr[$i]['hprice'] = $package['friday_hprice'];    break;
            case 6: $package_price_arr[$i]['dprice'] = $package['saturday_dprice'];  $package_price_arr[$i]['hprice'] = $package['saturday_hprice'];  break;
            case 7: $package_price_arr[$i]['dprice'] = $package['sunday_dprice'];    $package_price_arr[$i]['hprice'] = $package['sunday_hprice'];    break;
        }
    }

    ksort($package_price_arr);
    ksort($price_arr);

    $d = 1;
    $i = 0;

    foreach ($price_arr as $k => $v) {
        if ($d <= $days) {
            if ($i == 0) {
                $extra_pickup_prices_id = $v['id'];
            }
            $price += $v['dprice'];
            $hprice = $v['hprice'];
            $extra_dropoff_prices_id = $v['id'];
        }
        $i++;
        $d++;
    }

    $d = 1;
    foreach ($package_price_arr as $k => $v) {
        if ($d <= $days) {
            $package_price += $package_price_arr[$k]['dprice'];
            $package_hprice = $package_price_arr[$k]['hprice'];
        }
        $d++;
    }

    $opts = array();
    $opts['type_id'] = $typeId;
    $discounts = $DiscountTypeModel->getAll($opts);

    $did = array();
    foreach ($discounts as $k => $v) {
        $opts = array();
        $opts['location_id'] = (int)($params['pickup_location'] ?? 0);
        $opts['discount_id'] = $v['discount_id'];
        $ld = $DiscountLocationModel->getAll($opts);

        if (!empty($ld[0])) {
            $did[$v['discount_id']] = $v['discount_id'];
        }
    }

    $promo = (string)($params['promo_code'] ?? '');
	$promo = trim((string)$promo);
	$result['promo_valid'] = 0;
    $pickupLocId = (int)($params['pickup_location'] ?? 0);
    $returnLocId = (int)($params['return_location'] ?? 0);

    if (!empty($did)) {
        $opts = array();
        $opts[
            '(enable_promo_code = "1" AND t1.promo_code = :promo_code AND t1.id IN("' . implode('","', $did) . '") AND :pickup BETWEEN t1.from_date AND t1.to_date AND t1.limit >= 1) ' .
            'OR (enable_promo_code = "0" AND t1.id IN("' . implode('","', $did) . '") AND :pickup BETWEEN t1.from_date AND t1.to_date)'
        ] = array(':pickup' => $start_date, ':promo_code' => $promo);
		
		
		$discount_arr = $CarDiscountModel->getAll($opts);
		

	if (!empty($discount_arr) && count($discount_arr) > 0) {
            foreach ($discount_arr as $discount) {
			if ($promo !== '' && !empty($discount['enable_promo_code']) && (int)$discount['enable_promo_code'] === 1) {
				$result['promo_valid'] = 1;
					}
					switch ($discount['type']) {
                    case 'price':
                        $disc = $discount['discount'];
                        if ($discount['increase'] == '1') {
                            $price += $disc;
                        } else {
                            $price -= $disc;
                            $result['discount'] = $disc;
                        }
                        break;

                    case 'percent':
                        if ($discount['increase'] == '1') {
                            $price += $price * $discount['discount'] / 100;
                        } else {
                            $result['discount'] = $price * $discount['discount'] / 100;
                            $price -= $result['discount'];
                        }
                        break;
                }
            }
        }
    }

    $opts = array();
    $opts['pickup_id = :pickup_id'] = array(':pickup_id' => $pickupLocId);
    $opts['dropoff_id = :dropoff_id'] = array(':dropoff_id' => $returnLocId);
    $routes = $OneWayModel->getAll($opts);

    if (!empty($routes[0])) {
        $price += $routes[0]['extra_cost'];
    }

    $opts = array();
    $opts['prices_id = :prices_id'] = array(':prices_id' => @$extra_pickup_prices_id);

    $pickup = (int)$pickup_time[0] * 60 * 60 + (int)$pickup_time[1] * 60;
    $return = (int)$return_time[0] * 60 * 60 + (int)$return_time[1] * 60;

    $opts[':pickup BETWEEN time_from AND time_to'] = array(':pickup' => $pickup);
    $extra_pickup = $ExtraCostModel->getAll($opts);
    $extra_pickup_price = 0;

    foreach ($extra_pickup as $k => $v) {
        if ($v['extra_pickup'] > 0) {
            $extra_pickup_price = $v['extra_pickup'];
        }
    }

    $opts = array();
    $opts['prices_id = :prices_id'] = array(':prices_id' => @$extra_dropoff_prices_id);

    $dropoff = (int)$return_time[0] * 60 * 60 + (int)$return_time[1] * 60;
    $opts[':dropoff BETWEEN time_from AND time_to'] = array(':dropoff' => $dropoff);
    $extra_dropoff = $ExtraCostModel->getAll($opts);
    $extra_dropoff_price = 0;

    foreach ($extra_dropoff as $k => $v) {
        if ($v['extra_dropoff'] > 0) {
            $extra_dropoff_price = $v['extra_dropoff'];
        }
    }

    $price += $hprice * $hours;
    $package_price += $package_hprice * $hours;
    $price += $extra_pickup_price + $extra_dropoff_price;

    $pickup_location = $LocationModel->get($pickupLocId);

    if (@$params['return_to_pickup_location'] == 1) {
        $return_location = $pickup_location;
    } else {
        $return_location = $LocationModel->get((int)($params['return_id'] ?? 0));
    }

    if ($days < (int)$pickup_location['free_pickup_charge_days']) {
        $price += $pickup_location['pickup_charge'];
    }

    $early_pickup_time_from_arr = explode(':', $pickup_location['early_pickup_time_from']);
    $early_pickup_time_from = (int)$early_pickup_time_from_arr[0] * 60 * 60 + (int)$early_pickup_time_from_arr[1] * 60;

    $early_return_time_from_arr = explode(':', $return_location['early_pickup_time_from']);
    $early_pickup_time_from = (int)$early_return_time_from_arr[0] * 60 * 60 + (int)$early_return_time_from_arr[1] * 60;

    $early_pickup_time_to_arr = explode(':', $pickup_location['early_pickup_time_to']);
    $early_pickup_time_to = (int)$early_pickup_time_to_arr[0] * 60 * 60 + (int)$early_pickup_time_to_arr[1] * 60;

    $early_return_time_to_arr = explode(':', $return_location['early_pickup_time_to']);
    $early_pickup_time_to = (int)$early_return_time_to_arr[0] * 60 * 60 + (int)$early_return_time_to_arr[1] * 60;

    if ($pickup <= $early_pickup_time_to && $pickup >= $early_pickup_time_from) {
        $price += $pickup_location['early_pickup_charge'];
    } elseif ($early_pickup_time_from > $early_pickup_time_to && (($pickup >= $early_pickup_time_from && $pickup <= (24 * 60 * 60)) || ($pickup <= $early_pickup_time_to))) {
        $price += $pickup_location['early_pickup_charge'];
    }

    if (!empty($params['return_datetime']) && !empty($price_arr['extra_hour_price'])) {
        $return_datetime = Util::dateToTimestamp($option_arr['date_format'] . ' ' . $option_arr['time_format'], $params['return_datetime']);
        $extra_hour = ceil(($return_datetime - $end_date) / (60 * 60));
        if ($extra_hour > 0) {
            $result['extra_hours'] = $extra_hour;
            $result['price_for_extra_hours'] = $extra_hour * $price_arr['extra_hour_price'];
        }
    }

    if (!empty($params['return_mileage']) && !empty($params['pickup_mileage']) && !empty($price_arr['extra_mileage_price'])) {
        $extra_mileage = $params['return_mileage'] - $params['pickup_mileage'];
        if ($extra_mileage > $price_arr['limit_mileage']) {
            $result['extra_mileage'] = $extra_mileage - $price_arr['limit_mileage'];
            $result['price_for_extra_mileage'] = $result['extra_mileage'] * $price_arr['extra_mileage_price'];
        }
    }

    if (!empty($price)) {

        $result['car_price'] = $price;
        $result['total'] = $price + $result['price_for_extra_hours'] + $result['price_for_extra_mileage'] + $package_price;

        $extra_price = 0;

        if (!empty($params['extra_id'])) {
            $extra_id = array();
            $eid = array();

            foreach ($params['extra_id'] as $id) {
                $extra_id[] = $id;
                $eid[$id] = $id;
            }

            $opts = array();
            $opts['id'] = $extra_id;
            $extras_arr = $ExtraModel->getAll($opts);

            foreach ($extras_arr as $extra) {
                $opts = array();
                $opts['extra_id = :extra_id'] = array(":extra_id" => $extra['id']);
                $opts["(:from_date BETWEEN date_from AND date_to)"] = array(':from_date' => $start_date);

                $extra_prices = $ExtraPriceModel->getAll($opts);

                if (!empty($extra_prices[0]['extra_price']) && !empty($extra_prices[0]['extra_calculate'])) {
                    $extra['extra_price'] = $extra_prices[0]['extra_price'];
                    $extra['extra_calculate'] = $extra_prices[0]['extra_calculate'];
                }

                $free_count = 0;
                if (!empty($package_extra_free[$extra['id']])) {
                    $free_count = $package_extra_free[$extra['id']]['free_count'];
                }

                if (!empty($package_extra_free[$extra['id']]['related_extra_id']) && in_array($package_extra_free[$extra['id']]['related_extra_id'], $eid)) {

                    if (($params['extra_value'][$extra['id']] + $params['extra_value'][$package_extra_free[$extra['id']]['related_extra_id']] - $free_count) > $params['extra_value'][$extra['id']]) {
                        $extra_count = $params['extra_value'][$extra['id']] - $free_count;
                    } else {
                        $extra_count = $params['extra_value'][$extra['id']] + $params['extra_value'][$package_extra_free[$extra['id']]['related_extra_id']] - $free_count;
                    }

                    if (($params['extra_value'][$extra['id']] + $params['extra_value'][$package_extra_free[$extra['id']]['related_extra_id']]) > $free_count) {
                        $params['extra_value'][$extra['id']] -= $extra_count;
                    }
                } else {
                    $extra_count = $params['extra_value'][$extra['id']] - $free_count;
                }

                $extra_count = ($extra_count > 0) ? $extra_count : 0;

                switch ($extra['extra_type']) {
                    case 'percount':
                        switch ($extra['extra_calculate']) {
                            case 'price':   $extra_price += $extra['extra_price'] * $extra_count; break;
                            case 'percent': $extra_price += ($result['total'] * $extra['extra_price'] * $extra_count) / 100; break;
                        }
                        break;

                    case 'perdaycount':
                        switch ($extra['extra_calculate']) {
                            case 'price':   $extra_price += $extra['extra_price'] * $days * $extra_count; break;
                            case 'percent': $extra_price += ($result['total'] * $extra['extra_price'] * $days * $extra_count) / 100; break;
                        }
                        break;

                    case 'perday':
                        switch ($extra['extra_calculate']) {
                            case 'price':   $extra_price += $extra['extra_price'] * $days; break;
                            case 'percent': $extra_price += ($result['total'] * $extra['extra_price'] * $days) / 100; break;
                        }
                        break;

                    case 'percent':
                        switch ($extra['extra_calculate']) {
                            case 'price':   $extra_price += $extra['extra_price']; break;
                            case 'percent': $extra_price += ($result['total'] * $extra['extra_price']) / 100; break;
                        }
                        break;
                }
            }

            $result['total'] += $extra_price;
            $result['extra_price'] = $extra_price;
        }

        if ((int)($params['age'] ?? 0) <= (int)$option_arr['age_for_tax'] && !empty($option_arr['age_tax'])) {
            switch ($option_arr['age_tax_type']) {
                case 'price':
                    $result['age_tax'] = $option_arr['age_tax'];
                    $result['total'] = $result['total'] + $result['age_tax'];
                    break;
                case 'percent':
                    $result['age_tax'] = ($result['total'] * $option_arr['age_tax']) / 100;
                    $result['total'] = $result['total'] + $result['age_tax'];
                    break;
            }
        }

        if (!empty($option_arr['tax'])) {
            switch ($option_arr['tax_type']) {
                case 'price':
                    $result['tax'] = $option_arr['tax'];
                    $result['total'] = $result['total'] + $result['tax'];
                    break;
                case 'percent':
                    $result['tax'] = ($result['total'] * $option_arr['tax']) / 100;
                    $result['total'] = $result['total'] + $result['tax'];
                    break;
            }
        }

        // legacy deposit (kept as-is)
        if (!empty($option_arr['deposit'])) {
            switch ($option_arr['deposit_type']) {
                case 'price':
                    $result['deposit'] = $option_arr['deposit'];
                    break;
                case 'percent':
                    $result['deposit'] = ($result['total'] * $option_arr['deposit']) / 100;
                    break;
            }
        }

        // ---------------- Payment plan rules (NEW) ----------------
        // We do NOT change legacy totals/extras/taxes logic above.
        // We apply payment-plan layer here:
        //  - Full discount (-5%) applies ONLY to rental_subtotal (no extras, no tax, no age_tax)
        //  - Deposit (10%) applies ONLY to rental_subtotal (no extras, no tax, no age_tax)
        //  - Remaining at pickup uses final total - pay_today (so it includes extras)
        $plan = isset($params['payment_plan']) ? (string)$params['payment_plan'] : 'deposit';
        if ($plan !== 'full' && $plan !== 'deposit') $plan = 'deposit';
        $result['payment_plan'] = $plan;

        $rentalSubtotal = (float)$result['total'] - (float)$result['extra_price'] - (float)$result['tax'] - (float)$result['age_tax'];
        if ($rentalSubtotal < 0) $rentalSubtotal = 0;
        $result['rental_subtotal'] = $rentalSubtotal;

        $fullDiscount = round($rentalSubtotal * 0.05);
        $deposit10    = round($rentalSubtotal * 0.10);

        $result['deposit_pay_today'] = $deposit10;
        $result['deposit_pay_later'] = (float)$result['total'] - (float)$deposit10;
        if ($result['deposit_pay_later'] < 0) $result['deposit_pay_later'] = 0;

        $result['full_discount'] = $fullDiscount;
        $result['full_pay_today'] = (float)$result['total'] - (float)$fullDiscount;
        if ($result['full_pay_today'] < 0) $result['full_pay_today'] = 0;

        if ($plan === 'full') {
            $result['payment_plan_discount'] = $fullDiscount;
            $result['total'] = $result['full_pay_today']; // total becomes discounted total
            $result['pay_today'] = $result['full_pay_today'];
            $result['pay_later'] = 0;
        } else {
            $result['payment_plan_discount'] = 0;
            $result['pay_today'] = $deposit10;
            $result['pay_later'] = $result['deposit_pay_later'];
        }
        // ----------------------------------------------------------

        $result['package_price'] = $package_price;

        // formatted legacy
        $result['formated_package_price'] = Util::currenctFormat($option_arr['currency'], round($result['package_price']));
        $result['formated_extra_price'] = Util::currenctFormat($option_arr['currency'], round($result['extra_price']));
        $result['formated_discount'] = Util::currenctFormat($option_arr['currency'], round($result['discount']));
        $result['formated_deposit'] = Util::currenctFormat($option_arr['currency'], round($result['deposit']));
        $result['formated_total'] = Util::currenctFormat($option_arr['currency'], round($result['total']));
        $result['formated_car_price'] = Util::currenctFormat($option_arr['currency'], round($result['car_price']));
        $result['formated_tax'] = Util::currenctFormat($option_arr['currency'], round($result['tax']));
        $result['formated_age_tax'] = Util::currenctFormat($option_arr['currency'], round($result['age_tax']));

        // formatted payment-plan (NEW)
        $result['formated_rental_subtotal'] = Util::currenctFormat($option_arr['currency'], round($result['rental_subtotal']));
        $result['formated_pay_today'] = Util::currenctFormat($option_arr['currency'], round($result['pay_today']));
        $result['formated_pay_later'] = Util::currenctFormat($option_arr['currency'], round($result['pay_later']));
        $result['formated_deposit_pay_today'] = Util::currenctFormat($option_arr['currency'], round($result['deposit_pay_today']));
        $result['formated_deposit_pay_later'] = Util::currenctFormat($option_arr['currency'], round($result['deposit_pay_later']));
        $result['formated_full_pay_today'] = Util::currenctFormat($option_arr['currency'], round($result['full_pay_today']));
        $result['formated_full_discount'] = Util::currenctFormat($option_arr['currency'], round($result['full_discount']));
        $result['formated_payment_plan_discount'] = Util::currenctFormat($option_arr['currency'], round($result['payment_plan_discount']));

        // round legacy
        $result['package_price'] = round($result['package_price']);
        $result['extra_price'] = round($result['extra_price']);
        $result['discount'] = round($result['discount']);
        $result['deposit'] = round($result['deposit']);
        $result['total'] = round($result['total']);
        $result['car_price'] = round($result['car_price']);
        $result['age_tax'] = round($result['age_tax']);
        $result['tax'] = round($result['tax']);

        // round payment-plan (NEW)
        $result['payment_plan_discount'] = round($result['payment_plan_discount']);
        $result['rental_subtotal'] = round($result['rental_subtotal']);
        $result['pay_today'] = round($result['pay_today']);
        $result['pay_later'] = round($result['pay_later']);
        $result['deposit_pay_today'] = round($result['deposit_pay_today']);
        $result['deposit_pay_later'] = round($result['deposit_pay_later']);
        $result['full_pay_today'] = round($result['full_pay_today']);
        $result['full_discount'] = round($result['full_discount']);
    }

    return $result;
}


    function calclateExtraPrices($params, $price, $option_arr_values) {
        GzObject::loadFiles('Model', array('ExtraPrice', 'Extra', 'CarPrice', 'Option'));
        $CarPriceModel = new CarPriceModel();
        $ExtraModel = new ExtraModel();
        $ExtraPriceModel = new ExtraPriceModel();
        $OptionModel = new OptionModel();
        $option_arr = $OptionModel->getAllPairValues();

        $result = array('car_price' => 0, 'discount' => 0, 'extra_price' => 0, 'total' => 0, 'tax' => 0, 'deposit' => 0, 'formated_car_price' => Util::currenctFormat($option_arr['currency'], 0), 'formated_extra_price' => Util::currenctFormat($option_arr['currency'], 0), 'formated_discount' => Util::currenctFormat($option_arr['currency'], 0), 'formated_total' => Util::currenctFormat($option_arr['currency'], 0), 'formated_tax' => Util::currenctFormat($option_arr['currency'], 0), 'formated_deposit' => Util::currenctFormat($option_arr['currency'], 0));

        $pickup_time = explode(':', $params['pickup_time']);
        $return_time = explode(':', $params['return_time']);

        $start_date = mktime($pickup_time[0], $pickup_time[1], 0, date('n', $params['start_date']), date('j', $params['start_date']), date('Y', $params['start_date']));
        $end_date = mktime($return_time[0], $return_time[1], 0, date('n', $params['end_date']), date('j', $params['end_date']), date('Y', $params['end_date']));

        if ($start_date > $end_date) {
            $c = $end_date;
            $end_date = $start_date;
            $start_date = $c;
        }

        $res = Util::getHD($start_date, $end_date, $option_arr_values);

        $hours = $res['h'];
        $days = $res['d'];

        $extra_price_arr = array();

        if (!empty($price)) {

            $result['car_price'] = $price;
            $result['total'] = $price;

            if (!empty($params['extra_id'])) {
                $extra_id = array();

                foreach ($params['extra_id'] as $id) {
                    $extra_id[] = $id;
                }

                $opts = array();
                $opts['id'] = $extra_id;

                $extras_arr = $ExtraModel->getAll($opts);

                foreach ($extras_arr as $extra) {

                    $extra_price = 0;

                    $opts = array();
                    $opts['extra_id = :extra_id'] = array(":extra_id" => $extra['id']);
                    $opts["(:from_date BETWEEN date_from AND date_to)"] = array(':from_date' => $start_date);

                    $extra_prices = $ExtraPriceModel->getAll($opts);

                    if (!empty($extra_prices[0]['extra_price']) && !empty($extra_prices[0]['extra_calculate'])) {
                        $extra['extra_price'] = $extra_prices[0]['extra_price'];
                        $extra['extra_calculate'] = $extra_prices[0]['extra_calculate'];
                    }

                    switch ($extra['extra_type']) {
                        case 'percount':
                            switch ($extra['extra_calculate']) {
                                case 'price':
                                    $extra_price = $extra['extra_price'] * $params['extra_value'][$extra['id']];
                                    break;
                                case 'percent':
                                    $extra_price = ($result['total'] * $extra['extra_price'] * $params['extra_value'][$extra['id']]) / 100;
                                    break;
                            }
                            break;
                        case 'perdaycount':
                            switch ($extra['extra_calculate']) {
                                case 'price':
                                    $extra_price = $extra['extra_price'] * $days * $params['extra_value'][$extra['id']];
                                    break;
                                case 'percent':
                                    $extra_price = ($result['total'] * $extra['extra_price'] * $days * $params['extra_value'][$extra['id']]) / 100;
                                    break;
                            }
                            break;
							case 'perday':
                            switch ($extra['extra_calculate']) {
                                case 'price':
                                    $extra_price = $extra['extra_price'] * $days;
                                    break;
                                case 'percent':
                                    $extra_price = ($result['total'] * $extra['extra_price'] * $days) / 100;
                                    break;
                            }
                            break;
                        case 'percent':
                            switch ($extra['extra_calculate']) {
                                case 'price':
                                    $extra_price = $extra['extra_price'];
                                    break;
                                case 'percent':
                                    $extra_price = ($result['total'] * $extra['extra_price']) / 100;
                                    break;
                            }
                            break;
                    }

                    $extra_price_arr[$extra['id']] = $extra_price;
                }
            }
        }

        return $extra_price_arr;
    }

    function getNotAvailabilityCarsIDs($params) {
        GzObject::loadFiles('Model', array('Blocking', 'Booking'));
        $BookingModel = new BookingModel();
        $BlockingModel = new BlockingModel();

        $pickup_time = explode(':', $params['pickup_time']);
        $return_time = explode(':', $params['return_time']);

        $start_date = mktime($pickup_time[0], $pickup_time[1], 0, date('n', $params['start_date']), date('j', $params['start_date']), date('Y', $params['start_date']));
        $end_date = mktime($return_time[0], $return_time[1], 0, date('n', $params['end_date']), date('j', $params['end_date']), date('Y', $params['end_date']));

        $sd = $start_date - $this->tpl['option_arr_values']['interval_between_rent'] * 60 * 60;
        $ed = $end_date + $this->tpl['option_arr_values']['interval_between_rent'] * 60 * 60;

        $sql = "SELECT car_id FROM `" . $BookingModel->getTable() . "` as `t1`
                WHERE (
                `t1`.`start_time` BETWEEN '" . $sd . "' AND '" . $ed . "') 
                OR (`t1`.`end_time` BETWEEN '" . $sd . "' AND '" . $ed . "')
                OR (`t1`.`start_time` <= '" . $sd . "' AND `t1`.`end_time`>= '" . $ed . "')
                ";

        $bookings = $BookingModel->execute($sql);

        $item_id = array();

        foreach ($bookings as $k => $v) {
            $item_id[$v['car_id']] = $v['car_id'];
        }

        $sql = "SELECT car_id FROM `" . $BlockingModel->getTable() . "` as `t1`
                WHERE (
                `t1`.`from_date` BETWEEN '" . $start_date . "' AND '" . $end_date . "') 
                OR (`t1`.`to_date` BETWEEN '" . $start_date . "' AND '" . $end_date . "')
                OR (`t1`.`from_date` <= '" . $start_date . "' AND `t1`.`to_date`>= '" . $end_date . "')
                ";

        $blockings = $BlockingModel->execute($sql);

        foreach ($blockings as $k => $v) {
            $item_id[$v['car_id']] = $v['car_id'];
        }

        return $item_id;
    }

    function getHidgenCarsIDs($date) {
        GzObject::loadFiles('Model', array('CarHidden'));
        $CarHiddenModel = new CarHiddenModel();

        $opts = array();
        $opts["(date_hide_car <= :date_hide AND date_hide_car_to >= :date_hide)"] = array(':date_hide' => $date);
        $arr = $CarHiddenModel->getAll($opts);

        $item_id = array();

        foreach ($arr as $k => $v) {
            $item_id[$v['car_id']] = $v['car_id'];
        }

        return $item_id;
    }

    function sendBookingEmails($id, $type, $group, $lang_id = null) {
        GzObject::loadFiles('Model', array('Option', 'Booking', 'Field'));
        $OptionModel = new OptionModel();
        $BookingModel = new BookingModel();
        $FieldModel = new FieldModel();
        $option_arr = $OptionModel->getAllPairValues();

        $i18n = $FieldModel->getI18n(null, $OptionModel->getTable());

        $opts = array();
        $opts['booking_id'] = $id;
        $booking_details = $BookingModel->getBookingDetails($id);

        if (empty($lang_id)) {
            $lang_id = $booking_details['language'];
        }

        $replacement = array();
        $replacement['booking_number'] = $booking_details['booking_number'];
        $replacement['title'] = $booking_details['title'];
        $replacement['first_name'] = $booking_details['first_name'];
        $replacement['second_name'] = $booking_details['second_name'];
        $replacement['phone'] = $booking_details['phone'];
        $replacement['email'] = $booking_details['email'];
        $replacement['company'] = $booking_details[''];
        $replacement['address_1'] = $booking_details['address_1'];
        $replacement['address_2'] = $booking_details['address_2'];
        $replacement['city'] = $booking_details['city'];
        $replacement['state'] = $booking_details['state'];
        $replacement['zip'] = $booking_details['zip'];
        $replacement['country'] = $booking_details['country'];
        $replacement['male'] = $booking_details['male'];
        $replacement['additional'] = $booking_details['additional'];
        $payment_method_arr = __('payment_method_arr');
        $replacement['payment_method'] = $payment_method_arr[$booking_details['payment_method']];
        $replacement['deposit'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['deposit']);
        $replacement['tax'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['tax']);
        $replacement['car_price'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['car_price']);
        $replacement['extra_price'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['extra_price']);
        $replacement['total'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['total']);
        $replacement['discount'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['discount']);
        $replacement['pickupDateTime'] = $booking_details['pickupDateTime'];
        $replacement['returnDateTime'] = $booking_details['returnDateTime'];
        $replacement['created'] = $booking_details['created'];
        $replacement['pickup_location'] = $booking_details['pickup_location'];
        $replacement['return_location'] = $booking_details['return_location'];
        $replacement['extras'] = implode('<br> ', $booking_details['extras']);
        $replacement['make'] = $booking_details['make'];
        $replacement['model'] = $booking_details['model'];
        $replacement['year'] = $booking_details['year'];
        $replacement['mileage'] = $booking_details['mileage'];
        $replacement['fuel'] = $booking_details['fuel'];
        $replacement['passengers'] = $booking_details['passengers'];
        $replacement['bags'] = $booking_details['bags'];
        $replacement['doors'] = $booking_details['doors'];
        $replacement['transmission'] = $booking_details['transmission'];
        $replacement['rental_days'] = $booking_details['rental_days'];
        $replacement['car_type'] = $booking_details['car_type'];
        $replacement['package'] = $booking_details['package'];
        $replacement['waiver'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['waiver']);
        $replacement['package_price'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['package_price']);

        $replacement['meeting_place_name'] = $booking_details['meeting_place_name'];

        $location_type_arr = __('location_type_arr');

        if (!empty($booking_details['location_type']) && ($booking_details['location_type'] == 'office' || $booking_details['location_type'] == 'meet_and_deliver' || $booking_details['location_type'] == 'other')) {
            $replacement['location_type_label'] = '';
            $replacement['location_type'] = '';
            $replacement['hotel_name'] = '';
            $replacement['vessel_name'] = '';
            $replacement['flight_number'] = '';
        } elseif (!empty($booking_details['location_type']) && $booking_details['location_type'] == 'hotel') {
            //$replacement['location_type_label'] = $location_type_arr[$booking_details['location_type']];
            $replacement['location_type_label'] = __('hotel_name');
            $replacement['location_type'] = $booking_details['hotel_name'];
            $replacement['hotel_name'] = $booking_details['hotel_name'];
            $replacement['vessel_name'] = '';
            $replacement['flight_number'] = '';
        } elseif (!empty($booking_details['location_type']) && $booking_details['location_type'] == 'port') {
            //$replacement['location_type_label'] = $location_type_arr[$booking_details['location_type']];
            $replacement['location_type_label'] = __('vessel_name');
            $replacement['location_type'] = $booking_details['vessel_name'];
            $replacement['vessel_name'] = $booking_details['vessel_name'];
            $replacement['hotel_name'] = '';
            $replacement['flight_number'] = '';
        } elseif (!empty($booking_details['location_type']) && $booking_details['location_type'] == 'airport') {
            //$replacement['location_type_label'] = $location_type_arr[$booking_details['location_type']];
            $replacement['location_type_label'] = __('flight_number');
            $replacement['location_type'] = $booking_details['flight_number'];
            $replacement['flight_number'] = $booking_details['flight_number'];
            $replacement['hotel_name'] = '';
            $replacement['vessel_name'] = '';
        }

        if ($group == 'admin') {
            $id = base64_encode('id=' . $booking_details['id'] . '/not_login');
            $replacement['cancel_button'] = "<a href='" . INSTALL_URL . 'admin.php?controller=GzBooking&action=cabs&ibs=' . $id . "'>Cancel Request</a>";
            $replacement['confirm_button'] = "<a href='" . INSTALL_URL . 'admin.php?controller=GzBooking&action=cbs&ibs=' . $id . "'>Confirm Request</a>";
        } else {
            $replacement['cancel_button'] = '';
            $replacement['confirm_button'] = '';
        }

        $replacement['included_rate'] = $booking_details['included_rate'];

        switch ($type) {
            case 'create':
                switch ($group) {
                    case 'client':
                        $message = Util::replaceToken($i18n[$lang_id]['client_create_email_booking'], $replacement);
                        $subjetc = Util::replaceToken($i18n[$lang_id]['client_create_subject_booking'], $replacement);
                        $to = $booking_details['email'];
                        break;
                    case 'admin':
                        $message = Util::replaceToken($i18n[$lang_id]['admin_create_email_booking'], $replacement);
                        $subjetc = Util::replaceToken($i18n[$lang_id]['admin_create_subject_booking'], $replacement);
                        $to = $option_arr['notify_email'];
                        break;
                }
                break;
            case 'confirmation':
                switch ($group) {
                    case 'client':
                        $message = Util::replaceToken($i18n[$lang_id]['client_confirmation_email_booking'], $replacement);
                        $subjetc = Util::replaceToken($i18n[$lang_id]['client_confirmation_subject_booking'], $replacement);
                        $to = $booking_details['email'];
                        break;
                    case 'admin':
                        $message = Util::replaceToken($i18n[$lang_id]['admin_confirmation_email_booking'], $replacement);
                        $subjetc = Util::replaceToken($i18n[$lang_id]['admin_confirmation_subject_booking'], $replacement);
                        $to = $option_arr['notify_email'];
                        break;
                }
                break;
            case 'cancellation':
                switch ($group) {
                    case 'client':
                        $message = Util::replaceToken($i18n[$lang_id]['client_cancellation_email_booking'], $replacement);
                        $subjetc = Util::replaceToken($i18n[$lang_id]['client_cancellation_subject_booking'], $replacement);
                        $to = $booking_details['email'];
                        break;
                    case 'admin':
                        $message = Util::replaceToken($i18n[$lang_id]['admin_cancellation_email_booking'], $replacement);
                        $subjetc = Util::replaceToken($i18n[$lang_id]['admin_cancellation_subject_booking'], $replacement);
                        $to = $option_arr['notify_email'];
                        break;
                }
                break;
        }
        require_once APP_PATH . '/helpers/PHPMailer_5.2.4/class.phpmailer.php';
        try {
            $mail = new PHPMailer(true); //New instance, with exceptions enabled
            $mail->CharSet = "UTF-8";
            //$mail->IsSendmail();  // tell the class to use Sendmail
            if ($option_arr['send_email'] == 'smtp') {
                $mail->IsSMTP();
                //$mail->SMTPDebug = 2;
                $mail->SMTPAuth = true;                  // enable SMTP authentication
                $mail->SMTPSecure = 'tls';
                $mail->Host = $option_arr['smtp_host']; // sets the SMTP server
                $mail->Port = $option_arr['smtp_port'];                    // set the SMTP port for the GMAIL server
                $mail->Username = $option_arr['smtp_user']; // SMTP account username
                $mail->Password = $option_arr['smtp_pass'];
            }
            $mail->AddReplyTo($option_arr['notify_email'], "Admin");
            $mail->From = $option_arr['notify_email'];
            $mail->FromName = $option_arr['notify_email'];
            $to = $to;
            $mail->AddAddress($to);
            $mail->Subject = $subjetc;
            $mail->AltBody = "To view the message, please use an HTML compatible email viewer!"; // optional, comment out and test
            $mail->WordWrap = 80; // set word wrap
            $mail->MsgHTML($message);

            $mail->IsHTML(true); // send as HTML
            $mail->Send();
        } catch (phpmailerException $e) {
            //echo $e->errorMessage();
        }
    }

    function create_backup() {
        GzObject::loadFiles('Model', array('Backup'));
        $BackupModel = new BackupModel();

        if (stripos(PHP_OS, 'win') === 0) {
            $tables = '*';

            $link = mysqli_connect(DEFAULT_HOST, DEFAULT_USER, DEFAULT_PASS);
            mysqli_select_db($link, DEFAULT_DB);

            //get all of the tables
            if ($tables == '*') {
                $tables = array();
                $result = mysqli_query($link, 'SHOW TABLES');
                while ($row = mysqli_fetch_row($result)) {
                    $tables[] = $row[0];
                }
            } else {
                $tables = is_array($tables) ? $tables : explode(',', $tables);
            }

            $return = '';
            //cycle through
            foreach ($tables as $table) {
                $result = mysqli_query($link, 'SELECT * FROM ' . $table);
                $num_fields = mysqli_num_fields($result);

                $return .= 'DROP TABLE IF EXISTS ' . $table . ';';
                $row2 = mysqli_fetch_row(mysqli_query($link, 'SHOW CREATE TABLE ' . $table));
                $return .= "\n\n" . $row2[1] . ";\n\n";

                for ($i = 0; $i < $num_fields; $i++) {
                    while ($row = mysqli_fetch_row($result)) {
                        $return .= 'INSERT INTO ' . $table . ' VALUES(';
                        for ($j = 0; $j < $num_fields; $j++) {
                            $row[$j] = addslashes($row[$j]);
                            $row[$j] = preg_replace("#\n#", "\\n", $row[$j]);
                            if (isset($row[$j])) {
                                $return .= '"' . $row[$j] . '"';
                            } else {
                                $return .= '""';
                            }
                            if ($j < ($num_fields - 1)) {
                                $return .= ',';
                            }
                        }
                        $return .= ");\n";
                    }
                }
                $return .= "\n\n\n";
            }

            //save file
            $time = time();
            $file = 'db-backup-' . $time . '.sql';
            $handle = fopen(INSTALL_PATH . 'application/web/upload/backup/' . $file, 'w+');
            fwrite($handle, $return);
            fclose($handle);
        } else {
            $time = time();
            $file = 'db-backup-' . $time . '.sql';
            $backup_path = INSTALL_PATH . 'application/web/upload/backup/' . $file;

            exec('mysqldump --user=' . DEFAULT_USER . ' --password=' . DEFAULT_PASS . ' --host=' . DEFAULT_HOST . ' ' . DEFAULT_DB . ' > ' . $backup_path);
        }

        $data = array();
        $data['file_name'] = $file;
        $data['date'] = time();

        $BackupModel->save($data);
    }
}
