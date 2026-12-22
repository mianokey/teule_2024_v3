<div class="mpesa-modal-content">

    {{-- SUMMARY --}}
    <div class="mpesa-summary-strip">

        <div class="mpesa-summary-item mpesa-summary-amount">
            <span>Total tasks</span>
            <strong>{{ $tasks->count() }}</strong>
        </div>

        <div class="mpesa-summary-item">
            <span>Pending</span>
            <strong>{{ $tasks->where('status', 'pending')->count() }}</strong>
        </div>

        <div class="mpesa-summary-item">
            <span>In progress</span>
            <strong>{{ $tasks->where('status', 'in_progress')->count() }}</strong>
        </div>

        <div class="mpesa-summary-item">
            <span>Completed</span>
            <strong>{{ $tasks->where('status', 'completed')->count() }}</strong>
        </div>

    </div>

    @if($tasks->isNotEmpty())

        @php
            $accordionId = 'donorTaskAccordion' . $donor->id;
        @endphp

        <div class="mpesa-info-grid" id="{{ $accordionId }}">

            @foreach($tasks as $task)

                @php
                    $taskId = 'donorTask' . $task->id;

                    $isOverdue = $task->due_at
                        && $task->due_at->isPast()
                        && !in_array($task->status, ['completed', 'cancelled']);
                @endphp

                <div class="mpesa-info-card">

                    <button
                        type="button"
                        class="mpesa-info-toggle collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#{{ $taskId }}"
                        aria-expanded="false"
                        aria-controls="{{ $taskId }}">

                        <span class="mpesa-info-icon">
                            <i class="fas fa-tasks"></i>
                        </span>

                        <span class="mpesa-info-heading">
                            <strong>{{ $task->title }}</strong>

                            <small>
                                {{ ucfirst($task->priority) }}
                                &bull;
                                {{ ucwords(str_replace('_', ' ', $task->status)) }}
                                &bull;
                                Due: {{ $task->due_at?->format('d M Y') ?? 'Not scheduled' }}
                                @if($isOverdue)
                                    &bull; Overdue
                                @endif
                            </small>
                        </span>

                        <i class="fas fa-chevron-down mpesa-chevron"></i>

                    </button>

                    <div
                        class="collapse"
                        id="{{ $taskId }}"
                        data-bs-parent="#{{ $accordionId }}">

                        <div class="mpesa-info-body">

                            <div class="mpesa-detail-row">
                                <span>Assigned to</span>
                                <strong>{{ $task->assignedTo?->name ?? 'Unassigned' }}</strong>
                            </div>

                            <div class="mpesa-detail-row">
                                <span>Created by</span>
                                <strong>{{ $task->createdBy?->name ?? 'Unknown' }}</strong>
                            </div>

                            <div class="mpesa-detail-row">
                                <span>Priority</span>
                                <strong>{{ ucfirst($task->priority) }}</strong>
                            </div>

                            <div class="mpesa-detail-row">
                                <span>Due date</span>
                                <strong>{{ $task->due_at?->format('d M Y, H:i') ?? 'Not scheduled' }}</strong>
                            </div>

                            <div class="mpesa-detail-row">
                                <span>Reminder</span>
                                <strong>{{ $task->remind_at?->format('d M Y, H:i') ?? 'Not scheduled' }}</strong>
                            </div>

                            <div class="mpesa-review-notes">
                                <span>Description</span>
                                <p>{{ $task->description ?: 'No description provided.' }}</p>
                            </div>

                            @if($task->communication)
                                <div class="mpesa-review-notes">
                                    <span>Linked communication</span>
                                    <p>{{ $task->communication->subject ?: $task->communication->channel }}</p>
                                </div>
                            @endif

                            @if($task->completion_notes)
                                <div class="mpesa-review-notes">
                                    <span>Completion notes</span>
                                    <p>{{ $task->completion_notes }}</p>
                                </div>
                            @endif

                            <div class="mpesa-detail-row">
                                <span>Current status</span>
                                <strong>{{ ucwords(str_replace('_', ' ', $task->status)) }}</strong>
                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="mpesa-reviewed-message">
            <i class="fas fa-info-circle"></i>
            No tasks have been recorded for this donor.
        </div>

    @endif

</div>