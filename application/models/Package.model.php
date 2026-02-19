<?php

require_once MODELS_PATH . 'App.model.php';

class PackageModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_packages';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'from_date', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'to_date', 'type' => 'varchar', 'default' => ':NULL'),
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
        array('name' => 'waiver_excess', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'is_tp', 'type' => 'tinyint', 'default' => ':NULL'),
        array('name' => 'is_cdw', 'type' => 'tinyint', 'default' => ':NULL'),
        array('name' => 'is_pai', 'type' => 'tinyint', 'default' => ':NULL'),
        array('name' => 'is_scdw', 'type' => 'tinyint', 'default' => ':NULL'),
        array('name' => 'is_assistance', 'type' => 'tinyint', 'default' => ':NULL'),
        array('name' => 'is_unlimited_kilometers', 'type' => 'tinyint', 'default' => ':NULL'),
        array('name' => 'is_free_cancellation', 'type' => 'tinyint', 'default' => ':NULL'),
        array('name' => 'is_credit_card_required', 'type' => 'tinyint', 'default' => ':NULL'),
    );
	
	    // HARD FLAG: enable/disable packages feature
    const PACKAGES_ENABLED = false;

    public static function packagesEnabled()
    {
        return self::PACKAGES_ENABLED === true;
    }

}

?>