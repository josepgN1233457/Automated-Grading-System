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

    /* Mobile card style */
    @media(max-width:768px){
        table thead { display: none; }
        table tr {
            display: block;
            margin-bottom: 15px;
            background: #eef7ff;
            border-radius: 12px;
            padding: 12px;
            box-shadow: 0 6px 18px rgba(12,56,100,0.06);
            border-left: 4px solid #bfe3ff;
        }
        table td {
            display: block;
            border: none;
        }
        table td::before {
            font-weight: 600;
            color: #1b4965;
            display: block;
            margin-top: 6px;
            font-size: 0.85rem;
        }
        td[data-label="Subject"]::before { content: "Subject"; }
        td[data-label="Exam Date"]::before { content: "Exam Date"; }
        td[data-label="Start Time"]::before { content: "Start Time"; }
        td[data-label="End Time"]::before { content: "End Time"; }
        td[data-label="Room"]::before { content: "Room No."; }
        td[data-label="Full"]::before { content: "Full Marks"; }
        td[data-label="Pass"]::before { content: "Passing Marks"; }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <h1><i class="fas fa-calendar-alt"></i> Exam Schedule</h1>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH -->
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search"></i> Search Exam
                    </h3>
                </div>

                <form method="get">
                    <div class="card-body row">

                        <div class="col-md-3">
                            <label>Exam</label>
                            <select class="form-control" name="exam_id" required>
                                <option value="">Select</option>
                                @foreach($getExam as $exam)
                                    <option value="{{ $exam->id }}"
                                        {{ Request::get('exam_id') == $exam->id ? 'selected' : '' }}>
                                        {{ $exam->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Class</label>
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

                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-primary mr-2">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <a href="{{ url('admin/examination/exam_schedule') }}"
                               class="btn btn-secondary">
                                Clear
                            </a>
                        </div>

                    </div>
                </form>
            </div>

            @include('_message')

            <!-- SCHEDULE FORM -->
            @if(!empty($getRecord))

            <form method="post" action="{{ url('admin/examination/exam_schedule_insert') }}">
                @csrf

                <input type="hidden" name="exam_id" value="{{ Request::get('exam_id') }}">
                <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">

                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-check"></i> Exam Schedule
                        </h3>
                    </div>

                    <div class="card-body p-0 tableFixHead">

                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Date</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Room</th>
                                    <th>Full</th>
                                    <th>Pass</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $i = 1; @endphp
                                @foreach($getRecord as $value)
                                <tr>

                                    <td data-label="Subject">
                                        {{ $value['subject_name'] }}
                                        <input type="hidden"
                                               name="schedule[{{ $i }}][subject_id]"
                                               value="{{ $value['subject_id'] }}">
                                    </td>

                                    <td data-label="Exam Date">
                                        <input type="date" class="form-control"
                                            name="schedule[{{ $i }}][exam_date]"
                                            value="{{ $value['exam_date'] }}">
                                    </td>

                                    <td data-label="Start Time">
                                        <input type="time" class="form-control"
                                            name="schedule[{{ $i }}][start_time]"
                                            value="{{ $value['start_time'] }}">
                                    </td>

                                    <td data-label="End Time">
                                        <input type="time" class="form-control"
                                            name="schedule[{{ $i }}][end_time]"
                                            value="{{ $value['end_time'] }}">
                                    </td>

                                    <td data-label="Room">
                                        <input type="text" class="form-control"
                                            name="schedule[{{ $i }}][room_number]"
                                            value="{{ $value['room_number'] }}">
                                    </td>

                                    <td data-label="Full">
                                        <input type="text" class="form-control"
                                            name="schedule[{{ $i }}][full_marks]"
                                            value="{{ $value['full_marks'] }}">
                                    </td>

                                    <td data-label="Pass">
                                        <input type="text" class="form-control"
                                            name="schedule[{{ $i }}][passing_mark]"
                                            value="{{ $value['passing_mark'] }}">
                                    </td>

                                </tr>
                                @php $i++; @endphp
                                @endforeach
                            </tbody>

                        </table>

                    </div>

                    <div class="text-center p-3">
                        <button class="btn btn-primary">
                            <i class="fas fa-save"></i> Submit Schedule
                        </button>
                    </div>
                </div>

            </form>
            @endif

        </div>
    </section>
</div>

@endsection
