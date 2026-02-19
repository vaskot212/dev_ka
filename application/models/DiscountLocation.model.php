<?php

require_once MODELS_PATH . 'App.model.php';

class DiscountLocationModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_discount_location';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'location_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'discount_id', 'type' => 'int', 'default' => ':NULL'),
    );

}

?>