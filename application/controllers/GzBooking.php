<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzBooking extends App {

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

        if (!empty($_GET['ibs'])) {

            $id = $_GET['ibs'];
            $id = base64_decode($id);

            $id = explode('=', $id);
            $id = explode('/', $id[1]);
        }

        if (!$this->isLoged() && @$_REQUEST['action'] != 'login' && $id[1] != 'not_login' && @$_REQUEST['action'] != 'send') {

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

        $this->js[] = array('file' => 'application/web/plugins/tinymce/js/tinymce/tinymce.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/pages/GzBooking.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('Car', 'Location', 'Booking'));
        $BookingModel = new BookingModel();
        $CarModel = new CarModel();
        $LocationModel = new LocationModel();

        $opts = array();

        if (!empty($_REQUEST['search'])) {
            $_REQUEST['search'] = rtrim(filter_var($_REQUEST['search'], FILTER_SANITIZE_STRING));
            $opts["(`email` LIKE '%" . $_REQUEST['search'] . "%' OR `country` LIKE '%" . $_REQUEST['search'] . "%'  OR `phone` LIKE '%" . $_REQUEST['search'] . "%' OR `first_name` LIKE '%" . $_REQUEST['search'] . "%' OR `second_name` LIKE '%" . $_REQUEST['search'] . "%') AND 1 > :search"] = array(':search' => 0);
        }

        if (!empty($_REQUEST['car_id'])) {
            $opts["car_id = :car_id"] = array(':car_id' => $_REQUEST['car_id']);
        }

        if (!empty($_REQUEST['pickup_location_id'])) {
            $opts["pickup_location_id = :pickup_location_id"] = array(':pickup_location_id' => $_REQUEST['pickup_location_id']);
        }

        if (!empty($_REQUEST['status'])) {
            $opts["status = :status"] = array(':status' => $_REQUEST['status']);
        }

        if (!empty($_REQUEST['booking_number'])) {
            $opts["booking_number = :booking_number"] = array(':booking_number' => $_REQUEST['booking_number']);
        }

        if (!empty($_REQUEST['email'])) {
            $opts["email = :email"] = array(':email' => $_REQUEST['email']);
        }

        if (!empty($_POST['date_range'])) {

            $_POST['date_range'] = str_replace(' - ', '|', $_POST['date_range']);
            $date = explode('|', $_POST['date_range']);

            if (!empty($date['0']) && !empty($date['1'])) {

                $start = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $date['0']);
                $end = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $date['1']);

                $opts['(start_time BETWEEN :start AND :end OR end_time BETWEEN :start AND :end OR (start_time >= :start AND end_time <= :end))'] = array(':start' => $start, ':end' => $end);
            }
        }

        $count = $BookingModel->getCount($opts);

        $column = array();
        $column = ' id DESC';
        if (!empty($_REQUEST['orderBy'])) {
            $column = $_REQUEST['orderBy'] . ' ' . $_REQUEST['direction'];
        }

        $page = isset($_REQUEST['page']) && (int) $_REQUEST['page'] > 0 ? intval($_REQUEST['page']) : 1;
        $row_count = (!empty($_REQUEST['page_count'])) ? $_REQUEST['page_count'] : 100;
        $pages = ceil($count / $row_count);
        $offset = ((int) $page - 1) * $row_count;

        $this->tpl['arr'] = $BookingModel->getAll($opts, $column, $offset . ',' . $row_count);

        foreach ($this->tpl['arr'] as $key => $value) {
            $this->tpl['arr'][$key]['car'] = $CarModel->getI18n($value['car_id']);
            $this->tpl['arr'][$key]['pickup_location'] = $LocationModel->getI18n($value['pickup_location_id']);
            $this->tpl['arr'][$key]['return_location'] = $LocationModel->getI18n($value['return_location_id']);
        }
        $this->tpl['paginator'] = array('pages' => $pages);

        $opts = array();
        $this->tpl['cars'] = $CarModel->getI18nAll($opts);
    }

    function create() {
        GzObject::loadFiles('Model', array('Type', 'Car', 'Location', 'Booking', 'BookingExtra', 'CarExtra', 'Extra', 'CarPrice'));
        $TypeModel = new TypeModel();
        $CarModel = new CarModel();
        $LocationModel = new LocationModel();
        $BookingModel = new BookingModel();
        $BookingExtraModel = new BookingExtraModel();

        if (!empty($_POST['create_booking'])) {

            $data = array();
            $data['booking_number'] = time();

            $car = $CarModel->get($_POST['car_id']);

            $params = array();

            $start_date = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['start_time']);
            $end_date = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['end_time']);

            $params['start_date'] = strtotime(date('Y-m-d', $start_date));
            $params['end_date'] = strtotime(date('Y-m-d', $end_date));
            $params['pickup_mileage'] = $car['mileage'];

            $pickup_arr = explode(' ', $_POST['start_time']);
            $return_arr = explode(' ', $_POST['end_time']);

            $params['pickup_time'] = $pickup_arr['1'];
            $params['return_time'] = $return_arr['1'];

            $params['carResult'] = $_POST['price_id'];
            $params['pickup_id'] = $_POST['pickup_location_id'];
            $params['pickup_location'] = $_POST['pickup_location_id'];
            $params['return_location'] = $_POST['return_location_id'];
            $params['return_id'] = $_POST['return_location_id'];
            $prices = $this->calclateBookingPrice(array_merge($params, $_POST));

            $data['car_price'] = $prices['car_price'];
            $data['amount'] = ($prices['deposit'] > 0) ? $prices['deposit'] : $prices['total'];
            $data['amount'] = number_format($data['amount'], 2, '.', '');
            $data['total'] = $prices['total'];
            $data['tax'] = $prices['tax'];
            $data['age_tax'] = $prices['age_tax'];
            $data['discount'] = $prices['discount'];
            $data['deposit'] = $prices['deposit'];
            $data['extra_price'] = $prices['extra_price'];
            $data['price_for_extra_hours'] = $prices['price_for_extra_hours'];
            $data['price_for_extra_mileage'] = $prices['price_for_extra_mileage'];
            $data['extra_mileage'] = $prices['extra_mileage'];
            $data['extra_hours'] = $prices['extra_hours'];
            $data['pickup_date'] = $params['start_date'];
            $data['pickup_hour'] = date('H', $start_date);
            $data['pickup_minutes'] = date('i', $start_date);
            $data['return_date'] = $params['end_date'];
            $data['return_hour'] = date('H', $end_date);
            $data['return_minutes'] = date('i', $end_date);
            $data['start_time'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['start_time']);
            $data['end_time'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['end_time']);
            $data['return_datetime'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['return_datetime']);
            $data['date'] = strtotime(date("Y-m-d"));
            $data['pickup_mileage'] = $car['mileage'];
            $data['language'] = $this->tpl['default_language']['id'];

            $id = $BookingModel->save(array_merge($_POST, $data));

            $extra_prices = $this->calclateExtraPrices(array_merge($params, $_POST), $prices['car_price'], $this->tpl['option_arr_values']);

            if (!empty($id)) {

                $extra_arr = $_POST['extra_id'];

                foreach ($extra_arr as $key => $value) {
                    $data = array();
                    $data['booking_id'] = $id;
                    $data['extra_id'] = $value;
                    $data['price'] = $extra_prices[$value];

                    $BookingExtraModel->save($data);
                }
            } elseif (!empty($id)) {
                $_SESSION['status'] = '10';
            } else {
                $_SESSION['err'] = '11';
            }

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzBooking&action=index");
        }
        $opts = array();
        $this->tpl['location'] = $LocationModel->getI18nAll($opts);

        $opts = array();
        $this->tpl['types'] = $TypeModel->getI18nAll($opts);

        $opts = array();
        $this->tpl['cars'] = $CarModel->getI18nAll($opts);
    }

    function getCar() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Car', 'Booking'));
        $BookingModel = new BookingModel();
        $CarModel = new CarModel();

        $opts = array();

        $params = $_POST;

        $start_date = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['start_time']);
        $end_date = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['end_time']);

        if ($this->tpl['option_arr_values']['available_cars'] == 2) {

            if (!empty($_POST['id'])) {
                $sql = "SELECT car_id FROM `" . $BookingModel->getTable() . "` as `t1`
                WHERE ((`t1`.`start_time` BETWEEN '" . $start_date . "' AND '" . $end_date . "') 
                OR (`t1`.`end_time` BETWEEN '" . $start_date . "' AND '" . $end_date . "')
                OR (`t1`.`start_time` <= '" . $start_date . "' AND `t1`.`end_time`>= '" . $end_date . "'))
                AND `t1`.`id` != '" . $_POST['id'] . "'
                ";
            } else {
                $sql = "SELECT car_id FROM `" . $BookingModel->getTable() . "` as `t1`
                WHERE (`t1`.`start_time` BETWEEN '" . $start_date . "' AND '" . $end_date . "') 
                OR (`t1`.`end_time` BETWEEN '" . $start_date . "' AND '" . $end_date . "')
                OR (`t1`.`start_time` <= '" . $start_date . "' AND `t1`.`end_time`>= '" . $end_date . "')
                ";
            }
            $bookings = $BookingModel->execute($sql);

            $ids = array();

            foreach ($bookings as $k => $v) {

                $ids[$v['car_id']] = $v['car_id'];
            }

            if (!empty($ids)) {
                $opts["id NOT IN ('" . implode("','", $ids) . "') AND 1>:int"] = array(':int' => 0);
            }
        }

        $opts['type_id = :type_id'] = array(':type_id' => $_POST['type_id']);


        $this->tpl['cars'] = $CarModel->getI18nAll($opts);
    }

    function getCarPrices() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Package', 'PackageCar'));
        $PackageCarModel = new PackageCarModel();
        $PackageModel = new PackageModel();

        $opts = array();
        $opts['car_id'] = $_POST['car_id'];
        $arr = $PackageCarModel->getAll($opts);

        $package_id = array();

        foreach ($arr as $key => $value) {
            $package_id[$value['package_id']] = $value['package_id'];
        }

        $this->tpl['packages'] = array();

        if ($package_id) {
            $opts = array();
            $opts["id"] = $package_id;
            $this->tpl['packages'] = $PackageModel->getAll($opts);
        }
    }

    function delete() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Booking', 'BookingExtra'));
        $BookingModel = new BookingModel();
        $BookingExtraModel = new BookingExtraModel();

        if (!empty($_POST['id']) && $this->isAdmin()) {

            $id = $_POST['id'];

            $BookingModel->deleteFrom($BookingModel->getTable())
                    ->where('id', $id)->execute();

            $BookingExtraModel->deleteFrom($BookingExtraModel->getTable())
                    ->where('booking_id', $id)->execute();
        }

        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('Booking', 'BookingExtra'));

        $BookingModel = new BookingModel();
        $BookingExtraModel = new BookingExtraModel();

        if (!empty($_POST['mark']) && $this->isAdmin()) {

            $BookingModel->deleteFrom($BookingModel->getTable())
                    ->where('id', $_POST['mark'])->execute();

            $BookingExtraModel->deleteFrom($BookingExtraModel->getTable())
                    ->where('booking_id', $_POST['mark'])->execute();
        }

        $this->index();
    }

    function edit() {
        GzObject::loadFiles('Model', array('ExtraPrice', 'Type', 'Car', 'Location', 'Booking', 'BookingExtra', 'CarExtra', 'Extra', 'CarPrice', 'Package', 'PackageCar'));
        $TypeModel = new TypeModel();
        $CarModel = new CarModel();
        $LocationModel = new LocationModel();
        $BookingModel = new BookingModel();
        $BookingExtraModel = new BookingExtraModel();
        $CarExtraModel = new CarExtraModel();
        $ExtraModel = new ExtraModel();
        $CarPriceModel = new CarPriceModel();
        $ExtraPriceModel = new ExtraPriceModel();
        $PackageModel = new PackageModel();
        $PackageCarModel = new PackageCarModel();

        if (!empty($_POST['edit_booking'])) {

            $id = $_POST['id'];

            $data = array();

            $booking = $BookingModel->get($_POST['id']);

            $params = array();

            $start_date = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['start_time']);
            $end_date = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['end_time']);

            $params['start_date'] = strtotime(date('Y-m-d', $start_date));
            $params['end_date'] = strtotime(date('Y-m-d', $end_date));
            $params['pickup_mileage'] = $booking['pickup_mileage'];

            $pickup_arr = explode(' ', $_POST['start_time']);
            $return_arr = explode(' ', $_POST['end_time']);

            $params['pickup_time'] = $pickup_arr['1'];
            $params['return_time'] = $return_arr['1'];

            $params['carResult'] = $_POST['price_id'];

            $params['pickup_id'] = $_POST['pickup_location_id'];
            $params['return_id'] = $_POST['return_location_id'];
            $params['pickup_location'] = $_POST['pickup_location_id'];
            $params['return_location'] = $_POST['return_location_id'];
            $prices = $this->calclateBookingPrice(array_merge($params, $_POST));

            $data['car_price'] = $prices['car_price'];
            $data['amount'] = ($prices['deposit'] > 0) ? $prices['deposit'] : $prices['total'];
            $data['amount'] = number_format($data['amount'], 2, '.', '');
            $data['total'] = $prices['total'];
            $data['tax'] = $prices['tax'];
            $data['age_tax'] = $prices['age_tax'];
            $data['discount'] = $prices['discount'];
            $data['deposit'] = $prices['deposit'];
            $data['extra_price'] = $prices['extra_price'];
            $data['price_for_extra_hours'] = $prices['price_for_extra_hours'];
            $data['price_for_extra_mileage'] = $prices['price_for_extra_mileage'];
            $data['extra_mileage'] = $prices['extra_mileage'];
            $data['extra_hours'] = $prices['extra_hours'];
            $data['pickup_date'] = $params['start_date'];
            $data['pickup_hour'] = date('H', $start_date);
            $data['pickup_minutes'] = date('i', $start_date);
            $data['return_date'] = $params['end_date'];
            $data['return_hour'] = date('H', $end_date);
            $data['return_minutes'] = date('i', $end_date);

            $data['start_time'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['start_time']);
            $data['end_time'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['end_time']);

            if (!empty($_POST['return_datetime'])) {
                $data['return_datetime'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['return_datetime']);
            }

            $data['id'] = $_POST['id'];

            $BookingModel->update(array_merge($_POST, $data));

            $BookingExtraModel->deleteFrom($BookingExtraModel->getTable())
                    ->where('booking_id', $id)->execute();

            $extra_prices = $this->calclateExtraPrices(array_merge($params, $_POST), $prices['car_price'], $this->tpl['option_arr_values']);

            foreach ($_POST['extra_id'] as $key => $value) {

                $data = array();
                $data['booking_id'] = $id;
                $data['extra_id'] = $value;
                $data['price'] = $extra_prices[$value];

                if (!empty($_POST['extra_value'][$value])) {
                    $data['count'] = $_POST['extra_value'][$value];
                }
                $BookingExtraModel->save($data);
            }

            $_SESSION['status'] = '14';

            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzBooking&action=index");
        } else {

            $opts = array();
            $opts['booking_id'] = $_GET['id'];
            $booking_extra = $BookingExtraModel->getAll($opts);

            $this->tpl['booking_extra'] = array();

            foreach ($booking_extra as $key => $value) {
                $this->tpl['booking_extra'][$value['extra_id']] = $value;
            }

            $opts = array();
            $opts['id'] = $_GET['id'];

            $this->tpl['booking'] = $BookingModel->get($opts);

            $this->tpl['booking']['start_date_time'] = date($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $this->tpl['booking']['start_time']);
            $this->tpl['booking']['end_date_time'] = date($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $this->tpl['booking']['end_time']);

            $opts = array();
            $this->tpl['location'] = $LocationModel->getI18nAll($opts);

            $opts = array();
            $this->tpl['types'] = $TypeModel->getI18nAll($opts);

            $opts = array();
            $this->tpl['cars'] = $CarModel->getI18nAll($opts);

            $opts = array();
            $opts['car_id'] = $this->tpl['booking']['car_id'];
            $arr = $CarExtraModel->getAll($opts);

            $opts = array();

            foreach ($arr as $key => $value) {
                $opts['id'][$key] = $value['extra_id'];
            }
            $this->tpl['extras'] = $ExtraModel->getI18nAll($opts);

            $this->tpl['car'] = $CarModel->get($this->tpl['booking']['car_id']);

            $opts = array();
            $opts['car_id'] = $this->tpl['booking']['car_id'];
            $this->tpl['prices_arr'] = $CarPriceModel->getI18nAll($opts);

            $opts = array();
            $opts['car_id'] = $this->tpl['booking']['car_id'];
            $arr = $PackageCarModel->getAll($opts);

            $package_id = array();

            foreach ($arr as $key => $value) {
                $package_id[$value['package_id']] = $value['package_id'];
            }

            $this->tpl['packages'] = array();

            if ($package_id) {
                $opts = array();
                $opts["id"] = $package_id;
                $this->tpl['packages'] = $PackageModel->getAll($opts);
            }
        }
    }

    function getExtra() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Booking', 'BookingExtra', 'CarExtra', 'Extra'));
        $BookingExtraModel = new BookingExtraModel();
        $CarExtraModel = new CarExtraModel();
        $ExtraModel = new ExtraModel();
        $BookingModel = new BookingModel();

        $opts = array();
        if (!empty($_POST['booking_id'])) {
            $opts['id'] = $_POST['booking_id'];
            $this->tpl['booking'] = $BookingModel->get($opts);
        } else {
            $this->tpl['booking'] = array();
        }
        $opts = array();
        $opts['booking_id'] = @$_POST['booking_id'];
        $booking_extra = $BookingExtraModel->getAll($opts);

        $this->tpl['booking_extra'] = array();

        foreach ($booking_extra as $key => $value) {
            $this->tpl['booking_extra'][$value['extra_id']] = $value;
        }

        $opts = array();
        $opts['car_id'] = @$this->tpl['booking']['car_id'];
        $arr = $CarExtraModel->getAll($opts);

        $opts = array();

        foreach ($arr as $key => $value) {
            $opts['id'][$key] = $value['extra_id'];
        }
        $this->tpl['extras'] = $ExtraModel->getI18nAll($opts);
    }

    function calculatePrice() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Booking', 'Car'));
        $BookingModel = new BookingModel();
        $CarModel = new CarModel();

        if (!empty($_POST['id'])) {

            $booking = $BookingModel->get($_POST['id']);
            $pickup_mileage = $booking['pickup_mileage'];
        } else {
            $car = $CarModel->get($_POST['car_id']);
            $pickup_mileage = $car['mileage'];
        }
        $params = array();

        $start_date = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['start_time']);
        $end_date = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'] . ' ' . $this->tpl['option_arr_values']['time_format'], $_POST['end_time']);

        $params['start_date'] = strtotime(date('Y-m-d', $start_date));
        $params['end_date'] = strtotime(date('Y-m-d', $end_date));
        $params['pickup_mileage'] = $pickup_mileage;

        $pickup_arr = explode(' ', $_POST['start_time']);
        $return_arr = explode(' ', $_POST['end_time']);

        $params['pickup_time'] = $pickup_arr['1'];
        $params['return_time'] = $return_arr['1'];

        $params['carResult'] = $_POST['price_id'];

        $params['pickup_id'] = $_POST['pickup_location_id'];
        $params['pickup_location'] = $_POST['pickup_location_id'];
        $params['return_location'] = $_POST['return_location_id'];
        $params['return_id'] = $_POST['return_location_id'];
        $params['return_to_pickup_location'] = ($_POST['pickup_location_id'] == $_POST['return_location_id']) ? '1' : '0';

        $price = $this->calclateBookingPrice(array_merge($params, $_POST));

        header("Content-Type: application/json", true);
        echo json_encode($price);
    }

    function send() {
        $id = $_GET['id'];

        GzObject::loadFiles('Model', array('Option', 'Booking', 'Field'));
        $OptionModel = new OptionModel();
        $BookingModel = new BookingModel();
        $FieldModel = new FieldModel();
        $option_arr = $OptionModel->getAllPairValues();

        $opts = array();
        $opts['booking_id'] = $id;
        $booking_details = $BookingModel->getBookingDetails($id);

        $i18n = $FieldModel->getI18n(null, $OptionModel->getTable());

        if (!empty($booking_details['language'])) {
            $lang_id = $booking_details['language'];
        } else {
            $lang_id = 3;
        }
        if (!empty($_POST['send_email'])) {

            require_once APP_PATH . '/helpers/PHPMailer_5.2.4/class.phpmailer.php';

            if ($booking_details['status'] == 'confirmed') {

                $_POST['message'] .= "<img border='0' src='" . INSTALL_URL . "load.php?controller=GzFront&action=confirm_mail&id=" . $booking_details['id'] . "' width='1' height='1' alt='image for email' >";
            }

            try {
                $mail = new PHPMailer(true); //New instance, with exceptions enabled
                $mail->CharSet = "UTF-8";
                //$mail->IsSendmail();  // tell the class to use Sendmail

                if ($option_arr['send_email'] == 'smtp') {
                    $mail->IsSMTP();
                    $mail->SMTPDebug = 2;
                    $mail->SMTPAuth = true;
                    $mail->SMTPSecure = 'tls';
                    $mail->Host = $option_arr['smtp_host']; // sets the SMTP server
                    $mail->Port = $option_arr['smtp_port'];                    // set the SMTP port for the GMAIL server
                    $mail->Username = $option_arr['smtp_user']; // SMTP account username
                    $mail->Password = $option_arr['smtp_pass'];
                }

                $mail->AddReplyTo($option_arr['notify_email'], "Admin");
                $mail->From = $option_arr['notify_email'];
                $mail->FromName = $option_arr['notify_email'];
                $mail->AddAddress($booking_details['email']);
                $mail->Subject = $_POST['subject'];
                $mail->AltBody = "To view the message, please use an HTML compatible email viewer!"; // optional, comment out and test
                $mail->WordWrap = 80; // set word wrap
                $mail->MsgHTML($_POST['message']);

                $mail->IsHTML(true); // send as HTML
                $mail->Send();
            } catch (phpmailerException $e) {
                //echo $e->errorMessage();   die();
            }

            $_SESSION['status'] = '28';

            Util::redirect(INSTALL_URL . 'admin.php?controller=GzBooking&action=send&id=' . $id);
        } else {

            $replacement = array();
            $replacement['booking_number'] = $booking_details['booking_number'];
            $replacement['title'] = $booking_details['title'];
            $replacement['first_name'] = $booking_details['first_name'];
            $replacement['second_name'] = $booking_details['second_name'];
            $replacement['phone'] = $booking_details['phone'];
            $replacement['email'] = $booking_details['email'];
            $replacement['company'] = $booking_details['company'];
            $replacement['address_1'] = $booking_details['address_1'];
            $replacement['address_2'] = $booking_details['address_2'];
            $replacement['city'] = $booking_details['city'];
            $replacement['state'] = $booking_details['state'];
            $replacement['zip'] = $booking_details['zip'];
            $replacement['country'] = $booking_details['country'];
            $replacement['male'] = $booking_details['male'];
            $replacement['additional'] = $booking_details['additional'];
            $payment_method_arr = __('payment_method_arr');
            $replacement['payment_method'] = $payment_method_arr[$booking_details['payment_method']];
            $replacement['deposit'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['deposit']);
            $replacement['tax'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['tax']);
            $replacement['age_tax'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['age_tax']);
            $replacement['car_price'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['car_price']);
            $replacement['extra_price'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['extra_price']);
            $replacement['total'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['total']);
            $replacement['discount'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['discount']);
            $replacement['pickupDateTime'] = $booking_details['pickupDateTime'];
            $replacement['returnDateTime'] = $booking_details['returnDateTime'];
            $replacement['created'] = $booking_details['created'];
            $replacement['promo_code'] = $booking_details['promo_code'];
            $replacement['pickup_location'] = $booking_details['pickup_location'];
            $replacement['return_location'] = $booking_details['return_location'];
            $replacement['extras'] = implode('<br> ', $booking_details['extras']);
            $replacement['make'] = $booking_details['make'];
            $replacement['model'] = $booking_details['model'];
            $replacement['year'] = $booking_details['year'];
            $replacement['mileage'] = $booking_details['mileage'];
            $replacement['fuel'] = $booking_details['fuel'];
            $replacement['passengers'] = $booking_details['passengers'];
            $replacement['bags'] = $booking_details['bags'];
            $replacement['doors'] = $booking_details['doors'];
            $replacement['transmission'] = $booking_details['transmission'];
            $replacement['rental_days'] = $booking_details['rental_days'];
            $replacement['car_type'] = $booking_details['car_type'];
            $replacement['cancel_button'] = '';
            $replacement['confirm_button'] = '';
            $replacement['package'] = $booking_details['package'];
            $replacement['waiver'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['waiver']);
            $replacement['package_price'] = Util::currenctFormat($this->tpl['option_arr_values']['currency'], $booking_details['package_price']);

            $replacement['included_rate'] = $booking_details['included_rate'];

            $replacement['meeting_place_name'] = $booking_details['meeting_place_name'];

            $location_type_arr = __('location_type_arr');

            if (!empty($booking_details['location_type']) && ($booking_details['location_type'] == 'office' || $booking_details['location_type'] == 'meet_and_deliver' || $booking_details['location_type'] == 'other')) {
                $replacement['location_type_label'] = '';
                $replacement['location_type'] = '';
                $replacement['hotel_name'] = '';
                $replacement['vessel_name'] = '';
                $replacement['flight_number'] = '';
            } elseif (!empty($booking_details['location_type']) && $booking_details['location_type'] == 'hotel') {
                //$replacement['location_type_label'] = $location_type_arr[$booking_details['location_type']];
                $replacement['location_type_label'] = __('hotel_name');
                $replacement['location_type'] = $booking_details['hotel_name'];
                $replacement['hotel_name'] = $booking_details['hotel_name'];
                $replacement['vessel_name'] = '';
                $replacement['flight_number'] = '';
            } elseif (!empty($booking_details['location_type']) && $booking_details['location_type'] == 'port') {
                //$replacement['location_type_label'] = $location_type_arr[$booking_details['location_type']];
                $replacement['location_type_label'] = __('vessel_name');
                $replacement['location_type'] = $booking_details['vessel_name'];
                $replacement['vessel_name'] = $booking_details['vessel_name'];
                $replacement['hotel_name'] = '';
                $replacement['flight_number'] = '';
            } elseif (!empty($booking_details['location_type']) && $booking_details['location_type'] == 'airport') {
                //$replacement['location_type_label'] = $location_type_arr[$booking_details['location_type']];
                $replacement['location_type_label'] = __('flight_number');
                $replacement['location_type'] = $booking_details['flight_number'];
                $replacement['flight_number'] = $booking_details['flight_number'];
                $replacement['hotel_name'] = '';
                $replacement['vessel_name'] = '';
            }

            switch ($booking_details['status']) {
                case 'pending':
                    $message = Util::replaceToken($i18n[$lang_id]['client_create_email_booking'], $replacement);
                    $subjetc = Util::replaceToken($i18n[$lang_id]['client_create_subject_booking'], $replacement);
                    break;
                case 'confirmed':
                    $message = Util::replaceToken($i18n[$lang_id]['client_confirmation_email_booking'], $replacement);
                    $subjetc = Util::replaceToken($i18n[$lang_id]['client_confirmation_subject_booking'], $replacement);
                    break;
                case 'cancelled':
                    $message = Util::replaceToken($i18n[$lang_id]['client_cancellation_email_booking'], $replacement);
                    $subjetc = Util::replaceToken($i18n[$lang_id]['client_cancellation_subject_booking'], $replacement);
                    break;
                case 'newoffer':
                    $message = Util::replaceToken($i18n[$lang_id]['client_create_email_booking'], $replacement);
                    $subjetc = Util::replaceToken($i18n[$lang_id]['client_create_subject_booking'], $replacement);
                    break;
				case 'no_availability':
                    $message = Util::replaceToken($i18n[$lang_id]['client_create_email_booking'], $replacement);
                    $subjetc = Util::replaceToken($i18n[$lang_id]['client_create_subject_booking'], $replacement);
                    break;
					case 'completed':
                    $message = Util::replaceToken($i18n[$lang_id]['client_completed_email_booking'], $replacement);
                    $subjetc = Util::replaceToken($i18n[$lang_id]['client_completed_subject_booking'], $replacement);
                    break;
					case 'declined_offer':
                    $message = Util::replaceToken($i18n[$lang_id]['client_completed_email_booking'], $replacement);
                    $subjetc = Util::replaceToken($i18n[$lang_id]['client_completed_subject_booking'], $replacement);
                    break;
				case 'double':
                    $message = Util::replaceToken($i18n[$lang_id]['client_completed_email_booking'], $replacement);
                    $subjetc = Util::replaceToken($i18n[$lang_id]['client_completed_subject_booking'], $replacement);
                    break;
            }

            $this->tpl['message'] = $message;
            $this->tpl['subjetc'] = $subjetc;
        }
    }

    function ajax_archive() {
        $this->isAjax = TRUE;
        $this->index();
    }

    function ajax_page() {
        $this->isAjax = TRUE;
        $this->index();
    }

    function type_of_location() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('Location'));
        $LocationModel = new LocationModel();

        $this->tpl['pickup_location'] = $LocationModel->get($_POST['id']);
    }

    function cbs() {
        GzObject::loadFiles('Model', array('Booking', 'Field'));
        $BookingModel = new BookingModel();
        $FieldModel = new FieldModel();

        $id = $_GET['ibs'];
        $id = base64_decode($id);

        $id = explode('=', $id);
        $id = explode('/', $id[1]);

        $data = array();
        $data['id'] = $id[0];
        $data['status'] = 'confirmed';
        $BookingModel->update($data);
        Util::redirect(INSTALL_URL . 'admin.php?controller=GzBooking&action=send&id=' . $id[0]);
    }

    function cabs() {
        GzObject::loadFiles('Model', array('Booking', 'Field'));
        $BookingModel = new BookingModel();
        $FieldModel = new FieldModel();

        $id = $_GET['ibs'];
        $id = base64_decode($id);

        $id = explode('=', $id);
        $id = explode('/', $id[1]);

        $data = array();
        $data['id'] = $id[0];
        $data['status'] = 'cancelled';
        $BookingModel->update($data);
        Util::redirect(INSTALL_URL . 'admin.php?controller=GzBooking&action=send&id=' . $id[0]);
    }

    function filter() {
        $this->isAjax = true;

        $this->index();
    }

}

?>
