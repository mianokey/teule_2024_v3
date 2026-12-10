

<?php $__env->startSection('content'); ?>

<link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">

<div class="store-requisition-page">

    
    <div class="requisition-page-header">
        <div>
            <h3>
                <i class="fa fa-envelope"></i>
                M-Pesa Messages
            </h3>
            <p>View and monitor SMS messages received from registered devices.</p>
        </div>

        <div>
            <a href="<?php echo e(route('admin.mpesa-collector.devices.index')); ?>"
               class="btn btn-outline-primary">
                <i class="fa fa-mobile"></i>
                Collector Devices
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

    
    <div class="row mb-4">

        <?php
            $cards = [
                ['label' => 'Total Messages', 'value' => $counts['all'], 'icon' => 'fa-envelope'],
                ['label' => 'Pending', 'value' => $counts['pending'], 'icon' => 'fa-clock'],
                ['label' => 'Processed', 'value' => $counts['processed'], 'icon' => 'fa-check-circle'],
                ['label' => 'Unrecognized', 'value' => $counts['unrecognized'], 'icon' => 'fa-question-circle'],
                ['label' => 'Failed', 'value' => $counts['failed'], 'icon' => 'fa-exclamation-circle'],
            ];
        ?>

        <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md col-sm-6 mb-3">
                <div class="requisition-section h-100">
                    <div class="p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <?php echo e($card['label']); ?>

                                </small>
                                <h4 class="mb-0 mt-2">
                                    <?php echo e(number_format($card['value'])); ?>

                                </h4>
                            </div>
                            <i class="fa <?php echo e($card['icon']); ?> fa-2x text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

    
    <div class="requisition-section mb-4">

        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <i class="fa fa-filter requisition-section-icon"></i>
                <span>Search and Filter Messages</span>
            </div>
        </div>

        <div class="p-3">
            <form method="GET"
                  action="<?php echo e(route('admin.mpesa-collector.messages.index')); ?>">

                <div class="row align-items-end">

                    <div class="col-md-5 mb-3">
                        <label>Search Messages</label>
                        <input type="text"
                               name="q"
                               class="form-control"
                               value="<?php echo e(request('q')); ?>"
                               placeholder="Search SMS, sender or receipt number">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label>Processing Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Statuses</option>
                            <?php $__currentLoopData = ['pending', 'processed', 'unrecognized', 'failed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>"
                                    <?php echo e(request('status') === $status ? 'selected' : ''); ?>>
                                    <?php echo e(ucfirst($status)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label>Device</label>
                        <select name="device_id" class="form-control">
                            <option value="">All Devices</option>
                            <?php $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($device->id); ?>"
                                    <?php echo e((string) request('device_id') === (string) $device->id ? 'selected' : ''); ?>>
                                    <?php echo e($device->device_name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-2 mb-3">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fa fa-search"></i> Filter
                        </button>

                        <a href="<?php echo e(route('admin.mpesa-collector.messages.index')); ?>"
                           class="btn btn-light btn-block mt-2">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    
    <div class="requisition-section">

        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <i class="fa fa-comments requisition-section-icon"></i>
                <span>Uploaded SMS Messages</span>
            </div>

            <span class="text-muted">
                <?php echo e($messages->total()); ?> messages
            </span>
        </div>

        <div class="requisition-list-table-wrapper">

            <table class="table requisition-list-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>SMS Details</th>
                        <th>Device</th>
                        <th>Transaction</th>
                        <th>Status</th>
                        <th>Received</th>
                        <th>Uploaded</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>
                            <td>
                                <?php echo e($messages->firstItem() + $loop->index); ?>

                            </td>

                            <td style="min-width: 280px; max-width: 400px;">
                                <strong><?php echo e($message->sender); ?></strong>

                                <div class="mt-1"
                                     style="white-space: normal; overflow-wrap: anywhere;">
                                    <?php echo e($message->raw_message); ?>

                                </div>

                                <?php if($message->processing_error): ?>
                                    <div class="text-danger small mt-2">
                                        <strong>Processing error:</strong>
                                        <?php echo e($message->processing_error); ?>

                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if($message->device): ?>
                                    <strong><?php echo e($message->device->device_name); ?></strong>
                                    <div class="text-muted small">
                                        <?php echo e($message->device->device_id); ?>

                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Unknown device</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if($message->transaction): ?>
                                    <strong>
                                        <?php echo e($message->transaction->receipt_number ?? 'N/A'); ?>

                                    </strong>

                                    <div class="small text-muted">
                                        <?php echo e(str_replace('_', ' ', $message->transaction->transaction_type)); ?>

                                    </div>

                                    <div class="small">
                                        <?php echo e($message->transaction->currency ?? 'KES'); ?>

                                        <?php echo e(number_format((float) $message->transaction->amount, 2)); ?>

                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Not parsed</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php
                                    $statusClass = [
                                        'pending' => 'requisition-list-status-pending',
                                        'processed' => 'requisition-list-status-approved',
                                        'unrecognized' => 'requisition-list-status-rejected',
                                        'failed' => 'requisition-list-status-rejected',
                                    ][$message->processing_status] ?? '';
                                ?>

                                <span class="requisition-list-status <?php echo e($statusClass); ?>">
                                    <?php echo e(ucfirst($message->processing_status)); ?>

                                </span>
                            </td>

                            <td>
                                <?php echo e($message->message_received_at
                                    ? $message->message_received_at->format('d M Y, h:i A')
                                    : 'N/A'); ?>

                            </td>

                            <td>
                                <?php echo e($message->uploaded_at
                                    ? $message->uploaded_at->format('d M Y, h:i A')
                                    : $message->created_at?->format('d M Y, h:i A')); ?>

                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>
                            <td colspan="7">
                                <div class="requisition-table-empty">
                                    <i class="fa fa-inbox fa-2x mb-2"></i>
                                    <p>No SMS messages found.</p>
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="stores-pagination-section">
            <?php echo e($messages->links()); ?>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/mpesa-collector/messages/index.blade.php ENDPATH**/ ?>