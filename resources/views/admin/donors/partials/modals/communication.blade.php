
{{-- DONOR COMMUNICATION MODAL --}}
<div class="modal fade" id="recordCommunicationModal" tabindex="-1"
    aria-labelledby="recordCommunicationModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <form id="donorCommunicationForm"
                action="{{ route('admin.donors.relationship-communications.store', $donor->id) }}"
                method="POST">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="recordCommunicationModalLabel">
                        <i class="fas fa-comments me-2"></i>
                        Record Donor Communication
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" id="donorCommunicationModalBody">

                    <div id="communicationFormErrors"
                        class="alert alert-danger d-none"></div>

                    <div class="mpesa-modal-content">

                        {{-- COMPACT DONOR SUMMARY --}}
                        <div class="mpesa-summary-strip">

                            <div class="mpesa-summary-item mpesa-summary-amount">
                                <span>Donor</span>
                                <strong>{{ $donor->full_name ?? $donor->name }}</strong>
                            </div>

                            <div class="mpesa-summary-item">
                                <span>Recorded by</span>
                                <strong>{{ auth()->user()->name }}</strong>
                            </div>

                        </div>

                        {{-- COMMUNICATION FORM --}}
                        <div class="mpesa-review-section">

                            <div class="mpesa-review-heading">
                                <div>
                                    <strong>
                                        <i class="fas fa-comments me-2"></i>
                                        Communication details
                                    </strong>
                                </div>
                            </div>

                            <div class="mpesa-review-form">

                                <div class="mpesa-form-grid">

                                    {{-- CHANNEL --}}
                                    <div class="form-group">
                                        <label>Communication channel *</label>

                                        <select name="channel" class="requisition-input" required>
                                            <option value="">Select channel</option>
                                            <option value="call">Phone Call</option>
                                            <option value="email">Email</option>
                                            <option value="whatsapp">WhatsApp</option>
                                            <option value="sms">SMS</option>
                                            <option value="meeting">Meeting</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>

                                    {{-- DIRECTION --}}
                                    <div class="form-group">
                                        <label>Direction *</label>

                                        <select name="direction" class="requisition-input" required>
                                            <option value="outgoing">Outgoing — Teule initiated</option>
                                            <option value="incoming">Incoming — Donor initiated</option>
                                        </select>
                                    </div>

                                    {{-- SUBJECT --}}
                                    <div class="form-group">
                                        <label>Subject / Purpose</label>

                                        <input type="text"
                                            name="subject"
                                            class="requisition-input"
                                            maxlength="255"
                                            placeholder="Communication subject">
                                    </div>

                                    {{-- COMMUNICATION DATE --}}
                                    <div class="form-group">
                                        <label>Date and time *</label>

                                        <input type="datetime-local"
                                            name="communicated_at"
                                            class="requisition-input"
                                            value="{{ now()->format('Y-m-d\TH:i') }}"
                                            required>
                                    </div>

                                    {{-- FOLLOW-UP DATE --}}
                                    <div class="form-group">
                                        <label>Next follow-up</label>

                                        <input type="datetime-local"
                                            name="next_communication_at"
                                            class="requisition-input">
                                    </div>

                                    {{-- COMMUNICATION NOTES --}}
                                    <div class="form-group mpesa-notes-field">
                                        <label>Communication notes *</label>

                                        <textarea name="content"
                                            class="requisition-input"
                                            rows="2"
                                            required
                                            placeholder="What was discussed?"></textarea>
                                    </div>

                                    {{-- OUTCOME --}}
                                    <div class="form-group mpesa-notes-field">
                                        <label>Outcome</label>

                                        <textarea name="outcome"
                                            class="requisition-input"
                                            rows="2"
                                            placeholder="What was the outcome?"></textarea>
                                    </div>

                                    {{-- COMMITMENTS --}}
                                    <div class="form-group">
                                        <label>Commitments</label>

                                        <textarea name="commitments"
                                            class="requisition-input"
                                            rows="2"
                                            placeholder="Agreements or commitments made..."></textarea>
                                    </div>

                                    {{-- NEXT ACTIONS --}}
                                    <div class="form-group">
                                        <label>Next actions</label>

                                        <textarea name="next_actions"
                                            class="requisition-input"
                                            rows="2"
                                            placeholder="Actions to be taken..."></textarea>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-light border"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                        class="requisition-add-button"
                        id="saveDonorCommunication">

                        <i class="fas fa-save me-1"></i>
                        Save Communication
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
