

<?php $__env->startPush('styles'); ?>

<link rel="stylesheet" href="<?php echo e(asset('assets/css/stores.css')); ?>">

<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<div class="store-requisition-page">


    
    <div class="requisition-page-header">

        <div class="requisition-header-content">

            <div class="requisition-header-icon">
                <i class="fa fa-hand-holding-heart"></i>
            </div>

            <div>

                <div class="requisition-breadcrumb">
                    <span>Donations</span>
                    <span>/</span>
                    <span>Donation Records</span>
                </div>

                <h1 class="requisition-page-title">
                    All Donations
                </h1>

                <p class="requisition-page-subtitle">
                    View and manage recorded donations and their details.
                </p>

            </div>

        </div>


        <div class="requisition-header-right">

            <a href="<?php echo e(route('admin.donations.create')); ?>" class="requisition-add-button">
                <i class="fa fa-plus"></i>
                Record Donation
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
        <?php echo e(request()->hasAny(['search', 'date_from', 'date_to', 'donor_id', 'type', 'classification', 'source', 'amount_min', 'amount_max', 'currency', 'receiving_status']) ? 'open' : ''); ?>>

        <summary class="requisition-section-header donation-filters-summary">
            <div class="requisition-section-heading">
                <div class="requisition-section-icon">
                    <i class="fa fa-filter"></i>
                </div>

                <div>
                    <h5>Search & Filter Donations currently</h5>
                    <p>Click to expand or collapse the donation filters.</p>
                </div>
            </div>

            <i class="fa fa-chevron-down donation-filters-chevron"></i>
        </summary>

        <div class="requisition-details-body donation-filters-body">

           <div class="requisition-section">

 

    <div class="requisition-details-body">

        <form method="GET" action="<?php echo e(route('admin.donations.index')); ?>">

            
            <div class="row mb-3">
                <div class="col-md-2">
                    <label class="requisition-field-label">Search</label>
                    <input
                        type="text"
                        name="search"
                        value="<?php echo e(request('search')); ?>"
                        class="requisition-input"
                        placeholder="Donation number, donor, purpose, source, type..."
                    >
                </div>
                
                <div class="col-md-2">
                    <label class="requisition-field-label">Date From</label>
                    <input
                        type="date"
                        name="date_from"
                        value="<?php echo e(request('date_from')); ?>"
                        class="requisition-input"
                    >
                </div>

                <div class="col-md-2">
                    <label class="requisition-field-label">Date To</label>
                    <input
                        type="date"
                        name="date_to"
                        value="<?php echo e(request('date_to')); ?>"
                        class="requisition-input"
                    >
                </div>
                   <div class="col-md-2">
                    <label class="requisition-field-label">Donor</label>
                    <select name="donor_id" class="requisition-input">
                        <option value="">All Donors</option>

                        <?php $__currentLoopData = $donors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e($donor->id); ?>"
                                <?php if((string) request('donor_id') === (string) $donor->id): echo 'selected'; endif; ?>
                            >
                                <?php echo e($donor->name); ?>

                                <?php if($donor->donor_number): ?>
                                    (<?php echo e($donor->donor_number); ?>)
                                <?php endif; ?>
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="requisition-field-label">Donation Type</label>
                    <select name="type" class="requisition-input">
                        <option value="">All Types</option>
                        <option value="cash" <?php if(request('type') === 'cash'): echo 'selected'; endif; ?>>
                            Cash
                        </option>
                        <option value="IN_KIND" <?php if(request('type') === 'IN_KIND'): echo 'selected'; endif; ?>>
                            In-Kind
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="requisition-field-label">Classification</label>
                    <select name="classification" class="requisition-input">
                        <option value="">All Classifications</option>

                        <?php $__currentLoopData = [
                            'donation' => 'Donation',
                            'payment' => 'Payment',
                            'refund' => 'Refund',
                            'other' => 'Other',
                            'unclassified' => 'Unclassified',
                        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e($value); ?>"
                                <?php if(request('classification') === $value): echo 'selected'; endif; ?>
                            >
                                <?php echo e($label); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>


            </div>


            
            <div class="row mb-3">

                     <div class="col-md-2">
                    <label class="requisition-field-label">Source</label>
                    <select name="source" class="requisition-input">
                        <option value="">All Sources</option>

                        <?php $__currentLoopData = $sources; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $source): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e($source); ?>"
                                <?php if(request('source') === $source): echo 'selected'; endif; ?>
                            >
                                <?php echo e(ucfirst($source)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>




                <div class="col-md-2">
                    <label class="requisition-field-label">Minimum Amount</label>
                    <input
                        type="number"
                        name="amount_min"
                        min="0"
                        step="0.01"
                        value="<?php echo e(request('amount_min')); ?>"
                        class="requisition-input"
                        placeholder="0.00"
                    >
                </div>

                <div class="col-md-2">
                    <label class="requisition-field-label">Maximum Amount</label>
                    <input
                        type="number"
                        name="amount_max"
                        min="0"
                        step="0.01"
                        value="<?php echo e(request('amount_max')); ?>"
                        class="requisition-input"
                        placeholder="No limit"
                    >
                </div>

                <div class="col-md-2">
                    <label class="requisition-field-label">Currency</label>
                    <select name="currency" class="requisition-input">
                        <option value="">All Currencies</option>

                        <?php $__currentLoopData = $currencies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e($currency); ?>"
                                <?php if(request('currency') === $currency): echo 'selected'; endif; ?>
                            >
                                <?php echo e($currency); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="requisition-field-label">Store Receiving Status</label>
                    <select name="receiving_status" class="requisition-input">
                        <option value="">All Statuses</option>
                        <option value="received" <?php if(request('receiving_status') === 'received'): echo 'selected'; endif; ?>>
                            Received in Stores
                        </option>
                        <option value="draft" <?php if(request('receiving_status') === 'draft'): echo 'selected'; endif; ?>>
                            Receipt in Draft
                        </option>
                        <option value="not_received" <?php if(request('receiving_status') === 'not_received'): echo 'selected'; endif; ?>>
                            Not Received
                        </option>
                        <option value="not_applicable" <?php if(request('receiving_status') === 'not_applicable'): echo 'selected'; endif; ?>>
                            Not Applicable
                        </option>
                    </select>
                </div>

            </div>

            
            <div class="d-flex flex-wrap justify-content-end" style="gap: 10px;">

                <button type="submit" class="requisition-save-button">
                    <i class="fa fa-search"></i>
                    Apply Filters
                </button>
                  <a
                    href="<?php echo e(route('admin.donations.index')); ?>"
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
            <i class="fa fa-table"></i>
        </div>

        <div>
            <h5>Donation Records</h5>

            <p>
                <?php echo e(number_format($donations->total())); ?>

                <?php echo e($donations->total() === 1 ? 'record' : 'records'); ?>

                <span class="mx-1">·</span>
                Generated <?php echo e(now()->format('d M Y, H:i')); ?>

            </p>
        </div>
    </div>

    
    <div class="d-flex flex-wrap gap-2">

        <?php $__currentLoopData = [
            'pdf' => ['PDF', 'fa-file-pdf'],
            'xlsx' => ['Excel', 'fa-file-excel'],
            'csv' => ['CSV', 'fa-file-csv'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $format => $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <a
                href="<?php echo e(route('admin.donations.export', array_merge(
                    request()->except('page', 'format'),
                    ['format' => $format]
                ))); ?>"
                class="<?php echo e($format === 'xlsx'
                    ? 'requisition-save-button'
                    : 'requisition-cancel-button'); ?>"
                style="display:inline-flex;align-items:center;gap:7px;"
            >
                <i class="fa <?php echo e($details[1]); ?>"></i>
                Export <?php echo e($details[0]); ?>

            </a>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

