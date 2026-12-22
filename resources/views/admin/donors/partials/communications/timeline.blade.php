<div class="mpesa-modal-content">

    {{-- SUMMARY --}}
    <div class="mpesa-summary-strip">

        <div class="mpesa-summary-item mpesa-summary-amount">
            <span>Total interactions</span>
            <strong>{{ $communications->count() }}</strong>
        </div>

        <div class="mpesa-summary-item">
            <span>Donor</span>
            <strong>{{ $donor->name }}</strong>
        </div>

        <div class="mpesa-summary-item">
            <span>Latest interaction</span>
            <strong>
                {{ $communications->first()?->communicated_at?->format('d M Y') ?? 'None recorded' }}
            </strong>
        </div>

    </div>

    @if($communications->isNotEmpty())

        @php
            $accordionId = 'donorCommunicationAccordion' . $donor->id;
        @endphp

        <div class="mpesa-info-grid" id="{{ $accordionId }}">

            @foreach($communications as $communication)

                @php
                    $communicationId = 'donorCommunication' . $communication->id;
                @endphp

                <div class="mpesa-info-card">

                    <button
                        type="button"
                        class="mpesa-info-toggle collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#{{ $communicationId }}"
                        aria-expanded="false"
                        aria-controls="{{ $communicationId }}">

                        <span class="mpesa-info-icon">
                            <i class="fas fa-comments"></i>
                        </span>

                        <span class="mpesa-info-heading">
                            <strong>
                                {{ $communication->subject ?: ucfirst($communication->channel) . ' interaction' }}
                            </strong>

                            <small>
                                {{ ucfirst($communication->channel) }}
                                &bull;
                                {{ ucfirst($communication->direction) }}
                                &bull;
                                {{ $communication->communicated_at?->format('d M Y, H:i') ?? 'Date unavailable' }}

                                 &bull;
                                Recorde by: {{ $communication->recordedBy?->name ?? 'Unknown' }}
                                &bull;
                                Next communication: {{ $communication->next_communication_at?->format('d M Y, H:i') ?? 'Not scheduled.' }} 
                         </small>
                        </span>

                        <i class="fas fa-chevron-down mpesa-chevron"></i>

                    </button>

                    <div
                        class="collapse"
                        id="{{ $communicationId }}"
                        data-bs-parent="#{{ $accordionId }}">


<div class="mpesa-info-body">

    {{-- Main communication --}}
    <div class="mpesa-review-notes">
        <span>Communication content</span>
        <p>{{ $communication->content ?: 'Not provided.' }}</p>
    </div>

    {{-- Outcome and commitments on the same row --}}
    <div class="mpesa-form-grid">

        <div class="mpesa-review-notes">
            <span>Outcome</span>
            <p>{{ $communication->outcome ?: 'Not recorded.' }}</p>
        </div>

        <div class="mpesa-review-notes">
            <span>Commitments</span>
            <p>{{ $communication->commitments ?: 'None recorded.' }}</p>
        </div>

    </div>

    {{-- Next actions and follow-up on the same row --}}
    <div class="mpesa-form-grid">

        <div class="mpesa-review-notes">
            <span>Next actions</span>
            <p>{{ $communication->next_actions ?: 'None recorded.' }}</p>
        </div>

       

    </div>

</div>


                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="mpesa-reviewed-message">
            <i class="fas fa-info-circle"></i>
            No communication history has been recorded for this donor.
        </div>

    @endif

</div>