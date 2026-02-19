<?php

class Util {

    /**
     * Redirect browser
     *
     * @param string $url
     * @param int $http_response_code
     * @param bool $exit
     * @return void
     * @access public
     * @static
     */
    public static $icons = array(
        'anchor'              => 'bi-anchor',
        'check'               => 'bi-check',
        'cross'               => 'bi-cross',
        'arrow-up'            => 'bi-arrow-up',
        'arrow-down'          => 'bi-arrow-down',
        'arrow-left'          => 'bi-arrow-left',
        'arrow-right'         => 'bi-arrow-right',
        'check-circle'        => 'bi-check-circle',
        'cross-circle'        => 'bi-cross-circle',
        'arrow-up-circle'      => 'bi-arrow-up-circle',
        'arrow-down-circle'    => 'bi-arrow-down-circle',
        'arrow-left-circle'    => 'bi-arrow-left-circle',
        'arrow-right-circle'   => 'bi-arrow-right-circle',
        'check-square'        => 'bi-check-square',
        'cross-square'        => 'bi-cross-square',
        'arrow-up-square'      => 'bi-arrow-up-square',
        'arrow-down-square'    => 'bi-arrow-down-square',
        'arrow-left-square'    => 'bi-arrow-left-square',
        'arrow-right-square'   => 'bi-arrow-right-square',
        'star'                => 'bi-star',
        'star-half'           => 'bi-star-half',
        'star-empty'         => 'bi-star-empty',
        'circle'              => 'bi-circle',
        'check-circle-fill'    => 'bi-check-circle-fill',
        'cross-circle-fill'    => 'bi-cross-circle-fill',
        'arrow-up-circle-fill'  => 'bi-arrow-up-circle-fill',
        'arrow-down-circle-fill'=> 'bi-arrow-down-circle-fill',
        'arrow-left-circle-fill'=> 'bi-arrow-left-circle-fill',
        'arrow-right-circle-fill'=> 'bi-arrow-right-circle-fill',
        'check-square-fill'    => 'bi-check-square-fill',
        'cross-square-fill'    => 'bi-cross-square-fill',
        'arrow-up-square-fill' => 'bi-arrow-up-square-fill',
        'arrow-down-square-fill'=> 'bi-arrow-down-square-fill',
        'arrow-left-square-fill'=> 'bi-arrow-left-square-fill',
        'arrow-right-square-fill'=> 'bi-arrow-right-square-fill',
        'star-fill'           => 'bi-star-fill',
        'star-half-fill'      => 'bi-star-half-fill',
        'star-empty-fill'     => 'bi-star-empty-fill',
        'circle-fill'        => 'bi-circle-fill',
        'gear'                => 'bi-gear',
        'cog'                => 'bi-cog',
        'user'              => 'bi-person',
        'users'              => 'bi-people',
        'person'             => 'bi-person-fill',
        'people'             => 'bi-people-fill',
        'heart'                => 'bi-heart',
        'heart-fill'          => 'bi-heart-fill',
        'heart-half'          => 'bi-heart-half',
        'heart-empty'         => 'bi-heart-empty',
        'heart-empty'          => 'bi-heart-empty',
        'hand-thumbs-up'       => 'bi-hand-thumbs-up',
        'hand-thumbs-down'    => 'bi-hand-thumbs-down',
        'hand-up'              => 'bi-hand-up',
        'hand-down'           => 'bi-hand-down',
        'hand-left'           => 'bi-hand-left',
        'hand-right'          => 'bi-hand-right',
        'hand-wave'           => 'bi-hand-wave',
        'hand-point-up'       => 'bi-hand-point-up',
        'hand-point-down'     => 'bi-hand-point-down',
        'hand-point-left'     => 'bi-hand-point-left',
        'hand-point-right'    => 'bi-hand-point-right',
        'hand-peace'          => 'bi-hand-peace',
        'hand-index-point-up' => 'bi-hand-index-point-up',
        'hand-index-point-down'=> 'bi-hand-index-point-down',
        'hand-index-point-left'=> 'bi-hand-index-point-left',
        'hand-index-point-right'=> 'bi-hand-index-point-right',
        'hand-spock'          => 'bi-hand-spock',
        'hand-raised'         => 'bi-hand-raised',
        'hand-open'           => 'bi-hand-open',
        'hand-lizard'         => 'bi-hand-lizard',
        'hand-scissors'       => 'bi-hand-scissors',
        'hand-rock'           => 'bi-hand-rock',
    );
    public static $slot_lenght = array(
        '10' => '10 minutes',
        '15' => '15 minutes',
        '20' => '20 minutes',
        '30' => '30 minutes',
        '60' => '1 hour',
        '120' => '2 hours',
        '180' => '3 hours',
        '240' => '4 hours',
        '300' => '5 hours',
        '360' => '6 hours',
        '420' => '7 hours',
        '480' => '8 hours',
        '540' => '9 hours',
        '600' => '10 hours',
        '660' => '11 hours',
        '720' => '12 hours',
    );
    public static $currencies = array(
        'AUD' => array('name' => "Australian Dollar", 'symbol' => "A$", 'ASCII' => "A&#36;"),
        'CAD' => array('name' => "Canadian Dollar", 'symbol' => "$", 'ASCII' => "&#36;"),
        'CZK' => array('name' => "Czech Koruna", 'symbol' => "Kč", 'ASCII' => ""),
        'DKK' => array('name' => "Danish Krone", 'symbol' => "Kr", 'ASCII' => ""),
        'EUR' => array('name' => "Euro", 'symbol' => "€", 'ASCII' => "&#128;"),
        'HKD' => array('name' => "Hong Kong Dollar", 'symbol' => "$", 'ASCII' => "&#36;"),
        'HUF' => array('name' => "Hungarian Forint", 'symbol' => "Ft", 'ASCII' => ""),
        'ILS' => array('name' => "Israeli New Sheqel", 'symbol' => "₪", 'ASCII' => "&#8361;"),
        'JPY' => array('name' => "Japanese Yen", 'symbol' => "¥", 'ASCII' => "&#165;"),
        'MXN' => array('name' => "Mexican Peso", 'symbol' => "$", 'ASCII' => "&#36;"),
        'NOK' => array('name' => "Norwegian Krone", 'symbol' => "Kr", 'ASCII' => ""),
        'NZD' => array('name' => "New Zealand Dollar", 'symbol' => "$", 'ASCII' => "&#36;"),
        'PHP' => array('name' => "Philippine Peso", 'symbol' => "₱", 'ASCII' => ""),
        'PLN' => array('name' => "Polish Zloty", 'symbol' => "zł", 'ASCII' => ""),
        'GBP' => array('name' => "Pound Sterling", 'symbol' => "£", 'ASCII' => "&#163;"),
        'SGD' => array('name' => "Singapore Dollar", 'symbol' => "$", 'ASCII' => "&#36;"),
        'SEK' => array('name' => "Swedish Krona", 'symbol' => "kr", 'ASCII' => ""),
        'CHF' => array('name' => "Swiss Franc", 'symbol' => "CHF", 'ASCII' => ""),
        'TWD' => array('name' => "Taiwan New Dollar", 'symbol' => "NT$", 'ASCII' => "NT&#36;"),
        'THB' => array('name' => "Thai Baht", 'symbol' => "฿", 'ASCII' => "&#3647;"),
        'USD' => array('name' => "U.S. Dollar", 'symbol' => "$", 'ASCII' => "&#36;")
    );
    public static $tokens = array(
        'booking_number' => '{BookingID}',
        'title' => '{Title}',
        'first_name' => '{FirstName}',
        'second_name' => '{LastName}',
        'phone' => '{Phone}',
        'email' => '{Email}',
        'company' => '{Company}',
        'address_1' => '{Address1}',
        'address_2' => '{Address2}',
        'city' => '{City}',
        'state' => '{State}',
        'zip' => '{Zip}',
        'country' => '{Country}',
        'male' => '{Male}',
        'additional' => '{Additional}',
        'payment_method' => '{PaymentMethod}',
        'deposit' => '{Deposit}',
        'tax' => '{Tax}',
        'car_price' => '{CarPrice}',
        'extra_price' => '{ExtraPrice}',
        'total' => '{Total}',
        'discount' => '{Discount}',
        'pickupDateTime' => '{PickupDateTime}',
        'returnDateTime' => '{ReturnDateTime}',
        'created' => '{Created}',
        'pickup_location' => '{PickupLocation}',
        'return_location' => '{ReturnLocation}',
        'extras' => '{Extras}',
        'make' => '{CarMake}',
        'model' => '{CarModel}',
        'year' => '{CarYear}',
        'mileage' => '{CarMileage}',
        'fuel' => '{CarFuel}',
        'passengers' => '{CarPassengers}',
        'bags' => '{CarBags}',
        'doors' => '{CarDoors}',
        'transmission' => '{CarTransmission}',
        'age_tax' => '{AgeTax}',
        'flight_number' => '{FlightNumber}',
        'vessel_name' => '{VesselName}',
        'hotel_name' => '{HotelName}',
        'meeting_place_name' => '{MeetingPlaceName}',
        'rental_days' => '{RentalDays}',
        'car_type' => '{CarTypes}',
        'location_type_label' => '{LocationTypeLabel}',
        'location_type' => '{LocationType}',
        'cancel_button' => '{CancelButton}',
        'confirm_button' => '{ConfirmButton}',
        'included_rate' => '{IncludedRate}',
        'promo_code' => '{PromoCode}',
        'package' => '{Package}',
        'waiver' => '{Waiver}',
        'package_price' => '{PackagePrice}'
    );
    public static $invoice_tokens = array(
        'booking_number' => '{BookingNumber}',
        'invoice_number' => '{InvoiceNumber}',
        'booking_id' => '{BookingID}',
        'title' => '{Title}',
        'first_name' => '{FirstName}',
        'second_name' => '{LastName}',
        'phone' => '{Phone}',
        'email' => '{Email}',
        'company' => '{Company}',
        'address_1' => '{Address1}',
        'address_2' => '{Address2}',
        'city' => '{City}',
        'state' => '{State}',
        'zip' => '{Zip}',
        'country' => '{Country}',
        'fax' => '{Fax}',
        'payment_method' => '{PaymentMethod}',
        'discount' => '{Discount}',
        'deposit' => '{Deposit}',
        'tax' => '{Tax}',
        'total' => '{Total}',
        'items' => '{Items}',
        'date_from' => '{DateFrom}',
        'date_to' => '{DateTo}',
        'invoice_company' => '{YourCompany}',
        'invoice_name' => '{YourName}',
        'invoice_address' => '{YourAddress}',
        'invoice_city' => '{YourCity}',
        'invoice_state' => '{YourState}',
        'invoice_zip' => '{YourZip}',
        'invoice_fax' => '{YourFax}',
        'invoice_phone' => '{YourPhone}',
        'invoice_email' => '{YourEmail}',
        'date' => '{InvoiceDate}',
        'status' => '{Status}',
        'items' => '{Items}',
        'flight_number' => '{FlightNumber}',
        'vessel_name' => '{VesselName}',
        'hotel_name' => '{HotelName}',
        'meeting_place_name' => '{MeetingPlaceName}',
        'rental_days' => '{RentalDays}',
        'car_type' => '{CarTypes}',
        'promo_code' => '{PromoCode}',
        'package_price' => '{PackagePrice}'
    );

