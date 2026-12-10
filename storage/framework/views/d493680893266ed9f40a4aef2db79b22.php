

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="requisition-page">

    
    <div class="requisition-page-header">
        <div class="requisition-header-content">

            <div class="requisition-title-row">

                <div class="requisition-header-icon">
                    <i class="fa fa-shield"></i>
                </div>

                <div>
                    <div class="requisition-breadcrumb">
                        Administration / Users / Access
                    </div>

                    <h1 class="requisition-page-title">
                        User Access
                    </h1>

                    <p class="requisition-page-subtitle">
                        Manage this user's role and direct permissions.
                    </p>
                </div>

            </div>

            <div class="requisition-header-right">
                <div class="requisition-page-actions">

                    <a href="<?php echo e(route('admin.user.index')); ?>"
                       class="requisition-cancel-button">
                        <i class="fa fa-arrow-left"></i>
                        Back to Users
                    </a>

                </div>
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


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-user"></i>
                </div>

                <div>
                    <h5>User Information</h5>
                    <p>
                        The account whose access is being managed.
                    </p>
                </div>

            </div>

        </div>

        <div class="requisition-details-body">

            <div class="requisition-details-grid">

                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Name
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($user->name); ?>

                    </div>
                </div>

                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Email
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($user->email); ?>

                    </div>
                </div>

                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Current Role
                    </div>

                    <div class="requisition-detail-value">
                        <?php if($user->roles->first()): ?>
                            <?php echo e($user->roles->first()->name); ?>

                        <?php else: ?>
                            No role assigned
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>

    </div>


    
    <form method="POST"
          action="<?php echo e(route('admin.users.roles.update', $user->id)); ?>">

        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>


        
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fa fa-shield"></i>
                    </div>

                    <div>
                        <h5>User Role</h5>
                        <p>
                            Select the role assigned to this user.
                        </p>
                    </div>

                </div>

            </div>

            <div class="requisition-details-body">

                <div class="requisition-field">

                    <label for="role" class="requisition-field-label">
                        Role
                    </label>

                    <select name="role"
                            id="role"
                            class="requisition-input"
                            required>

                        <option value="">
                            Select Role
                        </option>

                        <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <option value="<?php echo e($role->name); ?>"
                                <?php echo e($user->hasRole($role->name) ? 'selected' : ''); ?>>

                                <?php echo e($role->name); ?>


                            </option>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                    <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="text-danger mt-1">
                            <?php echo e($message); ?>

                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                </div>

            </div>

        </div>


        
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fa fa-key"></i>
                    </div>

                    <div>
                        <h5>Direct User Permissions</h5>
                        <p>
                            These permissions are assigned directly to this
                            user and are separate from permissions inherited
                            through their role.
                        </p>
                    </div>

                </div>

                <span class="requisition-count-badge">
                    <?php echo e($permissions->count()); ?>

                </span>

            </div>


            <div class="requisition-list-table-wrapper">

                <table class="requisition-list-table">

                    <thead>
                        <tr>
                            <th style="width: 70px;">Select</th>
                            <th>Permission</th>
                            <th>Description</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <tr>

                                <td>
                                    <input type="checkbox"
                                           name="permissions[]"
                                           value="<?php echo e($permission->id); ?>"
                                           <?php echo e(in_array($permission->id, $directPermissionIds) ? 'checked' : ''); ?>>
                                </td>

                                <td>
                                    <?php echo e($permission->name); ?>

                                </td>

                                <td>
                                    <span class="requisition-table-secondary">
                                        <?php echo e($permission->name); ?>

                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>
                                <td colspan="3">

                                    <div class="requisition-table-empty">

                                        <div class="requisition-empty-icon">
                                            <i class="fa fa-key"></i>
                                        </div>

                                        <strong>
                                            No permissions found
                                        </strong>

                                        <p>
                                            There are currently no permissions
                                            available for assignment.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>


        
        <div class="requisition-bottom-actions">

            <a href="<?php echo e(route('admin.user.index')); ?>"
               class="requisition-cancel-button">

                <i class="fa fa-times"></i>
                Cancel

            </a>

            <button type="submit"
                    class="requisition-save-button">

                <i class="fa fa-save"></i>
                Save Access

            </button>

        </div>

    </form>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/user/roles.blade.php ENDPATH**/ ?>