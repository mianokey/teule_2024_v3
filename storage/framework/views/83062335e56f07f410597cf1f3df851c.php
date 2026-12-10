

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-exchange-alt"></i>
            </div>

            <div>

                <div class="requisition-breadcrumb">
                    <span>M-Pesa</span>
                    <span>/</span>
                    <span>Transactions</span>
                </div>

                <h1 class="requisition-page-title">
                    M-Pesa Transactions
                </h1>

                <p class="requisition-page-subtitle">
                    View, search and monitor transactions extracted from collected M-Pesa messages.
                </p>

            </div>

        </div>

        <div class="requisition-header-right">

            <span class="requisition-list-status requisition-list-status-approved">
                <span class="requisition-list-status-dot"></span>
                Transaction Management
            </span>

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


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-chart-pie"></i>
                </div>

                <div>
                    <h5>Transaction Overview</h5>

                    <p>
                        Summary of collected and processed M-Pesa transactions.
                    </p>
                </div>

            </div>

        </div>

        <div class="requisition-details-body">

            <div class="row">

                <?php
                    $summaryCards = [
                        ['All Transactions', 'all', 'fa-list'],
                        ['Incoming', 'incoming', 'fa-arrow-down'],
                        ['Outgoing', 'outgoing', 'fa-arrow-up'],
                        ['Processed', 'processed', 'fa-check-circle'],
                        ['Failed', 'failed', 'fa-exclamation-circle'],
                    ];
                ?>

                <?php $__currentLoopData = $summaryCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <div class="col-xl-2 col-md-4 col-6 mb-3">

                        <div class="requisition-section h-100 mb-0">

                            <div class="requisition-section-heading">

                                <div class="requisition-section-icon">
                                    <i class="fa <?php echo e($card[2]); ?>"></i>
                                </div>

                            </div>

                            <div class="mt-3">

                                <div class="requisition-list-meta">
                                    <?php echo e($card[0]); ?>

                                </div>

                                <div class="requisition-page-title" style="font-size:26px;">
                                    <?php echo e(number_format($counts[$card[1]] ?? 0)); ?>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

        </div>

    </div>


    
    <div class="requisition-section donation-filters-section">

        <details class="donation-filters-details"
            <?php echo e(request()->hasAny(['q', 'type', 'direction', 'status', 'device_id', 'date_from', 'date_to']) ? 'open' : ''); ?>>

            <summary class="requisition-section-header donation-filters-summary">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fa fa-filter"></i>
                    </div>

                    <div>
                        <h5>Search & Filter Transactions</h5>

                        <p>
                            Find transactions using receipts, names, dates, devices and transaction types.
                        </p>
                    </div>

                </div>

                <i class="fa fa-chevron-down donation-filters-chevron"></i>

            </summary>

            <div class="requisition-details-body donation-filters-body">

                <div class="requisition-section">

                    <div class="requisition-details-body">

                        <form method="GET"
                            action="<?php echo e(route('admin.mpesa-collector.transactions.index')); ?>">

                            <div class="row mb-3">

                                <div class="col-md-4 mb-3">

                                    <label class="requisition-field-label">
                                        Search Transaction
                                    </label>

                                    <input type="text"
                                        name="q"
                                        class="requisition-input"
                                        value="<?php echo e(request('q')); ?>"
                                        placeholder="Receipt, name, phone, account...">

                                </div>


                                <div class="col-md-4 mb-3">

                                    <label class="requisition-field-label">
                                        Transaction Type
                                    </label>

                                    <select name="type" class="requisition-input">

                                        <option value="">All Transaction Types</option>

                                        <?php $__currentLoopData = $transactionTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                            <option value="<?php echo e($type); ?>"
                                                <?php if(request('type') === $type): echo 'selected'; endif; ?>>

                                                <?php echo e(ucwords(str_replace('_', ' ', $type))); ?>


                                            </option>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </select>

                                </div>


                                <div class="col-md-4 mb-3">

                                    <label class="requisition-field-label">
                                        Transaction Direction
                                    </label>

                                    <select name="direction" class="requisition-input">

                                        <option value="">All Directions</option>

                                        <option value="INCOMING"
                                            <?php if(request('direction') === 'INCOMING'): echo 'selected'; endif; ?>>
                                            Incoming
                                        </option>

                                        <option value="OUTGOING"
                                            <?php if(request('direction') === 'OUTGOING'): echo 'selected'; endif; ?>>
                                            Outgoing
                                        </option>

                                    </select>

                                </div>


                                <div class="col-md-3 mb-3">

                                    <label class="requisition-field-label">
                                        Processing Status
                                    </label>

                                    <select name="status" class="requisition-input">

                                        <option value="">All Statuses</option>

                                        <option value="processed"
                                            <?php if(request('status') === 'processed'): echo 'selected'; endif; ?>>
                                            Processed
                                        </option>

                                        <option value="failed"
                                            <?php if(request('status') === 'failed'): echo 'selected'; endif; ?>>
                                            Failed
                                        </option>

                                        <option value="pending"
                                            <?php if(request('status') === 'pending'): echo 'selected'; endif; ?>>
                                            Pending
                                        </option>

                                    </select>

                                </div>


                                <div class="col-md-3 mb-3">

                                    <label class="requisition-field-label">
                                        Collector Device
                                    </label>

                                    <select name="device_id" class="requisition-input">

                                        <option value="">All Devices</option>

                                        <?php $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                            <option value="<?php echo e($device->id); ?>"
                                                <?php if(request('device_id') == $device->id): echo 'selected'; endif; ?>>

                                                <?php echo e($device->device_name); ?>

                                                (<?php echo e($device->device_id); ?>)

                                            </option>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </select>

                                </div>


                                <div class="col-md-3 mb-3">

                                    <label class="requisition-field-label">
                                        Date From
                                    </label>

                                    <input type="date"
                                        name="date_from"
                                        class="requisition-input"
                                        value="<?php echo e(request('date_from')); ?>">

                                </div>


                                <div class="col-md-3 mb-3">

                                    <label class="requisition-field-label">
                                        Date To
                                    </label>

                                    <input type="date"
                                        name="date_to"
                                        class="requisition-input"
                                        value="<?php echo e(request('date_to')); ?>">

                                </div>

                            </div>


                            <div class="d-flex flex-wrap justify-content-end"
                                style="gap:10px;">

                                <button type="submit" class="requisition-save-button">

                                    <i class="fa fa-search"></i>
                                    Apply Filters

                                </button>

                                <a href="<?php echo e(route('admin.mpesa-collector.transactions.index')); ?>"
                                    class="requisition-cancel-button"
                                    style="display:inline-flex;align-items:center;justify-content:center;gap:6px;">

                                    <i class="fa fa-times"></i>
                                    Clear Filters

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </details>

    </div>


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-exchange-alt"></i>
                </div>

                <div>

                    <h5>Recorded M-Pesa Transactions</h5>

                    <p>

                        <?php echo e(number_format($transactions->total())); ?>


                        <?php echo e($transactions->total() === 1 ? 'transaction' : 'transactions'); ?>


                        <span class="mx-1">·</span>

                        Generated <?php echo e(now()->format('d M Y, H:i')); ?>


                    </p>

                </div>

            </div>

        </div>


        
        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>

                    <tr>

                        <th style="min-width:130px;">Transaction Date</th>

                        <th style="min-width:130px;">Receipt Number</th>

                        <th style="min-width:130px;">Transaction Type</th>

                        <th style="min-width:180px;">Counterparty</th>

                        <th style="min-width:110px;">Direction</th>

                        <th style="min-width:130px;">Amount</th>

                        <th style="min-width:150px;">Device</th>

                        <th style="min-width:130px;">Status</th>
                        <th style="width:90px;">Details</th>

                    </tr>

                </thead>


                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <?php

                            $statusClasses = [

                                'processed' => 'requisition-list-status-approved',

                                'failed' => 'requisition-list-status-rejected',

                                'pending' => 'requisition-list-status-pending',

                            ];

                            $directionLabels = [

                                'INCOMING' => 'Incoming',

                                'OUTGOING' => 'Outgoing',

                            ];

                        ?>

                        <tr>

                            
                            <td>

                                <?php if($transaction->transaction_at): ?>

                                    <span class="requisition-list-date">
                                        <?php echo e(\Illuminate\Support\Carbon::parse($transaction->transaction_at)->format('d M Y')); ?>

                                    </span>

                                    <div class="requisition-list-meta">
                                        <?php echo e(\Illuminate\Support\Carbon::parse($transaction->transaction_at)->format('h:i A')); ?>

                                    </div>

                                <?php else: ?>

                                    <span class="requisition-list-meta">—</span>

                                <?php endif; ?>

                            </td>


                            
                            <td>

                                <div class="requisition-list-number">
                                    <?php echo e($transaction->receipt_number ?: '—'); ?>

                                </div>

                            </td>


                            
                            <td>

                                <span class="requisition-list-department">
                                    <?php echo e(ucwords(str_replace('_', ' ', $transaction->transaction_type ?? 'Unknown'))); ?>

                                </span>

                            </td>


                            
                            <td>

                                <div class="requisition-list-number">
                                    <?php echo e($transaction->counterparty_name ?: '—'); ?>

                                </div>

                                <?php if($transaction->counterparty_phone): ?>

                                    <div class="requisition-list-meta">
                                        <?php echo e($transaction->counterparty_phone); ?>

                                    </div>

                                <?php endif; ?>

                                <?php if($transaction->account_reference): ?>

                                    <div class="requisition-list-meta">
                                        Account: <?php echo e($transaction->account_reference); ?>

                                    </div>

                                <?php endif; ?>

                            </td>


                            
                            <td>

                                <span class="requisition-list-department">
                                    <?php echo e($directionLabels[$transaction->direction] ?? $transaction->direction ?? '—'); ?>

                                </span>

                            </td>


                            
                            <td>

                                <div class="requisition-list-number">
                                    Ksh <?php echo e(number_format((float) $transaction->amount, 2)); ?>

                                </div>

                            </td>


                            
                            <td>

                                <div class="requisition-list-number">
                                    <?php echo e($transaction->message?->device?->device_name ?? '—'); ?>

                                </div>

                                <div class="requisition-list-meta">
                                    <?php echo e($transaction->message?->device?->device_id ?? ''); ?>

                                </div>

                            </td>


                            
                            <td>

                                <span class="requisition-list-status <?php echo e($statusClasses[$transaction->processing_status] ?? 'requisition-list-status-pending'); ?>">

                                    <span class="requisition-list-status-dot"></span>

                                    <?php echo e(ucfirst($transaction->processing_status ?? 'Unknown')); ?>


                                </span>

                            </td>
                            <td>
    <button type="button"
        class="requisition-list-action primary"
        data-toggle="modal"
        data-target="#transactionModal<?php echo e($transaction->id); ?>"
        title="View transaction details">

        <i class="fa fa-eye"></i>

    </button>