    public static function redirect($url, $http_response_code = null, $exit = true) {

        echo '<html><head><title></title><script type="text/javascript">window.location.href="' . $url . '";</script></head><body></body></html>';

        if ($exit) {
            exit();
        }
    }

    /**
     * Print notice
     *
     * @param string $value
     * @return string
     * @access public
     * @static
     */
    public static function printNotice($value, $class, $convert = true) {
        ?>
        <div class="box-body">
            <div class="alert <?php echo $class; ?> alert-dismissable">
                <i class="fa fa-ban"></i>
                <button class="close" aria-hidden="true" data-dismiss="alert" type="button">×</button>
                <b>Alert!</b>
                <?php echo $convert ? htmlspecialchars(stripslashes($value)) : stripslashes($value); ?>
            </div>
        </div>
        <?php
    }

    public static function getTimezone($offset) {
        $db = array(
            '-14400' => 'America/Porto_Acre',
            '-18000' => 'America/Porto_Acre',
            '-7200' => 'America/Goose_Bay',
            '-10800' => 'America/Halifax',
            '14400' => 'Asia/Baghdad',
            '-32400' => 'America/Anchorage',
            '-36000' => 'America/Anchorage',
            '-28800' => 'America/Anchorage',
            '21600' => 'Asia/Aqtobe',
            '18000' => 'Asia/Aqtobe',
            '25200' => 'Asia/Almaty',
            '10800' => 'Asia/Yerevan',
            '43200' => 'Asia/Anadyr',
            '46800' => 'Asia/Anadyr',
            '39600' => 'Asia/Anadyr',
            '0' => 'Atlantic/Azores',
            '-3600' => 'Atlantic/Azores',
            '7200' => 'Europe/London',
            '28800' => 'Asia/Brunei',
            '3600' => 'Europe/London',
            '-39600' => 'America/Adak',
            '32400' => 'Asia/Shanghai',
            '36000' => 'Asia/Choibalsan',
            '-21600' => 'America/Chicago',
            '-25200' => 'Chile/EasterIsland',
            '-43200' => 'Pacific/Kwajalein'
        );
        if (is_null($offset) && strlen($offset) === 0) {
            return $db;
        }
        return array_key_exists($offset, $db) ? $db[$offset] : false;
    }

