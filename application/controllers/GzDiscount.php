<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzDiscount extends App {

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
        $this->css[] = array('file' => 'application/web/admin/css/vendor/localappSetting.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/bootstrap-multiselect.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/icons.min.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/app.min.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/animate.min.css', 'path' => '');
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

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzDiscount.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('CarDiscount', 'Type', 'Location'));
        $DiscountModel = new CarDiscountModel();
        $TypesModel = new TypeModel();
        $LocationModel = new LocationModel();

        $opts = array();

        $this->tpl['discounts'] = $DiscountModel->getAll($opts, 'id desc');

        $opts = array();
        $this->tpl['type'] = $TypesModel->getI18nAll($opts);
        
        $opts = array();
        $this->tpl['location'] = $LocationModel->getI18nAll($opts);
    }

    function get_discount_table() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Discount'));
        $DiscountModel = new CarDiscountModel();

        $opts = array();

        $this->tpl['discounts'] = $DiscountModel->getAll($opts, 'id desc');
    }

    function add_discount() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('CarDiscount', 'DiscountType', 'DiscountLocation'));
        $DiscountModel = new CarDiscountModel();
        $DiscountTypeModel = new DiscountTypeModel();
        $DiscountLocationModel = new DiscountLocationModel();

        $date_range = trim($_POST['date_range']);

        $date_range = explode('-', $date_range);

        $data['from_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[0]));
        $data['to_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[1]));

        $id = $DiscountModel->save(array_merge($_POST, $data));
        
        if(!empty($id)){

            foreach ($_POST['type_id'] as $key => $value) {
                $data = array();
                $data['type_id'] = $value;
                $data['discount_id'] = $id;
                $DiscountTypeModel->save($data);
            }
            
            foreach ($_POST['location_id'] as $key => $value) {
                $data = array();
                $data['location_id'] = $value;
                $data['discount_id'] = $id;
                $DiscountLocationModel->save($data);
            }
        }
        $opts = array();

        $this->tpl['discounts'] = $DiscountModel->getAll($opts, 'id desc');
    }

    function get_frm_edit_discount() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('CarDiscount', 'Type', 'DiscountType', 'DiscountLocation', 'Location'));
        $DiscountModel = new CarDiscountModel();
        $TypeModel = new TypeModel();
        $DiscountTypeModel = new DiscountTypeModel();
        $DiscountLocationModel = new DiscountLocationModel();
        $LocationModel = new LocationModel();

        if (!empty($_REQUEST['id'])) {
            
            $this->tpl['discount'] = $DiscountModel->get($_REQUEST['id']);

            $opts = array();
            $opts['discount_id'] = $_REQUEST['id'];
            $dt = $DiscountTypeModel->getAll($opts);
            
            foreach($dt as $val){
               $this->tpl['type_id'][] = $val['type_id'];
            }
            
            $opts = array();
            $opts['discount_id'] = $_REQUEST['id'];
            $dl = $DiscountLocationModel->getAll($opts);
            
            foreach($dl as $val){
               $this->tpl['location_id'][] = $val['location_id'];
            }

            $opts = array();
            $this->tpl['location'] = $LocationModel->getI18nAll($opts);
            
            $opts = array();
            $this->tpl['type'] = $TypeModel->getI18nAll($opts);

            $id = $this->tpl['discount']['type_id'];
            $this->tpl['type_selected'] = $TypeModel->get($id);
        }
    }

    function edit() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('CarDiscount', 'Type', 'DiscountType', 'DiscountLocation'));
        $DiscountModel = new CarDiscountModel();
        $TypeModel = new TypeModel();
        $DiscountTypeModel = new DiscountTypeModel();
        $DiscountLocationModel = new DiscountLocationModel();

        $data = array();
        $date_range = trim($_POST['date_range']);

        $date_range = explode('-', $date_range);

        $data['from_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[0]));
        $data['to_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[1]));
        $DiscountModel->update(array_merge($data, $_POST));

        $DiscountTypeModel->deleteFrom($DiscountTypeModel->getTable())
                ->where('discount_id', $_POST['id'])->execute();
        
        $DiscountLocationModel->deleteFrom($DiscountLocationModel->getTable())
                ->where('discount_id', $_POST['id'])->execute();
        
        foreach($_POST['type_id'] as $val){
            $data = array();
            $data['type_id'] = $val;
            $data['discount_id'] = $_POST['id'];
            $DiscountTypeModel->save($data);
        }
        
        foreach($_POST['location_id'] as $val){
            $data = array();
            $data['location_id'] = $val;
            $data['discount_id'] = $_POST['id'];
            $DiscountLocationModel->save($data);
        }
        
        $opts = array();
        $this->tpl['discounts'] = $DiscountModel->getAll($opts, 'id desc');
    }

    function delete() {
        $this->isAjax = true;

        $id = $_REQUEST['id'];

        GzObject::loadFiles('Model', array('CarDiscount', 'DiscountType', 'DiscountLocation'));
        $DiscountModel = new CarDiscountModel();
        $DiscountLocationModel = new DiscountLocationModel();
        $DiscountTypeModel = new DiscountTypeModel();

        $DiscountModel->deleteFrom($DiscountModel->getTable())
                ->where('id', $id)->execute();
        
        $DiscountTypeModel->deleteFrom($DiscountTypeModel->getTable())
                ->where('discount_id', $id)->execute();
        
        $DiscountLocationModel->deleteFrom($DiscountLocationModel->getTable())
                ->where('discount_id', $id)->execute();

        $opts = array();

        $this->tpl['discounts'] = $DiscountModel->getAll($opts, 'id desc');
    }

    function CurrensySimbol() {
        $this->isAjax = TRUE;

        $current_simbol['simbol'] = Util::getCurrensySimbol($this->tpl['option_arr_values']['currency']);

        header("Content-Type: application/json", true);
        echo json_encode($current_simbol);
    }

}

?>