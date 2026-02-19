<?php

require_once MODELS_PATH . 'App.model.php';

class AboutUsPageModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_about_us_page';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'main_title', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'sub_title', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'title_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'title_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'title_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'title_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'image', 'type' => 'varchar', 'default' => ':NULL'),        
        array('name' => 'meta_title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'meta_description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'noindex', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'nofollow', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'created', 'type' => 'varchar', 'default' => ':NULL')
    );
}

?>