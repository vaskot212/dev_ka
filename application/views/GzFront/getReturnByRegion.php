<select type="text" id="return_location" class="form-select input-sm" name="return_location" <?php echo ($_POST['return_to_pickup_location'] == 1) ? "disabled=disabled" : ""; ?>  data-rule-required='true' placeholder="<?php echo __('pickup_location'); ?>" >
    <option value=""><?php echo __('select_location'); ?></option>
    <?php
    $i = 1;
    foreach ($tpl['location'] as $key => $value) {
        ?>
        <option <?php echo ((!empty($_SESSION['front_remember']['return_location']) && $_SESSION['front_remember']['return_location'] == $value['id']) || (empty($_SESSION['front_remember']['pickup_location']) && $value['id'] == '1')) ? "selected='selected'" : ''; ?> value="<?php echo $value['id']; ?>" data-key="<?php echo $i; ?>">
            <?php echo $value['i18n'][$tpl['select_language']['id']]['location']; ?>
        </option>
        <?php
        $i++;
    }
    ?>
</select>