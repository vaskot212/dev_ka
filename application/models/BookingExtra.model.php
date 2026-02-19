<?php

require_once MODELS_PATH . 'App.model.php';

class BookingExtraModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_booking_extras';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'extra_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'booking_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'price', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'count', 'type' => 'int', 'default' => ':NULL'),
    );

    function getExtraBookingWithExtra($opts = array()) {
        GzObject::loadFiles('Model', array('Extra'));
        $ExtraModel = new ExtraModel();

        $arr = $this->getAll($opts);

        $extras = array();

        foreach ($arr as $key => $value) {
            $extras[$key] = $value;
            $extras[$key]['extra'] = $ExtraModel->getI18n($value['extra_id']);
        }

        return $extras;
    }

}
