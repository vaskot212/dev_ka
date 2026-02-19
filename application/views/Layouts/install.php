<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"></meta>
        <link rel="shortcut icon" href="application/web/admin/images/favicon.ico">
            <?php
            foreach ($this->controller->css as $css) {
                echo '<link type="text/css" rel="stylesheet" href="' . $css['path'] . $css['file'] . '" />';
            }
            foreach ($this->controller->js as $js) {
                echo '<script type="text/javascript" src="' . $js['path'] . $js['file'] . '"></script>';
            }
            ?>
    </head>
    <body class="hold-transition skin-blue layout-boxed sidebar-mini">
        <div class="wrapper">
            <div class="content-wrapper no-margin">
                <?php require $content_tpl; ?>
            </div>
            <footer class="main-footer  no-margin">
                <div class="pull-right hidden-xs">
                    <b>Version</b> 2.0
                </div>
                <strong>Copyright &copy; 2022 <a href="https://www.gzscripts.com/">GZ Scripts</a>.</strong> All rights
                reserved.
            </footer>
        </div>
    </body>
</html>