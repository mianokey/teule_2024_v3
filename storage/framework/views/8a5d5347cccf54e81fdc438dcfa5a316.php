<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card my-5" id="birthday-card" style="width: auto;">
        <div class="card-header text-center">
            <h6 class="m-2">Join us in Celebrating the Birthdays of Our Precious Little Ones Today</h6>
        </div>
        <div style="width: auto;max-height:500px;overflow-x:auto;" class="card-body">
            <button id="close-animation" class="position-absolute top-0 end-0">&times;</button> <!-- Close icon inside card -->
            <div class="row justify-content-center" id="child-cards-container">
              
                <?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-4 mb-3 d-flex justify-content-center">
                        <div class="child-card text-center p-3 border rounded">
                            <img src="<?php echo e($child->img_url); ?>" alt="<?php echo e($child->name); ?>" class="img-fluid rounded-circle mb-2">
                            <h6><?php echo e($child->name); ?></h6>
                            <a href="<?php echo e(route('donate')); ?>" id="open-in-new-tab-link">
                            <button class="btn-sm donate-button" style="text-transform: uppercase;">Gift <?php echo e(explode(' ', $child->name)[0]); ?></button>
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <button id="dont-show-again" class="btn-sm" style="background:var(--main-color--green)"> 
            <div class="card-footer text-center">
                Don't show again today
            </div>
        </button>
    </div>
</div>

<canvas id="birthday" class="position-absolute top-0 start-0"></canvas>



<?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/birthday_animation.blade.php ENDPATH**/ ?>