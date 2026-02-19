<?php

require_once MODELS_PATH . 'App.model.php';

class BackupModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_backup';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'file_name', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'created', 'type' => 'varchar', 'default' => ':NULL')
    );
}

?>