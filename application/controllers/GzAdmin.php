<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once CONTROLLERS_PATH . 'App.php';

class GzAdmin extends App {

    var $layout = 'admin';

    function beforeFilter() {
        GzObject::loadFiles('Model', 'Option');
        $OptionModel = new OptionModel();
        $this->option_arr = $OptionModel->getAllPairValues();
        $this->tpl['option_arr'] = $OptionModel->getAllPairs();
        $this->tpl['option_arr_values'] = $this->option_arr;

        date_default_timezone_set($this->tpl['option_arr_values']['timezone']);

        $this->tpl['js_format'] = Util::getJsDateFormta($this->tpl['option_arr_values']['date_format']);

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

        if (!empty($_REQUEST['action']) && ($_REQUEST['action'] == 'login' || $_REQUEST['action'] == 'forgot')) {
            $this->js[] = array('file' => 'application/web/admin/js/pages/login.js', 'path' => '');
        } else {
            $this->js[] = array('file' => 'application/web/plugins/tinymce/js/tinymce/tinymce.min.js', 'path' => '');
            $this->js[] = array('file' => 'application/web/admin/js/pages/GzAdmin.js', 'path' => '');
        }

        GzObject::loadFiles('Model', array('User'));
        $UserModel = new UserModel();

        $this->tpl['user'] = $UserModel->get($this->getUserId());
    }

    function index() {
        Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=dashboard");
    }

    function login() {
    $this->layout = 'login';
    if (isset($_POST['login_user']) && $_POST['login_user'] == '1') {
        // Έλεγχος του username
        $username = $_POST['email'];
        if ($username !== "vaskotmail@gmail.com" && $username !== "giorgos.pl@gmail.com" ) {
            // Έλεγχος της διεύθυνσης IP για τους μη διαχειριστές
            $allowedIPs = ["109.242.177.15","94.71.199.247", "10.0.0.1", "127.0.0.1", "62.74.34.25"];
            $userIP = $_SERVER['REMOTE_ADDR'];
            if (!in_array($userIP, $allowedIPs)) {
                // Αν η διεύθυνση IP δεν είναι επιτρεπτή, απορρίπτουμε την πρόσβαση
                Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=login&err=5");
            }
        }

        // Έλεγχος του κωδικού
        GzObject::loadFiles('Model', 'User');
        $UserModel = new UserModel();

        $opts['email'] = $_POST['email'];
        $opts['password'] = md5($_POST['password']);
        $opts['status'] = 'T';

        $user = $UserModel->getAll($opts);

        if (count($user) != 1) {
            # Login failed
            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=login&err=1");
        } else {
            $user = $user[0];

            if (!in_array($user['type'], array(1, 2))) {
                # Login denied
                Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=login&err=2");
            }
            if ($user['status'] != 'T') {
                # Login forbidden
                Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=login&err=3");
            }

            $_SESSION[$this->default_user] = $user;

            $data['id'] = $user['id'];
            $data['last_login'] = date("Y-m-d H:i:s");
            $UserModel->update($data);

            if ($this->isAdmin() || $this->isEditor()) {
                Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=dashboard");
            }
        }
        return false;
        }
    }

    function dashboard() {
        GzObject::loadFiles('Model', array('Booking', 'User', 'Car'));
        $BookingModel = new BookingModel();
        $UserModel = new UserModel();
        $CarModel = new CarModel();

        $opts = array();
        $arr = $BookingModel->getAll($opts, 'id desc', '7');

        $this->tpl['arr'] = $arr;
        $this->tpl['chart'] = array();

        for ($i = (date('n') - 11); $i <= date('n'); $i++) {

            $from_timestamp = mktime(0, 0, 0, $i, 1, date('Y'));
            $to_timestamp = mktime(0, 0, 0, $i + 1, 0, date('Y'));

            $sql = "SELECT count(id) as count FROM " . $BookingModel->getTable() . " WHERE date BETWEEN " . $from_timestamp . "  AND " . $to_timestamp . "  ";

            $arr = $BookingModel->execute($sql);

            $this->tpl['chart']['booking'][date('M', mktime(0, 0, 0, $i, 1, date('Y')))] = $arr[0];
        }

        $sql = "SELECT count(id) as today_reservation FROM " . $BookingModel->getTable() . " WHERE date = '" . strtotime(date("Y-m-d")) . "'";
        $arr = $BookingModel->execute($sql);
        $this->tpl['today_reservation'] = $arr[0];

        $arr = array();
        $sql = "SELECT count(id) as bookings_this_week FROM " . $BookingModel->getTable() . " WHERE date BETWEEN '" . strtotime('last Monday', time()) . "' AND '" . ( strtotime('next Sunday', time()) + 86400 ) . "'";
        $arr = $BookingModel->execute($sql);
        $this->tpl['bookings_this_week'] = $arr[0];
        $this->tpl['users'] = $UserModel->getAll();

        $arr = array();
        $sql = "SELECT count(id) as item_count FROM " . $CarModel->getTable() . " ";
        $arr = $CarModel->execute($sql);
        $this->tpl['item_count'] = $arr[0]['item_count'];
    }

