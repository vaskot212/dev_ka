<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzRegion extends App {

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

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzRegion.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('Region'));
        $RegionModel = new RegionModel();

        $opts = array();
        $this->tpl['location'] = $RegionModel->getI18nAll($opts);
    }

    function create() {
    GzObject::loadFiles('Model', array('Field', 'Region'));
    $RegionModel = new RegionModel();
    $FieldModel  = new FieldModel();

    if (!empty($_POST['create'])) {

        $data = array();

        // ONLY table columns (stay structural)
        $data['html_page'] = isset($_POST['html_page']) ? (int)$_POST['html_page'] : 0;

        // slug columns (prefer slug_url[langId], fallback to slug_url_3 etc)
        if (!empty($_POST['slug_url']) && is_array($_POST['slug_url'])) {
            foreach ($_POST['slug_url'] as $langId => $slug) {
                $langId = (int)$langId;
                if ($langId > 0) {
                    $data['slug_url_' . $langId] = $slug;
                }
            }
        } else {
            foreach ($_POST as $k => $v) {
                if (preg_match('/^slug_url_(\d+)$/', $k)) {
                    $data[$k] = $v;
                }
            }
        }

        // SAVE only allowed columns (DO NOT merge raw $_POST)
        $id = $RegionModel->save($data);

        if (!empty($id)) {

            // i18n fields (per language arrays)
            $i18n = array();
            $i18n['title']            = $_POST['title'] ?? array();
            $i18n['page_title']       = $_POST['page_title'] ?? array();
            $i18n['meta_title']       = $_POST['meta_title'] ?? array();
            $i18n['meta_description'] = $_POST['meta_description'] ?? array();
            $i18n['content_region']   = $_POST['content_region'] ?? array();

            $FieldModel->saveI18n($id, $i18n, $RegionModel->getTable());

        } else {
            $_SESSION['err'] = '17_o_l';
        }

        Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzRegion&action=index");
    }
}



    function delete() {
        $this->isAjax = TRUE;

        GzObject::loadFiles('Model', array('Region', 'Field'));
        $RegionModel = new RegionModel();
        $FieldModel  = new FieldModel();

        if (!empty($_POST['id'])) {

            $id = $_POST['id'];

            $RegionModel->deleteFrom($RegionModel->getTable())
                ->where('id', $id)->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('in_id', $id)
                ->where('table_name', $RegionModel->getTable())
                ->execute();
        }

        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = TRUE;

        GzObject::loadFiles('Model', array('Region', 'Field'));
        $RegionModel = new RegionModel();
        $FieldModel  = new FieldModel();

        if (!empty($_POST['mark'])) {

            $RegionModel->deleteFrom($RegionModel->getTable())
                ->where('id', $_POST['mark'])->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('in_id', $_POST['mark'])
                ->where('table_name', $RegionModel->getTable())
                ->execute();
        }

        $this->index();
    }

    function edit() {
    GzObject::loadFiles('Model', array('Region', 'Field'));
    $RegionModel = new RegionModel();
    $FieldModel  = new FieldModel();

    if (!empty($_POST['edit'])) {

        $id = (int)($_POST['id'] ?? 0);

        $data = array();
        $data['id']        = $id;
        $data['html_page'] = isset($_POST['html_page']) ? (int)$_POST['html_page'] : 0;

        // slug columns
        if (!empty($_POST['slug_url']) && is_array($_POST['slug_url'])) {
            foreach ($_POST['slug_url'] as $langId => $slug) {
                $langId = (int)$langId;
                if ($langId > 0) {
                    $data['slug_url_' . $langId] = $slug;
                }
            }
        } else {
            foreach ($_POST as $k => $v) {
                if (preg_match('/^slug_url_(\d+)$/', $k)) {
                    $data[$k] = $v;
                }
            }
        }

        // UPDATE only allowed columns
        $RegionModel->update($data);

        // refresh i18n for this region
        $FieldModel->deleteFrom($FieldModel->getTable())
            ->where('table_name', $RegionModel->getTable())
            ->where('in_id', $id)
            ->execute();

        $i18n = array();
        $i18n['title']            = $_POST['title'] ?? array();
        $i18n['page_title']       = $_POST['page_title'] ?? array();
        $i18n['meta_title']       = $_POST['meta_title'] ?? array();
        $i18n['meta_description'] = $_POST['meta_description'] ?? array();
        $i18n['content_region']   = $_POST['content_region'] ?? array();

        $FieldModel->saveI18n($id, $i18n, $RegionModel->getTable());

        $_SESSION['status'] = '18_l';
        Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzRegion&action=index");
    }

    $this->tpl['location'] = $RegionModel->getI18n($_GET['id']);
	}


}

?>
