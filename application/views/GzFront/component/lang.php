<div id="server-id" style="display: none"><?php echo INSTALL_URL; ?></div>
<?php if (count($tpl['languages']) > 1) { ?>
    <div style="padding: 3px 8px 3px 3px;" class="gz-item col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="gz-nav">
            <div class="gz-container">
                <div class="gz-row">
                    <nav>
                        <div id="languages-block-top" class="gz-languages-block">
                            <div class="gz-current">
                                <span>
                                    <?php
                                    if (is_file(INSTALL_PATH . UPLOAD_PATH . 'flag/' . $tpl['select_language']['flag'])) {
                                        $is_flag = true;
                                        ?>
                                        <img src="<?php echo INSTALL_URL . UPLOAD_PATH . 'flag/' . $tpl['select_language']['flag']; ?>" />
                                        <?php
                                    } else {
                                        $is_flag = false;
                                        echo $tpl['select_language']['language'];
                                    }
                                    ?>
                                </span>
                            </div>
                            <ul id="first-languages" class="gz-languages-block_ul gz-toogle_content" style="display: none;">
                                <?php
                                foreach ($tpl['languages'] as $key => $value) {
                                    ?>
                                    <li>
                                        <a rel="<?php echo $value['id']; ?>" title="<?php echo $value['language']; ?>" href="#">
                                            <?php if (is_file(INSTALL_PATH . UPLOAD_PATH . 'flag/' . $value['flag'])) { ?>
                                                <img src="<?php echo INSTALL_URL . UPLOAD_PATH . 'flag/' . $value['flag']; ?>" />
                                                <?php
                                            } else {
                                                echo $value['language'];
                                            }
                                            ?>
                                        </a>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <br />
<?php } ?>