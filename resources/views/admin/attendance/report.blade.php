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
                <i class="fas fa-clipboard-list"></i>
                Student Attendance
                <span class="text-primary">
                    (Total: {{ $getRecord->total() }})
                </span>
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
                        <i class="fas fa-search mr-2"></i> Search Attendance Report
                    </h3>
                </div>

                <form method="get" action="">
                    <div class="card-body">
                        <div class="row">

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
                                <label class="font-weight-bold">Start Date</label>
                                <input type="date" class="form-control"
                                       name="start_attendance_date"
                                       value="{{ Request::get('start_attendance_date') }}">
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">End Date</label>
                                <input type="date" class="form-control"
                                       name="end_attendance_date"
                                       value="{{ Request::get('end_attendance_date') }}">
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Attendance Type</label>
                                <select class="form-control" name="attendance_type">
                                    <option value="">Select</option>
                                    <option value="1" {{ Request::get('attendance_type') == 1 ? 'selected' : '' }}>Present</option>
                                    <option value="2" {{ Request::get('attendance_type') == 2 ? 'selected' : '' }}>Late</option>
                                    <option value="3" {{ Request::get('attendance_type') == 3 ? 'selected' : '' }}>Absent</option>
                                    <option value="4" {{ Request::get('attendance_type') == 4 ? 'selected' : '' }}>Half Day</option>
                                </select>
                            </div>

                            <div class="col-md-2 col-12 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ url('admin/attendance/report') }}" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Clear
                                </a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <!-- REPORT TABLE -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i> Student Attendance List
                    </h3>

                    <form action="{{ url('admin/attendance/report_export_excel') }}" method="post">
                        {{ csrf_field() }}

                        <input type="hidden" name="student_id" value="{{ Request::get('student_id') }}">
                        <input type="hidden" name="student_name" value="{{ Request::get('student_name') }}">
                        <input type="hidden" name="student_last_name" value="{{ Request::get('student_last_name') }}">
                        <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">
                        <input type="hidden" name="start_attendance_date" value="{{ Request::get('start_attendance_date') }}">
                        <input type="hidden" name="end_attendance_date" value="{{ Request::get('end_attendance_date') }}">
                        <input type="hidden" name="attendance_type" value="{{ Request::get('attendance_type') }}">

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
                                <th>Student Name</th>
                                <th>Class Name</th>
                                <th>Attendance Type</th>
                                <th>Attendance Date</th>
                                <th>Created By</th>
                                <th>Created Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($getRecord as $value)
                                <tr>
                                    <td>{{ $getRecord->firstItem() + $loop->index }}</td>
                                    <td>{{ $value->student_name }} {{ $value->student_last_name }}</td>
                                    <td>{{ $value->class_name }}</td>
                                    <td>
                                        @if ($value->attendance_type == 1) Present
                                        @elseif ($value->attendance_type == 2) Late
                                        @elseif ($value->attendance_type == 3) Absent
                                        @elseif ($value->attendance_type == 4) Half Day
                                        @endif
                                    </td>
                                    <td>{{ date('d-m-Y', strtotime($value->attendance_date)) }}</td>
                                    <td>{{ $value->created_name }}</td>
                                    <td>{{ date('d-M-Y h:i A', strtotime($value->created_at)) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%" class="text-center text-muted">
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