</td>


                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>

                            <td colspan="8">

                                <div class="requisition-table-empty">

                                    <div class="requisition-empty-icon">
                                        <i class="fa fa-exchange-alt"></i>
                                    </div>

                                    <h5>No transactions found</h5>

                                    <p>
                                        Transactions extracted from collected M-Pesa messages will appear here.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

            
<?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade"
        id="transactionModal<?php echo e($transaction->id); ?>"
        tabindex="-1"
        role="dialog"
        aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title">
                        <i class="fa fa-receipt mr-2"></i>
                        Transaction Details
                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <div class="requisition-section">

                        <div class="requisition-section-header">
                            <div class="requisition-section-heading">
                                <div class="requisition-section-icon">
                                    <i class="fa fa-info-circle"></i>
                                </div>
                                <div>
                                    <h5>Transaction Information</h5>
                                </div>
                            </div>
                        </div>

                        <div class="requisition-details-body">

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Receipt Number</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->receipt_number ?? '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Transaction Type</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->transaction_type ?? '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Amount</label>
                                    <div class="requisition-list-number">
                                        Ksh <?php echo e(number_format((float)$transaction->amount, 2)); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Transaction Cost</label>
                                    <div class="requisition-list-number">
                                        Ksh <?php echo e(number_format((float)$transaction->transaction_cost, 2)); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">M-Pesa Balance</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->balance !== null ? 'Ksh '.number_format((float)$transaction->balance, 2) : '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Daily Transaction Limit Remaining</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->daily_limit_remaining !== null ? 'Ksh '.number_format((float)$transaction->daily_limit_remaining, 2) : '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Counterparty</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->counterparty_name ?? '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Phone Number</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->counterparty_phone ?? '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Account Reference</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->account_reference ?? '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Shortcode</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->shortcode ?? '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Direction</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->direction ?? '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Transaction Date</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->transaction_at ? \Illuminate\Support\Carbon::parse($transaction->transaction_at)->format('d M Y, h:i A') : '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Collector Device</label>
                                    <div class="requisition-list-number">
                                        <?php echo e($transaction->message?->device?->device_name ?? '—'); ?>

                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="requisition-field-label">Processing Status</label>
                                    <div class="requisition-list-number">
                                        <?php echo e(ucfirst($transaction->processing_status ?? 'Unknown')); ?>

                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>


                    
                    <div class="requisition-section mt-3">

                        <div class="requisition-section-header">
                            <div class="requisition-section-heading">
                                <div class="requisition-section-icon">
                                    <i class="fa fa-comment-alt"></i>
                                </div>
                                <div>
                                    <h5>Original M-Pesa Message</h5>
                                    <p>Unmodified SMS received by the collector device.</p>
                                </div>
                            </div>
                        </div>

                        <div class="requisition-details-body">

                            <div class="p-3 bg-light rounded"
                                style="white-space:pre-wrap;word-break:break-word;">

                                <?php echo e($transaction->message?->raw_message ?? 'Original message unavailable.'); ?>


                            </div>

                        </div>

                    </div>


                    
                    <?php if($transaction->parsed_data): ?>

                        <div class="requisition-section mt-3">

                            <div class="requisition-section-header">
                                <div class="requisition-section-heading">
                                    <div class="requisition-section-icon">
                                        <i class="fa fa-code"></i>
                                    </div>
                                    <div>
                                        <h5>Parsed Transaction Data</h5>
                                    </div>
                                </div>
                            </div>

                            <div class="requisition-details-body">

                                <pre class="p-3 bg-light rounded"
                                    style="white-space:pre-wrap;word-break:break-word;"><?php echo e(json_encode($transaction->parsed_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>

                            </div>

                        </div>

                    <?php endif; ?>


                    
                    <?php if($transaction->processing_error): ?>

                        <div class="alert alert-danger mt-3">

                            <strong>Processing Error</strong>

                            <p class="mb-0">
                                <?php echo e($transaction->processing_error); ?>

                            </p>

                        </div>

                    <?php endif; ?>

                </div>

                <div class="modal-footer">

                    <button type="button"
                        class="requisition-cancel-button"
                        data-dismiss="modal">

                        Close

                    </button>

                </div>

            </div>

        </div>

    </div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



        </div>


        
        <?php if($transactions->count() > 8): ?>

            <div class="requisition-scroll-hint">

                <i class="fa fa-arrows-alt-v"></i>

                Scroll to view more transactions

            </div>

        <?php endif; ?>


        
        <?php if($transactions->total() > 0): ?>

            <div class="stores-pagination-section">

                <div class="stores-pagination-info">

                    <div class="stores-pagination-info-icon">
                        <i class="fa fa-layer-group"></i>
                    </div>

                    <div class="stores-pagination-info-text">

                        <span class="stores-pagination-info-label">
                            Showing transactions
                        </span>

                        <strong>
                            <?php echo e($transactions->firstItem() ?? 0); ?>

                            –
                            <?php echo e($transactions->lastItem() ?? 0); ?>

                        </strong>

                        <span class="stores-pagination-info-total">
                            of <?php echo e(number_format($transactions->total())); ?> total
                        </span>

                    </div>

                </div>

                <?php if($transactions->hasPages()): ?>

                    <div class="stores-pagination-controls">

                        <?php echo e($transactions->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5')); ?>


                    </div>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/mpesa-collector/transactions/index.blade.php ENDPATH**/ ?>