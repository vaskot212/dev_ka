<style>
/* layout shift when modal is opened */
body.modal-open {
  padding-right: 0 !important;
}
.car-icons__item {
    max-width: 20px;
}
</style>

<?php if ($tpl['select_language']['id'] != 50) { ?>
<?php
$count = count($tpl['cars']);
if ($count > 0) {
?>
<div class="row g-4"> <!-- ROW for 3 columns -->

<?php
  foreach ($tpl['cars'] as $key => $value) {

    $hasImage = !empty($value['cargallery'][0]['medium']);
    if ($hasImage) {
      $file = UPLOAD_PATH . 'cars/medium/' . $value['cargallery'][0]['medium'];
    }

    $carId = isset($value['id']) ? (int)$value['id'] : $key; // fallback
?>
<!-- COLUMN -->
<div class="col-lg-4 col-md-6 col-12">

  <div class="card shadow-sm border-0 rounded-4 h-100 item-cr-list tr-<?php echo $value['transmission']; ?> type-<?php echo $value['type_id']; ?>">
    <div class="row g-0 align-items-stretch">

      <!-- Image -->
      <div class="col-12 p-3 d-flex align-items-center justify-content-center position-relative overflow-hidden">

        <!-- Background behind car -->
        <div
          class="position-absolute start-0 w-100"
          style="
            height:25%;
            top:100px;
            z-index:0;
            background-image:url('<?php echo INSTALL_URL ?>application/web/img/new/icons/car-bg.svg');
            background-repeat:no-repeat;
            background-position:unset;
            background-size:contain;
          "
          aria-hidden="true">
        </div>

        <!-- Foreground content -->
        <div class="rounded-3 w-100 text-center position-relative" style="z-index:1;">
          <?php
            // Highlighted attribute
            $targetId  = 8; $cssClass  = 'features-green'; $iconFile  = 'guaranteed-car-model.svg';
            if (!empty($value['attributes'])) {
                foreach ($value['attributes'] as $attribute) {
                    if ((int)$attribute['id'] === (int)$targetId) {
                        $langId = $tpl['select_language']['id'] ?? null;
                        $title  = $attribute['i18n'][$langId]['title'] ?? '';
                        $desc   = $attribute['i18n'][$langId]['description'] ?? $title;
                        ?>
                        <div class="<?php echo $cssClass; ?> frequently-hired mb-3 d-inline-flex align-items-center gap-2">
                          <img src="<?php echo INSTALL_URL ?>application/web/img/new/icons/<?php echo $iconFile; ?>"
                               alt="<?php echo htmlspecialchars($desc); ?>">
                          <span><?php echo htmlspecialchars($title); ?></span>
                        </div>
                        <?php
                        break;
                    }
                }
            }
          ?>

          <?php if ($hasImage && file_exists($file)) { ?>
            <img
              src="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/medium/<?php echo $value['cargallery'][0]['medium']; ?>"
              class="img-fluid mx-auto d-block"
              alt="<?php echo htmlspecialchars($value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']); ?>">

            <?php
            if (!empty($tpl['cars'][$key]['cargallery'])) {
              foreach ($tpl['cars'][$key]['cargallery'] as $idx => $valueimg) {
                if ($idx > 0 && !empty($valueimg['medium'])) { ?>
                  <a style="display:none"
                     href="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/original/<?php echo $valueimg['medium']; ?>"
                     class="gz-gallery"
                     rel="group<?php echo (int)$valueimg['car_id']; ?>">
                  </a>
                <?php }
              }
            }
            ?>

          <?php } else { ?>
            <img src="<?php echo INSTALL_URL ?>application/web/img/no-image.png" class="img-fluid mx-auto d-block" alt="No image">
          <?php } ?>
        </div>
      </div>

      <!-- Content -->
      <div class="col-12">
        <div class="card-body h-100 d-flex flex-column">

          <!-- Title -->
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <h3 class="h5 fw-semibold mb-1">
                <?php echo $value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']; ?>
              </h3>

              <span class="bg-light text-dark">
                <i class="bi bi-car-front-fill me-1"></i>
                <?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?>
              </span>
            </div>
          </div>

          <hr class="my-2">

          <!-- Icons -->
          <?php
            $bigBags   = isset($value['large_bags']) ? (int)$value['large_bags'] : ((int)$value['bags_large'] ?? 0);
            $smallBags = isset($value['small_bags']) ? (int)$value['small_bags'] : ((int)$value['bags'] ?? 0);
            $tShort    = __('transmission_short_array');
          ?>

          <div class="car-icons d-flex flex-wrap gap-4 justify-content-lg-around mb-3">

            <!-- Doors -->
            <div class="car-icons__item d-flex flex-column align-items-center text-center">
              <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 3.5H14.5C16 3.5 17.25 4.75 17.25 6.25V19.5H6V3.5Z" stroke="#474747" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M4.75 19.5H18.5" stroke="#474747" stroke-width="1.2" stroke-linecap="round"/>
                <path d="M14 11.25H14.01" stroke="#474747" stroke-width="2" stroke-linecap="round"/>
              </svg>
              <small class="text-muted mt-1"><?php echo (int)$value['doors'].' '.__('doors'); ?></small>
            </div>

            <!-- Seats -->
            <div class="car-icons__item d-flex flex-column align-items-center text-center">
                 <svg width="19" height="23" viewBox="0 0 19 23" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M9.5 12.6125C11.967 12.6125 14.3294 13.4955 16.0674 15.0607C17.8043 16.6251 18.7753 18.7415 18.7754 20.9426C18.7754 21.1989 18.6622 21.4506 18.4521 21.6398C18.2412 21.8298 17.95 21.9406 17.6426 21.9406C17.3353 21.9405 17.0449 21.8297 16.834 21.6398C16.6238 21.4506 16.5107 21.199 16.5107 20.9426C16.5106 19.2543 15.766 17.6402 14.4492 16.4543C13.1331 15.269 11.3522 14.6066 9.5 14.6066C7.6478 14.6066 5.86692 15.269 4.55078 16.4543C3.23403 17.6402 2.48939 19.2543 2.48926 20.9426C2.48926 21.199 2.37618 21.4506 2.16602 21.6398C1.95513 21.8297 1.66474 21.9405 1.35742 21.9406C1.05 21.9406 0.758797 21.8298 0.547852 21.6398C0.33783 21.4506 0.224609 21.1989 0.224609 20.9426C0.224737 18.7415 1.1957 16.6251 2.93262 15.0607C4.67065 13.4955 7.03295 12.6125 9.5 12.6125ZM7.50098 0.74823C8.33548 0.43693 9.24443 0.326078 10.1377 0.424988L10.5195 0.480652C11.4064 0.639555 12.2281 1.00209 12.9062 1.5285L13.1885 1.76385C13.8239 2.33614 14.2794 3.04381 14.5166 3.81464L14.6045 4.14862C14.8032 5.04842 14.7012 5.98189 14.3105 6.83124C13.9198 7.6807 13.2565 8.41069 12.4004 8.92596C11.5438 9.44142 10.5341 9.71796 9.5 9.71796C8.11276 9.71796 6.78601 9.22154 5.81152 8.34393C4.83796 7.46705 4.29688 6.28268 4.29688 5.05389C4.29692 4.25189 4.52721 3.46377 4.96582 2.76581L5.16699 2.47186C5.66494 1.80077 6.34844 1.25661 7.15039 0.892761L7.50098 0.74823ZM9.5 2.38495C8.82422 2.38495 8.16979 2.59643 7.64648 2.9826L7.42969 3.15839C6.87651 3.65668 6.56061 4.33803 6.56055 5.05389C6.56055 5.58741 6.73661 6.1068 7.0625 6.54608C7.38817 6.98502 7.84859 7.32434 8.38281 7.52362C8.9169 7.7228 9.50366 7.77437 10.0693 7.67303C10.6351 7.57167 11.1581 7.32067 11.5703 6.9494C11.9826 6.57795 12.2665 6.10153 12.3818 5.57928C12.4972 5.05663 12.4375 4.51517 12.2119 4.0246C11.9865 3.53449 11.6065 3.11969 11.124 2.82928C10.6415 2.53894 10.0764 2.38495 9.5 2.38495Z" fill="#474747" stroke="white" stroke-width="0.45"></path>
    </svg>
              <small class="text-muted mt-1"><?php echo (int)$value['passengers'].' '.__('passengers'); ?></small>
            </div>

            <!-- Large bag -->
            <div class="car-icons__item d-flex flex-column align-items-center text-center">
                  <svg width="28" height="24" viewBox="0 0 28 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 6.05411C9 4.91748 9 4.34916 9.12778 3.88288C9.47453 2.61755 10.4853 1.6292 11.7794 1.29016C12.2563 1.16522 12.8375 1.16522 14 1.16522C15.1625 1.16522 15.7438 1.16522 16.2206 1.29016C17.5146 1.6292 18.5255 2.61755 18.8723 3.88288C19 4.34916 19 4.91748 19 6.05411M5.5 23.1652H22.5C23.9001 23.1652 24.6003 23.1652 25.135 22.8988C25.6054 22.6645 25.9879 22.2905 26.2275 21.8306C26.5 21.3077 26.5 20.6231 26.5 19.2541V9.96522C26.5 8.5962 26.5 7.91169 26.2275 7.3888C25.9879 6.92884 25.6054 6.55489 25.135 6.32054C24.6003 6.05411 23.9001 6.05411 22.5 6.05411H5.5C4.09986 6.05411 3.3998 6.05411 2.86503 6.32054C2.39461 6.55489 2.01216 6.92884 1.77249 7.3888C1.5 7.91169 1.5 8.5962 1.5 9.96522V19.2541C1.5 20.6231 1.5 21.3077 1.77249 21.8306C2.01216 22.2905 2.39461 22.6645 2.86503 22.8988C3.3998 23.1652 4.09987 23.1652 5.5 23.1652Z" stroke="#474747" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
              <small class="text-muted mt-1"><?php echo $bigBags; ?></small>
            </div>

            <!-- Small bag -->
            <div class="car-icons__item d-flex flex-column align-items-center text-center">
              <svg width="22" height="24" viewBox="0 0 22 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.2 6.05411C7.2 4.91748 7.2 4.34916 7.29711 3.88288C7.56064 2.61755 8.32886 1.6292 9.31233 1.29016C9.67475 1.16522 10.1165 1.16522 11 1.16522C11.8835 1.16522 12.3253 1.16522 12.6877 1.29016C13.6711 1.6292 14.4394 2.61755 14.7029 3.88288C14.8 4.34916 14.8 4.91748 14.8 6.05411M4.54 23.1652H17.46C18.5241 23.1652 19.0562 23.1652 19.4626 22.8988C19.8201 22.6645 20.1108 22.2905 20.2929 21.8306C20.5 21.3077 20.5 20.6231 20.5 19.2541V9.96522C20.5 8.5962 20.5 7.91169 20.2929 7.3888C20.1108 6.92884 19.8201 6.55489 19.4626 6.32054C19.0562 6.05411 18.5241 6.05411 17.46 6.05411H4.54C3.4759 6.05411 2.94385 6.05411 2.53742 6.32054C2.17991 6.55489 1.88924 6.92884 1.70709 7.3888C1.5 7.91169 1.5 8.5962 1.5 9.96522V19.2541C1.5 20.6231 1.5 21.3077 1.70709 21.8306C1.88924 22.2905 2.17991 22.6645 2.53742 22.8988C2.94385 23.1652 3.4759 23.1652 4.54 23.1652Z" stroke="#474747" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
              <small class="text-muted mt-1"><?php echo $smallBags; ?></small>
            </div>

            <!-- A/C -->
            <div class="car-icons__item d-flex flex-column align-items-center text-center">
                  <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <mask id="mask0_30_335" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="23" height="23"><path d="M0.5 0.165222H22.5V22.1652H0.5V0.165222Z" fill="white"></path></mask>
                  <g mask="url(#mask0_30_335)">
                    <path d="M11.5 14.6027V21.3058M11.5 1.0246V7.72772M13.6484 2.21187L11.5 4.29022L9.35156 2.14178M9.35156 20.1186L11.5 18.0402L13.6484 20.1887M8.0625 11.1652H1.35938M21.6406 11.1652H14.9375M20.4534 13.3137L18.375 11.1652L20.5234 9.01678M2.54664 9.01678L4.625 11.1652L2.47656 13.3137" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
                  </g>
                  <path d="M9.05078 13.6144L6.34375 16.3215M16.6563 6.00897L13.9492 8.716M9.07227 8.73749L6.34375 6.00897M16.6563 16.3215L13.9492 13.6144" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
                  <mask id="mask1_30_335" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="23" height="23"><path d="M0.5 0.165222H22.5V22.1652H0.5V0.165222Z" fill="white"></path></mask>
                  <g mask="url(#mask1_30_335)"><path d="M11.5 7.72772C13.3985 7.72772 14.9375 9.26673 14.9375 11.1652C14.9375 13.0637 13.3985 14.6027 11.5 14.6027C9.60151 14.6027 8.0625 13.0637 8.0625 11.1652C8.0625 9.26673 9.60151 7.72772 11.5 7.72772Z" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/></g>
                </svg>
              <small class="text-muted mt-1"><?php echo ($value['air_conditioning']=='T') ? 'A/C' : '-'; ?></small>
            </div>

            <!-- Transmission -->
            <div class="car-icons__item d-flex flex-column align-items-center text-center">
                  <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M19.113 5.10591C19.9711 5.10591 20.6667 4.41031 20.6667 3.55224C20.6667 2.69417 19.9711 1.99857 19.113 1.99857C18.2549 1.99857 17.5593 2.69417 17.5593 3.55224C17.5593 4.41031 18.2549 5.10591 19.113 5.10591Z" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M11.5 5.10591C12.358 5.10591 13.0536 4.41031 13.0536 3.55224C13.0536 2.69417 12.358 1.99857 11.5 1.99857C10.6419 1.99857 9.94629 2.69417 9.94629 3.55224C9.94629 4.41031 10.6419 5.10591 11.5 5.10591Z" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M3.88692 5.10591C4.74499 5.10591 5.4406 4.41031 5.4406 3.55224C5.4406 2.69417 4.74499 1.99857 3.88692 1.99857C3.02885 1.99857 2.33325 2.69417 2.33325 3.55224C2.33325 4.41031 3.02885 5.10591 3.88692 5.10591Z" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M3.88692 20.3319C4.74499 20.3319 5.4406 19.6363 5.4406 18.7782C5.4406 17.9202 4.74499 17.2245 3.88692 17.2245C3.02885 17.2245 2.33325 17.9202 2.33325 18.7782C2.33325 19.6363 3.02885 20.3319 3.88692 20.3319Z" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M11.5 20.3319C12.358 20.3319 13.0536 19.6363 13.0536 18.7782C13.0536 17.9202 12.358 17.2245 11.5 17.2245C10.6419 17.2245 9.94629 17.9202 9.94629 18.7782C9.94629 19.6363 10.6419 20.3319 11.5 20.3319Z" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M19.113 5.1059V9.45618C19.113 10.3142 18.4173 11.0099 17.5593 11.0099H3.88696V17.2245M3.88696 11.0099V5.1059M11.5 5.1059V17.2245" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M19.113 20.3319C19.9711 20.3319 20.6667 19.6363 20.6667 18.7782C20.6667 17.9202 19.9711 17.2245 19.113 17.2245C18.2549 17.2245 17.5593 17.9202 17.5593 18.7782C17.5593 19.6363 18.2549 20.3319 19.113 20.3319Z" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M19.1128 14.1172V17.2246" stroke="#474747" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
              <small class="text-muted mt-1">
                <?php echo $tShort[$value['transmission']] ?? ''; ?>
              </small>
            </div>

          </div>

          <!-- Buttons -->
		  <?php
  // URL σελίδας μοντέλου
  $langPrefix = !empty($tpl['select_language']['short_lang'])
      ? $tpl['select_language']['short_lang'] . '/'
      : '';
  $carUrl = INSTALL_URL . $langPrefix . 'car/' . $value['slug_url'] . '.html';
?>
          <div class="mt-auto d-flex gap-2">
            <a href="<?php echo $carUrl; ?>"
               class="btn btn-block btn-success p-3 ripple-surface select_cars_btn_fleet">
             <?php echo __('view_details'); ?>
            </a>
          </div>
        </div>
      </div>

    </div>
  </div> <!-- /card -->
    <!-- Modal per car -->
    <div class="modal fade" id="carModal-<?php echo $carId; ?>" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <?php echo $value['i18n'][$tpl['select_language']['id']]['make'] . ' ' . $value['i18n'][$tpl['select_language']['id']]['model']; ?>
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo __('close'); ?>"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <?php if ($hasImage && file_exists($file)) { ?>
                  <img src="<?php echo INSTALL_URL . UPLOAD_PATH ?>cars/medium/<?php echo $value['cargallery'][0]['medium']; ?>"
                       class="img-fluid rounded-3" alt="">
                <?php } else { ?>
                  <img src="<?php echo INSTALL_URL ?>application/web/img/no-image.png" class="img-fluid rounded-3" alt="">
                <?php } ?>
              </div>
              <div class="col-md-6">
                <p class="mb-3">
                  <span class="badge bg-light text-dark me-2">
                    <i class="bi bi-car-front-fill me-1"></i>
                    <?php echo $value['type']['i18n'][$tpl['select_language']['id']]['type']; ?>
                  </span>
                  <?php if (!empty($value['type']['i18n'][$tpl['select_language']['id']]['description'])) {
                    echo '<span class="text-muted">'. $value['type']['i18n'][$tpl['select_language']['id']]['description'] .'</span>';
                  } ?>
                </p>

                <ul class="list-unstyled small mb-0">
                  <li class="mb-1"><i class="bi bi-check2 text-success me-2"></i><?php echo $value['bags'].' '.__('bags'); ?></li>
                  <li class="mb-1"><i class="bi bi-check2 text-success me-2"></i><?php echo $value['doors'].' '.__('doors'); ?></li>
                  <li class="mb-1"><i class="bi bi-check2 text-success me-2"></i><?php echo $value['passengers'].' '.__('passengers'); ?></li>
                  <li class="mb-1"><i class="bi bi-check2 text-success me-2"></i><?php echo ($value['air_conditioning']=='T')? __('yes'): __('no'); ?> A/C</li>
                  <li class="mb-1"><i class="bi bi-check2 text-success me-2"></i><?php echo $value['fuel']; ?></li>
                  <li class="mb-1"><i class="bi bi-check2 text-success me-2"></i><?php $tr = __('transmission_array'); echo $tr[$value['transmission']]; ?></li>
                </ul>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <a href="<?php echo (!empty($tpl['select_language']['short_lang'])) ? INSTALL_URL.$tpl['select_language']['short_lang'].'/' : INSTALL_URL; ?>reservation.html"
               class="btn btn-primary ripple-surface"><?php echo __('book_now'); ?></a>
            <button type="button" class="btn btn-outline-secondary ripple-surface" data-bs-dismiss="modal">Close<?php //echo __('close'); ?></button>
          </div>
        </div>
      </div>
    </div>
</div> <!-- /col -->
<?php
  } // end foreach
?>
</div> <!-- /row -->

<?php
} else {
?>
  <div class="alert alert-warning mb-4">
    <?php echo __('cars_not_found'); ?>
  </div>
<?php } ?>

<div id="gz-pagination-id">
  <div class="gzHolder"></div>
</div>

<?php } else { ?>
  <!-- if needed -->
<?php } ?>