</div>





        
        <div class="requisition-list-table-wrapper">

            <table class="requisition-list-table">

                <thead>

                    <tr>

                        <th style="min-width:140px;">
                            Donation
                        </th>

                        <th style="min-width:120px;">
                            Date
                        </th>

                        <th style="min-width:180px;">
                            Donor
                        </th>

                        <th style="min-width:100px;">
                            Type
                        </th>

                       

                        <th style="min-width:150px;">
                            Amount / Value
                        </th>

                        <th style="min-width:180px;">
                            Purpose
                        </th>

                        <th style="min-width:120px;">
                            Type
                        </th>

                        <th style="min-width:120px;">
                            Source
                        </th>

                        <th style="min-width:130px;">
                            Store receiving Status
                        </th>

                        <th style="width:110px;">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php $__empty_1 = true; $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <?php

                    $classificationClasses = [

                    'donation' =>
                    'badge-success',

                    'payment' =>
                    'badge-info',

                    'refund' =>
                    'badge-warning',

                    'other' =>
                    'badge-secondary',

                    'unclassified' =>
                    'badge-light',

                    ];

                    $classificationClass =
                    $classificationClasses[
                    $donation->classification
                    ] ?? 'badge-light';

                    ?>


                    <tr>


                        
                        <td>

                            <div class="requisition-list-number">

                                <a href="<?php echo e(route(
                                            'admin.donations.show',
                                            $donation
                                        )); ?>">
                                    <?php echo e($donation->donation_number); ?>

                                </a>

                            </div>

                        </td>



                        
                        <td>

                            <span class="requisition-list-date">

                                <?php echo e($donation->donation_date?->format('d M Y')); ?>


                            </span>

                        </td>



                        
                        <td>

                            <?php if($donation->donor): ?>

                            <div class="requisition-list-number">

                                <a href="<?php echo e(route(
                                                'admin.donors.show',
                                                $donation->donor
                                            )); ?>">
                                    <?php echo e($donation->donor->name); ?>

                                </a>

                            </div>

                            <div class="requisition-list-meta">

                                <?php echo e($donation->donor->donor_number); ?>


                            </div>

                            <?php else: ?>

                            <span class="requisition-list-department">
                                Anonymous
                            </span>

                            <?php endif; ?>

                        </td>



                        
                        <td>

                            <?php if($donation->type === 'cash'): ?>

                            <span class="requisition-list-status requisition-list-status-approved">

                                <span class="requisition-list-status-dot"></span>

                                Cash

                            </span>

                            <?php else: ?>

                            <span class="requisition-list-status requisition-list-status-pending">

                                <span class="requisition-list-status-dot"></span>

                                In-Kind

                            </span>

                            <?php endif; ?>

                        </td>



                        
                        <td>

                            <?php if($donation->amount !== null): ?>

                            <strong>

                                <?php echo e($donation->currency); ?>


                                <?php echo e(number_format(
                                $donation->amount,
                                2
                                )); ?>


                            </strong>

                            <?php else: ?>

                            <span class="requisition-list-meta">
                                —
                            </span>

                            <?php endif; ?>

                        </td>



                        
                        <td>

                            <span class="requisition-list-purpose">

                                <?php echo e($donation->purpose ?: '—'); ?>


                            </span>

                        </td>



                        
                        <td>

                            <?php if($donation->type === 'cash'): ?>

                            <span class="requisition-list-department">

                                <?php echo e(ucfirst(
                                $donation->source
                                )); ?>


                            </span>

                            <?php else: ?>

                            <span class="requisition-list-meta">
                                —
                            </span>

                            <?php endif; ?>

                        </td>



                        
                        <td>

                            <span class="requisition-list-status
                                    <?php if($donation->classification === 'donation'): ?>
                                        requisition-list-status-approved
                                    <?php elseif($donation->classification === 'payment'): ?>
                                        requisition-list-status-pending
                                    <?php elseif($donation->classification === 'refund'): ?>
                                        requisition-list-status-rejected
                                    <?php else: ?>
                                        requisition-list-status-draft
                                    <?php endif; ?>">

                                <span class="requisition-list-status-dot"></span>

                                <?php echo e(ucfirst(
                                $donation->classification
                                )); ?>


                            </span>

                        </td>


                        
                        <td>
                            <?php if(strtoupper($donation->type) !== 'IN_KIND'): ?>
                            <span class="requisition-list-meta">
                                Not applicable
                            </span>

                            <?php elseif(($donation->posted_store_receipts_count ?? 0) > 0): ?>
                            <span class="requisition-list-status requisition-list-status-approved">
                                <span class="requisition-list-status-dot"></span>
                                Received in stores
                            </span>

                            <?php elseif(($donation->draft_store_receipts_count ?? 0) > 0): ?>
                            <span class="requisition-list-status requisition-list-status-pending">
                                <span class="requisition-list-status-dot"></span>
                                Receipt in Draft
                            </span>

                            <?php else: ?>
                            <span class="requisition-list-status requisition-list-status-draft">
                                <span class="requisition-list-status-dot"></span>
                                Not Received
                            </span>
                            <?php endif; ?>
                        </td>



                        
                        <td>

                            <div class="requisition-list-actions">


                                
                                <a href="<?php echo e(route(
                                            'admin.donations.show',
                                            $donation
                                        )); ?>" class="requisition-list-action primary" title="View donation">
                                    <i class="fa fa-eye"></i>
                                </a>


                                
                                <a href="<?php echo e(route(
                                            'admin.donations.edit',
                                            $donation
                                        )); ?>" class="requisition-list-action" title="Edit donation">
                                    <i class="fa fa-pen"></i>
                                </a>

                            </div>

                        </td>

                    </tr>


                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <tr>

                        <td colspan="9">

                            <div class="requisition-table-empty">

                                <div class="requisition-empty-icon">
                                    <i class="fa fa-hand-holding-heart"></i>
                                </div>


                                <?php if(request('search')): ?>

                                <h5>
                                    No donations found
                                </h5>

                                <p>
                                    No donation records match
                                    "<?php echo e(request('search')); ?>".
                                </p>

                                <a href="<?php echo e(route('admin.donations.index')); ?>" class="requisition-add-button">
                                    <i class="fa fa-times"></i>
                                    Clear Search
                                </a>

                                <?php else: ?>

                                <h5>
                                    No donations found
                                </h5>

                                <p>
                                    There are currently no donation records.
                                </p>

                                <a href="<?php echo e(route('admin.donations.create')); ?>" class="requisition-add-button">
                                    <i class="fa fa-plus"></i>
                                    Record Donation
                                </a>

                                <?php endif; ?>

                            </div>

                        </td>

                    </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>



        
        <?php if($donations->count() > 8): ?>

        <div class="requisition-scroll-hint">

            <i class="fa fa-arrows-alt-v"></i>

            Scroll to view more donations

        </div>

        <?php endif; ?>


<?php if($donations->total() > 0): ?>

    <div class="stores-pagination-section">

        <div class="stores-pagination-info">

            <div class="stores-pagination-info-icon">
                <i class="fa fa-layer-group"></i>
            </div>

            <div class="stores-pagination-info-text">

                <span class="stores-pagination-info-label">
                    Showing donations
                </span>

                <strong>
                    <?php echo e($donations->firstItem() ?? 0); ?>

                    –
                    <?php echo e($donations->lastItem() ?? 0); ?>

                </strong>

                <span class="stores-pagination-info-total">
                    of <?php echo e(number_format($donations->total())); ?> total
                </span>

            </div>

        </div>

        <?php if($donations->hasPages()): ?>

            <div class="stores-pagination-controls">
                <?php echo e($donations->onEachSide(2)->withQueryString()->links('pagination::bootstrap-5')); ?>

            </div>

        <?php endif; ?>

    </div>

<?php endif; ?>


    </div>


</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/donations/index.blade.php ENDPATH**/ ?>