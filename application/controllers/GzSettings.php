<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzSettings extends App {

    var $layout = 'admin';

    function beforeFilter() {
        GzObject::loadFiles('Model', 'Option');
        $OptionModel = new OptionModel();
        $this->option_arr = $OptionModel->getAllPairValues();
        $this->tpl['option_arr'] = $OptionModel->getAllPairs();
        $this->tpl['option_arr_values'] = $this->option_arr;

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
        $this->css[] = array('file' => 'application/web/admin/css/vendor/bootstrap-colorpicker.min.css', 'path' => '');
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
        $this->js[] = array('file' => 'application/web/admin/js/vendor/bootstrap-colorpicker.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/plugins/tinymce/js/tinymce/tinymce.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/pages/GzSettings.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function languages() {
        
    }

    function add_local() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Languages', 'Local'));
        $LanguagesModel = new LanguagesModel();
        $LocalModel = new LocalModel();

        $LocalModel->save($_POST);

        $this->tpl['languages'] = $LanguagesModel->getAll(null, 'order');

        foreach ($this->tpl['languages'] as $k => $v) {
            $this->tpl['local'][$v['id']] = $LocalModel->getAll(array('language_id' => $v['id']));
        }
    }

    function updaet_local() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Languages', 'Local'));
        $LanguagesModel = new LanguagesModel();
        $LocalModel = new LocalModel();

        $LocalModel->update($_POST);

        $this->tpl['languages'] = $LanguagesModel->getAll(null, 'order');

        foreach ($this->tpl['languages'] as $k => $v) {
            $this->tpl['local'][$v['id']] = $LocalModel->getAll(array('language_id' => $v['id']));
        }
    }

    function active_language() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Languages'));
        $LanguagesModel = new LanguagesModel();

        if (!empty($_POST['id'])) {

            $data = array();
            $data['isdefault'] = '0';

            $LanguagesModel->update($data);

            $data = array();
            $data['isdefault'] = '1';
            $data['id'] = $_POST['id'];

            $LanguagesModel->update($data);
        }
        $this->tpl['languages'] = $LanguagesModel->getAll(null, 'order');
    }

    function edit_language() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Languages', 'Local'));
        $LanguagesModel = new LanguagesModel();

        if (!empty($_POST['id'])) {

            $data = array();

            if (!empty($_FILES['flag'])) {

                require_once APP_PATH . 'helpers/uploader/src/class.upload.php';

                $handle = new \Verot\Upload\Upload($_FILES['flag']);

                $img_name = $_POST['language'];

                if ($handle->uploaded) {

                    $lang = $LanguagesModel->get($_POST['id']);

                    $dest = INSTALL_PATH . UPLOAD_PATH . "flag/" . $lang['flag'];
                    if (is_file($dest)) {
                        unlink($dest);
                    }

                    $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'flag';

                    $handle->file_new_name_body = $img_name;
                    $handle->image_resize = true;
                    $handle->image_x = 16;
                    $handle->image_ratio_y = true;
                    $handle->allowed = array('image/*');
                    $handle->process($thumb_dest);

                    if ($handle->processed) {
                        // $handle->clean();
                    }
                    $data['flag'] = $handle->file_dst_name;
                }
            }
            unset($_POST['flag']);
            $data['isdefault'] = (!empty($_REQUEST['isdefault'])) ? $_REQUEST['isdefault'] : 0;
            if (!empty($_POST['isdefault'])) {
                $LanguagesModel->update(array('isdefault' => 0));
            }
            $LanguagesModel->update(array_merge($_POST, $data));
        }
        $this->tpl['languages'] = $LanguagesModel->getAll(null, 'order');
    }

    function get_frm_edit_language() {
        $this->isAjax = true;
        if (!empty($_POST['id'])) {

            GzObject::loadFiles('Model', array('Languages'));
            $LanguagesModel = new LanguagesModel();

            $this->tpl['language'] = $LanguagesModel->get($_POST['id']);
        }
    }

    function add_language() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Languages', 'Local'));
        $LanguagesModel = new LanguagesModel();
        $LocalModel = new LocalModel();

        $arr = $LanguagesModel->getAll();
        $first_language = $arr['0'];

        $data = array();

        if (!empty($_FILES['flag'])) {

            require_once APP_PATH . 'helpers/uploader/src/class.upload.php';

            $handle = new \Verot\Upload\Upload($_FILES['flag']);

            $img_name = $_POST['language'];

            if ($handle->uploaded) {

                $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'flag';

                $handle->file_new_name_body = $img_name;
                $handle->image_resize = true;
                $handle->image_x = 16;
                $handle->image_ratio_y = true;
                $handle->allowed = array('image/*');
                $handle->process($thumb_dest);

                if ($handle->processed) {
                    // $handle->clean();
                }
                $data['flag'] = $handle->file_dst_name;
            }
        }

        unset($_POST['flag']);
        $data['order'] = count($LanguagesModel->getAll()) + 1;

        if (!empty($_POST['isdefault'])) {
            $LanguagesModel->update(array('isdefault' => 0));
        }
        $id = $LanguagesModel->save(array_merge($_POST, $data));
        if (!empty($id)) {

            $query = "
        SELECT *
        FROM `" . $LocalModel->getTable() . "`
        WHERE `language_id` = :id
    ";
            $ins = '';
            $vals = '';
            $_arr = array();
            $pdo = $LanguagesModel->getPdo();

            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':id', $first_language['id']);
            $stmt->execute();
            $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $bindings = array();

            foreach ($res as $val) {

                $_arr[] = "('" . $id . "','" . $val['type'] . "','" . $val['layout'] . "','" . $val['value'] . "','" . $val['field'] . "','" . $val['key'] . "','" . $val['arr_key'] . "')";
            }

            $new_query = "
            INSERT INTO `" . $LocalModel->getTable() . "`
                (`language_id`, `type`, `layout`, `value`, `field`, `key`, `arr_key`)
            VALUES " . implode(',', $_arr) . ";";

            $new_stmt = $pdo->prepare($new_query);
            $new_stmt->execute($bindings);
        }

        $this->tpl['languages'] = $LanguagesModel->getAll(null, 'order');
    }

    function delete_language() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Languages', 'Local', 'Field'));
        $LanguagesModel = new LanguagesModel();
        $FieldModel = new FieldModel();
        $LocalModel = new LocalModel();

        if (!empty($_POST['id'])) {
            $query = $LanguagesModel->deleteFrom($LanguagesModel->getTable())
                    ->ignore()
                    ->where('id', $_POST['id']);
            $query->execute();

            $query = $FieldModel->deleteFrom($FieldModel->getTable())
                    ->ignore()
                    ->where('language_id', $_POST['id']);
            $query->execute();

            $query = $LocalModel->deleteFrom($LocalModel->getTable())
                    ->ignore()
                    ->where('language_id', $_POST['id']);
            $query->execute();
        }
        $this->tpl['languages'] = $LanguagesModel->getAll(null, 'order');
    }

    function sort_languages() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Languages'));
        $LanguagesModel = new LanguagesModel();

        if (!empty($_POST['order'])) {
            $data['order'] = 1;
            foreach ($_POST['order'] as $id) {
                $data['id'] = $id;
                $LanguagesModel->update($data);
                $data['order'] ++;
            }
        }
        $this->tpl['languages'] = $LanguagesModel->getAll(null, 'order');
    }
    
    function index() {
        GzObject::loadFiles('Model', array('Option'));
        $OptionModel = new OptionModel();

        if (isset($_POST['update_option'])) {

            $_arr = $OptionModel->getAll();
            $options = array();

            foreach ($_arr as $key => $value) {
                $options[$value['key']] = $value;
            }

            foreach ($_POST as $key => $value) {

                if (array_key_exists($key, $options)) {
                    $sql_value = $OptionModel->escape($value, null, $options[$key]['type']);

                    $query = "UPDATE `" . $OptionModel->getTable() . "` SET `value` = '$sql_value' WHERE `key` = '$key' LIMIT 1";
                    $pdo = $OptionModel->getPdo();

                    $stmt = $pdo->prepare($query);

                    $stmt->execute();
                    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
            }

            $_GET['status'] = 5;
        }
        
        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'paypal'))
                ->orderBy("`order`");

        $this->tpl['paypal'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'authorize'))
                ->orderBy("`order`");

        $this->tpl['authorize'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => '2checkout'))
                ->orderBy("`order`");

        $this->tpl['2checkout'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'pay_arrival'))
                ->orderBy("`order`");

        $this->tpl['cash'] = $query->fetchAll();
        
        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'bank_account'))
                ->orderBy("`order`");

        $this->tpl['bank_account'] = $query->fetchAll();
        
        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'credit_card'))
                ->orderBy("`order`");

        $this->tpl['credit_card'] = $query->fetchAll();

        $opts = array();
        $opts['tab_id'] = 1;

        $this->tpl['arr'] = $OptionModel->getAll($opts, '`order`');
        $this->option_arr = $OptionModel->getAllPairValues();
        $this->tpl['option_arr'] = $OptionModel->getAllPairs();
        $this->tpl['option_arr_values'] = $this->option_arr;
    }
    
    function changeSettings(){
        $this->isAjax = true;
        
        $opts = array();

        GzObject::loadFiles('Model', array('Option'));
        $OptionModel = new OptionModel();
        
        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'paypal'))
                ->orderBy("`order`");

        $this->tpl['paypal'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'authorize'))
                ->orderBy("`order`");

        $this->tpl['authorize'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => '2checkout'))
                ->orderBy("`order`");

        $this->tpl['2checkout'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'pay_arrival'))
                ->orderBy("`order`");

        $this->tpl['cash'] = $query->fetchAll();
        
        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'bank_account'))
                ->orderBy("`order`");

        $this->tpl['bank_account'] = $query->fetchAll();
        
        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'credit_card'))
                ->orderBy("`order`");

        $this->tpl['credit_card'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`tab_id` = ?' => 1))
                ->orderBy("`order`");

        $this->tpl['arr'] = $query->fetchAll();
    }

    function general() {
        $this->isAjax = true;
        
        $opts = array();

        GzObject::loadFiles('Model', array('Option'));
        $OptionModel = new OptionModel();

        if (isset($_POST['update_option'])) {

            $_arr = $OptionModel->getAll();
            $options = array();

            foreach ($_arr as $key => $value) {
                $options[$value['key']] = $value;
            }

            foreach ($_POST as $key => $value) {

                if (array_key_exists($key, $options)) {
                    $sql_value = $OptionModel->escape($value, null, $options[$key]['type']);

                    $query = "UPDATE `" . $OptionModel->getTable() . "` SET `value` = '$sql_value' WHERE `key` = '$key' LIMIT 1";
                    $pdo = $OptionModel->getPdo();

                    $stmt = $pdo->prepare($query);

                    $stmt->execute();
                    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
            }

            $_GET['status'] = 5;
        }

        $opts['tab_id'] = 1;

        $this->tpl['arr'] = $OptionModel->getAll($opts, '`order`');
        $this->option_arr = $OptionModel->getAllPairValues();
        $this->tpl['option_arr'] = $OptionModel->getAllPairs();
        $this->tpl['option_arr_values'] = $this->option_arr;
    }

    function booking() {
        $this->isAjax = true;
        
        $opts = array();

        GzObject::loadFiles('Model', array('Option'));
        $OptionModel = new OptionModel();

        if (isset($_POST['update_option'])) {

            $_arr = $OptionModel->getAll(array_merge($opts));
            $options = array();

            foreach ($_arr as $key => $value) {
                $options[$value['key']] = $value;
            }

            foreach ($_POST as $key => $value) {

                if (array_key_exists($key, $options)) {
                    $sql_value = $OptionModel->escape($value, null, $options[$key]['type']);

                    $query = "UPDATE `" . $OptionModel->getTable() . "` SET `value` = '$sql_value' WHERE `key` = '$key' LIMIT 1";
                    $pdo = $OptionModel->getPdo();

                    $stmt = $pdo->prepare($query);

                    $stmt->execute();
                    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
            }

            $_GET['status'] = 29;
        }

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`tab_id` = ?' => 2))
                ->where(array('`group`= ?' => 'rental'))
                ->orderBy("`order`");

        $this->tpl['booking']['options'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`tab_id` = ?' => 3))
                ->where(array('`group` = ?' => 'booking_form'))
                ->orderBy("`order`");

        //echo $query->getQuery();
        $this->tpl['booking']['booking_form'] = $query->fetchAll();
    }

    function payment() {
        $this->isAjax = true;
        
        $opts = array();

        GzObject::loadFiles('Model', array('Option'));
        $OptionModel = new OptionModel();

        if (isset($_POST['update_option'])) {

            $_arr = $OptionModel->getAll($opts);
            $options = array();

            foreach ($_arr as $key => $value) {
                $options[$value['key']] = $value;
            }

            foreach ($_POST as $key => $value) {

                if (array_key_exists($key, $options)) {
                    $sql_value = $OptionModel->escape($value, null, $options[$key]['type']);


                    $query = "UPDATE `" . $OptionModel->getTable() . "` SET `value` = '$sql_value' WHERE `key` = '$key' LIMIT 1";
                    $pdo = $OptionModel->getPdo();

                    $stmt = $pdo->prepare($query);

                    $stmt->execute();
                    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
            }

            $_GET['status'] = 29;
        }

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`tab_id` = ?' => 2))
                ->orderBy("`order`");

        $this->tpl['arr'] = $query->fetchAll();

        $this->option_arr = $OptionModel->getAllPairValues();
        $this->tpl['option_arr'] = $OptionModel->getAllPairs();
        $this->tpl['option_arr_values'] = $this->option_arr;
        
        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'paypal'))
                ->orderBy("`order`");

        $this->tpl['paypal'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'authorize'))
                ->orderBy("`order`");

        $this->tpl['authorize'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => '2checkout'))
                ->orderBy("`order`");

        $this->tpl['2checkout'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'pay_arrival'))
                ->orderBy("`order`");

        $this->tpl['cash'] = $query->fetchAll();
        
        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'bank_account'))
                ->orderBy("`order`");

        $this->tpl['bank_account'] = $query->fetchAll();
        
        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`group` = ?' => 'credit_card'))
                ->orderBy("`order`");

        $this->tpl['credit_card'] = $query->fetchAll();
    }

    function email() {
        $this->isAjax = true;
        
        $opts = array();

        GzObject::loadFiles('Model', array('Option', 'Field'));
        $OptionModel = new OptionModel();
        $FieldModel = new FieldModel();

        if (isset($_POST['update_option'])) {
                
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'client_create_subject_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'client_create_email_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'admin_create_subject_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'admin_create_email_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'client_confirmation_subject_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'client_confirmation_email_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'admin_confirmation_subject_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'admin_confirmation_email_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'client_cancellation_subject_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'client_cancellation_email_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'admin_cancellation_subject_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'admin_cancellation_email_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'client_completed_subject_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'client_completed_email_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'admin_completed_subject_booking')
                ->where('in_id', 0)->execute();
            
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'admin_completed_email_booking')
                ->where('in_id', 0)->execute();

            $data = array();

            $data['client_create_subject_booking'] = $_POST['client_create_subject_booking'];
            $data['client_create_email_booking'] = $_POST['client_create_email_booking'];
            $data['admin_create_subject_booking'] = $_POST['admin_create_subject_booking'];
            $data['admin_create_email_booking'] = $_POST['admin_create_email_booking'];
            $data['client_confirmation_subject_booking'] = $_POST['client_confirmation_subject_booking'];
            $data['client_confirmation_email_booking'] = $_POST['client_confirmation_email_booking'];
            $data['admin_confirmation_subject_booking'] = $_POST['admin_confirmation_subject_booking'];
            $data['admin_confirmation_email_booking'] = $_POST['admin_confirmation_email_booking'];
            $data['client_cancellation_subject_booking'] = $_POST['client_cancellation_subject_booking'];
            $data['client_cancellation_email_booking'] = $_POST['client_cancellation_email_booking'];
            $data['admin_cancellation_subject_booking'] = $_POST['admin_cancellation_subject_booking'];
            $data['admin_cancellation_email_booking'] = $_POST['admin_cancellation_email_booking'];
            $data['client_completed_subject_booking'] = $_POST['client_completed_subject_booking'];
            $data['client_completed_email_booking'] = $_POST['client_completed_email_booking'];
            $data['admin_completed_subject_booking'] = $_POST['admin_completed_subject_booking'];
            $data['admin_completed_email_booking'] = $_POST['admin_completed_email_booking'];

            $FieldModel->saveI18n(0, $data, $OptionModel->getTable());

            $_GET['status'] = 29;
        }

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`tab_id` = ?' => 4))
                ->where(array('`group` = ?' => 'client'))
                ->orderBy("`order`");

        $this->tpl['arr']['client'] = $query->fetchAll();

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`tab_id` = ?' => 4))
                ->where(array('`group` = ?' => 'admin'))
                ->orderBy("`order`");

        $this->tpl['arr']['admin'] = $query->fetchAll();

        $this->tpl['i18n'] = $FieldModel->getI18n(null, $OptionModel->getTable());
    }

    function terms() {
        $this->isAjax = true;
        
        $opts = array();

        GzObject::loadFiles('Model', array('Option', 'Field'));
        $OptionModel = new OptionModel();
        $FieldModel = new FieldModel();

        if (isset($_POST['update_option'])) {
                
            $FieldModel->deleteFrom($FieldModel->getTable())
                ->where('table_name', $OptionModel->getTable())
                ->where('field_name', 'terms')
                ->where('in_id', 0)->execute();

            $data = array();

            $data['terms'] = $_POST['terms'];

            $FieldModel->saveI18n(0, $data, $OptionModel->getTable());

            $_GET['status'] = 29;
        }

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`tab_id` = ?' => 5))
                ->orderBy("`order`");

        $this->tpl['arr'] = $query->fetchAll();

        $this->tpl['i18n'] = $FieldModel->getI18n(null, $OptionModel->getTable());
    }

    
    function privacy_policy() {
        $this->isAjax = true;
        
        $opts = array();

        GzObject::loadFiles('Model', array('Option', 'Field'));
        $OptionModel = new OptionModel();
        $FieldModel = new FieldModel();

        if (isset($_POST['update_option'])) {

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $OptionModel->getTable())
                    ->where('field_name', 'privacy_policy')
                    ->where('in_id', 0)->execute();

            $data = array();

            $data['privacy_policy'] = $_POST['privacy_policy'];

            $FieldModel->saveI18n(0, $data, $OptionModel->getTable());

            $_GET['status'] = 29;
        }

        $query = $OptionModel->from($OptionModel->getTable())
                ->where(array('`tab_id` = ?' => 6))
                ->orderBy("`order`");

        $this->tpl['arr'] = $query->fetchAll();

        $this->tpl['i18n'] = $FieldModel->getI18n(null, $OptionModel->getTable());
    }
    
     function update(){
        $this->isAjax = true;
         
        GzObject::loadFiles('Model', array('Option'));
        $OptionModel = new OptionModel();

        if (isset($_POST['update_option'])) {

            $_arr = $OptionModel->getAll();
            $options = array();

            foreach ($_arr as $key => $value) {
                $options[$value['key']] = $value;
            }
            
            if (!empty($_POST['paypal_option']) && $_POST['paypal_option'] == 1) {
                $_POST['paypal_allow'] = (!empty($_POST['paypal_allow'])) ? '1|2::1' : '1|2::2';
            } elseif (!empty($_POST['stripe_option']) && $_POST['stripe_option'] == 1) {
                $_POST['stripe_allow'] = (!empty($_POST['stripe_allow'])) ? '1|2::1' : '1|2::2';
            } elseif (!empty($_POST['authorize_option']) && $_POST['authorize_option'] == 1) {
                $_POST['authorize_allow'] = (!empty($_POST['authorize_allow'])) ? '1|2::1' : '1|2::2';
            } elseif (!empty($_POST['2checkout_option']) && $_POST['2checkout_option'] == 1) {
                $_POST['2checkout_allow'] = (!empty($_POST['2checkout_allow'])) ? '1|2::1' : '1|2::2';
            } elseif (!empty($_POST['cash_option']) && $_POST['cash_option'] == 1) {
                $_POST['pay_arrival_allow'] = (!empty($_POST['pay_arrival_allow'])) ? '1|2::1' : '1|2::2';
            }

            if (!empty($_POST['update_booking']) && !empty($_POST['enable_booking']) && $_POST['enable_booking'] == 1) {
                $_POST['enable_booking'] = (!empty($_POST['enable_booking'])) ? '1|2::1' : '1|2::2';
            }
            
            if (!empty($_POST['update_booking']) && !empty($_POST['enable_payment']) && $_POST['enable_payment'] == 1) {
                $_POST['enable_payment'] = (!empty($_POST['enable_payment'])) ? '1|2::1' : '1|2::2';
            }
            
            if (!empty($_POST['update_general']) && !empty($_POST['smtp_alive']) && $_POST['smtp_alive'] == 1) {
                $_POST['smtp_alive'] = (!empty($_POST['smtp_alive'])) ? '1|2::1' : '1|2::2';
            }
            
            if (!empty($_POST['update_general']) && !empty($_POST['smtp_auth']) && $_POST['smtp_auth'] == 1) {
                $_POST['smtp_auth'] = (!empty($_POST['smtp_auth'])) ? '1|2::1' : '1|2::2';
            }
            
            foreach ($_POST as $key => $value) {

                if (array_key_exists($key, $options)) {
                    $sql_value = $OptionModel->escape($value, null, $options[$key]['type']);

                    $query = "UPDATE `" . $OptionModel->getTable() . "` SET `value` = '$sql_value' WHERE `key` = '$key' LIMIT 1";
                    $pdo = $OptionModel->getPdo();

                    $stmt = $pdo->prepare($query);

                    $stmt->execute();
                    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
                }
            }
        }
    }
}

?>
