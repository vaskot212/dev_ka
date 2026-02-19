<?php

require_once MODELS_PATH . 'App.model.php';

class CarTypeModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_cars_types';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'car_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'type_id', 'type' => 'int', 'default' => ':NULL'),
    );

}
