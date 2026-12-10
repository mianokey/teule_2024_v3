


<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css?v=2.0.0')); ?>">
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
                </div>

                <h1 class="requisition-page-title">
                    Cost Centres
                </h1>

                <p class="requisition-page-subtitle">
                    Create and manage departmental cost centres for budgeting and expenditure tracking.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">

            <a href="<?php echo e(route('admin.finance.cost-centres.create')); ?>"
               class="requisition-add-button">
                <i class="fas fa-plus"></i>
                <span>New Cost Centre</span>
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
                    <i class="fas fa-filter"></i>
                </div>

                <div>
                    <h5>Search &amp; Filter</h5>
                    <p>
                        Find cost centres by name, code or department.
                    </p>
                </div>

            </div>

        </div>

        <div class="requisition-section-body">

            <form method="GET"
                  action="<?php echo e(route('admin.finance.cost-centres.index')); ?>">

                <div class="row">

                    
                    <div class="col-md-5">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Search
                            </label>

                            <input
                                type="text"
                                name="search"
                                value="<?php echo e(request('search')); ?>"
                                class="form-control requisition-input"
                                placeholder="Cost centre name or code"
                            >

                        </div>

                    </div>

                    
                    <div class="col-md-3">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Department
                            </label>

                            <select
                                name="department_id"
                                class="form-control requisition-input"
                            >

                                <option value="">
                                    All Departments
                                </option>

                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                    <option
                                        value="<?php echo e($department->id); ?>"
                                        <?php echo e((string) request('department_id') === (string) $department->id ? 'selected' : ''); ?>

                                    >
                                        <?php echo e($department->name); ?>

                                    </option>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </select>

                        </div>

                    </div>

                    
                    <div class="col-md-2">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-control requisition-input"
                            >

                                <option value="">All Statuses</option>

                                <option value="active"
                                    <?php echo e(request('status') === 'active' ? 'selected' : ''); ?>>
                                    Active
                                </option>

                                <option value="inactive"
                                    <?php echo e(request('status') === 'inactive' ? 'selected' : ''); ?>>
                                    Inactive
                                </option>

                            </select>

                        </div>

                    </div>

                    
                    <div class="col-md-2">

                        <div class="requisition-detail-item">

                            <label class="requisition-detail-label">
                                &nbsp;
                            </label>

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="requisition-add-button"
                                >
                                    <i class="fas fa-search"></i>
                                    Filter
                                </button>

                                <a
                                    href="<?php echo e(route('admin.finance.cost-centres.index')); ?>"
                                    class="requisition-cancel-button"
                                >
                                    <i class="fas fa-times"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fas fa-list-alt"></i>
                </div>

                <div>
                    <h5>Cost Centre List</h5>

                    <p>
                        Cost centres currently registered under the organisation's departments.
                    </p>
                </div>

            </div>

            <?php if($costCentres->count()): ?>

                <span class="requisition-count-badge">
                    <?php echo e($costCentres->total()); ?>

                    <?php echo e($costCentres->total() === 1 ? 'Cost Centre' : 'Cost Centres'); ?>

                </span>

            <?php endif; ?>

        </div>

        <?php if($costCentres->count()): ?>

            <div class="requisition-list-table-wrapper">

                <table class="requisition-list-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Cost Centre</th>
                            <th>Code</th>
                            <th>Department</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__currentLoopData = $costCentres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $costCentre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <tr>

                                
                                <td>
                                    <div class="requisition-list-row-number">
                                        <?php echo e($costCentres->firstItem() + $index); ?>

                                    </div>
                                </td>

                                
                                <td>

                                    <div class="requisition-list-number">
                                        <?php echo e($costCentre->name); ?>

                                    </div>

                                    <div class="requisition-list-meta">
                                        Created <?php echo e($costCentre->created_at?->format('d M Y') ?? '—'); ?>

                                    </div>

                                </td>

                                
                                <td>
                                    <strong><?php echo e($costCentre->code); ?></strong>
                                </td>

                                
                                <td>
                                    <div class="requisition-list-purpose">
                                        <?php echo e($costCentre->department->name ?? '—'); ?>

                                    </div>
                                </td>

                                
                                <td>
                                    <?php echo e($costCentre->description ?: '—'); ?>

                                </td>

                                
                                <td>

                                    <?php if($costCentre->is_active): ?>

                                        <span class="stores-badge stores-badge-success">
                                            Active
                                        </span>

                                    <?php else: ?>

                                        <span class="stores-badge stores-badge-secondary">
                                            Inactive
                                        </span>

                                    <?php endif; ?>

                                </td>

                                
                                <td>

                                    <div class="requisition-list-actions">

                                        
                                        <a
                                            href="<?php echo e(route('admin.finance.cost-centres.edit', $costCentre)); ?>"
                                            class="requisition-list-action"
                                            title="Edit Cost Centre"
                                        >
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        
                                        <form
                                            method="POST"
                                            action="<?php echo e(route('admin.finance.cost-centres.toggle-status', $costCentre)); ?>"
                                            class="d-inline"
                                        >

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>

                                            <button
                                                type="submit"
                                                class="requisition-list-action"
                                                title="<?php echo e($costCentre->is_active ? 'Deactivate Cost Centre' : 'Activate Cost Centre'); ?>"
                                                onclick="return confirm('<?php echo e($costCentre->is_active ? 'Deactivate' : 'Activate'); ?> this cost centre?');"
                                            >

                                                <?php if($costCentre->is_active): ?>
                                                    <i class="fas fa-toggle-on"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-toggle-off"></i>
                                                <?php endif; ?>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </tbody>

                </table>

            </div>

            
            <?php if($costCentres->total() > 0): ?>

                <div class="stores-pagination-section">

                    <div class="stores-pagination-info">

                        <div class="stores-pagination-info-icon">
                            <i class="fa fa-layer-group"></i>
                        </div>

                        <div class="stores-pagination-info-text">

                            <span class="stores-pagination-info-label">
                                Showing cost centres
                            </span>

                            <strong>
                                <?php echo e($costCentres->firstItem() ?? 0); ?>

                                –
                                <?php echo e($costCentres->lastItem() ?? 0); ?>

                            </strong>

                            <span class="stores-pagination-info-total">
                                of <?php echo e(number_format($costCentres->total())); ?> total
                            </span>

                        </div>

                    </div>

                    <?php if($costCentres->hasPages()): ?>

                        <div class="stores-pagination-controls">
                            <?php echo e($costCentres->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5')); ?>

                        </div>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

        <?php else: ?>

            <div class="requisition-table-empty">

                <div class="requisition-empty-icon">
                    <i class="fas fa-wallet"></i>
                </div>

                <h5>No Cost Centres Found</h5>

                <p>
                    No cost centres match your current search or filter.
                </p>

                <a
                    href="<?php echo e(route('admin.finance.cost-centres.create')); ?>"
                    class="requisition-add-button"
                >
                    <i class="fas fa-plus"></i>
                    Create First Cost Centre
                </a>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/finance/cost_centres/index.blade.php ENDPATH**/ ?>