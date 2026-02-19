<?php

require_once MODELS_PATH . 'App.model.php';

class AttributeModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_attributes';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'title', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'description', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'icon', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'color', 'type' => 'varchar', 'default' => ':NULL')
    );
}

?>