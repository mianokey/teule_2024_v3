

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
                    <a href="<?php echo e(route('admin.suppliers.index')); ?>">
                        Suppliers
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span><?php echo e($supplier->supplier_code); ?></span>
                </div>

                <h1 class="requisition-page-title">
                    <?php echo e($supplier->name); ?>

                </h1>

                <p class="requisition-page-subtitle">
                    Supplier details and account information.
                </p>
            </div>

        </div>

        <div class="requisition-header-right">
            <div class="requisition-page-actions">

                <a href="<?php echo e(route('admin.suppliers.edit', $supplier)); ?>" class="requisition-add-button">
                    <i class="fas fa-edit"></i>
                    Edit
                </a>

                <a href="<?php echo e(route('admin.suppliers.index')); ?>" class="requisition-cancel-button">
                    <i class="fas fa-arrow-left"></i>
                    Back
                </a>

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


    
    <div class="requisition-state-panel">

        <div class="requisition-state-main">

            <div class="requisition-state-icon">
                <?php if($supplier->is_active): ?>
                <i class="fas fa-check-circle"></i>
                <?php else: ?>
                <i class="fas fa-ban"></i>
                <?php endif; ?>
            </div>

            <div class="requisition-state-text">

                <strong>
                    <?php echo e($supplier->is_active ? 'Active Supplier' : 'Inactive Supplier'); ?>

                </strong>

                <span>
                    Supplier Code: <?php echo e($supplier->supplier_code); ?>

                </span>

            </div>

        </div>

        <div class="requisition-state-actions">

            <?php if($supplier->is_active): ?>

            <form method="POST" action="<?php echo e(route('admin.suppliers.deactivate', $supplier)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>

                <button type="submit" class="requisition-cancel-button"
                    onclick="return confirm('Deactivate this supplier?')">
                    <i class="fas fa-toggle-off"></i>
                    Deactivate
                </button>
            </form>

            <?php else: ?>

            <form method="POST" action="<?php echo e(route('admin.suppliers.activate', $supplier)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>

                <button type="submit" class="requisition-add-button">
                    <i class="fas fa-toggle-on"></i>
                    Activate
                </button>
            </form>

            <?php endif; ?>

        </div>

    </div>


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-building"></i>
                </span>

                <div>
                    <h5>Supplier Details</h5>
                    <p>Supplier identification and contact information.</p>
                </div>

            </div>

        </div>


        <div class="row">

            <div class="col-md-3">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Supplier Code
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        <?php echo e($supplier->supplier_code); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-5">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Supplier Name
                    </div>

                    <div class="requisition-detail-value fw-semibold">
                        <?php echo e($supplier->name); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Contact Person
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($supplier->contact_person ?: '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Phone
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($supplier->phone ?: '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Email
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($supplier->email ?: '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Tax PIN
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($supplier->tax_pin ?: '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Supplier Category
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($categories[$supplier->category] ?? ($supplier->category ?
                        \Illuminate\Support\Str::headline($supplier->category) : '—')); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Payment Terms
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo e($supplier->payment_terms ?: '—'); ?>

                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="requisition-detail-item">
                    <div class="requisition-detail-label">
                        Address
                    </div>

                    <div class="requisition-detail-value">
                        <?php echo nl2br(e($supplier->address ?: '—')); ?>

                    </div>
                </div>
            </div>

        </div>

    </div>


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-calculator"></i>
                </span>

                <div>
                    <h5>Supplier Account</h5>
                    <p>Current supplier account position.</p>
                </div>

            </div>

        </div>


        <div class="requisition-summary-strip">

            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Opening Balance
                </div>

                <div class="requisition-summary-value">
                    <?php echo e(number_format((float) $supplier->opening_balance, 2)); ?>

                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Total Debit
                </div>

                <div class="requisition-summary-value">
                    <?php echo e(number_format($totalDebit, 2)); ?>

                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Total Credit
                </div>

                <div class="requisition-summary-value">
                    <?php echo e(number_format($totalCredit, 2)); ?>

                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Current Balance
                </div>

                <div class="requisition-summary-value">
                    <?php echo e(number_format($currentBalance, 2)); ?>

                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Credit Limit
                </div>

                <div class="requisition-summary-value">
                    <?php echo e(number_format((float) $supplier->credit_limit, 2)); ?>

                </div>
            </div>


            <div class="requisition-summary-item">
                <div class="requisition-summary-label">
                    Transactions
                </div>

                <div class="requisition-summary-value">
                    <?php echo e($supplier->accountTransactions->count()); ?>

                </div>
            </div>

        </div>

    </div>


    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-list"></i>
                </span>

                <div>
                    <h5>
                        Account Transactions
                        <span class="requisition-count-badge">
                            <?php echo e($supplier->accountTransactions->count()); ?>

                        </span>
                    </h5>

                    <p>
                        Supplier account activity and balances.
                    </p>
                </div>

            </div>

        </div>


        <?php if($supplier->accountTransactions->count()): ?>

        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Reference</th>
                        <th>Description</th>
                        <th class="text-end">Debit</th>
                        <th class="text-end">Credit</th>
                        <th class="text-end">Balance</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $__currentLoopData = $supplier->accountTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <tr>

                        <td>
                            <?php echo e(optional($transaction->transaction_date)->format('d M Y')); ?>

                        </td>

                        <td>
                            <?php echo e($transaction->transaction_type ?: '—'); ?>

                        </td>

                        <td>
                            <?php echo e($transaction->reference_number ?: '—'); ?>

                        </td>

                        <td>
                            <?php echo e($transaction->description ?: '—'); ?>

                        </td>

                        <td class="text-end">

                            <?php if((float) $transaction->debit > 0): ?>
                            <?php echo e(number_format((float) $transaction->debit, 2)); ?>

                            <?php else: ?>
                            —
                            <?php endif; ?>

                        </td>

                        <td class="text-end">

                            <?php if((float) $transaction->credit > 0): ?>
                            <?php echo e(number_format((float) $transaction->credit, 2)); ?>

                            <?php else: ?>
                            —
                            <?php endif; ?>

                        </td>

                        <td class="text-end fw-semibold">
                            <?php echo e(number_format((float) $transaction->balance, 2)); ?>

                        </td>

                    </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>

            </table>

        </div>

        <?php else: ?>

        <div class="requisition-table-empty">

            <div class="requisition-empty-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <h5>
                No account transactions
            </h5>

            <p>
                No supplier account transactions have been recorded yet.
            </p>

        </div>

        <?php endif; ?>

    </div>


    
    <?php if($supplier->notes): ?>

    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">

                <span class="requisition-section-icon">
                    <i class="fas fa-sticky-note"></i>
                </span>

                <div>
                    <h5>Notes</h5>
                    <p>Additional information about this supplier.</p>
                </div>

            </div>

        </div>

        <div class="requisition-detail-value">
            <?php echo nl2br(e($supplier->notes)); ?>

        </div>

    </div>

    <?php endif; ?>


    
    <?php if($supplier->accountTransactions->count() === 0): ?>

    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading text-danger">

                <span class="requisition-section-icon">
                    <i class="fas fa-trash"></i>
                </span>

                <div>
                    <h5>Delete Supplier</h5>
                    <p>
                        Permanently remove this supplier record.
                    </p>
                </div>

            </div>

        </div>


        <div class="requisition-bottom-actions">

            <div class="requisition-bottom-actions-left">

                <span class="text-muted small">
                    Deletion will be blocked once this supplier is
                    used for an LPO or account transaction.
                </span>

            </div>

            <div class="requisition-bottom-actions-right">

                <form method="POST" action="<?php echo e(route('admin.suppliers.destroy', $supplier)); ?>"
                    onsubmit="return confirm('Are you sure you want to permanently delete this supplier?')">

                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>

                    <button type="submit" class="btn btn-outline-danger">

                        <i class="fas fa-trash"></i>
                        Delete Supplier

                    </button>

                </form>

            </div>

        </div>

    </div>

    <?php endif; ?>


</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/suppliers/show.blade.php ENDPATH**/ ?>