<?php

require_once MODELS_PATH . 'App.model.php';

class LocationHeroModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_locations_hero';
    var $schema = array(
        array('name' => 'id',          'type' => 'int',     'default' => ':NULL'),
        array('name' => 'location_id', 'type' => 'int',     'default' => ':NULL'),
        array('name' => 'hero_image',  'type' => 'varchar', 'default' => ':NULL'),
    );

}

?>
