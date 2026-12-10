<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donor Statement - <?php echo e($donor->name); ?></title>

    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 11mm 8mm 11mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            color: #222222;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            line-height: 1.25;
        }

        .receipt {
            width: 100%;
            margin: 0 auto;
            position: relative;
        }

        /* SECURITY WATERMARK */

        .security-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.035;
            overflow: hidden;
        }

        .security-pattern span {
            position: absolute;
            font-size: 40px;
            font-weight: 700;
            color: #00096A;
            transform: rotate(-28deg);
            white-space: nowrap;
        }

        .security-pattern span:nth-child(1) {
            top: 12%;
            left: 5%;
        }

        .security-pattern span:nth-child(2) {
            top: 38%;
            left: 35%;
        }

        .security-pattern span:nth-child(3) {
            top: 65%;
            left: 5%;
        }

        .security-pattern span:nth-child(4) {
            top: 82%;
            left: 40%;
        }

        /* HEADER */

        .header {
            display: table;
            width: 100%;
            border-bottom: 2px solid #00096A;
            padding-bottom: 5px;
            margin-bottom: 6px;
        }

        .header-left,
        .header-right {
            display: table-cell;
            vertical-align: middle;
        }

        .header-left {
            width: 60%;
        }

        .header-right {
            width: 40%;
            text-align: right;
        }

        .logo {
            max-height: 48px;
            max-width: 155px;
        }

        .organisation-name {
            color: #00096A;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 1px;
        }

        .document-title {
            color: #00096A;
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .document-number {
            font-size: 9px;
            color: #555555;
            margin-top: 2px;
        }

        /* SUMMARY */

        .summary {
            display: table;
            width: 100%;
            margin-bottom: 6px;
            border: 1px solid #d8dce5;
            page-break-inside: avoid;
        }

        .summary-item {
            display: table-cell;
            width: 25%;
            padding: 5px 7px;
            border-right: 1px solid #d8dce5;
            vertical-align: top;
        }

        .summary-item:last-child {
            border-right: none;
        }

        .summary-label {
            font-size: 7px;
            text-transform: uppercase;
            color: #666666;
            margin-bottom: 2px;
        }

        .summary-value {
            font-size: 9px;
            font-weight: 700;
            color: #00096A;
        }

        /* SECTIONS */

        .section {
            margin-top: 6px;
        }

        .section-title {
            color: #00096A;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            border-bottom: 1px solid #d8dce5;
            padding-bottom: 3px;
            margin-top: 0;
            margin-bottom: 4px;
        }

        /* DONOR DETAILS */

        .details {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin: 4px 0 6px;
            border: 1px solid #00096A;
        }

        .details td {
            padding: 4px 5px;
            vertical-align: middle;
            border: 1px solid #dce1ee;
            line-height: 1.25;
            word-wrap: break-word;
        }

        .details .label {
            width: 18%;
            background-color: #e9ecf7;
            color: #00096A;
            font-weight: bold;
            font-size: 7.5px;
        }

        .details .value {
            width: 32%;
            background-color: #ffffff;
            color: #252a35;
            font-size: 8px;
        }

        /* TRANSACTIONS */

        .transactions {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-top: 3px;
        }

        .transactions thead {
            display: table-header-group;
        }

        .transactions th {
            background: #00096A;
            color: #ffffff;
            font-size: 7.5px;
            text-transform: uppercase;
            padding: 4px;
            border: 1px solid #00096A;
            text-align: left;
        }

        .transactions td {
            padding: 3px 4px;
            border: 1px solid #d8dce5;
            font-size: 7.5px;
            vertical-align: top;
            word-wrap: break-word;
        }

        .transactions tr {
            page-break-inside: avoid;
        }

        .transactions tbody tr:nth-child(even) {
            background: #fafbfc;
        }

        .right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .muted {
            color: #777777;
        }

        .type-cash {
            color: #00096A;
            font-weight: bold;
        }

        .type-kind {
            color: #EF4700;
            font-weight: bold;
        }

        /* TOTALS */

        .totals {
            width: 48%;
            margin-left: auto;
            margin-top: 7px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        .totals td {
            padding: 4px 6px;
            border: 1px solid #d8dce5;
            font-size: 8px;
        }

        .totals .total-label {
            color: #555555;
        }

        .totals .total-value {
            text-align: right;
            font-weight: bold;
        }

        .totals .grand-total td {
            background: #e9ecf7;
            color: #00096A;
            font-size: 9px;
            font-weight: bold;
            border-top: 2px solid #00096A;
        }

        .amount-note {
            color: #666666;
            font-size: 7px;
            margin-top: 3px;
        }

        /* ACKNOWLEDGEMENT */

        .acknowledgement {
            margin-top: 6px;
            padding: 5px 7px;
            border: 1px solid #d8dce5;
            font-size: 8px;
            color: #555555;
            line-height: 1.3;
            page-break-inside: avoid;
        }

        .acknowledgement strong {
            color: #00096A;
        }

        /* SIGNATURES */

        .signature-area {
            width: 100%;
            display: table;
            margin-top: 9px;
            page-break-inside: avoid;
        }

        .signature-column {
            display: table-cell;
            width: 50%;
            padding-right: 15px;
            vertical-align: bottom;
        }

        .signature-column:last-child {
            padding-right: 0;
            padding-left: 15px;
        }

        .signature-line {
            border-bottom: 1px solid #555555;
            height: 17px;
            margin-bottom: 3px;
        }

        .signature-label {
            font-size: 7px;
            color: #666666;
            text-transform: uppercase;
        }

        /* FOOTER - NORMAL DOCUMENT FLOW */

        .footer {
            margin-top: 7px;
            padding-top: 4px;
            border-top: 1px solid #d8dce5;
            display: table;
            width: 100%;
            font-size: 7px;
            color: #777777;
            page-break-inside: avoid;
        }

        .footer-left,
        .footer-right {
            display: table-cell;
            vertical-align: top;
            width: 50%;
        }

        .footer-right {
            text-align: right;
        }

        .navy {
            color: #00096A;
        }

        .orange {
            color: #EF4700;
        }
    </style>
</head>

<body>

<?php
    $donorName = $donor->organization
        ?: ($donor->name ?? 'Anonymous / Not Specified');

    $dateFromLabel = $dateFrom
        ? \Carbon\Carbon::parse($dateFrom)->format('d M Y')
        : 'Beginning';

    $dateToLabel = $dateTo
        ? \Carbon\Carbon::parse($dateTo)->format('d M Y')
        : 'Present';

    $logoPath = public_path('assets/img/teule-logo-receipt.jpg');

    $transactionCount = $rows->count();
?>

<div class="security-pattern">
    <span>TEULE KENYA</span>
    <span>TEULE KENYA</span>
    <span>TEULE KENYA</span>
    <span>TEULE KENYA</span>
</div>

<div class="receipt">

    <!-- HEADER -->

    <div class="header">
        <div class="header-left">
            <img src="<?php echo e($logoPath); ?>" class="logo" alt="Teule Kenya">

            <div class="organisation-name">
                TEULE KENYA
            </div>
        </div>

        <div class="header-right">
            <div class="document-title">
                Donor Statement
            </div>

            <div class="document-number">
                Statement No:
                <strong><?php echo e($statementNumber); ?></strong>
            </div>
        </div>
    </div>

    <!-- SUMMARY -->

    <div class="summary">
        <div class="summary-item">
            <div class="summary-label">Statement Period</div>
            <div class="summary-value">
                <?php echo e($dateFromLabel); ?> – <?php echo e($dateToLabel); ?>

            </div>
        </div>

        <div class="summary-item">
            <div class="summary-label">Transactions</div>
            <div class="summary-value">
                <?php echo e($transactionCount); ?>

            </div>
        </div>

        <div class="summary-item">
            <div class="summary-label">Donation Type</div>
            <div class="summary-value">
                <?php echo e($type === 'all' ? 'All Donations' : ($type === 'cash' ? 'Cash' : 'In-Kind')); ?>

            </div>
        </div>

        <div class="summary-item">
            <div class="summary-label">Generated On</div>
            <div class="summary-value">
                <?php echo e($generatedAt->format('d M Y')); ?>

            </div>
        </div>
    </div>

    <!-- DONOR DETAILS -->

    <div class="section">
        <div class="section-title">
            Donor Details
        </div>

        <table class="details">
            <tbody>
                <tr>
                    <td class="label">
                        <?php echo e($donor->organization ? 'Organisation' : 'Donor Name'); ?>

                    </td>

                    <td class="value">
                        <?php echo e($donorName); ?>

                    </td>

                    <td class="label">
                        Donor Number
                    </td>

                    <td class="value">
                        <?php echo e($donor->donor_number ?? '—'); ?>

                    </td>
                </tr>

                <tr>
                    <td class="label">Contact Person</td>

                    <td class="value">
                        <?php echo e($donor->name ?? '—'); ?>

                    </td>

                    <td class="label">Phone</td>

                    <td class="value">
                        <?php echo e($donor->phone ?? $donor->phone_number ?? '—'); ?>

                    </td>
                </tr>

                <tr>
                    <td class="label">Email</td>

                    <td class="value">
                        <?php echo e($donor->email ?? '—'); ?>

                    </td>

                    <td class="label">Address</td>

                    <td class="value">
                        <?php echo e($donor->address ?? $donor->postal_address ?? '—'); ?>

                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- TRANSACTIONS -->

    <div class="section">
        <div class="section-title">
            Donation Transactions
        </div>

        <table class="transactions">
            <colgroup>
                <col style="width: 8%;">
                <col style="width: 10%;">
                <col style="width: 15%;">
                <col style="width: 9%;">
                <col style="width: 38%;">
                <col style="width: 20%;">
            </colgroup>

            <thead>
                <tr>
                    <th>Date Sent</th>
                    <th>Date Recorded</th>
                    <th>Reference</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th class="right">
                        <?php echo e($showInKindValue ? 'Amount / Value' : 'Amount'); ?>

                    </th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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

                        <td>
                            <?php echo e($row['reference']); ?>

                        </td>

                        <td>
                            <span class="<?php echo e($row['is_in_kind'] ? 'type-kind' : 'type-cash'); ?>">
                                <?php echo e($row['type']); ?>

                            </span>
                        </td>

                        <td>
                            <?php echo e($row['description']); ?>

                        </td>

                        <td class="right">
                            <?php if(!$row['is_in_kind'] || $showInKindValue): ?>
                                <?php echo e($row['currency']); ?>

                                <?php echo e(number_format($row['amount'], 2)); ?>

                            <?php else: ?>
                                <span class="muted">Not displayed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="center muted">
                            No donation transactions were found for this statement period.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- TOTALS -->

    <?php if($rows->count()): ?>
        <?php $__currentLoopData = $currencyTotals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $currency => $totals): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <table class="totals">
                <tbody>
                    <tr>
                        <td class="total-label">
                            Cash Donations
                        </td>

                        <td class="total-value">
                            <?php echo e($currency); ?> <?php echo e(number_format($totals['cash'], 2)); ?>

                        </td>
                    </tr>

                    <?php if($showInKindValue): ?>
                        <tr>
                            <td class="total-label">
                                In-Kind Valuation
                            </td>

                            <td class="total-value">
                                <?php echo e($currency); ?> <?php echo e(number_format($totals['in_kind'], 2)); ?>

                            </td>
                        </tr>
                    <?php endif; ?>

                    <tr class="grand-total">
                        <td>Grand Total</td>

                        <td class="total-value">
                            <?php echo e($currency); ?> <?php echo e(number_format($totals['grand_total'], 2)); ?>

                        </td>
                    </tr>
                </tbody>
            </table>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php if($showInKindValue && !$includeInKindTotal): ?>
            <div class="amount-note">
                In-kind valuation is shown separately and is excluded from the grand total.
            </div>
        <?php elseif($includeInKindTotal): ?>
            <div class="amount-note">
                Grand total includes cash donations and in-kind valuation.
            </div>
        <?php else: ?>
            <div class="amount-note">
                Grand total includes cash donations only.
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- ACKNOWLEDGEMENT -->

    <div class="acknowledgement">
        <strong>Thank you for your generosity.</strong>

        Teule Kenya gratefully acknowledges the support reflected in this statement.
        Your generosity helps us restore hope and build futures for vulnerable children.
    </div>

    <!-- SIGNATURES -->

    <div class="signature-area">
        <div class="signature-column">
            <div class="signature-line"></div>
            <div class="signature-label">
                Prepared / Authorised By
            </div>
        </div>

        <div class="signature-column">
            <div class="signature-line"></div>
            <div class="signature-label">
                Teule Kenya
            </div>
        </div>
    </div>

    <!-- FOOTER -->

    <div class="footer">
        <div class="footer-left">
            <strong class="navy">TEULE KENYA</strong>
            <br>
            Chombo Cha Upendo — Vessel of Love
        </div>

        <div class="footer-right">
            Generated:
            <?php echo e($generatedAt->format('d M Y, H:i')); ?>

        </div>
    </div>

</div>

</body>
</html><?php /**PATH C:\laragon\www\teule_2024_v2-main\resources\views/admin/donors/statement-pdf.blade.php ENDPATH**/ ?>