    public static function getPageURL() {
        $pageURL = (@$_SERVER["HTTPS"] == "on") ? "https://" : "http://";
        if ($_SERVER["SERVER_PORT"] != "80") {
            $pageURL .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $_SERVER["REQUEST_URI"];
        } else {
            $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
        }
        return $pageURL;
    }

//You do not need to alter these functions
    public static function resizeThumbnailImage($thumb_image_name, $image, $width, $height, $start_width, $start_height, $scale = 1) {
        list($imagewidth, $imageheight, $imageType) = getimagesize($image);
        $imageType = image_type_to_mime_type($imageType);

        $newImageWidth = ceil($width * $scale);
        $newImageHeight = ceil($height * $scale);
        $newImage = imagecreatetruecolor($newImageWidth, $newImageHeight);
        switch ($imageType) {
            case "image/gif":
                $source = imagecreatefromgif($image);
                break;
            case "image/pjpeg":
            case "image/jpeg":
            case "image/jpg":
                $source = imagecreatefromjpeg($image);
                break;
            case "image/png":
            case "image/x-png":
                $source = imagecreatefrompng($image);
                break;
        }
        imagecopyresampled($newImage, $source, 0, 0, $start_width, $start_height, $newImageWidth, $newImageHeight, $width, $height);
        switch ($imageType) {
            case "image/gif":
                imagegif($newImage, $thumb_image_name);
                break;
            case "image/pjpeg":
            case "image/jpeg":
            case "image/jpg":
                imagejpeg($newImage, $thumb_image_name, 90);
                break;
            case "image/png":
            case "image/x-png":
                imagepng($newImage, $thumb_image_name);
                break;
        }
        chmod($thumb_image_name, 0777);
        return $thumb_image_name;
    }

