<?php

require_once MODELS_PATH . 'App.model.php';

class ReviewsModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_reviews';
    
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'review_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'review_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'review_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'review_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'created', 'type' => 'varchar', 'default' => ':NULL')
    );
}

?>