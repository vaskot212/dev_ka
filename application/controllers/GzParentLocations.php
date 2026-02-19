<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzParentLocations extends App {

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

        $this->css[] = array('file' => 'admin/gzstyling/bootstrap.min.css', 'path' => CSS_PATH);
        $this->css[] = array('file' => 'admin/gzstyling/font-awesome.min.css', 'path' => CSS_PATH);
        $this->css[] = array('file' => 'admin/gzstyling/ionicons.min.css', 'path' => CSS_PATH);
        $this->css[] = array('file' => 'admin/gzstyling/gzstyle.css', 'path' => CSS_PATH);
        $this->css[] = array('file' => 'admin/gzstyling/daterangepicker/daterangepicker-bs3.css', 'path' => CSS_PATH);
        $this->css[] = array('file' => 'jquery-ui.css', 'path' => LIBS_PATH . 'jquery/ui/');
        $this->css[] = array('file' => 'gzadmin/timepicker/jquery.timepicker.css', 'path' => JS_PATH);
        $this->css[] = array('file' => 'admin/admin.css', 'path' => CSS_PATH);

        $this->js[] = array('file' => 'jquery/jquery-1.9.1.min.js', 'path' => LIBS_PATH);
        $this->js[] = array('file' => 'gzadmin/bootstrap.min.js', 'path' => JS_PATH);
        $this->js[] = array('file' => 'gzadmin/gzadmin/app.js', 'path' => JS_PATH);
        $this->js[] = array('file' => 'admin.js', 'path' => JS_PATH);

        $this->js[] = array('file' => 'jquery/jquery-validation-1.13.0/dist/jquery.validate.js', 'path' => LIBS_PATH);
        $this->js[] = array('file' => 'jquery/ui/jquery-ui.min.js', 'path' => LIBS_PATH);
        $this->js[] = array('file' => 'plugin/data_table/jquery.dataTables.js', 'path' => JS_PATH);
        $this->js[] = array('file' => 'plugin/data_table/dataTables.bootstrap.js', 'path' => JS_PATH);
        $this->js[] = array('file' => 'plugin/data_table/jquery.dataTables.rowReordering.js', 'path' => JS_PATH);
        $this->js[] = array('file' => 'ajax-upload/jquery.form.js', 'path' => JS_PATH);
        $this->js[] = array('file' => 'gzadmin/timepicker/jquery.timepicker.min.js', 'path' => JS_PATH);


        $this->js[] = array('file' => 'GzParentLocations.js', 'path' => JS_PATH);
    }

    function index() {
        GzObject::loadFiles('Model', array('ParentLocation'));
        $ParentLocationModel = new ParentLocationModel();
        
        $opts = array();
        $column = 'sort_by';
        $this->tpl['location'] = $ParentLocationModel->getI18nAll($opts, $column);
    }

    function create() {
        GzObject::loadFiles('Model', array('Field', 'ParentLocation', 'Type', 'ParentLocationType'));
        $ParentLocationModel = new ParentLocationModel();
        $ParentLocationTypeModel = new ParentLocationTypeModel();
        $TypeModel = new TypeModel();
        $FieldModel = new FieldModel();
        
        if (!empty($_POST['create'])) {
            $data = array();
            $data['location'] = $_POST['location'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
            $id = $ParentLocationModel->save(array_merge($_POST, $data));

            if (!empty($id)) {

                foreach ($_POST['type_id'] as $key => $value) {
                    $data = array();
                    $data['type_id'] = $value;
                    $data['parent_id'] = $id;
                    $ParentLocationTypeModel->save($data);
                }  
                
                $data = array();
                $data['location'] = $_POST['location'];
                $data['description'] = $_POST['description'];
                
                $FieldModel->saveI18n($id, $data, $ParentLocationModel->getTable());
                $_SESSION['status'] = '16_o_l';
                
                $data = array();
                $data['sort_by'] = $id;
                $data['id'] = $id;
                $ParentLocationModel->update($data);
            } else {
                $_SESSION['err'] = '17_o_l';
            }

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzParentLocations&action=index");
        }
        
        $opts = array();
        $this->tpl['type'] = $TypeModel->getI18nAll($opts);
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
        GzObject::loadFiles('Model', array('ParentLocation', 'Field'));
        $ParentLocationModel = new ParentLocationModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $ParentLocationModel->deleteFrom($ParentLocationModel->getTable())
                    ->where('id', $id)->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $ParentLocationModel->getTable())->execute();
        }
        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('ParentLocation', 'Field'));
        $ParentLocationModel = new ParentLocationModel();
        $FieldModel = new FieldModel();
        if (!empty($_POST['mark'])) {

            $ParentLocationModel->deleteFrom($ParentLocationModel->getTable())
                    ->where('id', $_POST['mark'])->execute();

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $_POST['mark'])->where('table_name', $ParentLocationModel->getTable())->execute();
        }
        $this->index();
    }

    function edit() {
        GzObject::loadFiles('Model', array('ParentLocation', 'Field', 'Type', 'ParentLocationType'));
        $ParentLocationModel = new ParentLocationModel();
        $ParentLocationTypeModel = new ParentLocationTypeModel();
        $TypeModel = new TypeModel();
        $FieldModel = new FieldModel();
        
        if (!empty($_POST['edit'])) {
            
            $data = array();

            $data['location'] = $_POST['location'][$this->tpl['default_language']['id']];
            $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];

            $ParentLocationModel->update(array_merge($data, $_POST));

            $id = $_POST['id'];
            
            $ParentLocationTypeModel->deleteFrom($ParentLocationTypeModel->getTable())
                ->where('parent_id', $_POST['id'])->execute();
            
            foreach ($_POST['type_id'] as $key => $value) {
                $data = array();
                $data['type_id'] = $value;
                $data['parent_id'] = $id;
                $ParentLocationTypeModel->save($data);
            }
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $ParentLocationModel->getTable())
                    ->where('in_id', $_POST['id'])->execute();

            $data = array();
            $data['location'] = $_POST['location'];
            $data['description'] = $_POST['description'];
            $FieldModel->saveI18n($id, $data, $ParentLocationModel->getTable());

            $_SESSION['status'] = '18_l';

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzParentLocations&action=index");
        }
        $opts = array();
        $opts['id'] = $_GET['id'];
        $column = 'sort_by';
        $this->tpl['location'] = $ParentLocationModel->getI18n($opts, $column);
        
        $opts = array();
        $this->tpl['type'] = $TypeModel->getI18nAll($opts);
        
        $opts = array();
        $opts['parent_id'] = $_REQUEST['id'];
        $arr =  $ParentLocationTypeModel->getAll($opts);
        
        $this->tpl['type_id'] = array();
        
        foreach($arr as $val){
           $this->tpl['type_id'][] = $val['type_id'];
        }
    }

    function sorttable() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('ParentLocation'));
        $ParentLocationModel = new ParentLocationModel();

        if ($_POST['direction'] == 'back') {

            $i = $_POST['toPosition'];

            $opts = array();

            $opts['sort_by >= :sort_by'] = array(':sort_by' => $_POST['toPosition']);

            $arr = $ParentLocationModel->getAll($opts, 'sort_by ASC');

            $i = $_POST['toPosition'];

            foreach ($arr as $key => $value) {
                $i++;

                $data['id'] = $value['id'];
                $data['sort_by'] = $i;

                $ParentLocationModel->update($data);
            }
            $data = array();
            $data['id'] = $_POST['id'];
            $data['sort_by'] = $_POST['toPosition'];

            $ParentLocationModel->update($data);
        } elseif ($_POST['direction'] == 'forward') {

            $i = $_POST['fromPosition'];

            for ($index = $_POST['fromPosition']; $index < $_POST['toPosition']; $index++) {
                $i++;
                $opts = array();
                $opts['sort_by'] = $i;
                $id = $ParentLocationModel->getAll($opts);

                $data['id'] = $id[0]['id'];
                $data['sort_by'] = ($id[0]['sort_by'] - 1);

                $ParentLocationModel->update($data);
            }

            $data = array();
            $data['id'] = $_POST['id'];
            $data['sort_by'] = $_POST['toPosition'];

            $ParentLocationModel->update($data);
        }
    }

}

?>