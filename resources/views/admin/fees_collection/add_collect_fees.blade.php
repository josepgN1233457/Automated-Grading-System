@extends('layouts.app')

@section('content')
<style>
    .tableFixHead {
        overflow-y: auto;
        max-height: 500px;
    }
    .tableFixHead thead th {
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 2;
    }

    .mobile-card {
        background: #eef7ff;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 12px;
        box-shadow: 0 6px 18px rgba(12,56,100,0.06);
        border-left: 4px solid #bfe3ff;
    }
    .mobile-card .label {
        font-weight: 600;
        font-size: 0.85rem;
        color: #1b4965;
        margin-top: 6px;
    }
    .mobile-card .value {
        font-size: 0.98rem;
        margin-bottom: 6px;
    }

    @media (max-width: 767.98px) {
        .card-body { padding: 10px !important; }
        .table th, .table td { white-space: nowrap; font-size: 14px; }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="mb-2">
                💰 Collect Fees
                <span class="text-primary">
                    ({{ $getStudent->name }} {{ $getStudent->last_name }})
                </span>
            </h1>
            <button class="btn btn-primary" id="AddFees">
                <i class="fas fa-plus"></i> Add Fees
            </button>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">
            @include('_message')

            <!-- DESKTOP TABLE -->
            <div class="row d-none d-md-block">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h3 class="card-title">
                                <i class="fas fa-list mr-1"></i> Payment Detail
                            </h3>
                        </div>

                        <div class="card-body p-0 tableFixHead">
                            <table class="table table-striped table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Class</th>
                                        <th>Total</th>
                                        <th>Paid</th>
                                        <th>Remaining</th>
                                        <th>Payment Type</th>
                                        <th>Remark</th>
                                        <th>Created By</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($getFees as $value)
                                        <tr>
                                            <td>{{ $value->class_name }}</td>
                                            <td>{{ number_format($value->total_amount, 2) }}</td>
                                            <td>{{ number_format($value->paid_amount, 2) }}</td>
                                            <td>{{ number_format($value->remaining_amount, 2) }}</td>
                                            <td class="text-capitalize">{{ $value->payment_type }}</td>
                                            <td>{{ $value->remark }}</td>
                                            <td>{{ $value->created_name }}</td>
                                            <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">
                                                <i>No payment record found</i>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MOBILE CARDS -->
            <div class="row d-block d-md-none">
                <div class="col-12">
                    @forelse($getFees as $value)
                        <div class="mobile-card">
                            <div class="label">Class</div>
                            <div class="value">{{ $value->class_name }}</div>

                            <div class="label">Total Amount</div>
                            <div class="value">{{ number_format($value->total_amount, 2) }}</div>

                            <div class="label">Paid Amount</div>
                            <div class="value">{{ number_format($value->paid_amount, 2) }}</div>

                            <div class="label">Remaining</div>
                            <div class="value">{{ number_format($value->remaining_amount, 2) }}</div>

                            <div class="label">Payment Type</div>
                            <div class="value text-capitalize">{{ $value->payment_type }}</div>

                            <div class="label">Remark</div>
                            <div class="value">{{ $value->remark ?? '-' }}</div>

                            <div class="label">Created</div>
                            <div class="value">
                                {{ $value->created_name }} |
                                {{ date('d-m-Y', strtotime($value->created_at)) }}
                            </div>
                        </div>
                    @empty
                        <div class="mobile-card text-center text-muted">
                            No payment record found
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>
</div>

<!-- ADD FEES MODAL -->
<div class="modal fade" id="AddFeesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                {{ csrf_field() }}

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add Fees</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <p><strong>Class:</strong> {{ $getStudent->class_name }}</p>
                    <p><strong>Total:</strong> ${{ number_format($getStudent->amount, 2) }}</p>
                    <p><strong>Paid:</strong> ${{ number_format($paid_amount, 2) }}</p>

                    <div class="form-group">
                        <label>Amount *</label>
                        <input type="number" class="form-control" name="amount" required>
                    </div>

                    <div class="form-group">
                        <label>Payment Type *</label>
                        <select name="payment_type" class="form-control" required>
                            <option value="cash">Cash</option>
                            <option value="cheque">Cheque</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Remark</label>
                        <textarea name="remark" class="form-control"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $('#AddFees').click(function () {
        $('#AddFeesModal').modal('show');
    });
</script>
@endsection
