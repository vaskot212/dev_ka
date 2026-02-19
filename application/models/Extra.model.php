<?php

require_once MODELS_PATH . 'App.model.php';

class ExtraModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_extras';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'extra', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'extra_price', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'extra_calculate', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'extra_type', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'image', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'update', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),
    );

    function getExtrasByCar($car_id, $params) {

        GzObject::loadFiles('Model', array('CarExtra', 'ExtraPrice'));
        $ExtraPriceModel = new ExtraPriceModel();
        $CarExtraModel = new CarExtraModel();

        $opts = array();
        $opts['car_id'] = $car_id;
        $arr = $CarExtraModel->getAll($opts);

        $ids = array();

        foreach ($arr as $k => $v) {
            $ids[$v['extra_id']] = $v['extra_id'];
        }

        $opts = array();
        $opts["`id` IN ('" . implode("','", $ids) . "') AND 1 > :int"] = array(":int" => 0);
        
        $arr = $this->getI18nAll($opts);
        
        $res = array();
        
        foreach($arr as $key => $extra){
            $res[$key] = $extra;
            
            $opts = array();
            $opts['extra_id = :id'] = array(":id" => $extra['id']);
            $opts["(:from_date BETWEEN date_from AND date_to)"] = array(':from_date' => $params['start_date']);

            $extra_prce = $ExtraPriceModel->getAll($opts);

            if(!empty($extra_prce[0])){
                $res[$key]['extra_price'] = $extra_prce[0]['extra_price'];
                $res[$key]['extra_calculate'] = $extra_prce[0]['extra_calculate'];
            }
        }
        
        return $res;
    }

}

?>