<div class="navbar-custom">
    <ul class="list-unstyled topbar-menu float-end mb-0">
        <li class="dropdown notification-list">
            <a class="nav-link dropdown-toggle nav-user arrow-none me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false"
               aria-expanded="false">
                <span class="account-user-avatar"> 
                    <?php if (is_file(INSTALL_PATH . UPLOAD_PATH . 'avatar/' . $tpl['user']['avatar'])) { ?>
                        <img class="rounded-circle" src="<?php echo INSTALL_URL . UPLOAD_PATH . 'avatar/' . $tpl['user']['avatar']; ?>" />
                    <?php } else {
                        ?>
                        <img class="rounded-circle" src="<?php echo INSTALL_URL . 'application/web/admin/images/users/no-image.png'; ?>" />
                    <?php }
                    ?>
                </span>
                <span>
                    <span class="account-user-name"><?php echo $tpl['user']['first'] . ' ' . $tpl['user']['last']; ?></span>
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animated topbar-dropdown-menu profile-dropdown">
                <div class=" dropdown-header noti-title">
                    <h6 class="text-overflow m-0"><?php echo __('welcome'); ?> !</h6>
                </div>
                <?php
                if (!empty($tpl['user'])) {
                    ?>
                    <a href="<?php echo INSTALL_URL ?>admin.php?controller=GzUser&action=edit&id=<?php echo $tpl['user']['id']; ?>" class="dropdown-item notify-item my-account-user" data-id="<?php echo $tpl['user']['id']; ?>">
                        <i class="mdi mdi-account-circle me-1"></i>
                        <span><?php echo __('my_account'); ?></span>
                    </a>
                    <?php
                }
                ?>
                <?php
                if (!empty($tpl['user'])) {
                    ?>
                    <a href="<?php echo INSTALL_URL ?>admin.php?controller=GzSettings&action=index" class="dropdown-item notify-item nav-top-settings">
                        <i class="mdi mdi-account-edit me-1"></i>
                        <span><?php echo __('settings'); ?></span>
                    </a>
                    <?php
                }
                ?>
                <a href="<?php echo INSTALL_URL ?>admin.php?controller=GzAdmin&action=logout" class="dropdown-item notify-item">
                    <i class="mdi mdi-logout me-1"></i>
                    <span><?php echo __('logout'); ?></span>
                </a>
            </div>
        </li>
    </ul>
    <button class="button-menu-mobile open-left">
        <i class="mdi mdi-menu"></i>
    </button>
</div>