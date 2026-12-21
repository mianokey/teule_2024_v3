<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\MpesaTransaction;
use App\Services\DonationThankYouService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class MpesaTransactionController extends Controller
{
    /**
     * Display M-Pesa transactions awaiting staff review.
     */


public function index(Request $request)
{
    $query = MpesaTransaction::with([
        'donor',
        'reviewedBy',
    ]);

    // General search
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('transaction_id', 'like', "%{$search}%")
                ->orWhere('bill_ref_number', 'like', "%{$search}%")
                ->orWhereHas('donor', function ($donorQuery) use ($search) {
                    $donorQuery->where('name', 'like', "%{$search}%");
                });
        });
    }

    // Date filters
    if ($request->filled('date_from')) {
        $query->whereDate('received_at', '>=', $request->date_from);
    }

    if ($request->filled('date_to')) {
        $query->whereDate('received_at', '<=', $request->date_to);
    }

    // Donor filter
    if ($request->filled('donor_id')) {
        $query->where('donor_id', $request->donor_id);
    }

    // Classification filter
    if ($request->filled('classification')) {
        $query->where('classification', $request->classification);
    }

    // Transaction status filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Amount filters
    if ($request->filled('amount_min')) {
        $query->where('amount', '>=', $request->amount_min);
    }

    if ($request->filled('amount_max')) {
        $query->where('amount', '<=', $request->amount_max);
    }

    // Donor assignment filter
    if ($request->donor_status === 'assigned') {
        $query->whereNotNull('donor_id');
    } elseif ($request->donor_status === 'unassigned') {
        $query->whereNull('donor_id');
    }

$transactions = $query
    ->orderByRaw("CASE WHEN status = 'pending_review' THEN 0 ELSE 1 END")
    ->orderByDesc('received_at')
    ->paginate(20)
    ->withQueryString();



    $donors = Donor::orderBy('name')->get();

    return view(
        'admin.mpesa_transactions.index',
        compact('transactions', 'donors')
    );
}



    /**
     * Display a single M-Pesa transaction.
     */
public function show(Request $request, MpesaTransaction $mpesaTransaction)
{
    $mpesaTransaction->load([
        'donor',
        'donation',
        'reviewedBy',
    ]);

    $donors = Donor::orderBy('name')->get();

    $matchedDonor = $this->findMatchedDonor(
        $mpesaTransaction,
        $donors
    );
    if ($request->ajax()) {
        return response()->view(
            'admin.mpesa_transactions.partials.modal-content',
            compact(
                'mpesaTransaction',
                'donors',
                'matchedDonor'
            )
        );
    }

    return view(
        'admin.mpesa_transactions.show',
        compact(
            'mpesaTransaction',
            'donors',
            'matchedDonor'
        )
    );
}


/**
 * Match a transaction's Safaricom phone hash against donor phone numbers.
 */
private function findMatchedDonor(
    MpesaTransaction $mpesaTransaction,
    $donors
): ?Donor {
    if ($mpesaTransaction->donor) {
        return $mpesaTransaction->donor;
    }

    if (!$mpesaTransaction->phone_number) {
        return null;
    }

    $safaricomHash = strtolower(trim($mpesaTransaction->phone_number));

    foreach ($donors as $donor) {
        if (!$donor->phone) {
            continue;
        }

        $normalizedPhone = preg_replace('/\D+/', '', $donor->phone);

        if (str_starts_with($normalizedPhone, '0')) {
            $normalizedPhone = '254' . substr($normalizedPhone, 1);
        }

        $donorHash = hash('sha256', $normalizedPhone);

        if (hash_equals($safaricomHash, $donorHash)) {
            return $donor;
        }
    }

    return null;
}

  
/**
 * Confirm and classify an M-Pesa transaction.
 */
