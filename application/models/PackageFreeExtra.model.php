<?php

require_once MODELS_PATH . 'App.model.php';

class PackageFreeExtraModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_package_extra_free';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'extra_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'package_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'free_count', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'related_extra_id', 'type' => 'int', 'default' => ':NULL'),
    );

}
