

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-clipboard-list"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <span>Stores</span>
                    <span>/</span>
                    <span>Requisitions</span>
                </div>

                <h1 class="requisition-page-title">
                    My Requisitions
                </h1>

                <p class="requisition-page-subtitle">
                    View and manage your store requisitions.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <a
                href="<?php echo e(route('admin.stores.store-requisitions.create')); ?>"
                class="requisition-add-button"
            >
                <i class="fa fa-plus"></i>
                New Requisition
            </a>
        </div>

    </div>


    
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>


    
    <div class="requisition-section">

        
        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-list"></i>
                </div>

                <div>
                    <h5>
                        My Requisitions
                    </h5>

                    <p>
                        Track your requests and their current status.
                    </p>
                </div>

            </div>

            <div class="requisition-count-badge">
                <?php echo e($requisitions->total()); ?>

                <?php echo e($requisitions->total() === 1 ? 'Requisition' : 'Requisitions'); ?>

            </div>

        </div>


        
        <div class="requisition-details-body">

            <form
                method="GET"
                action="<?php echo e(route('admin.stores.store-requisitions.index')); ?>"
            >

                <div class="row g-3 align-items-end">

                    
                    <div class="col-lg-6">

                        <label class="requisition-field-label">
                            Search
                        </label>

                        <input
                            type="text"
                            name="search"
                            value="<?php echo e(request('search')); ?>"
                            class="requisition-input"
                            placeholder="Search requisition number, department or purpose..."
                        >

                    </div>


                    
                    <div class="col-lg-3">

                        <label class="requisition-field-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="requisition-input"
                        >

                            <option value="">
                                All statuses
                            </option>

                            <option
                                value="returned"
                                <?php if(request('status') === 'returned'): echo 'selected'; endif; ?>
                            >
                                Returned
                            </option>

                            <option
                                value="draft"
                                <?php if(request('status') === 'draft'): echo 'selected'; endif; ?>
                            >
                                Draft
                            </option>

                            <option
                                value="pending"
                                <?php if(request('status') === 'pending'): echo 'selected'; endif; ?>
                            >
                                Pending Approval
                            </option>

                            <option
                                value="submitted"
                                <?php if(request('status') === 'submitted'): echo 'selected'; endif; ?>
                            >
                                Submitted
                            </option>

                            <option
                                value="approved"
                                <?php if(request('status') === 'approved'): echo 'selected'; endif; ?>
                            >
                                Approved
                            </option>

                            <option
                                value="closed"
                                <?php if(request('status') === 'closed'): echo 'selected'; endif; ?>
                            >
                                Closed
                            </option>

                            <option
                                value="cancelled"
                                <?php if(request('status') === 'cancelled'): echo 'selected'; endif; ?>
                            >
                                Cancelled
                            </option>

                        </select>

                    </div>


                    
                    <div class="col-lg-3">

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="requisition-save-button"
                            >
                                <i class="fa fa-search"></i>
                                Filter
                            </button>

                            <a
                                href="<?php echo e(route('admin.stores.store-requisitions.index')); ?>"
                                class="requisition-cancel-button"
                            >
                                Clear
                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>


        
        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>

                    <tr>

                        <th style="width: 55px;">
                            #
                        </th>

                        <th style="min-width: 175px;">
                            Requisition
                        </th>

                        <th style="min-width: 125px;">
                            Department
                        </th>

                        <th style="width: 85px;">
                            Items
                        </th>

                        <th style="min-width: 220px;">
                            Purpose
                        </th>

                        <th style="width: 100px;">
                            Date
                        </th>

                        <th style="width: 145px;">
                            Status
                        </th>

                        <th style="width: 150px;">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $requisitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $requisition): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <?php

$status = strtolower(
    (string) ($requisition->status ?? 'draft')
);

$approvalStage = strtolower(
    (string) ($requisition->approval_stage ?? 'hod')
);

$stageLabels = [
    'hod'        => 'HOD',
    'management' => 'Management',
    'stores'     => 'Stores',
];

$statusLabel = ucfirst(
    str_replace('_', ' ', $status)
);

