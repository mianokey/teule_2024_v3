

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-envelope"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <span>M-Pesa</span>
                    <span>/</span>
                    <span>Messages</span>
                </div>

                <h1 class="requisition-page-title">
                    Collected M-Pesa Messages
                </h1>

                <p class="requisition-page-subtitle">
                    View uploaded SMS messages and monitor their processing status.
                </p>
            </div>

        </div>

                <div class="d-flex flex-wrap" style="gap:10px;">

   

</div>


        <div class="requisition-header-right">
            <span class="requisition-list-status requisition-list-status-approved">
                <span class="requisition-list-status-dot"></span>
                Message Management
            </span>
             <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('RETRY MPESA COLLECTOR MESSAGES')): ?>
        <form method="POST"
              action="<?php echo e(route('admin.mpesa-collector.messages.retry-all')); ?>"
              onsubmit="return confirm('Retry all failed and unrecognized messages matching the current search and device filters?');">

            <?php echo csrf_field(); ?>

            <input type="hidden" name="q" value="<?php echo e(request('q')); ?>">
            <input type="hidden" name="status" value="<?php echo e(request('status')); ?>">
            <input type="hidden" name="device_id" value="<?php echo e(request('device_id')); ?>">

            <button type="submit" class="requisition-save-button">
                <i class="fa fa-redo mr-1"></i>
                Retry All Failed / Unrecognized
            </button>

        </form>
    <?php endif; ?>
    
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
                    <h5>Message Processing Overview</h5>
                    <p>Summary of uploaded messages and processing results.</p>
                </div>
            </div>

        </div>



        <div class="requisition-details-body">

            <div class="row">

                <?php
                    $summaryCards = [
                        ['label' => 'All Messages', 'value' => $counts['all'] ?? 0, 'icon' => 'fa-envelope'],
                        ['label' => 'Pending', 'value' => $counts['pending'] ?? 0, 'icon' => 'fa-clock'],
                        ['label' => 'Processed', 'value' => $counts['processed'] ?? 0, 'icon' => 'fa-check-circle'],
                        ['label' => 'Unrecognized', 'value' => $counts['unrecognized'] ?? 0, 'icon' => 'fa-question-circle'],
                        ['label' => 'Failed', 'value' => $counts['failed'] ?? 0, 'icon' => 'fa-exclamation-circle'],
                    ];
                ?>

                <?php $__currentLoopData = $summaryCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <div class="col-xl col-md-4 col-6 mb-3">

                        <div class="requisition-section h-100 mb-0">

                            <div class="requisition-section-heading">
                                <div class="requisition-section-icon">
                                    <i class="fa <?php echo e($card['icon']); ?>"></i>
                                </div>
                            </div>

                            <div class="mt-3">
                                <div class="requisition-list-meta">
                                    <?php echo e($card['label']); ?>

                                </div>

                                <div class="requisition-page-title" style="font-size:26px;">
                                    <?php echo e(number_format($card['value'])); ?>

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
            <?php echo e(request()->hasAny(['q', 'status', 'device_id']) ? 'open' : ''); ?>>

            <summary class="requisition-section-header donation-filters-summary">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fa fa-filter"></i>
                    </div>

                    <div>
                        <h5>Search & Filter Messages</h5>
                        <p>Find messages by SMS content, receipt, device or status.</p>
                    </div>

                </div>

                <i class="fa fa-chevron-down donation-filters-chevron"></i>

            </summary>

            <div class="requisition-details-body donation-filters-body">

                <div class="requisition-section">

                    <div class="requisition-details-body">

                        <form method="GET"
                            action="<?php echo e(route('admin.mpesa-collector.messages.index')); ?>">

                            <div class="row mb-3">

                                <div class="col-md-5 mb-3">

                                    <label class="requisition-field-label">
                                        Search
                                    </label>

                                    <input type="text"
                                        name="q"
                                        class="requisition-input"
                                        value="<?php echo e(request('q')); ?>"
                                        placeholder="SMS content, sender or receipt number">

                                </div>

                                <div class="col-md-3 mb-3">

                                    <label class="requisition-field-label">
                                        Processing Status
                                    </label>

                                    <select name="status" class="requisition-input">

                                        <option value="">All Statuses</option>

                                        <?php $__currentLoopData = ['pending', 'processed', 'unrecognized', 'failed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                            <option value="<?php echo e($status); ?>"
                                                <?php if(request('status') === $status): echo 'selected'; endif; ?>>
                                                <?php echo e(ucfirst($status)); ?>

                                            </option>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </select>

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="requisition-field-label">
                                        Collector Device
                                    </label>

                                    <select name="device_id" class="requisition-input">

                                        <option value="">All Devices</option>

                                        <?php $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                            <option value="<?php echo e($device->id); ?>"
                                                <?php if((string) request('device_id') === (string) $device->id): echo 'selected'; endif; ?>>
                                                <?php echo e($device->device_name); ?> (<?php echo e($device->device_id); ?>)
                                            </option>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </select>

                                </div>

                            </div>

                            <div class="d-flex flex-wrap justify-content-end"
                                style="gap:10px;">

                                <button type="submit" class="requisition-save-button">
                                    <i class="fa fa-search"></i>
                                    Apply Filters
                                </button>

                                <a href="<?php echo e(route('admin.mpesa-collector.messages.index')); ?>"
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
                    <i class="fa fa-comments"></i>
                </div>

                <div>
                    <h5>Uploaded SMS Messages</h5>

                    <p>
                        <?php echo e(number_format($messages->total())); ?>

                        <?php echo e($messages->total() === 1 ? 'message' : 'messages'); ?>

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
                        <th style="min-width:110px;">Sender</th>
                        <th style="min-width:240px;">Message Preview</th>
                        <th style="min-width:160px;">Device</th>
                        <th style="min-width:160px;">Transaction</th>
                        <th style="min-width:120px;">Status</th>
                        <th style="min-width:130px;">Received</th>
                        <th style="width:90px;">Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <?php

                            $statusClasses = [
                                'pending' => 'requisition-list-status-pending',
                                'processed' => 'requisition-list-status-approved',
                                'unrecognized' => 'requisition-list-status-rejected',
                                'failed' => 'requisition-list-status-rejected',
                            ];

                        ?>

                        <tr>

                            
                            <td>
                                <span class="requisition-list-number">
                                    <?php echo e($message->sender); ?>

                                </span>
                            </td>


                            
                            <td style="max-width:340px;">

                                <div style="white-space:normal;overflow-wrap:anywhere;">
                                    <?php echo e(\Illuminate\Support\Str::limit(
                                        preg_replace('/\s+/', ' ', $message->raw_message),
                                        105
                                    )); ?>

                                </div>

                            </td>


                            
                            <td>

                                <?php if($message->device): ?>

                                    <div class="requisition-list-number">
                                        <?php echo e($message->device->device_name); ?>

                                    </div>

                                    <div class="requisition-list-meta">
                                        <?php echo e($message->device->device_id); ?>

                                    </div>

                                <?php else: ?>

                                    <span class="requisition-list-meta">
                                        Unknown device
                                    </span>

                                <?php endif; ?>

                            </td>


                            
                            <td>

                                <?php if($message->transaction): ?>

                                    <div class="requisition-list-number">
                                        <?php echo e($message->transaction->receipt_number ?: 'No Receipt'); ?>

                                    </div>

                                    <div class="requisition-list-meta">
                                        <?php echo e(str_replace('_', ' ', $message->transaction->transaction_type)); ?>

                                    </div>

                                    <div class="requisition-list-meta">
                                        <?php echo e($message->transaction->currency ?? 'KES'); ?>

                                        <?php echo e(number_format((float) $message->transaction->amount, 2)); ?>

                                    </div>

                                <?php else: ?>

                                    <span class="requisition-list-meta">
                                        Not parsed
                                    </span>

                                <?php endif; ?>

                            </td>


                            
                            <td>

                                <span class="requisition-list-status <?php echo e($statusClasses[$message->processing_status] ?? 'requisition-list-status-draft'); ?>">

                                    <span class="requisition-list-status-dot"></span>

                                    <?php echo e(ucfirst($message->processing_status)); ?>


                                </span>

                            </td>


                            
                            <td>

                                <span class="requisition-list-date">
                                    <?php echo e($message->message_received_at
                                        ? \Illuminate\Support\Carbon::parse($message->message_received_at)->format('d M Y')
                                        : '—'); ?>

                                </span>

                                <div class="requisition-list-meta">
                                    <?php echo e($message->message_received_at
                                        ? \Illuminate\Support\Carbon::parse($message->message_received_at)->format('h:i A')
                                        : ''); ?>

                                </div>

                            </td>


                            

<td>

    <div class="requisition-list-actions">

        
        <button type="button"
            class="requisition-list-action primary"
            title="View complete message"
            data-toggle="modal"
            data-target="#messageModal<?php echo e($message->id); ?>">

            <i class="fa fa-eye"></i>

        </button>

        
        <?php if(in_array($message->processing_status, ['failed', 'unrecognized'])): ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('RETRY MPESA COLLECTOR MESSAGES')): ?>

                <form method="POST"
                      action="<?php echo e(route('admin.mpesa-collector.messages.retry', $message->id)); ?>"
                      onsubmit="return confirm('Retry processing this message?');">

                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>

                    <button type="submit"
                        class="requisition-list-action"
                        title="Retry message">

                        <i class="fa fa-redo"></i>

                    </button>

                </form>

            <?php endif; ?>
        <?php endif; ?>

    </div>

