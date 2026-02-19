<?php

require_once MODELS_PATH . 'App.model.php';

class CarDiscountModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_discount';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'type_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'special_offer', 'type' => 'enum', 'default' => ':0'),
        array('name' => 'increase', 'type' => 'enum', 'default' => ':1'),
        array('name' => 'enable_promo_code', 'type' => 'enum', 'default' => ':1'),
        array('name' => 'limit', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'from_date', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'to_date', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'promo_code', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'length_to', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'discount', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'type', 'type' => 'enum', 'default' => ':NULL'),
    );

}

?>