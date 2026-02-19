<?php

require_once MODELS_PATH . 'App.model.php';

class LocationModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_locations';
    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'region_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'minimum_days', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'show_to_menu', 'type' => 'tinyint', 'default' => ':NULL'),
        array('name' => 'slug_url_3', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'slug_url_4', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'slug_url_5', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'slug_url_6', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'slug_url_7', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'slug_url_8', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'slug_url_9', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'slug_url_10', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'heading', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'location', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'heading_1', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'content_1', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'heading_2', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'content_2', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'heading_3', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'content_3', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'heading_4', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'content_4', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'heading_5', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'content_5', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'heading_6', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'content_6', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'heading_7', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'content_7', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'heading_8', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'content_8', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'heading_9', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'content_9', 'type' => 'text', 'default' => ':NULL'),
		array('name' => 'faq_jsonld', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'email', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'phone', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'country', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'state', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'city', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'address', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'zip', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'lat', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'lng', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'code_area', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'location_type', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'pickup_charge', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'free_pickup_charge_days', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'early_pickup_charge', 'type' => 'float', 'default' => ':NULL'),
        array('name' => 'early_pickup_time_from', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'early_pickup_time_to', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'update', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'sort_by', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'meta_title', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'meta_description', 'type' => 'text', 'default' => ':NULL'),
        array('name' => 'noindex', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'nofollow', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'date', 'type' => 'varchar', 'default' => ':NULL'),
    );



public function searchPickupLocations($q, $currentLangId)
{
    $pdo = $this->getPdo();

    $sql = "
    SELECT
        l.id,
        out_i18n.value AS name,
        l.region_id,
        l.location_type,
        reg_i18n.value AS region_name
    FROM sm_gz_rental_car_locations l

    -- 1) MATCH phase: search in ANY language
    JOIN sm_gz_rental_car_i18n_field search_i18n
      ON search_i18n.in_id = l.id
     AND search_i18n.table_name = 'sm_gz_rental_car_locations'
     AND search_i18n.field_name = 'location'

    -- 2) OUTPUT phase: return name ONLY in current language
    JOIN sm_gz_rental_car_i18n_field out_i18n
      ON out_i18n.in_id = l.id
     AND out_i18n.table_name = 'sm_gz_rental_car_locations'
     AND out_i18n.field_name = 'location'
     AND out_i18n.language_id = :current_lang

    -- 3) REGION name in current language
    LEFT JOIN sm_gz_rental_car_i18n_field reg_i18n
      ON reg_i18n.in_id = l.region_id
     AND reg_i18n.table_name = 'sm_gz_rental_car_cars_region'
     AND reg_i18n.field_name = 'title'
     AND reg_i18n.language_id = :current_lang

    WHERE search_i18n.value LIKE :q

    GROUP BY l.id

    ORDER BY
      CASE l.location_type
        WHEN 'airport' THEN 1
        WHEN 'port'    THEN 2
        WHEN 'hotel'   THEN 3
        ELSE 9
      END,
      out_i18n.value ASC

    LIMIT 30
";


    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':q'            => '%' . $q . '%',
        ':current_lang' => (int)$currentLangId
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getDropoffLocationsByIds(array $ids, $currentLangId)
{
    $ids = array_values(array_filter(array_map('intval', $ids)));
    if (empty($ids)) return array();

    $pdo = $this->getPdo();

    $in = implode(',', $ids);

    $sql = "
        SELECT
            l.id,
            out_i18n.value AS name,
            l.region_id,
            l.location_type,
            l.sort_by,
            reg_i18n.value AS region_name
        FROM sm_gz_rental_car_locations l

        JOIN sm_gz_rental_car_i18n_field out_i18n
          ON out_i18n.in_id = l.id
         AND out_i18n.table_name = 'sm_gz_rental_car_locations'
         AND out_i18n.field_name = 'location'
         AND out_i18n.language_id = :current_lang

        LEFT JOIN sm_gz_rental_car_i18n_field reg_i18n
          ON reg_i18n.in_id = l.region_id
         AND reg_i18n.table_name = 'sm_gz_rental_car_cars_region'
         AND reg_i18n.field_name = 'title'
         AND reg_i18n.language_id = :current_lang

        WHERE l.id IN ($in)
        ORDER BY l.sort_by ASC, out_i18n.value ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':current_lang' => (int)$currentLangId
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}

?>