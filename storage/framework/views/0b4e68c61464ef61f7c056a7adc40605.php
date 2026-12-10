

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">
        <div class="requisition-header-content">
            <div class="requisition-header-icon">
                <i class="fa fa-sync-alt"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    M-Pesa Collector / Sync History
                </div>

                <h2 class="requisition-page-title">Sync History</h2>

                <p class="requisition-page-subtitle">
                    Monitor device synchronization activity, uploaded messages and processing results.
                </p>
            </div>
        </div>

        <div class="requisition-header-right">
            <a href="<?php echo e(route('admin.mpesa-collector.devices.index')); ?>"
               class="requisition-cancel-button">
                <i class="fa fa-mobile-alt mr-1"></i> Devices
            </a>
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

    
    <div class="requisition-section mb-4">
        <div class="requisition-section-header">
            <div>
                <h5 class="requisition-section-heading">
                    <span class="requisition-section-icon">
                        <i class="fa fa-chart-bar"></i>
                    </span>
                    Synchronization Overview
                </h5>

                <p class="requisition-list-meta mb-0">
                    Overall synchronization statistics.
                </p>
            </div>
        </div>

        <div class="requisition-details-body">
            <div class="row">

                <div class="col-md-4 col-lg-2 mb-3">
                    <div class="requisition-section h-100 mb-0">
                        <div class="requisition-section-header">
                            <i class="fa fa-history text-primary"></i>
                            <span class="requisition-list-meta">Total Syncs</span>
                        </div>
                        <div class="requisition-page-title">
                            <?php echo e(number_format($counts['all'])); ?>

                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2 mb-3">
                    <div class="requisition-section h-100 mb-0">
                        <div class="requisition-section-header">
                            <i class="fa fa-check-circle text-success"></i>
                            <span class="requisition-list-meta">Completed</span>
                        </div>
                        <div class="requisition-page-title">
                            <?php echo e(number_format($counts['completed'])); ?>

                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2 mb-3">
                    <div class="requisition-section h-100 mb-0">
                        <div class="requisition-section-header">
                            <i class="fa fa-exclamation-circle text-warning"></i>
                            <span class="requisition-list-meta">Partial</span>
                        </div>
                        <div class="requisition-page-title">
                            <?php echo e(number_format($counts['partial'])); ?>

                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2 mb-3">
                    <div class="requisition-section h-100 mb-0">
                        <div class="requisition-section-header">
                            <i class="fa fa-times-circle text-danger"></i>
                            <span class="requisition-list-meta">Failed</span>
                        </div>
                        <div class="requisition-page-title">
                            <?php echo e(number_format($counts['failed'])); ?>

                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2 mb-3">
                    <div class="requisition-section h-100 mb-0">
                        <div class="requisition-section-header">
                            <i class="fa fa-envelope text-info"></i>
                            <span class="requisition-list-meta">Messages Received</span>
                        </div>
                        <div class="requisition-page-title">
                            <?php echo e(number_format($counts['messages_received'])); ?>

                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-lg-2 mb-3">
                    <div class="requisition-section h-100 mb-0">
                        <div class="requisition-section-header">
                            <i class="fa fa-database text-success"></i>
                            <span class="requisition-list-meta">Messages Saved</span>
                        </div>
                        <div class="requisition-page-title">
                            <?php echo e(number_format($counts['messages_saved'])); ?>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    
    <div class="requisition-section donation-filters-section mb-4">
        <details class="donation-filters-details"
                 <?php echo e(request()->hasAny(['q', 'status', 'device_id', 'date_from', 'date_to']) ? 'open' : ''); ?>>

            <summary class="requisition-section-header donation-filters-summary">
                <div>
                    <h5 class="requisition-section-heading mb-1">
                        <span class="requisition-section-icon">
                            <i class="fa fa-filter"></i>
                        </span>
                        Filter Sync Records
                    </h5>

                    <p class="requisition-list-meta mb-0">
                        Search and narrow down synchronization records.
                    </p>
                </div>

                <i class="fa fa-chevron-down donation-filters-chevron"></i>
            </summary>

            <div class="donation-filters-body">
                <form method="GET"
                      action="<?php echo e(route('admin.mpesa-collector.sync-logs.index')); ?>">

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="requisition-field-label">Search</label>
                            <input type="text"
                                   name="q"
                                   class="requisition-input"
                                   value="<?php echo e(request('q')); ?>"
                                   placeholder="Sync reference or device name">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="requisition-field-label">Sync Status</label>
                            <select name="status" class="requisition-input">
                                <option value="">All Statuses</option>
                                <option value="completed" <?php echo e(request('status') === 'completed' ? 'selected' : ''); ?>>Completed</option>
                                <option value="partial" <?php echo e(request('status') === 'partial' ? 'selected' : ''); ?>>Partial</option>
                                <option value="failed" <?php echo e(request('status') === 'failed' ? 'selected' : ''); ?>>Failed</option>
                                <option value="processing" <?php echo e(request('status') === 'processing' ? 'selected' : ''); ?>>Processing</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="requisition-field-label">Device</label>
                            <select name="device_id" class="requisition-input">
                                <option value="">All Devices</option>

                                <?php $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($device->id); ?>"
                                        <?php echo e((string) request('device_id') === (string) $device->id ? 'selected' : ''); ?>>
                                        <?php echo e($device->device_name); ?> (<?php echo e($device->device_id); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="requisition-field-label">Date From</label>
                            <input type="date"
                                   name="date_from"
                                   class="requisition-input"
                                   value="<?php echo e(request('date_from')); ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="requisition-field-label">Date To</label>
                            <input type="date"
                                   name="date_to"
                                   class="requisition-input"
                                   value="<?php echo e(request('date_to')); ?>">
                        </div>

                    </div>

                    <div class="d-flex flex-wrap" style="gap:10px;">
                        <button type="submit" class="requisition-save-button">
                            <i class="fa fa-search mr-1"></i> Apply Filters
                        </button>

                        <a href="<?php echo e(route('admin.mpesa-collector.sync-logs.index')); ?>"
                           class="requisition-cancel-button">
                            <i class="fa fa-times mr-1"></i> Clear Filters
                        </a>
                    </div>

                </form>
            </div>
        </details>
    </div>

    
    <div class="requisition-section">

        <div class="requisition-section-header">
            <div>
                <h5 class="requisition-section-heading">
                    <span class="requisition-section-icon">
                        <i class="fa fa-list"></i>
                    </span>
                    Synchronization Records
                </h5>

                <p class="requisition-list-meta mb-0">
                    <?php echo e($syncLogs->total()); ?> synchronization records found.
                </p>
            </div>
        </div>

        <div class="requisition-details-body">

            <div class="requisition-list-table-wrapper">
                <table class="requisition-list-table">

                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Device</th>
                            <th>Sync Reference</th>
                            <th>Received</th>
                            <th>Saved</th>
                            <th>Duplicates</th>
                            <th>Processed</th>
                            <th>Status</th>
                            <th>Details</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $syncLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $syncLog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <?php
                                $statusClass = match($syncLog->sync_status) {
                                    'completed' => 'approved',
                                    'partial' => 'pending',
                                    'failed' => 'rejected',
                                    default => 'pending',
                                };
                            ?>

                            <tr>
                                <td>
                                    <strong>
                                        <?php echo e($syncLog->created_at ? \Illuminate\Support\Carbon::parse($syncLog->created_at)->format('d M Y') : '—'); ?>

                                    </strong>
                                    <div class="requisition-list-meta">
                                        <?php echo e($syncLog->created_at ? \Illuminate\Support\Carbon::parse($syncLog->created_at)->format('h:i A') : '—'); ?>

                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        <?php echo e($syncLog->device?->device_name ?? 'Unknown Device'); ?>

                                    </strong>
                                    <div class="requisition-list-meta">
                                        <?php echo e($syncLog->device?->device_id ?? '—'); ?>

                                    </div>
                                </td>

                                <td>
                                    <?php echo e($syncLog->sync_reference ?? '—'); ?>

                                </td>

                                <td><?php echo e(number_format($syncLog->messages_received)); ?></td>

                                <td><?php echo e(number_format($syncLog->messages_saved)); ?></td>

                                <td><?php echo e(number_format($syncLog->duplicates)); ?></td>

                                <td><?php echo e(number_format($syncLog->messages_processed)); ?></td>

                                <td>
                                    <span class="requisition-list-status requisition-list-status-<?php echo e($statusClass); ?>">
                                        <span class="requisition-list-status-dot"></span>
                                        <?php echo e(ucfirst($syncLog->sync_status)); ?>

                                    </span>
                                </td>

                                <td>
                                    <div class="requisition-list-actions">
                                        <button type="button"
                                                class="requisition-list-action primary"
                                                data-toggle="modal"
                                                data-target="#syncLogModal<?php echo e($syncLog->id); ?>"
                                                title="View sync details">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>
                                <td colspan="9">
                                    <div class="requisition-table-empty">
                                        <div class="requisition-empty-icon">
                                            <i class="fa fa-sync-alt"></i>
                                        </div>
                                        <strong>No synchronization records found.</strong>
                                        <p class="requisition-list-meta">
                                            Sync records will appear here when devices upload messages.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <div class="requisition-scroll-hint">
                <i class="fa fa-arrows-alt-h mr-1"></i>
                Scroll horizontally to view all columns.
            </div>

            
            <?php if($syncLogs->hasPages()): ?>
                <div class="stores-pagination-section">
                    <div class="stores-pagination-info">
                        Showing <?php echo e($syncLogs->firstItem()); ?> to <?php echo e($syncLogs->lastItem()); ?>

                        of <?php echo e($syncLogs->total()); ?> records
                    </div>

                    <div class="stores-pagination-controls">
                        <?php echo e($syncLogs->links('pagination::bootstrap-5')); ?>

                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>

    
    <?php $__currentLoopData = $syncLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $syncLog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="modal fade"
             id="syncLogModal<?php echo e($syncLog->id); ?>"
             tabindex="-1"
             role="dialog"
             aria-labelledby="syncLogModalLabel<?php echo e($syncLog->id); ?>"
             aria-hidden="true">

            <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title"
                            id="syncLogModalLabel<?php echo e($syncLog->id); ?>">
                            <i class="fa fa-sync-alt mr-2"></i>
                            Synchronization Details
                        </h5>

                        <button type="button"
                                class="close"
                                data-dismiss="modal"
                                aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                        <h6 class="font-weight-bold mb-3">Sync Information</h6>

                        <div class="row mb-3">

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Sync Reference</small>
                                <div><?php echo e($syncLog->sync_reference ?? '—'); ?></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Status</small>
                                <div>
                                    <strong><?php echo e(ucfirst($syncLog->sync_status)); ?></strong>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Device Name</small>
                                <div><?php echo e($syncLog->device?->device_name ?? 'Unknown Device'); ?></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Device ID</small>
                                <div><?php echo e($syncLog->device?->device_id ?? '—'); ?></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Started At</small>
                                <div>
                                    <?php echo e($syncLog->started_at ? \Illuminate\Support\Carbon::parse($syncLog->started_at)->format('d M Y, h:i:s A') : '—'); ?>

                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Completed At</small>
                                <div>
                                    <?php echo e($syncLog->completed_at ? \Illuminate\Support\Carbon::parse($syncLog->completed_at)->format('d M Y, h:i:s A') : '—'); ?>

                                </div>
                            </div>

                        </div>

                        <hr>

                        <h6 class="font-weight-bold mb-3">Message Statistics</h6>

                        <div class="row">

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Messages Received</small>
                                <h5><?php echo e(number_format($syncLog->messages_received)); ?></h5>
                            </div>

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Messages Saved</small>
                                <h5><?php echo e(number_format($syncLog->messages_saved)); ?></h5>
                            </div>

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Duplicates</small>
                                <h5><?php echo e(number_format($syncLog->duplicates)); ?></h5>
                            </div>

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Processed</small>
                                <h5><?php echo e(number_format($syncLog->messages_processed)); ?></h5>
                            </div>

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Unrecognized</small>
                                <h5><?php echo e(number_format($syncLog->messages_unrecognized)); ?></h5>
                            </div>

                            <div class="col-md-4 mb-3">
                                <small class="text-muted">Failed</small>
                                <h5><?php echo e(number_format($syncLog->messages_failed)); ?></h5>
                            </div>

                        </div>

                        <?php if($syncLog->error_message): ?>
                            <hr>

                            <h6 class="font-weight-bold text-danger">
                                Synchronization Error
                            </h6>

                            <div class="alert alert-danger">
                                <?php echo e($syncLog->error_message); ?>

                            </div>
                        <?php endif; ?>

                        <?php if($syncLog->metadata): ?>
                            <hr>

                            <h6 class="font-weight-bold mb-2">Additional Metadata</h6>

                            <pre class="bg-light p-3 rounded"
                                 style="white-space:pre-wrap; word-break:break-word;"><?php echo e(json_encode($syncLog->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)); ?></pre>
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/mpesa-collector/sync-logs.blade.php ENDPATH**/ ?>