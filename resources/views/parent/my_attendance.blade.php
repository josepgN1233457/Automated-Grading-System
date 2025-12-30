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

    .attendance-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        margin-bottom: 20px;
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
        font-size: 12px;
        text-transform: uppercase;
        color: #6c757d;
        text-align: center;
    }

    .attendance-table td {
        padding: 12px 14px;
        text-align: center;
        vertical-align: middle;
    }

    .attendance-table td:first-child {
        text-align: left;
        font-weight: 500;
    }

    .badge-present { background: #e8f5e9; color: #2e7d32; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .badge-late { background: #fff8e1; color: #ff8f00; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .badge-absent { background: #ffebee; color: #c62828; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .badge-half { background: #e3f2fd; color: #1565c0; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }

</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">
                My Attendance
                <span>({{ $getStudent->name }} {{ $getStudent->last_name }} — Total: {{ $getRecord->total() }})</span>
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Search -->
            <div class="card attendance-card">
                <div class="card-header">
                    <i class="fas fa-search mr-2"></i> Search Attendance Report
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
                                <label>Type</label>
                                <select class="form-control" name="attendance_type">
                                    <option value="">Select</option>
                                    <option value="1" {{ Request::get('attendance_type') == 1 ? 'selected' : '' }}>Present</option>
                                    <option value="2" {{ Request::get('attendance_type') == 2 ? 'selected' : '' }}>Late</option>
                                    <option value="3" {{ Request::get('attendance_type') == 3 ? 'selected' : '' }}>Absent</option>
                                    <option value="4" {{ Request::get('attendance_type') == 4 ? 'selected' : '' }}>Half Day</option>
                                </select>
                            </div>

                            <div class="form-group col-md-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">Search</button>
                                <a href="{{ url('parent/my_student/attendance/'.$getStudent->id) }}" class="btn btn-secondary">Clear</a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <!-- Attendance Table -->
            <div class="card attendance-card">
                <div class="card-header">
                    <i class="fas fa-list mr-2"></i> Attendance List
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table attendance-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Created</th>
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
                                    <td colspan="4" class="text-center text-muted p-4">No attendance records found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 float-right">
                        {!! $getRecord->appends(Illuminate\Support\Facades\Request::except('page'))->links() !!}
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>
@endsection
