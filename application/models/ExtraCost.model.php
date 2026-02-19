<?php

require_once MODELS_PATH . 'App.model.php';

class ExtraCostModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_extra_cost_per_time';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'prices_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'car_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'time_from', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'time_to', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'extra_pickup', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'extra_dropoff', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'TIMESTAMP', 'default' => ':NULL')
    );
}

?>