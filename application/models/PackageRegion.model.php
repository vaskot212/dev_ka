<?php

require_once MODELS_PATH . 'App.model.php';

class PackageRegionModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_package_region';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'region_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'package_id', 'type' => 'int', 'default' => ':NULL'),
    );

}
