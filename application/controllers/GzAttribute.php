<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzAttribute extends App {

    var $layout = 'admin';

    function beforeFilter() {
        
        GzObject::loadFiles('Model', 'Option');
        $OptionModel = new OptionModel();
        
        $this->option_arr = $OptionModel->getAllPairValues();
        $this->tpl['option_arr'] = $OptionModel->getAllPairs();
        $this->tpl['option_arr_values'] = $this->option_arr;

        date_default_timezone_set($this->tpl['option_arr_values']['timezone']);

        $this->tpl['js_format'] = Util::getJsDateFormta($this->tpl['option_arr_values']['date_format']);

        if (!$this->isLoged() && @$_REQUEST['action'] != 'login') {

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
        $this->css[] = array('file' => 'application/web/admin/css/vendor/chosen.css', 'path' => '');
        $this->css[] = array('file' => 'application/web/admin/css/vendor/bootstrap-colorpicker.min.css', 'path' => '');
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
        $this->js[] = array('file' => 'application/web/admin/js/vendor/apexcharts.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/clockpicker.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/bootstrap-colorpicker.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/pages/GzAttribute.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('Attribute'));
        $AttributeModel = new AttributeModel();
        
        $opts = array();
        $this->tpl['attributes'] = $AttributeModel->getI18nAll($opts);
    }

    function create() {
        GzObject::loadFiles('Model', array('Field', 'Attribute'));
        $AttributeModel = new AttributeModel();
        $FieldModel = new FieldModel();
        
        if (!empty($_POST['create'])) {
            
            $data = array();
            $data['title'] = $_POST['title'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
            $id = $AttributeModel->save(array_merge($_POST, $data));

            if (!empty($id)) {
                
                $data = array();
                $data['title'] = $_POST['title'];
                $data['description'] = $_POST['description'];
                $FieldModel->saveI18n($id, $data, $AttributeModel->getTable());
            } else {
                $_SESSION['err'] = '17_o_l';
            }

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAttribute&action=index");
        }
    }

    function delete() {
        $this->isAjax = TRUE;
        
        GzObject::loadFiles('Model', array('Attribute', 'Field'));
        $AttributeModel = new AttributeModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['id'])) {
            
            $id = $_POST['id'];
            
            $AttributeModel->deleteFrom($AttributeModel->getTable())
                    ->where('id', $id)->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $AttributeModel->getTable())->execute();
        }
        
        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = TRUE;
        
        GzObject::loadFiles('Model', array('Attribute', 'Field'));
        $AttributeModel = new AttributeModel();
        $FieldModel = new FieldModel();
        
        if (!empty($_POST['mark'])) {

            $AttributeModel->deleteFrom($AttributeModel->getTable())
                    ->where('id', $_POST['mark'])->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $_POST['mark'])->where('table_name', $AttributeModel->getTable())->execute();
        }
        
        $this->index();
    }

    function edit() {
        GzObject::loadFiles('Model', array('Attribute', 'Field'));
        $AttributeModel = new AttributeModel();
        $FieldModel = new FieldModel();
        
        if (!empty($_POST['edit'])) {
            
            $data = array();
            $data['title'] = $_POST['title'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
            $AttributeModel->update(array_merge($data, $_POST));

            $id = $_POST['id'];
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $AttributeModel->getTable())
                    ->where('in_id', $_POST['id'])->execute();

            $data = array();
            $data['title'] = $_POST['title'];
            $data['description'] = $_POST['description'];
            $FieldModel->saveI18n($id, $data, $AttributeModel->getTable());

            $_SESSION['status'] = '18_l';

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAttribute&action=index");
        }
        
        $this->tpl['attribute'] = $AttributeModel->getI18n($_GET['id']);
    }

}

?>