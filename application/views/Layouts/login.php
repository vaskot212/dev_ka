<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
    <head>
        <?php
        foreach ($this->controller->css as $css) {
            echo '<link type="text/css" rel="stylesheet" href="' . $css['path'] . $css['file'] . '" />';
        }
        foreach ($this->controller->js as $js) {
            echo '<script type="text/javascript" src="' . $js['path'] . $js['file'] . '"></script>';
        }
        ?>
    </head>
    <body class="loading authentication-bg">
        <div id="error-status" class="error-signup"></div>
        <div class="account-pages mt-5 mb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <?php require $content_tpl; ?>
                </div>
                <footer class="footer footer-alt">
                    <div class="pull-right hidden-xs">
                        <b>Version</b> 2.0
                    </div>
                    <strong>Copyright &copy; 2022</strong> All rights
                    reserved.
                </footer>
            </div>
    </body>
</html>