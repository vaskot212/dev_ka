<?php

require_once MODELS_PATH . 'App.model.php';

class BookNowPageModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_book_now_page';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'main_title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'sub_title', 'type' => 'varchar', 'default' => ':NULL'),        
        array('name' => 'meta_title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'meta_description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'noindex', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'nofollow', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'created', 'type' => 'varchar', 'default' => ':NULL')
    );
}

?>