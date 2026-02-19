<?php
$transmission = __('trans_array');
$pickup = Util::dateToTimestamp($tpl['option_arr_values']['date_format'], $_POST['pickup']);
$return = Util::dateToTimestamp($tpl['option_arr_values']['date_format'], $_POST['return']);
$month_arr = __('month_arr');

require_once 'component/car_list.php';
?>