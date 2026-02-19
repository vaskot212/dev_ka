<?php

require_once MODELS_PATH . 'App.model.php';

class ParentLocationModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_parent_locations';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'location', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'update', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'sort_by', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),
    );

}

?>