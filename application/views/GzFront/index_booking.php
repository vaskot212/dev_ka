<div id="gz-booking-item-car">
    <?php
    require 'booking_form.php';
    ?>
</div>
<?php /*
  <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $tpl['option_arr_values']['map_api_key']; ?>" ></script>
 */ ?>

<script type="text/javascript">
    var GzCarRentalScriptObj;


    (function () {

        "use strict";

        var isSafari = /Safari/.test(navigator.userAgent) && /Apple Computer/.test(navigator.vendor), loadCssHack = function (url, callback) {
            var link = document.createElement("link");
            link.type = "text/css";
            link.rel = "stylesheet";
            link.href = url;
            document.getElementsByTagName("head")[0].appendChild(link);
            var img = document.createElement("img");
            img.onerror = function () {
                if (callback && typeof callback === "function") {
                    callback();
                }
            };
            img.src = url;
        }, loadRemote = function (url, type, callback) {
            if (type === "css" && isSafari) {
                loadCssHack(url, callback);
                return;
            }
            var _element, _type, _attr, scr, s, element;
            switch (type) {
                case "css":
                    _element = "link";
                    _type = "text/css";
                    _attr = "href";
                    break;
                case "js":
                    _element = "script";
                    _type = "text/javascript";
                    _attr = "src";
                    break;
            }
            scr = document.getElementsByTagName(_element);
            s = scr[scr.length - 1];
            element = document.createElement(_element);
            element.type = _type;
            if (type == "css") {
                element.rel = "stylesheet";
            }
            if (element.readyState) {
                element.onreadystatechange = function () {
                    if (element.readyState == "loaded" || element.readyState == "complete") {
                        element.onreadystatechange = null;
                        if (callback && typeof callback === "function") {
                            callback();
                        }
                    }
                };
            } else {
                element.onload = function () {
                    if (callback && typeof callback === "function") {
                        callback();
                    }
                };
            }
            element[_attr] = url;
            s.parentNode.insertBefore(element, s.nextSibling);
        }, loadScript = function (url, callback) {
            loadRemote(url, "js", callback);
        }, loadCss = function (url, callback) {
            loadRemote(url, "css", callback);
        };
<?php
foreach ($this->controller->js as $js) {
    ?>
            loadScript("<?php echo (isset($js['remote']) && $js['remote'] ? NULL : INSTALL_URL) . $js['path'] . $js['file']; ?>", function () {
<?php } ?>

            var options = {
                server: "<?php echo INSTALL_URL; ?>",
                folder: "<?php echo INSTALL_FOLDER; ?>",
                month: "<?php echo date('n'); ?>",
                year: "<?php echo date('Y'); ?>",
                local: <?php echo $tpl['select_language']['id']; ?>,
                previous: '<?php echo __('previous'); ?>',
                next: '<?php echo __('next'); ?>',
                items_per_page: "<?php echo $tpl['option_arr_values']['items_per_page']; ?>",
                hide: 0,
                vertification_code_not_correct: "<?php echo __('vertification_code_not_correct'); ?>",
                show_captcha: "<?php echo $tpl['option_arr_values']['show_captcha']; ?>",
                is_subimt_car: 1,
                format: '<?php echo $tpl['option_arr_values']['time_format']; ?>',
                labelPrev: '<?php echo __('page_prev'); ?>',
                labelNext: '<?php echo __('page_next'); ?>',
                sitekey: '<?php echo $tpl['option_arr_values']['sitekey']; ?>',
            };
            GzCarRentalScriptObj = new GzCarRentalScript(options);
<?php
foreach ($this->controller->js as $js) {
    ?>
            });
<?php } ?>
    })();
</script>
