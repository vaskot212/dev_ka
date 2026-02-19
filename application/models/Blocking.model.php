<?php

require_once MODELS_PATH . 'App.model.php';

class BlockingModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_bloking';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'car_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'from_date', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'to_date', 'type' => 'varchar', 'default' => ':NULL')
    );

    function getBlockings($opts) {
        GzObject::loadFiles('Model', array('Car', 'Field'));

        $CarModel = new CarModel();
        $FieldModel = new FieldModel();

        $query = $this->from($this->getTable() . ' as t1');
        $query->where($opts);
        
        $arr = $query->fetchAll();

        $result = array();
        foreach ($arr as $key => $row) {
            $result[$key] = $row;

            $opts['table_name'] = $CarModel->getTable();
            $opts['in_id'] = $row['car_id'];

            $query = $this->from($FieldModel->getTable())->where($opts);
            $i18n_arr = $query->fetchAll();

            foreach ($i18n_arr as $k => $value) {
                $result[$key]['i18n'][$value['language_id']][$value['field_name']] = $value['value'];
            }
        }

        return $result;
    }

}

?>