// Show the current approval stage for pending requests.
if (in_array($status, ['pending', 'submitted'], true)) {
    $stageLabel = $stageLabels[$approvalStage]
        ?? ucfirst(str_replace('_', ' ', $approvalStage));

    $statusLabel = 'Pending ' . $stageLabel;
}



                            $fulfillmentStatus = strtolower(
                                (string) (
                                    $requisition->fulfillment_status ?? ''
                                )
                            );

                            $fulfillmentLabel = $fulfillmentStatus
                                ? ucfirst(
                                    str_replace(
                                        '_',
                                        ' ',
                                        $fulfillmentStatus
                                    )
                                )
                                : null;

                            $isOwner =
                                (int) $requisition->requested_by ===
                                (int) auth()->id();

                            $hasFulfillment =
                                isset($requisition->fulfillments) &&
                                $requisition->fulfillments->count() > 0;

                            $latestFulfillment =
                                $hasFulfillment
                                    ? $requisition->fulfillments->sortByDesc('id')->first()
                                    : null;

                        ?>


                        <tr>

                            
                            <td>

                                <span class="requisition-list-row-number">
                                    <?php echo e($requisitions->firstItem() + $loop->index); ?>

                                </span>

                            </td>


                            
                            <td>

                                <div class="requisition-list-number">

                                    <a
                                        href="<?php echo e(route(
                                            'admin.stores.store-requisitions.show',
                                            $requisition
                                        )); ?>"
                                    >
                                        <?php echo e($requisition->requisition_number); ?>

                                    </a>

                                </div>

                                <?php if($requisition->requester): ?>

                                    <div class="requisition-list-meta">
                                        <?php echo e($requisition->requester->name); ?>

                                    </div>

                                <?php endif; ?>

                            </td>


                            
                            <td>

                                <span class="requisition-list-department">
                                    <?php echo e($requisition->department ?: '—'); ?>

                                </span>

                            </td>


                            
                            <td>

                                <span class="requisition-list-item-count">

                                    <?php echo e($requisition->items->count()); ?>


                                    <?php echo e($requisition->items->count() === 1
                                        ? 'Item'
                                        : 'Items'); ?>


                                </span>

                            </td>


                            
                            <td>

                                <div
                                    class="requisition-list-purpose"
                                    title="<?php echo e($requisition->purpose); ?>"
                                >
                                    <?php echo e(\Illuminate\Support\Str::limit(
                                        $requisition->purpose,
                                        65
                                    )); ?>

                                </div>

                            </td>


                            
                            <td>

                                <div class="requisition-list-date">
                                    <?php echo e($requisition->created_at?->format('d M Y')); ?>

                                </div>

                                <div class="requisition-list-time">
                                    <?php echo e($requisition->created_at?->format('H:i')); ?>

                                </div>

                            </td>


                            
                            <td>

                                <span
                                    class="
                                        requisition-list-status
                                        requisition-list-status-<?php echo e($status); ?>

                                    "
                                >

                                    <span class="requisition-list-status-dot"></span>

                                    <?php echo e($statusLabel); ?>


                                </span>

                                <?php if($fulfillmentLabel): ?>

                                    <div class="requisition-fulfillment-status">
                                        <?php echo e($fulfillmentLabel); ?>

                                    </div>

                                <?php endif; ?>

                            </td>


                            
                            <td>

                                <div class="requisition-list-actions">

                                    
                                    <a
                                        href="<?php echo e(route(
                                            'admin.stores.store-requisitions.show',
                                            $requisition
                                        )); ?>"
                                        class="requisition-list-action primary"
                                        title="View requisition"
                                    >
                                        <i class="fa fa-eye"></i>
                                    </a>


                                    
                                    <?php if(
                                        $status === 'draft' &&
                                        $isOwner
                                    ): ?>

                                        
                                        <a
                                            href="<?php echo e(route(
                                                'admin.stores.store-requisitions.edit',
                                                $requisition
                                            )); ?>"
                                            class="requisition-list-action"
                                            title="Edit requisition"
                                        >
                                            <i class="fa fa-pen"></i>
                                        </a>


                                        
                                        <form
                                            method="POST"
                                            action="<?php echo e(route(
                                                'admin.stores.store-requisitions.submit',
                                                $requisition
                                            )); ?>"
                                            class="d-inline"
                                            onsubmit="return confirm(
                                                'Submit this requisition for approval? You will no longer be able to edit it as a draft.'
                                            );"
                                        >

                                            <?php echo csrf_field(); ?>

                                            <button
                                                type="submit"
                                                class="requisition-list-action success"
                                                title="Submit for approval"
                                            >
                                                <i class="fa fa-paper-plane"></i>
                                            </button>

                                        </form>


                                        
                                        <form
                                            method="POST"
                                            action="<?php echo e(route(
                                                'admin.stores.store-requisitions.destroy',
                                                $requisition
                                            )); ?>"
                                            class="d-inline"
                                            onsubmit="return confirm(
                                                'Delete this draft requisition? This action cannot be undone.'
                                            );"
                                        >

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button
                                                type="submit"
                                                class="requisition-list-action danger"
                                                title="Delete draft requisition"
                                            >
                                                <i class="fa fa-trash"></i>
                                            </button>

                                        </form>

                                    <?php endif; ?>


                                    
                                  