    public static function parse_query_str($query) {

        $arr1 = explode('&', $query);
        $arr2 = array();

        foreach ($arr1 as $k => $v) {
            $arr = explode('=', $v);

            if (is_array($arr[0]) || strpos($arr[0], '%5B%5D')) {

                $key = str_replace("%5B%5D", "", $arr[0]);
                $arr2[$key][] = $arr[1];
            } else {
                $arr2[$arr[0]] = $arr[1];
            }
        }
        return $arr2;
    }

    public static function getJsDateFormta($php_format) {

        $dateFormats['Y-m-d'] = array('js' => 'yy-mm-dd', 'php' => 'Y-m-d', 'separator' => '-', 'iso' => 'YYYY-MM-DD');
        $dateFormats['Y/m/d'] = array('js' => 'yy/mm/dd', 'php' => 'Y/m/d', 'separator' => '/', 'iso' => 'YYYY/MM/DD');
        $dateFormats['Y.m.d'] = array('js' => 'yy.mm.dd', 'php' => 'Y.m.d', 'separator' => '.', 'iso' => 'YYYY.MM.DD');
        $dateFormats['m-d-Y'] = array('js' => 'mm-dd-yy', 'php' => 'm-d-Y', 'separator' => '-', 'iso' => 'MM-DD-YYYY');
        $dateFormats['m/d/Y'] = array('js' => 'mm/dd/yy', 'php' => 'm/d/Y', 'separator' => '/', 'iso' => 'MM/DD/YYYY');
        $dateFormats['m.d.Y'] = array('js' => 'mm.dd.yy', 'php' => 'm.d.Y', 'separator' => '.', 'iso' => 'MM.DD.YYYY');
        $dateFormats['d-m-Y'] = array('js' => 'dd-mm-yy', 'php' => 'd-m-Y', 'separator' => '-', 'iso' => 'DD-MM-YYYY');
        $dateFormats['d/m/Y'] = array('js' => 'dd/mm/yy', 'php' => 'd/m/Y', 'separator' => '/', 'iso' => 'DD/MM/YYYY');
        $dateFormats['d.m.Y'] = array('js' => 'dd.mm.yy', 'php' => 'd.m.Y', 'separator' => '.', 'iso' => 'DD.MM.YYYY');

        if (!empty($php_format)) {
            if (array_key_exists($php_format, $dateFormats)) {
                return $dateFormats[$php_format]['js'];
            }
        }
        return $dateFormats['d.m.Y']['js'];
    }
    
