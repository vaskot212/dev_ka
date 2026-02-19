<?php

require_once MODELS_PATH . 'App.model.php';

class LanguagesModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_i18n_languages';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'language', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'short_lang', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'flag', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'order', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'car_search_url', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'car_listing_url', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'car_booking_url', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'car_checkout_url', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'isdefault', 'type' => 'tinyint', 'default' => ':NULL')
    );

    public function getAll($options = null, $column = null, $limit = null) {

        $query = $this->from($this->getTable() . ' as t1')->where($options);

        if (!empty($column)) {
            if (strpos($column, ' ')) {

                $query->orderBy($column);
            } else {
                $query->orderBy("`" . $column . "`");
            }
        }
        if (!empty($limit)) {
            $query->limit($limit);
        }
        /*
          $query->debug=true;
          echo $query->getQuery();
          print_r($query->getParameters());
          echo '<br />';
         */

        return $query->fetchAll();
    }

}

?>