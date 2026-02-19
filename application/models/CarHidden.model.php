<?php

require_once MODELS_PATH . 'App.model.php';

class CarHiddenModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_cars_hidden_dates';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'car_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'date_hide_car', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'date_hide_car_to', 'type' => 'varchar', 'default' => ':NULL'),
    );

}