    public static function getJsDatePickerFormta($php_format) {

        $dateFormats['Y-m-d'] = array('js' => 'yyyy-mm-dd', 'php' => 'Y-m-d', 'separator' => '-', 'iso' => 'YYYY-MM-DD');
        $dateFormats['Y/m/d'] = array('js' => 'yyyy/mm/dd', 'php' => 'Y/m/d', 'separator' => '/', 'iso' => 'YYYY/MM/DD');
        $dateFormats['Y.m.d'] = array('js' => 'yyyy.mm.dd', 'php' => 'Y.m.d', 'separator' => '.', 'iso' => 'YYYY.MM.DD');
        $dateFormats['m-d-Y'] = array('js' => 'mm-dd-yyyy', 'php' => 'm-d-Y', 'separator' => '-', 'iso' => 'MM-DD-YYYY');
        $dateFormats['m/d/Y'] = array('js' => 'mm/dd/yyyy', 'php' => 'm/d/Y', 'separator' => '/', 'iso' => 'MM/DD/YYYY');
        $dateFormats['m.d.Y'] = array('js' => 'mm.dd.yyyy', 'php' => 'm.d.Y', 'separator' => '.', 'iso' => 'MM.DD.YYYY');
        $dateFormats['d-m-Y'] = array('js' => 'dd-mm-yyyy', 'php' => 'd-m-Y', 'separator' => '-', 'iso' => 'DD-MM-YYYY');
        $dateFormats['d/m/Y'] = array('js' => 'dd/mm/yyyy', 'php' => 'd/m/Y', 'separator' => '/', 'iso' => 'DD/MM/YYYY');
        $dateFormats['d.m.Y'] = array('js' => 'dd.mm.yyyy', 'php' => 'd.m.Y', 'separator' => '.', 'iso' => 'DD.MM.YYYY');

        if (!empty($php_format)) {
            if (array_key_exists($php_format, $dateFormats)) {
                return $dateFormats[$php_format]['js'];
            }
        }
        return $dateFormats['d.m.Y']['js'];
    }

