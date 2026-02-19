<?php

require_once MODELS_PATH . 'App.model.php';

class OneWayModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_one_way';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'pickup_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'dropoff_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'extra_cost', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),
    );

    function getAll($options = null, $column = null, $limit = null) {
        GzObject::loadFiles('Model', array('Location'));
        $LocationModel = new LocationModel();
        
        $query = $this->from($this->getTable() . ' as t1')->where($options);

        if (!empty($column)) {
            if (strpos($column, ' ')) {
                $query->orderBy($column);
            } else {
                $query->orderBy("" . $column ."");
            }
        } else {
            $query->orderBy("`" . $this->primaryKey . "` desc");
        }
        
        if (!empty($limit)) {
            $query->limit($limit);
        }
        
        $arr = $query->fetchAll();
        
        $res = array();
        
        if(!empty($arr)){
        
            foreach($arr as $k => $v){
                $res[$k] = $v;
                $res[$k]['pickup'] = $LocationModel->getI18n($v['pickup_id']);
                $res[$k]['dropoff'] = $LocationModel->getI18n($v['dropoff_id']);
            }
        }
        
        return $res;
    }
	
	public function getDropoffIdsByPickup($pickupId)
	{
    $pickupId = (int)$pickupId;

    $sql = "
        SELECT DISTINCT dropoff_id
        FROM {$this->getTable()}
        WHERE pickup_id = :pickup_id
          AND dropoff_id IS NOT NULL
    ";

    $stmt = $this->getPdo()->prepare($sql);
    $stmt->execute([
        ':pickup_id' => $pickupId
    ]);

    return $stmt->fetchAll(PDO::FETCH_COLUMN);
	}

	
}

?>