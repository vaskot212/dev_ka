<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzOfficeLocations extends App {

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
        
        $this->js[] = array('file' => 'application/web/plugins/tinymce/js/tinymce/tinymce.min.js', 'path' => '');

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzOfficeLocations.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
    GzObject::loadFiles('Model', array('Location', 'Region'));

    $LocationModel = new LocationModel();
    $RegionModel   = new RegionModel();

    $opts   = array();
    $column = 'sort_by';

    // 1) Locations list
    $this->tpl['location'] = $LocationModel->getI18nAll($opts, $column);

    // 2) Regions (i18n titles)
    $this->tpl['regions'] = $RegionModel->getI18nAll($opts);

    // 3) Build map region_id => title (default language)
    $langId = (int)$this->tpl['default_language']['id'];
    $regionTitleById = array();
	

    foreach (($this->tpl['regions'] ?? array()) as $r) {
        $rid = (int)($r['id'] ?? 0);
        if ($rid <= 0) continue;
        $regionTitleById[$rid] = $r['i18n'][$langId]['title'] ?? '';
    }

    // 4) Enrich each location row with region_name (MVC-friendly for view)
    if (!empty($this->tpl['location']) && is_array($this->tpl['location'])) {
        foreach ($this->tpl['location'] as $k => $row) {
            $rid = (int)($row['region_id'] ?? 0);
            $this->tpl['location'][$k]['region_name'] = $regionTitleById[$rid] ?? '';
        }
    }
}


    function create() {
        GzObject::loadFiles('Model', array('Field', 'Location', 'Region'));
        $LocationModel = new LocationModel();
        $FieldModel = new FieldModel();
        $RegionModel = new RegionModel();
        
        $opts = array();
        $this->tpl['regions'] = $RegionModel->getI18nAll($opts);
        
        if (!empty($_POST['create'])) {
            
            $data = array();
            $data['location'] = $_POST['location'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
            $data['heading'] = $_POST['heading'][$this->tpl['default_language']['id']];
            $data['heading_1'] = $_POST['heading_1'][$this->tpl['default_language']['id']];  
            $data['content_1'] = $_POST['content_1'][$this->tpl['default_language']['id']];
            $data['heading_2'] = $_POST['heading_2'][$this->tpl['default_language']['id']];  
            $data['content_2'] = $_POST['content_2'][$this->tpl['default_language']['id']];
            $data['heading_3'] = $_POST['heading_3'][$this->tpl['default_language']['id']];  
            $data['content_3'] = $_POST['content_3'][$this->tpl['default_language']['id']];
            $data['heading_4'] = $_POST['heading_4'][$this->tpl['default_language']['id']];  
            $data['content_4'] = $_POST['content_4'][$this->tpl['default_language']['id']];
            $data['heading_5'] = $_POST['heading_5'][$this->tpl['default_language']['id']];  
            $data['content_5'] = $_POST['content_5'][$this->tpl['default_language']['id']];
            $data['heading_6'] = $_POST['heading_6'][$this->tpl['default_language']['id']];  
            $data['content_6'] = $_POST['content_6'][$this->tpl['default_language']['id']];
            $data['heading_7'] = $_POST['heading_7'][$this->tpl['default_language']['id']];  
            $data['content_7'] = $_POST['content_7'][$this->tpl['default_language']['id']];
            $data['heading_8'] = $_POST['heading_8'][$this->tpl['default_language']['id']];  
            $data['content_8'] = $_POST['content_8'][$this->tpl['default_language']['id']];
            $data['heading_9'] = $_POST['heading_9'][$this->tpl['default_language']['id']];  
            $data['content_9'] = $_POST['content_9'][$this->tpl['default_language']['id']];
			$data['faq_jsonld'] = $_POST['faq_jsonld'][$this->tpl['default_language']['id']] ?? null;
            
            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];  
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];
            
            $id = $LocationModel->save(array_merge($_POST, $data));

            if (!empty($id)) {
                $data = array();
                $data['location'] = $_POST['location'];
                $data['description'] = $_POST['description'];
                $data['heading'] = $_POST['heading'];
                $data['heading_1'] = $_POST['heading_1'];
                $data['content_1'] = $_POST['content_1'];
                $data['heading_2'] = $_POST['heading_2'];
                $data['content_2'] = $_POST['content_2'];
                $data['heading_3'] = $_POST['heading_3'];
                $data['content_3'] = $_POST['content_3'];
                $data['heading_4'] = $_POST['heading_4'];
                $data['content_4'] = $_POST['content_4'];
                $data['heading_5'] = $_POST['heading_5'];
                $data['content_5'] = $_POST['content_5'];
                $data['heading_6'] = $_POST['heading_6'];
                $data['content_6'] = $_POST['content_6'];
                $data['heading_7'] = $_POST['heading_7'];
                $data['content_7'] = $_POST['content_7'];
                $data['heading_8'] = $_POST['heading_8'];
                $data['content_8'] = $_POST['content_8'];
                $data['heading_9'] = $_POST['heading_9'];
                $data['content_9'] = $_POST['content_9'];
                $data['faq_jsonld'] = $_POST['faq_jsonld'] ?? array();
                $data['meta_title'] = $_POST['meta_title'];  
                $data['meta_description'] = $_POST['meta_description'];
                
                $FieldModel->saveI18n($id, $data, $LocationModel->getTable());
                
                $_SESSION['status'] = '16_o_l';
                
                $data = array();
                $data['sort_by'] = $id;
                $data['id'] = $id;
                
                $LocationModel->update($data);
            } else {
                $_SESSION['err'] = '17_o_l';
            }

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzOfficeLocations&action=index");
        }
    }

    function getLatLng() {
        $this->isAjax = true;

        $country_arr = __('country_arr');
        $country = $country_arr[$_POST['country']];
        $address = urlencode($_POST['address']);
        $country = urlencode($country);

        $url = "http://maps.google.com/maps/api/geocode/json?address=$address&sensor=false&region=$country";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_PROXYPORT, 3128);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        $response = curl_exec($ch);
        curl_close($ch);
        $response_a = json_decode($response);

        $data = array();

        $data['lat'] = $response_a->results[0]->geometry->location->lat;
        $data['lng'] = $response_a->results[0]->geometry->location->lng;

        header("Content-Type: application/json", true);
        echo json_encode($data);
    }

    function delete() {
        $this->isAjax = TRUE;
        
        GzObject::loadFiles('Model', array('Location', 'Field'));
        $LocationModel = new LocationModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $LocationModel->deleteFrom($LocationModel->getTable())
                    ->where('id', $id)->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $LocationModel->getTable())->execute();
        }
        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = TRUE;
        
        GzObject::loadFiles('Model', array('Location', 'Field'));
        $LocationModel = new LocationModel();
        $FieldModel = new FieldModel();
        
        if (!empty($_POST['mark'])) {

            $LocationModel->deleteFrom($LocationModel->getTable())
                    ->where('id', $_POST['mark'])->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $_POST['mark'])->where('table_name', $LocationModel->getTable())->execute();
        }
        $this->index();
    }

    function edit() {
        GzObject::loadFiles('Model', array('Location', 'Field', 'Region'));
        $LocationModel = new LocationModel();
        $FieldModel = new FieldModel();
        $RegionModel = new RegionModel();
        
        $opts = array();
        $this->tpl['regions'] = $RegionModel->getI18nAll($opts);
        
        if (!empty($_POST['edit'])) {
            
            $data = array();

            $data['location'] = $_POST['location'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
            $data['heading'] = $_POST['heading'][$this->tpl['default_language']['id']];
            
            $data['heading_1'] = $_POST['heading_1'][$this->tpl['default_language']['id']];  
            $data['content_1'] = $_POST['content_1'][$this->tpl['default_language']['id']];
            $data['heading_2'] = $_POST['heading_2'][$this->tpl['default_language']['id']];  
            $data['content_2'] = $_POST['content_2'][$this->tpl['default_language']['id']];
            $data['heading_3'] = $_POST['heading_3'][$this->tpl['default_language']['id']];  
            $data['content_3'] = $_POST['content_3'][$this->tpl['default_language']['id']];
            $data['heading_4'] = $_POST['heading_4'][$this->tpl['default_language']['id']];  
            $data['content_4'] = $_POST['content_4'][$this->tpl['default_language']['id']];
            $data['heading_5'] = $_POST['heading_5'][$this->tpl['default_language']['id']];  
            $data['content_5'] = $_POST['content_5'][$this->tpl['default_language']['id']];
            $data['heading_6'] = $_POST['heading_6'][$this->tpl['default_language']['id']];  
            $data['content_6'] = $_POST['content_6'][$this->tpl['default_language']['id']];
            $data['heading_7'] = $_POST['heading_7'][$this->tpl['default_language']['id']];  
            $data['content_7'] = $_POST['content_7'][$this->tpl['default_language']['id']];
            $data['heading_8'] = $_POST['heading_8'][$this->tpl['default_language']['id']];  
            $data['content_8'] = $_POST['content_8'][$this->tpl['default_language']['id']];
            $data['heading_9'] = $_POST['heading_9'][$this->tpl['default_language']['id']];  
            $data['content_9'] = $_POST['content_9'][$this->tpl['default_language']['id']];
            $data['faq_jsonld'] = $_POST['faq_jsonld'][$this->tpl['default_language']['id']] ?? null;

            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];

            $LocationModel->update(array_merge($data, $_POST));

            $id = $_POST['id'];
            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $LocationModel->getTable())
                    ->where('in_id', $_POST['id'])->execute();

            $data = array();
            $data['location'] = $_POST['location'];
            $data['description'] = $_POST['description'];
            $data['heading'] = $_POST['heading'];
            $data['heading_1'] = $_POST['heading_1'];
            $data['content_1'] = $_POST['content_1'];
            $data['heading_2'] = $_POST['heading_2'];
            $data['content_2'] = $_POST['content_2'];
            $data['heading_3'] = $_POST['heading_3'];
            $data['content_3'] = $_POST['content_3'];
            $data['heading_4'] = $_POST['heading_4'];
            $data['content_4'] = $_POST['content_4'];
            $data['heading_5'] = $_POST['heading_5'];
            $data['content_5'] = $_POST['content_5'];
            $data['heading_6'] = $_POST['heading_6'];
            $data['content_6'] = $_POST['content_6'];
            $data['heading_7'] = $_POST['heading_7'];
            $data['content_7'] = $_POST['content_7'];
            $data['heading_8'] = $_POST['heading_8'];
            $data['content_8'] = $_POST['content_8'];
            $data['heading_9'] = $_POST['heading_9'];
            $data['content_9'] = $_POST['content_9'];
			$data['faq_jsonld'] = $_POST['faq_jsonld'] ?? array();
            $data['meta_title'] = $_POST['meta_title'];  
            $data['meta_description'] = $_POST['meta_description'];
            $FieldModel->saveI18n($id, $data, $LocationModel->getTable());

            $_SESSION['status'] = '18_l';

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzOfficeLocations&action=index");
        }
        
        $this->tpl['location'] = $LocationModel->getI18n($_GET['id']);
    }

    function sorttable() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('Location'));
        $LocationModel = new LocationModel();

        if ($_POST['direction'] == 'back') {

            $i = $_POST['toPosition'];

            $opts = array();

            $opts['sort_by >= :sort_by'] = array(':sort_by' => $_POST['toPosition']);

            $arr = $LocationModel->getAll($opts, 'sort_by ASC');

            $i = $_POST['toPosition'];

            foreach ($arr as $key => $value) {
                $i++;

                $data['id'] = $value['id'];
                $data['sort_by'] = $i;

                $LocationModel->update($data);
            }
            $data = array();
            $data['id'] = $_POST['id'];
            $data['sort_by'] = $_POST['toPosition'];

            $LocationModel->update($data);
        } elseif ($_POST['direction'] == 'forward') {

            $i = $_POST['fromPosition'];

            for ($index = $_POST['fromPosition']; $index < $_POST['toPosition']; $index++) {
                $i++;
                $opts = array();
                $opts['sort_by'] = $i;
                $id = $LocationModel->getAll($opts);

                $data['id'] = $id[0]['id'];
                $data['sort_by'] = ($id[0]['sort_by'] - 1);

                $LocationModel->update($data);
            }

            $data = array();
            $data['id'] = $_POST['id'];
            $data['sort_by'] = $_POST['toPosition'];

            $LocationModel->update($data);
        }
    }

}

?>