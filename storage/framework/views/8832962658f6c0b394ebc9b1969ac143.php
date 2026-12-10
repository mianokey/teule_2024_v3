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
                    <span>Permissions</span>
                    <i class="fa fa-angle-right"></i>
                    <span>Create</span>
                </div>

                <h1 class="requisition-page-title">
                    Create Permission
                </h1>

                <p class="requisition-page-subtitle">
                    Create an individual capability that can be assigned to roles or users.
                </p>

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

    <div class="requisition-card">

        <div class="requisition-card-header">

            <div>

                <div class="requisition-card-title">
                    Permission Details
                </div>

                <div class="requisition-card-subtitle">
                    Use a clear, consistent permission name.
                </div>

            </div>

        </div>

        <div class="requisition-details-body">

            <form method="POST"
                  action="<?php echo e(route('admin.permissions.store')); ?>">

                <?php echo csrf_field(); ?>

                <div class="row">

                    <div class="col-md-7">

                        <label class="requisition-field-label"
                               for="name">
                            Permission Name
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="requisition-input"
                               value="<?php echo e(old('name')); ?>"
                               placeholder="e.g. approve pettycash"
                               required>

                    </div>

                    <div class="col-md-5">

                        <label class="requisition-field-label"
                               for="guard_name">
                            Guard
                        </label>

                        <input type="text"
                               name="guard_name"
                               id="guard_name"
                               class="requisition-input"
                               value="<?php echo e(old('guard_name', 'web')); ?>"
                               readonly>

                    </div>

                </div>

                <div class="row mt-3">

                    <div class="col-md-12">

                        <label class="requisition-field-label"
                               for="description">
                            Description
                        </label>

                        <textarea name="description"
                                  id="description"
                                  class="requisition-input"
                                  rows="3"
                                  placeholder="Explain what this permission allows the user to do."><?php echo e(old('description')); ?></textarea>

                    </div>

                </div>

                <div class="requisition-bottom-actions">

                    <div class="requisition-bottom-actions-left">

                        <a href="<?php echo e(route('admin.permissions.index')); ?>"
                           class="requisition-cancel-button">
                            <i class="fa fa-arrow-left"></i>
                            Cancel
                        </a>

                    </div>

                    <div class="requisition-bottom-actions-right">

                        <button type="submit"
                                class="requisition-add-button">
                            <i class="fa fa-save"></i>
                            Create Permission
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/permissions/create.blade.php ENDPATH**/ ?>