<?php
require_once CONTROLLERS_PATH . 'App.php';

class GzRoutes extends App {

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

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzRoutes.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('OneWay'));
        $OneWayModel = new OneWayModel();
        
        $opts = array();
        $this->tpl['routes'] = $OneWayModel->getAll($opts);
    }

    function create() {
        GzObject::loadFiles('Model', array('Location', 'OneWay'));
        $OneWayModel = new OneWayModel();
        $LocationModel = new LocationModel();
        
        $opts = array();
        $this->tpl['location'] = $LocationModel->getI18nAll($opts);
        
        if (!empty($_POST['create'])) {
            
            $id = $OneWayModel->save($_POST);

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzRoutes&action=index");
        }
    }

    function delete() {
        $this->isAjax = true;
        
        GzObject::loadFiles('Model', array('OneWay'));
        $OneWayModel = new OneWayModel();

        if (!empty($_POST['id'])) {
            
            $id = $_POST['id'];
            
            $OneWayModel->deleteFrom($OneWayModel->getTable())
                    ->where('id', $id)->execute();
        }
        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = true;
        
        GzObject::loadFiles('Model', array('OneWay'));
        $OneWayModel = new OneWayModel();
        
        if (!empty($_POST['mark'])) {

            $OneWayModel->deleteFrom($OneWayModel->getTable())
                    ->where('id', $_POST['mark'])->execute();
        }
        $this->index();
    }

    function edit() {
        GzObject::loadFiles('Model', array('Location', 'OneWay'));
        $OneWayModel = new OneWayModel();
        $LocationModel = new LocationModel();
        
        $opts = array();
        $this->tpl['location'] = $LocationModel->getI18nAll($opts);
        
        if (!empty($_POST['edit'])) {
            $OneWayModel->update($_POST);

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzRoutes&action=index");
        }
        
        $opts = array();
        $opts['id'] = $_GET['id'];
        $this->tpl['routes'] = $OneWayModel->getI18n($opts);
    }

}
?>