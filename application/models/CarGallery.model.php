<?php

require_once MODELS_PATH . 'App.model.php';

class CarGalleryModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_cars_gallery';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'car_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'thumb', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'preview', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'original', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'medium', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'order', 'type' => 'int', 'default' => ':NULL'),
    );

}

?>