<?php

require_once MODELS_PATH . 'App.model.php';

class CarModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_cars';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'fileter_type_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'type_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'year', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'make', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'model', 'type' => 'varchar', 'default' => ''),
		array('name' => 'slug_url', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'registration_number', 'type' => 'varchar', 'default' => ''),
        array('name' => 'mileage', 'type' => 'varchar', 'default' => '0'),
        array('name' => 'fuel', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'description', 'type' => 'text', 'default' => '0'),
		array('name' => 'html_page', 'type' => 'int', 'default' => '0'),
        array('name' => 'default_location', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'passengers', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'bags_large', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'bags', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'doors', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'transmission', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'air_conditioning', 'type' => 'enum', 'default' => ':NULL'),
        array('name' => 'update', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'date_hide_car', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'date_hide_car_to', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'sort_by', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'attributes', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'meta_title', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'meta_description', 'type' => 'text', 'default' => ':NULL'),
		array('name' => 'modelpage_desc', 'type' => 'text', 'default' => ':NULL'),
		array('name' => 'engine_cc', 'type' => 'varchar', 'default' => ':NULL')
    );

}

?>