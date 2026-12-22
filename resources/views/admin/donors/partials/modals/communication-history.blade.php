{{-- DONOR COMMUNICATION HISTORY MODAL --}}
<div class="modal fade" id="communicationHistoryModal" tabindex="-1"
    aria-labelledby="communicationHistoryModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="communicationHistoryModalLabel">
                    <i class="fas fa-history me-2"></i>
                    Donor Communication History
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body" id="communicationHistoryModalBody">

                <div class="mpesa-info-body text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p class="mt-3 mb-0">Loading communication history...</p>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light border"
                    data-bs-dismiss="modal">
                    Close
                </button>

                <button type="button" class="requisition-add-button"
                    data-bs-toggle="modal"
                    data-bs-target="#recordCommunicationModal"
                    data-bs-dismiss="modal">

                    <i class="fas fa-plus me-1"></i>
                    Record Communication
                </button>
            </div>

        </div>
    </div>
</div>
