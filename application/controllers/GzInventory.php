<?php
require_once CONTROLLERS_PATH . 'App.php';

class GzInventory extends App {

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
        $this->css[] = array('file' => 'application/web/admin/css/vendor/fullcalendar.min.css', 'path' => '');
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
        $this->js[] = array('file' => 'application/web/admin/js/vendor/fullcalendar.min.js', 'path' => '');

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzInventory.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        GzObject::loadFiles('Model', array('Type', 'Car', 'Field', 'Location', 'CarGallery', 'CarPrice'));
        $LocationModel = new LocationModel();
        $TypeModel = new TypeModel();
        $CarModel = new CarModel();
        $CarGalleryModel = new CarGalleryModel();

        $opts = array();
        $column = 'sort_by';
        $this->tpl['cars'] = $CarModel->getI18nAll($opts, $column);

        foreach ($this->tpl['cars'] as $key => $value) {

            $this->tpl['cars'][$key] = $value;

            $opsts = array();
            $opsts['id'] = $value['type_id'];
            $this->tpl['type'] = $TypeModel->getI18n($opsts);
            $opsts = array();
            $opsts['id'] = $value['default_location'];
            $this->tpl['location'] = $LocationModel->getI18n($opsts);

            $opsts = array();
            $opsts['car_id'] = $value['id'];

            $this->tpl['cargallery'] = $CarGalleryModel->getAll($opsts);
            $this->tpl['cars'][$key]['type'] = $this->tpl['type'];
            $this->tpl['cars'][$key]['location'] = $this->tpl['location'];
            $this->tpl['cars'][$key]['cargallery'] = $this->tpl['cargallery'];
        }
    }

    function create() {
        GzObject::loadFiles('Model', array('Attribute', 'Type', 'Car', 'Field', 'Location', 'CarLocation', 'CarHidden'));
        $AttributeModel = new AttributeModel();
        $LocationModel = new LocationModel();
        $TypeModel = new TypeModel();
        $CarModel = new CarModel();
        $CarLocationModel = new CarLocationModel();
        $CarHiddenModel = new CarHiddenModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['create'])) {

            $data = array();

		// default γλώσσα για βασικά πεδία
		$defaultLangId = $this->tpl['default_language']['id'];

		$data['make']        = $_POST['make'][$defaultLangId] ?? '';
		$data['model']       = $_POST['model'][$defaultLangId] ?? '';
		$data['description'] = $_POST['description'][$defaultLangId] ?? '';
		$data['attributes']  = serialize($_POST['attributes']);

		// SEO / Model page description για default γλώσσα
		$data['meta_title']        = isset($_POST['meta_title'][$defaultLangId]) ? $_POST['meta_title'][$defaultLangId] : '';
		$data['meta_description']  = isset($_POST['meta_description'][$defaultLangId]) ? $_POST['meta_description'][$defaultLangId] : '';
		$data['modelpage_desc']    = isset($_POST['modelpage_desc'][$defaultLangId]) ? $_POST['modelpage_desc'][$defaultLangId] : '';

		unset($_POST['attributes']);

		$_POST['html_page'] = isset($_POST['html_page']) ? (int)$_POST['html_page'] : 0;

		// engine_cc (αν υπάρχει στην φόρμα) περνάει με το $_POST
		$id = $CarModel->save(array_merge($_POST, $data));
		


            if (!empty($id)) {

		$data = array();
		$data['make']            = $_POST['make'];
		$data['model']           = $_POST['model'];
		$data['description']     = $_POST['description'];

		// νέα i18n πεδία
		$data['meta_title']       = isset($_POST['meta_title']) ? $_POST['meta_title'] : array();
		$data['meta_description'] = isset($_POST['meta_description']) ? $_POST['meta_description'] : array();
		$data['modelpage_desc']   = isset($_POST['modelpage_desc']) ? $_POST['modelpage_desc'] : array();

		$FieldModel->saveI18n($id, $data, $CarModel->getTable());


                $data = array();
                $data['sort_by'] = $id;
                $data['id'] = $id;
                $CarModel->update($data);

                foreach ($_POST['location_id'] as $value) {
                    $data = array();
                    $data['car_id'] = $id;
                    $data['location_id'] = $value;
                    $CarLocationModel->save($data);
                }

                foreach ($_POST['date_hide'] as $key => $value) {

                    $data = array();
                    $data['car_id'] = $id;
                    $data['date_hide_car'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $value);
                    $data['date_hide_car_to'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['date_hide_to'][$key]);

                    $CarHiddenModel->save($data);
                }
            } else {
                $_SESSION['err'] = '17_inv';
                Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzInventory&action=index");
            }

            require_once APP_PATH . 'helpers/uploader/class.upload.php';

            $files = array();
            foreach ($_FILES['image'] as $k => $l) {
                foreach ($l as $i => $v) {
                    // if (!array_key_exists($i, $files))
                    //  $files[$i] = array();
                    $files[$i][$k] = $v;
                }
            }
            require_once APP_PATH . 'helpers/uploader/class.upload.php';

            foreach ($files as $k => $value) {
                $handle = new \Verot\Upload\Upload($value);
                $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/thumb';
                $medium_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/medium';
                $preview_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/preview';
                $original_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/original';

                $img_name = time();

                if ($handle->uploaded) {
                    $handle->file_new_name_body = $img_name;
                    $handle->file_overwrite     = true;
                    $handle->file_auto_rename   = false;

                    $handle->image_resize   = true;
                    $handle->image_x        = 400;   // desired width
                    $handle->image_y        = null;  // DO NOT leave old y
                    $handle->image_ratio    = false; // clear general ratio
                    $handle->image_ratio_x  = false; // clear
                    $handle->image_ratio_y  = true;  // keep ratio based on width
                    // optional:
                    // $handle->image_convert = 'webp';
                    // $handle->webp_quality  = 80;
                    // $handle->image_no_enlarging = true; // if don't want upscaling
                    $handle->allowed = array('image/*');

                    $handle->process($medium_dest);


                    if ($handle->processed) {
// $handle->clean();
                    }

                    $handle->file_new_name_body = $img_name;
                    $handle->image_resize = true;
                    $handle->image_y = 800;
                    $handle->image_x = 800;
                    $handle->image_ratio = true;
                    $handle->allowed = array('image/*');
                    $handle->process($preview_dest);

                    if ($handle->processed) {
// $handle->clean();
                    }

                    $handle->file_new_name_body = $img_name;
                    $handle->image_resize = false;
                    $handle->allowed = array('image/*');
                    $handle->process($original_dest);

                    if ($handle->processed) {
// $handle->clean();
                    }

                    $handle->file_new_name_body = $img_name;
                    $handle->image_resize = true;
                    // $handle->image_y = 296;
                     $handle->image_x = 296;
                    $handle->image_ratio = true;
                    $handle->allowed = array('image/*');
                    $handle->process($thumb_dest);
                    if ($handle->processed) {

                        GzObject::loadFiles('Model', array('CarGallery'));
                        $CarGalleryModel = new CarGalleryModel();
                        $data = array();
                        $data['car_id'] = $id;
                        $data['thumb'] = $handle->file_dst_name;
                        $data['preview'] = $handle->file_dst_name;
                        $data['original'] = $handle->file_dst_name;
                        $data['medium'] = $handle->file_dst_name;
                        $data['order'] = $k;
                        $CarGalleryModel->save($data);
                        $handle->clean();
                    } else {
                        //   echo 'error : ' . $handle->error;
                    }
                }
            }

            $_SESSION['status'] = '16_inv';
            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzInventory&action=index");
        }

        $opts = array();
        $this->tpl['attributes'] = $AttributeModel->getAll($opts);

        $opts = array();
        $this->tpl['type'] = $TypeModel->getI18nAll($opts);

        $opts = array();
        $this->tpl['location'] = $LocationModel->getI18nAll($opts);
    }

    function edit() {
        GzObject::loadFiles('Model', array('Attribute','Type', 'Car', 'Field', 'Location', 'CarGallery', 'CarPrice', 'CarLocation', 'CarHidden'));
        $AttributeModel = new AttributeModel();
        $LocationModel = new LocationModel();
        $TypeModel = new TypeModel();
        $CarModel = new CarModel();
        $FieldModel = new FieldModel();
        $CarHiddenModel = new CarHiddenModel();
        $CarPriceModel = new CarPriceModel();
        $CarGalleryModel = new CarGalleryModel();
        $CarLocationModel = new CarLocationModel();

        if (!empty($_POST['edit'])) {

            $id = $_POST['id'];

			$data = array();

			$defaultLangId = $this->tpl['default_language']['id'];

			$data['make']        = $_POST['make'][$defaultLangId] ?? '';
			$data['model']       = $_POST['model'][$defaultLangId] ?? '';
			$data['description'] = $_POST['description'][$defaultLangId] ?? '';
			$data['attributes']  = serialize($_POST['attributes']);

			// SEO / model page για default γλώσσα
			$data['meta_title']        = isset($_POST['meta_title'][$defaultLangId]) ? $_POST['meta_title'][$defaultLangId] : '';
			$data['meta_description']  = isset($_POST['meta_description'][$defaultLangId]) ? $_POST['meta_description'][$defaultLangId] : '';
			$data['modelpage_desc']    = isset($_POST['modelpage_desc'][$defaultLangId]) ? $_POST['modelpage_desc'][$defaultLangId] : '';

			unset($_POST['attributes']);

			$_POST['html_page'] = (isset($_POST['html_page']) && (int)$_POST['html_page'] === 1) ? 1 : 0;

			// engine_cc (αν υπάρχει) πάει στο $_POST και αποθηκεύεται κανονικά
			$CarModel->update(array_merge($data, $_POST));



            $FieldModel->deleteFrom($FieldModel->getTable())
        ->where('table_name', $CarModel->getTable())
        ->where('in_id', $_POST['id'])->execute();

		$data = array();
		$data['make']            = $_POST['make'];
		$data['model']           = $_POST['model'];
		$data['description']     = $_POST['description'];

		$data['meta_title']       = isset($_POST['meta_title']) ? $_POST['meta_title'] : array();
		$data['meta_description'] = isset($_POST['meta_description']) ? $_POST['meta_description'] : array();
		$data['modelpage_desc']   = isset($_POST['modelpage_desc']) ? $_POST['modelpage_desc'] : array();

		$FieldModel->saveI18n($id, $data, $CarModel->getTable());


            $CarLocationModel->deleteFrom($CarLocationModel->getTable())
                    ->where('car_id', $_POST['id'])->execute();

            if(!empty($_POST['location_id'])){

                foreach ($_POST['location_id'] as $value) {
                    $data = array();
                    $data['car_id'] = $_POST['id'];
                    $data['location_id'] = $value;
                    $CarLocationModel->save($data);
                }
            }

            $CarHiddenModel->deleteFrom($CarHiddenModel->getTable())
                    ->where('car_id', $_POST['id'])->execute();

            foreach ($_POST['date_hide'] as $key => $value) {

                $data = array();
                $data['car_id'] = $_POST['id'];
                $data['date_hide_car'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $value);
                $data['date_hide_car_to'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $_POST['date_hide_to'][$key]);

                $CarHiddenModel->save($data);
            }

            if(!empty($_FILES['image'])){

                $files = array();

                foreach ($_FILES['image'] as $k => $l) {
                    foreach ($l as $i => $v) {
                        $files[$i][$k] = $v;
                    }
                }

                require_once APP_PATH . 'helpers/uploader/class.upload.php';

                foreach ($files as $k => $value) {
                    $handle = new \Verot\Upload\Upload($value);
                    $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/thumb';
                    $medium_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/medium';
                    $preview_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/preview';
                    $original_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/original';

                    $img_name = time();

                    if ($handle->uploaded) {
                        $handle->file_new_name_body = $img_name;
                        $handle->file_overwrite     = true;
                        $handle->file_auto_rename   = false;

                        $handle->image_resize   = true;
                        $handle->image_x        = 400;   // desired width
                        $handle->image_y        = null;  // DO NOT leave old y
                        $handle->image_ratio    = false; // clear general ratio
                        $handle->image_ratio_x  = false; // clear
                        $handle->image_ratio_y  = true;  // keep ratio based on width
                        // optional:
                        // $handle->image_convert = 'webp';
                        // $handle->webp_quality  = 80;
                        // $handle->image_no_enlarging = true; // if don't want upscaling
                        $handle->allowed = array('image/*');

                        $handle->process($medium_dest);


                        if ($handle->processed) {
    // $handle->clean();
                        }

                        $handle->file_new_name_body = $img_name;
                        $handle->image_resize = true;
                        $handle->image_y = 800;
                        $handle->image_x = 800;
                        $handle->image_ratio = true;
                        //$handle->allowed = array('image/*');
                        $handle->process($preview_dest);

                        if ($handle->processed) {
    // $handle->clean();
                        }

                        $handle->file_new_name_body = $img_name;
                        $handle->image_resize = false;
                        //$handle->allowed = array('image/*');
                        $handle->process($original_dest);

                        if ($handle->processed) {
    // $handle->clean();
                        }

                        $handle->file_new_name_body = $img_name;
                        $handle->image_resize = true;
                        $handle->image_ratio_y = true;

                        // $handle->image_ratio_crop = true;
                        // $handle->image_y = 296;
                        $handle->image_x = 296;
                        $handle->allowed = array('image/*');
                        $handle->process($thumb_dest);

                        if ($handle->processed) {

                            GzObject::loadFiles('Model', array('CarGallery'));
                            $CarGalleryModel = new CarGalleryModel();

                            $data = array();
                            $data['car_id'] = $id;
                            $data['thumb'] = $handle->file_dst_name;
                            $data['preview'] = $handle->file_dst_name;
                            $data['original'] = $handle->file_dst_name;
                            $data['medium'] = $handle->file_dst_name;
                            $data['order'] = $k;
                            $CarGalleryModel->save($data);

                            $handle->clean();
                        } else {
                            //   echo 'error : ' . $handle->error;
                        }
                    }

                }
            }

            $_SESSION['status'] = '18_inv';
            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzInventory&action=index");
        }

        $opts = array();
        $this->tpl['attributes'] = $AttributeModel->getAll($opts);

        $opts = array();
        $opts['id'] = $_GET['id'];
        $this->tpl['cars'] = $CarModel->getI18n($opts);

        $opts = array();
        $this->tpl['location'] = $LocationModel->getI18nAll($opts);

        $opts = array();
        $this->tpl['type'] = $TypeModel->getI18nAll($opts);

        $opts = array();
        $opts['car_id'] = $_GET['id'];
        $this->tpl['images'] = $CarGalleryModel->getAll($opts);

        //
        $opts = array();
        $this->tpl['type'] = $TypeModel->getI18nAll($opts);

        $opts = array();
        $opts['car_id'] = $_GET['id'];
        $arr['car_price'] = $CarPriceModel->getI18nAll($opts);

        foreach ($arr['car_price'] as $key => $value) {
            $this->tpl['car_price'][$key] = $value;
            $opts = array();
            $opts['id'] = $value['car_id'];
            $this->tpl['car_price'][$key]['car'] = $CarModel->getI18n($opts);

            $opts = array();
            $opts['id'] = $this->tpl['car_price'][$key]['car']['type_id'];
            $this->tpl['car_price'][$key]['type'] = $TypeModel->getI18n($opts);
        }

        $this->tpl['car_locations'] = array();

        $opts = array();
        $opts['car_id'] = $_GET['id'];
        $arr = $CarLocationModel->getAll($opts);

        foreach ($arr as $key => $value) {
            $this->tpl['car_locations'][$value['location_id']] = $value['location_id'];
        }

        $opts = array();
        $opts['car_id'] = $_GET['id'];
        $this->tpl['car_hidden_dates'] = $CarHiddenModel->getAll($opts);
    }

    function delete_img() {
        $this->isAjax = TRUE;

        GzObject::loadFiles('Model', array('CarGallery'));

        $CarGalleryModel = new CarGalleryModel();

        if (!empty($_POST['id'])) {

            $id = $_POST['id'];
            $img = $CarGalleryModel->get($id);

            @$thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/thumb/';
            @$medium_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/medium/';
            @$preview_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/preview/';
            @$original_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/original/';

            $CarGalleryModel->deleteFrom($CarGalleryModel->getTable())
                    ->where('id', $id)->execute();

            unlink($thumb_dest . $img['thumb']);
            unlink($preview_dest . $img['preview']);
            unlink($medium_dest . $img['medium']);
            unlink($original_dest . $img['original']);
        }
        $opts = array();
        $opts['car_id'] = $_POST['id_cars'];
        $this->tpl['images'] = $CarGalleryModel->getAll($opts);
    }

    function delete() {
        $this->isAjax = TRUE;

        GzObject::loadFiles('Model', array('Car', 'Field', 'CarGallery', 'CarPrice'));
        $CarModel = new CarModel();
        $CarPriceModel = new CarPriceModel();
        $FieldModel = new FieldModel();
        $CarGalleryModel = new CarGalleryModel();

        $opts = array();
        $opts['car_id'] = $_POST['id'];
        $CarPriceModel->getAll();
        if (!empty($_POST['id'])) {
            $id = $_POST['id'];

            $opts = array();
            $opts['car_id'] = $id;
            $car_price_id = $CarPriceModel->getAll($opts);


            $CarModel->deleteFrom($CarModel->getTable())
                    ->where('id', $id)->execute();

            $CarModel->deleteFrom($CarPriceModel->getTable())
                    ->where('car_id', $id)->execute();

            foreach ($car_price_id as $value) {
                $FieldModel->deleteFrom($FieldModel->getTable())
                        ->where('in_id', $value['id'])->where('table_name', $CarPriceModel->getTable())->execute();
            }
            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $CarModel->getTable())->execute();

            $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/thumb/';
            $medium_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/medium/';
            $preview_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/preview/';
            $original_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/original/';

            $opts = array();
            $opst['car_id'] = $_POST['id'];
            $img = $CarGalleryModel->getAll($opst);
            foreach ($img as $key => $value) {
                unlink($thumb_dest . $value['thumb']);
                unlink($preview_dest . $value['preview']);
                unlink($medium_dest . $value['medium']);
                unlink($original_dest . $value['original']);
            }

            $CarGalleryModel->deleteFrom($CarGalleryModel->getTable())
                    ->where('car_id', $opst)->execute();
        }
        $this->index();
    }

    function deleteSelected() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('Car', 'Field', 'CarGallery'));
        $CarModel = new CarModel();
        $FieldModel = new FieldModel();
        $CarGalleryModel = new CarGalleryModel();

        if (!empty($_POST['mark'])) {

            $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/thumb/';
            $medium_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/medium/';
            $preview_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/preview/';
            $original_dest = INSTALL_PATH . UPLOAD_PATH . 'cars/original/';

            $opts = array();

            $opst['car_id'] = $_POST['mark'];

            $img = $CarGalleryModel->getAll($opst);

            foreach ($img as $key => $value) {
                unlink($thumb_dest . $value['thumb']);
                unlink($preview_dest . $value['preview']);
                unlink($medium_dest . $value['medium']);
                unlink($original_dest . $value['original']);
            }
            foreach ($_POST['mark'] as $key => $value) {
                $CarGalleryModel->deleteFrom($CarGalleryModel->getTable())
                        ->where('car_id', $value)->execute();
                $CarModel->deleteFrom($CarModel->getTable())
                        ->where('id', $value)->execute();
                $FieldModel->deleteFrom($FieldModel->getTable())
                        ->where('in_id', $value)->where('table_name', $CarModel->getTable())->execute();
            }
        }
        $this->index();
    }

    function add_price_plan() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('CarPrice', 'Field'));
        $CarPriceModel = new CarPriceModel();
        $FieldModel = new FieldModel();

        $data = array();
        $data['title'] = $_POST['title'][$this->tpl['default_language']['id']];
        $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
        $id = $CarPriceModel->save(array_merge($_POST, $data));

        if (!empty($id)) {
            $data = array();
            $data['title'] = $_POST['title'];
            $data['description'] = $_POST['description'];
            $FieldModel->saveI18n($id, $data, $CarPriceModel->getTable());
        }

        $this->index_price_plane();
    }

    function index_price_plane() {
        GzObject::loadFiles('Model', array('Type', 'CarPrice', 'Car'));
        $TypesModel = new TypeModel();
        $CarPriceModel = new CarPriceModel();
        $CarModel = new CarModel();
        $opts = array();
        $this->tpl['type'] = $TypesModel->getI18nAll($opts);

        $opts = array();
        $opts['car_id'] = $_POST['car_id'];
        $arr['car_price'] = $CarPriceModel->getI18nAll($opts);
        foreach ($arr['car_price'] as $key => $value) {
            $this->tpl['car_price'][$key] = $value;
            $opts = array();
            $opts['id'] = $value['car_id'];
            $this->tpl['car_price'][$key]['car'] = $CarModel->getI18n($opts);

            $opts = array();
            $opts['id'] = $this->tpl['car_price'][$key]['car']['type_id'];
            $this->tpl['car_price'][$key]['type'] = $TypesModel->getI18n($opts);
        }
    }

    function get_frm_edit_price_plan() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('Type', 'CarPrice', 'Car'));
        $TypesModel = new TypeModel();
        $CarPriceModel = new CarPriceModel();
        $CarModel = new CarModel();
        $opts = array();
        $this->tpl['type'] = $TypesModel->getI18nAll($opts);

        $opts = array();
        $opts['id'] = $_POST['id'];
        $this->tpl['car_price'] = $CarPriceModel->getI18n($opts);

        $opts = array();
        $opts['id'] = $this->tpl['car_price']['car_id'];
        $this->tpl['car_price']['car'] = $CarModel->getI18n($opts);

        $opts = array();
        $opts['id'] = $this->tpl['car_price']['car']['type_id'];
        $this->tpl['car_price']['type'] = $TypesModel->getI18n($opts);

        $opts = array();
        $opts['type_id'] = $this->tpl['car_price']['type']['id'];
        $this->tpl['car'] = $CarModel->getI18nAll($opts);
    }

    function edit_price_plan() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('CarPrice', 'Field'));
        $FieldModel = new FieldModel();
        $CarPriceModel = new CarPriceModel();

        $id = $_POST['id'];
        $data = array();
        $data['title'] = $_POST['title'][$this->tpl['default_language']['id']];
        $data['description'] = $_POST['description'][$this->tpl['default_language']['id']];
        $CarPriceModel->update(array_merge($data, $_POST));

        $FieldModel->deleteFrom($CarPriceModel->getTable())
                ->where('table_name', $CarPriceModel->getTable())
                ->where('in_id', $_POST['id'])->execute();

        $data = array();
        $data['title'] = $_POST['title'];
        $data['description'] = $_POST['description'];
        $FieldModel->saveI18n($id, $data, $CarPriceModel->getTable());

        $CarPriceModel->update(array_merge($data, $_POST));
        $this->index_price_plane();
        // print_r($this->tpl['location']);
    }

    function delete_price_plan() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('CarPrice', 'Field'));
        $CarPriceModel = new CarPriceModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['id'])) {
            $id = $_POST['id'];
            $CarPriceModel->deleteFrom($CarPriceModel->getTable())
                    ->where('id', $id)->execute();
            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('in_id', $id)->where('table_name', $CarPriceModel->getTable())->execute();
        }
        $this->index_price_plane();
    }

    function calendar() {
        GzObject::loadFiles('Model', array('Car', 'Booking'));
        $BookingModel = new BookingModel();
        $CarModel = new CarModel();

        $opts = array();
        $opts['car_id'] = $_GET['id'];

        $this->tpl['arr'] = $BookingModel->getAll($opts);
        $this->tpl['car'] = $CarModel->getI18n($_GET['id']);
    }

    function block() {
        GzObject::loadFiles('Model', array('Blocking', 'Car'));
        $BlockingModel = new BlockingModel();
        $CarModel = new CarModel();

        $opts = array();

        $this->tpl['arr'] = $BlockingModel->getBlockings($opts);
        $this->tpl['cars'] = $CarModel->getI18nAll();
    }

    function add_blocking() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Blocking', 'Car'));
        $BlockingModel = new BlockingModel();
        $CarModel = new CarModel();

        if (!empty($_POST['create_blocking'])) {

            $data = array();

            $_POST['date_range'] = str_replace(' - ', '|', $_POST['date_range']);
            $date = explode('|', $_POST['date_range']);

            if (!empty($date['0']) && !empty($date['1'])) {

                $data['from_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $date['0']);
                $data['to_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $date['1']);
            }
            $data['car_id'] = $_POST['car_id'];

            $BlockingModel->save($data);
        }

        $opts = array();

        $this->tpl['arr'] = $BlockingModel->getBlockings($opts);
        $this->tpl['cars'] = $CarModel->getI18nAll();
    }

    function get_frm_edit_block() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Blocking', 'Car'));
        $BlockingModel = new BlockingModel();
        $CarModel = new CarModel();

        $opts = array();
        $opts['t1.id'] = $_POST['id'];

        $arr = $BlockingModel->get($_POST['id']);

        $this->tpl['block'] = $arr;
        $this->tpl['cars'] = $CarModel->getI18nAll();
    }

    function delete_block() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Blocking', 'Car'));
        $BlockingModel = new BlockingModel();
        $CarModel = new CarModel();

        $BlockingModel->deleteFrom($BlockingModel->getTable())
                ->where('id', $_POST['id'])->execute();

        $opts = array();

        $this->tpl['arr'] = $BlockingModel->getBlockings($opts);

        $this->tpl['cars'] = $CarModel->getAll();
    }

    function edit_block() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Blocking', 'Car'));
        $BlockingModel = new BlockingModel();
        $CarModel = new CarModel();

        if (!empty($_REQUEST['eidt_blocking'])) {

            $_POST['date_range'] = str_replace(' - ', '|', $_POST['date_range']);
            $date = explode('|', $_POST['date_range']);

            if (!empty($date['0']) && !empty($date['1'])) {

                $data['from_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $date['0']);
                $data['to_date'] = Util::dateToTimestamp($this->tpl['option_arr_values']['date_format'], $date['1']);
            }

            $BlockingModel->update(array_merge($_POST, $data));
        }

        $opts = array();

        $this->tpl['arr'] = $BlockingModel->getBlockings($opts);
        $this->tpl['cars'] = $CarModel->getAll();
    }

    function deleteSelectedBlock() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Blocking', 'Car'));
        $BlockingModel = new BlockingModel();

        if (!empty($_POST['mark'])) {

            $BlockingModel->deleteFrom($BlockingModel->getTable())
                    ->where('id', $_POST['mark'])->execute();
        }

        $this->block();
    }

    function sorttable() {
        $this->isAjax = TRUE;
        GzObject::loadFiles('Model', array('Car'));
        $CarModel = new CarModel();

        if ($_POST['direction'] == 'back') {

            $i = $_POST['toPosition'];

            $opts = array();

            $opts['sort_by >= :sort_by'] = array(':sort_by' => $_POST['toPosition']);

            $arr = $CarModel->getAll($opts, 'sort_by ASC');

            $i = $_POST['toPosition'];

            foreach ($arr as $key => $value) {
                $i++;

                $data['id'] = $value['id'];
                $data['sort_by'] = $i;

                $CarModel->update($data);
            }
            $data = array();
            $data['id'] = $_POST['id'];
            $data['sort_by'] = $_POST['toPosition'];

            $CarModel->update($data);
        } elseif ($_POST['direction'] == 'forward') {

            $i = $_POST['fromPosition'];

            for ($index = $_POST['fromPosition']; $index < $_POST['toPosition']; $index++) {
                $i++;
                $opts = array();
                $opts['sort_by'] = $i;
                $id = $CarModel->getAll($opts);

                $data['id'] = $id[0]['id'];
                $data['sort_by'] = ($id[0]['sort_by'] - 1);

                $CarModel->update($data);
            }

            $data = array();
            $data['id'] = $_POST['id'];
            $data['sort_by'] = $_POST['toPosition'];

            $CarModel->update($data);
        }
    }

}

?>