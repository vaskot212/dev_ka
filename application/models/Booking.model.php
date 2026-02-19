<?php

require_once MODELS_PATH . 'App.model.php';

class BookingModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_booking';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'package_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'booking_number', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'booking_ref', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'renteon_ref', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'start_time', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'end_time', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'pickup_date', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'pickup_hour', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'pickup_minutes', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'return_date', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'return_hour', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'return_minutes', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'car_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'price_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'pickup_location_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'return_location_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'pickup_mileage', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'return_mileage', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'return_datetime', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'extra_hours', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'extra_mileage', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'is_read', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'price_for_extra_hours', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'price_for_extra_mileage', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'car_price', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'extra_price', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'package_price', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'tax', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'age_tax', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'total', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'deposit', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'discount', 'type' => 'float', 'default' => ':NULL'),
		array('name' => 'payment_plan', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'payment_plan_discount', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'promo_code', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'first_name', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'second_name', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'phone', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'email', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'company', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'address_1', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'address_2', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'state', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'city', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'zip', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'country', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'male', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'age', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'additional', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'status', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'payment_method', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'cc_type', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'cc_num', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'cc_code', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'cc_exp_month', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'cc_exp_year', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'start_time', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'end_time', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'flight_number', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'vessel_name', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'hotel_name', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'meeting_place_name', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'language', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),
    );

    /**
     * Generate booking public reference: MZ-XXXXXXX
     * Charset: A-Z, 0-9
     */
    private function generateBookingRef($len = 7)
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $out = '';
        for ($i = 0; $i < $len; $i++) {
            $out .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return 'MZ-' . $out;
    }

    /**
     * Override save ONLY for bookings to ensure booking_ref is set on INSERT.
     */
    public function save($data)
    {
        // Detect INSERT (no primary key provided)
        $pk = $this->getStructure()->getPrimaryKey($this->getTable());
        $isInsert = empty($data[$pk]) && empty($data['id']);

        // On new booking, ensure booking_ref exists
        if ($isInsert && empty($data['booking_ref'])) {

            for ($tries = 0; $tries < 5; $tries++) {
                $ref = $this->generateBookingRef(7);

                // pre-check (helps avoid unnecessary duplicate attempts)
                $exists = $this->from($this->getTable())
                    ->where('booking_ref', $ref)
                    ->fetch();

                if (!empty($exists)) {
                    continue;
                }

                $data['booking_ref'] = $ref;

                try {
                    return parent::save($data);
                } catch (Exception $e) {
                    // Retry only on duplicate key errors
                    $msg = $e->getMessage();
                    if (strpos($msg, '1062') !== false || stripos($msg, 'Duplicate') !== false) {
                        $data['booking_ref'] = null;
                        continue;
                    }
                    throw $e;
                }
            }

            throw new Exception('Could not generate unique booking_ref after multiple attempts.');
        }

        // UPDATE or already provided booking_ref
        return parent::save($data);
    }
	
	
	public function authenticate($ref, $email) {
    
    return $this->from($this->getTable())
                ->where('booking_ref', trim((string)$ref))
                ->where('email', trim((string)$email))
                ->fetch();
}
	

