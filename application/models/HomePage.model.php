<?php

require_once MODELS_PATH . 'App.model.php';

class HomePageModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_home_page';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'title_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'title_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'title_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_5', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'title_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'title_5', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'title_6', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'text_6', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_title', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_5', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_6', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_7', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_8', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_9', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_10', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_11', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_12', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'included_offer_13', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'addon_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'addon_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'addon_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'addon_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_title', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_title_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_title_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_title_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_title_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_title_5', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_5', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_title_6', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_6', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_title_7', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_column_7', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'bottom_title', 'type' => 'text', 'default' => ':NULL'),
        
        array('name' => 'meta_title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'meta_description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'noindex', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'nofollow', 'type' => 'varchar', 'default' => ':NULL'),
        
        array('name' => 'created', 'type' => 'varchar', 'default' => ':NULL')
    );
}

?>