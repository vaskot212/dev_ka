<?php
if (isset($tpl['paginator'])) {
    $pagelink = 10;
    $page = isset($_REQUEST['page']) ? $_REQUEST['page'] : 1;
    ?>
    <div class="col-sm-12 col-md-12">
        <ul class="paginate pag5 clearfix">
            <?php
            if ($page > 1) {
                ?>
                <li class="navpage">
                    <a class="page gradient" href="javascript:" data-page="<?php echo ($page - 1); ?>"><?php echo __('page_prev'); ?></a>
                </li>
                <?php
            }
            for ($i = 1; $i <= $tpl['paginator']['pages']; $i++) {
                if ($page == $i) {
                    ?>
                    <li class="current">
                        <?php echo $i; ?>
                    </li>
                    <?php
                } else {
                    if (($i > $page) && ($i < ($page + $pagelink)) || ($i < $page) && ($i > ($page - $pagelink))) {
                        ?>
                        <li>
                            <a class="page gradient" href="javascript:" class="page gradient" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php
                    }
                    if (($i == $tpl['paginator']['pages']) && ($page < ($tpl['paginator']['pages'] - $pagelink + 1))) {
                        ?>
                        ...
                        <li>
                            <a  class="page gradient" href="javascript:" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php
                    }
                    if (($i == 1) && ($page > ($pagelink))) {
                        ?>
                        <li>
                            <a class="page gradient" href="javascript:" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        ...
                        <?php
                    }
                }
            }
            if ($page < $tpl['paginator']['pages']) {
                ?>
                <li class="navpage">
                    <a class="page gradient" href="javascript:" data-page="<?php echo ($page + 1); ?>"><?php echo __('page_next'); ?></a>
                </li>
                <?php
            }
            ?>
        </ul>
    </div>
    <?php
}
?>