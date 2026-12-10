

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-mobile-alt"></i>
            </div>

            <div>

                <div class="requisition-breadcrumb">
                    <span>M-Pesa</span>
                    <span>/</span>
                    <span>Collector Devices</span>
                </div>

                <h1 class="requisition-page-title">
                    M-Pesa Collector Devices
                </h1>

                <p class="requisition-page-subtitle">
                    Register, approve and manage devices collecting M-Pesa transaction messages.
                </p>

            </div>

        </div>

        <div class="requisition-header-right">
            <span class="requisition-list-status requisition-list-status-approved">
                <span class="requisition-list-status-dot"></span>
                Device Management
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


    
    <?php if(session('new_device_token')): ?>

        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fa fa-shield-alt"></i>
                    </div>

                    <div>
                        <h5>Device Approved Successfully</h5>

                        <p>
                            The device has been approved and its API credentials have been generated.
                        </p>
                    </div>

                </div>

            </div>

            <div class="requisition-details-body">

                <div class="alert alert-warning">
                    <i class="fa fa-exclamation-triangle mr-2"></i>
                    Copy the API token and securely enter it into the approved Android collector.
                    This token should be treated as confidential.
                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="requisition-field-label">
                            Device Name
                        </label>

                        <input type="text"
                            class="requisition-input"
                            value="<?php echo e(session('new_device_name')); ?>"
                            readonly>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="requisition-field-label">
                            Device ID
                        </label>

                        <input type="text"
                            class="requisition-input"
                            value="<?php echo e(session('new_device_id')); ?>"
                            readonly>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="requisition-field-label">
                            Device API Token
                        </label>

                        <div class="d-flex" style="gap:8px;">

                            <input type="password"
                                id="mpesaDeviceToken"
                                class="requisition-input"
                                value="<?php echo e(session('new_device_token')); ?>"
                                readonly>

                            <button type="button"
                                class="requisition-save-button"
                                onclick="toggleMpesaToken()"
                                title="Show or hide token">

                                <i class="fa fa-eye"></i>

                            </button>

                            <button type="button"
                                class="requisition-cancel-button"
                                onclick="copyMpesaToken()"
                                title="Copy token">

                                <i class="fa fa-copy"></i>

                            </button>

                        </div>

                    </div>

                </div>

                <small class="text-muted">
                    Keep this token secure. It will not be displayed again after this approval response.
                </small>

            </div>

        </div>

    <?php endif; ?>


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-chart-pie"></i>
                </div>

                <div>
                    <h5>Device Registration Overview</h5>

                    <p>
                        Summary of registered M-Pesa collector devices by approval status.
                    </p>
                </div>

            </div>

        </div>

        <div class="requisition-details-body">

            <div class="row">

                <div class="col-xl-2 col-md-4 col-6 mb-3">

                    <div class="requisition-section h-100 mb-0">

                        <div class="requisition-section-heading">
                            <div class="requisition-section-icon">
                                <i class="fa fa-mobile-alt"></i>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="requisition-list-meta">All Devices</div>

                            <div class="requisition-page-title" style="font-size:26px;">
                                <?php echo e(number_format($counts['all'] ?? 0)); ?>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-xl-2 col-md-4 col-6 mb-3">

                    <div class="requisition-section h-100 mb-0">

                        <div class="requisition-section-heading">
                            <div class="requisition-section-icon">
                                <i class="fa fa-clock"></i>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="requisition-list-meta">Pending</div>

                            <div class="requisition-page-title" style="font-size:26px;">
                                <?php echo e(number_format($counts['pending'] ?? 0)); ?>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-xl-2 col-md-4 col-6 mb-3">

                    <div class="requisition-section h-100 mb-0">

                        <div class="requisition-section-heading">
                            <div class="requisition-section-icon">
                                <i class="fa fa-check-circle"></i>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="requisition-list-meta">Approved</div>

                            <div class="requisition-page-title" style="font-size:26px;">
                                <?php echo e(number_format($counts['approved'] ?? 0)); ?>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-xl-2 col-md-4 col-6 mb-3">

                    <div class="requisition-section h-100 mb-0">

                        <div class="requisition-section-heading">
                            <div class="requisition-section-icon">
                                <i class="fa fa-pause-circle"></i>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="requisition-list-meta">Suspended</div>

                            <div class="requisition-page-title" style="font-size:26px;">
                                <?php echo e(number_format($counts['suspended'] ?? 0)); ?>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-xl-2 col-md-4 col-6 mb-3">

                    <div class="requisition-section h-100 mb-0">

                        <div class="requisition-section-heading">
                            <div class="requisition-section-icon">
                                <i class="fa fa-times-circle"></i>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="requisition-list-meta">Rejected</div>

                            <div class="requisition-page-title" style="font-size:26px;">
                                <?php echo e(number_format($counts['rejected'] ?? 0)); ?>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-xl-2 col-md-4 col-6 mb-3">

                    <div class="requisition-section h-100 mb-0">

                        <div class="requisition-section-heading">
                            <div class="requisition-section-icon">
                                <i class="fa fa-ban"></i>
                            </div>
                        </div>

                        <div class="mt-3">
                            <div class="requisition-list-meta">Revoked</div>

                            <div class="requisition-page-title" style="font-size:26px;">
                                <?php echo e(number_format($counts['revoked'] ?? 0)); ?>

                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    
    <div class="requisition-section donation-filters-section">

        <details class="donation-filters-details"
            <?php echo e(request()->filled('status') ? 'open' : ''); ?>>

            <summary class="requisition-section-header donation-filters-summary">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fa fa-filter"></i>
                    </div>

                    <div>
                        <h5>Search & Filter Collector Devices</h5>

                        <p>
                            Filter registered devices by their approval status.
                        </p>
                    </div>

                </div>

                <i class="fa fa-chevron-down donation-filters-chevron"></i>

            </summary>

            <div class="requisition-details-body donation-filters-body">

                <div class="requisition-section">

                    <div class="requisition-details-body">

                        <form method="GET"
                            action="<?php echo e(route('admin.mpesa-collector.devices.index')); ?>">

                            <div class="row mb-3">

                                <div class="col-md-3">

                                    <label class="requisition-field-label">
                                        Device Status
                                    </label>

                                    <select name="status" class="requisition-input">

                                        <option value="">All Devices</option>

                                        <option value="pending"
                                            <?php if(request('status') === 'pending'): echo 'selected'; endif; ?>>
                                            Pending Approval
                                        </option>

                                        <option value="approved"
                                            <?php if(request('status') === 'approved'): echo 'selected'; endif; ?>>
                                            Approved
                                        </option>

                                        <option value="suspended"
                                            <?php if(request('status') === 'suspended'): echo 'selected'; endif; ?>>
                                            Suspended
                                        </option>

                                        <option value="rejected"
                                            <?php if(request('status') === 'rejected'): echo 'selected'; endif; ?>>
                                            Rejected
                                        </option>

                                        <option value="revoked"
                                            <?php if(request('status') === 'revoked'): echo 'selected'; endif; ?>>
                                            Revoked
                                        </option>

                                    </select>

                                </div>

                            </div>

                            <div class="d-flex flex-wrap justify-content-end"
                                style="gap:10px;">

                                <button type="submit" class="requisition-save-button">
                                    <i class="fa fa-search"></i>
                                    Apply Filters
                                </button>

                                <a href="<?php echo e(route('admin.mpesa-collector.devices.index')); ?>"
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
                    <i class="fa fa-mobile-alt"></i>
                </div>

                <div>
                    <h5>Registered Collector Devices</h5>

                    <p>
                        <?php echo e(number_format($devices->total())); ?>

                        <?php echo e($devices->total() === 1 ? 'device' : 'devices'); ?>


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

                        <th style="min-width:170px;">
                            Device
                        </th>

                        <th style="min-width:130px;">
                            Location
                        </th>

                        <th style="min-width:130px;">
                            Department
                        </th>

                        <th style="min-width:130px;">
                            Status
                        </th>

                        <th style="min-width:140px;">
                            Approved By
                        </th>

                        <th style="min-width:130px;">
                            Last Sync
                        </th>

                        <th style="min-width:150px;">
    Last Seen