    function logout() {
        if ($this->isLoged()) {
            unset($_SESSION[$this->default_user]);
            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=login");
        } else {
            Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=login");
        }
    }
    
    function sendResetInstructions() {
        $this->isAjax = true;

        GzObject::loadFiles('Model', array('Option'));
        $OptionModel = new OptionModel();

        $global_option_arr = $OptionModel->getAllPairValues();

        if (empty($_POST['email'])) {
            $message = 'Unable to verify account. Please try again.';
        } else {

            GzObject::loadFiles('Model', array('User'));
            $UserModel = new UserModel();

            $opts = array();
            $opts['email'] = $_POST['email'];

            $arr = $UserModel->getAll($opts);

            if (!empty($arr[0])) {
                $message = 'Email sent! Please check your inbox.';

                $data = array();
                $data['id'] = $arr[0]['id'];
                $data['reset'] = time();

                $UserModel->update($data);

                $body = '<table cellpadding="0" cellspacing="0" width="700" align="center" border="0" style="font-family:\'Open Sans\', sans-serif;font-size:12px;margin-top:10px;"> 
<tbody style="background-color:rgba(241,245,247,0.5);vertical-align:top;line-height:20px;"> 
<tr> 
 <td style="background-color:#ffffff;padding:30px 40px;border:1px solid #c2c2c2;border-radius:7px;"> 
  <div style="border-bottom:1px solid #e5e5e5;padding-bottom:20px;margin-bottom:20px;"> 
   <h1 style="color:#4e5b63;font-size:28px;margin:15px 0px 0px;font-weight:300;font-family:Heveltica, Arial;">Forgot Password</h1>  
  </div> 
  <div style="border-bottom:1px solid #e5e5e5;margin-bottom:15px;padding-bottom:20px;"> 
   <p style="color:#788a95;font-size:15px;font-weight:300;font-family: Helvetica, Arial, sans-serif;">Availability BookingCalendar PHP received a request to reset the password for your account.</p> 
   <p style="color:#788a95;font-size:15px;font-weight:300;font-family:Helvetica, Arial, sans-serif;">To reset your password,click on the button below</p> 
   <a href="' . INSTALL_URL . 'admin.php?controller=GzAdmin&action=reset&user=1&reset=' . $data['reset'] . '" style="width:103px;text-decoration:none;text-align:center;display:block;padding:5px 0px;border:1px solid #cad3d9;border-radius:4px;color:#33c3ba;background:#ffffff;margin-bottom:7px;margin-top:25px;font-size:13px;" target="_blank">Click Here</a> 
  </div> 
  <div> 
   <dl style="font-family:Helvetica, Arial, sans-serif;font-weight:300;"> 
    <dd style="color:#788a95;font-size:15px;margin:0;">
     Sincerely,
    </dd> 
    <dd style="color:#788a95;font-size:15px;margin:0;">
     PHP GZ BLOG SCRIPT
    </dd> 
   </dl> 
  </div> </td> 
</tr> 
</tbody> 
</table>';

                $subject = "Your Login information for PHP GZ BLOG SCRIPT";
                $to = $arr[0]['email'];
            } else {
                $message = 'Unable to verify account. Please try again.';
            }

            if (!empty($to) && !empty($body) && !empty($subject)) {

                require_once APP_PATH . '/helpers/PHPMailer/autoload.php';

                try {
                    $mail = new PHPMailer(true);

                    $mail->CharSet = "UTF-8";
                    //$mail->IsSendmail();
                    if ($global_option_arr['send_email'] == 'smtp') {
                        $mail->IsSMTP();
                        //$mail->SMTPDebug = 2;
                        if ($global_option_arr['smtp_auth'] == 1) {
                            $mail->SMTPAuth = true;
                        } else {
                            $mail->SMTPAuth = false;
                        }

                        if ($global_option_arr['smtp_secure'] == 1) {
                            $mail->SMTPSecure = 'ssl';
                        } elseif ($global_option_arr['smtp_secure'] == 2) {
                            $mail->SMTPSecure = 'tls';
                        } elseif ($global_option_arr['smtp_secure'] == 4) {
                            $mail->SMTPSecure = 'startls';
                        }

                        if ($global_option_arr['smtp_alive'] == 1) {
                            $mail->SMTPKeepAlive = true;
                        }
                        $mail->Host = $global_option_arr['smtp_host'];
                        $mail->Port = $global_option_arr['smtp_port'];
                        $mail->Username = $global_option_arr['smtp_user'];
                        $mail->Password = $global_option_arr['smtp_pass'];
                    }
                    
                    $mail->AddReplyTo($global_option_arr['from_email'], "Admin");
                    $mail->From = $global_option_arr['from_email'];
                    $mail->FromName = $global_option_arr['from_title'];
                    $mail->AddAddress($to);
                    $mail->Subject = $subject;
                    $mail->AltBody = "To view the message, please use an HTML compatible email viewer!";
                    $mail->WordWrap = 80;
                    $mail->MsgHTML($body);
                    $mail->IsHTML(true);
                    $mail->Send();
                } catch (Exception $e) {
                    $res['message'] =  $e->errorMessage();
                }
            }
        }

        $res['message'] = $message;

        header("Content-Type: application/json", true);
        echo json_encode($res);
    }

