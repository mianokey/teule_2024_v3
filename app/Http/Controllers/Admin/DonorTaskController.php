<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\DonorTask;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DonorTaskController extends Controller
{
    public function index(Donor $donor)
    {
        $tasks = $donor->tasks()
            ->with(['assignedTo', 'createdBy', 'communication'])
            ->latest()
            ->get();

        return view(
            'admin.donors.partials.tasks.timeline',
            compact('donor', 'tasks')
        );
    }

    public function store(Request $request, Donor $donor)
    {
        $validated = $request->validate([
            'communication_id' => [
                'nullable',
                Rule::exists('donor_communications', 'id')
                    ->where('donor_id', $donor->id),
            ],
            'assigned_to' => [
                'nullable',
                'exists:users,id',
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high', 'urgent']),
            ],
            'due_at' => ['nullable', 'date'],
            'remind_at' => ['nullable', 'date'],
        ]);

        $task = $donor->tasks()->create([
            ...$validated,
            'created_by' => Auth::id(),
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Donor task created successfully.',
            'task_id' => $task->id,
        ]);
    }

    public function updateStatus(Request $request, Donor $donor, DonorTask $task)
    {
        abort_unless($task->donor_id === $donor->id, 404);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'in_progress', 'completed', 'cancelled']),
            ],
            'completion_notes' => ['nullable', 'string'],
        ]);

        $task->update([
            'status' => $validated['status'],
            'completion_notes' => $validated['completion_notes'] ?? null,
            'completed_at' => $validated['status'] === 'completed'
                ? ($task->completed_at ?? now())
                : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task status updated successfully.',
        ]);
    }
}
