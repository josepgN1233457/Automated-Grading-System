@extends('layouts.app')
@section('content')

<style>
    .tableFixHead {
        overflow-y: auto;
        max-height: 520px;
    }
    .tableFixHead thead th {
        position: sticky;
        top: 0;
        background: #f8f9fa;
        z-index: 2;
        font-weight: 600;
    }

    @media(max-width:768px){
        .card-body{ padding:10px!important; }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="mb-2">
                <i class="fas fa-file-invoice-dollar"></i>
                Collect Fees Report
            </h1>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH CARD -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-2"></i> Search Collect Fees Report
                    </h3>
                </div>

                <form method="get" action="">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Student ID</label>
                                <input type="text" class="form-control"
                                       name="student_id"
                                       value="{{ Request::get('student_id') }}"
                                       placeholder="Student ID">
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Student Name</label>
                                <input type="text" class="form-control"
                                       name="student_name"
                                       value="{{ Request::get('student_name') }}"
                                       placeholder="Student Name">
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Class</label>
                                <select class="form-control" name="class_id">
                                    <option value="">Select</option>
                                    @foreach($getClass as $class)
                                        <option value="{{ $class->id }}"
                                            {{ Request::get('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">From Date</label>
                                <input type="date" class="form-control"
                                       name="from_created_date"
                                       value="{{ Request::get('from_created_date') }}">
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">To Date</label>
                                <input type="date" class="form-control"
                                       name="to_created_date"
                                       value="{{ Request::get('to_created_date') }}">
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Payment Type</label>
                                <select class="form-control" name="payment_type">
                                    <option value="">Select</option>
                                    <option value="Cash" {{ Request::get('payment_type') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="Cheque" {{ Request::get('payment_type') == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                                    <option value="Paypal" {{ Request::get('payment_type') == 'Paypal' ? 'selected' : '' }}>Paypal</option>
                                    <option value="Stripe" {{ Request::get('payment_type') == 'Stripe' ? 'selected' : '' }}>Stripe</option>
                                </select>
                            </div>

                            <div class="col-md-2 col-12 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ url('admin/fees_collection/collect_fees_report') }}"
                                   class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Clear
                                </a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            @include('_message')

            <!-- REPORT TABLE -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-table"></i> Collect Fees Report List
                    </h3>

                    <form method="POST"
                          action="{{ url('admin/fees_collection/export_collect_fees_report') }}">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ Request::get('student_id') }}">
                        <input type="hidden" name="student_name" value="{{ Request::get('student_name') }}">
                        <input type="hidden" name="student_last_name" value="{{ Request::get('student_last_name') }}">
                        <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">
                        <input type="hidden" name="start_created_date" value="{{ Request::get('from_created_date') }}">
                        <input type="hidden" name="end_created_date" value="{{ Request::get('to_created_date') }}">
                        <input type="hidden" name="payment_type" value="{{ Request::get('payment_type') }}">

                        <button class="btn btn-light btn-sm">
                            <i class="fas fa-file-excel text-success"></i> Export Excel
                        </button>
                    </form>
                </div>

                <div class="card-body p-0 tableFixHead">
                    <table class="table table-striped table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Class Name</th>
                                <th>Total Amount</th>
                                <th>Paid Amount</th>
                                <th>Remaining Amount</th>
                                <th>Payment Type</th>
                                <th>Created By</th>
                                <th>Created Date</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($getRecord as $value)
                            <tr>
                                <td>{{ $getRecord->firstItem() + $loop->index }}</td>
                                <td>{{ $value->student_id }}</td>
                                <td>{{ $value->name }} {{ $value->last_name }}</td>
                                <td>{{ $value->class_name }}</td>
                                <td>${{ number_format($value->total_amount, 2) }}</td>
                                <td class="text-success">
                                    ${{ number_format($value->paid_amount, 2) }}
                                </td>
                                <td class="text-danger">
                                    ${{ number_format($value->remaining_amount, 2) }}
                                </td>
                                <td>{{ $value->payment_type }}</td>
                                <td>{{ $value->created_name }}</td>
                                <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    Record not found
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <!-- PAGINATION -->
                    <div class="p-2 float-right">
                        {!! $getRecord->appends(Request::except('page'))->links() !!}
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
