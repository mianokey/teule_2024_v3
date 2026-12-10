    <?php if($errors->any()): ?>
        <div class="requisition-state-panel requisition-notice-danger mb-3">
            <div class="requisition-state-main">
                <div class="requisition-state-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>

                <div class="requisition-state-text">
                    <strong>Please correct the following errors:</strong>

                    <ul class="mb-0 mt-2">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/components/message.blade.php ENDPATH**/ ?>