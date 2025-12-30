@extends('layouts.app')

@section('style')
<style>
    body { background: #f4f6f9; }

    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
    }

    .page-title span {
        font-size: 15px;
        font-weight: 600;
        color: #1f6fd6;
        margin-left: 6px;
    }

    .fees-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .fees-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 18px;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .fees-table th {
        background: #f8f9fc;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        color: #6c757d;
        text-align: center;
    }

    .fees-table td {
        padding: 12px 14px;
        text-align: center;
        vertical-align: middle;
    }

    .fees-table td:first-child {
        text-align: left;
        font-weight: 500;
    }

    .money-total { color: #2e7d32; font-weight: 600; }
    .money-paid { color: #1f6fd6; font-weight: 600; }
    .money-remaining { color: #c0392b; font-weight: 600; }

    .btn-add-fees {
        background: linear-gradient(135deg, #36b9cc, #1cc88a);
        border: none;
        color: #fff;
        border-radius: 20px;
        padding: 6px 16px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-add-fees:hover {
        opacity: 0.9;
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="page-title">
                Collect Fees
                <span>({{ $getStudent->name }} {{ $getStudent->last_name }})</span>
            </h1>

            <button type="button" class="btn btn-add-fees" id="AddFees">
                <i class="fas fa-plus mr-1"></i> Add Fees
            </button>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <!-- Payment History -->
            <div class="card fees-card">
                <div class="card-header">
                    <i class="fas fa-wallet mr-2"></i> Payment Details
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table fees-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Total</th>
                                    <th>Paid</th>
                                    <th>Remaining</th>
                                    <th>Type</th>
                                    <th>Remark</th>
                                    <th>By</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($getFees as $value)
                                <tr>
                                    <td>{{ $value->class_name }}</td>
                                    <td class="money-total">{{ number_format($value->total_amount, 2) }}</td>
                                    <td class="money-paid">{{ number_format($value->paid_amount, 2) }}</td>
                                    <td class="money-remaining">{{ number_format($value->remaining_amount, 2) }}</td>
                                    <td>{{ $value->payment_type }}</td>
                                    <td>{{ $value->remark }}</td>
                                    <td>{{ $value->created_name }}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted p-4">No payment records found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- Add Fees Modal -->
<div class="modal fade" id="AddFeesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add Fees</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form method="post">
                {{ csrf_field() }}

                <div class="modal-body">

                    <p><strong>Class:</strong> {{ $getStudent->class_name }}</p>
                    <p><strong>Total:</strong> {{ number_format($getStudent->amount, 2) }}</p>
                    <p><strong>Paid:</strong> {{ number_format($paid_amount, 2) }}</p>
                    <p><strong>Remaining:</strong> {{ number_format($getStudent->amount - $paid_amount, 2) }}</p>

                    <div class="form-group">
                        <label>Amount *</label>
                        <input type="number" class="form-control" name="amount" min="1" required>
                    </div>

                    <div class="form-group">
                        <label>Payment Type *</label>
                        <select name="payment_type" class="form-control" required>
                            <option value="cash">Cash</option>
                            <option value="paypal">Paypal</option>
                            <option value="stripe">Stripe</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Remark</label>
                        <textarea name="remark" class="form-control"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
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
