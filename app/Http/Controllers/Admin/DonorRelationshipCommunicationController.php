<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\DonorCommunication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DonorRelationshipCommunicationController extends Controller
{
    public function store(Request $request, Donor $donor)
    {
        $validated = $request->validate([
            'channel' => [
                'required',
                Rule::in([
                    'call',
                    'email',
                    'whatsapp',
                    'sms',
                    'meeting',
                    'other',
                ]),
            ],

            'direction' => [
                'required',
                Rule::in(['incoming', 'outgoing']),
            ],

            'subject' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'outcome' => ['nullable', 'string'],
            'commitments' => ['nullable', 'string'],
            'next_actions' => ['nullable', 'string'],

            'communicated_at' => ['required', 'date'],
            'next_communication_at' => [
                'nullable',
                'date',
                'after_or_equal:communicated_at',
            ],
        ]);

        $communication = $donor->relationshipCommunications()->create([
            ...$validated,
            'recorded_by' => Auth::id(),
        ]);

        $communication->load('recordedBy');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Communication recorded successfully.',
                'communication' => [
                    'id' => $communication->id,
                    'channel' => ucfirst($communication->channel),
                    'direction' => ucfirst($communication->direction),
                    'subject' => $communication->subject,
                    'content' => $communication->content,
                    'outcome' => $communication->outcome,
                    'communicated_at' => $communication->communicated_at
                        ->format('d M Y, h:i A'),
                    'recorded_by' => $communication->recordedBy?->name ?? 'Unknown',
                ],
            ]);
        }

        return back()->with('success', 'Communication recorded successfully.');
    }

public function index(Donor $donor)
{
    $communications = $donor->relationshipCommunications()
        ->with('recordedBy')
        ->latest('communicated_at')
        ->get();

    return view(
        'admin.donors.partials.communications.timeline',
        compact('donor', 'communications')
    );
}


}