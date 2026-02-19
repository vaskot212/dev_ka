<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzBackup extends App {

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

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzBackup.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function create() {
        $this->create_backup();

        Util::redirect(INSTALL_URL . "admin.php?controller=GzBackup&action=index");
    }

    function index() {

        $this->tpl['arr'] = array();

        $path = INSTALL_PATH . 'application/web/upload/backup';
        $files = array_diff(scandir($path), array('.', '..'));

        $i = 0;

        foreach ($files as $key => $value) {
            $this->tpl['arr'][$i]['file_name'] = $value;

            $name = explode('-', $value);
            $arr = explode('.', $name[2]);

            $time = $arr[0];

            $this->tpl['arr'][$i]['date'] = $time;

            $i++;
        }
    }

    function delete() {
        $this->isAjax = true;

        $time = $_REQUEST['id'];

        GzObject::loadFiles('Model', array('Backup'));
        $BackupModel = new BackupModel();

        $opts = array();
        $opts['file_name'] = "db-backup-" . $time . ".sql";
        $backup = $BackupModel->getAll($opts);

        if (!empty($backup[0])) {
            foreach ($backup as $k => $v) {

                $BackupModel->deleteFrom($BackupModel->getTable())
                        ->where('id', $v['id'])->execute();

                unlink(INSTALL_PATH . 'application/web/upload/backup/' . $v['file_name']);
            }
        } else {
            $file_name = "db-backup-" . $time . ".sql";
            unlink(INSTALL_PATH . 'application/web/upload/backup/' . $file_name);
        }

        $this->index();
    }

    function restore() {
        $this->isAjax = true;

        $time = $_GET['id'];

        $file_name = "db-backup-" . $time . ".sql";

        $file = INSTALL_PATH . 'application/web/upload/backup/' . $file_name;

        $restore_file = $file;
        $server_name = DEFAULT_HOST;
        $username = DEFAULT_USER;
        $password = DEFAULT_PASS;
        $database_name = DEFAULT_DB;

        $cmd = "mysql -h {$server_name} -u {$username} -p{$password} {$database_name} < $restore_file";
        exec($cmd);

        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Backup'));
        $BackupModel = new BackupModel();

        if (!empty($_POST['mark'])) {

            foreach ($_POST['mark'] as $key => $time) {

                $opts = array();
                $opts['file_name'] = "db-backup-" . $time . ".sql";
                $backup = $BackupModel->getAll($opts);

                if (!empty($backup[0])) {
                    foreach ($backup as $k => $v) {

                        $BackupModel->deleteFrom($BackupModel->getTable())
                                ->where('id', $v['id'])->execute();

                        unlink(INSTALL_PATH . 'application/web/upload/backup/' . $v['file_name']);
                    }
                } else {
                    $file_name = "db-backup-" . $time . ".sql";
                    unlink(INSTALL_PATH . 'application/web/upload/backup/' . $file_name);
                }
            }
        }
        $this->index();
    }

}
