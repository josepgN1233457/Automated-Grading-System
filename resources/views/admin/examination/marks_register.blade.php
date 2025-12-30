@extends('layouts.app')

@section('content')

<style>
    .tableFixHead {
        overflow-y: auto;
        max-height: 600px;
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

    @media(max-width:768px){
        .card-body{ padding:10px!important; }
    }
</style>

<div class="content-wrapper">

    <!-- PAGE HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="mb-2">
                <i class="fas fa-clipboard-check"></i> Mark Register
            </h1>
        </div>
    </section>

    <!-- MAIN SECTION -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH CARD -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-2"></i> Search Mark Register
                    </h3>
                </div>

                <form method="get" action="">
                    <div class="card-body">
                        <div class="row">

                            <!-- Exam Name -->
                            <div class="col-md-3 col-12 mb-2">
                                <label class="font-weight-bold">Exam Name</label>
                                <select class="form-control" name="exam_id" required>
                                    <option value="">Select</option>
                                    @foreach($getExam as $exam)
                                        <option {{ Request::get('exam_id') == $exam->id ? 'selected' : '' }}
                                            value="{{ $exam->id }}">
                                            {{ $exam->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Class -->
                            <div class="col-md-3 col-12 mb-2">
                                <label class="font-weight-bold">Class</label>
                                <select class="form-control" name="class_id" required>
                                    <option value="">Select</option>
                                    @foreach($getClass as $class)
                                        <option {{ Request::get('class_id') == $class->id ? 'selected' : '' }}
                                            value="{{ $class->id }}">
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-3 col-12 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ url('admin/examination/marks_register') }}" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Clear
                                </a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            @include('_message')

            <!-- MARK REGISTER TABLE -->
            @if (!empty($getSubject) && $getSubject->count())

                <div class="card shadow-sm">

                    <div class="card-header bg-info text-white">
                        <h3 class="card-title">
                            <i class="fas fa-list"></i> Marks Register
                        </h3>
                    </div>

                    <div class="card-body p-0 tableFixHead">

                        <table class="table table-bordered table-striped mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Student Name</th>

                                    @foreach ($getSubject as $subject)
                                        <th class="text-center" style="min-width:220px;">
                                            {{ $subject->subject_name }} <br>
                                            <small>
                                                ({{ $subject->subject_type }}) |
                                                Passing: {{ $subject->passing_mark }} |
                                                Full: {{ $subject->full_marks }}
                                            </small>
                                        </th>
                                    @endforeach

                                    <th style="min-width:250px;">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                 @if (!empty($getStudent) && $getStudent->count())
                                            @foreach ($getStudent as $student)
                                                <form method="post" action="{{ url('admin/examination/submit_marks_register') }}" class="SubmitForm">
                                                    @csrf
                                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                    <input type="hidden" name="exam_id" value="{{ Request::get('exam_id') }}">
                                                    <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">

                                                    <tr>
                                                        <td>{{ $student->name }} {{ $student->last_name }}</td>

                                                        @php
                                                            $i = 1;
                                                            $totalStudentMark = 0;
                                                            $totalFullMark = 0;
                                                            $totalPassingMark = 0;
                                                            $pass_fail_vali = 0;
                                                        @endphp

                                                        @foreach($getSubject as $subject)
                                                            @php
                                                                $totalMark = 0;
                                                                $totalFullMark += $subject->full_marks;
                                                                $getMark = \App\Models\MarksRegisterModel::getMark($student->id, Request::get('exam_id'), Request::get('class_id'), $subject->subject_id);

                                                                if(!empty($getMark)){
                                                                    $totalMark = $getMark->class_work + $getMark->home_work + $getMark->test_work + $getMark->exam;
                                                                }

                                                                $totalStudentMark += $totalMark;
                                                                $totalPassingMark += $subject->passing_mark;
                                                            @endphp

                                                            <td style="width:250px;">
                                                                <div style="margin-bottom: 10px;">
                                                                    <label>Class Work</label>
                                                                    <input type="hidden" name="mark[{{ $i }}][full_marks]" value="{{ $subject->full_marks }}">
                                                                    <input type="hidden" name="mark[{{ $i }}][passing_mark]" value="{{ $subject->passing_mark }}">
                                                                    <input type="hidden" name="mark[{{ $i }}][id]" value="{{ $subject->id }}">
                                                                    <input type="hidden" name="mark[{{ $i }}][subject_id]" value="{{ $subject->subject_id }}">
                                                                    <input type="text" name="mark[{{ $i }}][class_work]" id="class_work_{{ $student->id }}{{ $subject->subject_id }}" class="form-control" style="width:300px;" placeholder="Enter Marks" value="{{ $getMark->class_work ?? '' }}">
                                                                </div>

                                                                <div style="margin-bottom: 10px;">
                                                                    <label>Home Work</label>
                                                                    <input type="text" name="mark[{{ $i }}][home_work]" id="home_work_{{ $student->id }}{{ $subject->subject_id }}" class="form-control" style="width:300px;" placeholder="Enter Marks" value="{{ $getMark->home_work ?? '' }}">
                                                                </div>

                                                                <div style="margin-bottom: 10px;">
                                                                    <label>Test Work</label>
                                                                    <input type="text" name="mark[{{ $i }}][test_work]" id="test_work_{{ $student->id }}{{ $subject->subject_id }}" class="form-control" style="width:300px;" placeholder="Enter Marks" value="{{ $getMark->test_work ?? '' }}">
                                                                </div>

                                                                <div style="margin-bottom: 10px;">
                                                                    <label>Exam</label>
                                                                    <input type="text" name="mark[{{ $i }}][exam]" id="exam_{{ $student->id }}{{ $subject->subject_id }}" class="form-control" style="width:300px;" placeholder="Enter Marks" value="{{ $getMark->exam ?? '' }}">
                                                                </div>

                                                                <div style="margin-bottom: 10px;">
                                                                    <button type="button" class="btn btn-primary SaveSingleSubject"
                                                                        id="{{ $student->id }}"
                                                                        data-val="{{ $subject->subject_id }}"
                                                                        data-exam="{{ Request::get('exam_id') }}"
                                                                        data-schedule="{{ $subject->id }}"
                                                                        data-class="{{ Request::get('class_id') }}">
                                                                        Save
                                                                    </button>
                                                                </div>

                                                                @if(!empty($getMark))
                                                                    <div style="margin-bottom: 10px;">
                                                                        @php
                                                                            $getLoopGrade = \App\Models\MarksGradeModel::getGrade($totalMark);
                                                                        @endphp
                                                                        <b>Total Mark:</b> {{ $totalMark }} <br>
                                                                        <b>Passing Mark:</b> {{ $subject->passing_mark }} <br>
                                                                        @if(!empty($getLoopGrade))
                                                                            <b>Grade:</b> {{ $getLoopGrade }} <br>
                                                                        @endif
                                                                        @if($totalMark >= $subject->passing_mark)
                                                                            Result: <span style="color:green; font-weight:bold;">Pass</span>
                                                                        @else
                                                                            Result: <span style="color:red; font-weight:bold;">Fail</span>
                                                                            @php $pass_fail_vali = 1; @endphp
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                            </td>

                                                            @php $i++; @endphp
                                                        @endforeach

                                                        <td style="min-width:250px;">
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                            <a class="btn btn-success" target="_blank"
                                                            href="{{ url('admin/my_exam_result/print?exam_id='.Request::get('exam_id').'&student_id='.$student->id) }}">
                                                            Print
                                                            </a>

                                                            @if(!empty($totalStudentMark))
                                                                <br><br>
                                                                <b>Total Student Mark:</b> {{ $totalStudentMark }} <br>
                                                                <b>Total Subject Mark:</b> {{ $totalFullMark }} <br>
                                                                <b>Total Passing Mark:</b> {{ $totalPassingMark }} <br>

                                                                @php
                                                                    $percentage = ($totalStudentMark / $totalFullMark) * 100;
                                                                    $getGrade = \App\Models\MarksGradeModel::getGrade($percentage);
                                                                @endphp

                                                                <br>
                                                                <b>Percentage:</b> {{ round($percentage, 2) }}% <br>
                                                                @if(!empty($getGrade))
                                                                    <b>Grade:</b> {{ $getGrade }} <br>
                                                                @endif

                                                                @if($pass_fail_vali == 0)
                                                                    Result: <span style="color:green; font-weight:bold;">Pass</span>
                                                                @else
                                                                    Result: <span style="color:red; font-weight:bold;">Fail</span>
                                                                @endif
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </form>
                                            @endforeach
                                        @endif

                            </tbody>
                        </table>

                    </div>
                </div>

            @endif

        </div>
    </section>

</div>

@endsection


@section('script')
<script>
    // Save full row
    $('.SubmitForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "{{ url('admin/examination/submit_marks_register') }}",
            data: $(this).serialize(),
            dataType: "json",
            success: function(data) {
                alert(data.message);
            }
        });
    });

    // Save single subject
    $('.SaveSingleSubject').click(function(){
        var student_id = $(this).attr('id');
        var subject_id = $(this).data('val');
        var exam_id = $(this).data('exam');
        var class_id = $(this).data('class');
        var schedule_id = $(this).data('schedule');

        $.post("{{ url('admin/examination/single_submit_marks_register') }}",
        {
            "_token": "{{ csrf_token() }}",
            id: schedule_id,
            student_id, subject_id, exam_id, class_id,
            class_work: $('#class_work_' + student_id + subject_id).val(),
            home_work: $('#home_work_' + student_id + subject_id).val(),
            test_work: $('#test_work_' + student_id + subject_id).val(),
            exam: $('#exam_' + student_id + subject_id).val()
        },
        function(res){
            alert(res.message);
        }, 'json');
    });
</script>
@endsection
