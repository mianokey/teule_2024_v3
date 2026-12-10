<div class="donor-statement-preview">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 style="color:#00096A; font-weight:700; margin-bottom:3px;">
                Statement Preview
            </h5>
            <small class="text-muted">
                {{ $donor->organization ?: $donor->name }}
                | {{ $rows->count() }} transaction(s)
            </small>
        </div>

        <span style="font-size:12px; color:#666;">
            {{ $dateFrom ?: 'Beginning' }} – {{ $dateTo ?: 'Present' }}
        </span>
    </div>

    @if($rows->isEmpty())
        <div class="alert alert-info">
            No donation transactions were found for the selected filters.
        </div>
    @else

        <div class="row mb-3">
            @foreach($currencyTotals as $currency => $totals)
                <div class="col-md-4 mb-2">
                    <div style="background:#f2f4fa; border-left:3px solid #00096A; padding:12px;">
                        <small class="text-muted">Cash Donations</small>
                        <h5 style="color:#00096A; margin:4px 0 0;">
                            {{ $currency }} {{ number_format($totals['cash'], 2) }}
                        </h5>
                    </div>
                </div>

                @if($showInKindValue)
                    <div class="col-md-4 mb-2">
                        <div style="background:#fff5ef; border-left:3px solid #EF4700; padding:12px;">
                            <small class="text-muted">In-Kind Valuation</small>
                            <h5 style="color:#EF4700; margin:4px 0 0;">
                                {{ $currency }} {{ number_format($totals['in_kind'], 2) }}
                            </h5>
                        </div>
                    </div>
                @endif

                <div class="col-md-4 mb-2">
                    <div style="background:#eef0f8; border-left:3px solid #00096A; padding:12px;">
                        <small class="text-muted">Grand Total</small>
                        <h5 style="color:#00096A; margin:4px 0 0;">
                            {{ $currency }} {{ number_format($totals['grand_total'], 2) }}
                        </h5>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered table-hover">
                <thead style="background:#00096A; color:#fff;">
                    <tr>
                        <th>Date Sent</th>
                        <th>Date Recorded</th>
                        <th>Reference</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th class="text-right">Amount / Value</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td>
                                {{ $row['date_sent']
                                    ? \Carbon\Carbon::parse($row['date_sent'])->format('d M Y')
                                    : '—' }}
                            </td>

                            <td>
                                {{ $row['date_recorded']
                                    ? \Carbon\Carbon::parse($row['date_recorded'])->format('d M Y')
                                    : '—' }}
                            </td>

                            <td>{{ $row['reference'] }}</td>

                            <td>
                                @if($row['is_in_kind'])
                                    <span style="color:#EF4700; font-weight:600;">
                                        In-Kind
                                    </span>
                                @else
                                    <span style="color:#00096A; font-weight:600;">
                                        Cash
                                    </span>
                                @endif
                            </td>

                            <td>{{ $row['description'] }}</td>

                            <td class="text-right">
                                @if(!$row['is_in_kind'] || $showInKindValue)
                                    {{ $row['currency'] }}
                                    {{ number_format($row['amount'], 2) }}
                                @else
                                    <span class="text-muted">Not displayed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($showInKindValue && !$includeInKindTotal)
            <small class="text-muted">
                In-kind valuation is displayed separately and excluded from the grand total.
            </small>
        @elseif($includeInKindTotal)
            <small class="text-muted">
                Grand total includes both cash donations and in-kind valuation.
            </small>
        @else
            <small class="text-muted">
                Grand total includes cash donations only.
            </small>
        @endif

        <div class="text-right mt-3">
            <form
                method="GET"
                action="{{ route('admin.donors.statement', $donor) }}"
                target="_blank"
            >
                <input type="hidden" name="date_from" value="{{ $dateFrom }}">
                <input type="hidden" name="date_to" value="{{ $dateTo }}">
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="show_in_kind_value" value="{{ $showInKindValue ? 1 : 0 }}">
                <input type="hidden" name="include_in_kind_total" value="{{ $includeInKindTotal ? 1 : 0 }}">

                <button type="submit" class="requisition-add-button primary">
                    <i class="fa fa-file-pdf-o"></i>
                    Generate PDF Statement
                </button>
            </form>
        </div>
    @endif  
</div>