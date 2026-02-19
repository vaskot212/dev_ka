<?php

require_once MODELS_PATH . 'App.model.php';

class DiscountTypeModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_discount_type';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'type_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'discount_id', 'type' => 'int', 'default' => ':NULL'),
    );

}

?>