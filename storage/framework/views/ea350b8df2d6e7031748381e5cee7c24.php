<div class="donor-statement-preview">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 style="color:#00096A; font-weight:700; margin-bottom:3px;">
                Statement Preview
            </h5>
            <small class="text-muted">
                <?php echo e($donor->organization ?: $donor->name); ?>

                | <?php echo e($rows->count()); ?> transaction(s)
            </small>
        </div>

        <span style="font-size:12px; color:#666;">
            <?php echo e($dateFrom ?: 'Beginning'); ?> – <?php echo e($dateTo ?: 'Present'); ?>

        </span>
    </div>

    <?php if($rows->isEmpty()): ?>
        <div class="alert alert-info">
            No donation transactions were found for the selected filters.
        </div>
    <?php else: ?>

        <div class="row mb-3">
            <?php $__currentLoopData = $currencyTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency => $totals): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-4 mb-2">
                    <div style="background:#f2f4fa; border-left:3px solid #00096A; padding:12px;">
                        <small class="text-muted">Cash Donations</small>
                        <h5 style="color:#00096A; margin:4px 0 0;">
                            <?php echo e($currency); ?> <?php echo e(number_format($totals['cash'], 2)); ?>

                        </h5>
                    </div>
                </div>

                <?php if($showInKindValue): ?>
                    <div class="col-md-4 mb-2">
                        <div style="background:#fff5ef; border-left:3px solid #EF4700; padding:12px;">
                            <small class="text-muted">In-Kind Valuation</small>
                            <h5 style="color:#EF4700; margin:4px 0 0;">
                                <?php echo e($currency); ?> <?php echo e(number_format($totals['in_kind'], 2)); ?>

                            </h5>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="col-md-4 mb-2">
                    <div style="background:#eef0f8; border-left:3px solid #00096A; padding:12px;">
                        <small class="text-muted">Grand Total</small>
                        <h5 style="color:#00096A; margin:4px 0 0;">
                            <?php echo e($currency); ?> <?php echo e(number_format($totals['grand_total'], 2)); ?>

                        </h5>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered table-hover">
                <thead style="background:#00096A; color:#fff;">
                    <tr>
                        <th>Date Sent</th>
                        <th>Date Recorded</th>
                        <th>Reference</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th class="text-right">Amount / Value</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <?php echo e($row['date_sent']
                                    ? \Carbon\Carbon::parse($row['date_sent'])->format('d M Y')
                                    : '—'); ?>

                            </td>

                            <td>
                                <?php echo e($row['date_recorded']
                                    ? \Carbon\Carbon::parse($row['date_recorded'])->format('d M Y')
                                    : '—'); ?>

                            </td>

                            <td><?php echo e($row['reference']); ?></td>

                            <td>
                                <?php if($row['is_in_kind']): ?>
                                    <span style="color:#EF4700; font-weight:600;">
                                        In-Kind
                                    </span>
                                <?php else: ?>
                                    <span style="color:#00096A; font-weight:600;">
                                        Cash
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td><?php echo e($row['description']); ?></td>

                            <td class="text-right">
                                <?php if(!$row['is_in_kind'] || $showInKindValue): ?>
                                    <?php echo e($row['currency']); ?>

                                    <?php echo e(number_format($row['amount'], 2)); ?>

                                <?php else: ?>
                                    <span class="text-muted">Not displayed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <?php if($showInKindValue && !$includeInKindTotal): ?>
            <small class="text-muted">
                In-kind valuation is displayed separately and excluded from the grand total.
            </small>
        <?php elseif($includeInKindTotal): ?>
            <small class="text-muted">
                Grand total includes both cash donations and in-kind valuation.
            </small>
        <?php else: ?>
            <small class="text-muted">
                Grand total includes cash donations only.
            </small>
        <?php endif; ?>

        <div class="text-right mt-3">
            <form
                method="GET"
                action="<?php echo e(route('admin.donors.statement', $donor)); ?>"
                target="_blank"
            >
                <input type="hidden" name="date_from" value="<?php echo e($dateFrom); ?>">
                <input type="hidden" name="date_to" value="<?php echo e($dateTo); ?>">
                <input type="hidden" name="type" value="<?php echo e($type); ?>">
                <input type="hidden" name="show_in_kind_value" value="<?php echo e($showInKindValue ? 1 : 0); ?>">
                <input type="hidden" name="include_in_kind_total" value="<?php echo e($includeInKindTotal ? 1 : 0); ?>">

                <button type="submit" class="requisition-add-button primary">
                    <i class="fa fa-file-pdf-o"></i>
                    Generate PDF Statement
                </button>
            </form>
        </div>
    <?php endif; ?>
</div><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/donors/partials/statement-preview.blade.php ENDPATH**/ ?>