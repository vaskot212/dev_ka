<?php

require_once CONTROLLERS_PATH . 'App.php';

class GzPages extends App {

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
        $this->js[] = array('file' => 'application/web/plugins/tinymce/js/tinymce/tinymce.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/bootstrap-multiselect.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/jquery.validate.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/jquery.form.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/jquery.dataTables.min.js', 'path' => '');
        $this->js[] = array('file' => 'application/web/admin/js/vendor/dataTables.buttons.min.js', 'path' => '');

        $this->js[] = array('file' => 'application/web/admin/js/pages/GzPages.js', 'path' => '');

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function home() {
        GzObject::loadFiles('Model', array('HomePage', 'Field'));
        $HomePageModel = new HomePageModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();
            $data['id'] = $id;
            $data['title_1'] = $_POST['title_1'][$this->tpl['default_language']['id']];
            $data['text_1'] = $_POST['text_1'][$this->tpl['default_language']['id']];
            $data['title_2'] = $_POST['title_2'][$this->tpl['default_language']['id']];
            $data['text_2'] = $_POST['text_2'][$this->tpl['default_language']['id']];
            $data['title_3'] = $_POST['title_3'][$this->tpl['default_language']['id']];
            $data['text_3'] = $_POST['text_3'][$this->tpl['default_language']['id']];
            $data['text_4'] = $_POST['text_4'][$this->tpl['default_language']['id']];
            $data['text_5'] = $_POST['text_5'][$this->tpl['default_language']['id']];
            $data['title_4'] = $_POST['title_4'][$this->tpl['default_language']['id']];
            $data['title_5'] = $_POST['title_5'][$this->tpl['default_language']['id']];
            $data['title_6'] = $_POST['title_6'][$this->tpl['default_language']['id']];
            $data['text_6'] = $_POST['text_6'][$this->tpl['default_language']['id']];
            $data['included_offer_title'] = $_POST['included_offer_title'][$this->tpl['default_language']['id']];
            $data['included_offer_1'] = $_POST['included_offer_1'][$this->tpl['default_language']['id']];
            $data['included_offer_2'] = $_POST['included_offer_2'][$this->tpl['default_language']['id']];
            $data['included_offer_3'] = $_POST['included_offer_3'][$this->tpl['default_language']['id']];
            $data['included_offer_4'] = $_POST['included_offer_4'][$this->tpl['default_language']['id']];
            $data['included_offer_5'] = $_POST['included_offer_5'][$this->tpl['default_language']['id']];
            $data['included_offer_6'] = $_POST['included_offer_6'][$this->tpl['default_language']['id']];
            $data['included_offer_7'] = $_POST['included_offer_7'][$this->tpl['default_language']['id']];
            $data['included_offer_8'] = $_POST['included_offer_8'][$this->tpl['default_language']['id']];
            $data['included_offer_9'] = $_POST['included_offer_9'][$this->tpl['default_language']['id']];
            $data['included_offer_10'] = $_POST['included_offer_10'][$this->tpl['default_language']['id']];
            $data['included_offer_11'] = $_POST['included_offer_11'][$this->tpl['default_language']['id']];
            $data['included_offer_12'] = $_POST['included_offer_12'][$this->tpl['default_language']['id']];
            $data['included_offer_13'] = $_POST['included_offer_13'][$this->tpl['default_language']['id']];
            $data['addon_1'] = $_POST['addon_1'][$this->tpl['default_language']['id']];
            $data['addon_2'] = $_POST['addon_2'][$this->tpl['default_language']['id']];
            $data['addon_3'] = $_POST['addon_3'][$this->tpl['default_language']['id']];
            $data['addon_4'] = $_POST['addon_4'][$this->tpl['default_language']['id']];
            $data['bottom_column_title'] = $_POST['bottom_column_title'][$this->tpl['default_language']['id']];
            $data['bottom_column_title_1'] = $_POST['bottom_column_title_1'][$this->tpl['default_language']['id']];
            $data['bottom_column_1'] = $_POST['bottom_column_1'][$this->tpl['default_language']['id']];
            $data['bottom_column_title_2'] = $_POST['bottom_column_title_2'][$this->tpl['default_language']['id']];
            $data['bottom_column_2'] = $_POST['bottom_column_2'][$this->tpl['default_language']['id']];
            $data['bottom_column_title_3'] = $_POST['bottom_column_title_3'][$this->tpl['default_language']['id']];
            $data['bottom_column_3'] = $_POST['bottom_column_3'][$this->tpl['default_language']['id']];
            $data['bottom_column_title_4'] = $_POST['bottom_column_title_4'][$this->tpl['default_language']['id']];
            $data['bottom_column_4'] = $_POST['bottom_column_4'][$this->tpl['default_language']['id']];
            $data['bottom_column_title_5'] = $_POST['bottom_column_title_5'][$this->tpl['default_language']['id']];
            $data['bottom_column_5'] = $_POST['bottom_column_5'][$this->tpl['default_language']['id']];
            $data['bottom_column_title_6'] = $_POST['bottom_column_title_6'][$this->tpl['default_language']['id']];
            $data['bottom_column_6'] = $_POST['bottom_column_6'][$this->tpl['default_language']['id']];
            $data['bottom_column_title_7'] = $_POST['bottom_column_title_7'][$this->tpl['default_language']['id']];
            $data['bottom_column_7'] = $_POST['bottom_column_7'][$this->tpl['default_language']['id']];
            $data['bottom_title'] = $_POST['bottom_title'][$this->tpl['default_language']['id']];

            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];
            
