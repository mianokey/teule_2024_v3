{{-- DONOR RELATIONSHIP DASHBOARD --}}

<div class="requisition-section">

    <div class="requisition-section-header">
        <div class="requisition-section-heading">
            <div class="requisition-section-icon">
                <i class="fas fa-handshake"></i>
            </div>

            <div>
                <h5>Relationship Management</h5>
                <p>Engagement activities, team coordination and follow-ups</p>
            </div>
        </div>
    </div>

    <div class="requisition-details-body">

        {{-- RELATIONSHIP METRICS --}}
        <div class="row g-3">

            <div class="col-md-3 col-sm-6">
                <div class="requisition-section h-100">
                    <div class="requisition-details-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="requisition-section-icon">
                                <i class="fas fa-comments"></i>
                            </div>

                            <div>
                                <div class="requisition-field-label">
                                    Interactions
                                </div>

                                <div class="requisition-page-title">
                                    {{ $relationshipCommunicationCount }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-section h-100">
                    <div class="requisition-details-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="requisition-section-icon">
                                <i class="fas fa-tasks"></i>
                            </div>

                            <div>
                                <div class="requisition-field-label">
                                    Open Tasks
                                </div>

                                <div class="requisition-page-title">
                                    {{ $openTaskCount }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-section h-100">
                    <div class="requisition-details-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="requisition-section-icon">
                                <i class="fas fa-users"></i>
                            </div>

                            <div>
                                <div class="requisition-field-label">
                                    Assigned Staff
                                </div>

                                <div class="requisition-page-title">
                                    {{ $teamMemberCount }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="requisition-section h-100">
                    <div class="requisition-details-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="requisition-section-icon">
                                <i class="fas fa-folder-open"></i>
                            </div>

                            <div>
                                <div class="requisition-field-label">
                                    Opportunities
                                </div>

                                <div class="requisition-page-title">
                                    {{ $opportunityCount }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- FOLLOW-UP AND ENGAGEMENT SUMMARY --}}
        <div class="row g-3 mt-2">

            <div class="col-lg-6">

                <div class="requisition-section h-100">

                    <div class="requisition-section-header">
                        <div class="requisition-section-heading">
                            <div class="requisition-section-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>

                            <div>
                                <h5>Follow-up Overview</h5>
                                <p>Upcoming donor engagement</p>
                            </div>
                        </div>
                    </div>

                    <div class="requisition-details-body">

                        <div class="requisition-field-label">
                            Next Scheduled Follow-up
                        </div>

                        <div class="mb-3">
                            <strong>
                                {{ $donor->next_follow_up_at?->format('d M Y, H:i') ?? 'No follow-up scheduled' }}
                            </strong>
                        </div>

                        <div class="requisition-field-label">
                            Last Contacted
                        </div>

                        <div>
                            {{ $donor->last_contacted_at?->format('d M Y, H:i') ?? 'No interaction recorded' }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="requisition-section h-100">

                    <div class="requisition-section-header">
                        <div class="requisition-section-heading">
                            <div class="requisition-section-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>

                            <div>
                                <h5>Latest Engagement Assessment</h5>
                                <p>Donor engagement evaluation</p>
                            </div>
                        </div>
                    </div>

                    <div class="requisition-details-body">

                        @if($donor->latestEngagementAssessment)

                            <div class="d-flex align-items-center justify-content-between mb-2">

                                <div class="requisition-field-label">
                                    Assessment Score
                                </div>

                                <strong>
                                    {{ $donor->latestEngagementAssessment->total_score }}
                                </strong>

                            </div>

                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar"
                                     role="progressbar"
                                     style="width: {{ min(100, max(0, (int) $donor->latestEngagementAssessment->total_score)) }}%; background-color:#00096A;"
                                     aria-valuenow="{{ $donor->latestEngagementAssessment->total_score }}"
                                     aria-valuemin="0"
                                     aria-valuemax="100">
                                </div>
                            </div>

                            <div class="requisition-field-label">
                                Assessment Date
                            </div>

                            <div>
                                {{ $donor->latestEngagementAssessment->assessed_at?->format('d M Y') ?? '—' }}
                            </div>

                            @if($donor->latestEngagementAssessment->notes)
                                <div class="requisition-field-label mt-3">
                                    Assessment Notes
                                </div>

                                <div>
                                    {{ $donor->latestEngagementAssessment->notes }}
                                </div>
                            @endif

                        @else

                            <div class="text-muted">
                                No engagement assessment has been recorded yet.
                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

        {{-- RELATIONSHIP ACTIVITY PLACEHOLDER --}}
        <div class="requisition-section mt-3">

            <div class="requisition-section-header">
                <div class="requisition-section-heading">
                    <div class="requisition-section-icon">
                        <i class="fas fa-history"></i>
                    </div>

                    <div>
                        <h5>Relationship Activity</h5>
                        <p>Communication and engagement history</p>
                    </div>
                </div>
                <button type="button"
        class="requisition-add-button btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#recordCommunicationModal">

    <i class="fas fa-plus me-1"></i>
    Record Communication
</button>

            </div>

            <div class="requisition-details-body">

                @if($donor->relationshipCommunications->isNotEmpty())

                    <div class="requisition-list-table-wrapper">
                        <table class="requisition-list-table">

                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Channel</th>
                                    <th>Subject</th>
                                    <th>Outcome</th>
                                    <th>Recorded By</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($donor->relationshipCommunications->sortByDesc('communicated_at') as $interaction)

                                    <tr>
                                        <td>
                                            {{ $interaction->communicated_at?->format('d M Y H:i') ?? '—' }}
                                        </td>

                                        <td>
                                            {{ ucfirst(str_replace('_', ' ', $interaction->channel)) }}
                                        </td>

                                        <td>
                                            {{ $interaction->subject ?: '—' }}
                                        </td>

                                        <td>
                                            {{ $interaction->outcome ?: '—' }}
                                        </td>

                                        <td>
                                            {{ $interaction->recordedBy?->name ?? 'System' }}
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                @else

                    <div class="requisition-table-empty">
                        <div class="requisition-empty-icon">
                            <i class="fas fa-comments"></i>
                        </div>

                        <h5>No relationship interactions yet</h5>

                        <p>
                            Donor calls, meetings, emails and other engagement activities
                            will appear here.
                        </p>
                    </div>

                @endif

            </div>

        </div>

    </div>
</div>