    public static function getTimeFormat($timeOptsFormat) {
        // print_r($timeFormat);
        $timeFormat['G:i'] = array('js' => 'H:mm');
        $timeFormat['h:i a'] = array('js' => 'hh:mm tt');
        $timeFormat['H:i'] = array('js' => 'HH:mm');
        $timeFormat['h:i A'] = array('js' => 'hh:mm TT');
        $timeFormat['g:i a'] = array('js' => 'h:mm tt');
        $timeFormat['g:i A'] = array('js' => 'h:mm TT');
        if (!empty($timeFormat)) {
            if (array_key_exists($timeOptsFormat, $timeFormat)) {
                return $timeFormat[$timeOptsFormat]['js'];
            }
        }
        return $timeFormat['H:i']['js'];
    }

    public static function getISODateFormta($php_format) {

        $dateFormats['Y-m-d'] = array('js' => 'yy-mm-dd', 'php' => 'Y-m-d', 'separator' => '-', 'iso' => 'YYYY-MM-DD');
        $dateFormats['Y/m/d'] = array('js' => 'yy/mm/dd', 'php' => 'Y/m/d', 'separator' => '/', 'iso' => 'YYYY/MM/DD');
        $dateFormats['Y.m.d'] = array('js' => 'yy.mm.dd', 'php' => 'Y.m.d', 'separator' => '.', 'iso' => 'YYYY.MM.DD');
        $dateFormats['m-d-Y'] = array('js' => 'mm-dd-yy', 'php' => 'm-d-Y', 'separator' => '-', 'iso' => 'MM-DD-YYYY');
        $dateFormats['m/d/Y'] = array('js' => 'mm/dd/yy', 'php' => 'm/d/Y', 'separator' => '/', 'iso' => 'MM/DD/YYYY');
        $dateFormats['m.d.Y'] = array('js' => 'mm.dd.yy', 'php' => 'm.d.Y', 'separator' => '.', 'iso' => 'MM.DD.YYYY');
        $dateFormats['d-m-Y'] = array('js' => 'dd-mm-yy', 'php' => 'd-m-Y', 'separator' => '-', 'iso' => 'DD-MM-YYYY');
        $dateFormats['d/m/Y'] = array('js' => 'dd/mm/yy', 'php' => 'd/m/Y', 'separator' => '/', 'iso' => 'DD/MM/YYYY');
        $dateFormats['d.m.Y'] = array('js' => 'dd.mm.yy', 'php' => 'd.m.Y', 'separator' => '.', 'iso' => 'DD.MM.YYYY');

        if (!empty($php_format)) {
            if (array_key_exists($php_format, $dateFormats)) {
                return $dateFormats[$php_format]['iso'];
            }
        }
        return $dateFormats['d.m.Y']['iso'];
    }

    public static function dateToTimestamp($stFormat, $stData) {

        $aDataRet = array();

        $aPieces = preg_split('[\.|-| |:|/]', $stFormat);
        $aDatePart = preg_split('[\.|-| |:|/]', $stData);

        foreach ($aPieces as $key => $chPiece) {
            switch ($chPiece) {
                case 'd':
                case 'j':
                    $aDataRet['day'] = $aDatePart[$key];
                    break;

                case 'F':
                case 'M':
                case 'm':
                case 'n':
                    $aDataRet['month'] = @$aDatePart[$key];
                    break;

                case 'o':
                case 'Y':
                case 'y':
                    $aDataRet['year'] = @$aDatePart[$key];
                    break;

                case 'g':
                case 'G':
                case 'h':
                case 'H':
                    $aDataRet['hour'] = $aDatePart[$key];

                    break;

                case 'i':
                    $aDataRet['minute'] = $aDatePart[$key];
                    break;

                case 's':
                    $aDataRet['second'] = $aDatePart[$key];
                    break;
            }
        }
        
        if(empty($aDataRet['day'])){
            $aDataRet['day'] = 0;
        }

        return mktime(@$aDataRet['hour'], @$aDataRet['minute'], 0, $aDataRet['month'], $aDataRet['day'], $aDataRet['year']);
    }

    public static function getCurrensySimbol($code) {
        if (!empty($code) && array_key_exists($code, self::$currencies)) {
            return self::$currencies[$code]['symbol'];
        } else {
            return $code;
        }
    }

