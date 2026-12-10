<?php

namespace App\Services;

use App\Models\Donor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class DonorStatementPdf
{
    /**
     * Prepare donor statement transactions and totals.
     */
    public function buildData(Donor $donor, array $filters = []): array
    {
        $type = $filters['type'] ?? 'all';

        $query = $donor->donations()
            ->with('items')
            ->orderBy('donation_date')
            ->orderBy('id');

        if (!empty($filters['date_from'])) {
            $query->whereDate('donation_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('donation_date', '<=', $filters['date_to']);
        }

        if ($type === 'cash') {
            $query->whereRaw('LOWER(type) = ?', ['cash']);
        } elseif (in_array(strtolower($type), ['in_kind', 'in-kind'], true)) {
            $query->whereRaw(
                "REPLACE(REPLACE(LOWER(type), '-', '_'), ' ', '_') = ?",
                ['in_kind']
            );
        }

        $donations = $query->get();

        $rows = $donations->map(function ($donation) {

            $normalizedType = strtolower(
                str_replace(['-', ' '], '_', $donation->type ?? '')
            );

            $isInKind = $normalizedType === 'in_kind';

            $items = $donation->items ?? collect();

            $inKindValue = 0;

            // Calculate in-kind valuation.
            if ($isInKind) {
                foreach ($items as $item) {
                    $inKindValue += (float) (
                        $item->estimated_value
                        ?? $item->unit_value
                        ?? 0
                    );
                }

                if ($inKindValue <= 0) {
                    $inKindValue = (float) ($donation->estimated_value ?? 0);
                }
            }

            // Calculate total donated item quantity.
            $itemsCount = 0;

            if ($isInKind) {
                $itemsCount = $items->sum(function ($item) {
                    return (float) ($item->quantity ?? 1);
                });
            }

            // Prepare description.
            $description = $donation->purpose
                ?? $donation->description
                ?? 'General Support';

            if ($isInKind) {
                $formattedCount = rtrim(
                    rtrim(number_format($itemsCount, 2), '0'),
                    '.'
                );

                $description = $formattedCount . ' items';
            } elseif (!empty($donation->description) && !empty($donation->purpose)) {
                $description .= ' — ' . $donation->description;
            }

            return [
                'donation' => $donation,
                'type' => $isInKind ? 'In-Kind' : 'Cash',
                'is_in_kind' => $isInKind,

                'items_count' => $itemsCount,

                'amount' => $isInKind
                    ? $inKindValue
                    : (float) ($donation->amount ?? 0),

                'currency' => $donation->currency ?: 'KES',

                'date_sent' => $donation->donation_date,
                'date_recorded' => $donation->created_at,

                'reference' => $donation->reference
                    ?? $donation->donation_number
                    ?? ('DON-' . $donation->id),

                'description' => $description,
            ];
        });

        $showInKindValue = (bool) ($filters['show_in_kind_value'] ?? true);

        $includeInKindTotal = $showInKindValue
            && (bool) ($filters['include_in_kind_total'] ?? false);

        $currencyTotals = [];

        foreach ($rows as $row) {
            $currency = $row['currency'];

            if (!isset($currencyTotals[$currency])) {
                $currencyTotals[$currency] = [
                    'cash' => 0,
                    'in_kind' => 0,
                    'grand_total' => 0,
                ];
            }

            if ($row['is_in_kind']) {
                $currencyTotals[$currency]['in_kind'] += $row['amount'];
            } else {
                $currencyTotals[$currency]['cash'] += $row['amount'];
            }
        }

        foreach ($currencyTotals as &$totals) {
            $totals['grand_total'] = $totals['cash'];

            if ($includeInKindTotal) {
                $totals['grand_total'] += $totals['in_kind'];
            }
        }

        unset($totals);

        return [
            'donor' => $donor,
            'rows' => $rows,
            'currencyTotals' => $currencyTotals,
            'showInKindValue' => $showInKindValue,
            'includeInKindTotal' => $includeInKindTotal,
            'dateFrom' => $filters['date_from'] ?? null,
            'dateTo' => $filters['date_to'] ?? null,
            'type' => $type,
            'generatedAt' => now(),
            'statementNumber' => 'DS-' . $donor->id . '-' . now()->format('YmdHis'),
        ];
    }

    /**
     * Generate the donor statement PDF.
     *
     * @return array{content: string, filename: string}
     */
    public function generate(Donor $donor, array $filters = []): array
    {
        $data = $this->buildData($donor, $filters);

        $pdf = Pdf::loadView(
            'admin.donors.statement-pdf',
            $data
        );

        $pdf->setPaper('A4', 'portrait');

        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false,
            'defaultFont' => 'DejaVu Sans',
            'chroot' => public_path(),
        ]);

        $donorIdentifier = $donor->donor_number
            ?? ('DONOR-' . $donor->id);

        $safeIdentifier = Str::slug($donorIdentifier);

        return [
            'content' => $pdf->output(),
            'filename' => 'Donor-Statement-'
                . $safeIdentifier
                . '-'
                . now()->format('Ymd_His')
                . '.pdf',
        ];
    }
}