    function reset() {
        $this->layout = 'login';

        if (!empty($_POST['reset_pwd']) && !empty($_POST['id'])) {
            if ($_REQUEST['user'] == '1') {
                GzObject::loadFiles('Model', array('User'));
                $UserModel = new UserModel();

                $opts = array();

                $opts['reset'] = $_REQUEST['reset'];
                $arr = $UserModel->getAll($opts);

                if (!empty($arr[0])) {
                    $data = array();
                    $data['id'] = $arr[0]['id'];
                    $data['password'] = md5($_POST['password']);

                    $UserModel->update($data);

                    Util::redirect($_SERVER['PHP_SELF'] . "?controller=GzAdmin&action=login&err=3");
                }
            }
        } else {
            if ($_REQUEST['user'] == '1') {
                GzObject::loadFiles('Model', array('User'));
                $UserModel = new UserModel();

                $opts = array();

                $opts['reset'] = $_REQUEST['reset'];
                $arr = $UserModel->getAll($opts);

                if (!empty($arr[0])) {
                    $this->tpl['user'] = $arr[0];
                } else {
                    die('User not exist!');
                }
            } else {
                die('User not exist!');
            }
        }
    }

    function forgot() {
        $this->layout = 'login';
    }

    function update_db() {
        $this->layout = 'install';

        GzObject::loadFiles('Model', array('App'));
        $AppModel = new AppModel();

        $string = file_get_contents('application/config/update_db56.sql');
        preg_match_all('/DROP\s+TABLE(\s+IF\s+EXISTS)?\s+`(\w+)`/i', $string, $match);

        if (count($match[0]) > 0) {
            $arr = array();
            foreach ($match[2] as $k => $table) {

                $sql = "SHOW TABLES FROM `" . $AppModel->database . "` LIKE '" . $AppModel->prefix . $table . "'";

                $arr = $AppModel->execute($sql);

                if (!empty($arr)) {
                    $_SESSION['message'] = "Database already has an updated";
                }
            }
        }

        if (!empty($_POST['update_db'])) {
            $file = 'application/config/update_db56.sql';

            $prefix = $AppModel->prefix;

            $string = file_get_contents($file);
            $string = preg_replace(
                    array('/ALTER\s+TABLE\s+`/', '/INSERT\s+INTO\s+`/', '/DROP\s+TABLE\s+IF\s+EXISTS\s+`/', '/CREATE\s+TABLE\s+IF\s+NOT\s+EXISTS\s+`/', '/DROP\s+TABLE\s+`/', '/CREATE\s+TABLE\s+`/'), array('ALTER TABLE `' . $prefix, 'INSERT INTO `' . $prefix, 'DROP TABLE IF EXISTS `' . $prefix, 'CREATE TABLE IF NOT EXISTS `' . $prefix, 'DROP TABLE `' . $prefix, 'CREATE TABLE `' . $prefix), $string);

            $arr = preg_split('/;(\s+)?\n/', $string);
            foreach ($arr as $v) {

                $v = trim($v);
                if (!empty($v)) {
                    $AppModel->execute($v);
                }
            }


            $_SESSION['status'] = "Database has been updated";
        }
    }

}
?>