<?php if(
    $status === 'approved' &&
    !$hasFulfillment
): ?>
    <form
        method="POST"
        action="<?php echo e(route(
            'admin.stores.store-requisitions.cancel',
            $requisition
        )); ?>"
        class="d-inline"
        onsubmit="return confirm(
            'Cancel this approved requisition? This should only be done if it has not been fulfilled.'
        );"
    >
        <?php echo csrf_field(); ?>

        <input
            type="hidden"
            name="cancellation_reason"
            value="Cancelled by the requesting user."
        >

        <button
            type="submit"
            class="requisition-list-action warning"
            title="Cancel requisition"
        >
            <i class="fa fa-ban"></i>
        </button>
    </form>
<?php endif; ?>




                                    
                                    <?php if(
                                        $hasFulfillment &&
                                        $latestFulfillment
                                    ): ?>

                                        <a
                                            href="<?php echo e(route(
                                                'admin.stores.store-requisitions.fulfillments.receipt',
                                                $latestFulfillment
                                            )); ?>"
                                            class="requisition-list-action"
                                            title="Download fulfillment receipt"
                                            target="_blank"
                                        >
                                            <i class="fa fa-file-pdf"></i>
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>

                            <td colspan="8">

                                <div class="requisition-table-empty">

                                    <div class="requisition-empty-icon">
                                        <i class="fa fa-clipboard"></i>
                                    </div>

                                    <h5>
                                        No requisitions found
                                    </h5>

                                    <p>
                                        You have not created any requisitions yet.
                                    </p>

                                    <a
                                        href="<?php echo e(route(
                                            'admin.stores.store-requisitions.create'
                                        )); ?>"
                                        class="requisition-add-button"
                                    >
                                        <i class="fa fa-plus"></i>
                                        Create Requisition
                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        
        <?php if($requisitions->count() > 8): ?>

            <div class="requisition-scroll-hint">
                <i class="fa fa-arrows-alt-v"></i>
                Scroll to view more requisitions
            </div>

        <?php endif; ?>




<?php if($requisitions->total() > 0): ?>

    <div class="stores-pagination-section">

        <div class="stores-pagination-info">

            <div class="stores-pagination-info-icon">
                <i class="fa fa-layer-group"></i>
            </div>

            <div class="stores-pagination-info-text">

                <span class="stores-pagination-info-label">
                    Showing requisitions
                </span>

                <strong>
                    <?php echo e($requisitions->firstItem() ?? 0); ?>

                    –
                    <?php echo e($requisitions->lastItem() ?? 0); ?>

                </strong>

                <span class="stores-pagination-info-total">
                    of <?php echo e(number_format($requisitions->total())); ?> total
                </span>

            </div>

        </div>

        <?php if($requisitions->hasPages()): ?>

            <div class="stores-pagination-controls">
                <?php echo e($requisitions->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5')); ?>

            </div>

        <?php endif; ?>

    </div>

<?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/stores/store-requisitions/index.blade.php ENDPATH**/ ?>