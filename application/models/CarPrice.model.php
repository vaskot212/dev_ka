<?php

require_once MODELS_PATH . 'App.model.php';

class CarPriceModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_prices';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'region_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'location_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'car_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'from_date', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'to_date', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'days_from', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'days_to', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'title', 'type' => 'varchar', 'default' => ''),
        array('name' => 'description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'monday_dprice', 'type' => 'float', 'default' => '0'),
        array('name' => 'tuesday_dprice', 'type' => 'float', 'default' => '0'),
        array('name' => 'wednesday_dprice', 'type' => 'float', 'default' => '0'),
        array('name' => 'thursday_dprice', 'type' => 'float', 'default' => '0'),
        array('name' => 'friday_dprice', 'type' => 'float', 'default' => '0'),
        array('name' => 'saturday_dprice', 'type' => 'float', 'default' => '0'),
        array('name' => 'sunday_dprice', 'type' => 'float', 'default' => '0'),
        array('name' => 'monday_hprice', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'tuesday_hprice', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'wednesday_hprice', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'thursday_hprice', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'friday_hprice', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'saturday_hprice', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'sunday_hprice', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'monday_dlocation', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'tuesday_dlocation', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'wednesday_dlocation', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'thursday_dlocation', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'friday_dlocation', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'saturday_dlocation', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'sunday_dlocation', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'limit_mileage', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'extra_mileage_price', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'extra_hour_price', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'type', 'type' => 'varchar', 'default' => '0'),
    );

    function getCarsPrices($opts = array(), $params = array(), $option_arr_values = array()) {
        GzObject::loadFiles('Model', array('DiscountLocation', 'OneWay', 'Location', 'ExtraCost', 'Extra', 'CarDiscount', 'Car', 'Option','DiscountType'));
        $CarDiscountModel = new CarDiscountModel();
        $ExtraModel = new ExtraModel();
        $OptionModel = new OptionModel();
        $option_arr = $OptionModel->getAllPairValues();
        $ExtraCostModel = new ExtraCostModel();
        $LocationModel = new LocationModel();
        $OneWayModel = new OneWayModel();
        $DiscountTypeModel = new DiscountTypeModel();
        $DiscountLocationModel = new DiscountLocationModel();

        $result = array();

        $pickup_time = explode(':', $params['pickup_time']);
        $return_time = explode(':', $params['return_time']);

        $start_date = mktime($pickup_time[0], $pickup_time[1], 0, date('n', $params['start_date']), date('j', $params['start_date']), date('Y', $params['start_date']));
        $end_date = mktime($return_time[0], $return_time[1], 0, date('n', $params['end_date']), date('j', $params['end_date']), date('Y', $params['end_date']));

        if ($start_date > $end_date) {
            $c = $end_date;
            $end_date = $start_date;
            $start_date = $c;
        }

        $res = Util::getHD($start_date, $end_date, $option_arr);

        $hours = $res['h'];
        $days = $res['d'];
		
		$locationId = !empty($params['pickup_location']) ? (int)$params['pickup_location'] : 0;

		$pickupLoc = $locationId ? $LocationModel->get($locationId) : array();
		$regionId  = !empty($pickupLoc['region_id']) ? (int)$pickupLoc['region_id'] : 0;


        $price_arr = array();
        $car_id = $opts['car_id'];

                $opts = array();
        $opts['car_id = :car_id '] = array(':car_id' => $params['type_id']);
        $opts[':days BETWEEN days_from AND days_to'] = array(':days' => $days);
        $opts["((:from_date BETWEEN from_date AND to_date) OR (:to_date BETWEEN from_date AND to_date) OR (:to_date >= from_date AND :from_date <= to_date))"]
            = array(':from_date' => $start_date, ':to_date' => $end_date);

        $opts["(
    (location_id = :loc_id)
 OR (location_id IS NULL AND region_id = :reg_id)
 OR (location_id IS NULL AND region_id IS NULL)
)"] = array(
    ':loc_id' => $locationId,
    ':reg_id' => $regionId
	);

			
		$arr = $this->getAll($opts);

        // LOCATION FALLBACK:
        // Αν υπάρχουν τιμές με συγκεκριμένο location_id, χρησιμοποίησέ τες.
        // Αλλιώς χρησιμοποίησε τις default (location_id NULL).
        // RESOLVER: Location > Region > Global
