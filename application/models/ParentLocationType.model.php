<?php

require_once MODELS_PATH . 'App.model.php';

class ParentLocationTypeModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_type_parent_locations';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'type_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'parent_id', 'type' => 'int', 'default' => ':NULL')
    );

}

?>