


<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fas fa-truck"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <span>Stores</span>
                    <i class="fas fa-chevron-right"></i>
                    <span>Suppliers</span>
                </div>

                <h1 class="requisition-page-title">Suppliers</h1>

                <p class="requisition-page-subtitle">
                    Manage suppliers used for purchasing and store LPOs.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <a href="<?php echo e(route('admin.suppliers.create')); ?>"
               class="requisition-add-button">
                <i class="fas fa-plus"></i>
                <span>Add Supplier</span>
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



<div class="requisition-section donation-filters-section">

    <details class="donation-filters-details"
        <?php echo e(request()->hasAny(['search', 'category', 'status', 'payment_terms']) ? 'open' : ''); ?>>

        <summary class="requisition-section-header donation-filters-summary">

            <div class="requisition-section-heading">

                <div class="requisition-section-icon">
                    <i class="fa fa-filter"></i>
                </div>

                <div>
                    <h5>Search & Filter Suppliers</h5>
                    <p>Click to expand or collapse the supplier filters.</p>
                </div>

            </div>

            <i class="fa fa-chevron-down donation-filters-chevron"></i>

        </summary>

        <div class="requisition-details-body donation-filters-body">

            <div class="requisition-section">

                <div class="requisition-details-body">

                    <form method="GET" action="<?php echo e(route('admin.suppliers.index')); ?>">

                        
                        <div class="row mb-3">

                            <div class="col-md-4">

                                <label class="requisition-field-label">
                                    Search
                                </label>

                                <input
                                    type="text"
                                    name="search"
                                    value="<?php echo e(request('search')); ?>"
                                    class="requisition-input"
                                    placeholder="Supplier name, code, contact, phone, email or PIN"
                                >

                            </div>

                            
                            <div class="col-md-3">

                                <label class="requisition-field-label">
                                    Supplier Category
                                </label>

                                <select name="category" class="requisition-input">

                                    <option value="">All Categories</option>

                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <option
                                            value="<?php echo e($value); ?>"
                                            <?php if(request('category') === $value): echo 'selected'; endif; ?>
                                        >
                                            <?php echo e($label); ?>

                                        </option>

                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                </select>

                            </div>

                            
                            <div class="col-md-2">

                                <label class="requisition-field-label">
                                    Status
                                </label>

                                <select name="status" class="requisition-input">

                                    <option value="">All Statuses</option>

                                    <option value="active"
                                        <?php if(request('status') === 'active'): echo 'selected'; endif; ?>>
                                        Active
                                    </option>

                                    <option value="inactive"
                                        <?php if(request('status') === 'inactive'): echo 'selected'; endif; ?>>
                                        Inactive
                                    </option>

                                </select>

                            </div>

                            
                            <div class="col-md-3">

                                <label class="requisition-field-label">
                                    Payment Terms
                                </label>

                                <input
                                    type="text"
                                    name="payment_terms"
                                    value="<?php echo e(request('payment_terms')); ?>"
                                    class="requisition-input"
                                    placeholder="Cash, 30 Days, 60 Days..."
                                >

                            </div>

                        </div>

                        
                        <div class="d-flex flex-wrap justify-content-end"
                             style="gap: 10px;">

                            <button type="submit"
                                    class="requisition-save-button">

                                <i class="fa fa-search"></i>
                                Apply Filters

                            </button>

                            <a
                                href="<?php echo e(route('admin.suppliers.index')); ?>"
                                class="requisition-cancel-button"
                                style="display:inline-flex;align-items:center;justify-content:center;gap:6px;"
                            >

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
                    <i class="fas fa-truck"></i>
                </div>

                <div>
                    <h5>Suppliers</h5>
                    <p>Suppliers available for purchasing and store LPOs.</p>
                </div>
            </div>

            <?php if($suppliers->total()): ?>
                <span class="requisition-count-badge">
                    <?php echo e($suppliers->total()); ?>

                    <?php echo e($suppliers->total() === 1 ? 'Supplier' : 'Suppliers'); ?>

                </span>
            <?php endif; ?>

        </div>

        <?php if($suppliers->count()): ?>

            <div class="requisition-list-table-wrapper">

                <table class="requisition-list-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Supplier</th>
                            <th>Category</th>
                            <th>Contact</th>
                            <th>Payment Terms</th>
                            <th>Credit Limit</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <tr>

                                
                                <td>
                                    <span class="requisition-list-row-number">
                                        <?php echo e($suppliers->firstItem() + $loop->index); ?>

                                    </span>
                                </td>

                                
                                <td>
                                    <div class="requisition-list-number">

                                        <a href="<?php echo e(route('admin.suppliers.show', $supplier)); ?>">
                                            <?php echo e($supplier->name); ?>

                                        </a>

                                        <div class="requisition-list-meta">
                                            <?php echo e($supplier->supplier_code); ?>

                                        </div>

                                    </div>
                                </td>

                                
                                <td>
                                    <?php if($supplier->category && isset($categories[$supplier->category])): ?>

                                        <span class="requisition-list-purpose">
                                            <?php echo e($categories[$supplier->category]); ?>

                                        </span>

                                    <?php elseif($supplier->category): ?>

                                        <span class="requisition-list-purpose">
                                            <?php echo e(\Illuminate\Support\Str::headline($supplier->category)); ?>

                                        </span>

                                    <?php else: ?>

                                        <span class="requisition-list-time">
                                            Not assigned
                                        </span>

                                    <?php endif; ?>
                                </td>

                                
                                <td>

                                    <?php if($supplier->contact_person): ?>
                                        <div class="requisition-list-purpose">
                                            <?php echo e($supplier->contact_person); ?>

                                        </div>
                                    <?php endif; ?>

                                    <?php if($supplier->phone): ?>
                                        <div class="requisition-list-time">
                                            <?php echo e($supplier->phone); ?>

                                        </div>
                                    <?php endif; ?>

                                    <?php if($supplier->email): ?>
                                        <div class="requisition-list-time">
                                            <?php echo e($supplier->email); ?>

                                        </div>
                                    <?php endif; ?>

                                    <?php if(!$supplier->contact_person && !$supplier->phone && !$supplier->email): ?>
                                        <span class="requisition-list-time">—</span>
                                    <?php endif; ?>

                                </td>

                                
                                <td>
                                    <?php if($supplier->payment_terms): ?>

                                        <span class="requisition-list-purpose">
                                            <?php echo e($supplier->payment_terms); ?>

                                        </span>

                                    <?php else: ?>

                                        <span class="requisition-list-time">—</span>

                                    <?php endif; ?>
                                </td>

                                
                                <td>
                                    <div class="requisition-list-purpose">
                                        KES <?php echo e(number_format((float) $supplier->credit_limit, 2)); ?>

                                    </div>
                                </td>

                                
                                <td>

                                    <?php if($supplier->is_active): ?>

                                        <span class="requisition-list-status requisition-list-status-completed">
                                            <span class="requisition-list-status-dot"></span>
                                            Active
                                        </span>

                                    <?php else: ?>

                                        <span class="requisition-list-status requisition-list-status-cancelled">
                                            <span class="requisition-list-status-dot"></span>
                                            Inactive
                                        </span>

                                    <?php endif; ?>

                                </td>

                                
                                <td>

                                    <div class="requisition-list-actions">

                                        <a href="<?php echo e(route('admin.suppliers.show', $supplier)); ?>"
                                           class="requisition-list-action primary"
                                           title="View Supplier"
                                           aria-label="View Supplier">

                                            <i class="fas fa-eye"></i>

                                        </a>

                                        <a href="<?php echo e(route('admin.suppliers.edit', $supplier)); ?>"
                                           class="requisition-list-action"
                                           title="Edit Supplier"
                                           aria-label="Edit Supplier">

                                            <i class="fas fa-edit"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </tbody>

                </table>

            </div>

            

