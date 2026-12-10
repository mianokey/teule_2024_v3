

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
                    Finance / Fund Receipts
                </div>

                <h1 class="requisition-page-title">Fund Receipts</h1>

                <p class="requisition-page-subtitle">
                    Record and track funds received for individual cost centres.
                </p>
            </div>
        </div>

        <div class="requisition-header-right">
            <a href="<?php echo e(route('admin.finance.fund-receipts.create')); ?>"
               class="requisition-add-button">
                <i class="fas fa-plus"></i>
                Record Fund Receipt
            </a>
        </div>
    </div>

    
    <div class="requisition-section">
        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Receipt Summary</h3>
            </div>
        </div>

        <div class="requisition-section-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="requisition-detail-item">
                        <span class="requisition-detail-label">
                            Total Funds Received
                        </span>
                        <h3 class="mb-0">
                            KSh <?php echo e(number_format((float) $totalReceived, 2)); ?>

                        </h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="requisition-detail-item">
                        <span class="requisition-detail-label">
                            Receipt Records
                        </span>
                        <h3 class="mb-0">
                            <?php echo e($receipts->total()); ?>

                        </h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="requisition-detail-item">
                        <span class="requisition-detail-label">
                            Current Page
                        </span>
                        <h3 class="mb-0">
                            <?php echo e($receipts->currentPage()); ?>

                            <small class="text-muted">
                                of <?php echo e(max($receipts->lastPage(), 1)); ?>

                            </small>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="requisition-section">
        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fas fa-filter"></i>
                </div>
                <h3>Filter Receipts</h3>
            </div>
        </div>

        <div class="requisition-section-body">
            <form method="GET"
                  action="<?php echo e(route('admin.finance.fund-receipts.index')); ?>">

                <div class="row">

                    <div class="col-md-4">
                        <div class="requisition-detail-item">
                            <label class="requisition-detail-label">
                                Finance Period
                            </label>

                            <select name="finance_period_id"
                                    class="form-control requisition-input">
                                <option value="">All Finance Periods</option>

                                <?php $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $period): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($period->id); ?>"
                                        <?php echo e(request('finance_period_id') == $period->id ? 'selected' : ''); ?>>
                                        <?php echo e($period->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="requisition-detail-item">
                            <label class="requisition-detail-label">
                                Cost Centre
                            </label>

                            <select name="cost_centre_id"
                                    class="form-control requisition-input">
                                <option value="">All Cost Centres</option>

                                <?php $__currentLoopData = $costCentres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $costCentre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($costCentre->id); ?>"
                                        <?php echo e(request('cost_centre_id') == $costCentre->id ? 'selected' : ''); ?>>
                                        <?php echo e($costCentre->name); ?>

                                        (<?php echo e($costCentre->code); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="requisition-detail-item">
                            <label class="requisition-detail-label">
                                Search Receipt
                            </label>

                            <input type="text"
                                   name="search"
                                   class="form-control requisition-input"
                                   placeholder="Receipt number or reference..."
                                   value="<?php echo e(request('search')); ?>">
                        </div>
                    </div>

                </div>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <button type="submit" class="requisition-add-button">
                        <i class="fas fa-search"></i>
                        Apply Filters
                    </button>

                    <a href="<?php echo e(route('admin.finance.fund-receipts.index')); ?>"
                       class="requisition-cancel-button">
                        <i class="fas fa-undo"></i>
                        Clear Filters
                    </a>
                </div>

            </form>
        </div>
    </div>

    
    <div class="requisition-section">

        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fas fa-receipt"></i>
                </div>

                <h3>Recorded Fund Receipts</h3>
            </div>

            <span class="stores-badge">
                <?php echo e($receipts->total()); ?> Records
            </span>
        </div>

        <div class="requisition-section-body">

            <?php if($receipts->count()): ?>

                <div class="requisition-list-table-wrapper">
                    <table class="requisition-list-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Receipt Details</th>
                                <th>Finance Period</th>
                                <th>Cost Centre</th>
                                <th>Received Date</th>
                                <th>Amount Received</th>
                                <th>Source / Reference</th>
                                <th>Recorded By</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $__currentLoopData = $receipts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $receipt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>

                                    <td>
                                        <span class="requisition-list-row-number">
                                            <?php echo e($receipts->firstItem() + $loop->index); ?>

                                        </span>
                                    </td>

                                    <td>
                                        <div class="requisition-list-number">
                                            <?php echo e($receipt->receipt_number); ?>

                                        </div>

                                        <div class="requisition-list-meta">
                                            <?php echo e($receipt->description ?: 'No description provided'); ?>

                                        </div>
                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo e($receipt->period->name ?? 'N/A'); ?>

                                        </strong>
                                    </td>

                                    <td>
                                        <div class="requisition-list-number">
                                            <?php echo e($receipt->costCentre->name ?? 'N/A'); ?>

                                        </div>

                                        <div class="requisition-list-meta">
                                            <?php echo e($receipt->costCentre->department->name ?? 'No department'); ?>

                                        </div>
                                    </td>

                                    <td>
                                        <?php echo e($receipt->received_date
                                            ? \Carbon\Carbon::parse($receipt->received_date)->format('d M Y')
                                            : 'N/A'); ?>

                                    </td>

                                    <td>
                                        <strong class="text-success">
                                            KSh <?php echo e(number_format((float) $receipt->amount, 2)); ?>

                                        </strong>
                                    </td>

                                    <td>
                                        <div>
                                            <?php echo e($receipt->source ?: 'N/A'); ?>

                                        </div>

                                        <div class="requisition-list-meta">
                                            <?php echo e($receipt->payment_reference ?: 'No reference'); ?>

                                        </div>
                                    </td>

                                    <td>
                                        <?php echo e($receipt->creator->name ?? 'System'); ?>

                                    </td>

                                    <td>
                                        <div class="requisition-list-actions">
                                            <a href="<?php echo e(route('admin.finance.fund-receipts.show', $receipt->id)); ?>"
                                               class="requisition-list-action"
                                               title="View Receipt">
                                                <i class="fas fa-eye"></i>
                                                View
                                            </a>
                                        </div>
                                    </td>

                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>

                    </table>
                </div>

                
                <div class="stores-pagination-section">

                    <div class="stores-pagination-info">
                        Showing
                        <strong><?php echo e($receipts->firstItem()); ?></strong>
                        to
                        <strong><?php echo e($receipts->lastItem()); ?></strong>
                        of
                        <strong><?php echo e($receipts->total()); ?></strong>
                        receipts
                    </div>

                    <div class="stores-pagination-controls">
                        <?php echo e($receipts->withQueryString()->links()); ?>

                    </div>

                </div>

            <?php else: ?>

                <div class="requisition-table-empty">
                    <div class="requisition-empty-icon">
                        <i class="fas fa-receipt"></i>
                    </div>

                    <h4>No Fund Receipts Found</h4>

                    <p>
                        No receipts match your current filters.
                        Record a new fund receipt to get started.
                    </p>

                    <a href="<?php echo e(route('admin.finance.fund-receipts.create')); ?>"
                       class="requisition-add-button">
                        <i class="fas fa-plus"></i>
                        Record Fund Receipt
                    </a>
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/finance/fund-receipts/index.blade.php ENDPATH**/ ?>