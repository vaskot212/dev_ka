<?php

require_once MODELS_PATH . 'App.model.php';

class PackageCarModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_cars_package';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'car_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'package_id', 'type' => 'int', 'default' => ':NULL'),
    );

}
