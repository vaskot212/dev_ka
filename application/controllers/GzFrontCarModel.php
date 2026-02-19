<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzFrontCarModel extends App
{
    var $layout = 'front'; // αν το theme front έχει άλλο layout, άλλαξέ το

    function view()
{
    GzObject::loadFiles('Model', array('Car','Type','Location','CarGallery'));

    $CarModel = new CarModel();
    $TypeModel = new TypeModel();
    $LocationModel = new LocationModel();
    $CarGalleryModel = new CarGalleryModel();

    $slug = isset($_GET['slug']) ? $_GET['slug'] : null;

    if (empty($slug)) {
        $this->tpl['car'] = null;
        return;
    }

    // ΣΩΣΤΗ ΑΝΑΖΗΤΗΣΗ (getI18nAll)
    $opts = array();
    $opts['t1.slug_url']  = $slug;
    $opts['t1.html_page'] = 1;

    $arr = $CarModel->getI18nAll($opts);
    $car = !empty($arr) ? $arr[0] : null;

    if (empty($car)) {
        $this->tpl['car'] = null;
        return;
    }

    $this->tpl['car'] = $car;

    // TYPE
    if (!empty($car['type_id'])) {
        $this->tpl['car_type'] = $TypeModel->getI18n($car['type_id']);
    }

    // LOCATION
    if (!empty($car['default_location'])) {
        $this->tpl['car_location'] = $LocationModel->getI18n($car['default_location']);
    }

    // GALLERY
    $this->tpl['car_gallery'] = $CarGalleryModel->getAll(array('car_id' => $car['id']));
}

}

?>
