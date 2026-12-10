


<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fas fa-wallet"></i>
            </div>

            <div>

                <div class="requisition-breadcrumb">
                    <span>Finance</span>
                    <i class="fas fa-chevron-right"></i>
                    <span>Cost Centres</span>
                    <i class="fas fa-chevron-right"></i>
                    <span>Edit Cost Centre</span>
                </div>

                <h1 class="requisition-page-title">
                    Edit Cost Centre
                </h1>

                <p class="requisition-page-subtitle">
                    Update <?php echo e($costCentre->name); ?> and its departmental information.
                </p>

            </div>

        </div>

        <div class="requisition-page-actions">

            <a href="<?php echo e(route('admin.finance.cost-centres.index')); ?>"
               class="requisition-cancel-button">

                <i class="fas fa-arrow-left"></i>
                <span>Back to Cost Centres</span>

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


    
    <?php if($errors->any()): ?>

        <div class="requisition-state-panel">

            <div class="requisition-state-main">

                <div class="requisition-state-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>

                <div class="requisition-state-text">

                    <strong>
                        Please correct the following errors
                    </strong>

                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>

                </div>

            </div>

        </div>

    <?php endif; ?>


    <form method="POST"
          action="<?php echo e(route('admin.finance.cost-centres.update', $costCentre)); ?>">

        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>


        
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fas fa-building"></i>
                    </div>

                    <div>
                        <h5>Cost Centre Information</h5>
                        <p>Update department and cost centre identification details.</p>
                    </div>

                </div>

            </div>


            <div class="row">

                
                <div class="col-md-4">

                    <div class="requisition-detail-item">

                        <label for="department_id"
                               class="requisition-detail-label">

                            Department
                            <span class="text-danger">*</span>

                        </label>

                        <select
                            id="department_id"
                            name="department_id"
                            class="form-control requisition-input <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required
                        >

                            <option value="">
                                Select Department
                            </option>

                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <option
                                    value="<?php echo e($department->id); ?>"
                                    <?php echo e((string) old('department_id', $costCentre->department_id) === (string) $department->id ? 'selected' : ''); ?>

                                >
                                    <?php echo e($department->name); ?>

                                </option>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </select>

                        <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                </div>


                
                <div class="col-md-4">

                    <div class="requisition-detail-item">

                        <label for="name"
                               class="requisition-detail-label">

                            Cost Centre Name
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?php echo e(old('name', $costCentre->name)); ?>"
                            class="form-control requisition-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="e.g. Primary School Fees"
                            required
                        >

                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                </div>


                
                <div class="col-md-4">

                    <div class="requisition-detail-item">

                        <label for="code"
                               class="requisition-detail-label">

                            Cost Centre Code
                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            id="code"
                            name="code"
                            value="<?php echo e(old('code', $costCentre->code)); ?>"
                            class="form-control requisition-input <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="Automatically generated"
                            readonly
                            required
                        >

                        <small class="text-muted">
                            Automatically generated from the selected department.
                        </small>

                        <?php $__errorArgs = ['code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                </div>

            </div>

        </div>


        
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fas fa-align-left"></i>
                    </div>

                    <div>
                        <h5>Description</h5>
                        <p>Update the purpose and scope of this cost centre.</p>
                    </div>

                </div>

            </div>


            <div class="row">

                <div class="col-md-12">

                    <div class="requisition-detail-item">

                        <label for="description"
                               class="requisition-detail-label">

                            Description

                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="3"
                            class="form-control requisition-input <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            placeholder="Describe the activities or expenses covered by this cost centre."
                        ><?php echo e(old('description', $costCentre->description)); ?></textarea>

                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>

                </div>

            </div>

        </div>


        
        <div class="requisition-section">

            <div class="requisition-section-header">

                <div class="requisition-section-heading">

                    <div class="requisition-section-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>

                    <div>
                        <h5>Additional Information</h5>
                        <p>Manage the availability of this cost centre.</p>
                    </div>

                </div>

            </div>


            <div class="row">

                
                <div class="col-md-4">

                    <div class="requisition-detail-item">

                        <span class="requisition-detail-label">
                            Cost Centre Status
                        </span>

                        <div class="requisition-state-panel">

                            <div class="requisition-state-main">

                                <div class="requisition-state-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>

                                <div class="requisition-state-text">

                                    <strong>
                                        <?php echo e($costCentre->is_active ? 'Active' : 'Inactive'); ?>

                                    </strong>

                                    <span>
                                        <?php echo e($costCentre->is_active
                                            ? 'Available for budgeting and expenditure allocations.'
                                            : 'Currently unavailable for new allocations.'); ?>

                                    </span>

                                </div>

                            </div>

                            <div class="requisition-state-actions">

                                <label>

                                    <input
                                        type="checkbox"
                                        id="is_active"
                                        name="is_active"
                                        value="1"
                                        <?php echo e(old('is_active', $costCentre->is_active) ? 'checked' : ''); ?>

                                    >

                                    <span>
                                        Keep active
                                    </span>

                                </label>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        
        <div class="requisition-bottom-actions">

            <div class="requisition-bottom-actions-left">

                <a href="<?php echo e(route('admin.finance.cost-centres.index')); ?>"
                   class="requisition-cancel-button">

                    <i class="fas fa-times"></i>
                    <span>Cancel</span>

                </a>

            </div>


            <div class="requisition-bottom-actions-right">

                <button type="submit"
                        class="requisition-add-button">

                    <i class="fas fa-save"></i>
                    <span>Update Cost Centre</span>

                </button>

            </div>

        </div>

    </form>

</div>

<?php $__env->stopSection(); ?>



<?php $__env->startPush('scripts'); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const departmentSelect = document.getElementById('department_id');
    const codeInput = document.getElementById('code');

    if (!departmentSelect || !codeInput) {
        return;
    }

    // Original department and code from the database.
    const originalDepartmentId = String(<?php echo json_encode($costCentre->department_id, 15, 512) ?>);
    const originalCode = <?php echo json_encode($costCentre->code, 15, 512) ?>;

    // Department IDs mapped to their department codes.
    const departments = <?php echo json_encode(
        $departments->mapWithKeys(function ($department) {
            return [
                $department->id => $department->code
            ];
        })
    , 15, 512) ?>;

    function generateCostCentreCode() {

        const departmentId = String(departmentSelect.value);
        const departmentCode = departments[departmentId];

        // No department selected.
        if (!departmentId || !departmentCode) {
            codeInput.value = '';
            return;
        }

        // If the original department is still selected,
        // retain the existing cost centre code.
        if (departmentId === originalDepartmentId) {
            codeInput.value = originalCode;
            return;
        }

        // Preview code for the newly selected department.
        // The controller must generate the actual next sequence.
        codeInput.value =
            departmentCode + '-' + departmentId + '-001';
    }

    // Generate code whenever the department changes.
    departmentSelect.addEventListener('change', generateCostCentreCode);

    // Initialize on page load.
    if (String(departmentSelect.value) !== originalDepartmentId) {
        generateCostCentreCode();
    } else if (!codeInput.value) {
        generateCostCentreCode();
    }

});
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/finance/cost_centres/edit.blade.php ENDPATH**/ ?>