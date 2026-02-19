<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzUser extends App {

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

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzUser.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $opts = array();
        $opts['type != :type'] = array(':type' => '3');
        $this->tpl['arr'] = $UserModel->getAll($opts);
    }

    function create() {
        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();
        
        if (!empty($_POST['create_user'])) {

            $data = array();

            if (!empty($_FILES['img'])) {

                require_once APP_PATH . 'helpers/uploader/src/class.upload.php';

                $handle = new \Verot\Upload\Upload($_FILES['img']);

                $img_name = time();

                if ($handle->uploaded) {

                    $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'avatar/';

                    $handle->file_new_name_body = $img_name;
                    $handle->image_resize = true;
                    $handle->image_x = 200;
                    $handle->image_ratio_y = true;

                    $handle->process($thumb_dest);

                    if ($handle->processed) {
                        $handle->clean();
                    } else {
                        echo 'error : ' . $handle->error;
                    }
                    $data['avatar'] = $handle->file_dst_name;
                }
            }

            $data['password'] = md5($_POST['password']);
            unset($_POST['password']);

            $id = $UserModel->save(array_merge($_POST, $data));

            if (!empty($id)) {

                $status = 16;
            } else {
                $status = 17;
            }

            $_SESSION['status'] = $status;
            
            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzUser&action=index");
        }
    }

    function edit() {

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        if (!empty($_POST['edit_user'])) {
            
            $data = array();

            if (!empty($_FILES['img'])) {

                require_once APP_PATH . 'helpers/uploader/src/class.upload.php';

                $handle = new \Verot\Upload\Upload($_FILES['img']);

                $img_name = time();

                if ($handle->uploaded) {

                    $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'avatar/';

                    $handle->file_new_name_body = $img_name;
                    $handle->image_resize = true;
                    $handle->image_x = 200;
                    $handle->image_ratio_y = true;

                    $handle->process($thumb_dest);

                    if ($handle->processed) {
                        $handle->clean();
                    } else {
                        echo 'error : ' . $handle->error;
                    }
                    $data['avatar'] = $handle->file_dst_name;
                }
            }

            if (!empty($_POST['password'])) {
                $data['password'] = md5($_POST['password']);
            }
            
            unset($_POST['password']);

            $id = $UserModel->update(array_merge($data, $_POST));

            if (!empty($id)) {
                $status = 20;
            } else {
                $status = 21;
            }

            $_SESSION['status'] = $status;
            
            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzUser&action=index");
        }

        $id = $_GET['id'];

        $this->tpl['arr'] = $UserModel->get($id);
    }

    function delete() {
        $this->isAjax = true;

        $id = $_POST['id'];

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $UserModel->deleteFrom($UserModel->getTable())
                ->where(array('id' => $id))->execute();

        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        if (!empty($_POST['mark'])) {

            $UserModel->deleteFrom($UserModel->getTable())
                    ->where(array('id' => $_POST['mark']))->execute();
        }

        $this->index();
    }

}
