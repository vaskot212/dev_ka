<?php

require_once MODELS_PATH . 'App.model.php';

class ExtraPriceModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_extra_prices';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'extra_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'date_from', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'date_to', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'extra_price', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'extra_calculate', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),
    );

}

?>