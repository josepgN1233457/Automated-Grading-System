@extends('layouts.app')

@section('content')

@php
$getRecord = $getRecord ?? collect();
@endphp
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
    .mobile-actions .btn {
        font-size: .82rem;
        padding: .35rem .6rem;
        margin-right: 6px;
        margin-top: 8px;
    }

    @media (max-width: 767.98px) {
        .card-body { padding: 10px !important; }
        .table th, .table td { white-space: nowrap; font-size: 14px; }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="mb-2">💰 Fees Collection</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title">
                                <i class="fas fa-search mr-2"></i> Search Collection Fees
                            </h3>
                        </div>

                        <form method="get" action="">
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Class</label>
                                        <select class="form-control" name="class_id" required>
                                            <option value="">Select</option>
                                            @foreach($getClass as $class)
                                                <option value="{{ $class->id }}"
                                                    {{ Request::get('class_id') == $class->id ? 'selected' : '' }}>
                                                    {{ $class->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Student ID</label>
                                        <input type="text" class="form-control"
                                               name="student_id"
                                               value="{{ Request::get('student_id') }}"
                                               placeholder="Student ID">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">First Name</label>
                                        <input type="text" class="form-control"
                                               name="first_name"
                                               value="{{ Request::get('first_name') }}"
                                               placeholder="First Name">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Last Name</label>
                                        <input type="text" class="form-control"
                                               name="last_name"
                                               value="{{ Request::get('last_name') }}"
                                               placeholder="Last Name">
                                    </div>

                                    <div class="col-12 mt-2">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                        <a href="{{ url('admin/fees_collection/collect_fees') }}" class="btn btn-secondary">
                                            <i class="fas fa-undo"></i> Clear
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @include('_message')

            <!-- TABLE (DESKTOP) -->
            <div class="row">
                <div class="col-12 d-none d-md-block">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h3 class="card-title">
                                <i class="fas fa-list"></i> Student Fees List
                            </h3>
                        </div>

                        <div class="card-body p-0 tableFixHead">
                            <table class="table table-striped table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Class</th>
                                        <th>Total</th>
                                        <th>Paid</th>
                                        <th>Remaining</th>
                                        <th>Created</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($getRecord as $value)
                                    @php
                                        $paid_amount = $value->getPaidAmount($value->id, $value->class_id);
                                        $remaining = $value->amount - $paid_amount;
                                    @endphp
                                    <tr>
                                        <td>{{ $getRecord->firstItem() + $loop->index }}</td>
                                        <td>{{ $value->name }} {{ $value->last_name }}</td>
                                        <td>{{ $value->class_name }}</td>
                                        <td>${{ number_format($value->amount,2) }}</td>
                                        <td>${{ number_format($paid_amount,2) }}</td>
                                        <td>${{ number_format($remaining,2) }}</td>
                                        <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                        <td>
                                            <a href="{{ url('admin/fees_collection/collect_fees/add_fees/'.$value->id) }}"
                                               class="btn btn-sm btn-info">
                                                Collect
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            <i>No records found</i>
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

                <!-- MOBILE VIEW -->
                <div class="col-12 d-block d-md-none">
                    @forelse($getRecord as $value)
                        @php
                            $paid_amount = $value->getPaidAmount($value->id, $value->class_id);
                            $remaining = $value->amount - $paid_amount;
                        @endphp
                        <div class="mobile-card">
                            <div class="label">Student</div>
                            <div class="value">{{ $value->first_name }} {{ $value->last_name }}</div>

                            <div class="label">Class</div>
                            <div class="value">{{ $value->class_name }}</div>

                            <div class="label">Total</div>
                            <div class="value">${{ number_format($value->amount,2) }}</div>

                            <div class="label">Paid</div>
                            <div class="value">${{ number_format($paid_amount,2) }}</div>

                            <div class="label">Remaining</div>
                            <div class="value">${{ number_format($remaining,2) }}</div>

                            <div class="label">Created</div>
                            <div class="value">{{ date('d-m-Y', strtotime($value->created_at)) }}</div>

                            <div class="mobile-actions">
                                <a href="{{ url('admin/fees_collection/collect_fees/add_fees/'.$value->id) }}"
                                   class="btn btn-sm btn-outline-info">
                                    Collect Fees
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="mobile-card text-center text-muted">
                            No records found
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
