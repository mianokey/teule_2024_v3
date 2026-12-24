<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Services\DonorStatementPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DonorController extends Controller
{
    /**
     * Display all donors.
     */
public function index(Request $request)
{
    $allowedMappingStatuses = [
        'prospect',
        'contacted',
        'qualified',
        'cultivation',
        'active',
        'inactive',
    ];

    $search = trim((string) $request->input('search', ''));

    $mappingStatus = $request->input('mapping_status');

    $query = Donor::query()
        ->withCount('donations');

    // Search donor records
    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('donor_number', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('organization', 'like', "%{$search}%");
        });
    }

    // Filter by donor mapping status
    if (in_array($mappingStatus, $allowedMappingStatuses, true)) {
        $query->where('mapping_status', $mappingStatus);
    }

    $donors = $query
        ->latest()
        ->paginate(20)
        ->withQueryString();

    return view('admin.donors.index', compact(
        'donors',
        'search',
        'mappingStatus'
    ));
}


    /**
     * Show donor creation form.
     */
    public function create()
    {
        return view('admin.donors.create');
    }

    /**
     * Store a new donor or prospect.
     */
public function store(Request $request)
{
    $validated = $this->validateDonor($request);

    $donor = DB::transaction(function () use ($validated) {

        $validated['donor_number'] = 'TMP-' . Str::uuid();

        $validated['mapping_status'] =
            $validated['mapping_status'] ?? 'prospect';

        $validated['mapping_priority'] =
            $validated['mapping_priority'] ?? 'medium';

        $donor = Donor::create($validated);

        $donor->update([
            'donor_number' => 'DON-' .
                str_pad($donor->id, 6, '0', STR_PAD_LEFT),
        ]);

        return $donor;
    });

    return redirect()
        ->route('admin.donors.show', $donor)
        ->with('success', 'Donor or prospect added successfully.');
}

public function update(Request $request, Donor $donor)
{
    $validated = $this->validateDonor($request);

    $donor->update($validated);

    return redirect()
        ->route('admin.donors.show', $donor)
        ->with('success', 'Donor information updated successfully.');
}

    /**
     * Display donor profile.
     */
    public function show(Donor $donor)
    {
        $donor->load([
            'donations' => function ($query) {
                $query->latest('donation_date');
            },

            // Existing transactional SMS/email communications.
            'communications' => function ($query) {
                $query->latest();
            },

            // // New relationship-management communication history.
            // 'relationshipCommunications' => function ($query) {
            //     $query->with('recordedBy')
            //         ->latest('communicated_at');
            // },

            'teamMembers',

            'tasks' => function ($query) {
                $query->with(['assignedTo', 'createdBy'])
                    ->latest();
            },

            'engagementAssessments' => function ($query) {
                $query->with('assessedBy')
                    ->latest('assessed_at');
            },

            'fundingOpportunities' => function ($query) {
                $query->with('documents')
                    ->latest();
            },

            'documents' => function ($query) {
                $query->latest();
            },

            'latestEngagementAssessment',
        ]);

        return view('admin.donors.show', compact('donor'));
    }

    /**
     * Show donor editing form.
     */
    public function edit(Donor $donor)
    {
        return view('admin.donors.edit', compact('donor'));
    }


    /**
     * Validate donor and mapping information.
     */
    private function validateDonor(Request $request): array
    {
        return $request->validate([

            // Basic information
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:5000'],

            // Donor classification
            'donor_type' => [
                'nullable',
                'in:individual,foundation,corporate,institutional,company,hotels,government,faith_based,local_organised_groups,other',
            ],

            'mapping_status' => [
                'required',
                'in:prospect,contacted,qualified,cultivation,active,inactive',
            ],

            'mapping_priority' => [
                'required',
                'in:low,medium,high,urgent',
            ],

            // Location and online presence
            'country' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],

            // Contact person
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_designation' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],

            // Funding profile
            'funding_interests' => ['nullable', 'string', 'max:5000'],
            'geographical_focus' => ['nullable', 'string', 'max:5000'],

            'funding_minimum' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'funding_maximum' => [
                'nullable',
                'numeric',
                'min:0',
                'gte:funding_minimum',
            ],

            'funding_currency' => [
                'required',
                'string',
                'size:3',
            ],

            'funding_cycle' => ['nullable', 'string', 'max:255'],
            'application_method' => ['nullable', 'string', 'max:2000'],
            'eligibility_requirements' => ['nullable', 'string', 'max:5000'],

            // Follow-up and mapping
            'next_follow_up_at' => ['nullable', 'date'],
            'mapping_notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    /**
     * Generate donor statement preview.
     */
    public function statementPreview(
        Request $request,
        Donor $donor,
        DonorStatementPdf $statementPdf
    ) {
        $filters = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'type' => ['nullable', 'in:all,cash,IN_KIND'],
            'show_in_kind_value' => ['nullable', 'boolean'],
            'include_in_kind_total' => ['nullable', 'boolean'],
        ]);

        $data = $statementPdf->buildData($donor, $filters);

        return view('admin.donors.partials.statement-preview', $data);
    }

    /**
     * Download donor statement.
     */
    public function statement(
        Request $request,
        Donor $donor,
        DonorStatementPdf $statementPdf
    ) {
        $filters = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'type' => ['nullable', 'in:all,cash,IN_KIND'],
            'show_in_kind_value' => ['nullable', 'boolean'],
            'include_in_kind_total' => ['nullable', 'boolean'],
        ]);

        $statement = $statementPdf->generate($donor, $filters);

        return response($statement['content'], 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' =>
                'attachment; filename="' . $statement['filename'] . '"',
        ]);
    }
}
