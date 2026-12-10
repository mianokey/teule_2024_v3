

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <a href="<?php echo e(route('admin.finance.fund-receipts.index')); ?>">
                        Fund Receipts
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span><?php echo e($fundReceipt->receipt_number); ?></span>
                </div>

                <h1 class="requisition-page-title">
                    <?php echo e($fundReceipt->receipt_number); ?>

                </h1>

                <p class="requisition-page-subtitle">
                    Fund receipt details and cost centre allocation.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <div class="requisition-page-actions">

                <a href="<?php echo e(route('admin.finance.fund-receipts.edit', $fundReceipt)); ?>"
                   class="requisition-add-button">
                    <i class="fas fa-edit"></i>
                    Edit
                </a>

                <button type="button"
                        onclick="window.print()"
                        class="requisition-add-button">
                    <i class="fas fa-print"></i>
                    Print
                </button>

                <a href="<?php echo e(route('admin.finance.fund-receipts.index')); ?>"
                   class="requisition-cancel-button">
                    <i class="fas fa-arrow-left"></i>
                    Back
                </a>

            </div>
        </div>

    </div>


    
    <?php if (isset($component)) { $__componentOriginal88b0e6813f5b80100a19437aa80e29ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal88b0e6813f5b80100a19437aa80e29ba = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.message','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('message'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal88b0e6813f5b80100a19437aa80e29ba)): ?>
<?php $attributes = $__attributesOriginal88b0e6813f5b80100a19437aa80e29ba; ?>
<?php unset($__attributesOriginal88b0e6813f5b80100a19437aa80e29ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal88b0e6813f5b80100a19437aa80e29ba)): ?>
<?php $component = $__componentOriginal88b0e6813f5b80100a19437aa80e29ba; ?>
<?php unset($__componentOriginal88b0e6813f5b80100a19437aa80e29ba); ?>
<?php endif; ?>


    
    <div class="requisition-state-panel">

        <div class="requisition-state-main">

            <div class="requisition-state-icon">
                <i class="fas fa-check-circle"></i>
            </div>

            <div class="requisition-state-text">

                <strong>
                    Fund Receipt Recorded
                </strong>

                <span>
                    Receipt Number: <?php echo e($fundReceipt->receipt_number); ?>

                </span>

            </div>

        </div>

        <div class="requisition-state-actions">

            <span class="stores-badge">
                Recorded
            </span>

        </div>

    </div>


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </span>

                <div>
                    <h5>Receipt Details</h5>
                    <p>Receipt identification and payment information.</p>
                </div>

            </div>

        </div>


        <div class="row">

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Receipt Number
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        <?php echo e($fundReceipt->receipt_number); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Date Received
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        <?php echo e(\Carbon\Carbon::parse($fundReceipt->received_date)->format('d M Y')); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Amount Received
                    </div>

                    <div class="requisition-detail-value fw-semibold text-success">
                        KSh <?php echo e(number_format((float) $fundReceipt->amount, 2)); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Source of Funds
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($fundReceipt->source ?: '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Payment Reference
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($fundReceipt->payment_reference ?: '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Recorded By
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($fundReceipt->creator->name ?? '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-12">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Description / Notes
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo nl2br(e($fundReceipt->description ?: '—')); ?>

                    </div>
                </div>
            </div>

        </div>

    </div>


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-sitemap"></i>
                </span>

                <div>
                    <h5>Cost Centre Allocation</h5>
                    <p>The department and cost centre receiving these funds.</p>
                </div>

            </div>

        </div>


        <div class="row">

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Department
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        <?php echo e($fundReceipt->costCentre->department->name ?? '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Cost Centre
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        <?php echo e($fundReceipt->costCentre->name ?? '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Cost Centre Code
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($fundReceipt->costCentre->code ?? '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Finance Period
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        <?php echo e($fundReceipt->period->name ?? '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Period Start Date
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($fundReceipt->period && $fundReceipt->period->starts_on
                            ? \Carbon\Carbon::parse($fundReceipt->period->starts_on)->format('d M Y')
                            : '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Period End Date
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($fundReceipt->period && $fundReceipt->period->ends_on
                            ? \Carbon\Carbon::parse($fundReceipt->period->ends_on)->format('d M Y')
                            : '—'); ?>

                    </div>
                </div>
            </div>

        </div>

    </div>


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-calculator"></i>
                </span>

                <div>
                    <h5>Receipt Summary</h5>
                    <p>Summary of the funds recorded under this receipt.</p>
                </div>

            </div>

        </div>


        <div class="requisition-summary-strip">

            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Amount Received
                </div>

                <div class="requisition-summary-value">
                    KSh <?php echo e(number_format((float) $fundReceipt->amount, 2)); ?>

                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Finance Period
                </div>

                <div class="requisition-summary-value">
                    <?php echo e($fundReceipt->period->name ?? '—'); ?>

                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Cost Centre
                </div>

                <div class="requisition-summary-value">
                    <?php echo e($fundReceipt->costCentre->code ?? '—'); ?>

                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Receipt Date
                </div>

                <div class="requisition-summary-value">
                    <?php echo e(\Carbon\Carbon::parse($fundReceipt->received_date)->format('d M Y')); ?>

                </div>
            </div>

        </div>

    </div>


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-history"></i>
                </span>

                <div>
                    <h5>Record Information</h5>
                    <p>Information about when this receipt was recorded and updated.</p>
                </div>

            </div>

        </div>


        <div class="row">

            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Created By
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($fundReceipt->creator->name ?? 'System'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Date Created
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e(optional($fundReceipt->created_at)->format('d M Y, h:i A') ?? '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Last Updated
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e(optional($fundReceipt->updated_at)->format('d M Y, h:i A') ?? '—'); ?>

                    </div>
                </div>
            </div>

        </div>

    </div>


    
    <div class="requisition-bottom-actions">

        <div class="requisition-bottom-actions-left">

            <span class="text-muted small">
                This is a system-generated fund receipt record.
            </span>

        </div>

        <div class="requisition-bottom-actions-right">

            <button type="button"
                    onclick="window.print()"
                    class="requisition-add-button">

                <i class="fas fa-print"></i>
                Print Receipt

            </button>

        </div>

    </div>


</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/finance/fund-receipts/show.blade.php ENDPATH**/ ?>