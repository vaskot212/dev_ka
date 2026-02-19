<?php
require 'component/header.php';
$tpl['show_region_tabs'] = true;
?>
<?php
if (empty($_REQUEST['subimt_search'])) {
    ?>
<div class="container-fluid contact-hero text-white">
        <section class="m-5">
        <div class="container ">
            <div class="row">
                <div class="col-md-1"></div>
                <div class="col-md-10">
                    <h1 class="addon-title">
                        <?php echo strip_tags($tpl['page']['i18n'][$tpl['select_language']['id']]['main_title']); ?>
                    </h1>
                    <div class="text-center">
                             <?php echo strip_tags($tpl['page']['i18n'][$tpl['select_language']['id']]['sub_title']); ?>
                    </div>
                    <!-- <div class="addon-wrapper mt-4">
                        <div class="hidden-xs clearfix">
                            <div class="progress">
                                <div aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"  class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" data-width="100%"></div>
                            </div>
                        </div>
                    </div> -->
                    <div class="col-md-1"></div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php } ?>
<style>
.reservation-page .tabs-search {
    padding-bottom: 10px;
    position: relative;
}
.reservation-page {
    background-color: rgb(239 242 241);
    border-radius: 24px !important;
}
</style>

<section id="maintitle">
    <!-- loading car results -->
    <div class="container" id="reservation-form-container-id">
        <div class="row">
            <div class="col-md-12">
                <div id="gz-booking-item-car">
                    <?php
                    if (empty($_REQUEST['subimt_search'])) {
                        ?>
                    <div class="mb-5 position-relative rounded-3 pl30 pr30 pb-5 reservation-page">
                        <?php
                        require 'component/search_form.php';
                        ?>
                     </div>
                        <?php
                    } else {
                        ?>
                        <div class="loader loader-curtain is-active" data-curtain-text="Finding the best results for you..."></div>
                        <form id="gz-offer-request-form">
                            <?php
                            foreach ($_POST as $name => $value) {
                                if (!in_array($name, array('controller', 'action'))) {
                                    if (is_array($value)) {
                                        foreach ($value as $k => $v) {
                                            ?>
                                            <input type="hidden" name="<?php echo $name; ?>[<?php echo $k; ?>]" value="<?php echo $v ?>" />
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <input type="hidden" name="<?php echo $name; ?>" value="<?php echo $value ?>" />
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </form>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>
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
        var options = {
            server: "<?php echo INSTALL_URL; ?>",
            folder: "<?php echo INSTALL_FOLDER; ?>",
            month: "<?php echo date('n'); ?>",
            year: "<?php echo date('Y'); ?>",
            local: <?php echo $tpl['select_language']['id']; ?>,
            is_subimt_search: '<?php echo (!empty($_REQUEST['subimt_search'])) ? '1' : '0'; ?>',
            previous: '<?php echo __('previous'); ?>',
            next: '<?php echo __('next'); ?>',
            items_per_page: "<?php echo $tpl['option_arr_values']['items_per_page']; ?>",
            hide: 0,
            format: '<?php echo $tpl['option_arr_values']['time_format']; ?>',
            labelPrev: '<?php echo __('page_prev'); ?>',
            labelNext: '<?php echo __('page_next'); ?>',
        };
        GzCarRentalScriptObj = new GzCarRentalScript(options);
    })();
</script>

<script>
window.toggleSearchModal = function () {
  const modal = document.getElementById('search-modal');
  if (!modal) {
    console.warn('[modal] #search-modal not found');
    return;
  }

  const isOpening = modal.classList.contains('hidden');
  modal.classList.toggle('hidden');

  document.body.style.overflow = isOpening ? 'hidden' : 'auto';
};
</script>