</th>


                        <th style="min-width:130px;">
                            Registered
                        </th>

                        <th style="width:180px;">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <?php

                            $statusClasses = [

                                'pending' =>
                                'requisition-list-status-pending',

                                'approved' =>
                                'requisition-list-status-approved',

                                'rejected' =>
                                'requisition-list-status-rejected',

                                'suspended' =>
                                'requisition-list-status-pending',

                                'revoked' =>
                                'requisition-list-status-rejected',

                            ];

                            $statusLabels = [

                                'pending' => 'Pending Approval',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'suspended' => 'Suspended',
                                'revoked' => 'Revoked',

                            ];

                        ?>

                        <tr>

                            
                            <td>

                                <div class="requisition-list-number">
                                    <?php echo e($device->device_name); ?>

                                </div>

                                <div class="requisition-list-meta">
                                    <?php echo e($device->device_id); ?>

                                </div>

                            </td>


                            
                            <td>

                                <span class="requisition-list-department">
                                    <?php echo e($device->location ?: '—'); ?>

                                </span>

                            </td>


                            
                            <td>

                                <span class="requisition-list-department">
                                    <?php echo e($device->department ?: '—'); ?>

                                </span>

                            </td>


                            
                            <td>

                                <span class="requisition-list-status <?php echo e($statusClasses[$device->status] ?? 'requisition-list-status-draft'); ?>">

                                    <span class="requisition-list-status-dot"></span>

                                    <?php echo e($statusLabels[$device->status] ?? ucfirst($device->status)); ?>


                                </span>

                            </td>


                            
                            <td>

                                <span class="requisition-list-department">
                                    <?php echo e(optional($device->approver)->name ?? '—'); ?>

                                </span>

                            </td>


                            
                            <td>

                                <?php if($device->last_sync_at): ?>

                                    <span class="requisition-list-date">
                                        <?php echo e(\Illuminate\Support\Carbon::parse($device->last_sync_at)->format('d M Y')); ?>

                                    </span>

                                    <div class="requisition-list-meta">
                                        <?php echo e(\Illuminate\Support\Carbon::parse($device->last_sync_at)->format('h:i A')); ?>

                                    </div>

                                <?php else: ?>

                                    <span class="requisition-list-meta">
                                        Never synced
                                    </span>

                                <?php endif; ?>

                            </td>

                            
