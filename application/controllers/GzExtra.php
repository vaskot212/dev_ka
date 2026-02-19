<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzExtra extends App {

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
        $this->css[] = array('file' => 'application/web/admin/css/vendor/chosen.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/animate.min.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/admin.css', 'path' => '');

        $this->js[] = array('file' => 'application/web/admin/js/vendor.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/app.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/moment.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/moment-timezone.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/chosen.jquery.min.js', 'path' => '');

        $this->js[] = array('file' => 'application/web/admin/js/vendor/bootstrap-multiselect.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/jquery.validate.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/jquery.form.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/jquery.dataTables.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/dataTables.buttons.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/buttons.bootstrap4.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/buttons.html5.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/buttons.flash.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/buttons.print.min.js', 'path' => '');

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzExtra.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('Type', 'CarPrice', 'CarExtra', 'Car', 'Extra'));
        $TypesModel = new TypeModel();
        $CarPriceModel = new CarPriceModel();
        $CarExtraModel = new CarExtraModel();
        $ExtraModel = new ExtraModel();
        $CarModel = new CarModel();

        $opts = array();
        $this->tpl['car'] = $CarModel->getI18nAll($opts);

        $opts = array();
        $this->tpl['extra'] = $ExtraModel->getI18nAll($opts);
    }

    function add_extra() {
        $this->isAjax = TRUE;
        
        GzObject::loadFiles('Model', array('ExtraPrice', 'CarExtra', 'Extra', 'Field'));
        $CarExtraModel = new CarExtraModel();
        $ExtraModel = new ExtraModel();
        $FieldModel = new FieldModel();
        $ExtraPriceModel = new ExtraPriceModel();

        $data = array();
        
        $data['extra'] = $_POST['extra'][$this->tpl['default_language']['id']];
        $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
        $data['extra_price'] = $_POST['extra_price_edit'];
        $data['extra_calculate'] = $_POST['extra_calculate_edit'];
        
        if (!empty($_FILES['img'])) {

            require_once APP_PATH . 'helpers/uploader/src/class.upload.php';

            $handle = new \Verot\Upload\Upload($_FILES['img']);

            $img_name = time();

            if ($handle->uploaded) {

                $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'extra/thumb';

                $handle->file_new_name_body = $img_name;
                $handle->image_resize = true;
                $handle->image_x = 300;
                $handle->image_ratio_y = true;
                $handle->process($thumb_dest);

                if ($handle->processed) {
                    // $handle->clean();
                }
                $data['image'] = $handle->file_dst_name;
            }
        }
        
        $id = $ExtraModel->save(array_merge($_POST, $data));

        if (!empty($id)) {
            $data = array();
            $data['extra'] = $_POST['extra'];
            $data['description'] = $_POST['description'];
            $FieldModel->saveI18n($id, $data, $ExtraModel->getTable());

            foreach ($_POST['car_id'] as $value) {
                $data = array();
                $data['extra_id'] = $id;
                $data['car_id'] = $value;
                $CarExtraModel->save($data);
            }
            
            foreach ($_POST['date_range'] as $key => $value) {
                $data = array();
        
                $date_range = trim($_POST['date_range'][$key]);
                $date_range = explode('-', $date_range);

                $data['date_from'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[0]));
                $data['date_to'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[1]));
                $data['extra_id'] = $id;
                $data['extra_price'] = $_POST['extra_price'][$key];
                $data['extra_calculate'] = $_POST['extra_calculate'][$key];

                $ExtraPriceModel->save($data);
            }

            $_SESSION['status'] = '16_e';
        } else {
            $_SESSION['err'] = '17_e';
        }

        $this->index();
    }

    function delete() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('ExtraPrice', 'CarExtra', 'Extra', 'Field'));
        $CarExtraModel = new CarExtraModel();
        $ExtraModel = new ExtraModel();
        $FieldModel = new FieldModel();
        $ExtraPriceModel = new ExtraPriceModel();

        if (!empty($_POST['id'])) {
          
            $id = $_POST['id'];
            
            $ExtraModel->deleteFrom($ExtraModel->getTable())
                    ->where('id', $id)->execute();
            
            $CarExtraModel->deleteFrom($CarExtraModel->getTable())
                    ->where('extra_id', $id)->execute();
            
            $ExtraPriceModel->deleteFrom($ExtraPriceModel->getTable())
                    ->where('extra_id', $id)->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $ExtraModel->getTable())->execute();
        }
        $this->index();
    }

    function edit() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('ExtraPrice', 'CarExtra', 'Extra', 'Field'));
        $CarExtraModel = new CarExtraModel();
        $ExtraModel = new ExtraModel();
        $FieldModel = new FieldModel();
        $ExtraPriceModel = new ExtraPriceModel();

        if (!empty($_POST['id'])) {
           
            $id = $_POST['id'];
            
            $CarExtraModel->deleteFrom($CarExtraModel->getTable())
                    ->where('extra_id', $id)->execute();
            
            $ExtraPriceModel->deleteFrom($ExtraPriceModel->getTable())
                    ->where('extra_id', $id)->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $ExtraModel->getTable())->execute();
            
            $data = array();
            
            $data['extra'] = $_POST['extra'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
            $data['extra_price'] = $_POST['extra_price_edit'];
            $data['extra_calculate'] = $_POST['extra_calculate_edit'];
            
            if (!empty($_FILES['img']['name'])) {

                require_once APP_PATH . 'helpers/uploader/src/class.upload.php';

                $handle = new \Verot\Upload\Upload($_FILES['img']);

                $img_name = time();

                if ($handle->uploaded) {

                    $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'extra/thumb';

                    $handle->file_new_name_body = $img_name;
                    $handle->image_resize = true;
                    $handle->image_x = 300;
                    $handle->image_ratio_y = true;
                    $handle->process($thumb_dest);

                    if ($handle->processed) {
                        // $handle->clean();
                    }
                    $data['image'] = $handle->file_dst_name;
                }
            }
            
            $ExtraModel->update(array_merge($_POST, $data));

            if (!empty($id)) {
                $data = array();
                $data['extra'] = $_POST['extra'];
                $data['description'] = $_POST['description'];
                $FieldModel->saveI18n($id, $data, $ExtraModel->getTable());

                foreach ($_POST['car_id'] as $value) {
                    $data = array();
                    $data['extra_id'] = $id;
                    $data['car_id'] = $value;
                    $CarExtraModel->save($data);
                }
                
                foreach ($_POST['date_range'] as $key => $value) {
                    $data = array();

                    $date_range = trim($_POST['date_range'][$key]);
                    $date_range = explode('-', $date_range);

                    $data['date_from'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[0]));
                    $data['date_to'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[1]));
                    $data['extra_id'] = $id;
                    $data['extra_price'] = $_POST['extra_price'][$key];
                    $data['extra_calculate'] = $_POST['extra_calculate'][$key];

                    $ExtraPriceModel->save($data);
                }
            
                $_SESSION['status'] = '16_e_update';
            } else {
                $_SESSION['err'] = '17_e_update';
            }
        }

        $this->index();
    }

    function CurrensySimbol() {
        $this->isAjax = TRUE;

        $current_simbol['simbol'] = Util::getCurrensySimbol($this->tpl['option_arr_values']['currency']);

        header("Content-Type: application/json", true);
        echo json_encode($current_simbol);
    }

    function get_frm_edit_extra() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('ExtraPrice', 'Type', 'CarPrice', 'CarExtra', 'Car', 'Extra'));
        $TypesModel = new TypeModel();
        $CarPriceModel = new CarPriceModel();
        $CarExtraModel = new CarExtraModel();
        $ExtraModel = new ExtraModel();
        $CarModel = new CarModel();
        $ExtraPriceModel = new ExtraPriceModel();

        $opts = array();
        $this->tpl['car'] = $CarModel->getI18nAll($opts);

        $opts = array();
        $opts['extra_id'] = $_POST['id'];
        $arr = $CarExtraModel->getAll($opts);

        foreach ($arr as $key => $value) {
            $this->tpl['car_id'][$value['car_id']] = $value;
        }

        $opts = array();
        $opts['extra_id'] = $_POST['id'];
        $this->tpl['extra_prices'] = $ExtraPriceModel->getAll($opts);
        
        $opts = array();
        $opts['id'] = $_POST['id'];
        $this->tpl['extra'] = $ExtraModel->getI18n($opts);
    }

}

?>