<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="requisition-page">

    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-key"></i>
            </div>

            <div>

                <div class="requisition-breadcrumb">
                    <span>Administration</span>
                    <i class="fa fa-angle-right"></i>
                    <span>Access Control</span>
                </div>

                <h1 class="requisition-page-title">
                    Permissions
                </h1>

                <p class="requisition-page-subtitle">
                    Manage individual permissions available to the system.
                </p>

            </div>

        </div>

        <div class="requisition-page-actions">

            <a href="<?php echo e(route('admin.permissions.create')); ?>"
               class="requisition-add-button">
                <i class="fa fa-plus"></i>
                Create Permission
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

    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-key"></i>
                </div>

                <div>

                    <h5>System Permissions</h5>

                    <p>
                        Permissions are assigned to roles or directly to users.
                    </p>

                </div>

            </div>

            <span class="requisition-count-badge">
                <?php echo e($permissions->count()); ?> permissions
            </span>

        </div>

        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Permission</th>
                        <th>Guard</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php $__empty_1 = true; $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <tr>

                        <td>
                            <span class="requisition-list-row-number">
                                <?php echo e($loop->iteration); ?>

                            </span>
                        </td>

                        <td>

                            <div class="requisition-list-number">
                                <?php echo e($permission->name); ?>

                            </div>

                            <div class="requisition-list-meta">
                                <?php echo e($permission->description ?? 'System permission'); ?>

                            </div>

                        </td>

                        <td>
                            <span class="requisition-list-item-count">
                                <?php echo e($permission->guard_name); ?>

                            </span>
                        </td>

                        <td>
                            <span class="requisition-list-date">
                                <?php echo e($permission->created_at?->format('d M Y')); ?>

                            </span>
                        </td>

                        <td>

                            <div class="requisition-list-actions">

                                <a href="<?php echo e(route('admin.permissions.edit', $permission->id)); ?>"
                                   class="requisition-add-button primary"
                                   title="Edit permission">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <form method="POST"
                                      action="<?php echo e(route('admin.permissions.destroy', $permission->id)); ?>"
                                      onsubmit="return confirm('Delete this permission?');"
                                      style="display:inline;">

                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit"
                                            class="requisition-list-action danger"
                                            title="Delete permission">
                                        <i class="fa fa-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <tr>

                        <td colspan="5">

                            <div class="requisition-table-empty">

                                <div class="requisition-empty-icon">
                                    <i class="fa fa-key"></i>
                                </div>

                                <h5>No permissions found</h5>

                                <p>
                                    Create the first system permission.
                                </p>

                                <a href="<?php echo e(route('admin.permissions.create')); ?>"
                                   class="requisition-add-button">
                                    <i class="fa fa-plus"></i>
                                    Create Permission
                                </a>

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/permissions/index.blade.php ENDPATH**/ ?>