<td>

    <?php if($device->last_seen_at): ?>

        <span class="requisition-list-date">
            <?php echo e(\Illuminate\Support\Carbon::parse($device->last_seen_at)->format('d M Y')); ?>

        </span>

        <div class="requisition-list-meta">
            <?php echo e(\Illuminate\Support\Carbon::parse($device->last_seen_at)->format('h:i A')); ?>

        </div>

        <div class="requisition-list-meta">
            <?php echo e(\Illuminate\Support\Carbon::parse($device->last_seen_at)->diffForHumans()); ?>

        </div>

    <?php else: ?>

        <span class="requisition-list-meta">
            Never connected
        </span>

    <?php endif; ?>

</td>



                            
                            <td>

                                <span class="requisition-list-date">
                                    <?php echo e($device->created_at->format('d M Y')); ?>

                                </span>

                                <div class="requisition-list-meta">
                                    <?php echo e($device->created_at->format('h:i A')); ?>

                                </div>

                            </td>


                            
                            <td>

                                <div class="requisition-list-actions">

                                    
                                    <?php if($device->status === 'pending'): ?>

                                        <form method="POST"
                                            action="<?php echo e(route('admin.mpesa-collector.devices.approve', $device->id)); ?>"
                                            onsubmit="return confirm('Approve this collector device?');">

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>

                                            <button type="submit"
                                                class="requisition-list-action primary"
                                                title="Approve device">

                                                <i class="fa fa-check"></i>

                                            </button>

                                        </form>


                                        <form method="POST"
                                            action="<?php echo e(route('admin.mpesa-collector.devices.reject', $device->id)); ?>"
                                            onsubmit="return confirm('Reject this device registration?');">

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>

                                            <button type="submit"
                                                class="requisition-list-action"
                                                title="Reject device">

                                                <i class="fa fa-times"></i>

                                            </button>

                                        </form>

                                    
                                    <?php elseif($device->status === 'approved'): ?>

                                        <form method="POST"
                                            action="<?php echo e(route('admin.mpesa-collector.devices.suspend', $device->id)); ?>"
                                            onsubmit="return confirm('Suspend this collector device?');">

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>

                                            <button type="submit"
                                                class="requisition-list-action"
                                                title="Suspend device">

                                                <i class="fa fa-pause"></i>

                                            </button>

                                        </form>


                                        <form method="POST"
                                            action="<?php echo e(route('admin.mpesa-collector.devices.revoke', $device->id)); ?>"
                                            onsubmit="return confirm('Revoke access to this device?');">

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>

                                            <button type="submit"
                                                class="requisition-list-action"
                                                title="Revoke device">

                                                <i class="fa fa-ban"></i>

                                            </button>

                                        </form>

                                    
                                    <?php elseif($device->status === 'suspended'): ?>

                                        <form method="POST"
                                            action="<?php echo e(route('admin.mpesa-collector.devices.revoke', $device->id)); ?>"
                                            onsubmit="return confirm('Revoke access to this device?');">

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>

                                            <button type="submit"
                                                class="requisition-list-action"
                                                title="Revoke device">

                                                <i class="fa fa-ban"></i>

                                            </button>

                                        </form>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>

                            <td colspan="9">

                                <div class="requisition-table-empty">

                                    <div class="requisition-empty-icon">
                                        <i class="fa fa-mobile-alt"></i>
                                    </div>

                                    <h5>
                                        No collector devices found
                                    </h5>

                                    <p>
                                        Devices registered through the Teule M-Pesa Collector
                                        Android application will appear here.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        
        <?php if($devices->count() > 8): ?>

            <div class="requisition-scroll-hint">

                <i class="fa fa-arrows-alt-v"></i>

                Scroll to view more devices

            </div>

        <?php endif; ?>


        
        <?php if($devices->total() > 0): ?>

            <div class="stores-pagination-section">

                <div class="stores-pagination-info">

                    <div class="stores-pagination-info-icon">
                        <i class="fa fa-layer-group"></i>
                    </div>

                    <div class="stores-pagination-info-text">

                        <span class="stores-pagination-info-label">
                            Showing devices
                        </span>

                        <strong>
                            <?php echo e($devices->firstItem() ?? 0); ?>

                            –
                            <?php echo e($devices->lastItem() ?? 0); ?>

                        </strong>

                        <span class="stores-pagination-info-total">
                            of <?php echo e(number_format($devices->total())); ?> total
                        </span>

                    </div>

                </div>

                <?php if($devices->hasPages()): ?>

                    <div class="stores-pagination-controls">

                        <?php echo e($devices->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5')); ?>


                    </div>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</div>



<script>
    function toggleMpesaToken() {

        const token = document.getElementById('mpesaDeviceToken');

        if (!token) return;

        token.type = token.type === 'password' ? 'text' : 'password';
    }

    function copyMpesaToken() {

        const token = document.getElementById('mpesaDeviceToken');

        if (!token) return;

        token.type = 'text';
        token.select();
        token.setSelectionRange(0, 99999);

        if (navigator.clipboard && window.isSecureContext) {

            navigator.clipboard.writeText(token.value)
                .then(() => alert('Device API token copied successfully.'))
                .catch(() => alert('Unable to copy token. Please select and copy it manually.'));

        } else {

            try {
                document.execCommand('copy');
                alert('Device API token copied successfully.');
            } catch (error) {
                alert('Unable to copy token. Please select and copy it manually.');
            }

        }

        token.type = 'password';
    }
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/mpesa-collector/devices.blade.php ENDPATH**/ ?>