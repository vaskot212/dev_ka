<select
  required="required"
  id="return_location"
  class="form-select input-sm"
  name="return_location"
  <?php echo (!empty($_POST['return_to_pickup_location']) && (int)$_POST['return_to_pickup_location'] === 1) ? 'disabled="disabled"' : ''; ?>
  data-rule-required="true"
>
  <option value="">---</option>

  <?php
  $langId = !empty($tpl['select_language']['id']) ? (int)$tpl['select_language']['id'] : 3;
  $selectedReturn = !empty($_POST['return_location']) ? (int)$_POST['return_location'] : 0;

  $i = 1;
  if (!empty($tpl['location']) && is_array($tpl['location'])):
    foreach ($tpl['location'] as $value):

      $id = !empty($value['id']) ? (int)$value['id'] : 0;
      if ($id <= 0) continue;

      // Name (prefer new shape: $value['name'], fallback to legacy i18n shape)
      $name = '';
      if (!empty($value['name'])) {
        $name = $value['name'];
      } elseif (!empty($value['i18n'][$langId]['location'])) {
        $name = $value['i18n'][$langId]['location'];
      }

      // Region name (optional)
      $regionName = '';
      if (!empty($value['region_name'])) {
        $regionName = $value['region_name'];
      } elseif (!empty($value['region_i18n'][$langId]['title'])) {
        $regionName = $value['region_i18n'][$langId]['title'];
      }

      $label = trim($name);
      if ($regionName) $label .= ' - ' . trim($regionName);

      if ($label === '') continue;
  ?>
      <option
        value="<?php echo $id; ?>"
        data-key="<?php echo $i; ?>"
        <?php echo ($selectedReturn === $id) ? 'selected="selected"' : ''; ?>
      >
        <?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?>
      </option>
  <?php
      $i++;
    endforeach;
  endif;
  ?>
</select>
