<?php

require_once MODELS_PATH . 'App.model.php';

class CarDiscount extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_features';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'feature', 'type' => 'varchar', 'default' => ''),
        array('name' => 'description', 'type' => 'text', 'default' => ''),
        array('name' => 'update', 'type' => 'varchar', 'default' => ''),
        array('name' => 'date', 'type' => 'varchar', 'default' => ''),
    );
}

?>