public function confirm(
    Request $request,
    MpesaTransaction $mpesaTransaction,
    DonationThankYouService $thankYouService
) {
    // Prevent an already-reviewed transaction from being processed again.
    if ($mpesaTransaction->status !== 'pending_review') {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'This transaction has already been reviewed.',
            ], 422);
        }

        return redirect()
            ->route('admin.mpesa-transactions.show', $mpesaTransaction)
            ->with('error', 'This transaction has already been reviewed.');
    }

    $validated = $request->validate([
        'classification' => [
            'required',
            Rule::in([
                'donation',
                'payment',
                'refund',
                'other',
                'unclassified',
            ]),
        ],

        'donor_id' => [
            'nullable',
            'integer',
            'exists:donors,id',
        ],

        'notes' => [
            'nullable',
            'string',
        ],
    ]);

    try {
        DB::transaction(function () use (
            $mpesaTransaction,
            $validated,
            $thankYouService
        ) {
            $donation = null;

            /**
             * Only a transaction classified as a donation
             * becomes a Donation record.
             */
            if ($validated['classification'] === 'donation') {

                $donationDate = now();

                if ($mpesaTransaction->trans_time) {
                    try {
                        $donationDate = Carbon::createFromFormat(
                            'YmdHis',
                            $mpesaTransaction->trans_time
                        );
                    } catch (Throwable $e) {
                        // Keep current date if the transaction time cannot be parsed.
                    }
                }

                /**
                 * Generate the next donation number before creating
                 * the donation because donation_number is required.
                 */
                $nextDonationId = (Donation::max('id') ?? 0) + 1;

                $donationNumber = 'DON-' . str_pad(
                    $nextDonationId,
                    6,
                    '0',
                    STR_PAD_LEFT
                );

                $donation = Donation::create([
                    'donation_number' => $donationNumber,
                    'donor_id' => $validated['donor_id'] ?? null,
                    'type' => 'cash',
                    'source' => 'mpesa',
                    'classification' => 'donation',
                    'amount' => $mpesaTransaction->amount,
                    'currency' => 'KES',
                    'donation_date' => $donationDate,
                    'purpose' => $mpesaTransaction->bill_ref_number,
                    'reference' => $mpesaTransaction->transaction_id,
                    'payment_reference' => $mpesaTransaction->transaction_id,
                    'description' =>
                        'M-Pesa Paybill donation. Transaction ID: '
                        . $mpesaTransaction->transaction_id,
                    'notes' => $validated['notes'] ?? null,
                    'received_by' => auth()->id(),
                ]);

                /**
                 * Generate the normal Teule donation number
                 * using the newly-created donation ID.
                 */
                $donation->update([
                    'donation_number' => 'DON-' . str_pad(
                        $donation->id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    ),
                ]);

                // Link the M-Pesa transaction to the donation.
                $mpesaTransaction->donation_id = $donation->id;
            }

            /**
             * Update M-Pesa transaction review information.
             */
            $mpesaTransaction->update([
                'donor_id' => $validated['donor_id'] ?? null,
                'classification' => $validated['classification'],
                'status' => 'confirmed',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'notes' => $validated['notes'] ?? null,
                'donation_id' => $donation?->id,
            ]);

            /**
             * Schedule the existing thank-you workflow
             * only for actual donations.
             */
            if ($donation) {
                $thankYouService->createForDonation($donation);
            }
        });

        // Refresh the transaction and its related records.
        $mpesaTransaction->refresh()->load([
            'donor',
            'reviewedBy',
        ]);

        /**
         * AJAX requests must receive JSON, not a redirect.
         */
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'M-Pesa transaction confirmed successfully.',
                'id' => $mpesaTransaction->id,
                'status' => $mpesaTransaction->status,
                'classification' => $mpesaTransaction->classification,
                'donor_name' => $mpesaTransaction->donor?->name ?: 'Unassigned',
                'reviewed_by' => $mpesaTransaction->reviewedBy?->name ?: 'Not reviewed',
                'donation_id' => $mpesaTransaction->donation_id,
            ]);
        }

        // Normal browser form submission.
        return redirect()
            ->route(
                'admin.mpesa-transactions.show',
                $mpesaTransaction
            )
            ->with(
                'success',
                'M-Pesa transaction confirmed successfully.'
            );

    } catch (Throwable $e) {
        report($e);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'The M-Pesa transaction could not be confirmed. Please check the Laravel log.',
            ], 500);
        }

        return redirect()
            ->route('admin.mpesa-transactions.show', $mpesaTransaction)
            ->with(
                'error',
                'The M-Pesa transaction could not be confirmed. Please check the Laravel log.'
            );
    }
}

    /**
     * Reject an M-Pesa transaction.
     */

    public function reject(
    Request $request,
    MpesaTransaction $mpesaTransaction
) {
    if ($mpesaTransaction->status !== 'pending_review') {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'This transaction has already been reviewed.',
            ], 422);
        }

        return redirect()
            ->route('admin.mpesa-transactions.show', $mpesaTransaction)
            ->with('error', 'This transaction has already been reviewed.');
    }

    $mpesaTransaction->update([
        'status' => 'rejected',
        'reviewed_by' => auth()->id(),
        'reviewed_at' => now(),
    ]);

    $mpesaTransaction->load('reviewedBy');

    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'M-Pesa transaction rejected successfully.',
            'status' => $mpesaTransaction->status,
            'classification' => $mpesaTransaction->classification,
            'donor_name' => $mpesaTransaction->donor?->name ?: 'Unassigned',
            'reviewed_by' => $mpesaTransaction->reviewedBy?->name ?: 'Not reviewed',
        ]);
    }

    return redirect()
        ->route('admin.mpesa-transactions.show', $mpesaTransaction)
        ->with('success', 'M-Pesa transaction rejected successfully.');
}

}