@extends('layouts.app')

@section('style')
<style>
    body {
        background: #f4f6f9;
    }

    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
    }

    .attendance-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: 0.3s ease;
        margin-bottom: 25px;
    }

    .attendance-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .attendance-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 18px;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .attendance-table th {
        background: #f8f9fc;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        color: #6c757d;
    }

    .attendance-table td,
    .attendance-table th {
        padding: 14px 16px;
        vertical-align: middle;
    }

    .attendance-table tbody tr:hover {
        background-color: #f1f4ff;
    }

    .badge-present {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-late {
        background: #fff3e0;
        color: #ef6c00;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-absent {
        background: #ffebee;
        color: #c62828;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-half {
        background: #e3f2fd;
        color: #1565c0;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .attendance-card .card-header {
            font-size: 16px;
        }

        .attendance-table td,
        .attendance-table th {
            font-size: 13px;
            padding: 10px;
        }
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">
                My Attendance
                <span style="font-size:14px; color:#4e73df;">(Total: {{ $getRecord->total() }})</span>
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Search -->
            <div class="card attendance-card">
                <div class="card-header">
                    <i class="fas fa-search mr-2"></i> Search My Attendance Report
                </div>

                <form method="get">
                    <div class="card-body">
                        <div class="row">

                            <div class="form-group col-md-2">
                                <label>Class</label>
                                <select class="form-control" name="class_id">
                                    <option value="">Select</option>
                                    @foreach($getClass as $class)
                                        <option value="{{ $class->class_id }}" {{ Request::get('class_id') == $class->class_id ? 'selected' : '' }}>
                                            {{ $class->class_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-2">
                                <label>Start Date</label>
                                <input type="date" class="form-control" name="start_attendance_date" value="{{ Request::get('start_attendance_date') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>End Date</label>
                                <input type="date" class="form-control" name="end_attendance_date" value="{{ Request::get('end_attendance_date') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>Status</label>
                                <select class="form-control" name="attendance_type">
                                    <option value="">Select</option>
                                    <option value="1" {{ Request::get('attendance_type') == 1 ? 'selected' : '' }}>Present</option>
                                    <option value="2" {{ Request::get('attendance_type') == 2 ? 'selected' : '' }}>Late</option>
                                    <option value="3" {{ Request::get('attendance_type') == 3 ? 'selected' : '' }}>Absent</option>
                                    <option value="4" {{ Request::get('attendance_type') == 4 ? 'selected' : '' }}>Half Day</option>
                                </select>
                            </div>

                            <div class="form-group col-md-4 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">Search</button>
                                <a href="{{ url('student/my_attendance') }}" class="btn btn-secondary">Clear</a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <!-- Attendance List -->
            <div class="card attendance-card">
                <div class="card-header">
                    <i class="fas fa-list mr-2"></i> My Attendance List
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table attendance-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Recorded At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($getRecord as $value)
                                <tr>
                                    <td>{{ $value->class_name }}</td>
                                    <td>
                                        @if($value->attendance_type == 1)
                                            <span class="badge-present">Present</span>
                                        @elseif($value->attendance_type == 2)
                                            <span class="badge-late">Late</span>
                                        @elseif($value->attendance_type == 3)
                                            <span class="badge-absent">Absent</span>
                                        @elseif($value->attendance_type == 4)
                                            <span class="badge-half">Half Day</span>
                                        @endif
                                    </td>
                                    <td>{{ date('d-m-Y', strtotime($value->attendance_date)) }}</td>
                                    <td>{{ date('d-M-Y h:i A', strtotime($value->created_at)) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted p-4">No records found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 d-flex justify-content-end">
                        {!! $getRecord->appends(Request::except('page'))->links() !!}
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>
@endsection
