<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzPackage extends App {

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

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzPackage.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('Package', 'Car', 'PackageCar'));
        $PackageModel = new PackageModel();
        $CarModel = new CarModel();
        $PackageCarModel = new PackageCarModel();

        $opts = array();
        $this->tpl['packages'] = $PackageModel->getI18nAll($opts);

        foreach ($this->tpl['packages'] as $k => $v) {
            $opts = array();
            $opts['package_id'] = $v['id'];
            $arr = $PackageCarModel->getAll($opts);

            $car_id = array();

            foreach ($arr as $key => $value) {
                $car_id[$value['car_id']] = $value['car_id'];
            }

            $opts = array();
            $opts["id NOT IN ('" . implode("','", $car_id) . "') AND 1>:int"] = array(':int' => 0);
            $cars = $CarModel->getAll($opts);

            foreach ($cars as $car) {
                $this->tpl['packages'][$k]['cars'][] = $car['make'] . ' ' . $car['model'];
            }
        }
    }

    function create() {
        GzObject::loadFiles('Model', array('Field', 'Package', 'PackageCar', 'Car', 'Region', 'PackageRegion', 'Extra', 'PackageFreeExtra'));
        $PackageModel = new PackageModel();
        $RegionModel = new RegionModel();
        $CarModel = new CarModel();
        $ExtraModel = new ExtraModel();
        $PackageFreeExtraModel = new PackageFreeExtraModel();
        $PackageCarModel = new PackageCarModel();
        $PackageRegionModel = new PackageRegionModel();
        $FieldModel = new FieldModel();

        $opts = array();
        $this->tpl['car'] = $CarModel->getI18nAll($opts);

        $opts = array();
        $this->tpl['regions'] = $RegionModel->getI18nAll($opts);

        $opts = array();
        $this->tpl['extras'] = $ExtraModel->getI18nAll($opts);

        if (!empty($_POST['create'])) {

            $data = array();
            $data['title'] = $_POST['title'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];

            $date_range = trim($_POST['date_range']);

            $date_range = explode('-', $date_range);

            $data['from_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[0]));
            $data['to_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[1]));

            $id = $PackageModel->save(array_merge($_POST, $data));

            foreach ($_POST['car_id'] as $value) {
                $data = array();
                $data['package_id'] = $id;
                $data['car_id'] = $value;
                $PackageCarModel->save($data);
            }

            foreach ($_POST['region_id'] as $value) {
                $data = array();
                $data['package_id'] = $id;
                $data['region_id'] = $value;
                $PackageRegionModel->save($data);
            }
            
            foreach ($_POST['extra_value'] as $key => $value) {

                if ($value > 0) {
                    $data = array();
                    $data['package_id'] = $id;
                    $data['extra_id'] = $key;
                    $data['free_count'] = $value;
                    $data['related_extra_id'] = $_POST['related_extra_id'][$key];
                    $PackageFreeExtraModel->save($data);
                }
            }

            if (!empty($id)) {
                $data = array();
                $data['title'] = $_POST['title'];
                $data['description'] = $_POST['description'];
                $FieldModel->saveI18n($id, $data, $PackageModel->getTable());
            } else {
                $_SESSION['err'] = '17_o_l';
            }

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzPackage&action=index");
        }
    }

    function delete() {
        $this->isAjax = TRUE;

        GzObject::loadFiles('Model', array('Package', 'PackageCar', 'Field', 'PackageRegion', 'PackageFreeExtra'));
        $PackageCarModel = new PackageCarModel();
        $PackageModel = new PackageModel();
        $PackageRegionModel = new PackageRegionModel();
        $PackageFreeExtraModel = new PackageFreeExtraModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['id'])) {

            $id = $_POST['id'];

            $PackageModel->deleteFrom($PackageModel->getTable())
                    ->where('id', $id)->execute();

            $PackageFreeExtraModel->deleteFrom($PackageFreeExtraModel->getTable())
                    ->where('package_id', $id)->execute();

            $PackageCarModel->deleteFrom($PackageCarModel->getTable())
                    ->where('package_id', $id)->execute();

            $PackageRegionModel->deleteFrom($PackageRegionModel->getTable())
                    ->where('package_id', $_POST['mark'])->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $PackageModel->getTable())->execute();
        }

        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = TRUE;

        GzObject::loadFiles('Model', array('Package', 'PackageCar', 'Field', 'PackageRegion', 'PackageFreeExtra'));
        $PackageCarModel = new PackageCarModel();
        $PackageModel = new PackageModel();
        $PackageRegionModel = new PackageRegionModel();
        $PackageFreeExtraModel = new PackageFreeExtraModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['mark'])) {

            $PackageModel->deleteFrom($PackageModel->getTable())
                    ->where('id', $_POST['mark'])->execute();

            $PackageCarModel->deleteFrom($PackageCarModel->getTable())
                    ->where('package_id', $_POST['mark'])->execute();

            $PackageFreeExtraModel->deleteFrom($PackageFreeExtraModel->getTable())
                    ->where('package_id', $_POST['mark'])->execute();

            $PackageRegionModel->deleteFrom($PackageRegionModel->getTable())
                    ->where('package_id', $_POST['mark'])->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $_POST['mark'])->where('table_name', $PackageModel->getTable())->execute();
        }

        $this->index();
    }

    function edit() {
        GzObject::loadFiles('Model', array('Package', 'Field', 'PackageCar', 'Car', 'Region', 'PackageRegion', 'Extra', 'PackageFreeExtra'));
        $PackageModel = new PackageModel();
        $FieldModel = new FieldModel();
        $CarModel = new CarModel();
        $RegionModel = new RegionModel();
        $PackageCarModel = new PackageCarModel();
        $PackageRegionModel = new PackageRegionModel();
        $ExtraModel = new ExtraModel();
        $PackageFreeExtraModel = new PackageFreeExtraModel();

        $opts = array();
        $this->tpl['car'] = $CarModel->getI18nAll($opts);

        $opts = array();
        $this->tpl['regions'] = $RegionModel->getI18nAll($opts);

        if (!empty($_POST['edit'])) {

            $data = array();
            $data['title'] = $_POST['title'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];

            $date_range = trim($_POST['date_range']);

            $date_range = explode('-', $date_range);

            $data['from_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[0]));
            $data['to_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], trim($date_range[1]));

            $PackageModel->update(array_merge($data, $_POST));

            $id = $_POST['id'];

            $PackageCarModel->deleteFrom($PackageCarModel->getTable())
                    ->where('package_id', $id)->execute();

            foreach ($_POST['car_id'] as $value) {
                $data = array();
                $data['package_id'] = $id;
                $data['car_id'] = $value;
                $PackageCarModel->save($data);
            }

            $PackageFreeExtraModel->deleteFrom($PackageFreeExtraModel->getTable())
                    ->where('package_id', $id)->execute();

            foreach ($_POST['extra_value'] as $key => $value) {

                if ($value > 0) {
                    $data = array();
                    $data['package_id'] = $id;
                    $data['extra_id'] = $key;
                    $data['free_count'] = $value;
                    $data['related_extra_id'] = $_POST['related_extra_id'][$key];
                    $PackageFreeExtraModel->save($data);
                }
            }

            foreach ($_POST['region_id'] as $value) {
                $data = array();
                $data['package_id'] = $id;
                $data['region_id'] = $value;
                $PackageRegionModel->save($data);
            }

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $PackageModel->getTable())
                    ->where('in_id', $_POST['id'])->execute();

            $data = array();
            $data['title'] = $_POST['title'];
            $data['description'] = $_POST['description'];
            $FieldModel->saveI18n($id, $data, $PackageModel->getTable());

            $_SESSION['status'] = '18_l';

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzPackage&action=index");
        }

        $opts = array();
        $opts['package_id'] = $_GET['id'];
        $arr = $PackageCarModel->getAll($opts);

        foreach ($arr as $key => $value) {
            $this->tpl['car_id'][$value['car_id']] = $value;
        }

        $opts = array();
        $opts['package_id'] = $_GET['id'];
        $arr = $PackageRegionModel->getAll($opts);

        foreach ($arr as $key => $value) {
            $this->tpl['region_id'][$value['region_id']] = $value;
        }

        $opts = array();
        $opts['package_id'] = $_GET['id'];
        $arr = $PackageFreeExtraModel->getAll($opts);

        foreach ($arr as $key => $value) {
            $this->tpl['extra_id'][$value['extra_id']] = $value;
        }

        $this->tpl['package'] = $PackageModel->getI18n($_GET['id']);

        $opts = array();
        $this->tpl['extras'] = $ExtraModel->getI18nAll($opts);
    }
}

?>