public function getBookingDetails($id, $overrideLangId = null) {
        // Αρχική λήψη γλώσσας από το session ως βάση
        $language_arr = isset($_SESSION['lang']) ? $_SESSION['lang'] : array('id' => 1);
        $language_id = $language_arr['id'];

        GzObject::loadFiles('Model', array('Option', 'Car', 'Extra', 'BookingExtra', 'Location', 'Type', 'Package'));
        $CarModel = new CarModel();
        $BookingExtraModel = new BookingExtraModel();
        $OptionModel = new OptionModel();
        $LocationModel = new LocationModel();
        $TypeModel = new TypeModel();
        $PackageModel = new PackageModel();

        $arr = $this->get($id);
        
        if (empty($arr)) {
            return array();
        }

        // --- ΛΟΓΙΚΗ ΠΟΛΥΓΛΩΣΣΙΚΟΤΗΤΑΣ (Option B) ---
        if ($overrideLangId !== null) {
            // Αν έχουμε ρητή εντολή για γλώσσα (π.χ. από το Manage Booking), χρησιμοποιούμε αυτή
            $language_id = $overrideLangId;
        } else {
            // Αλλιώς, αν η κράτηση έχει δική της γλώσσα (για Emails/Admin), χρησιμοποιούμε εκείνη
            if(!empty($arr['language'])){
                $language_id = $arr['language'];
            }
        }

        $option_arr = $OptionModel->getAllPairValues();
        $car = $CarModel->getI18n($arr['car_id']);
        $pickup = $LocationModel->getI18n($arr['pickup_location_id']);
        $return = $LocationModel->getI18n($arr['return_location_id']);
        $type = $TypeModel->getI18n($car['type_id']);

        if(!empty($arr['package_id'])){
            $package = $PackageModel->getI18n($arr['package_id']);
            $arr['package'] = isset($package['i18n'][$language_id]['title']) ? $package['i18n'][$language_id]['title'] : '';
            $arr['waiver'] = $package['waiver_excess'];
        } else {
            $arr['package'] = '';
            $arr['waiver'] = '';
        }

        // Μεταφρασμένα στοιχεία βάσει του $language_id που επιλέχθηκε παραπάνω
        $arr['pickup_location'] = isset($pickup['i18n'][$language_id]['location']) ? $pickup['i18n'][$language_id]['location'] : '';
        $arr['return_location'] = isset($return['i18n'][$language_id]['location']) ? $return['i18n'][$language_id]['location'] : '';
        $arr['location_type'] = $pickup['location_type'];
        $arr['make'] = isset($car['i18n'][$language_id]['make']) ? $car['i18n'][$language_id]['make'] : '';
        $arr['model'] = isset($car['i18n'][$language_id]['model']) ? $car['i18n'][$language_id]['model'] : '';
        $arr['car_type'] = isset($type['i18n'][$language_id]['type']) ? $type['i18n'][$language_id]['type'] : '';
        $arr['year'] = $car['year'];
        $arr['mileage'] = $car['mileage'];
        $arr['fuel'] = $car['fuel'];
        $arr['passengers'] = $car['passengers'];
        $arr['bags'] = $car['bags'];
        $arr['doors'] = $car['doors'];
        
        $transmission_arr = __('transmission_array');
        $arr['transmission'] = isset($transmission_arr[$car['transmission']]) ? $transmission_arr[$car['transmission']] : '';

        if ($arr['deposit'] > 0) {
            $arr['amount'] = $arr['deposit'];
        } else {
            $arr['amount'] = $arr['total'];
        }

        $res = Util::getHD($arr['start_time'], $arr['end_time'], $option_arr);
        $hours = $res['h'];
        $days = $res['d'];

        if ($hours >= 24) {
            $d = floor($hours / 24);
            $hours = $hours - $d * 24;
        }

        $arr['rental_days'] = $days;
        $arr['pickupDateTime'] = date($option_arr['date_format'] . ' ' . $option_arr['time_format'], $arr['start_time']);
        $arr['returnDateTime'] = date($option_arr['date_format'] . ' ' . $option_arr['time_format'], $arr['end_time']);

        $booked_extras = $BookingExtraModel->getExtraBookingWithExtra(array('booking_id' => $id));
        $arr['booked_extras'] = array();
        $arr['extras'] = array();

        $extra_type = __('extra_type');
        $text = __('cdw_insurance');

        foreach ($booked_extras as $extra) {
            $arr['booked_extras'][$extra['extra_id']] = $extra;
            $extra_name = isset($extra['extra']['i18n'][$language_id]['extra']) ? $extra['extra']['i18n'][$language_id]['extra'] : '';
            $type_label = isset($extra_type[$extra['extra']['extra_type']]) ? $extra_type[$extra['extra']['extra_type']] : '';
            
            if ($extra['count'] > 0) {
                $arr['extras'][] = $extra_name . ' (' . $type_label . ') x ' . $extra['count'] . ' - ' . Util::currenctFormat($option_arr['currency'], $extra['price']);
            } else {
                $arr['extras'][] = $extra_name . ' (' . $type_label . ') - ' . Util::currenctFormat($option_arr['currency'], $extra['price']);
            }

            // Έλεγχος για FDW ασφάλεια βάσει των IDs που χρησιμοποιεί το σύστημα
            if (in_array($extra['extra_id'], array(14, 15, 16, 17, 18, 19, 20, 21, 22))) {
                $text = __('fdw_insurance');
            }
        }

        $arr['included_rate'] = $text;
        $arr['created'] = date($option_arr['date_format'], $arr['date']);

        return $arr;
    }

}

?>
