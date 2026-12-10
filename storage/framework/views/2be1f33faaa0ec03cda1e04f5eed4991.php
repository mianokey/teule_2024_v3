

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php
    $communicationsByDonation = $donor->communications
        ->groupBy('donation_id');

    $donationCount = $donor->donations->count();
    $communicationCountTotal = $donor->communications->count();
?>

<div class="store-requisition-page">

    
    <div class="requisition-page-header">

        <div class="requisition-header-content">
            <div class="requisition-header-icon">
                <i class="fas fa-user"></i>
            </div>

            <div>
                <div class="requisition-breadcrumb">
                    <span>Donations</span>
                    <span>/</span>
                    <span>Donors</span>
                    <span>/</span>
                    <span><?php echo e($donor->donor_number); ?></span>
                </div>

                <h1 class="requisition-page-title">
                    <?php echo e($donor->name); ?>

                </h1>

                <p class="requisition-page-subtitle">
                    Donor profile and donation communication history
                </p>
            </div>
        </div>

        <div class="requisition-header-right">

            
            <button type="button"
                    class="requisition-add-button primary"
                    data-bs-toggle="modal"
                    data-bs-target="#donorStatementModal">
                <i class="fas fa-file-pdf"></i>
                Donor Statement
            </button>

            <a href="<?php echo e(route('admin.donors.edit', $donor)); ?>"
               class="requisition-add-button primary">
                <i class="fas fa-edit"></i>
                Edit Donor
            </a>

            <a href="<?php echo e(route('admin.donors.index')); ?>"
               class="requisition-cancel-button">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>

        </div>

    </div>

    
    <div class="requisition-section">

        <div class="requisition-section-header">
            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fas fa-address-card"></i>
                </div>

                <div>
                    <h5>Donor Information</h5>
                    <p>Contact and profile details</p>
                </div>
            </div>

            <span class="requisition-count-badge">
                <?php echo e($donor->donor_number); ?>

            </span>
        </div>

        <div class="requisition-details-body">

            <div class="row g-3">

                <div class="col-md-4 col-sm-6">
                    <div class="requisition-field-label">Donor Number</div>
                    <div class="requisition-input">
                        <?php echo e($donor->donor_number ?: '—'); ?>

                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="requisition-field-label">Full Name</div>
                    <div class="requisition-input">
                        <?php echo e($donor->name ?: '—'); ?>

                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="requisition-field-label">Organization</div>
                    <div class="requisition-input">
                        <?php echo e($donor->organization ?: 'Not stated'); ?>

                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="requisition-field-label">Phone</div>
                    <div class="requisition-input">
                        <?php echo e($donor->phone ?: 'Not stated'); ?>

                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="requisition-field-label">Email</div>
                    <div class="requisition-input">
                        <?php echo e($donor->email ?: 'Not stated'); ?>

                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="requisition-field-label">Address</div>
                    <div class="requisition-input">
                        <?php echo e($donor->address ?: 'Not stated'); ?>

                    </div>
                </div>

                <?php if($donor->notes): ?>
                    <div class="col-12">
                        <div class="requisition-field-label">Notes</div>
                        <div class="requisition-input">
                            <?php echo e($donor->notes); ?>

                        </div>
                    </div>
                <?php endif; ?>

            </div>

            
            <div class="row g-3 mt-2">

                <div class="col-md-6">
                    <div class="requisition-section">
                        <div class="requisition-details-body">
                            <div class="d-flex align-items-center gap-3">
                                <div class="requisition-section-icon">
                                    <i class="fas fa-hand-holding-heart"></i>
                                </div>

                                <div>
                                    <div class="requisition-field-label">
                                        Total Donations
                                    </div>

                                    <div class="requisition-page-title">
                                        <?php echo e($donationCount); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="requisition-section">
                        <div class="requisition-details-body">
                            <div class="d-flex align-items-center gap-3">
                                <div class="requisition-section-icon">
                                    <i class="fas fa-comments"></i>
                                </div>

                                <div>
                                    <div class="requisition-field-label">
                                        Total Communications
                                    </div>

                                    <div class="requisition-page-title">
                                        <?php echo e($communicationCountTotal); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    
    <div class="requisition-section">

        <div class="requisition-section-header">

            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>

                <div>
                    <h5>Donation History</h5>
                    <p>Donations and related communications</p>
                </div>
            </div>

            <span class="requisition-count-badge">
                <?php echo e($donationCount); ?>

                <?php echo e($donationCount === 1 ? 'Donation' : 'Donations'); ?>

            </span>

        </div>

        <div class="requisition-details-body">

            <?php if($donor->donations->isNotEmpty()): ?>

                <div class="requisition-list-table-wrapper">
                    <table class="requisition-list-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Donation</th>
                                <th>Date</th>
                                <th>Source</th>
                                <th>Amount</th>
                                <th>Communications</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php $__currentLoopData = $donor->donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <?php
                                    $donationCommunications =
                                        $communicationsByDonation->get(
                                            $donation->id,
                                            collect()
                                        );

                                    $communicationCount =
                                        $donationCommunications->count();

                                    $sentCount = $donationCommunications
                                        ->where('status', 'sent')
                                        ->count();

                                    $pendingCount = $donationCommunications
                                        ->where('status', 'pending')
                                        ->count();

                                    $sendingCount = $donationCommunications
                                        ->where('status', 'sending')
                                        ->count();

                                    $failedCount = $donationCommunications
                                        ->where('status', 'failed')
                                        ->count();

                                    $cancelledCount = $donationCommunications
                                        ->where('status', 'cancelled')
                                        ->count();
                                ?>

                                <tr>

                                    <td>
                                        <span class="requisition-list-row-number">
                                            <?php echo e($loop->iteration); ?>

                                        </span>
                                    </td>

                                    <td>
                                        <div class="requisition-list-number">
                                            <a href="<?php echo e(route('admin.donations.show', $donation)); ?>">
                                                <?php echo e($donation->donation_number); ?>

                                            </a>
                                        </div>

                                        <div class="requisition-list-meta">
                                            <?php echo e(ucfirst(str_replace('_', ' ', $donation->type))); ?>

                                        </div>

                                        <?php if($donation->purpose): ?>
                                            <div class="requisition-list-purpose">
                                                <?php echo e($donation->purpose); ?>

                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="requisition-list-date">
                                            <?php echo e($donation->donation_date?->format('d M Y') ?? '—'); ?>

                                        </div>
                                    </td>

                                    <td>
                                        <?php echo e($donation->source
                                            ? ucfirst(str_replace('_', ' ', $donation->source))
                                            : '—'); ?>

                                    </td>

                                    <td>
                                        <?php if($donation->amount !== null): ?>
                                            <strong>
                                                <?php echo e($donation->currency ?: 'KES'); ?>

                                                <?php echo e(number_format((float) $donation->amount, 2)); ?>

                                            </strong>
                                        <?php else: ?>
                                            <span>—</span>
                                        <?php endif; ?>
                                    </td>

                                    
                                    <td>
                                        <?php if($communicationCount > 0): ?>

                                            <div class="d-flex flex-wrap gap-1">

                                                <?php if($sentCount > 0): ?>
                                                    <span class="requisition-list-status requisition-list-status-approved">
                                                        <i class="fas fa-check-circle"></i>
                                                        <?php echo e($sentCount); ?> sent
                                                    </span>
                                                <?php endif; ?>

                                                <?php if($pendingCount > 0): ?>
                                                    <span class="requisition-list-status requisition-list-status-pending">
                                                        <i class="fas fa-clock"></i>
                                                        <?php echo e($pendingCount); ?> pending
                                                    </span>
                                                <?php endif; ?>

                                                <?php if($sendingCount > 0): ?>
                                                    <span class="requisition-list-status requisition-list-status-pending">
                                                        <i class="fas fa-paper-plane"></i>
                                                        <?php echo e($sendingCount); ?> sending
                                                    </span>
                                                <?php endif; ?>

                                                <?php if($failedCount > 0): ?>
                                                    <span class="requisition-list-status requisition-list-status-rejected">
                                                        <i class="fas fa-exclamation-circle"></i>
                                                        <?php echo e($failedCount); ?> failed
                                                    </span>
                                                <?php endif; ?>

                                                <?php if($cancelledCount > 0): ?>
                                                    <span class="requisition-list-status">
                                                        <i class="fas fa-ban"></i>
                                                        <?php echo e($cancelledCount); ?> cancelled
                                                    </span>
                                                <?php endif; ?>

                                            </div>

                                        <?php else: ?>

                                            <span class="text-muted">
                                                No communications
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    
                                    <td>
                                        <div class="requisition-list-actions">

                                            <a href="<?php echo e(route('admin.donations.show', $donation)); ?>"
                                               class="requisition-list-action"
                                               title="View donation">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <?php if($communicationCount > 0): ?>
                                                <button type="button"
                                                        class="requisition-list-action"
                                                        title="View communication history"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#communicationModal<?php echo e($donation->id); ?>">
                                                    <i class="fas fa-comments"></i>
                                                </button>
                                            <?php endif; ?>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </tbody>
                    </table>
                </div>

                
                <?php $__currentLoopData = $donor->donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        $donationCommunications =
                            $communicationsByDonation->get(
                                $donation->id,
                                collect()
                            );

                        $communicationCount =
                            $donationCommunications->count();
                    ?>

                    <?php if($communicationCount > 0): ?>

                        <div class="modal fade"
                             id="communicationModal<?php echo e($donation->id); ?>"
                             tabindex="-1"
                             aria-labelledby="communicationModalLabel<?php echo e($donation->id); ?>"
                             aria-hidden="true">

                            <div class="modal-dialog modal-lg modal-dialog-scrollable">

                                <div class="modal-content">

                                    
                                    <div class="modal-header">

                                        <div>
                                            <h5 class="modal-title"
                                                id="communicationModalLabel<?php echo e($donation->id); ?>">
                                                <i class="fas fa-comments me-2"></i>
                                                Communication History
                                            </h5>

                                            <div class="text-muted small mt-1">
                                                <?php echo e($donation->donation_number); ?>


                                                <?php if($donation->amount !== null): ?>
                                                    <span class="mx-1">•</span>
                                                    <?php echo e($donation->currency ?: 'KES'); ?>

                                                    <?php echo e(number_format((float) $donation->amount, 2)); ?>

                                                <?php endif; ?>

                                                <?php if($donation->donation_date): ?>
                                                    <span class="mx-1">•</span>
                                                    <?php echo e($donation->donation_date->format('d M Y')); ?>

                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <button type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal"
                                                aria-label="Close"></button>

                                    </div>

                                    
                                    <div class="modal-body">

                                        <?php $__currentLoopData = $donationCommunications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $communication): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                            <?php
                                                $statusClasses = [
                                                    'pending' => 'requisition-list-status-pending',
                                                    'sending' => 'requisition-list-status-pending',
                                                    'sent' => 'requisition-list-status-approved',
                                                    'failed' => 'requisition-list-status-rejected',
                                                    'cancelled' => '',
                                                ];

                                                $statusClass =
                                                    $statusClasses[$communication->status]
                                                    ?? '';

                                                $channelIcon = match($communication->channel) {
                                                    'email' => 'fa-envelope',
                                                    'sms' => 'fa-sms',
                                                    default => 'fa-paper-plane',
                                                };
                                            ?>

                                            <div class="requisition-section mb-3">

                                                
                                                <div class="requisition-section-header">

                                                    <div class="requisition-section-heading">

                                                        <div class="requisition-section-icon">
                                                            <i class="fas <?php echo e($channelIcon); ?>"></i>
                                                        </div>

                                                        <div>
                                                            <h5>
                                                                <?php echo e(strtoupper($communication->channel)); ?>

                                                            </h5>

                                                            <p class="text-break">
                                                                <?php echo e($communication->recipient ?: 'Recipient not recorded'); ?>

                                                            </p>
                                                        </div>

                                                    </div>

                                                    <span class="requisition-list-status <?php echo e($statusClass); ?>">
                                                        <?php echo e(ucfirst($communication->status)); ?>

                                                    </span>

                                                </div>

                                                <div class="requisition-details-body">

                                                    
                                                    <div class="row g-3 mb-3">

                                                        <div class="col-md-4">
                                                            <div class="requisition-field-label">
                                                                Created
                                                            </div>

                                                            <div>
                                                                <?php echo e($communication->created_at?->format('d M Y H:i') ?? '—'); ?>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="requisition-field-label">
                                                                Scheduled
                                                            </div>

                                                            <div>
                                                                <?php echo e($communication->scheduled_at?->format('d M Y H:i') ?? '—'); ?>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="requisition-field-label">
                                                                Sent
                                                            </div>

                                                            <div>
                                                                <?php echo e($communication->sent_at?->format('d M Y H:i') ?? '—'); ?>

                                                            </div>
                                                        </div>

                                                    </div>

                                                    
                                                    <?php if($communication->type): ?>
                                                        <div class="mb-3">
                                                            <div class="requisition-field-label">
                                                                Communication Type
                                                            </div>

                                                            <div>
                                                                <?php echo e(ucfirst(str_replace('_', ' ', $communication->type))); ?>

                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    
                                                    <?php if($communication->subject): ?>
                                                        <div class="mb-3">
                                                            <div class="requisition-field-label">
                                                                Subject
                                                            </div>

                                                            <div>
                                                                <?php echo e($communication->subject); ?>

                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    
                                                    <div class="mb-3">
                                                        <div class="requisition-field-label">
                                                            Message
                                                        </div>

                                                        <div class="text-break">
                                                            <?php echo e($communication->message ?: 'No message recorded.'); ?>

                                                        </div>
                                                    </div>

                                                    
                                                    <?php if($communication->error_message): ?>
                                                        <div class="alert alert-danger mb-3">
                                                            <strong>
                                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                                Sending Error
                                                            </strong>

                                                            <div class="mt-1 text-break">
                                                                <?php echo e($communication->error_message); ?>

                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    
                                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-3">

                                                        <a href="<?php echo e(route('admin.donation-communications.show', $communication)); ?>"
                                                           class="requisition-add-button primary">
                                                            <i class="fas fa-eye"></i>
                                                            View Communication
                                                        </a>

                                                        <?php if(
                                                            in_array($communication->channel, ['sms', 'email'])
                                                            && in_array($communication->status, ['sent', 'failed', 'cancelled'])
                                                        ): ?>

                                                            <form method="POST"
                                                                  action="<?php echo e(route('admin.donations.resend-thank-you', $donation)); ?>"
                                                                  onsubmit="return confirm('Schedule a new thank-you <?php echo e($communication->channel); ?>?')">

                                                                <?php echo csrf_field(); ?>

                                                                <input type="hidden"
                                                                       name="channel"
                                                                       value="<?php echo e($communication->channel); ?>">

                                                                <button type="submit"
                                                                        class="requisition-add-button">
                                                                    <i class="fas fa-redo"></i>
                                                                    Resend
                                                                </button>

                                                            </form>

                                                        <?php endif; ?>

                                                    </div>

                                                </div>
                                            </div>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    </div>

                                    
                                    <div class="modal-footer">

                                        <span class="text-muted small me-auto">
                                            <?php echo e($communicationCount); ?>

                                            <?php echo e($communicationCount === 1 ? 'communication' : 'communications'); ?>

                                            recorded for this donation.
                                        </span>

                                        <button type="button"
                                                class="requisition-cancel-button"
                                                data-bs-dismiss="modal">
                                            Close
                                        </button>

                                    </div>

                                </div>
                            </div>
                        </div>

                    <?php endif; ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php else: ?>

                
                <div class="requisition-table-empty">

                    <div class="requisition-empty-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>

                    <h5>No donations yet</h5>

                    <p>
                        No donations have been recorded for this donor.
                    </p>

                </div>

            <?php endif; ?>

        </div>
    </div>


