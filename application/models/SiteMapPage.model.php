<?php

require_once MODELS_PATH . 'App.model.php';

class SiteMapPageModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_site_map_page';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'file_name', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),        
        array('name' => 'meta_title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'meta_description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'noindex', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'nofollow', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'created', 'type' => 'varchar', 'default' => ':NULL')
    );
}

?>