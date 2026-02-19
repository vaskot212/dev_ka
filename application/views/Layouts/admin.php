<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"></meta>
        <link rel="shortcut icon" href="application/web/admin/images/favicon.ico">
        <title>Car Rental Script</title>
        <?php
        $user = $this->controller->getUser();

        foreach ($this->controller->css as $css) {
            echo '<link type="text/css" rel="stylesheet" href="' . (isset($css['remote']) && $css['remote'] ? NULL : INSTALL_URL) . $css['path'] . $css['file'] . '" />';
        }
        ?>
    </head>
    <body class="loading" data-layout-config='{"layoutBoxed":false, "leftSidebarCondensed":false, "leftSidebarScrollable":false,"darkMode":false, "showRightSidebarOnStart": true}'>
        <div class="wrapper">
            <?php
            require_once VIEWS_PATH . 'Layouts/admin/left_menu.php';
            ?>
            <div class="content-page">
                <div id="page-content-id" class="content">
                    <div id="preloader">
                        <div id="status">
                            <div class="bouncing-loader"><div></div><div></div><div></div></div>
                        </div>
                    </div>
                    <?php
                    require_once VIEWS_PATH . 'Layouts/admin/navbar_top.php';
                    ?>
                    <div id="page-container-id" class="container-fluid">
                        <?php
                        require $content_tpl;
                        ?>
                    </div>
                </div>
                <?php
                require_once VIEWS_PATH . 'Layouts/admin/footer.php';
                ?>
            </div>
        </div>
        <div id="container-url-id" style="display: none;"><?php echo INSTALL_URL; ?></div>
        <?php
        foreach ($this->controller->js as $js) {
            echo '<script type="text/javascript" src="' . (isset($js['remote']) && $js['remote'] ? NULL : INSTALL_URL) . $js['path'] . $js['file'] . '"></script>';
        }
        ?>
    </body>
</html>