<?php if($suppliers->total() > 0): ?>

    <div class="stores-pagination-section">

        <div class="stores-pagination-info">

            <div class="stores-pagination-info-icon">
                <i class="fa fa-layer-group"></i>
            </div>

            <div class="stores-pagination-info-text">

                <span class="stores-pagination-info-label">
                    Showing suppliers
                </span>

                <strong>
                    <?php echo e($suppliers->firstItem() ?? 0); ?>

                    –
                    <?php echo e($suppliers->lastItem() ?? 0); ?>

                </strong>

                <span class="stores-pagination-info-total">
                    of <?php echo e(number_format($suppliers->total())); ?> total
                </span>

            </div>

        </div>

        <?php if($suppliers->hasPages()): ?>

            <div class="stores-pagination-controls">
                <?php echo e($suppliers->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5')); ?>

            </div>

        <?php endif; ?>

    </div>

<?php endif; ?>


        <?php else: ?>

            
            <div class="requisition-table-empty">

                <div class="requisition-empty-icon">
                    <i class="fas fa-truck"></i>
                </div>

                <h5>No Suppliers Found</h5>

                <p>
                    <?php if(request()->hasAny(['search', 'category', 'status', 'payment_terms'])): ?>
                        No suppliers match your selected filters.
                    <?php else: ?>
                        No suppliers have been added to the Stores system yet.
                    <?php endif; ?>
                </p>

                <?php if(request()->hasAny(['search', 'category', 'status', 'payment_terms'])): ?>

                    <a href="<?php echo e(route('admin.suppliers.index')); ?>"
                       class="requisition-cancel-button">

                        <i class="fas fa-undo"></i>
                        Clear Filters

                    </a>

                <?php else: ?>

                    <a href="<?php echo e(route('admin.suppliers.create')); ?>"
                       class="requisition-add-button">

                        <i class="fas fa-plus"></i>
                        <span>Add First Supplier</span>

                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/suppliers/index.blade.php ENDPATH**/ ?>