<?php 
	
require 'component/header.php';

?>
<?php $b = $booking; ?>
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0"><?php echo __('booking_details'); ?> #<?php echo $b['booking_ref']; ?></h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5><?php echo __('pickup'); ?></h5>
                            <p class="mb-0"><strong><?php echo $b['pickup_location']; ?></strong></p>
                            <small class="text-muted"><?php echo $b['pickupDateTime']; ?></small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h5><?php echo __('return'); ?></h5>
                            <p class="mb-0"><strong><?php echo $b['return_location']; ?></strong></p>
                            <small class="text-muted"><?php echo $b['returnDateTime']; ?></small>
                        </div>
                    </div>

                    <hr>

                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <img src="<?php echo INSTALL_URL; ?>application/web/upload/cars/medium/<?php echo $images[0]['medium']; ?>" class="img-fluid rounded" alt="">
                        </div>
                        <div class="col-md-8">
                            <h4><?php echo $b['make'] . ' ' . $b['model']; ?></h4>
                            <p class="text-muted small"><?php echo $b['car_type']; ?> | <?php echo $b['transmission']; ?></p>
                            <div class="d-flex gap-3 text-muted">
                                <span><i class="fa fa-user"></i> <?php echo $b['passengers']; ?></span>
                                <span><i class="fa fa-briefcase"></i> <?php echo $b['bags']; ?></span>
                                <span><i class="fa fa-car"></i> <?php echo $b['doors']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <h5 class="card-title"><?php echo __('payment_summary'); ?></h5>
                    <ul class="list-unstyled">
                        <li class="d-flex justify-content-between mb-2">
                            <span><?php echo __('rental_price'); ?>:</span>
                            <span><?php echo Util::currenctFormat($option_arr_values['currency'], $b['car_price']); ?></span>
                        </li>
                        <?php if($b['extra_price'] > 0): ?>
                        <li class="d-flex justify-content-between mb-2">
                            <span><?php echo __('extras'); ?>:</span>
                            <span><?php echo Util::currenctFormat($option_arr_values['currency'], $b['extra_price']); ?></span>
                        </li>
                        <?php endif; ?>
                        <hr>
                        <li class="d-flex justify-content-between">
                            <strong><?php echo __('total_amount'); ?>:</strong>
                            <strong class="text-primary h4"><?php echo Util::currenctFormat($option_arr_values['currency'], $b['total']); ?></strong>
                        </li>
                    </ul>
                    
                    <div class="alert alert-info mt-3 small">
                        <strong><?php echo __('status'); ?>:</strong> <?php echo $b['status']; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>