            $data['noindex'] = $_POST['noindex'];
            $data['nofollow'] = $_POST['nofollow'];

            $HomePageModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $HomePageModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['title_1'] = $_POST['title_1'];
            $data['text_1'] = $_POST['text_1'];
            $data['title_2'] = $_POST['title_2'];
            $data['text_2'] = $_POST['text_2'];
            $data['title_3'] = $_POST['title_3'];
            $data['text_3'] = $_POST['text_3'];
            $data['text_4'] = $_POST['text_4'];
            $data['text_5'] = $_POST['text_5'];
            $data['title_4'] = $_POST['title_4'];
            $data['title_5'] = $_POST['title_5'];
            $data['title_6'] = $_POST['title_6'];
            $data['text_6'] = $_POST['text_6'];
            $data['included_offer_title'] = $_POST['included_offer_title'];
            $data['included_offer_1'] = $_POST['included_offer_1'];
            $data['included_offer_2'] = $_POST['included_offer_2'];
            $data['included_offer_3'] = $_POST['included_offer_3'];
            $data['included_offer_4'] = $_POST['included_offer_4'];
            $data['included_offer_5'] = $_POST['included_offer_5'];
            $data['included_offer_6'] = $_POST['included_offer_6'];
            $data['included_offer_7'] = $_POST['included_offer_7'];
            $data['included_offer_8'] = $_POST['included_offer_8'];
            $data['included_offer_9'] = $_POST['included_offer_9'];
            $data['included_offer_10'] = $_POST['included_offer_10'];
            $data['included_offer_11'] = $_POST['included_offer_11'];
            $data['included_offer_12'] = $_POST['included_offer_12'];
            $data['included_offer_13'] = $_POST['included_offer_13'];
            $data['addon_1'] = $_POST['addon_1'];
            $data['addon_2'] = $_POST['addon_2'];
            $data['addon_3'] = $_POST['addon_3'];
            $data['addon_4'] = $_POST['addon_4'];
            $data['bottom_column_title'] = $_POST['bottom_column_title'];
            $data['bottom_column_title_1'] = $_POST['bottom_column_title_1'];
            $data['bottom_column_1'] = $_POST['bottom_column_1'];
            $data['bottom_column_title_2'] = $_POST['bottom_column_title_2'];
            $data['bottom_column_2'] = $_POST['bottom_column_2'];
            $data['bottom_column_title_3'] = $_POST['bottom_column_title_3'];
            $data['bottom_column_3'] = $_POST['bottom_column_3'];
            $data['bottom_column_title_4'] = $_POST['bottom_column_title_4'];
            $data['bottom_column_4'] = $_POST['bottom_column_4'];
            $data['bottom_column_title_5'] = $_POST['bottom_column_title_5'];
            $data['bottom_column_5'] = $_POST['bottom_column_5'];
            $data['bottom_column_title_6'] = $_POST['bottom_column_title_6'];
            $data['bottom_column_6'] = $_POST['bottom_column_6'];
            $data['bottom_column_title_7'] = $_POST['bottom_column_title_7'];
            $data['bottom_column_7'] = $_POST['bottom_column_7'];
            $data['bottom_title'] = $_POST['bottom_title'];
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];
            $FieldModel->saveI18n($id, $data, $HomePageModel->getTable());
        }

        $this->tpl['arr'] = $HomePageModel->getI18n(1);
    }

    function about_us() {
        GzObject::loadFiles('Model', array('AboutUsPage', 'Field'));
        $AboutUsPageModel = new AboutUsPageModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();

            $data['id'] = $id;
            $data['main_title'] = $_POST['main_title'][$this->tpl['default_language']['id']];
            $data['sub_title'] = $_POST['sub_title'][$this->tpl['default_language']['id']];
            $data['title_1'] = $_POST['title_1'][$this->tpl['default_language']['id']];
            $data['text_1'] = $_POST['text_1'][$this->tpl['default_language']['id']];
            $data['title_2'] = $_POST['title_2'][$this->tpl['default_language']['id']];
            $data['text_2'] = $_POST['text_2'][$this->tpl['default_language']['id']];
            $data['title_3'] = $_POST['title_3'][$this->tpl['default_language']['id']];
            $data['text_3'] = $_POST['text_3'][$this->tpl['default_language']['id']];
            $data['title_4'] = $_POST['title_4'][$this->tpl['default_language']['id']];
            $data['text_4'] = $_POST['text_4'][$this->tpl['default_language']['id']];
            $data['image'] = $_POST['image'][$this->tpl['default_language']['id']];
            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];

            if (!empty($_FILES['img'])) {

                require_once APP_PATH . 'helpers/uploader/src/class.upload.php';

                $handle = new \Verot\Upload\Upload($_FILES['img']);

                $img_name = time();

                if ($handle->uploaded) {

                    $thumb_dest = INSTALL_PATH . UPLOAD_PATH . 'image/';

                    $handle->file_new_name_body = $img_name;
                    $handle->image_resize = true;
                    $handle->image_x = 526;
                    $handle->image_ratio_y = true;

                    $handle->process($thumb_dest);

                    if ($handle->processed) {
                        $handle->clean();
                    } else {
                        echo 'error : ' . $handle->error;
                    }

                    $data['image'] = $handle->file_dst_name;

                    $arr = $AboutUsPageModel->get(1);

                    $dest = INSTALL_PATH . UPLOAD_PATH . "image/" . $arr['image'];

                    if (is_file($dest)) {
                        unlink($dest);
                    }
                }
            }
            
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];
            
            $data['noindex'] = $_POST['noindex'];
            $data['nofollow'] = $_POST['nofollow'];

            $AboutUsPageModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $AboutUsPageModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['main_title'] = $_POST['main_title'];
            $data['sub_title'] = $_POST['sub_title'];
            $data['title_1'] = $_POST['title_1'];
            $data['text_1'] = $_POST['text_1'];
            $data['title_2'] = $_POST['title_2'];
            $data['text_2'] = $_POST['text_2'];
            $data['title_3'] = $_POST['title_3'];
            $data['text_3'] = $_POST['text_3'];
            $data['title_4'] = $_POST['title_4'];
            $data['text_4'] = $_POST['text_4'];
            $data['image'] = $_POST['image'];
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];
            $FieldModel->saveI18n($id, $data, $AboutUsPageModel->getTable());
        }

        $this->tpl['arr'] = $AboutUsPageModel->getI18n(1);
    }

    function car_fleet() {
        GzObject::loadFiles('Model', array('CarFleetPage', 'Field'));
        $CarFleetPageModel = new CarFleetPageModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();

            $data['id'] = $id;
            $data['main_title'] = $_POST['main_title'][$this->tpl['default_language']['id']];
            $data['sub_title'] = $_POST['sub_title'][$this->tpl['default_language']['id']];
            
            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];
            
            $data['noindex'] = $_POST['noindex'];
            $data['nofollow'] = $_POST['nofollow'];

            $CarFleetPageModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $CarFleetPageModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['main_title'] = $_POST['main_title'];
            $data['sub_title'] = $_POST['sub_title'];
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];
            $FieldModel->saveI18n($id, $data, $CarFleetPageModel->getTable());
        }

        $this->tpl['arr'] = $CarFleetPageModel->getI18n(1);
    }

    function book_now() {
        GzObject::loadFiles('Model', array('BookNowPage', 'Field'));
        $BookNowPageModel = new BookNowPageModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();

            $data['id'] = $id;
            $data['main_title'] = $_POST['main_title'][$this->tpl['default_language']['id']];
            $data['sub_title'] = $_POST['sub_title'][$this->tpl['default_language']['id']];
            
            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];
            
            $data['noindex'] = $_POST['noindex'];
            $data['nofollow'] = $_POST['nofollow'];

            $BookNowPageModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $BookNowPageModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['main_title'] = $_POST['main_title'];
            $data['sub_title'] = $_POST['sub_title'];
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];
            $FieldModel->saveI18n($id, $data, $BookNowPageModel->getTable());
        }

        $this->tpl['arr'] = $BookNowPageModel->getI18n(1);
    }

    function rental_policy() {
        GzObject::loadFiles('Model', array('RentalPolicyPage', 'Field'));
        $RentalPolicyPageModel = new RentalPolicyPageModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();

            $data['id'] = $id;
            $data['main_title'] = $_POST['main_title'][$this->tpl['default_language']['id']];
            $data['sub_title'] = $_POST['sub_title'][$this->tpl['default_language']['id']];
            $data['title_1'] = $_POST['title_1'][$this->tpl['default_language']['id']];
            $data['info_text_1'] = $_POST['info_text_1'][$this->tpl['default_language']['id']];
            $data['text_1'] = $_POST['text_1'][$this->tpl['default_language']['id']];
            
            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];
            
            $data['noindex'] = $_POST['noindex'];
            $data['nofollow'] = $_POST['nofollow'];

            $RentalPolicyPageModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $RentalPolicyPageModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['main_title'] = $_POST['main_title'];
            $data['sub_title'] = $_POST['sub_title'];
            $data['title_1'] = $_POST['title_1'];
            $data['info_text_1'] = $_POST['info_text_1'];
            $data['text_1'] = $_POST['text_1'];
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];
            $FieldModel->saveI18n($id, $data, $RentalPolicyPageModel->getTable());
        }

        $this->tpl['arr'] = $RentalPolicyPageModel->getI18n(1);
    }

    function privacy_policy() {
        GzObject::loadFiles('Model', array('PrivacyPolicyPage', 'Field'));
        $PrivacyPolicyPageModel = new PrivacyPolicyPageModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();

            $data['id'] = $id;
            $data['main_title'] = $_POST['main_title'][$this->tpl['default_language']['id']];
            $data['sub_title'] = $_POST['sub_title'][$this->tpl['default_language']['id']];
            $data['title_1'] = $_POST['title_1'][$this->tpl['default_language']['id']];
            $data['info_text_1'] = $_POST['info_text_1'][$this->tpl['default_language']['id']];
            $data['text_1'] = $_POST['text_1'][$this->tpl['default_language']['id']];
            
            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];
            
            $data['noindex'] = $_POST['noindex'];
            $data['nofollow'] = $_POST['nofollow'];

            $PrivacyPolicyPageModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $PrivacyPolicyPageModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['main_title'] = $_POST['main_title'];
            $data['sub_title'] = $_POST['sub_title'];
            $data['title_1'] = $_POST['title_1'];
            $data['info_text_1'] = $_POST['info_text_1'];
            $data['text_1'] = $_POST['text_1'];
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];
            $FieldModel->saveI18n($id, $data, $PrivacyPolicyPageModel->getTable());
        }

        $this->tpl['arr'] = $PrivacyPolicyPageModel->getI18n(1);
    }

    function faqs() {
        GzObject::loadFiles('Model', array('FaqsPage', 'Field'));
        $FaqsPageModel = new FaqsPageModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();

            $data['id'] = $id;
            $data['main_title'] = $_POST['main_title'][$this->tpl['default_language']['id']];
            $data['sub_title'] = $_POST['sub_title'][$this->tpl['default_language']['id']];
            $data['title_1'] = $_POST['title_1'][$this->tpl['default_language']['id']];
            $data['title_2'] = $_POST['title_2'][$this->tpl['default_language']['id']];
            $data['title_2'] = $_POST['title_2'][$this->tpl['default_language']['id']];
            $data['c_question_1'] = $_POST['c_question_1'][$this->tpl['default_language']['id']];
            $data['c_answer_1'] = $_POST['c_answer_1'][$this->tpl['default_language']['id']];
            $data['c_question_2'] = $_POST['c_question_2'][$this->tpl['default_language']['id']];
            $data['c_answer_2'] = $_POST['c_answer_2'][$this->tpl['default_language']['id']];
            $data['c_question_3'] = $_POST['c_question_3'][$this->tpl['default_language']['id']];
            $data['c_answer_3'] = $_POST['c_answer_3'][$this->tpl['default_language']['id']];
            $data['c_question_4'] = $_POST['c_question_4'][$this->tpl['default_language']['id']];
            $data['c_answer_4'] = $_POST['c_answer_4'][$this->tpl['default_language']['id']];
            $data['c_question_5'] = $_POST['c_question_5'][$this->tpl['default_language']['id']];
            $data['c_answer_5'] = $_POST['c_answer_5'][$this->tpl['default_language']['id']];
            $data['c_question_6'] = $_POST['c_question_6'][$this->tpl['default_language']['id']];
            $data['c_answer_6'] = $_POST['c_answer_6'][$this->tpl['default_language']['id']];
            $data['c_question_7'] = $_POST['c_question_7'][$this->tpl['default_language']['id']];
            $data['c_answer_7'] = $_POST['c_answer_7'][$this->tpl['default_language']['id']];
            $data['c_question_8'] = $_POST['c_question_8'][$this->tpl['default_language']['id']];
            $data['c_answer_8'] = $_POST['c_answer_8'][$this->tpl['default_language']['id']];
            $data['c_question_9'] = $_POST['c_question_9'][$this->tpl['default_language']['id']];
            $data['c_answer_9'] = $_POST['c_answer_9'][$this->tpl['default_language']['id']];
            $data['c_question_10'] = $_POST['c_question_10'][$this->tpl['default_language']['id']];
            $data['c_answer_10'] = $_POST['c_answer_10'][$this->tpl['default_language']['id']];
            $data['c_question_11'] = $_POST['c_question_11'][$this->tpl['default_language']['id']];
            $data['c_answer_11'] = $_POST['c_answer_11'][$this->tpl['default_language']['id']];
            $data['c_question_12'] = $_POST['c_question_12'][$this->tpl['default_language']['id']];
            $data['c_answer_12'] = $_POST['c_answer_12'][$this->tpl['default_language']['id']];

            $data['b_question_1'] = $_POST['b_question_1'][$this->tpl['default_language']['id']];
            $data['b_answer_1'] = $_POST['b_answer_1'][$this->tpl['default_language']['id']];
            $data['b_question_2'] = $_POST['b_question_2'][$this->tpl['default_language']['id']];
            $data['b_answer_2'] = $_POST['b_answer_2'][$this->tpl['default_language']['id']];
            $data['b_question_3'] = $_POST['b_question_3'][$this->tpl['default_language']['id']];
            $data['b_answer_3'] = $_POST['b_answer_3'][$this->tpl['default_language']['id']];
            $data['b_question_4'] = $_POST['b_question_4'][$this->tpl['default_language']['id']];
            $data['b_answer_4'] = $_POST['b_answer_4'][$this->tpl['default_language']['id']];
            $data['b_question_5'] = $_POST['b_question_5'][$this->tpl['default_language']['id']];
            $data['b_answer_5'] = $_POST['b_answer_5'][$this->tpl['default_language']['id']];
            $data['b_question_6'] = $_POST['b_question_6'][$this->tpl['default_language']['id']];
            $data['b_answer_6'] = $_POST['b_answer_6'][$this->tpl['default_language']['id']];
            $data['b_question_7'] = $_POST['b_question_7'][$this->tpl['default_language']['id']];
            $data['b_answer_7'] = $_POST['b_answer_7'][$this->tpl['default_language']['id']];
            $data['b_question_8'] = $_POST['b_question_8'][$this->tpl['default_language']['id']];
            $data['b_answer_8'] = $_POST['b_answer_8'][$this->tpl['default_language']['id']];

            $data['a_question_1'] = $_POST['a_question_1'][$this->tpl['default_language']['id']];
            $data['a_answer_1'] = $_POST['a_answer_1'][$this->tpl['default_language']['id']];
            $data['a_question_2'] = $_POST['a_question_2'][$this->tpl['default_language']['id']];
            $data['a_answer_2'] = $_POST['a_answer_2'][$this->tpl['default_language']['id']];
            $data['a_question_3'] = $_POST['a_question_3'][$this->tpl['default_language']['id']];
            $data['a_answer_3'] = $_POST['a_answer_3'][$this->tpl['default_language']['id']];
            
            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];
            
            $data['noindex'] = $_POST['noindex'];
            $data['nofollow'] = $_POST['nofollow'];

            $FaqsPageModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $FaqsPageModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['main_title'] = $_POST['main_title'];
            $data['sub_title'] = $_POST['sub_title'];
            $data['title_1'] = $_POST['title_1'];
            $data['title_2'] = $_POST['title_2'];
            $data['title_3'] = $_POST['title_3'];

            $data['c_question_1'] = $_POST['c_question_1'];
            $data['c_answer_1'] = $_POST['c_answer_1'];
            $data['c_question_2'] = $_POST['c_question_2'];
            $data['c_answer_2'] = $_POST['c_answer_2'];
            $data['c_question_3'] = $_POST['c_question_3'];
            $data['c_answer_3'] = $_POST['c_answer_3'];
            $data['c_question_4'] = $_POST['c_question_4'];
            $data['c_answer_4'] = $_POST['c_answer_4'];
            $data['c_question_5'] = $_POST['c_question_5'];
            $data['c_answer_5'] = $_POST['c_answer_5'];
            $data['c_question_6'] = $_POST['c_question_6'];
            $data['c_answer_6'] = $_POST['c_answer_6'];
            $data['c_question_7'] = $_POST['c_question_7'];
            $data['c_answer_7'] = $_POST['c_answer_7'];
            $data['c_question_8'] = $_POST['c_question_8'];
            $data['c_answer_8'] = $_POST['c_answer_8'];
            $data['c_question_9'] = $_POST['c_question_9'];
            $data['c_answer_9'] = $_POST['c_answer_9'];
            $data['c_question_10'] = $_POST['c_question_10'];
            $data['c_answer_10'] = $_POST['c_answer_10'];
            $data['c_question_11'] = $_POST['c_question_11'];
            $data['c_answer_11'] = $_POST['c_answer_11'];
            $data['c_question_12'] = $_POST['c_question_12'];
            $data['c_answer_12'] = $_POST['c_answer_12'];

            $data['b_question_1'] = $_POST['b_question_1'];
            $data['b_answer_1'] = $_POST['b_answer_1'];
            $data['b_question_2'] = $_POST['b_question_2'];
            $data['b_answer_2'] = $_POST['b_answer_2'];
            $data['b_question_3'] = $_POST['b_question_3'];
            $data['b_answer_3'] = $_POST['b_answer_3'];
            $data['b_question_4'] = $_POST['b_question_4'];
            $data['b_answer_4'] = $_POST['b_answer_4'];
            $data['b_question_5'] = $_POST['b_question_5'];
            $data['b_answer_5'] = $_POST['b_answer_5'];
            $data['b_question_6'] = $_POST['b_question_6'];
            $data['b_answer_6'] = $_POST['b_answer_6'];
            $data['b_question_7'] = $_POST['b_question_7'];
            $data['b_answer_7'] = $_POST['b_answer_7'];
            $data['b_question_8'] = $_POST['b_question_8'];
            $data['b_answer_8'] = $_POST['b_answer_8'];

            $data['a_question_1'] = $_POST['a_question_1'];
            $data['a_answer_1'] = $_POST['a_answer_1'];
            $data['a_question_2'] = $_POST['a_question_2'];
            $data['a_answer_2'] = $_POST['a_answer_2'];
            $data['a_question_3'] = $_POST['a_question_3'];
            $data['a_answer_3'] = $_POST['a_answer_3'];
            
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];

            $FieldModel->saveI18n($id, $data, $FaqsPageModel->getTable());
        }

        $this->tpl['arr'] = $FaqsPageModel->getI18n(1);
    }

    function contact_us() {
        GzObject::loadFiles('Model', array('ContactUsPage', 'Field'));
        $ContactUsPageModel = new ContactUsPageModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();

            $data['id'] = $id;
            $data['main_title'] = $_POST['main_title'][$this->tpl['default_language']['id']];
            $data['sub_title'] = $_POST['sub_title'][$this->tpl['default_language']['id']];
            $data['title_1'] = $_POST['title_1'][$this->tpl['default_language']['id']];
            $data['text_1'] = $_POST['text_1'][$this->tpl['default_language']['id']];
            $data['title_2'] = $_POST['title_2'][$this->tpl['default_language']['id']];
            $data['text_2'] = $_POST['text_2'][$this->tpl['default_language']['id']];
            $data['title_3'] = $_POST['title_3'][$this->tpl['default_language']['id']];
            $data['text_3'] = $_POST['text_3'][$this->tpl['default_language']['id']];
            
            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];
            
            $data['noindex'] = $_POST['noindex'];
            $data['nofollow'] = $_POST['nofollow'];

            $ContactUsPageModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $ContactUsPageModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['main_title'] = $_POST['main_title'];
            $data['sub_title'] = $_POST['sub_title'];
            $data['title_1'] = $_POST['title_1'];
            $data['text_1'] = $_POST['text_1'];
            $data['title_2'] = $_POST['title_2'];
            $data['text_2'] = $_POST['text_2'];
            $data['title_3'] = $_POST['title_3'];
            $data['text_3'] = $_POST['text_3'];
            
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];
            $FieldModel->saveI18n($id, $data, $ContactUsPageModel->getTable());
        }

        $this->tpl['arr'] = $ContactUsPageModel->getI18n(1);
    }

    function site_map() {
        GzObject::loadFiles('Model', array('SiteMapPage', 'Field'));
        $SiteMapPageModel = new SiteMapPageModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();

            $data['id'] = $id;
            $data['main_title'] = $_POST['main_title'][$this->tpl['default_language']['id']];
            
            $data['meta_title'] = $_POST['meta_title'][$this->tpl['default_language']['id']];
            $data['meta_description'] = $_POST['meta_description'][$this->tpl['default_language']['id']];
            
            $data['noindex'] = $_POST['noindex'];
            $data['nofollow'] = $_POST['nofollow'];

            $SiteMapPageModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $SiteMapPageModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['main_title'] = $_POST['main_title'];
            
            $data['meta_title'] = $_POST['meta_title'];
            $data['meta_description'] = $_POST['meta_description'];
            $FieldModel->saveI18n($id, $data, $SiteMapPageModel->getTable());
        }

        $this->tpl['arr'] = $SiteMapPageModel->getI18n(1);
    }

    function reviews() {
        GzObject::loadFiles('Model', array('Reviews', 'Field'));
        $ReviewsModel = new ReviewsModel();
        $FieldModel = new FieldModel();

        if (!empty($_POST['edit_page'])) {

            $id = $_POST['id'];

            $data = array();

            $data['id'] = $id;
            $data['review_1'] = $_POST['review_1'][$this->tpl['default_language']['id']];
            $data['review_2'] = $_POST['review_2'][$this->tpl['default_language']['id']];
            $data['review_3'] = $_POST['review_3'][$this->tpl['default_language']['id']];
            $data['review_4'] = $_POST['review_4'][$this->tpl['default_language']['id']];

            $ReviewsModel->update($data);

            $FieldModel->deleteFrom($FieldModel->getTable())
                    ->where('table_name', $ReviewsModel->getTable())
                    ->where('in_id', $id)->execute();

            $data = array();
            $data['review_1'] = $_POST['review_1'];
            $data['review_2'] = $_POST['review_2'];
            $data['review_3'] = $_POST['review_3'];
            $data['review_4'] = $_POST['review_4'];
            $FieldModel->saveI18n($id, $data, $ReviewsModel->getTable());
        }

        $this->tpl['arr'] = $ReviewsModel->getI18n(1);
    }

}
