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
        color: #1b4965;
        font-size: 0.85rem;
        margin-top: 6px;
    }
    .mobile-card .value {
        font-size: 0.98rem;
        margin-bottom: 6px;
    }

    .attendance-options label {
        margin-right: 12px;
        font-weight: 500;
        cursor: pointer;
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
                <i class="fas fa-calendar-check"></i>
                Student Attendance
            </h1>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH BOX -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-2"></i> Search Student Attendance
                    </h3>
                </div>

                <form method="get" action="">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-3 col-12 mb-2">
                                <label class="font-weight-bold">Class</label>
                                <select class="form-control" name="class_id" id="getClass" required>
                                    <option value="">Select</option>
                                    @foreach($getClass as $class)
                                        <option value="{{ $class->id }}"
                                            {{ Request::get('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 col-12 mb-2">
                                <label class="font-weight-bold">Attendance Date</label>
                                <input type="date" class="form-control"
                                       id="getAttendance"
                                       name="attendance_date"
                                       value="{{ Request::get('attendance_date') }}"
                                       required>
                            </div>

                            <div class="col-md-3 col-12 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">
                                    <i class="fas fa-search"></i> Search
                                </button>

                                <a href="{{ url('admin/attendance/student') }}" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Clear
                                </a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <!-- DESKTOP TABLE -->
            @if (!empty(Request::get('class_id')) && !empty(Request::get('attendance_date')))
            <div class="card shadow-sm d-none d-md-block">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i> Student List
                    </h3>
                </div>

                <div class="card-body p-0 tableFixHead">
                    <table class="table table-striped table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Attendance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($getStudent as $value)
                                @php
                                    $attendance_type = '';
                                    $getAttendance = $value->getAttendance(
                                        $value->id,
                                        Request::get('class_id'),
                                        Request::get('attendance_date')
                                    );
                                    if (!empty($getAttendance->attendance_type)) {
                                        $attendance_type = $getAttendance->attendance_type;
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $value->name }} {{ $value->last_name }}</td>
                                    <td>
                                        <div class="attendance-options">
                                            <label><input type="radio" value="1" class="SaveAttendance"
                                                id="{{ $value->id }}" name="attendance{{ $value->id }}"
                                                {{ $attendance_type == '1' ? 'checked' : '' }}> Present</label>

                                            <label><input type="radio" value="2" class="SaveAttendance"
                                                id="{{ $value->id }}" name="attendance{{ $value->id }}"
                                                {{ $attendance_type == '2' ? 'checked' : '' }}> Late</label>

                                            <label><input type="radio" value="3" class="SaveAttendance"
                                                id="{{ $value->id }}" name="attendance{{ $value->id }}"
                                                {{ $attendance_type == '3' ? 'checked' : '' }}> Absent</label>

                                            <label><input type="radio" value="4" class="SaveAttendance"
                                                id="{{ $value->id }}" name="attendance{{ $value->id }}"
                                                {{ $attendance_type == '4' ? 'checked' : '' }}> Half Day</label>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- MOBILE VIEW -->
            <div class="d-block d-md-none">
                @foreach($getStudent as $value)
                    <div class="mobile-card">
                        <div class="label">Student Name</div>
                        <div class="value">{{ $value->name }} {{ $value->last_name }}</div>

                        <div class="label">Attendance</div>
                        <div class="value attendance-options">
                            <label><input type="radio" value="1" class="SaveAttendance"
                                id="{{ $value->id }}" name="attendance{{ $value->id }}"> Present</label>
                            <label><input type="radio" value="2" class="SaveAttendance"
                                id="{{ $value->id }}" name="attendance{{ $value->id }}"> Late</label>
                            <label><input type="radio" value="3" class="SaveAttendance"
                                id="{{ $value->id }}" name="attendance{{ $value->id }}"> Absent</label>
                            <label><input type="radio" value="4" class="SaveAttendance"
                                id="{{ $value->id }}" name="attendance{{ $value->id }}"> Half Day</label>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

        </div>
    </section>

</div>
@endsection


@section('script')
<script type="text/javascript">
    // Save single student attendance
    $('.SaveAttendance').click(function() {
        var student_id = $(this).attr('id');
        var attendance_type = $(this).val();
        var class_id = $('#getClass').val();
        var attendance_date = $('#getAttendance').val();

        $.ajax({
    type: "POST",
    url: "{{ url('admin/attendance/student/save') }}",
    data: {
        "_token": "{{ csrf_token() }}",
        student_id: student_id,
        attendance_type: attendance_type,
        class_id: class_id,
        attendance_date: attendance_date
    },
    dataType: "json",
    success: function(data) {
        alert(data.message);
    }
});
    });
</script>
@endsection
