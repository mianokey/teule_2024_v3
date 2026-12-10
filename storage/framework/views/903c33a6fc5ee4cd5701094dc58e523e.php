<!-- resources/views/custom_pagination.blade.php -->
<div class="pagination-area">
    <ul>
        <?php if($paginator->onFirstPage()): ?>
            <li><a href="#" disabled>Prev</a></li>
        <?php else: ?>
            <li><a href="<?php echo e($paginator->previousPageUrl()); ?>">Prev</a></li>
        <?php endif; ?>

        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(is_string($element)): ?>
                <li><a href="#" disabled><?php echo e($element); ?></a></li>
            <?php endif; ?>

            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($page == $paginator->currentPage()): ?>
                        <li><a class="active" href="#"><?php echo e($page); ?></a></li>
                    <?php else: ?>
                        <li><a href="<?php echo e($url); ?>"><?php echo e($page); ?></a></li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($paginator->hasMorePages()): ?>
            <li><a href="<?php echo e($paginator->nextPageUrl()); ?>">Next</a></li>
        <?php else: ?>
            <li><a href="#" disabled>Next</a></li>
        <?php endif; ?>
    </ul>
</div>
<?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/custom_pagination.blade.php ENDPATH**/ ?>