</td>


                        </tr>


                        
                        <div class="modal fade"
                            id="messageModal<?php echo e($message->id); ?>"
                            tabindex="-1"
                            role="dialog"
                            aria-hidden="true">

                            <div class="modal-dialog modal-lg modal-dialog-scrollable"
                                role="document">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title">
                                            <i class="fa fa-envelope mr-2"></i>
                                            SMS Message Details
                                        </h5>

                                        <button type="button"
                                            class="close"
                                            data-dismiss="modal"
                                            aria-label="Close">

                                            <span aria-hidden="true">&times;</span>

                                        </button>

                                    </div>


                                    <div class="modal-body">

                                        <div class="row mb-3">

                                            <div class="col-md-6 mb-3">
                                                <label class="requisition-field-label">Sender</label>
                                                <div class="requisition-list-number">
                                                    <?php echo e($message->sender); ?>

                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="requisition-field-label">Device</label>
                                                <div class="requisition-list-number">
                                                    <?php echo e($message->device->device_name ?? 'Unknown device'); ?>

                                                </div>
                                                <div class="requisition-list-meta">
                                                    <?php echo e($message->device->device_id ?? '—'); ?>

                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="requisition-field-label">Received At</label>
                                                <div>
                                                    <?php echo e($message->message_received_at
                                                        ? \Illuminate\Support\Carbon::parse($message->message_received_at)->format('d M Y, h:i A')
                                                        : '—'); ?>

                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="requisition-field-label">Uploaded At</label>
                                                <div>
                                                    <?php echo e($message->uploaded_at
                                                        ? \Illuminate\Support\Carbon::parse($message->uploaded_at)->format('d M Y, h:i A')
                                                        : ($message->created_at ? \Illuminate\Support\Carbon::parse($message->created_at)->format('d M Y, h:i A') : '—')); ?>

                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="requisition-field-label">Processing Status</label>
                                                <div>
                                                    <span class="requisition-list-status <?php echo e($statusClasses[$message->processing_status] ?? 'requisition-list-status-draft'); ?>">
                                                        <span class="requisition-list-status-dot"></span>
                                                        <?php echo e(ucfirst($message->processing_status)); ?>

                                                    </span>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="requisition-field-label">Processed At</label>
                                                <div>
                                                    <?php echo e($message->processed_at
                                                        ? \Illuminate\Support\Carbon::parse($message->processed_at)->format('d M Y, h:i A')
                                                        : 'Not processed'); ?>

                                                </div>
                                            </div>

                                        </div>


                                        <div class="mb-4">

                                            <label class="requisition-field-label">
                                                Complete Original SMS
                                            </label>

                                            <div class="requisition-section">
                                                <div class="requisition-details-body"
                                                    style="white-space:pre-wrap;overflow-wrap:anywhere;">
                                                    <?php echo e($message->raw_message); ?>

                                                </div>
                                            </div>

                                        </div>


                                        <?php if($message->transaction): ?>

                                            <div class="mb-4">

                                                <label class="requisition-field-label">
                                                    Parsed Transaction Details
                                                </label>

                                                <div class="requisition-section">

                                                    <div class="requisition-details-body">

                                                        <div class="row">

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">Receipt Number</label>
                                                                <div><?php echo e($message->transaction->receipt_number ?: '—'); ?></div>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">Transaction Type</label>
                                                                <div><?php echo e(str_replace('_', ' ', $message->transaction->transaction_type)); ?></div>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">Direction</label>
                                                                <div><?php echo e($message->transaction->direction ?: '—'); ?></div>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">Payment Channel</label>
                                                                <div><?php echo e($message->transaction->payment_channel ?: '—'); ?></div>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">Amount</label>
                                                                <div>
                                                                    <?php echo e($message->transaction->currency ?? 'KES'); ?>

                                                                    <?php echo e(number_format((float) $message->transaction->amount, 2)); ?>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">Transaction Cost</label>
                                                                <div>
                                                                    <?php echo e(number_format((float) $message->transaction->transaction_cost, 2)); ?>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">M-Pesa Balance</label>
                                                                <div>
                                                                    <?php echo e($message->transaction->balance !== null
                                                                        ? number_format((float) $message->transaction->balance, 2)
                                                                        : '—'); ?>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">Counterparty</label>
                                                                <div><?php echo e($message->transaction->counterparty_name ?: '—'); ?></div>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">Counterparty Phone</label>
                                                                <div><?php echo e($message->transaction->counterparty_phone ?: '—'); ?></div>
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label class="requisition-field-label">Transaction Date</label>
                                                                <div>
                                                                    <?php echo e($message->transaction->transaction_at
                                                                        ? \Illuminate\Support\Carbon::parse($message->transaction->transaction_at)->format('d M Y, h:i A')
                                                                        : '—'); ?>

                                                                </div>
                                                            </div>

                                                        </div>

                                                        <?php if($message->transaction->parsed_data): ?>

                                                            <hr>

                                                            <label class="requisition-field-label">
                                                                Additional Parsed Data
                                                            </label>

                                                            <pre style="white-space:pre-wrap;overflow-wrap:anywhere;margin-bottom:0;"><?php echo e(json_encode($message->transaction->parsed_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>

                                                        <?php endif; ?>

                                                    </div>

                                                </div>

                                            </div>

                                        <?php endif; ?>


                                        <?php if($message->processing_error): ?>

                                            <div class="alert alert-danger">

                                                <strong>
                                                    <i class="fa fa-exclamation-triangle mr-1"></i>
                                                    Processing Error
                                                </strong>

                                                <p class="mb-0 mt-2">
                                                    <?php echo e($message->processing_error); ?>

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
                                        <?php if(in_array($message->processing_status, ['failed', 'unrecognized'])): ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('RETRY MPESA COLLECTOR MESSAGES')): ?>
        <form method="POST"
              action="<?php echo e(route('admin.mpesa-collector.messages.retry', $message->id)); ?>"
              onsubmit="return confirm('Retry processing this M-Pesa message?');">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>

            <button type="submit" class="requisition-save-button">
                <i class="fa fa-redo mr-1"></i> Retry Processing
            </button>
        </form>
    <?php endif; ?>
<?php endif; ?>


                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>

                            <td colspan="7">

                                <div class="requisition-table-empty">

                                    <div class="requisition-empty-icon">
                                        <i class="fa fa-envelope-open"></i>
                                    </div>

                                    <h5>No M-Pesa messages found</h5>

                                    <p>
                                        Messages uploaded by approved collector devices
                                        will appear here.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        
        <?php if($messages->total() > 0): ?>

            <div class="stores-pagination-section">

                <div class="stores-pagination-info">

                    <div class="stores-pagination-info-icon">
                        <i class="fa fa-layer-group"></i>
                    </div>

                    <div class="stores-pagination-info-text">

                        <span class="stores-pagination-info-label">
                            Showing messages
                        </span>

                        <strong>
                            <?php echo e($messages->firstItem() ?? 0); ?>

                            –
                            <?php echo e($messages->lastItem() ?? 0); ?>

                        </strong>

                        <span class="stores-pagination-info-total">
                            of <?php echo e(number_format($messages->total())); ?> total
                        </span>

                    </div>

                </div>

                <?php if($messages->hasPages()): ?>

                    <div class="stores-pagination-controls">
                        <?php echo e($messages->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5')); ?>

                    </div>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/mpesa-collector/messages.blade.php ENDPATH**/ ?>