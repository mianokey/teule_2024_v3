<?php

namespace App\Http\Controllers\Admin\Finance;

use App\Http\Controllers\Controller;
use App\Models\CostCentreBudget;
use App\Models\FinancePeriod;
use App\Models\OperationalAccount;
use App\Models\OperationalAccountTransaction;
use App\Models\PettyCashFundingRelease;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PettyCashFundingController extends Controller
{
    public function index(Request $request)
    {
        $query = PettyCashFundingRelease::with([
            'period',
            'account',
            'creator',
            'poster',
            'allocations.costCentre',
        ]);

        if ($request->filled('finance_period_id')) {
            $query->where('finance_period_id', $request->finance_period_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('operational_account_id')) {
            $query->where('operational_account_id', $request->operational_account_id);
        }

        $totalReleased = (clone $query)
            ->where('status', 'posted')
            ->sum('total_amount');

        $releases = $query->latest()
            ->paginate(20)
            ->withQueryString();

        $periods = FinancePeriod::orderByDesc('starts_on')->get();

        $accounts = OperationalAccount::where('is_active', true)
            ->orderBy('account_name')
            ->get();

        return view('admin.finance.petty-cash.funding.index', compact(
            'releases',
            'periods',
            'accounts',
            'totalReleased'
        ));
    }

    public function create()
    {
        $periods = FinancePeriod::where('status', 'open')
            ->whereNull('closed_at')
            ->orderByDesc('starts_on')
            ->get();

        $accounts = OperationalAccount::where('is_active', true)
            ->orderBy('account_name')
            ->get();

        $budgets = CostCentreBudget::with([
            'period',
            'costCentre.department',
        ])
            ->where('status', 'approved')
            ->whereHas('period', function ($query) {
                $query->where('status', 'open')
                    ->whereNull('closed_at');
            })
            ->orderByDesc('finance_period_id')
            ->get();

        $budgetBalances = $this->getBudgetBalances($budgets);

        return view('admin.finance.petty-cash.funding.create', compact(
            'periods',
            'accounts',
            'budgets',
            'budgetBalances'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'finance_period_id' => ['required', 'exists:finance_periods,id'],
            'operational_account_id' => [
                'required',
                'exists:operational_accounts,id',
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'allocations' => ['required', 'array', 'min:1'],
            'allocations.*.cost_centre_budget_id' => [
                'required',
                'distinct',
                'exists:cost_centre_budgets,id',
            ],
            'allocations.*.amount' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999999.99',
            ],
        ]);

        $release = DB::transaction(function () use ($validated) {
            $period = FinancePeriod::whereKey(
                $validated['finance_period_id']
            )->lockForUpdate()->firstOrFail();

            if ($period->status !== 'open' || $period->closed_at !== null) {
                throw ValidationException::withMessages([
                    'finance_period_id' => 'The selected finance period is closed.',
                ]);
            }

            $account = OperationalAccount::whereKey(
                $validated['operational_account_id']
            )->lockForUpdate()->firstOrFail();

            if (!$account->is_active) {
                throw ValidationException::withMessages([
                    'operational_account_id' => 'The selected account is inactive.',
                ]);
            }

            $total = 0;
            $allocationRows = [];

            foreach ($validated['allocations'] as $row) {
                $budget = CostCentreBudget::with('costCentre')
                    ->whereKey($row['cost_centre_budget_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    (int) $budget->finance_period_id !== (int) $period->id ||
                    $budget->status !== 'approved'
                ) {
                    throw ValidationException::withMessages([
                        'allocations' => 'Every allocation must belong to an approved budget in the selected finance period.',
                    ]);
                }

                $alreadyReleased = $this->allocatedAmount(
                    $budget->id,
                    $period->id
                );

                $amount = round((float) $row['amount'], 2);

                $budgetCeiling = round(
                    (float) $budget->approved_amount +
                    (float) $budget->carried_forward_amount,
                    2
                );

                if (round($alreadyReleased + $amount, 2) > $budgetCeiling) {
                    throw ValidationException::withMessages([
                        'allocations' => 'The release exceeds the remaining approved allocation for ' .
                            $budget->costCentre->name . '.',
                    ]);
                }

                $allocationRows[] = [
                    'cost_centre_budget_id' => $budget->id,
                    'cost_centre_id' => $budget->cost_centre_id,
                    'amount' => $amount,
                ];

                $total += $amount;
            }

            $release = PettyCashFundingRelease::create([
                'finance_period_id' => $period->id,
                'operational_account_id' => $account->id,
                'release_number' => 'PCR-' .
                    $period->starts_on->format('Ym') . '-' .
                    strtoupper(Str::random(8)),
                'total_amount' => round($total, 2),
                'status' => 'draft',
                'description' => $validated['description'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $release->allocations()->createMany($allocationRows);

            return $release;
        });

        return redirect()
            ->route('admin.finance.petty-cash.funding.show', $release)
            ->with('success', 'Funding release draft created successfully.');
    }

    public function show(PettyCashFundingRelease $release)
    {
        $release->load([
            'period',
            'account',
            'creator',
            'poster',
            'allocations.costCentre.department',
            'allocations.budget',
        ]);

        return view('admin.finance.petty-cash.funding.show', compact('release'));
    }

    public function post(Request $request, PettyCashFundingRelease $release)
    {
        $validated = $request->validate([
            'transfer_date' => ['required', 'date'],
            'payment_reference' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($release, $validated) {
            $release = PettyCashFundingRelease::whereKey($release->id)
                ->lockForUpdate()
                ->with('allocations')
                ->firstOrFail();

            if ($release->status !== 'draft') {
                throw ValidationException::withMessages([
                    'release' => 'Only draft funding releases can be posted.',
                ]);
            }

            $period = FinancePeriod::whereKey($release->finance_period_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($period->status !== 'open' || $period->closed_at !== null) {
                throw ValidationException::withMessages([
                    'release' => 'The finance period is closed.',
                ]);
            }

            $account = OperationalAccount::whereKey(
                $release->operational_account_id
            )->lockForUpdate()->firstOrFail();

            if (!$account->is_active) {
                throw ValidationException::withMessages([
                    'release' => 'The operational account is inactive.',
                ]);
            }

            if ($release->allocations->isEmpty()) {
                throw ValidationException::withMessages([
                    'release' => 'This release has no cost-centre allocations.',
                ]);
            }

            if (
                in_array(strtoupper($account->account_type), ['BANK', 'MPESA']) &&
                empty($validated['payment_reference'])
            ) {
                throw ValidationException::withMessages([
                    'payment_reference' => 'A bank or M-Pesa transfer reference is required.',
                ]);
            }

            foreach ($release->allocations as $allocation) {
                $budget = CostCentreBudget::with('costCentre')
                    ->whereKey($allocation->cost_centre_budget_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $budget->status !== 'approved' ||
                    (int) $budget->finance_period_id !== (int) $period->id
                ) {
                    throw ValidationException::withMessages([
                        'release' => 'An allocation no longer has a valid approved budget.',
                    ]);
                }

                $otherReleased = $this->allocatedAmount(
                    $budget->id,
                    $period->id,
                    $release->id
                );

                $budgetCeiling = round(
                    (float) $budget->approved_amount +
                    (float) $budget->carried_forward_amount,
                    2
                );

                if (
                    round(
                        $otherReleased + (float) $allocation->amount,
                        2
                    ) > $budgetCeiling
                ) {
                    throw ValidationException::withMessages([
                        'release' => 'Posting this release would exceed the approved allocation for ' .
                            $budget->costCentre->name . '.',
                    ]);
                }
            }

            $release->update([
                'status' => 'posted',
                'transfer_date' => $validated['transfer_date'],
                'payment_reference' => $validated['payment_reference'] ?? null,
                'posted_by' => auth()->id(),
                'posted_at' => now(),
            ]);

            OperationalAccountTransaction::create([
                'operational_account_id' => $release->operational_account_id,
                'cost_centre_id' => null,
                'transaction_date' => $validated['transfer_date'],
                'transaction_type' => 'FUNDING_IN',
                'direction' => 'IN',
                'amount' => $release->total_amount,
                'reference_number' => $validated['payment_reference']
                    ?: $release->release_number,
                'reference_type' => 'PETTY_CASH_FUNDING_RELEASE',
                'reference_id' => $release->id,
                'description' => 'Operational funding release ' .
                    $release->release_number,
                'created_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('admin.finance.petty-cash.funding.show', $release)
            ->with('success', 'Funding transfer confirmed and posted successfully.');
    }

    private function allocatedAmount(
        int $budgetId,
        int $periodId,
        ?int $excludeReleaseId = null
    ): float {
        $query = PettyCashFundingRelease::where(
            'finance_period_id',
            $periodId
        )
            ->whereIn('status', ['posted', 'draft'])
            ->whereHas('allocations', function ($query) use ($budgetId) {
                $query->where('cost_centre_budget_id', $budgetId);
            })
            ->with('allocations');

        if ($excludeReleaseId) {
            $query->where('id', '!=', $excludeReleaseId);
        }

        return (float) $query->get()
            ->flatMap(function ($release) use ($budgetId) {
                return $release->allocations->where(
                    'cost_centre_budget_id',
                    $budgetId
                );
            })
            ->sum('amount');
    }

    private function getBudgetBalances($budgets): array
    {
        $balances = [];

        foreach ($budgets as $budget) {
            $released = $this->allocatedAmount(
                $budget->id,
                $budget->finance_period_id
            );

            $ceiling = round(
                (float) $budget->approved_amount +
                (float) $budget->carried_forward_amount,
                2
            );

            $balances[$budget->id] = [
                'ceiling' => $ceiling,
                'released_and_reserved' => round($released, 2),
                'remaining' => max(0, round($ceiling - $released, 2)),
            ];
        }

        return $balances;
    }
}