    public static function currenctFormat($code, $price) {
        if (!empty($code) && array_key_exists($code, self::$currencies)) {
            return self::$currencies[$code]['symbol'] . ' ' . $price;
        } else {
            return $code . ' ' . $price;
        }
    }

    public static function replaceToken($searhing_in, $replacement) {

        foreach ($replacement as $k => $v) {
            if (!empty(self::$tokens[$k])) {
                $token = self::$tokens[$k];
                $searhing_in = str_replace($token, $v, $searhing_in);
            }
        }

        return $searhing_in;
    }

    public static function replaceInvoiceToken($searhing_in, $replacement) {

        foreach ($replacement as $k => $v) {
            if (!empty(self::$invoice_tokens[$k])) {
                $token = self::$invoice_tokens[$k];
                $searhing_in = str_replace($token, $v, $searhing_in);
            }
        }

        return $searhing_in;
    }

    public static function incrementalHash($len = 10) {

        return rand(pow(10, $len - 1), pow(10, $len) - 1);
    }

    public static function getweek_first_last_date() {
        $cur_date = time(); // Change to whatever date you need
        // Get the day of the week: Sunday = 0 to Saturday = 6
        $dotw = date('w', $cur_date);
        if ($dotw > 1) {
            $pre_monday = $cur_date - (($dotw - 1) * 24 * 60 * 60);
            $next_sunday = $cur_date + ((7 - $dotw) * 24 * 60 * 60);
        } else if ($dotw == 1) {
            $pre_monday = $cur_date;
            $next_sunday = $cur_date + ((7 - $dotw) * 24 * 60 * 60);
        } else if ($dotw == 0) {
            $pre_monday = $cur_date - (6 * 24 * 60 * 60);
            ;
            $next_sunday = $cur_date;
        }

        $date_array = array();
        $date_array['start_date_of_week'] = $pre_monday;
        $date_array['end_date_of_week'] = $next_sunday;

        return $date_array;
    }

    public static function getHD($start_date, $end_date, $option_arr_values) {

        $hours = ($end_date - $start_date) / (60 * 60);


        $days = 0;
        $calculate_type = $option_arr_values['calculate_type'];

        switch ($calculate_type) {
            case 'perday':
                $days = ($end_date - $start_date) / (24 * 60 * 60);

                if ($hours >= 24) {

                    $d = floor($hours / 24);
                } else {
                    $d = 1;
                }
                $h = $hours - $d * 24;

                //echo $hours .'-'. ($d * 24).'|';

                if ($h > 2) {

                    $days = ceil($days);
                } else {
                    $days = floor($days);
                }
                if ($days == 0) {
                    $days = 1;
                }
                $hours = 0;
                break;
            case 'perhour':
                $days = 0;
                break;
            case 'both':
                if ($hours >= 24) {
                    $days = floor($hours / 24);
                }
                $hours = $hours - $days * 24;
                break;
        }
        return array('h' => $hours, 'd' => $days);
    }

    public static function friendlyURL($str, $divider = '-') {
        $str = mb_strtolower($str, mb_detect_encoding($str)); // change everything to lowercase
        $str = trim($str); // trim leading and trailing spaces
        $str = preg_replace('/[_|\s]+/', $divider, $str); // change all spaces and underscores to a hyphen
        $str = preg_replace('/\x{00C5}/u', 'AA', $str);
        $str = preg_replace('/\x{00C6}/u', 'AE', $str);
        $str = preg_replace('/\x{00D8}/u', 'OE', $str);
        $str = preg_replace('/\x{00E5}/u', 'aa', $str);
        $str = preg_replace('/\x{00E6}/u', 'ae', $str);
        $str = preg_replace('/\x{00F8}/u', 'oe', $str);
        $str = preg_replace('/[^a-z\x{0400}-\x{04FF}0-9-]+/u', '', $str); // remove all non-cyrillic, non-numeric characters except the hyphen
        $str = preg_replace('/[-]+/', $divider, $str); // replace multiple instances of the hyphen with a single instance
        $str = preg_replace('/^-+|-+$/', '', $str); // trim leading and trailing hyphens
        return $str;
    }

}
?>