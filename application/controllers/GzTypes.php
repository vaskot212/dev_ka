<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzTypes extends App {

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

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzTypes.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('Type'));
        $TypeModel = new TypeModel();
        $opts = array();
        $this->tpl['type'] = $TypeModel->getI18nAll($opts);
    }

    function create() {
        GzObject::loadFiles('Model', array('Field', 'Type'));
        $TypeModel = new TypeModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['create_type'])) {

            $data = array();
            $data['type'] = $_POST['type'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
            $id = $TypeModel->save(array_merge($_POST, $data));

            if (!empty($id)) {
                $data = array();
                $data['type'] = $_POST['type'];
                $data['description'] = $_POST['description'];
                $FieldModel->saveI18n($id, $data, $TypeModel->getTable());
                $_SESSION['status'] = '16_t';
            } else {
                $_SESSION['err'] = '17_t';
            }

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzTypes&action=index");
        }
    }

    function delete() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('Type', 'Field'));
        $TypeModel = new TypeModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $TypeModel->deleteFrom($TypeModel->getTable())
                    ->where('id', $id)->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $TypeModel->getTable())->execute();
        }
        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('Type', 'Field'));
        $TypeModel = new TypeModel();
        $FieldModel = new FieldModel();
        if (!empty($_POST['mark'])) {

            $TypeModel->deleteFrom($TypeModel->getTable())
                    ->where('id', $_POST['mark'])->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $_POST['mark'])->where('table_name', $TypeModel->getTable())->execute();
        }
        $this->index();
    }

    function edit() {
        GzObject::loadFiles('Model', array('Type', 'Field'));
        $TypeModel = new TypeModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_type'])) {
            $data = array();

            $data['type'] = $_POST['type'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
            $TypeModel->update(array_merge($data, $_POST));

            $id = $_POST['id'];
            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $TypeModel->getTable())
                    ->where('in_id', $_POST['id'])->execute();

            $data = array();
            $data['type'] = $_POST['type'];
            $data['description'] = $_POST['description'];
            $FieldModel->saveI18n($id, $data, $TypeModel->getTable());

           $_SESSION['status'] = '18_t';

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzTypes&action=index");
        }
        
        $this->tpl['type'] = $TypeModel->getI18n($_GET['id']);
    }

}
?>

