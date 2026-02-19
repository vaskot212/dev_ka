<?php

require_once MODELS_PATH . 'App.model.php';

class TypeModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_types';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'type', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'age_limit', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'description', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'update', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),
    );

}