<div class="modal fade"
     id="donorStatementModal"
     tabindex="-1"
     aria-labelledby="donorStatementModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="donorStatementModalLabel">
                        <i class="fas fa-file-invoice me-2"></i>
                        Donor Statement
                    </h5>

                    <p class="text-muted small mb-0">
                        <?php echo e($donor->name); ?> |
                        <?php echo e($donor->donor_number); ?>

                    </p>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            
            <div class="modal-body">

                <form id="donorStatementFilterForm"
                      data-preview-url="<?php echo e(route('admin.donors.statement.preview', $donor)); ?>">

                    <div class="requisition-section mb-3">

                        <div class="requisition-section-header">
                            <div class="requisition-section-heading">
                                <div class="requisition-section-icon">
                                    <i class="fas fa-filter"></i>
                                </div>

                                <div>
                                    <h5>Statement Filters</h5>
                                    <p>Select the transactions to include</p>
                                </div>
                            </div>
                        </div>

                        <div class="requisition-details-body">

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="requisition-field-label">
                                        From Date
                                    </label>

                                    <input type="date"
                                           name="date_from"
                                           class="requisition-input">
                                </div>

                                <div class="col-md-6">
                                    <label class="requisition-field-label">
                                        To Date
                                    </label>

                                    <input type="date"
                                           name="date_to"
                                           class="requisition-input">
                                </div>

                                <div class="col-md-12">
                                    <label class="requisition-field-label">
                                        Donation Type
                                    </label>

                                    <select name="type"
                                            class="requisition-input">

                                        <option value="all">All Donations</option>
                                        <option value="cash">Cash Only</option>
                                        <option value="IN_KIND">In-Kind Only</option>

                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="requisition-field-label">
                                        Show In-Kind Valuation
                                    </label>

                                    <select name="show_in_kind_value"
                                            class="requisition-input">

                                        <option value="1" selected>Yes</option>
                                        <option value="0">No</option>

                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="requisition-field-label">
                                        Include In-Kind in Grand Total
                                    </label>

                                    <select name="include_in_kind_total"
                                            class="requisition-input">

                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>

                                    </select>
                                </div>

                            </div>

                            <div class="d-flex justify-content-end mt-3">

                                <button type="submit"
                                        id="previewStatementButton"
                                        class="requisition-add-button primary">

                                    <i class="fas fa-eye"></i>
                                    Preview Statement

                                </button>

                            </div>

                        </div>

                    </div>

                </form>

                
                <div id="statementPreviewLoading"
                     class="text-center py-5"
                     style="display:none;">

                    <div class="spinner-border"
                         style="color:#00096A;"
                         role="status"></div>

                    <p class="text-muted mt-2 mb-0">
                        Loading statement entries...
                    </p>

                </div>

                
                <div id="statementPreviewError"
                     class="alert alert-danger"
                     style="display:none;"></div>

                
                <div id="statementPreviewContainer"></div>

            </div>

        </div>

    </div>
</div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('donorStatementFilterForm');
    const previewContainer = document.getElementById('statementPreviewContainer');
    const loading = document.getElementById('statementPreviewLoading');
    const error = document.getElementById('statementPreviewError');
    const previewButton = document.getElementById('previewStatementButton');

    if (!form) return;

    form.addEventListener('submit', async function (e) {

        e.preventDefault();

        const previewUrl = form.dataset.previewUrl;
        const params = new URLSearchParams(new FormData(form));

        previewContainer.innerHTML = '';
        error.style.display = 'none';
        loading.style.display = 'block';

        previewButton.disabled = true;
        previewButton.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Loading...';

        try {

            const response = await fetch(
                previewUrl + '?' + params.toString(),
                {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load the statement preview.');
            }

            const html = await response.text();

            previewContainer.innerHTML = html;

        } catch (err) {

            error.textContent = err.message;
            error.style.display = 'block';

        } finally {

            loading.style.display = 'none';

            previewButton.disabled = false;
            previewButton.innerHTML =
                '<i class="fas fa-eye"></i> Preview Statement';

        }

    });

});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/donors/show.blade.php ENDPATH**/ ?>