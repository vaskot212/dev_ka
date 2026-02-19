<?php

require_once MODELS_PATH . 'App.model.php';

class RegionModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_cars_region';

    var $schema = array(
        array('name' => 'id',              'type' => 'int',        'default' => ':NULL'),

        array('name' => 'meta_title',      'type' => 'varchar',    'default' => ':NULL'),

        // slug per language id
        array('name' => 'slug_url_3',      'type' => 'varchar',    'default' => ':NULL'),
        array('name' => 'slug_url_4',      'type' => 'varchar',    'default' => ':NULL'),
        array('name' => 'slug_url_5',      'type' => 'varchar',    'default' => ':NULL'),
        array('name' => 'slug_url_6',      'type' => 'varchar',    'default' => ':NULL'),
        array('name' => 'slug_url_7',      'type' => 'varchar',    'default' => ':NULL'),
        array('name' => 'slug_url_8',      'type' => 'varchar',    'default' => ':NULL'),
        array('name' => 'slug_url_9',      'type' => 'varchar',    'default' => ':NULL'),
        array('name' => 'slug_url_10',     'type' => 'varchar',    'default' => ':NULL'),

        array('name' => 'html_page',       'type' => 'tinyint',    'default' => 0),

        array('name' => 'created',         'type' => 'datetime',   'default' => ':NULL'),
        array('name' => 'modified',        'type' => 'datetime',   'default' => ':NULL'),

        array('name' => 'title',           'type' => 'varchar',    'default' => ':NULL'),
        array('name' => 'page_title',      'type' => 'varchar',    'default' => ':NULL'),
        array('name' => 'meta_description','type' => 'varchar',    'default' => ':NULL'),

        array('name' => 'content_region',  'type' => 'mediumtext', 'default' => ':NULL'),
    );
}

?>
