<select required="required" type="text" id="return_location" class="form-control formSearchreturn p-0 m-0" name="return_location"  data-rule-required='true' placeholder="<?php echo __('pickup_location'); ?>" >
    <option val="">---</option>
    <?php
    $i = 1;
    foreach ($tpl['location'] as $key => $value) {
        ?>
        <option <?php echo (!empty($_POST['return_location']) && $_POST['return_location'] == $value['id']) ? "selected='selected'" : ''; ?> value="<?php echo $value['id']; ?>" data-key="<?php echo $i; ?>">
            <?php echo $value['i18n'][$tpl['select_language']['id']]['location']; ?>
        </option>
        <?php
        $i++;
    }
    ?>
</select>