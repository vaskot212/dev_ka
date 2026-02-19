<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzPriceManager extends App {

    var $layout = 'admin';

    function beforeFilter() {
        GzObject::loadFiles('Model', 'Option');
        $OptionModel = new OptionModel();
        
        $this->option_arr = $OptionModel->getAllPairValues();
        $this->tpl['option_arr'] = $OptionModel->getAllPairs();
        $this->tpl['option_arr_values'] = $this->option_arr;
        
        date_default_timezone_set($this->tpl['option_arr_values']['timezone']);
        
        $this->tpl['js_format'] = Util::getJsDateFormta($this->tpl['option_arr_values']['date_format']);
        $this->tpl['iso_format'] = Util::getISODateFormta($this->tpl['option_arr_values']['date_format']);

        if (!$this->isLoged() && @$_REQUEST['action'] != 'login' && @$_REQUEST['action'] != 'forgot' && @$_REQUEST['action'] != 'sendResetInstructions' && @$_REQUEST['action'] != 'reset') {

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=login&err=1");
        }

        $this->css[] = array('file' => 'application/web/admin/css/vendor/dataTables.bootstrap4.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/responsive.bootstrap4.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/buttons.bootstrap4.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/select.bootstrap4.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/bootstrap-multiselect.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/icons.min.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/app.min.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/animate.min.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/clockpicker.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/admin.css', 'path' => '');

        $this->js[] = array('file' => 'application/web/admin/js/vendor.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/app.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/moment.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/moment-timezone.js', 'path' => '');

        $this->js[] = array('file' => 'application/web/admin/js/vendor/bootstrap-multiselect.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/jquery.validate.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/jquery.form.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/jquery.dataTables.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/dataTables.buttons.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/buttons.bootstrap4.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/buttons.html5.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/buttons.flash.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/buttons.print.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/apexcharts.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/clockpicker.js', 'path' => '');

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzPriceManager.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('Location', 'Type', 'CarPrice', 'Car'));
        $TypesModel = new TypeModel();
        $CarPriceModel = new CarPriceModel();
        $CarModel = new CarModel();
        $LocationModel = new LocationModel();
        
        $opts = array();
        $this->tpl['location'] = $LocationModel->getI18nAll($opts);
        
        $opts = array();
        $this->tpl['type'] = $TypesModel->getI18nAll($opts);

        $opts = array();
        $arr['car_price'] = $CarPriceModel->getI18nAll($opts);
        
        foreach ($arr['car_price'] as $key => $value) {
            
            $this->tpl['car_price'][$key] = $value;
            
            $opts = array();
            $opts['id'] = $value['location_id'];
            $this->tpl['car_price'][$key]['location'] = $LocationModel->getI18n($opts);
            
            /*$opts = array();
            $opts['id'] = $value['car_id'];
            $this->tpl['car_price'][$key]['car'] = $CarModel->getI18n($opts);*/

            $opts = array();
            $opts['id'] = $value['car_id'];
            $this->tpl['car_price'][$key]['type'] = $TypesModel->getI18n($opts);
        }
    }

    function add_price_plan() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('ExtraCost', 'CarPrice', 'Field'));
        $CarPriceModel = new CarPriceModel();
        $FieldModel = new FieldModel();
        $ExtraCostModel = new ExtraCostModel();

        $data = array();
        $data['title'] = $_POST['title'][$this->tpl['default_language']['id']];
        $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
        
        $date_range = trim($_POST['date_range']);
        $date_range = explode('-', $date_range);

        $data['from_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[0]));
        $data['to_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[1]));
        
        $id = $CarPriceModel->save(array_merge($_POST, $data));

        if (!empty($id)) {
            $data = array();
            $data['title'] = $_POST['title'];
            $data['description'] = $_POST['description'];
            $FieldModel->saveI18n($id, $data, $CarPriceModel->getTable());
        }
        
        foreach ($_POST['time_from'] as $key => $value) {
            $data = array();
          
            $time_from_arr = explode(":", $value);
            $time_to_arr = explode(":", $_POST['time_to'][$key]);
            
            $time_from = $time_from_arr[0]*60*60 + $time_from_arr[1]*60;
            $time_to = $time_to_arr[0]*60*60 + $time_to_arr[1]*60;
            
            $data['prices_id'] = $id;
            $data['time_from'] = $time_from;
            $data['time_to'] = $time_to;
            $data['extra_pickup'] = $_POST['extra_pickup'][$key];
            $data['extra_dropoff'] = $_POST['extra_dropoff'][$key];
            
            $ExtraCostModel->save($data);
        }

        $this->index();
    }

    function delete() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('ExtraCost', 'CarPrice','Field'));
        $CarPriceModel = new CarPriceModel();
        $FieldModel = new FieldModel();
        $ExtraCostModel = new ExtraCostModel();

        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $CarPriceModel->deleteFrom($CarPriceModel->getTable())
                    ->where('id', $id)->execute();
            $ExtraCostModel->deleteFrom($ExtraCostModel->getTable())
                    ->where('prices_id', $id)->execute();
            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $CarPriceModel->getTable())->execute();
        }
        $this->index();
    }

    function get_frm_edit_price_plan() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('ExtraCost', 'Location', 'Type', 'CarPrice', 'Car'));
        $TypesModel = new TypeModel();
        $CarPriceModel = new CarPriceModel();
        $CarModel = new CarModel();
        $LocationModel = new LocationModel();
        $ExtraCostModel = new ExtraCostModel();
        
        $opts = array();
        $this->tpl['location'] = $LocationModel->getI18nAll($opts);
        
        $opts = array();
        $this->tpl['type'] = $TypesModel->getI18nAll($opts);

        $opts = array();
        $opts['id'] = $_POST['id'];
        $this->tpl['car_price'] = $CarPriceModel->getI18n($opts);

        $opts = array();
        $opts['id'] = $this->tpl['car_price']['car_id'];
        $this->tpl['car_price']['car'] = $CarModel->getI18n($opts);

        $opts = array();
        $opts['id'] = $this->tpl['car_price']['car']['type_id'];
        $this->tpl['car_price']['type'] = $TypesModel->getI18n($opts);

        $opts = array();
        $opts['type_id'] = $this->tpl['car_price']['type']['id'];
        $this->tpl['car'] = $CarModel->getI18nAll($opts);
        
        
        $opts = array();
        $opts['prices_id'] = $_POST['id'];
        $this->tpl['extra'] = $ExtraCostModel->getAll($opts);
    }

    function edit() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('ExtraCost', 'CarPrice', 'Field'));
        $FieldModel = new FieldModel();
        $CarPriceModel = new CarPriceModel();
        $ExtraCostModel = new ExtraCostModel();

        $id = $_POST['id'];
        $data = array();
        
        $date_range = trim($_POST['date_range']);
        $date_range = explode('-', $date_range);

        $data['from_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[0]));
        $data['to_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[1]));
        
        $data['title'] = $_POST['title'][$this->tpl['default_language']['id']];
        $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
        
        $CarPriceModel->update(array_merge($data, $_POST));

        $FieldModel->deleteFrom($CarPriceModel->getTable())
                ->where('table_name', $CarPriceModel->getTable())
                ->where('in_id', $_POST['id'])->execute();
        
         $ExtraCostModel->deleteFrom($ExtraCostModel->getTable())
                    ->where('prices_id', $id)->execute();

        foreach ($_POST['time_from'] as $key => $value) {
            $data = array();
          
            $time_from_arr = explode(":", $value);
            $time_to_arr = explode(":", $_POST['time_to'][$key]);
            
            $time_from = $time_from_arr[0]*60*60 + $time_from_arr[1]*60;
            $time_to = $time_to_arr[0]*60*60 + $time_to_arr[1]*60;
            
            $data['prices_id'] = $id;
            $data['time_from'] = $time_from;
            $data['time_to'] = $time_to;
            $data['extra_pickup'] = $_POST['extra_pickup'][$key];
            $data['extra_dropoff'] = $_POST['extra_dropoff'][$key];
            
            $ExtraCostModel->save($data);
        }
         
        $data = array();
        $data['title'] = $_POST['title'];
        $data['description'] = $_POST['description'];
        $FieldModel->saveI18n($id, $data, $CarPriceModel->getTable());

        $CarPriceModel->update(array_merge($data, $_POST));
        $this->index();
    }

    function getCar() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('Type', 'Car', 'Field', 'Location', 'CarGallery'));
        $LocationModel = new LocationModel();
        $TypeModel = new TypeModel();
        $CarModel = new CarModel();
        $FieldModel = new FieldModel();
        $CarGalleryModel = new CarGalleryModel();

        $opts = array();
        $opts['type_id'] = $_POST['type_id'];
        $this->tpl['car'] = $CarModel->getI18nAll($opts);

        //  print_r($this->tpl['car']);
    }

}

?>
