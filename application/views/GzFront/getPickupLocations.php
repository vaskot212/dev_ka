<div class="has-feedback">
    <select  data-rule-required="true" required="required"  id="pickup_location" class="form-control input-sm check-availability" name="pickup_location"    >
        <option value=""><?php echo __('select_location'); ?></option>
        <?php
        $i = 1;
        foreach ($tpl['location'] as $key => $value) {
            ?>
            <option <?php echo ((!empty($_SESSION['front_remember']['pickup_location']) && $_SESSION['front_remember']['pickup_location'] == $value['id']) || (empty($_SESSION['front_remember']['pickup_location']) && $value['id'] == '1')) ? "selected='selected'" : ''; ?> value="<?php echo $value['id']; ?>" data-key="<?php echo $i; ?>">
                <?php echo $value['i18n'][$tpl['select_language']['id']]['location']; ?>
            </option>
            <?php
            $i++;
        }
        ?>
    </select>
    <span class="fa fa-map-marker form-control-feedback" aria-hidden="true"></span>
</div>