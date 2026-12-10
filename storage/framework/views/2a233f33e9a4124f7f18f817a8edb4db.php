<?php
    $isEditing = isset($supplier) && $supplier->exists;
?>

<div class="requisition-section">

    <div class="requisition-section-header">
        <div class="requisition-section-heading">
            <div class="requisition-section-icon">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <h5>Supplier Information</h5>
                <p>Enter the supplier's business and contact information.</p>
            </div>
        </div>
    </div>

    <div style="padding: 20px;">

        <div class="row g-3">

            
            <div class="col-md-6">
                <label class="requisition-detail-label">
                    Supplier Name <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control requisition-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    value="<?php echo e(old('name', $supplier->name ?? '')); ?>"
                    placeholder="Enter supplier or business name"
                    required>

                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="col-md-6">
                <label class="requisition-detail-label">
                    Supplier Category <span class="text-danger">*</span>
                </label>

                <select
                    name="category"
                    class="form-select requisition-input <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                    required>

                    <option value="">Select supplier category</option>

                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option
                            value="<?php echo e($value); ?>"
                            <?php echo e(old('category', $supplier->category ?? '') === $value ? 'selected' : ''); ?>>
                            <?php echo e($label); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </select>

                <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="col-md-6">
                <label class="requisition-detail-label">Contact Person</label>

                <input
                    type="text"
                    name="contact_person"
                    class="form-control requisition-input"
                    value="<?php echo e(old('contact_person', $supplier->contact_person ?? '')); ?>"
                    placeholder="Contact person's name">
            </div>

            
            <div class="col-md-6">
                <label class="requisition-detail-label">Phone Number</label>

                <input
                    type="text"
                    name="phone"
                    class="form-control requisition-input"
                    value="<?php echo e(old('phone', $supplier->phone ?? '')); ?>"
                    placeholder="Supplier phone number">
            </div>

            
            <div class="col-md-6">
                <label class="requisition-detail-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control requisition-input"
                    value="<?php echo e(old('email', $supplier->email ?? '')); ?>"
                    placeholder="Supplier email address">
            </div>

            
            <div class="col-md-6">
                <label class="requisition-detail-label">KRA PIN / Tax PIN</label>

                <input
                    type="text"
                    name="tax_pin"
                    class="form-control requisition-input"
                    value="<?php echo e(old('tax_pin', $supplier->tax_pin ?? '')); ?>"
                    placeholder="Supplier KRA PIN">
            </div>

            
            <div class="col-12">
                <label class="requisition-detail-label">Business Address</label>

                <textarea
                    name="address"
                    rows="3"
                    class="form-control requisition-input"
                    placeholder="Enter supplier's physical or postal address"><?php echo e(old('address', $supplier->address ?? '')); ?></textarea>
            </div>

        </div>

    </div>

</div>


<div class="requisition-section">

    <div class="requisition-section-header">
        <div class="requisition-section-heading">
            <div class="requisition-section-icon">
                <i class="fas fa-wallet"></i>
            </div>

            <div>
                <h5>Payment & Account Information</h5>
                <p>Set the supplier's payment terms and account limits.</p>
            </div>
        </div>
    </div>

    <div style="padding: 20px;">

        <div class="row g-3">

            
            <div class="col-md-4">
                <label class="requisition-detail-label">Payment Terms</label>

                <input
                    type="text"
                    name="payment_terms"
                    class="form-control requisition-input"
                    value="<?php echo e(old('payment_terms', $supplier->payment_terms ?? '')); ?>"
                    placeholder="e.g. Cash, 30 Days, 60 Days">
            </div>

            
            <div class="col-md-4">
                <label class="requisition-detail-label">Credit Limit (KES)</label>

                <input
                    type="number"
                    name="credit_limit"
                    min="0"
                    step="0.01"
                    class="form-control requisition-input"
                    value="<?php echo e(old('credit_limit', $supplier->credit_limit ?? '0.00')); ?>"
                    placeholder="0.00">
            </div>

            
            <div class="col-md-4">
                <label class="requisition-detail-label">Opening Balance (KES)</label>

                <input
                    type="number"
                    name="opening_balance"
                    min="0"
                    step="0.01"
                    class="form-control requisition-input"
                    value="<?php echo e(old('opening_balance', $supplier->opening_balance ?? '0.00')); ?>"
                    placeholder="0.00">
            </div>

        </div>

        <div class="mt-3">
            <label class="requisition-detail-label">Notes</label>

            <textarea
                name="notes"
                rows="4"
                class="form-control requisition-input"
                placeholder="Additional supplier information"><?php echo e(old('notes', $supplier->notes ?? '')); ?></textarea>
        </div>

    </div>

</div>


<div class="requisition-section">

    <div class="requisition-section-header">
        <div class="requisition-section-heading">
            <div class="requisition-section-icon">
                <i class="fas fa-toggle-on"></i>
            </div>

            <div>
                <h5>Supplier Status</h5>
                <p>Control whether this supplier is available for use.</p>
            </div>
        </div>
    </div>

    <div style="padding: 20px;">

        <input type="hidden" name="is_active" value="0">

        <label class="d-flex align-items-center gap-2">

            <input
                type="checkbox"
                name="is_active"
                value="1"
                <?php echo e((bool) old('is_active', $supplier->is_active ?? true) ? 'checked' : ''); ?>>

            <span>
                Active supplier
            </span>

        </label>

        <small class="text-muted">
            Inactive suppliers will not be available for normal purchasing workflows.
        </small>

    </div>

</div>


<div class="requisition-bottom-actions">

    <a href="<?php echo e($isEditing
        ? route('admin.suppliers.show', $supplier)
        : route('admin.suppliers.index')); ?>"
       class="requisition-cancel-button">

        <i class="fas fa-times"></i>
        Cancel

    </a>

    <button type="submit" class="requisition-save-button">

        <i class="fas fa-save"></i>

        <?php echo e($isEditing ? 'Update Supplier' : 'Save Supplier'); ?>


    </button>

</div><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/suppliers/_form.blade.php ENDPATH**/ ?>