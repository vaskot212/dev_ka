<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzStatistic extends App {

    var $layout = 'admin';

    function beforeFilter() {

        GzObject::loadFiles('Model', 'Option');
        $OptionModel = new OptionModel();
        $this->option_arr = $OptionModel->getAllPairValues();
        $this->tpl['option_arr'] = $OptionModel->getAllPairs();
        $this->tpl['option_arr_values'] = $this->option_arr;

        $this->tpl['js_format'] = Util::getJsDateFormta($this->tpl['option_arr_values']['date_format']);
        $this->tpl['iso_format'] = Util::getISODateFormta($this->tpl['option_arr_values']['date_format']);

        date_default_timezone_set($this->tpl['option_arr_values']['timezone']);

        if (!$this->isLoged() && $_REQUEST['action'] != 'login') {
            $_SESSION['err'] = 2;
            Util::redirect(INSTALL_URL . "admin.php?controller=GzAdmin&action=login");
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

        $this->js[] = array('file' => 'application/web/plugins/tinymce/js/tinymce/tinymce.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/pages/GzStatistic.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }
    
    function booking() {
        GzObject::loadFiles('Model', array('Booking'));
        $BookingModel = new BookingModel();

        $arr = array();
        $this->tpl['month_chart'] = array();

        $where = '';

        if (!empty($_POST['date_range'])) {

            $opts = array();

            $date = explode('-', $_POST['date_range']);

            if (!empty($date['0']) && !empty($date['1'])) {

                $from = strtotime(urldecode($date['0']));
                $to = strtotime(urldecode($date['1']));
            }
            $days_range = ($to - $from) / 86400;

            if ($days_range <= 60) {

                for ($i = $from; $i <= $to; $i = strtotime('+1 days', $i)) {

                    $from_timestamp = $i;
                    $to_timestamp = strtotime('+1 days', $i);

                    $sql = "SELECT count(id) as count FROM " . $BookingModel->getTable() . " WHERE date BETWEEN " . $from_timestamp . "  AND " . $to_timestamp . " " . $where . " ";

                    $arr = $BookingModel->execute($sql);

                    $this->tpl['month_chart'][date('d', $i)] = $arr[0];
                }
            } else {
                for ($i = $from; $i <= $to; $i = strtotime('+1 month', $i)) {

                    $from_timestamp = $from;
                    $to_timestamp = strtotime('+1 month', $i);

                    $sql = "SELECT count(id) as count FROM " . $BookingModel->getTable() . " WHERE date BETWEEN " . $from_timestamp . "  AND " . $to_timestamp . " " . $where . " ";

                    $arr = $BookingModel->execute($sql);

                    $this->tpl['month_chart'][date('M', $i)] = $arr[0];
                }
            }
        } else {

            for ($i = (date('n') - 11); $i <= date('n'); $i++) {

                $from_timestamp = mktime(0, 0, 0, $i, 1, date('Y'));
                $to_timestamp = mktime(0, 0, 0, $i + 1, 0, date('Y'));

                $sql = "SELECT count(id) as count FROM " . $BookingModel->getTable() . " WHERE date BETWEEN " . $from_timestamp . "  AND " . $to_timestamp . " " . $where . " ";

                $arr = $BookingModel->execute($sql);

                $this->tpl['month_chart'][date('M', mktime(0, 0, 0, $i, 1, date('Y')))] = $arr[0];
            }
        }
    }

    function cars() {
        GzObject::loadFiles('Model', array('Booking', 'Car'));
        $BookingModel = new BookingModel();
        $CarModel = new CarModel();

        $this->tpl['cars'] = $CarModel->getI18nAll();

        $arr = array();
        $this->tpl['month_chart'] = array();

        $where = '';

        if (!empty($_POST['date_range'])) {

            $opts = array();

            $date = explode(' - ', $_POST['date_range']);
            if (!empty($date['0']) && !empty($date['1'])) {

                $from = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $date['0']);
                $to = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $date['1']);
            }

        } else {
            $opts = array();

            $from = mktime(0, 0, 0, (date('n') - 11), 0, date('Y'));
            $to = mktime(0, 0, 0, date('n') + 1, 1, date('Y'));

            $_POST['date_range'] = date($this->tpl['option_arr_values']['date_format'], $from) . ' - ' . date($this->tpl['option_arr_values']['date_format'], $to);
        }
        foreach ($this->tpl['cars'] as $key => $value) {

            $where = "car_id = '" . $value['id'] . "'";

            $sql = "SELECT count(id) as count FROM " . $BookingModel->getTable() . " WHERE date BETWEEN " . $from . "  AND " . $to . " AND " . $where . " ";

            $arr = $BookingModel->execute($sql);

            $k = $value['i18n'][$this->tpl['default_language']['id']]['make'] . ' ' . $value['i18n'][$this->tpl['default_language']['id']]['model'];

            $this->tpl['month_chart'][$k] = $arr[0];
        }
    }
    
    function availability(){
        require_once APP_PATH . 'helpers/Calendar/GzCalendarClass.php';

        $this->tpl['calendar'] = new GzCalendarClass();
    }
    
    function get_summary() {
        $this->isAjax = true;
        require_once APP_PATH . 'helpers/Calendar/GzCalendarClass.php';

        $this->tpl['calendar'] = new GzCalendarClass();
    }
}
