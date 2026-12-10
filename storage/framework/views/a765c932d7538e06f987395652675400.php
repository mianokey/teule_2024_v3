

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css?v=2.0.0')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fas fa-hand-holding-usd"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    Finance / Fund Receipts / Record Receipt
                </div>

                <h1 class="requisition-page-title">
                    Record Fund Receipt
                </h1>

                <p class="requisition-page-subtitle">
                    Record funds received and allocate them to a specific cost centre and finance period.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">

            <a href="<?php echo e(route('admin.finance.fund-receipts.index')); ?>"
               class="requisition-cancel-button">
                <i class="fas fa-arrow-left"></i>
                Back to Receipts
            </a>

        </div>

    </div>


    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>
                <i class="fas fa-exclamation-circle"></i>
                Please correct the following errors:
            </strong>

            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>


    
    <form method="POST"
          action="<?php echo e(route('admin.finance.fund-receipts.store')); ?>">

        <?php echo csrf_field(); ?>

        
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fas fa-sitemap"></i>
                    </div>

                    <h3>Receipt Allocation</h3>

                </div>

                <span class="stores-badge">
                    Required Information
                </span>

            </div>


            <div class="requisition-section-body">

                <div class="row">

                    
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Finance Period
                                <span class="text-danger">*</span>
                            </label>

                            <select name="finance_period_id"
                                    id="finance_period_id"
                                    class="form-control requisition-input <?php $__errorArgs = ['finance_period_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    required>

                                <option value="">
                                    Select Finance Period
                                </option>

                                <?php $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $period): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <option value="<?php echo e($period->id); ?>"
                                        <?php echo e(old('finance_period_id') == $period->id ? 'selected' : ''); ?>>

                                        <?php echo e($period->name); ?>


                                    </option>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </select>

                            <?php $__errorArgs = ['finance_period_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            <small class="text-muted">
                                Select the month in which these funds are being allocated.
                            </small>

                        </div>

                    </div>


                    
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Cost Centre
                                <span class="text-danger">*</span>
                            </label>

                            <select name="cost_centre_id"
                                    id="cost_centre_id"
                                    class="form-control requisition-input <?php $__errorArgs = ['cost_centre_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    required>

                                <option value="">
                                    Select Cost Centre
                                </option>

                                <?php $__currentLoopData = $costCentres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $costCentre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <option value="<?php echo e($costCentre->id); ?>"
                                        <?php echo e(old('cost_centre_id') == $costCentre->id ? 'selected' : ''); ?>>

                                        <?php echo e($costCentre->name); ?>

                                        (<?php echo e($costCentre->code); ?>)
                                        - <?php echo e($costCentre->department->name ?? 'No Department'); ?>


                                    </option>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </select>

                            <?php $__errorArgs = ['cost_centre_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                            <small class="text-muted">
                                Each receipt must belong to one cost centre only.
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fas fa-receipt"></i>
                    </div>

                    <h3>Receipt Information</h3>

                </div>

            </div>


            <div class="requisition-section-body">

                <div class="row">

                    
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Amount Received (KSh)
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   name="amount"
                                   id="amount"
                                   class="form-control requisition-input <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('amount')); ?>"
                                   min="0.01"
                                   step="0.01"
                                   placeholder="Enter amount received"
                                   required>

                            <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>

                    </div>


                    
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Date Received
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="received_date"
                                   id="received_date"
                                   class="form-control requisition-input <?php $__errorArgs = ['received_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('received_date', now()->format('Y-m-d'))); ?>"
                                   required>

                            <?php $__errorArgs = ['received_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>

                    </div>


                    
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Source of Funds
                            </label>

                            <input type="text"
                                   name="source"
                                   id="source"
                                   class="form-control requisition-input <?php $__errorArgs = ['source'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('source')); ?>"
                                   maxlength="255"
                                   placeholder="e.g. Donor, Partner, Individual, Grant">

                            <?php $__errorArgs = ['source'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>

                    </div>


                    
                    <div class="col-md-6">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Payment Reference
                            </label>

                            <input type="text"
                                   name="payment_reference"
                                   id="payment_reference"
                                   class="form-control requisition-input <?php $__errorArgs = ['payment_reference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('payment_reference')); ?>"
                                   maxlength="255"
                                   placeholder="e.g. M-Pesa code, bank transaction reference">

                            <?php $__errorArgs = ['payment_reference'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>

                    </div>


                    
                    <div class="col-md-12">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Description / Additional Notes
                            </label>

                            <textarea name="description"
                                      id="description"
                                      rows="4"
                                      maxlength="2000"
                                      class="form-control requisition-input <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                      placeholder="Enter additional details about the funds received..."><?php echo e(old('description')); ?></textarea>

                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small class="text-danger"><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>


     


        
        <div class="mt-2">

            <div class="requisition-section-body">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <a href="<?php echo e(route('admin.finance.fund-receipts.index')); ?>"
                       class="requisition-cancel-button">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit"
                            class="requisition-add-button">

                        <i class="fas fa-save"></i>
                        Save Fund Receipt

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/finance/fund-receipts/create.blade.php ENDPATH**/ ?>