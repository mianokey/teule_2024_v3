<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use App\Models\CostCentre;
use App\Models\FinancePeriod;
use App\Models\FundReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FundReceiptController extends Controller
{
    public function index(Request $request)
    {
        $query = FundReceipt::with([
            'period',
            'costCentre.department',
            'creator',
        ]);

        if ($request->filled('finance_period_id')) {
            $query->where(
                'finance_period_id',
                $request->finance_period_id
            );
        }

        if ($request->filled('cost_centre_id')) {
            $query->where(
                'cost_centre_id',
                $request->cost_centre_id
            );
        }

        if ($request->filled('from')) {
            $query->whereDate('received_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('received_date', '<=', $request->to);
        }

        $receipts = $query
            ->latest('received_date')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $totalReceived = (clone $query)->sum('amount');

        $periods = FinancePeriod::orderByDesc('starts_on')->get();

        $costCentres = CostCentre::with('department')
            ->orderBy('name')
            ->get();

        return view('admin.finance.fund-receipts.index', compact(
            'receipts',
            'periods',
            'costCentres',
            'totalReceived'
        ));
    }

    public function create()
    {
        $periods = FinancePeriod::whereNull('closed_at')
            ->orderByDesc('starts_on')
            ->get();

        $costCentres = CostCentre::with('department')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.finance.fund-receipts.create', compact(
            'periods',
            'costCentres'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'finance_period_id' => [
                'required',
                'exists:finance_periods,id',
            ],
            'cost_centre_id' => [
                'required',
                'exists:cost_centres,id',
            ],
            'amount' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999999.99',
            ],
            'received_date' => [
                'required',
                'date',
            ],
            'source' => [
                'nullable',
                'string',
                'max:255',
            ],
            'payment_reference' => [
                'nullable',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $period = FinancePeriod::findOrFail(
            $validated['finance_period_id']
        );

        if (
            $period->closed_at !== null ||
            strtolower((string) $period->status) === 'closed'
        ) {
            throw ValidationException::withMessages([
                'finance_period_id' =>
                    'You cannot record a receipt in a closed finance period.',
            ]);
        }

        $receivedDate = \Carbon\Carbon::parse(
            $validated['received_date']
        );

        if (
            $receivedDate->lt($period->starts_on) ||
            $receivedDate->gt($period->ends_on)
        ) {
            throw ValidationException::withMessages([
                'received_date' =>
                    'The receipt date must fall within the selected finance period.',
            ]);
        }

        $costCentre = CostCentre::findOrFail(
            $validated['cost_centre_id']
        );

        if (!$costCentre->is_active) {
            throw ValidationException::withMessages([
                'cost_centre_id' =>
                    'You cannot record funds against an inactive cost centre.',
            ]);
        }

        $receipt = DB::transaction(function () use ($validated) {
            $period = FinancePeriod::whereKey(
                $validated['finance_period_id']
            )->lockForUpdate()->firstOrFail();

            if (
                $period->closed_at !== null ||
                strtolower((string) $period->status) === 'closed'
            ) {
                throw ValidationException::withMessages([
                    'finance_period_id' =>
                        'This finance period has already been closed.',
                ]);
            }

            $reference = 'FR-' .
                $period->starts_on->format('Ym') . '-' .
                strtoupper(Str::random(8));

            return FundReceipt::create([
                'finance_period_id' => $validated['finance_period_id'],
                'cost_centre_id' => $validated['cost_centre_id'],
                'receipt_number' => $reference,
                'amount' => $validated['amount'],
                'received_date' => $validated['received_date'],
                'source' => $validated['source'] ?? null,
                'payment_reference' =>
                    $validated['payment_reference'] ?? null,
                'description' => $validated['description'] ?? null,
                'created_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('admin.finance.fund-receipts.index')
            ->with(
                'success',
                'Funds receipt ' . $receipt->receipt_number .
                ' recorded successfully.'
            );
    }

public function show(FundReceipt $fundReceipt)
{
    $fundReceipt->load([
        'period',
        'costCentre.department',
        'creator',
    ]);

    return view('admin.finance.fund-receipts.show', compact('fundReceipt'));
}

public function edit(FundReceipt $fundReceipt)
{
    $fundReceipt->load([
        'period',
        'costCentre.department',
    ]);

    $periods = FinancePeriod::where('status', 'open')
        ->orderByDesc('year')
        ->orderByDesc('month')
        ->get();

    $costCentres = CostCentre::where('is_active', true)
        ->with('department')
        ->orderBy('name')
        ->get();

    // Include the currently selected cost centre even if inactive
    if (
        $fundReceipt->cost_centre_id &&
        !$costCentres->contains('id', $fundReceipt->cost_centre_id)
    ) {
        $currentCostCentre = CostCentre::with('department')
            ->find($fundReceipt->cost_centre_id);

        if ($currentCostCentre) {
            $costCentres->push($currentCostCentre);
        }
    }

    return view('admin.finance.fund-receipts.edit', compact(
        'fundReceipt',
        'periods',
        'costCentres'
    ));
}
public function update(Request $request, FundReceipt $fundReceipt)
{
    $validated = $request->validate([
        'finance_period_id' => ['required', 'exists:finance_periods,id'],
        'cost_centre_id' => ['required', 'exists:cost_centres,id'],
        'amount' => ['required', 'numeric', 'min:0.01'],
        'received_date' => ['required', 'date'],
        'source' => ['nullable', 'string', 'max:255'],
        'payment_reference' => ['nullable', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
    ]);

    $period = FinancePeriod::findOrFail($validated['finance_period_id']);

    if ($period->status !== 'open') {
        return back()
            ->withInput()
            ->withErrors([
                'finance_period_id' => 'You can only allocate a receipt to an open finance period.',
            ]);
    }

    if (
        $validated['received_date'] < $period->starts_on ||
        $validated['received_date'] > $period->ends_on
    ) {
        return back()
            ->withInput()
            ->withErrors([
                'received_date' => 'The receipt date must fall within the selected finance period.',
            ]);
    }

    $fundReceipt->update($validated);

    return redirect()
        ->route('admin.finance.fund-receipts.show', $fundReceipt->id)
        ->with('success', 'Fund receipt updated successfully.');
}


}