if ($locationId > 0 || $regionId > 0) {

    $arrForLocation = array();
    $arrForRegion   = array();
    $arrDefault     = array();

    foreach ($arr as $row) {
        if (!is_null($row['location_id']) && (int)$row['location_id'] === $locationId) {
            $arrForLocation[] = $row;
        } elseif (
            is_null($row['location_id']) &&
            !is_null($row['region_id']) &&
            (int)$row['region_id'] === $regionId
        ) {
            $arrForRegion[] = $row;
        } elseif (is_null($row['location_id']) && is_null($row['region_id'])) {
            $arrDefault[] = $row;
        }
    }

    if (!empty($arrForLocation)) {
        $arr = $arrForLocation;
    } elseif (!empty($arrForRegion)) {
        $arr = $arrForRegion;
    } elseif (!empty($arrDefault)) {
        $arr = $arrDefault;
    }
}


        foreach ($arr as $k => $v) {

            for ($i = mktime(0, 0, 0, date('n', $start_date), date('j', $start_date), date('Y', $start_date)); $i <= (mktime(0, 0, 0, date('n', $start_date), date('j', $start_date), date('Y', $start_date)) + $days * 86400); $i += 86400) {
                if (mktime(0, 0, 0, date('n', $i), date('j', $i), date('Y', $i)) >= $v['from_date'] && mktime(0, 0, 0, date('n', $i), date('j', $i), date('Y', $i)) <= $v['to_date']) {
                    switch (date('N', $i)) {
                        case 1:
                            $price_arr[$i]['dprice'] = $v['monday_dprice'];
                            $price_arr[$i]['hprice'] = $v['monday_hprice'];
                            break;
                        case 2:
                            $price_arr[$i]['dprice'] = $v['tuesday_dprice'];
                            $price_arr[$i]['hprice'] = $v['tuesday_hprice'];
                            break;
                        case 3:
                            $price_arr[$i]['dprice'] = $v['wednesday_dprice'];
                            $price_arr[$i]['hprice'] = $v['wednesday_hprice'];
                            break;
                        case 4:
                            $price_arr[$i]['dprice'] = $v['thursday_dprice'];
                            $price_arr[$i]['hprice'] = $v['thursday_hprice'];
                            break;
                        case 5:
                            $price_arr[$i]['dprice'] = $v['friday_dprice'];
                            $price_arr[$i]['hprice'] = $v['friday_hprice'];
                            break;
                        case 6:
                            $price_arr[$i]['dprice'] = $v['saturday_dprice'];
                            $price_arr[$i]['hprice'] = $v['saturday_hprice'];
                            break;
                        case 7:
                            $price_arr[$i]['dprice'] = $v['sunday_dprice'];
                            $price_arr[$i]['hprice'] = $v['sunday_hprice'];
                            break;
                    }
                    $price_arr[$i]['id'] = $v['id'];
                }
            }
        }

        ksort($price_arr);

        $price = 0;
        $hprice = 0;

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

        $opts = array();
        $opts['type_id'] = $params['type_id'];
        $discounts = $DiscountTypeModel->getAll($opts);
        
        $did = array();
        
        foreach($discounts as $k => $v){
            $opts = array();
            $opts['location_id'] = $params['pickup_location'];
            $opts['discount_id'] = $v['discount_id'];
            $ld = $DiscountLocationModel->getAll($opts);
            
            if(!empty($ld[0])){
                $did[$v['discount_id']] = $v['discount_id'];
            }
        }
        
        $opts = array();
        $opts['(enable_promo_code = "1" AND t1.id IN("'.implode('","', $did).'") AND t1.promo_code = :promo_code AND :pickup BETWEEN t1.from_date AND t1.to_date AND t1.limit >= 1)'
                . ' OR (enable_promo_code = "0" AND t1.id IN("'.implode('","', $did).'") AND :pickup BETWEEN t1.from_date AND t1.to_date)'] = array(':pickup' => $start_date, ':promo_code' => $params['promo_code']);

        $discount_arr = $CarDiscountModel->getAll($opts);
        
        $result['special_offer'] = 0;

        if (!empty($discount_arr) && count($discount_arr) > 0) {

            foreach ($discount_arr as $discount) {
               
                if($discount['special_offer'] == 1){
                    $result['special_offer'] = 1;
                }
                
                switch ($discount['type']) {
                    case 'price':
                        $disc = $discount['discount'];
                        
                        if($discount['increase'] == '1'){
                            $price += $disc;
                        }else{
                            $price -= $disc;
                            $result['discount'] += $disc;
                        }
                        break;
                    case 'percent':
                        if($discount['increase'] == '1'){
                            $disc = $price * $discount['discount'] / 100;
                            $price += $disc;
                        }else{
                            $disc = $price * $discount['discount'] / 100;
                            $price -= $disc;
                            $result['discount'] += $disc;
                        }
                        break;
                }
            }
        }

        $opts = array();
        $opts['pickup_id = :pickup_id'] = array(':pickup_id' => $params['pickup_location']);
        $opts['dropoff_id = :dropoff_id'] = array(':dropoff_id' => $params['return_location']);
        $routes = $OneWayModel->getAll($opts);

        if (!empty($routes[0])) {
            $price += $routes[0]['extra_cost'];
        }

        $pickup = $pickup_time[0] * 60 * 60 + $pickup_time[1] * 60;
        $return = $return_time[0] * 60 * 60 + $return_time[1] * 60;

        $pickup_location = $LocationModel->get($params['pickup_location']);

        if (@$params['return_to_pickup_location'] == 1) {
            $return_location = $pickup_location;
        } else {
            $return_location = $LocationModel->get($params['return_location']);
        }

        if (@$params['return_to_pickup_location'] == 1 || $params['pickup_id'] == $params['return_id']) {

            if ($days < $pickup_location['free_pickup_charge_days']) {
                $price += $pickup_location['pickup_charge'];
            }
        }

        $early_pickup_time_from_arr = explode(':', $pickup_location['early_pickup_time_from']);
        $early_pickup_time_from = $early_pickup_time_from_arr[0] * 60 * 60 + $early_pickup_time_from_arr[1] * 60;

        $early_return_time_from_arr = explode(':', $return_location['early_pickup_time_from']);
        $early_return_time_from = $early_return_time_from_arr[0] * 60 * 60 + $early_return_time_from_arr[1] * 60;

        $early_pickup_time_to_arr = explode(':', $pickup_location['early_pickup_time_to']);
        $early_pickup_time_to = $early_pickup_time_to_arr[0] * 60 * 60 + $early_pickup_time_to_arr[1] * 60;

        $early_return_time_to_arr = explode(':', $return_location['early_pickup_time_to']);
        $early_return_time_to = $early_return_time_to_arr[0] * 60 * 60 + $early_return_time_to_arr[1] * 60;

        if ($early_pickup_time_from <= $early_pickup_time_to && $pickup <= $early_pickup_time_to && $pickup >= $early_pickup_time_from) {
            $price += $pickup_location['early_pickup_charge'];
        } elseif ($early_pickup_time_from > $early_pickup_time_to && (($pickup >= $early_pickup_time_from && $pickup <= (24 * 60 * 60)) || ($pickup <= $early_pickup_time_to))) {
            $price += $pickup_location['early_pickup_charge'];
        }

        /*
          if ($early_return_time_from <= $early_return_time_to && $return <= $early_return_time_to && $return >= $early_return_time_from) {
          $price += $return_location['early_pickup_charge'];
          } elseif ($early_return_time_from > $early_return_time_to && (($return >= $early_return_time_from && $return <= (24*60*60)) || ($return <= $early_return_time_to))) {
          $price += $return_location['early_pickup_charge'];
          }
         */
        $extra_pickup_price = 0;
        $extra_dropoff_price = 0;

        if (!empty($extra_pickup_prices_id)) {

            $opts = array();
            $opts['prices_id = :prices_id'] = array(':prices_id' => $extra_pickup_prices_id);
            $pickup = $pickup_time[0] * 60 * 60 + $pickup_time[1] * 60;
            $opts[':pickup BETWEEN time_from AND time_to'] = array(':pickup' => $pickup);

            $extra_pickup = $ExtraCostModel->getAll($opts);
            $extra_pickup_price = 0;

            foreach ($extra_pickup as $k => $v) {
                if ($v['extra_pickup'] > 0) {
                    $extra_pickup_price = $v['extra_pickup'];
                }
            }
        }

        if (!empty($extra_dropoff_prices_id)) {
            $opts = array();
            $opts['prices_id = :prices_id'] = array(':prices_id' => $extra_dropoff_prices_id);
            $dropoff = $return_time[0] * 60 * 60 + $return_time[1] * 60;
            $opts[':dropoff BETWEEN time_from AND time_to'] = array(':dropoff' => $dropoff);

            $extra_dropoff = $ExtraCostModel->getAll($opts);
            $extra_dropoff_price = 0;

            foreach ($extra_dropoff as $k => $v) {
                if ($v['extra_dropoff'] > 0) {
                    $extra_dropoff_price = $v['extra_dropoff'];
                }
            }
        }

        $price += $hprice * $hours;
        $price += $extra_pickup_price + $extra_dropoff_price;
        
        $result['price'] = round($price);

        return $result;
    }

}

?>